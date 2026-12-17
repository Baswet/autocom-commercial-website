<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\DB;
use App\Core\Validator;
use App\Core\View;

final class AuthController
{
    public function loginForm(): void
    {
        if (Auth::user()) {
            redirect('/admin');
        }
        View::render('admin/login', ['meta' => ['title' => 'Sign in | AutoCom admin']], 'layouts/admin-bare');
    }

    public function login(): void
    {
        $email = (string) ($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        if ($email === '' || $password === '' || strlen($password) > 1024) {
            flash('error', 'Enter your email and password.');
            redirect('/admin/login');
        }
        $r = Auth::attempt($email, $password);
        if (!$r['ok']) {
            $_SESSION['_old'] = ['email' => $email];
            flash('error', $r['error']);
            redirect('/admin/login');
        }
        redirect('/admin');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'You have signed out.');
        redirect('/admin/login');
    }

    public function account(): void
    {
        Auth::requireRole();
        View::render('admin/account', ['meta' => ['title' => 'My account'], 'user' => Auth::user()]);
    }

    public function changePassword(): void
    {
        Auth::requireRole();
        $user = DB::one('SELECT * FROM users WHERE id = ?', [Auth::id()]);
        $v = new Validator($_POST, ['current_password' => 'required', 'new_password' => 'required|min:12|max:200', 'confirm_password' => 'required']);
        if ($v->fails()) {
            $v->flashBack();
            redirect('/admin/account');
        }
        if (!password_verify((string) $_POST['current_password'], $user['password_hash'])) {
            $_SESSION['_errors'] = ['current_password' => 'Current password is incorrect.'];
            redirect('/admin/account');
        }
        if ($_POST['new_password'] !== $_POST['confirm_password']) {
            $_SESSION['_errors'] = ['confirm_password' => 'Passwords do not match.'];
            redirect('/admin/account');
        }
        DB::update('users', ['password_hash' => Auth::hash((string) $_POST['new_password']), 'updated_at' => now()], 'id = ?', [$user['id']]);
        session_regenerate_id(true);
        Audit::log('password_changed', 'user', (int) $user['id']);
        flash('success', 'Password updated.');
        redirect('/admin/account');
    }
}
