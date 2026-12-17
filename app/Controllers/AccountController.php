<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Customer;
use App\Core\DB;
use App\Core\RateLimiter;
use App\Core\Router;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\Products;

final class AccountController
{
    private function safeReturn(): string
    {
        $r = (string) ($_GET['return'] ?? $_POST['return'] ?? '/account');
        return preg_match('#^/(?!/)[A-Za-z0-9/_\-?=&%.]*$#', $r) ? $r : '/account';
    }

    public function loginForm(): void
    {
        if (Customer::user()) {
            redirect($this->safeReturn());
        }
        View::render('pages/account/login', [
            'meta' => ['title' => 'Sign in | ' . brand_name(), 'noindex' => true],
            'return' => $this->safeReturn(),
        ], 'layouts/checkout');
    }

    public function login(): void
    {
        $r = Customer::attempt((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''));
        if (!$r['ok']) {
            $_SESSION['_old'] = ['email' => (string) ($_POST['email'] ?? '')];
            flash('error', $r['error']);
            redirect('/account/login?return=' . rawurlencode($this->safeReturn()));
        }
        flash('success', 'Welcome back, ' . (Customer::user()['name'] ?? '') . '.');
        redirect($this->safeReturn());
    }

    public function registerForm(): void
    {
        if (Customer::user()) {
            redirect('/account');
        }
        View::render('pages/account/register', [
            'meta' => ['title' => 'Create an account | ' . brand_name(), 'noindex' => true],
            'return' => $this->safeReturn(),
        ], 'layouts/checkout');
    }

    public function register(): void
    {
        if (!empty($_POST['website'])) {
            redirect('/');
        }
        $bucket = 'register:' . ip_hash();
        if (RateLimiter::tooMany($bucket, 5, 3600)) {
            flash('error', 'Too many accounts were created from this connection. Please try again later.');
            redirect('/account/register');
        }
        $v = new Validator($_POST, [
            'name' => 'required|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'phone',
            'password' => 'required|min:8|max:200',
            'terms' => 'required',
        ], ['terms' => 'Agreement']);
        if (($_POST['password'] ?? '') !== ($_POST['password_confirm'] ?? '')) {
            $v->errors['password_confirm'] = 'Passwords do not match.';
        }
        if ($v->fails()) {
            $v->flashBack();
            flash('error', 'Please check the highlighted fields.');
            redirect('/account/register?return=' . rawurlencode($this->safeReturn()));
        }
        RateLimiter::hit($bucket);
        $r = Customer::register($v->clean['name'], $v->clean['email'], $v->clean['phone'], (string) $_POST['password']);
        if (!$r['ok']) {
            $v->flashBack();
            flash('error', $r['error']);
            redirect('/account/register');
        }
        flash('success', 'Your account is ready. Welcome to ' . brand_name() . '!');
        redirect($this->safeReturn());
    }

    public function logout(): void
    {
        Customer::logout();
        flash('success', 'You have signed out.');
        redirect('/');
    }

    public function overview(): void
    {
        $u = Customer::require('/account');
        View::render('pages/account/overview', [
            'meta' => ['title' => 'My account | ' . brand_name(), 'noindex' => true],
            'u' => $u,
            'section' => 'overview',
            'orders' => DB::all('SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC LIMIT 3', [$u['id']]),
            'wishCount' => (int) DB::value('SELECT COUNT(*) FROM wishlist WHERE customer_id = ?', [$u['id']]),
            'orderCount' => (int) DB::value('SELECT COUNT(*) FROM orders WHERE customer_id = ?', [$u['id']]),
        ]);
    }

    public function orders(): void
    {
        $u = Customer::require('/account/orders');
        $orders = DB::all('SELECT o.*, (SELECT SUM(quantity) FROM order_items i WHERE i.order_id = o.id) AS item_count,
            (SELECT product_name FROM order_items i WHERE i.order_id = o.id ORDER BY id LIMIT 1) AS first_item
            FROM orders o WHERE o.customer_id = ? ORDER BY o.created_at DESC', [$u['id']]);
        View::render('pages/account/orders', [
            'meta' => ['title' => 'My orders | ' . brand_name(), 'noindex' => true],
            'u' => $u, 'section' => 'orders', 'orders' => $orders,
        ]);
    }

    public function order(string $ref): void
    {
        $u = Customer::require('/account/orders');
        $o = DB::one('SELECT * FROM orders WHERE reference = ? AND customer_id = ?', [strtoupper($ref), $u['id']]);
        if (!$o) {
            Router::notFound();
        }
        $items = DB::all('SELECT i.*, (SELECT path_small FROM product_images pi WHERE pi.product_id = i.product_id ORDER BY sort_order, id LIMIT 1) AS thumb FROM order_items i WHERE i.order_id = ?', [$o['id']]);
        View::render('pages/account/order', [
            'meta' => ['title' => 'Order ' . $o['reference'] . ' | ' . brand_name(), 'noindex' => true],
            'u' => $u, 'section' => 'orders', 'o' => $o, 'items' => $items,
        ]);
    }

    public function wishlist(): void
    {
        $u = Customer::require('/account/wishlist');
        $ids = array_column(DB::all('SELECT product_id FROM wishlist WHERE customer_id = ? ORDER BY created_at DESC', [$u['id']]), 'product_id');
        View::render('pages/account/wishlist', [
            'meta' => ['title' => 'Saved items | ' . brand_name(), 'noindex' => true],
            'u' => $u, 'section' => 'wishlist', 'items' => Products::byIdsOrdered($ids),
        ]);
    }

    public function toggleWishlist(): void
    {
        $pid = (int) ($_POST['product_id'] ?? 0);
        $ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
        $back = (string) ($_POST['return'] ?? '/account/wishlist');
        $back = preg_match('#^/(?!/)#', $back) ? $back : '/account/wishlist';
        if (!Customer::id()) {
            if ($ajax) {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['ok' => false, 'login' => '/account/login?return=' . rawurlencode($back)]);
                return;
            }
            flash('info', 'Sign in to save items to your wishlist.');
            redirect('/account/login?return=' . rawurlencode($back));
        }
        $saved = false;
        if (Products::byIds([$pid])) {
            if (DB::value('SELECT id FROM wishlist WHERE customer_id = ? AND product_id = ?', [Customer::id(), $pid])) {
                DB::exec('DELETE FROM wishlist WHERE customer_id = ? AND product_id = ?', [Customer::id(), $pid]);
            } elseif ((int) DB::value('SELECT COUNT(*) FROM wishlist WHERE customer_id = ?', [Customer::id()]) < 200) {
                DB::insert('wishlist', ['customer_id' => Customer::id(), 'product_id' => $pid, 'created_at' => now()]);
                $saved = true;
            }
        }
        if ($ajax) {
            header('Content-Type: application/json');
            echo json_encode(['ok' => true, 'saved' => $saved]);
            return;
        }
        flash('success', $saved ? 'Saved to your wishlist.' : 'Removed from your wishlist.');
        redirect($back);
    }

    public function profile(): void
    {
        $u = Customer::require('/account/profile');
        View::render('pages/account/profile', [
            'meta' => ['title' => 'Account details | ' . brand_name(), 'noindex' => true],
            'u' => $u, 'section' => 'profile',
        ]);
    }

    public function saveProfile(): void
    {
        $u = Customer::require('/account/profile');
        if (($_POST['form'] ?? '') === 'password') {
            $row = DB::one('SELECT password_hash FROM customers WHERE id = ?', [$u['id']]);
            $new = (string) ($_POST['new_password'] ?? '');
            if (!password_verify((string) ($_POST['current_password'] ?? ''), $row['password_hash'])) {
                flash('error', 'Your current password is incorrect.');
            } elseif (mb_strlen($new) < 8 || $new !== ($_POST['new_password_confirm'] ?? '')) {
                flash('error', 'The new password must be at least 8 characters and match its confirmation.');
            } else {
                DB::update('customers', ['password_hash' => Auth::hash($new), 'updated_at' => now()], 'id = ?', [$u['id']]);
                flash('success', 'Your password has been changed.');
            }
            redirect('/account/profile');
        }
        $v = new Validator($_POST, ['name' => 'required|max:120', 'phone' => 'phone', 'town' => 'max:80', 'address' => 'max:255']);
        if ($v->fails()) {
            $v->flashBack();
            flash('error', 'Please check the highlighted fields.');
            redirect('/account/profile');
        }
        DB::update('customers', ['name' => $v->clean['name'], 'phone' => $v->clean['phone'], 'town' => $v->clean['town'], 'address' => $v->clean['address'], 'updated_at' => now()], 'id = ?', [$u['id']]);
        flash('success', 'Your details have been saved.');
        redirect('/account/profile');
    }
}
