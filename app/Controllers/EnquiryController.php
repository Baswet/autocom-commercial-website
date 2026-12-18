<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\DB;
use App\Core\RateLimiter;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\Products;

final class EnquiryController
{
    public const TYPES = [
        'product' => 'Product enquiry',
        'quotation' => 'Quotation request',
        'availability' => 'Stock / availability',
        'support' => 'Support question',
        'repair' => 'Repair or service request',
        'warranty' => 'Warranty claim',
        'order' => 'Question about an order',
        'business' => 'Business / bulk order',
        'other' => 'Something else',
        'newsletter' => 'Newsletter sign-up',
    ];

    public function contact(): void
    {
        $product = null;
        if (!empty($_GET['product'])) {
            $product = Products::findPublic((string) $_GET['product']);
        }
        View::render('pages/contact', [
            'meta' => ['title' => 'Contact us | ' . brand_name(), 'description' => 'Send ' . brand_name() . ' a message or find our shop.', 'canonical' => '/contact'],
            'types' => array_diff_key(self::TYPES, ['quotation' => 1, 'newsletter' => 1]),
            'product' => $product,
            'mode' => 'contact',
            'formStarted' => time(),
            'breadcrumbs' => [['Home', '/'], ['Contact us', null]],
        ]);
    }

    public function warranty(): void
    {
        View::render('pages/contact', [
            'meta' => ['title' => 'Warranty & repair requests | ' . brand_name(), 'description' => 'Report a fault, make a warranty claim or book a repair with ' . brand_name() . '.', 'canonical' => '/warranty'],
            'types' => array_diff_key(self::TYPES, ['quotation' => 1, 'newsletter' => 1]),
            'product' => null,
            'mode' => 'warranty',
            'formStarted' => time(),
            'breadcrumbs' => [['Home', '/'], ['Help Center', '/support'], ['Warranty & repairs', null]],
        ]);
    }

    /** Footer newsletter sign-up: stored as an enquiry so staff can see and export it. */
    public function newsletter(): void
    {
        $back = (string) ($_POST['return'] ?? '/');
        $back = (str_starts_with($back, '/') && !str_starts_with($back, '//')) ? $back : '/';
        $started = (int) ($_POST['_ts'] ?? 0);
        if (!empty($_POST['website']) || ($started > 0 && time() - $started < 2)) {
            redirect($back);
        }
        if (RateLimiter::tooMany('newsletter:' . ip_hash(), 5, 3600)) {
            flash('error', 'Please try again later.');
            redirect($back);
        }
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || empty($_POST['consent'])) {
            flash('error', 'Please enter a valid email address and tick the box to subscribe.');
            redirect($back);
        }
        $exists = DB::value("SELECT COUNT(*) FROM enquiries WHERE type = 'newsletter' AND email = ?", [$email]);
        if (!$exists) {
            DB::insert('enquiries', [
                'reference' => 'NL-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)),
                'type' => 'newsletter', 'name' => 'Newsletter subscriber', 'phone' => '', 'email' => $email,
                'product_interest' => null, 'message' => 'Newsletter sign-up from the website footer.',
                'consent' => 1, 'status' => 'new', 'ip_hash' => ip_hash(), 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        RateLimiter::hit('newsletter:' . ip_hash());
        flash('success', 'Thank you — you are subscribed to AutoCom news.');
        redirect($back);
    }

    public function submitContact(): void
    {
        $this->store('contact');
    }

    public function quote(): void
    {
        $items = Products::byIds(array_keys(quote_list()));
        // Drop items that are no longer visible.
        $_SESSION['quote'] = array_intersect_key(quote_list(), $items);
        View::render('pages/quote', [
            'meta' => ['title' => 'Your quotation list | ' . brand_name(), 'description' => 'Review products and request a quotation.', 'canonical' => '/quote', 'noindex' => true],
            'items' => $items,
            'qty' => quote_list(),
            'formStarted' => time(),
            'breadcrumbs' => [['Home', '/'], ['Quotation request', null]],
        ]);
    }

    public function quoteAdd(): void
    {
        $id = (int) ($_POST['product_id'] ?? 0);
        $items = Products::byIds([$id]);
        if ($items) {
            $q = quote_list();
            if (count($q) >= 30 && !isset($q[$id])) {
                flash('error', 'Your quotation list is full (30 products). Please send this request first.');
            } else {
                $q[$id] = min(99, ($q[$id] ?? 0) + 1);
                $_SESSION['quote'] = $q;
                flash('success', 'Added “' . $items[$id]['name'] . '” to your quotation list.');
            }
        }
        $back = (string) ($_POST['return'] ?? '/quote');
        redirect(str_starts_with($back, '/') ? $back : '/quote');
    }

    public function quoteUpdate(): void
    {
        $q = quote_list();
        foreach ((array) ($_POST['qty'] ?? []) as $id => $n) {
            $id = (int) $id;
            $n = (int) $n;
            if (!isset($q[$id])) {
                continue;
            }
            if ($n <= 0) {
                unset($q[$id]);
            } else {
                $q[$id] = min(99, $n);
            }
        }
        if (isset($_POST['remove'])) {
            unset($q[(int) $_POST['remove']]);
        }
        $_SESSION['quote'] = $q;
        redirect('/quote');
    }

    public function quoteSubmit(): void
    {
        if (!quote_list()) {
            flash('error', 'Your quotation list is empty.');
            redirect('/quote');
        }
        $this->store('quote');
    }

    private function store(string $source): void
    {
        $back = $source === 'quote' ? '/quote' : '/contact' . (!empty($_POST['product_slug']) ? '?product=' . rawurlencode((string) $_POST['product_slug']) : '');

        // Spam protection: hidden honeypot + minimum fill time; silently accept bots without storing.
        $started = (int) ($_POST['_ts'] ?? 0);
        if (!empty($_POST['website']) || ($started > 0 && time() - $started < 3)) {
            redirect($source === 'quote' ? '/quote?sent=1' : '/contact?sent=1');
        }
        $bucket = 'enquiry:' . ip_hash();
        if (RateLimiter::tooMany($bucket, 5, 3600)) {
            flash('error', 'You have sent several messages recently. Please wait a while, or call or WhatsApp us instead.');
            redirect($back);
        }

        $rules = [
            'name' => 'required|max:120',
            'phone' => 'required|phone',
            'email' => 'email|max:190',
            'message' => ($source === 'quote' ? '' : 'required|') . 'min:5|max:3000',
            'product_interest' => 'max:200',
            'consent' => 'required',
        ];
        if ($source !== 'quote') {
            $rules['type'] = 'required|in:' . implode(',', array_keys(self::TYPES));
        }
        $v = new Validator($_POST, $rules, ['consent' => 'Consent', 'product_interest' => 'Product of interest', 'type' => 'enquiry type']);
        if ($v->fails()) {
            if (isset($v->errors['consent'])) {
                $v->errors['consent'] = 'Please confirm we may contact you about this enquiry.';
            }
            $v->flashBack();
            flash('error', 'Please check the highlighted fields.');
            redirect($back);
        }
        $c = $v->clean;
        $ref = 'AC-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        $items = $source === 'quote' ? Products::byIds(array_keys(quote_list())) : [];

        DB::transaction(function () use ($c, $ref, $source, $items) {
            $id = DB::insert('enquiries', [
                'reference' => $ref,
                'type' => $source === 'quote' ? 'quotation' : $c['type'],
                'name' => $c['name'],
                'phone' => $c['phone'],
                'email' => $c['email'],
                'product_interest' => $c['product_interest'],
                'message' => $c['message'] ?? '(Quotation list submitted)',
                'consent' => 1,
                'status' => 'new',
                'ip_hash' => ip_hash(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            foreach ($items as $pid => $p) {
                DB::insert('enquiry_items', ['enquiry_id' => $id, 'product_id' => $pid, 'product_name' => $p['name'], 'quantity' => quote_list()[$pid] ?? 1]);
            }
        });
        RateLimiter::hit($bucket);
        if ($source === 'quote') {
            $_SESSION['quote'] = [];
        }
        $_SESSION['last_ref'] = $ref;
        redirect($source === 'quote' ? '/quote?sent=1' : '/contact?sent=1');
    }
}
