<?php
declare(strict_types=1);
/**
 * Seeds owner-confirmed business info, categories, hero slides and AutoCom's real
 * products (from the owner's own Facebook photos), plus a small clearly-flagged
 * DEMO set used only to preview prices/offers in development.
 *
 * Usage: php bin/seed.php            (real content only)
 *        php bin/seed.php --demo     (also add demo products; never shown in production)
 * Safe to re-run: existing rows (by slug/key) are left alone.
 */
require_once dirname(__DIR__) . '/app/bootstrap.php';
if (PHP_SAPI !== 'cli' && !defined('AUTOCOM_WEB_SETUP')) {
    exit('CLI only');
}

use App\Core\DB;
use App\Core\ImageUploader;
use App\Core\Settings;

$withDemo = in_array('--demo', $argv, true);
if ($withDemo && is_prod()) {
    fwrite(STDERR, "Refusing to add demo data with APP_ENV=production.\n");
    exit(1);
}
$img = fn (string $rel) => BASE_PATH . '/assets/images/' . $rel;
$upload = function (string $path, string $folder, int $lg = 1600, int $sm = 600): ?array {
    if (!is_file($path)) {
        return null;
    }
    $tmp = sys_get_temp_dir() . '/seed-' . bin2hex(random_bytes(4)) . '.jpg';
    copy($path, $tmp);
    $r = ImageUploader::handle(['name' => basename($path), 'tmp_name' => $tmp, 'error' => UPLOAD_ERR_OK, 'size' => filesize($tmp), 'type' => 'image/jpeg'], $folder, $lg, $sm);
    @unlink($tmp);
    return $r['ok'] ? $r : null;
};

/* ---------- Business settings ----------
 * verified = confirmed by the owner in chat on 25 Nov 2026 (see OWNER_CONFIRMATION_REQUIRED.md).
 * Unverified values only display in development, labelled "Unverified". */
$settings = [
    'business_name' => ['AutoCom', true],
    'legal_name' => ['Autocom Systems & Solutions', false],
    'tagline' => ['Computers, accessories, CCTV and networking — sales, service & repair in Nakuru.', false],
    'phone' => ['0723 923 144', true],
    'phone_secondary' => ['0707 310 311', true],
    'whatsapp_number' => ['0723 923 144', true],
    'email' => ['autocomcomputer@gmail.com', false],
    'address_line' => ['Highway Towers, 1st Floor', true],
    'address_detail' => ['Rooms 110, 115 & 116', true],
    'landmark' => ['Kenyatta Avenue, opposite Odeon Cinema', false],
    'city' => ['Nakuru', true],
    'opening_hours' => ["Monday – Saturday: 8:30am – 6:30pm\nSunday: Closed", true],
    'facebook_url' => ['https://www.facebook.com/people/Autocom-computers-Nakuru/100067200652117/', true],
    'trust_highlights' => ["Laptops, desktops & accessories in stock\nCCTV & networking equipment\nService, repair & maintenance\nVisit us at Highway Towers, Nakuru", false],
    'why_shop' => ["Visit and test before you buy | See and try laptops, desktops and accessories in person at our Highway Towers shop.\nOne shop for your IT needs | Computers, screens, printers, CCTV, networking, UPS and accessories under one roof.\nSales, service & repair | We sell, repair and maintain computers and set up networks.\nQuick answers on WhatsApp | Send us a product link and we’ll confirm price and availability.", false],
    'about_text' => ["AutoCom (Autocom Systems & Solutions) is a computer and electronics shop on the first floor of Highway Towers in Nakuru.\n\nWe deal in the sale of laptops, desktops, screens and accessories, CCTV and networking equipment, together with computer service, repair, maintenance and networking.", false],
    'seo_home_title' => ['AutoCom Nakuru — Laptops, Computers, CCTV & Accessories at Highway Towers', false],
    'seo_home_description' => ['Computer shop at Highway Towers, Nakuru: laptops, desktops, screens, printers, CCTV, networking, UPS and accessories. Order online, on WhatsApp or in the shop.', false],
];
foreach ($settings as $k => [$v, $ok]) {
    if (Settings::get($k) === null) {
        Settings::set($k, $v, $ok);
    }
}
echo "Settings ready.\n";

/* ---------- Categories (from AutoCom's own promotional posts) ---------- */
$cats = [
    ['Laptops', 'laptop', 'categories/laptops/laptop-counter.jpg', 'HP EliteBook, Dell and other business laptops.'],
    ['Desktops & Workstations', 'desktop', 'categories/desktops/hp-desktop-towers.jpg', 'Desktop towers and complete computer sets.'],
    ['TFT & LED Screens', 'desktop', null, 'Monitors and displays for home and office.'],
    ['Printers', 'printer', null, 'Printers for home and office.'],
    ['Networking', 'wifi', 'categories/networking/tp-link-switch-stock.jpg', 'Switches, routers, outdoor CPE, cables and adapters.'],
    ['CCTV & Security', 'eye', 'categories/cctv/hikvision-cctv-stock.jpg', 'CCTV cameras and recording equipment.'],
    ['Point of Sale', 'tag', null, 'POS terminals, receipt printers and scanners.'],
    ['UPS & Power', 'shield', 'categories/power/mercury-ups-stock.jpg', 'UPS units, chargers and power cables.'],
    ['Tablets', 'phone-device', 'categories/tablets/tablets-modio-box.jpg', 'Android tablets and accessories.'],
    ['Accessories & Peripherals', 'headphones', 'categories/accessories/usb-mice.jpg', 'Mice, keyboards, headsets, USB hubs, adapters and cables.'],
];
$catIds = [];
foreach ($cats as $i => [$name, $icon, $image, $desc]) {
    $slug = slugify($name);
    $id = DB::value('SELECT id FROM categories WHERE slug = ?', [$slug]);
    if (!$id) {
        $path = null;
        if ($image && ($r = $upload($img($image), 'categories', 1200, 640))) {
            $path = $r['small'];
        }
        $id = DB::insert('categories', ['name' => $name, 'slug' => $slug, 'description' => $desc, 'icon' => $icon, 'image_path' => $path, 'sort_order' => ($i + 1) * 10, 'is_published' => 1, 'created_at' => now(), 'updated_at' => now()]);
    }
    $catIds[$slug] = (int) $id;
}
echo count($catIds) . " categories ready.\n";

/* ---------- Hero slides ---------- */
if (!DB::value('SELECT COUNT(*) FROM hero_slides')) {
    $slides = [
        ['Explore technology', 'Technology That Moves You Forward.', 'Explore computers, electronics and accessories for work, learning and everyday life.', 'Explore Products', '/shop', 'Contact AutoCom', '/contact', 'hero/unsplash-giorgio-trovato-laptop-white.jpg', 'Silver laptop open on a white surface'],
        ['Visit our shop', 'Laptops you can see and try in person.', 'Business laptops and desktops on display at Highway Towers, 1st floor, Nakuru.', 'Shop laptops', '/category/laptops', 'Find the shop', '/about', 'storefront/autocom-laptop-counter.jpg', 'Stacks of laptops on the display counter at the AutoCom shop'],
        ['CCTV & networking', 'Secure and connect your home or business.', 'CCTV cameras, switches, routers and cabling — ask us what fits your premises.', 'View CCTV', '/category/cctv-security', 'Ask for a quote', '/contact?type=quotation', 'products/other/hikvision-turbo-hd-cameras.jpg', 'Boxes of Hikvision Turbo HD CCTV cameras stacked in the AutoCom shop'],
    ];
    foreach ($slides as $i => [$eb, $hl, $body, $pl, $pu, $sl, $su, $image, $alt]) {
        $r = $upload($img($image), 'hero', 1400, 800);
        DB::insert('hero_slides', ['eyebrow' => $eb, 'headline' => $hl, 'body' => $body, 'primary_label' => $pl, 'primary_url' => $pu, 'secondary_label' => $sl, 'secondary_url' => $su, 'image_path' => $r['large'] ?? null, 'image_alt' => $alt, 'sort_order' => $i, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);
    }
    echo "Hero slides ready.\n";
}

/* ---------- Real products (from AutoCom's own Facebook photos) ----------
 * Only details printed on the packaging/photo are used. Prices & stock: owner to confirm. */
$src = 'From AutoCom’s own Facebook photo (captured 25 Nov 2026, owner-approved). Specs limited to what is printed on the product/packaging. Price and stock to be confirmed by owner.';
$real = [
    ['HP EliteBook Folio Laptop', 'HP', 'EliteBook Folio', 'laptops', 'Slim HP EliteBook Folio business laptops, available in the shop. Ask us for the current processor, memory and storage options.', "Brand: HP\nSeries: EliteBook Folio\nProcessor: Intel (ask for current options)", ['products/hp/hp-elitebook-folio.jpg', 'products/hp/hp-elitebook-stack-side.jpg'], 1, 1, 'elitebook folio ultrabook business laptop'],
    ['HP EliteDesk 800 G3 Tower Desktop', 'HP', 'EliteDesk 800 G3 TWR', 'desktops-workstations', 'HP EliteDesk 800 G3 tower desktop for office and business use. Ask for the current configuration.', "Brand: HP\nModel: EliteDesk 800 G3\nForm factor: Tower", ['products/hp/hp-elitedesk-800-g3-tower.jpg'], 1, 0, 'elitedesk desktop tower office pc'],
    ['Modio M129 8-inch 5G Wi-Fi Android Tablet with Keyboard', 'Modio', 'M129', 'tablets', '8-inch Android tablet with a keyboard case in the box.', "Brand: Modio\nModel: M129\nScreen: 8-inch HD\nOS: Android\nConnectivity: 5G Wi-Fi, dual SIM\nIn the box: keyboard case", ['products/other/modio-m129-tablet.jpg'], 1, 1, 'tablet android keyboard dual sim kids school'],
    ['TP-Link 5-Port 10/100Mbps Desktop Switch', 'TP-Link', 'TL-SF1005D', 'networking', '5-port 10/100Mbps desktop network switch.', "Brand: TP-Link\nPorts: 5 × 10/100Mbps\nType: Desktop switch", ['products/tp_link/tp-link-5-port-switch-stock.jpg'], 0, 1, 'network switch ethernet lan hub'],
    ['TP-Link 300Mbps Wireless N Router', 'TP-Link', null, 'networking', '300Mbps Wireless N router for home and small office.', "Brand: TP-Link\nWireless speed: 300Mbps (Wireless N)", ['products/tp_link/tp-link-300mbps-router-stock.jpg'], 0, 0, 'wifi router wireless internet'],
    ['Hikvision Turbo HD CCTV Cameras', 'Hikvision', 'Turbo HD', 'cctv-security', 'Hikvision Turbo HD bullet and dome cameras. Tell us about your premises and we’ll recommend the right kit.', "Brand: Hikvision\nRange: Turbo HD (HDTVI)\nTypes: bullet and dome cameras", ['products/other/hikvision-turbo-hd-cameras.jpg'], 1, 0, 'cctv camera security surveillance dome bullet'],
    ['Mercury Maverick 850 Line-Interactive UPS', 'Mercury', 'Maverick 850', 'ups-power', 'Line-interactive UPS to protect your computer from power cuts and surges.', "Brand: Mercury\nModel: Maverick 850\nType: Line-interactive UPS", ['products/other/mercury-maverick-850-ups.jpg'], 0, 0, 'ups backup power surge battery'],
    ['Lenovo USB Optical Mouse', 'Lenovo', null, 'accessories-peripherals', 'Wired USB optical mouse.', "Brand: Lenovo\nConnection: USB, wired\nSensor: optical", ['products/lenovo/lenovo-usb-optical-mice.jpg'], 0, 0, 'mouse usb wired'],
];
foreach ($real as $i => [$name, $brand, $model, $cat, $short, $specs, $images, $featured, $new, $kw]) {
    $slug = slugify($name);
    if (DB::value('SELECT id FROM products WHERE slug = ?', [$slug])) {
        continue;
    }
    $t = date('Y-m-d H:i:s', time() - ($i * 3600));
    $pid = DB::insert('products', [
        'name' => $name, 'slug' => $slug, 'brand' => $brand, 'model' => $model, 'category_id' => $catIds[$cat] ?? null,
        'short_description' => $short, 'specs' => $specs, 'keywords' => $kw, 'price' => null, 'currency' => 'KES',
        'availability' => 'on_request', 'is_featured' => $featured, 'is_new' => $new, 'status' => 'published', 'is_demo' => 0,
        'source_notes' => $src, 'created_at' => $t, 'updated_at' => $t,
    ]);
    foreach ($images as $n => $rel) {
        if ($r = $upload($img($rel), 'products')) {
            DB::insert('product_images', ['product_id' => $pid, 'path_large' => $r['large'], 'path_small' => $r['small'], 'width' => $r['width'], 'height' => $r['height'], 'alt_text' => $name . ($n ? ' — stock in the shop' : ''), 'sort_order' => $n, 'created_at' => now()]);
        }
    }
}
echo count($real) . " real products ready.\n";

/* ---------- Draft from a text-only Facebook post (no photo yet) ---------- */
if (!DB::value("SELECT id FROM products WHERE slug = 'hp-elitebook-1030-g4'")) {
    DB::insert('products', ['name' => 'HP EliteBook 1030 G4', 'slug' => 'hp-elitebook-1030-g4', 'brand' => 'HP', 'model' => 'EliteBook 1030 G4', 'category_id' => $catIds['laptops'],
        'short_description' => 'Core i7, 16GB RAM, 512GB SSD.', 'specs' => "Processor: Intel Core i7\nMemory: 16GB\nStorage: 512GB SSD", 'keywords' => 'elitebook 1030 i7',
        'price' => null, 'currency' => 'KES', 'availability' => 'on_request', 'is_featured' => 0, 'is_new' => 0, 'status' => 'draft', 'is_demo' => 0,
        'source_notes' => 'Text from a post on the “Autocom computers Nakuru” Facebook page (“Hp 1030g4 core i7 16gb 512gb available”). Needs a photo, price and confirmation that it is still in stock before publishing.',
        'created_at' => now(), 'updated_at' => now()]);
}

/* ---------- DEMO products (development preview only) ---------- */
if ($withDemo && !DB::value('SELECT COUNT(*) FROM products WHERE is_demo = 1')) {
    $demo = [
        ['DEMO Sample Ultrabook 14', 'laptops', 64999, 'in_stock'],
        ['DEMO Sample Office Desktop Set', 'desktops-workstations', 42500, 'limited'],
        ['DEMO Sample 24-inch LED Screen', 'tft-led-screens', 15999, 'in_stock'],
        ['DEMO Sample Ink Tank Printer', 'printers', 27500, 'out_of_stock'],
    ];
    foreach ($demo as [$name, $cat, $price, $avail]) {
        DB::insert('products', ['name' => $name, 'slug' => slugify($name), 'brand' => 'Sample Brand', 'model' => 'DEMO-' . strtoupper(substr(md5($name), 0, 4)),
            'category_id' => $catIds[$cat], 'short_description' => 'Fictional demo record used to preview the design. Not a real product.', 'specs' => "Note: Demo data only",
            'price' => $price, 'currency' => 'KES', 'availability' => $avail, 'is_featured' => 0, 'is_new' => 1, 'status' => 'published', 'is_demo' => 1,
            'source_notes' => 'DEMO — fictional, never shown in production.', 'created_at' => date('Y-m-d H:i:s', strtotime('-30 days')), 'updated_at' => now()]);
    }
    $promo = DB::insert('promotions', ['title' => 'DEMO: Sample offer', 'description' => 'Preview of how an approved promotion looks. Not a real offer.', 'starts_at' => null, 'ends_at' => date('Y-m-d 23:59:59', strtotime('+30 days')), 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()]);
    $pid = (int) DB::value("SELECT id FROM products WHERE slug = 'demo-sample-ultrabook-14'");
    DB::insert('promotion_products', ['promotion_id' => $promo, 'product_id' => $pid, 'previous_price' => 69999]);
    echo "Demo products added (flagged is_demo=1).\n";
}
echo "Seed complete.\n";
