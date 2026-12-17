<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\ContentController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\EnquiryAdminController;
use App\Controllers\Admin\ProductController;
use App\Controllers\EnquiryController;
use App\Controllers\StoreController;
use App\Core\Router;
use App\Core\Session;

// PHP built-in server (development/tests): serve existing static files directly.
if (PHP_SAPI === 'cli-server') {
    $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($f) && !str_ends_with($f, '.php')) {
        return false;
    }
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isAdmin = str_starts_with($path, '/admin');

// Security headers (also set in .htaccess where supported).
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; script-src 'self'; style-src 'self'; font-src 'self'; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'; object-src 'none'");
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000');
}
if ($isAdmin) {
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
}

Session::start();

$r = new Router();

// Storefront
$r->get('/', [StoreController::class, 'home']);
$r->get('/shop', [StoreController::class, 'shop']);
$r->get('/category/{slug}', [StoreController::class, 'category']);
$r->get('/new-arrivals', [StoreController::class, 'newArrivals']);
$r->get('/offers', [StoreController::class, 'offers']);
$r->get('/product/{slug}', [StoreController::class, 'product']);
$r->get('/about', [StoreController::class, 'about']);
$r->get('/privacy', [StoreController::class, 'privacy']);
$r->get('/robots.txt', [StoreController::class, 'robots']);
$r->get('/sitemap.xml', [StoreController::class, 'sitemap']);
$r->get('/contact', [EnquiryController::class, 'contact']);
$r->post('/contact', [EnquiryController::class, 'submitContact']);
$r->get('/quote', [EnquiryController::class, 'quote']);
$r->post('/quote/add', [EnquiryController::class, 'quoteAdd']);
$r->post('/quote/update', [EnquiryController::class, 'quoteUpdate']);
$r->post('/quote/submit', [EnquiryController::class, 'quoteSubmit']);

// Admin
$r->get('/admin/login', [AuthController::class, 'loginForm']);
$r->post('/admin/login', [AuthController::class, 'login']);
$r->post('/admin/logout', [AuthController::class, 'logout']);
$r->get('/admin/account', [AuthController::class, 'account']);
$r->post('/admin/account', [AuthController::class, 'changePassword']);
$r->get('/admin', [DashboardController::class, 'index']);
$r->get('/admin/audit', [DashboardController::class, 'audit']);

$r->get('/admin/products', [ProductController::class, 'index']);
$r->get('/admin/products/new', [ProductController::class, 'create']);
$r->post('/admin/products/new', [ProductController::class, 'save']);
$r->post('/admin/products/purge-demo', [ProductController::class, 'purgeDemo']);
$r->get('/admin/products/{id}/edit', [ProductController::class, 'edit']);
$r->post('/admin/products/{id}/edit', [ProductController::class, 'save']);
$r->post('/admin/products/{id}/images', [ProductController::class, 'imageUpdate']);
$r->post('/admin/products/{id}/status', [ProductController::class, 'status']);

$r->get('/admin/categories', [ContentController::class, 'categories']);
$r->post('/admin/categories/new', [ContentController::class, 'saveCategory']);
$r->post('/admin/categories/{id}', [ContentController::class, 'saveCategory']);
$r->post('/admin/categories/{id}/delete', [ContentController::class, 'deleteCategory']);
$r->get('/admin/hero', [ContentController::class, 'hero']);
$r->post('/admin/hero/new', [ContentController::class, 'saveHero']);
$r->post('/admin/hero/{id}', [ContentController::class, 'saveHero']);
$r->post('/admin/hero/{id}/delete', [ContentController::class, 'deleteHero']);
$r->get('/admin/promotions', [ContentController::class, 'promotions']);
$r->post('/admin/promotions/new', [ContentController::class, 'savePromotion']);
$r->post('/admin/promotions/{id}', [ContentController::class, 'savePromotion']);
$r->post('/admin/promotions/{id}/delete', [ContentController::class, 'deletePromotion']);
$r->get('/admin/settings', [ContentController::class, 'settings']);
$r->post('/admin/settings', [ContentController::class, 'saveSettings']);

$r->get('/admin/enquiries', [EnquiryAdminController::class, 'index']);
$r->get('/admin/enquiries/export', [EnquiryAdminController::class, 'export']);
$r->get('/admin/enquiries/{id}', [EnquiryAdminController::class, 'show']);
$r->post('/admin/enquiries/{id}', [EnquiryAdminController::class, 'update']);

$r->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
