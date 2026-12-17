<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\ShopController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\DB;
use App\Core\Router;
use App\Core\View;

/** Orders placed through the cart, and the customer list. */
final class OrderAdminController
{
    public function index(): void
    {
        Auth::requireRole();
        $where = ['1=1'];
        $params = [];
        if (isset(ShopController::STATUSES[$_GET['status'] ?? ''])) {
            $where[] = 'o.status = ?';
            $params[] = $_GET['status'];
        }
        $q = trim((string) ($_GET['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(o.reference LIKE ? OR o.name LIKE ? OR o.phone LIKE ? OR o.email LIKE ?)';
            array_push($params, ...array_fill(0, 4, "%$q%"));
        }
        $w = implode(' AND ', $where);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $per = 30;
        $total = (int) DB::value("SELECT COUNT(*) FROM orders o WHERE $w", $params);
        View::render('admin/orders/index', [
            'meta' => ['title' => 'Orders'],
            'rows' => DB::all("SELECT o.*, (SELECT SUM(quantity) FROM order_items i WHERE i.order_id = o.id) AS item_count FROM orders o WHERE $w ORDER BY o.created_at DESC, o.id DESC LIMIT $per OFFSET " . (($page - 1) * $per), $params),
            'total' => $total, 'page' => $page, 'pages' => max(1, (int) ceil($total / $per)),
            'filters' => ['q' => $q, 'status' => $_GET['status'] ?? ''],
        ]);
    }

    public function show(string $id): void
    {
        Auth::requireRole();
        $o = DB::one('SELECT o.*, c.email AS account_email FROM orders o LEFT JOIN customers c ON c.id = o.customer_id WHERE o.id = ?', [(int) $id]);
        if (!$o) {
            Router::notFound();
        }
        Audit::log('order_viewed', 'order', (int) $o['id'], $o['reference']);
        View::render('admin/orders/show', [
            'meta' => ['title' => 'Order ' . $o['reference']],
            'o' => $o,
            'items' => DB::all('SELECT i.*, p.price AS current_price FROM order_items i LEFT JOIN products p ON p.id = i.product_id WHERE i.order_id = ?', [$o['id']]),
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireRole();
        $o = DB::one('SELECT * FROM orders WHERE id = ?', [(int) $id]);
        if (!$o) {
            Router::notFound();
        }
        $status = (string) ($_POST['status'] ?? $o['status']);
        if (!isset(ShopController::STATUSES[$status])) {
            $status = $o['status'];
        }
        $row = ['status' => $status, 'admin_note' => mb_substr(trim((string) ($_POST['admin_note'] ?? '')), 0, 3000) ?: null, 'updated_at' => now()];
        // Confirmed prices: the owner fills in prices agreed with the customer on the phone.
        $subtotal = 0.0;
        $unpriced = 0;
        foreach (DB::all('SELECT * FROM order_items WHERE order_id = ?', [$o['id']]) as $it) {
            $raw = $_POST['price'][$it['id']] ?? null;
            $price = ($raw !== null && $raw !== '' && is_numeric(str_replace(',', '', (string) $raw))) ? (float) str_replace(',', '', (string) $raw) : ($raw === '' ? null : $it['unit_price']);
            DB::update('order_items', ['unit_price' => $price], 'id = ?', [$it['id']]);
            $price === null ? $unpriced++ : $subtotal += (float) $price * (int) $it['quantity'];
        }
        $fee = $_POST['delivery_fee'] ?? '';
        $row['delivery_fee'] = $fee === '' ? null : (is_numeric($fee) ? (float) $fee : $o['delivery_fee']);
        $row['items_subtotal'] = $subtotal;
        $row['unpriced_items'] = $unpriced;
        DB::update('orders', $row, 'id = ?', [$o['id']]);
        Audit::log('order_updated', 'order', (int) $o['id'], $o['reference'] . ' → ' . $status);
        flash('success', 'Order updated.');
        redirect('/admin/orders/' . (int) $o['id']);
    }

    public function customers(): void
    {
        Auth::requireRole();
        $q = trim((string) ($_GET['q'] ?? ''));
        $params = [];
        $w = '1=1';
        if ($q !== '') {
            $w = '(c.name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)';
            $params = ["%$q%", "%$q%", "%$q%"];
        }
        View::render('admin/orders/customers', [
            'meta' => ['title' => 'Customers'],
            'rows' => DB::all("SELECT c.id, c.name, c.email, c.phone, c.town, c.created_at, c.last_login_at,
                (SELECT COUNT(*) FROM orders o WHERE o.customer_id = c.id) AS orders,
                (SELECT COUNT(*) FROM wishlist w WHERE w.customer_id = c.id) AS saved
                FROM customers c WHERE $w ORDER BY c.created_at DESC LIMIT 200", $params),
            'q' => $q,
        ]);
    }
}
