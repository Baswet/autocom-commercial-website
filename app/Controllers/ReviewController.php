<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Customer;
use App\Core\DB;
use App\Core\RateLimiter;
use App\Core\Router;
use App\Core\Validator;
use App\Repositories\Products;
use App\Repositories\Reviews;

/** Signed-in customers rate and review products; reviews appear after staff approval. */
final class ReviewController
{
    public function submit(string $slug): void
    {
        $p = Products::findPublic($slug);
        if (!$p) {
            Router::notFound();
        }
        $back = '/product/' . $p['slug'] . '#reviews';
        $u = Customer::require('/product/' . $p['slug'] . '#write-review');
        $bucket = 'review:' . (int) $u['id'];
        if (RateLimiter::tooMany($bucket, 10, 3600)) {
            flash('error', 'You have sent several reviews recently. Please try again later.');
            redirect($back);
        }
        $v = new Validator($_POST, ['rating' => 'required|int|in:1,2,3,4,5', 'title' => 'max:120', 'body' => 'required|min:' . Reviews::MIN_BODY . '|max:2000'],
            ['rating' => 'star rating', 'body' => 'review']);
        if ($v->fails()) {
            $v->flashBack();
            flash('error', 'Please choose a star rating and write at least ' . Reviews::MIN_BODY . ' characters.');
            redirect('/product/' . $p['slug'] . '#write-review');
        }
        $data = [
            'rating' => (int) $v->clean['rating'], 'title' => $v->clean['title'] ?: null, 'body' => $v->clean['body'],
            'status' => 'pending', 'verified' => Reviews::boughtBy((int) $p['id'], (int) $u['id']) ? 1 : 0, 'updated_at' => now(),
        ];
        $mine = Reviews::mine((int) $p['id'], (int) $u['id']);
        if ($mine) {
            DB::update('reviews', $data, 'id = ?', [(int) $mine['id']]); // an edited review goes back for approval
        } else {
            DB::insert('reviews', $data + ['product_id' => (int) $p['id'], 'customer_id' => (int) $u['id'], 'created_at' => now()]);
        }
        RateLimiter::hit($bucket);
        flash('success', 'Thank you. Your review will appear once our team has checked it.');
        redirect($back);
    }
}
