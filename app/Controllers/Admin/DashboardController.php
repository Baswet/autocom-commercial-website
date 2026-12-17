<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\DB;
use App\Core\Settings;
use App\Core\View;

final class DashboardController
{
    public function index(): void
    {
        Auth::requireRole();
        $required = ['business_name', 'phone', 'whatsapp_number', 'address_line', 'opening_hours'];
        $unverified = array_filter($required, fn ($k) => !Settings::isVerified($k) || !Settings::get($k));
        View::render('admin/dashboard', [
            'meta' => ['title' => 'Dashboard'],
            'stats' => [
                'published' => (int) DB::value("SELECT COUNT(*) FROM products WHERE status = 'published' AND is_demo = 0"),
                'drafts' => (int) DB::value("SELECT COUNT(*) FROM products WHERE status = 'draft'"),
                'demo' => (int) DB::value('SELECT COUNT(*) FROM products WHERE is_demo = 1'),
                'new_enquiries' => (int) DB::value("SELECT COUNT(*) FROM enquiries WHERE status = 'new'"),
                'open_enquiries' => (int) DB::value("SELECT COUNT(*) FROM enquiries WHERE status = 'in_progress'"),
                'no_image' => (int) DB::value("SELECT COUNT(*) FROM products p WHERE status = 'published' AND is_demo = 0 AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id = p.id)"),
                'no_price' => (int) DB::value("SELECT COUNT(*) FROM products WHERE status = 'published' AND is_demo = 0 AND price IS NULL"),
                'new_orders' => (int) DB::value("SELECT COUNT(*) FROM orders WHERE status = 'pending'"),
                'customers' => (int) DB::value('SELECT COUNT(*) FROM customers'),
                'catalogue' => (int) DB::value("SELECT COUNT(*) FROM products WHERE listing_type = 'catalogue' AND status = 'published'"),
                'categories' => (int) DB::value('SELECT COUNT(*) FROM categories WHERE is_published = 1'),
            ],
            'unverified' => $unverified,
            'latestOrders' => DB::all('SELECT id, reference, name, status, created_at FROM orders ORDER BY created_at DESC, id DESC LIMIT 6'),
            'latest' => DB::all('SELECT id, reference, name, type, status, created_at FROM enquiries ORDER BY created_at DESC, id DESC LIMIT 6'),
        ]);
    }

    public function audit(): void
    {
        Auth::requireRole();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $per = 50;
        $total = (int) DB::value('SELECT COUNT(*) FROM audit_log');
        View::render('admin/audit', [
            'meta' => ['title' => 'Activity log'],
            'rows' => DB::all('SELECT a.*, u.name AS user_name FROM audit_log a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per)),
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $per)),
        ]);
    }
}
