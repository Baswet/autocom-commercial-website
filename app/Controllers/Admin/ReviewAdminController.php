<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\DB;
use App\Core\View;

/** Review moderation: approve, reject or delete customer reviews. */
final class ReviewAdminController
{
    public const STATUSES = ['pending' => 'Waiting', 'approved' => 'Approved', 'rejected' => 'Rejected'];

    public function index(): void
    {
        Auth::requireRole();
        $status = isset(self::STATUSES[$_GET['status'] ?? '']) ? $_GET['status'] : 'pending';
        View::render('admin/reviews/index', [
            'meta' => ['title' => 'Reviews'],
            'status' => $status,
            'counts' => array_column(DB::all('SELECT status, COUNT(*) AS n FROM reviews GROUP BY status'), 'n', 'status'),
            'rows' => DB::all('SELECT r.*, c.name AS customer_name, c.email AS customer_email, p.name AS product_name, p.slug AS product_slug
                FROM reviews r JOIN customers c ON c.id = r.customer_id JOIN products p ON p.id = r.product_id
                WHERE r.status = ? ORDER BY r.updated_at DESC, r.id DESC LIMIT 200', [$status]),
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireRole();
        $r = DB::one('SELECT * FROM reviews WHERE id = ?', [(int) $id]);
        if (!$r) {
            redirect('/admin/reviews');
        }
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'delete') {
            DB::exec('DELETE FROM reviews WHERE id = ?', [(int) $id]);
            Audit::log('review_deleted', 'review', (int) $id);
            flash('success', 'Review deleted.');
        } elseif (in_array($action, ['approved', 'rejected', 'pending'], true)) {
            DB::update('reviews', ['status' => $action, 'admin_note' => mb_substr(trim((string) ($_POST['admin_note'] ?? '')), 0, 255) ?: null, 'updated_at' => now()], 'id = ?', [(int) $id]);
            Audit::log('review_' . $action, 'review', (int) $id);
            flash('success', 'Review ' . strtolower(self::STATUSES[$action]) . '.');
        }
        redirect('/admin/reviews?status=' . ($r['status'] ?? 'pending'));
    }
}
