<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Cart;
use App\Core\Customer;
use App\Core\DB;
use App\Core\RateLimiter;
use App\Core\Router;
use App\Core\Settings;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\Products;

/** Cart, checkout and order confirmation. No online payment: orders are confirmed by phone. */
final class ShopController
{
    public const PAYMENT = [
        'pay_on_collection' => 'Pay at the shop when you collect',
        'pay_on_delivery' => 'Pay on delivery',
    ];
    public const STATUSES = [
        'pending' => 'Awaiting confirmation',
        'confirmed' => 'Confirmed',
        'processing' => 'Being prepared',
        'ready' => 'Ready for collection',
        'out_for_delivery' => 'Out for delivery',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    private function wantsJson(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
    }

    private function json(array $data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public function cart(): void
    {
        $s = Cart::summary();
        View::render('pages/cart', [
            'meta' => ['title' => 'Cart | ' . brand_name(), 'noindex' => true, 'canonical' => '/cart'],
            'cart' => $s,
            'recent' => Products::byIdsOrdered(array_slice($_SESSION['recent'] ?? [], 0, 12)),
            'featured' => $s['lines'] ? [] : Products::rail(['flag' => 'featured'], 12),
            'breadcrumbs' => [['Home', '/'], ['Cart', null]],
        ]);
    }

    public function add(): void
    {
        $id = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, min(Cart::MAX_QTY, (int) ($_POST['qty'] ?? 1)));
        $p = Products::byIds([$id])[$id] ?? null;
        if (!$p) {
            if ($this->wantsJson()) {
                $this->json(['ok' => false, 'message' => 'This product is no longer available.'], 404);
            }
            redirect('/cart');
        }
        if (stock_info($p)['state'] === 'out_of_stock') {
            $msg = 'Sorry, “' . $p['name'] . '” is out of stock. Contact us and we’ll tell you when it’s back.';
            if ($this->wantsJson()) {
                $this->json(['ok' => false, 'message' => $msg], 409);
            }
            flash('error', $msg);
            redirect('/product/' . $p['slug']);
        }
        $ok = Cart::add($id, $qty);
        $msg = $ok ? 'Added to cart: ' . $p['name'] : 'Your cart is full. Please check out first.';
        if ($this->wantsJson()) {
            $this->json(['ok' => $ok, 'message' => $msg, 'count' => Cart::count()]);
        }
        flash($ok ? 'success' : 'error', $msg);
        $back = (string) ($_POST['return'] ?? '/cart');
        redirect(str_starts_with($back, '/') && !str_starts_with($back, '//') ? $back : '/cart');
    }

    public function update(): void
    {
        foreach ((array) ($_POST['qty'] ?? []) as $id => $n) {
            Cart::set((int) $id, (int) $n);
        }
        if (isset($_POST['inc'])) {
            $id = (int) $_POST['inc'];
            Cart::set($id, (Cart::raw()[$id] ?? 0) + 1);
        }
        if (isset($_POST['dec'])) {
            $id = (int) $_POST['dec'];
            Cart::set($id, (Cart::raw()[$id] ?? 0) - 1);
        }
        if (isset($_POST['remove'])) {
            Cart::remove((int) $_POST['remove']);
            flash('success', 'Item removed from your cart.');
        }
        // Save for later: move the line to the customer's saved items (needs an account).
        if (isset($_POST['later'])) {
            $id = (int) $_POST['later'];
            if (!\App\Core\Customer::id()) {
                flash('info', 'Sign in to save items for later. Your cart is kept.');
                redirect('/account/login?return=' . rawurlencode('/cart'));
            }
            if (\App\Repositories\Products::byIds([$id])) {
                if (!\App\Core\DB::value('SELECT id FROM wishlist WHERE customer_id = ? AND product_id = ?', [\App\Core\Customer::id(), $id])) {
                    \App\Core\DB::insert('wishlist', ['customer_id' => \App\Core\Customer::id(), 'product_id' => $id, 'created_at' => now()]);
                }
                Cart::remove($id);
                flash('success', 'Moved to your saved items.');
            }
        }
        if ($this->wantsJson()) {
            $this->json(['ok' => true, 'count' => Cart::count()]);
        }
        redirect('/cart');
    }

    /** Copy the cart into the existing quotation list (for businesses that need a formal quote). */
    public function toQuote(): void
    {
        $q = $_SESSION['quote'] ?? [];
        foreach (Cart::raw() as $id => $n) {
            $q[$id] = min(99, ($q[$id] ?? 0) + $n);
        }
        $_SESSION['quote'] = array_slice($q, 0, 30, true);
        flash('success', 'Your cart items were added to a quotation request.');
        redirect('/quote');
    }

    public function checkout(): void
    {
        $s = Cart::summary();
        if (!$s['lines']) {
            flash('info', 'Your cart is empty.');
            redirect('/cart');
        }
        View::render('pages/checkout', [
            'meta' => ['title' => 'Checkout | ' . brand_name(), 'noindex' => true, 'canonical' => '/checkout'],
            'cart' => $s,
            'customer' => Customer::user(),
            'deliveryFee' => self::deliveryFee(),
            'payment' => self::PAYMENT,
            'formStarted' => time(),
        ], 'layouts/checkout');
    }

    public static function deliveryFee(): ?float
    {
        $v = Settings::public('delivery_fee');
        return $v !== null && is_numeric(str_replace(',', '', $v)) ? (float) str_replace(',', '', $v) : null;
    }

    public function placeOrder(): void
    {
        $s = Cart::summary();
        if (!$s['lines']) {
            redirect('/cart');
        }
        if (!empty($_POST['website'])) { // honeypot
            redirect('/cart');
        }
        $bucket = 'order:' . ip_hash();
        if (RateLimiter::tooMany($bucket, 8, 3600)) {
            flash('error', 'You have placed several orders recently. Please call or WhatsApp us to continue.');
            redirect('/checkout');
        }
        $rules = [
            'name' => 'required|max:120',
            'phone' => 'required|phone',
            'email' => 'email|max:190',
            'delivery_method' => 'required|in:pickup,delivery',
            'payment_method' => 'required|in:' . implode(',', array_keys(self::PAYMENT)),
            'town' => 'max:80',
            'address' => 'max:255',
            'notes' => 'max:1000',
            'consent' => 'required',
        ];
        $v = new Validator($_POST, $rules, ['delivery_method' => 'delivery option', 'payment_method' => 'payment option']);
        if (($_POST['delivery_method'] ?? '') === 'delivery') {
            foreach (['town' => 'Town', 'address' => 'Delivery address'] as $k => $label) {
                if (trim((string) ($_POST[$k] ?? '')) === '') {
                    $v->errors[$k] = "$label is required for delivery.";
                }
            }
        }
        if ($v->fails()) {
            if (isset($v->errors['consent'])) {
                $v->errors['consent'] = 'Please confirm we may contact you about this order.';
            }
            $v->flashBack();
            flash('error', 'Please check the highlighted fields.');
            redirect('/checkout');
        }
        $c = $v->clean;
        $ref = 'AC' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $fee = $c['delivery_method'] === 'delivery' ? self::deliveryFee() : 0.0;
        $customerId = Customer::id();

        DB::transaction(function () use ($c, $ref, $s, $fee, $customerId) {
            $oid = DB::insert('orders', [
                'reference' => $ref, 'customer_id' => $customerId, 'name' => $c['name'], 'phone' => $c['phone'], 'email' => $c['email'],
                'delivery_method' => $c['delivery_method'], 'town' => $c['town'], 'address' => $c['address'],
                'payment_method' => $c['payment_method'], 'notes' => $c['notes'],
                'items_subtotal' => $s['subtotal'], 'unpriced_items' => $s['unpriced'], 'delivery_fee' => $fee,
                'status' => 'pending', 'ip_hash' => ip_hash(), 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($s['lines'] as $l) {
                DB::insert('order_items', ['order_id' => $oid, 'product_id' => $l['p']['id'], 'product_name' => $l['p']['name'], 'product_slug' => $l['p']['slug'],
                    'unit_price' => $l['unit'], 'quantity' => $l['qty']]);
                // Products with a maintained stock count lose the ordered units (never below zero).
                DB::exec('UPDATE products SET stock_qty = CASE WHEN stock_qty > ? THEN stock_qty - ? ELSE 0 END WHERE id = ? AND stock_qty IS NOT NULL', [(int) $l['qty'], (int) $l['qty'], (int) $l['p']['id']]);
            }
        });
        if ($customerId) {
            DB::update('customers', array_filter(['phone' => $c['phone'], 'town' => $c['town'], 'address' => $c['address'], 'updated_at' => now()]), 'id = ? AND (phone IS NULL OR town IS NULL OR address IS NULL)', [$customerId]);
        }
        RateLimiter::hit($bucket);
        Cart::clear();
        $_SESSION['guest_orders'][] = $ref;
        $_SESSION['guest_orders'] = array_slice(array_unique($_SESSION['guest_orders']), -10);
        redirect('/order/' . $ref);
    }

    /** Confirmation page: visible only to the session that placed it or the owning customer. */
    public function confirmation(string $ref): void
    {
        $o = self::findOwned($ref);
        if (!$o) {
            Router::notFound();
        }
        View::render('pages/order-confirmation', [
            'meta' => ['title' => 'Order received | ' . brand_name(), 'noindex' => true],
            'o' => $o,
            'items' => DB::all('SELECT * FROM order_items WHERE order_id = ?', [$o['id']]),
        ]);
    }

    public static function findOwned(string $ref): ?array
    {
        $ref = strtoupper($ref);
        $o = DB::one('SELECT * FROM orders WHERE reference = ?', [$ref]);
        if (!$o) {
            return null;
        }
        $mine = ($o['customer_id'] && (int) $o['customer_id'] === Customer::id())
            || (!$o['customer_id'] && in_array($ref, $_SESSION['guest_orders'] ?? [], true))
            || (in_array($ref, $_SESSION['guest_orders'] ?? [], true) && !Customer::id());
        return $mine ? $o : null;
    }
}
