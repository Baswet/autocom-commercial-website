<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\DB;
use App\Core\Icons;
use App\Core\ImageUploader;
use App\Core\Router;
use App\Core\Settings;
use App\Core\Validator;
use App\Core\View;

/** Categories, hero slides, promotions and business settings. */
final class ContentController
{
    /* ---------- Categories ---------- */

    public function categories(): void
    {
        Auth::requireRole();
        $all = DB::all('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count FROM categories c ORDER BY sort_order, name');
        $rows = [];
        foreach ($all as $c) {
            if ($c['parent_id']) {
                continue;
            }
            $rows[] = $c;
            foreach ($all as $ch) {
                if ((int) $ch['parent_id'] === (int) $c['id']) {
                    $ch['is_child'] = true;
                    $rows[] = $ch;
                }
            }
        }
        foreach ($all as $c) { // orphans (parent removed)
            if ($c['parent_id'] && !in_array($c['id'], array_column($rows, 'id'), true)) {
                $rows[] = $c;
            }
        }
        $edit = !empty($_GET['edit']) ? DB::one('SELECT * FROM categories WHERE id = ?', [(int) $_GET['edit']]) : null;
        View::render('admin/categories', ['meta' => ['title' => 'Categories'], 'rows' => $rows, 'edit' => $edit, 'icons' => Icons::names(),
            'parents' => array_values(array_filter($all, fn ($c) => !$c['parent_id']))]);
    }

    public function saveCategory(string $id = ''): void
    {
        Auth::requireRole();
        $id = (int) $id;
        $v = new Validator($_POST, ['name' => 'required|max:120', 'description' => 'max:1000', 'icon' => 'max:40', 'sort_order' => 'int', 'seo_title' => 'max:160', 'seo_description' => 'max:300', 'parent_id' => 'int', 'filter_keys' => 'max:400']);
        if ($v->fails()) {
            $v->flashBack();
            redirect('/admin/categories' . ($id ? "?edit=$id" : ''));
        }
        $c = $v->clean;
        $slug = slugify($c['name']);
        $n = 2;
        $base = $slug;
        while (DB::value('SELECT id FROM categories WHERE slug = ? AND id <> ?', [$slug, $id])) {
            $slug = $base . '-' . $n++;
        }
        $data = [
            'name' => $c['name'], 'slug' => $slug, 'description' => $c['description'],
            'icon' => in_array($c['icon'], Icons::names(), true) ? $c['icon'] : 'grid',
            'sort_order' => (int) ($c['sort_order'] ?? 0), 'is_published' => !empty($_POST['is_published']) ? 1 : 0,
            'seo_title' => $c['seo_title'], 'seo_description' => $c['seo_description'], 'updated_at' => now(),
            'parent_id' => ($c['parent_id'] && (int) $c['parent_id'] !== $id && DB::value('SELECT id FROM categories WHERE id = ? AND parent_id IS NULL', [(int) $c['parent_id']])) ? (int) $c['parent_id'] : null,
            'filter_keys' => $c['filter_keys'],
        ];
        if (!empty($_FILES['image']['name'])) {
            $r = ImageUploader::handle($_FILES['image'], 'categories', 1200, 640);
            if ($r['ok']) {
                $data['image_path'] = $r['small'];
            } else {
                flash('error', 'Image: ' . $r['error']);
            }
        }
        if ($id) {
            DB::update('categories', $data, 'id = ?', [$id]);
            Audit::log('category_updated', 'category', $id, $data['name']);
        } else {
            $id = DB::insert('categories', $data + ['created_at' => now()]);
            Audit::log('category_created', 'category', $id, $data['name']);
        }
        flash('success', 'Category saved.');
        redirect('/admin/categories');
    }

    public function deleteCategory(string $id): void
    {
        Auth::requireRole();
        $cat = DB::one('SELECT * FROM categories WHERE id = ?', [(int) $id]);
        if ($cat) {
            if (DB::value('SELECT COUNT(*) FROM products WHERE category_id = ?', [$cat['id']])) {
                flash('error', 'Move or archive the products in “' . $cat['name'] . '” before deleting it. You can unpublish it instead.');
            } else {
                DB::exec('DELETE FROM categories WHERE id = ?', [$cat['id']]);
                Audit::log('category_deleted', 'category', (int) $cat['id'], $cat['name']);
                flash('success', 'Category deleted.');
            }
        }
        redirect('/admin/categories');
    }

    /* ---------- Hero slides ---------- */

    public function hero(): void
    {
        Auth::requireRole();
        $edit = !empty($_GET['edit']) ? DB::one('SELECT * FROM hero_slides WHERE id = ?', [(int) $_GET['edit']]) : null;
        View::render('admin/hero', ['meta' => ['title' => 'Hero slides'], 'rows' => DB::all('SELECT * FROM hero_slides ORDER BY sort_order, id'), 'edit' => $edit]);
    }

    public function saveHero(string $id = ''): void
    {
        Auth::requireRole();
        $id = (int) $id;
        $v = new Validator($_POST, [
            'eyebrow' => 'max:80', 'headline' => 'required|max:160', 'body' => 'max:400',
            'primary_label' => 'max:60', 'primary_url' => 'max:255', 'secondary_label' => 'max:60', 'secondary_url' => 'max:255',
            'image_alt' => 'max:200', 'sort_order' => 'int',
        ]);
        foreach (['primary_url', 'secondary_url'] as $f) {
            // Only internal links (prevents redirect/phishing destinations in hero buttons).
            if (!empty($v->clean[$f]) && !preg_match('#^/(?!/)[A-Za-z0-9/_\-?=&.%]*$#', $v->clean[$f])) {
                $v->errors[$f] = 'Use an internal link starting with /, e.g. /shop';
            }
        }
        if ($v->fails()) {
            $v->flashBack();
            redirect('/admin/hero' . ($id ? "?edit=$id" : ''));
        }
        $c = $v->clean;
        $data = [
            'eyebrow' => $c['eyebrow'], 'headline' => $c['headline'], 'body' => $c['body'],
            'primary_label' => $c['primary_label'], 'primary_url' => $c['primary_url'],
            'secondary_label' => $c['secondary_label'], 'secondary_url' => $c['secondary_url'],
            'image_alt' => $c['image_alt'], 'sort_order' => (int) ($c['sort_order'] ?? 0),
            'is_active' => !empty($_POST['is_active']) ? 1 : 0, 'updated_at' => now(),
            'placement' => in_array($_POST['placement'] ?? '', ['hero', 'side', 'strip'], true) ? $_POST['placement'] : 'hero',
            'theme' => in_array($_POST['theme'] ?? '', ['', 'gaming', 'dark', 'blue', 'light'], true) ? (($_POST['theme'] ?? '') ?: null) : null,
        ];
        if (!empty($_FILES['image']['name'])) {
            $r = ImageUploader::handle($_FILES['image'], 'hero', 1400, 800);
            if ($r['ok']) {
                $data['image_path'] = $r['large'];
            } else {
                flash('error', 'Image: ' . $r['error']);
            }
        }
        if ($id) {
            DB::update('hero_slides', $data, 'id = ?', [$id]);
        } else {
            $id = DB::insert('hero_slides', $data + ['created_at' => now()]);
        }
        Audit::log('hero_saved', 'hero_slide', $id, $data['headline']);
        flash('success', 'Slide saved.');
        redirect('/admin/hero');
    }

    public function deleteHero(string $id): void
    {
        Auth::requireRole();
        DB::exec('DELETE FROM hero_slides WHERE id = ?', [(int) $id]);
        Audit::log('hero_deleted', 'hero_slide', (int) $id);
        flash('success', 'Slide deleted.');
        redirect('/admin/hero');
    }

    /* ---------- Promotions ---------- */

    public function promotions(): void
    {
        Auth::requireRole();
        $edit = !empty($_GET['edit']) ? DB::one('SELECT * FROM promotions WHERE id = ?', [(int) $_GET['edit']]) : null;
        $linked = $edit ? DB::all('SELECT pp.*, p.name, p.price FROM promotion_products pp JOIN products p ON p.id = pp.product_id WHERE pp.promotion_id = ?', [$edit['id']]) : [];
        View::render('admin/promotions', [
            'meta' => ['title' => 'Promotions'],
            'rows' => DB::all('SELECT pr.*, (SELECT COUNT(*) FROM promotion_products pp WHERE pp.promotion_id = pr.id) AS product_count FROM promotions pr ORDER BY id DESC'),
            'edit' => $edit,
            'linked' => $linked,
            'products' => DB::all("SELECT id, name, price FROM products WHERE status <> 'archived' ORDER BY name"),
        ]);
    }

    public function savePromotion(string $id = ''): void
    {
        Auth::requireRole();
        $id = (int) $id;
        $v = new Validator($_POST, ['title' => 'required|max:160', 'description' => 'max:500', 'starts_at' => 'max:20', 'ends_at' => 'max:20']);
        $dates = [];
        foreach (['starts_at', 'ends_at'] as $f) {
            $raw = $v->clean[$f] ?? null;
            if ($raw && !($ts = strtotime($raw))) {
                $v->errors[$f] = 'Enter a valid date.';
            }
            $dates[$f] = $raw ? date('Y-m-d H:i:s', strtotime($raw) + ($f === 'ends_at' && strlen($raw) <= 10 ? 86399 : 0)) : null;
        }
        if ($v->fails()) {
            $v->flashBack();
            redirect('/admin/promotions' . ($id ? "?edit=$id" : ''));
        }
        $data = ['title' => $v->clean['title'], 'description' => $v->clean['description'], 'starts_at' => $dates['starts_at'], 'ends_at' => $dates['ends_at'], 'is_approved' => !empty($_POST['is_approved']) ? 1 : 0, 'updated_at' => now()];
        if ($id) {
            DB::update('promotions', $data, 'id = ?', [$id]);
        } else {
            $id = DB::insert('promotions', $data + ['created_at' => now()]);
        }
        // Linked products with a genuine previous price (must be higher than the current price).
        if (isset($_POST['link_product']) && (int) $_POST['link_product'] > 0) {
            $pid = (int) $_POST['link_product'];
            $prev = is_numeric($_POST['previous_price'] ?? '') ? (float) $_POST['previous_price'] : null;
            $cur = DB::value('SELECT price FROM products WHERE id = ?', [$pid]);
            if ($prev !== null && ($cur === null || $prev <= (float) $cur)) {
                flash('error', 'The previous price must be higher than the product’s current price, and the product must have a price.');
            } else {
                DB::exec('DELETE FROM promotion_products WHERE promotion_id = ? AND product_id = ?', [$id, $pid]);
                DB::insert('promotion_products', ['promotion_id' => $id, 'product_id' => $pid, 'previous_price' => $prev]);
            }
        }
        if (!empty($_POST['unlink'])) {
            DB::exec('DELETE FROM promotion_products WHERE promotion_id = ? AND id = ?', [$id, (int) $_POST['unlink']]);
        }
        Audit::log('promotion_saved', 'promotion', $id, $data['title'] . ($data['is_approved'] ? ' (approved)' : ' (not approved)'));
        flash('success', 'Promotion saved.');
        redirect('/admin/promotions?edit=' . $id);
    }

    public function deletePromotion(string $id): void
    {
        Auth::requireRole();
        DB::exec('DELETE FROM promotion_products WHERE promotion_id = ?', [(int) $id]);
        DB::exec('DELETE FROM promotions WHERE id = ?', [(int) $id]);
        Audit::log('promotion_deleted', 'promotion', (int) $id);
        flash('success', 'Promotion deleted.');
        redirect('/admin/promotions');
    }

    /* ---------- Business settings ---------- */

    public function settings(): void
    {
        Auth::requireRole();
        View::render('admin/settings', ['meta' => ['title' => 'Business info'], 'fields' => Settings::FIELDS, 'values' => Settings::all()]);
    }

    public function saveSettings(): void
    {
        Auth::requireRole();
        $errors = [];
        $changed = [];
        foreach (Settings::FIELDS as $group) {
            foreach ($group as $key => [$label, $type]) {
                $val = trim(str_replace("\0", '', (string) ($_POST['s'][$key] ?? '')));
                $max = $type === 'textarea' ? 5000 : 300;
                if (mb_strlen($val) > $max) {
                    $errors[] = "$label is too long.";
                    continue;
                }
                if ($val !== '' && $type === 'url' && !(filter_var($val, FILTER_VALIDATE_URL) && preg_match('#^https://#i', $val))) {
                    $errors[] = "$label must be a full https:// link.";
                    continue;
                }
                if ($val !== '' && $type === 'email' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "$label is not a valid email.";
                    continue;
                }
                if ($val !== '' && $type === 'tel' && !preg_match('/^\+?[0-9 ()-]{9,20}$/', $val)) {
                    $errors[] = "$label is not a valid phone number.";
                    continue;
                }
                $verified = !empty($_POST['v'][$key]) && $val !== '';
                if (Settings::get($key) !== ($val ?: null) || Settings::isVerified($key) !== $verified) {
                    $changed[] = $key . ($verified ? ' ✓' : '');
                }
                Settings::set($key, $val === '' ? null : $val, $verified);
            }
        }
        if ($changed) {
            Audit::log('settings_updated', 'settings', null, implode(', ', $changed));
        }
        $errors ? flash('error', implode(' ', $errors)) : flash('success', 'Business information saved.');
        redirect('/admin/settings');
    }
}
