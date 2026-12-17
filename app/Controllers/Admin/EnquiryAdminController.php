<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\EnquiryController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\DB;
use App\Core\Router;
use App\Core\View;

final class EnquiryAdminController
{
    public const STATUSES = ['new' => 'New', 'in_progress' => 'In progress', 'resolved' => 'Resolved'];

    private function filtered(): array
    {
        $where = ['1=1'];
        $params = [];
        if (isset(self::STATUSES[$_GET['status'] ?? ''])) {
            $where[] = 'status = ?';
            $params[] = $_GET['status'];
        }
        if (isset(EnquiryController::TYPES[$_GET['type'] ?? ''])) {
            $where[] = 'type = ?';
            $params[] = $_GET['type'];
        }
        $q = trim((string) ($_GET['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR reference LIKE ? OR message LIKE ? OR product_interest LIKE ?)';
            array_push($params, ...array_fill(0, 6, "%$q%"));
        }
        return [implode(' AND ', $where), $params, $q];
    }

    public function index(): void
    {
        Auth::requireRole();
        [$w, $params, $q] = $this->filtered();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $per = 30;
        $total = (int) DB::value("SELECT COUNT(*) FROM enquiries WHERE $w", $params);
        View::render('admin/enquiries/index', [
            'meta' => ['title' => 'Enquiries'],
            'rows' => DB::all("SELECT * FROM enquiries WHERE $w ORDER BY created_at DESC, id DESC LIMIT $per OFFSET " . (($page - 1) * $per), $params),
            'total' => $total, 'page' => $page, 'pages' => max(1, (int) ceil($total / $per)),
            'filters' => ['q' => $q, 'status' => $_GET['status'] ?? '', 'type' => $_GET['type'] ?? ''],
        ]);
    }

    public function show(string $id): void
    {
        Auth::requireRole();
        $e = DB::one('SELECT * FROM enquiries WHERE id = ?', [(int) $id]);
        if (!$e) {
            Router::notFound();
        }
        Audit::log('enquiry_viewed', 'enquiry', (int) $e['id'], $e['reference']);
        View::render('admin/enquiries/show', [
            'meta' => ['title' => 'Enquiry ' . $e['reference']],
            'e' => $e,
            'items' => DB::all('SELECT * FROM enquiry_items WHERE enquiry_id = ?', [$e['id']]),
            'notes' => DB::all('SELECT n.*, u.name AS user_name FROM enquiry_notes n LEFT JOIN users u ON u.id = n.user_id WHERE enquiry_id = ? ORDER BY n.id', [$e['id']]),
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireRole();
        $e = DB::one('SELECT * FROM enquiries WHERE id = ?', [(int) $id]);
        if (!$e) {
            Router::notFound();
        }
        $status = (string) ($_POST['status'] ?? '');
        if (isset(self::STATUSES[$status]) && $status !== $e['status']) {
            DB::update('enquiries', ['status' => $status, 'updated_at' => now()], 'id = ?', [$e['id']]);
            Audit::log('enquiry_status', 'enquiry', (int) $e['id'], $e['reference'] . ': ' . $e['status'] . ' → ' . $status);
        }
        $note = trim((string) ($_POST['note'] ?? ''));
        if ($note !== '') {
            DB::insert('enquiry_notes', ['enquiry_id' => $e['id'], 'user_id' => Auth::id(), 'note' => mb_substr($note, 0, 2000), 'created_at' => now()]);
        }
        flash('success', 'Enquiry updated.');
        redirect('/admin/enquiries/' . $e['id']);
    }

    /** CSV export (owner only, audited). Cells are neutralised against spreadsheet formula injection. */
    public function export(): void
    {
        Auth::requireRole();
        [$w, $params] = $this->filtered();
        $rows = DB::all("SELECT reference, created_at, type, status, name, phone, email, product_interest, message FROM enquiries WHERE $w ORDER BY created_at DESC", $params);
        Audit::log('enquiries_exported', 'enquiry', null, count($rows) . ' rows');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="autocom-enquiries-' . date('Ymd-His') . '.csv"');
        header('Cache-Control: no-store');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Reference', 'Received', 'Type', 'Status', 'Name', 'Phone', 'Email', 'Product', 'Message'], ',', '"', '\\');
        foreach ($rows as $r) {
            fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v, array_values($r)), ',', '"', '\\');
        }
        fclose($out);
    }
}
