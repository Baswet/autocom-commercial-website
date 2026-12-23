<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\DB;
use App\Core\ImageUploader;
use App\Core\Router;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\Products;

final class ProductController
{
    public function index(): void
    {
        Auth::requireRole();
        $where = ['1=1'];
        $params = [];
        $q = trim((string) ($_GET['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(p.name LIKE ? OR p.brand LIKE ? OR p.model LIKE ? OR p.sku LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%", "%$q%");
        }
        $status = (string) ($_GET['status'] ?? '');
        if (in_array($status, ['draft', 'published', 'archived'], true)) {
            $where[] = 'p.status = ?';
            $params[] = $status;
        }
        if (in_array($_GET['listing'] ?? '', ['stock', 'catalogue'], true)) {
            $where[] = 'p.listing_type = ?';
            $params[] = $_GET['listing'];
        }
        if (in_array($_GET['cond'] ?? '', ['New', 'Refurbished', 'Ex-UK / Used'], true)) {
            $where[] = 'p.item_condition = ?';
            $params[] = $_GET['cond'];
        }
        if (($_GET['demo'] ?? '') === '1') {
            $where[] = 'p.is_demo = 1';
        }
        if (!empty($_GET['category'])) {
            $where[] = 'p.category_id = ?';
            $params[] = (int) $_GET['category'];
        }
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $per = 25;
        $w = implode(' AND ', $where);
        $total = (int) DB::value("SELECT COUNT(*) FROM products p WHERE $w", $params);
        $rows = DB::all("SELECT p.*, c.name AS category_name,
            (SELECT path_small FROM product_images i WHERE i.product_id = p.id ORDER BY sort_order, id LIMIT 1) AS thumb
            FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE $w ORDER BY p.updated_at DESC, p.id DESC LIMIT $per OFFSET " . (($page - 1) * $per), $params);
        View::render('admin/products/index', [
            'meta' => ['title' => 'Products'],
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $per)),
            'categories' => self::categoryOptions(),
            'filters' => ['q' => $q, 'status' => $status, 'demo' => $_GET['demo'] ?? '', 'category' => $_GET['category'] ?? '', 'cond' => $_GET['cond'] ?? ''],
        ]);
    }

    public function create(): void
    {
        Auth::requireRole();
        $this->form(['id' => null, 'status' => 'draft', 'availability' => 'on_request', 'currency' => 'KES']);
    }

    public function edit(string $id): void
    {
        Auth::requireRole();
        $p = DB::one('SELECT * FROM products WHERE id = ?', [(int) $id]);
        if (!$p) {
            Router::notFound();
        }
        $this->form($p);
    }

    private function form(array $p): void
    {
        View::render('admin/products/form', [
            'meta' => ['title' => $p['id'] ? 'Edit product' : 'New product'],
            'p' => $p,
            'images' => $p['id'] ? Products::images((int) $p['id']) : [],
            'categories' => self::categoryOptions(),
        ]);
    }

    /** Categories ordered as a tree with indented subcategory names. */
    public static function categoryOptions(): array
    {
        $all = DB::all('SELECT id, name, is_published, parent_id FROM categories ORDER BY sort_order, name');
        $out = [];
        foreach ($all as $c) {
            if ($c['parent_id']) {
                continue;
            }
            $out[] = $c;
            foreach ($all as $ch) {
                if ((int) $ch['parent_id'] === (int) $c['id']) {
                    $ch['name'] = '— ' . $ch['name'];
                    $out[] = $ch;
                }
            }
        }
        return $out;
    }

    public function save(string $id = ''): void
    {
        Auth::requireRole();
        $id = (int) $id;
        $existing = $id ? DB::one('SELECT * FROM products WHERE id = ?', [$id]) : null;
        if ($id && !$existing) {
            Router::notFound();
        }
        $v = new Validator($_POST, [
            'name' => 'required|max:200',
            'brand' => 'max:100',
            'model' => 'max:120',
            'sku' => 'max:80',
            'category_id' => 'int',
            'short_description' => 'max:400',
            'description' => 'max:20000',
            'specs' => 'max:10000',
            'keywords' => 'max:400',
            'price' => 'numeric',
            'market_price' => 'numeric',
            'market_price_source' => 'max:190',
            'market_price_url' => 'max:500',
            'market_price_date' => 'max:10',
            'availability' => 'required|in:' . implode(',', array_keys(availability_options())),
            'stock_qty' => 'int',
            'warranty' => 'max:2000',
            'status' => 'required|in:draft,published,archived',
            'source_notes' => 'max:2000',
            'seo_title' => 'max:160',
            'seo_description' => 'max:300',
            'slug' => 'max:220',
            'listing_type' => 'in:stock,catalogue',
            'item_condition' => 'max:30',
            'refurb_grade' => 'max:20',
            'refurb_dept' => 'max:20',
            'inspection_status' => 'max:190',
            'battery_health' => 'int',
            'warranty_months' => 'int',
            'included_accessories' => 'max:1000',
            'cosmetic_notes' => 'max:1000',
            'refurb_description' => 'max:2000',
        ]);
        if ($v->fails()) {
            $v->flashBack();
            flash('error', 'Please fix the highlighted fields.');
            redirect($id ? "/admin/products/$id/edit" : '/admin/products/new');
        }
        $c = $v->clean;
        if ($c['category_id'] && !DB::value('SELECT id FROM categories WHERE id = ?', [(int) $c['category_id']])) {
            $c['category_id'] = null;
        }
        $slug = Products::uniqueSlug($c['slug'] ?: $c['name'], $id ?: null);
        $data = [
            'name' => $c['name'], 'slug' => $slug, 'brand' => $c['brand'], 'model' => $c['model'], 'sku' => $c['sku'],
            'category_id' => $c['category_id'] ? (int) $c['category_id'] : null,
            'short_description' => $c['short_description'], 'description' => $c['description'], 'specs' => $c['specs'],
            'keywords' => $c['keywords'], 'price' => $c['price'] !== null ? round((float) $c['price'], 2) : null,
            'market_price' => $c['market_price'] !== null ? round((float) $c['market_price'], 2) : null,
            'market_price_source' => $c['market_price_source'], 'market_price_url' => $c['market_price_url'],
            'market_price_date' => $c['market_price_date'] ?: ($c['market_price'] !== null ? date('Y-m-d') : null),
            'market_price_seeded' => 0, // saved by staff: the research seed must not change it again
            'availability' => $c['availability'], 'stock_qty' => ($c['stock_qty'] ?? '') !== '' && $c['stock_qty'] !== null ? max(0, (int) $c['stock_qty']) : null, 'is_featured' => !empty($_POST['is_featured']) ? 1 : 0,
            'is_new' => !empty($_POST['is_new']) ? 1 : 0, 'warranty' => $c['warranty'], 'status' => $c['status'],
            'source_notes' => $c['source_notes'], 'seo_title' => $c['seo_title'], 'seo_description' => $c['seo_description'],
            'listing_type' => $c['listing_type'] ?: 'stock', 'item_condition' => $c['item_condition'] ?: 'New',
            'refurb_grade' => isset(refurb_grades()[$c['refurb_grade'] ?? '']) ? $c['refurb_grade'] : null,
            'refurb_dept' => isset(refurb_collections()[$c['refurb_dept'] ?? '']) ? $c['refurb_dept'] : null,
            'inspection_status' => ($c['inspection_status'] ?? '') !== '' ? $c['inspection_status'] : null,
            'battery_health' => ($c['battery_health'] ?? '') !== '' && $c['battery_health'] !== null ? max(0, min(100, (int) $c['battery_health'])) : null,
            'warranty_months' => ($c['warranty_months'] ?? '') !== '' && $c['warranty_months'] !== null ? max(0, min(120, (int) $c['warranty_months'])) : null,
            'included_accessories' => ($c['included_accessories'] ?? '') !== '' ? $c['included_accessories'] : null,
            'cosmetic_notes' => ($c['cosmetic_notes'] ?? '') !== '' ? $c['cosmetic_notes'] : null,
            'refurb_description' => ($c['refurb_description'] ?? '') !== '' ? $c['refurb_description'] : null,
            'updated_at' => now(),
        ];
        // Demo records can be un-flagged only deliberately, and never re-flagged from the form.
        if ($existing && $existing['is_demo'] && !empty($_POST['clear_demo'])) {
            $data['is_demo'] = 0;
        }
        if ($id) {
            DB::update('products', $data, 'id = ?', [$id]);
            $changes = [];
            if ((string) $existing['price'] !== (string) $data['price']) {
                $changes[] = 'price ' . ($existing['price'] ?? '—') . ' → ' . ($data['price'] ?? '—');
            }
            if ($existing['status'] !== $data['status']) {
                $changes[] = 'status ' . $existing['status'] . ' → ' . $data['status'];
            }
            if ($existing['availability'] !== $data['availability']) {
                $changes[] = 'stock ' . $existing['availability'] . ' → ' . $data['availability'];
            }
            Audit::log('product_updated', 'product', $id, $data['name'] . ($changes ? ' (' . implode('; ', $changes) . ')' : ''));
        } else {
            $id = DB::insert('products', $data + ['created_at' => now(), 'currency' => 'KES', 'is_demo' => 0]);
            Audit::log('product_created', 'product', $id, $data['name']);
        }

        if (!empty($_FILES['images']['name'][0])) {
            $this->storeUploads($id, $_FILES['images'], $data['name']);
        }
        flash('success', 'Product saved.' . ($data['status'] !== 'published' ? ' It is not visible on the website until you publish it.' : ''));
        redirect("/admin/products/$id/edit");
    }

    private function storeUploads(int $productId, array $files, string $name): void
    {
        $count = count((array) $files['name']);
        $existing = (int) DB::value('SELECT COUNT(*) FROM product_images WHERE product_id = ?', [$productId]);
        for ($i = 0; $i < min($count, 10); $i++) {
            if ($existing + $i >= 12) {
                flash('error', 'A product can have at most 12 images.');
                break;
            }
            $file = ['name' => $files['name'][$i], 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]];
            $r = ImageUploader::handle($file, 'products');
            if (!$r['ok']) {
                flash('error', mb_substr(basename((string) $files['name'][$i]), 0, 80) . ': ' . $r['error']);
                continue;
            }
            $imgId = DB::insert('product_images', [
                'product_id' => $productId, 'path_large' => $r['large'], 'path_small' => $r['small'],
                'width' => $r['width'], 'height' => $r['height'], 'alt_text' => $name,
                'sort_order' => $existing + $i, 'created_at' => now(),
            ]);
            Audit::log('image_uploaded', 'product', $productId, 'image #' . $imgId . ' sha1 ' . $r['sha1']);
        }
    }

    public function imageUpdate(string $id): void
    {
        Auth::requireRole();
        $productId = (int) $id;
        foreach ((array) ($_POST['alt'] ?? []) as $imgId => $alt) {
            DB::exec('UPDATE product_images SET alt_text = ?, sort_order = ? WHERE id = ? AND product_id = ?', [
                mb_substr(trim((string) $alt), 0, 250), (int) ($_POST['order'][$imgId] ?? 0), (int) $imgId, $productId,
            ]);
        }
        if (!empty($_POST['delete'])) {
            $img = DB::one('SELECT * FROM product_images WHERE id = ? AND product_id = ?', [(int) $_POST['delete'], $productId]);
            if ($img) {
                ImageUploader::delete($img['path_large'], $img['path_small']);
                DB::exec('DELETE FROM product_images WHERE id = ?', [$img['id']]);
                Audit::log('image_deleted', 'product', $productId, 'image #' . $img['id']);
            }
        }
        flash('success', 'Images updated.');
        redirect("/admin/products/$productId/edit#images");
    }

    public function status(string $id): void
    {
        Auth::requireRole();
        $status = (string) ($_POST['status'] ?? '');
        $p = DB::one('SELECT id, name FROM products WHERE id = ?', [(int) $id]);
        if ($p && in_array($status, ['draft', 'published', 'archived'], true)) {
            DB::update('products', ['status' => $status, 'updated_at' => now()], 'id = ?', [$p['id']]);
            Audit::log('product_' . $status, 'product', (int) $p['id'], $p['name']);
            flash('success', '“' . $p['name'] . '” is now ' . $status . '.');
        }
        redirect('/admin/products');
    }

    public function purgeDemo(): void
    {
        Auth::requireRole();
        $ids = array_column(DB::all('SELECT id FROM products WHERE is_demo = 1'), 'id');
        foreach ($ids as $pid) {
            foreach (Products::images((int) $pid) as $img) {
                ImageUploader::delete($img['path_large'], $img['path_small']);
            }
            DB::exec('DELETE FROM product_images WHERE product_id = ?', [$pid]);
            DB::exec('DELETE FROM promotion_products WHERE product_id = ?', [$pid]);
            DB::exec('DELETE FROM products WHERE id = ?', [$pid]);
        }
        Audit::log('demo_products_deleted', 'product', null, count($ids) . ' demo products removed');
        flash('success', count($ids) . ' demo products removed.');
        redirect('/admin/products');
    }
}
