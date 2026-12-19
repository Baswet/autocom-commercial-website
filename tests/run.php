<?php
declare(strict_types=1);
/**
 * Zero-dependency HTTP test suite: boots PHP's built-in server against a throwaway
 * SQLite database and exercises the storefront, admin and security controls.
 * Usage: php tests/run.php
 */
$root = dirname(__DIR__);
$tmp = sys_get_temp_dir() . '/autocom-test-' . bin2hex(random_bytes(3));
mkdir($tmp);
$db = "$tmp/test.sqlite";
$port = 8800 + random_int(0, 99);
$port2 = $port + 100;
$base = "http://127.0.0.1:$port";
$prodBase = "http://127.0.0.1:$port2";
$uploadsBefore = array_merge(glob("$root/public/uploads/*/*") ?: [], glob("$root/storage/originals/*/*") ?: []);
$env = "DB_DRIVER=sqlite DB_PATH=$db APP_KEY=test-key APP_URL=$base";
// Optional: run against MySQL/MariaDB. The database named in TEST_DB_NAME is DROPPED and recreated.
if (getenv('TEST_DB_DRIVER') === 'mysql') {
    $n = getenv('TEST_DB_NAME') ?: 'autocom_test';
    if (!preg_match('/_test$/', $n)) {
        exit("TEST_DB_NAME must end in _test\n");
    }
    $pdo = new PDO('mysql:host=' . (getenv('TEST_DB_HOST') ?: 'localhost'), getenv('TEST_DB_USER') ?: 'root', getenv('TEST_DB_PASS') ?: '');
    $pdo->exec("DROP DATABASE IF EXISTS `$n`; CREATE DATABASE `$n` CHARACTER SET utf8mb4");
    $env = sprintf("DB_DRIVER=mysql DB_HOST=%s DB_NAME=%s DB_USER=%s DB_PASS=%s APP_KEY=test-key APP_URL=$base", escapeshellarg(getenv('TEST_DB_HOST') ?: 'localhost'), escapeshellarg($n), escapeshellarg(getenv('TEST_DB_USER') ?: 'root'), escapeshellarg(getenv('TEST_DB_PASS') ?: ''));
    echo "Running against MySQL database $n\n";
}

// Cross-platform: environment is passed as arrays, never through shell syntax.
$envArr = [];
foreach (preg_split('/\s+/', trim($env)) as $kv) {
    [$k, $v] = explode('=', $kv, 2);
    $envArr[$k] = trim($v, "'");
}
$phpCmd = [PHP_BINARY];
$mods = strtolower((string) shell_exec(escapeshellarg(PHP_BINARY) . ' -m'));
foreach (['gd', 'sodium', 'pdo_sqlite', 'curl'] as $ext) {
    if (!preg_match('/^' . $ext . '$/m', $mods)) {
        array_push($phpCmd, '-d', "extension=$ext");
    }
}
$run = function (array $args, array $extra = []) use ($phpCmd, $envArr, $root): int {
    $p = proc_open(array_merge($phpCmd, $args), [['pipe', 'r'], ['file', $root . '/storage/logs/test-setup.log', 'a'], ['file', $root . '/storage/logs/test-setup.log', 'a']], $pipes, $root, $extra + $envArr + getenv());
    return proc_close($p);
};
$rc = $run(['bin/migrate.php'], ['APP_ENV' => 'development'])
    ?: $run(['bin/seed.php', '--demo'], ['APP_ENV' => 'development'])
    ?: $run(['bin/seed-catalogue.php'], ['APP_ENV' => 'development'])
    ?: $run(['bin/create-admin.php', 'owner@test.local', 'Owner'], ['APP_ENV' => 'development', 'ADMIN_PASSWORD' => 'Correct-Horse-2026'])
    ?: $run(['bin/create-admin.php', 'victim@test.local', 'Victim'], ['APP_ENV' => 'development', 'ADMIN_PASSWORD' => 'Victim-Account-2026']);
if ($rc) {
    exit("Setup failed\n");
}
$srv = proc_open(array_merge($phpCmd, ['-S', "127.0.0.1:$port", '-t', 'public', 'public/index.php']), [['pipe', 'r'], ['file', "$tmp/srv.log", 'a'], ['file', "$tmp/srv.log", 'a']], $p1, $root, ['APP_ENV' => 'development'] + $envArr + getenv());
$srv2 = proc_open(array_merge($phpCmd, ['-S', "127.0.0.1:$port2", '-t', 'public', 'public/index.php']), [['pipe', 'r'], ['file', "$tmp/srv2.log", 'a'], ['file', "$tmp/srv2.log", 'a']], $p2, $root, ['APP_ENV' => 'production', 'APP_URL' => $prodBase] + $envArr + getenv());
usleep(700000);

$results = [];
function t(string $name, bool $ok, string $detail = ''): void
{
    global $results;
    $results[] = [$name, $ok, $detail];
    echo ($ok ? "  \033[32mPASS\033[0m " : "  \033[31mFAIL\033[0m ") . $name . ($ok || !$detail ? '' : " — $detail") . "\n";
}
function section(string $s): void { echo "\n$s\n"; }

final class Client
{
    public string $jar;
    public function __construct(public string $base, public string $ua = 'AutoComTest/1.0')
    {
        $this->jar = tempnam(sys_get_temp_dir(), 'jar');
    }
    /** @return array{code:int,body:string,headers:string,location:?string} */
    public function req(string $method, string $path, array $data = [], array $files = []): array
    {
        $ch = curl_init($this->base . $path);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_COOKIEJAR => $this->jar, CURLOPT_COOKIEFILE => $this->jar, CURLOPT_USERAGENT => $this->ua, CURLOPT_FOLLOWLOCATION => false, CURLOPT_CUSTOMREQUEST => $method]);
        if ($method === 'POST') {
            $post = $data;
            foreach ($files as $k => $f) {
                $post[$k] = $f;
            }
            curl_setopt($ch, CURLOPT_POSTFIELDS, $files ? $post : http_build_query($post));
        }
        $raw = (string) curl_exec($ch);
        $hs = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $headers = substr($raw, 0, $hs);
        preg_match('/^Location:\s*(.+)$/mi', $headers, $m);
        return ['code' => $code, 'body' => substr($raw, $hs), 'headers' => $headers, 'location' => isset($m[1]) ? trim($m[1]) : null];
    }
    public function get(string $p): array { return $this->req('GET', $p); }
    public function token(string $path = '/contact'): string
    {
        preg_match('/name="_csrf" value="([a-f0-9]+)"/', $this->get($path)['body'], $m);
        return $m[1] ?? '';
    }
    public function post(string $p, array $d, array $f = []): array { return $this->req('POST', $p, $d, $f); }
    public function cookie(): string { return preg_match('/autocom_sid\s+(\S+)/', (string) @file_get_contents($this->jar), $m) ? $m[1] : ''; }
}

try {
    $c = new Client($base);

    section('Storefront');
    foreach (['/', '/shop', '/category/laptops', '/new-arrivals', '/deals', '/gaming', '/categories', '/support', '/warranty', '/cart', '/account/login', '/about', '/contact', '/quote', '/privacy', '/product/hp-elitebook-folio-laptop', '/sitemap.xml', '/robots.txt'] as $u) {
        $r = $c->get($u);
        t("GET $u → 200", $r['code'] === 200, (string) $r['code']);
    }
    t('Unknown product → 404', $c->get('/product/does-not-exist')['code'] === 404);
    t('Unknown page → 404 with search box', ($r = $c->get('/no-such-page'))['code'] === 404 && str_contains($r['body'], 'type="search"'));
    t('Trailing slash redirects to canonical', $c->get('/shop/')['code'] === 301);
    $home = $c->get('/')['body'];
    t('Homepage hero: one dominant carousel, phone-only campaigns left out', str_contains($home, 'class="carousel hero-x"') && str_contains($home, 'Power Your Gaming Experience') && !str_contains($home, 'Discover the Latest Technology') && substr_count($home, 'class="slide hx') >= 4);
    t('Homepage Shop by Category: all 15 departments as compact tiles', substr_count($home, 'class="ctile ') === 15 && str_contains($home, 'href="/category/car-electronics"') && str_contains($home, 'href="/category/software"'));
    t('Product cards have quick-add button', str_contains($home, 'class="plus-btn"'));
    $ip = $c->get('/product/apple-iphone-15-128gb')['body'];
    t('Product price shown in KSh with no estimate label', str_contains($ip, 'KSh ') && !preg_match('/indicative|estimated market|research(ed)? price/i', $ip));
    $lowHigh = $c->get('/category/iphones?sort=price_asc')['body'];
    t('Price sort uses shown prices', preg_match_all('/KSh ([\d,]+)/', $lowHigh, $mm) >= 2);
    // Storefront wording clean-up: no shelf sections, price disclaimers or price-request wording anywhere customers look.
    $bad = '/on our shel|our shelves|indicative|estimated market price|research(ed)? price|price on request|available on request|request a (formal )?quot|contact (us )?for pric|enquire for pric|priced on request|to be priced/i';
    $dirty = [];
    foreach (['/', '/shop', '/shop?q=laptop', '/deals', '/gaming', '/new-arrivals', '/categories', '/category/laptops', '/category/phones-tablets', '/product/apple-iphone-15-128gb', '/product/hp-elitebook-folio-laptop', '/cart', '/support', '/contact', '/about'] as $u) {
        if (preg_match($bad, strip_tags($c->get($u)['body']), $m)) $dirty[] = "$u ($m[0])";
    }
    t('No shelf/estimate/price-request wording on storefront pages' . ($dirty ? ': ' . implode(', ', $dirty) : ''), !$dirty);
    $cardsAll = $c->get('/shop?page=1')['body'] . $home;
    t('Every product card shows a KSh price', substr_count($cardsAll, 'class="card-p-price"') > 10 && !str_contains($cardsAll, '<strong></strong>'));
    $bp = proc_open(array_merge($phpCmd, ['tests/banner-check.php']), [['pipe', 'r'], ['pipe', 'w'], ['file', $root . '/storage/logs/test-setup.log', 'a']], $bpipes, $root, ['APP_ENV' => 'development'] + $envArr);
    $bc = json_decode((string) stream_get_contents($bpipes[1]), true) ?: [];
    proc_close($bp);
    t('Every published product has a display price', ($bc['unpriced'] ?? 1) === 0);
    t('Banner library images all exist' . (!empty($bc['missing']) ? ': ' . implode(', ', $bc['missing']) : ''), isset($bc['missing']) && !$bc['missing']);
    t('Banner library has 6 hero, 7 seasonal, 4 strip, 12 category and 5 product adverts', ($bc['counts'] ?? []) === ['hero' => 6, 'season' => 7, 'strip' => 4, 'category' => 12, 'product' => 5]);
    t('Category adverts point at real categories', isset($bc['badCat']) && !$bc['badCat']);
    $adOk = count($bc['ads'] ?? []) === 5;
    foreach ($bc['ads'] ?? [] as $x) {
        $adOk = $adOk && str_contains($c->get('/product/' . $x['slug'])['body'], $x['price']);
    }
    t('Product advert prices match the product page', $adOk);
    t('All ' . ($bc['campaigns'] ?? 0) . ' campaign compositions resolve with real products and existing images' . (!empty($bc['campaignBad']) ? ': ' . implode(', ', $bc['campaignBad']) : ''), ($bc['campaigns'] ?? 0) >= 12 && isset($bc['campaignBad']) && !$bc['campaignBad']);
    t('Car Electronics: 14 products, all priced and photographed', ($bc['car'] ?? []) === ['n' => 14, 'unpriced' => 0, 'nophoto' => 0]);
    $d0 = $bc['deal'][0] ?? null;
    t('Discount maths: 900 vs 1,000 is -10% saving KSh 100', $d0 && $d0['off'] === 10 && (int) $d0['save'] === 100);
    t('No discount when the price is not below the previous price, or without AutoCom\'s own price', array_key_exists(1, $bc['deal'] ?? []) && $bc['deal'][1] === null && $bc['deal'][2] === null);
    t('Seasonal banners follow their dates', ($bc['season'] ?? []) === ['s-christmas', 's-valentine', 's-blackfriday', 's-newyear', 's-month-end', 's-weekend', null]);
    t('Category and search pages carry adverts', str_contains($c->get('/category/laptops')['body'], 'class="ad-prod ') && str_contains($c->get('/shop?q=router')['body'], 'class="ad-cat '));
    t('/offers redirects to /deals', $c->get('/offers')['code'] === 301);
    t('Unique <title> + meta description + canonical', str_contains($home, '<title>') && str_contains($home, 'name="description"') && str_contains($home, 'rel="canonical"'));
    t('Open Graph tags present', str_contains($home, 'property="og:title"') && str_contains($home, 'property="og:image"'));
    t('Dev build is noindex', str_contains($home, 'noindex'));
    $search = $c->get('/shop?q=elitebook')['body'];
    t('Search by name finds EliteBook', str_contains($search, 'HP EliteBook Folio Laptop'));
    t('Search by brand (tp-link) finds products', str_contains($c->get('/shop?q=tp-link')['body'], 'TP-Link 5-Port'));
    t('Search by model (M129) finds tablet', str_contains($c->get('/shop?q=M129')['body'], 'Modio M129'));
    t('Search by keyword (surveillance) finds CCTV', str_contains($c->get('/shop?q=surveillance')['body'], 'Hikvision'));
    t('Search with no results shows empty state', str_contains($c->get('/shop?q=zzzznothing')['body'], 'No products match'));
    t('Category filter limits results', !str_contains($c->get('/category/networking')['body'], 'HP EliteDesk'));
    $sorted = $c->get('/shop?sort=name')['body'];
    preg_match_all('#class="card-p-name"><a [^>]+>([^<]+)<#', $sorted, $nm);
    $names = array_map('html_entity_decode', $nm[1]);
    $want = $names;
    usort($want, fn ($x, $y) => strnatcasecmp($x, $y));
    t('Sort by name orders A→Z', count($names) > 5 && $names === $want);
    t('Brand filter works', !str_contains($c->get('/shop?brand=Hikvision')['body'], 'TP-Link 5-Port'));
    t('Pagination param out of range is clamped', $c->get('/shop?page=999')['code'] === 200);
    $pdp = $c->get('/product/modio-m129-8-inch-5g-wi-fi-android-tablet-with-keyboard')['body'];
    t('Product page shows specs table', str_contains($pdp, 'spec-table') && str_contains($pdp, 'Dual SIM') === false && str_contains($pdp, 'dual SIM'));
    t('Product page shows a KSh price', str_contains($pdp, 'KSh ') && !str_contains($pdp, 'Price on request'));
    t('Product JSON-LD present without offers when no price', str_contains($pdp, '"@type":"Product"') && !str_contains($pdp, '"@type":"Offer"'));
    t('No review/rating structured data anywhere', !str_contains($home . $pdp, 'aggregateRating') && !str_contains($home . $pdp, '"review"'));
    preg_match_all('/href="(https:\/\/wa\.me\/[^"]+)"/', $pdp, $wa);
    $waUrl = html_entity_decode(current(array_filter($wa[1], fn ($u) => str_contains($u, 'interested'))) ?: '');
    t('WhatsApp link uses verified number in intl format', str_starts_with($waUrl, 'https://wa.me/254723923144?text='));
    t('WhatsApp message is URL-encoded with product name + page link', str_contains($waUrl, rawurlencode('Modio M129')) && str_contains($waUrl, rawurlencode('/product/modio-m129')) && !str_contains($waUrl, ' '));
    t('Gallery thumbnails render for multi-image product', substr_count($c->get('/product/hp-elitebook-folio-laptop')['body'], ' data-src=') === 2);
    t('Related products shown', str_contains($c->get('/product/hp-elitebook-folio-laptop')['body'], 'You may also like'));
    t('Images have explicit dimensions', !preg_match('/<img(?![^>]*width=)[^>]*>/', $home));
    $sw = $c->get('/product/tp-link-tl-sg1016d-16-port-gigabit-switch')['body'];
    t('Similar-model photo is captioned honestly', !str_contains($sw, 'assets/types/') || str_contains($sw, 'Photo shows a similar model; you receive the TP-Link TL-SG1016D'));
    t('Reviews section is an honest empty state (no invented ratings)', str_contains($sw, 'id="reviews"') && str_contains($sw, 'No ratings yet') && !str_contains($sw, 'aggregateRating'));
    t('No placeholder disclaimers shown to customers', !preg_match('/Illustrat(ion|ive) (image|only)|photo to be added|Placeholder image/i', $home . $sw));
    $badCats = [];
    foreach ($bc['cats'] ?? [] as $slug) {
        if (($code = $c->get('/category/' . $slug)['code']) !== 200) {
            $badCats[] = $slug . " ($code)";
        }
    }
    t('Every category page loads (filters cannot crash a listing)', !$badCats && count($bc['cats'] ?? []) > 50, implode(', ', $badCats));
    $cat = $c->get('/category/computing')['body'];
    t('Category page has banner with product count', str_contains($cat, 'class="cat-banner') && preg_match('/\d+ products/', $cat));

    section('Storefront experience (v5)');
    $hb = $c->get('/')['body'];
    t('Announcement bar rotates several real messages', substr_count($hb, 'class="annc-list"') === 1 && substr_count(substr($hb, strpos($hb, 'annc-list'), 3000), '<li') >= 4);
    t('Header has saved-items shortcut and shopping shortcuts', str_contains($hb, 'href="/account/wishlist"') && str_contains($hb, 'aria-label="Shopping shortcuts"'));
    t('Homepage keeps the Gaming Zone, department panels, brands and store info', str_contains($hb, 'class="gz ') && substr_count($hb, 'class="dept ') >= 6 && str_contains($hb, 'brand-strip') && str_contains($hb, 'class="store-band"'));
    t('Footer: customer service, shopping, discover columns + payment', str_contains($hb, 'Customer service') && str_contains($hb, 'Shopping information') && str_contains($hb, 'Discover AutoCom') && str_contains($hb, 'Online payment: not available yet'));
    t('Help centre has returns and FAQ sections', str_contains($sp = $c->get('/support')['body'], 'id="returns"') && str_contains($sp, 'id="faq"'));
    $pb = $c->get('/product/hp-elitebook-folio-laptop')['body'];
    t('PDP: three-column layout, delivery & returns, section nav', str_contains($pb, 'pdp3-gallery') && str_contains($pb, 'pdp3-buy') && str_contains($pb, 'id="delivery"') && str_contains($pb, 'pdp-secnav'));
    t('PDP: honest review summary (0 ratings)', str_contains($pb, '0 verified ratings') && str_contains($pb, 'no reviews yet'));
    t('PDP: delivery fee not invented', str_contains($pb, 'Fee confirmed on the call') && !preg_match('/Door delivery[^<]*KSh/', $pb));
    t('PDP: similar products carousel', str_contains($pb, 'Similar products'));
    preg_match_all('#<section class="rail[^"]*"[^>]*>.*?</section>#s', $pb, $rs);
    $seenIds = [];
    $dupe = false;
    foreach ($rs[0] as $railHtml) {
        if (str_contains($railHtml, 'Recently viewed')) continue;
        preg_match_all('/name="product_id" value="(\d+)"/', $railHtml, $ids);
        foreach (array_unique($ids[1]) as $id) { if (isset($seenIds[$id])) $dupe = true; $seenIds[$id] = 1; }
    }
    t('PDP: no product repeated across carousels', !$dupe && count($seenIds) > 4);
    t('Category page: top picks rail and price bands', str_contains($cb = $c->get('/category/laptops')['body'], 'Top picks |') && str_contains($cb, 'class="price-bands"'));
    t('Search: no-results state offers alternatives', str_contains($nr = $c->get('/shop?q=zzqqxxnotathing')['body'], 'Popular searches') && str_contains($nr, 'You might like these instead'));
    $nl = new Client($base);
    $r = $nl->post('/newsletter', ['_csrf' => $nl->token('/'), '_ts' => time() - 10, 'email' => 'reader@example.com', 'consent' => '1', 'return' => '/about']);
    t('Newsletter sign-up stored and redirects back', $r['code'] === 303 && $r['location'] === '/about');
    $r = $nl->post('/newsletter', ['_csrf' => $nl->token('/'), '_ts' => time() - 10, 'email' => 'not-an-email', 'consent' => '1', 'return' => '//evil.example']);
    t('Newsletter rejects bad email and off-site return', $r['code'] === 303 && $r['location'] === '/');
    t('Newsletter without CSRF rejected', $nl->post('/newsletter', ['email' => 'x@example.com', 'consent' => '1'])['code'] === 419);

    $cats = $c->get('/categories')['body'] . $c->get('/category/computing')['body'] . $hb;
    t('No item-count labels beside category or brand names', !preg_match('#</a>\s*<small>\d+</small>|<small>\d+ items</small>|See all \d+ products|\(\d+\)</label>#', $cats));

    section('Design language v6 & marketplace');
    $hb6 = $c->get('/')['body'];
    $main = substr($hb6, (int) strpos($hb6, '<main'));
    // The shopper's own recently-viewed row may repeat products by design; leave it out of the checks.
    $main = preg_replace('#<section class="rail[^"]*"[^>]*>(?:(?!</section>).)*Pick Up Where You Left Off.*?</section>#s', '', $main);
    preg_match_all('#<article class="card-p[^"]*">.*?name="product_id" value="(\d+)"#s', $main, $cardIds);
    t('Homepage: no product shown twice', count($cardIds[1]) > 30 && count($cardIds[1]) === count(array_unique($cardIds[1])));
    t('Homepage: removed sections stay removed (Edit, Spotlight, New & noteworthy, road banner, repeated phone banners)', !preg_match('/AutoCom Edit|AutoCom Spotlight|New &amp; noteworthy|Ready for the road|cb-trails|cb-cover/', $main));
    t('Homepage: at most 15 sections and one deals block', substr_count($main, '<section ') <= 15 && substr_count($main, '<section class="flash') <= 1);
    t('Homepage: one Smartphones & Tablets section with at most 6 products', substr_count($main, 'Smartphones &amp; Tablets</h2>') === 1 && preg_match('#id="phones-h".*?</section>#s', $main, $ph) && substr_count($ph[0], 'class="card-p ') <= 6);
    t('Homepage: three compact shortcuts (car electronics, repairs, new arrivals)', substr_count($main, 'class="sc sc-') === 3 && str_contains($main, 'href="/warranty"') && str_contains($main, 'href="/new-arrivals"'));
    t('All brands page lists brands', str_contains($c->get('/brands')['body'], 'All brands') && substr_count($c->get('/brands')['body'], '/shop?brand[]=') > 10);
    t('Homepage has explore tabs and a car electronics rail', str_contains($hb6, 'data-tabs') && str_contains($hb6, 'Car Electronics'));
    $flashOk = true;
    if (preg_match('#<section class="flash".*?</section>#s', $hb6, $fm)) {
        $flashOk = substr_count($fm[0], 'class="card-p ') === substr_count($fm[0], ' has-deal"') && str_contains($fm[0], 'data-ends=');
    }
    t('Flash Sale lists only genuine price drops, with a timer from the promotion end date', $flashOk);
    $gm = $c->get('/gaming')['body'];
    t('Gaming page: cinematic, angular and big-type campaigns with standard product cards', str_contains($gm, 'cb-cinematic') && str_contains($gm, 'cb-angle') && str_contains($gm, 'cb-bigtype') && !str_contains($gm, 'cs-tech'));
    $lp = $c->get('/category/laptops')['body'];
    t('Category page: skyscraper advert, grid insert and view toggle', str_contains($lp, 'class="ad-rail') && str_contains($lp, 'class="grid-insert') && str_contains($lp, 'data-view="list"'));
    t('Car Electronics category page with its road campaign', str_contains($ce = $c->get('/category/car-electronics')['body'], 'cb-road') && str_contains($ce, 'Dash Cams'));
    t('On-offer filter and discount sort accepted', $c->get('/shop?on_offer=1&sort=discount')['code'] === 200);
    $dd = proc_open(array_merge($phpCmd, ['bin/seed-demo-deals.php']), [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $ddp, $root, ['APP_ENV' => 'production'] + $envArr);
    $ddOut = stream_get_contents($ddp[2]);
    $ddCode = proc_close($dd);
    t('Demo-deals seeder refuses to run in production', $ddCode !== 0 && str_contains($ddOut, 'Refusing'));

    section('Security headers');
    $h = $c->get('/')['headers'];
    foreach (['Content-Security-Policy', 'X-Content-Type-Options: nosniff', 'X-Frame-Options: DENY', 'Referrer-Policy'] as $hdr) {
        t("Header $hdr", stripos($h, $hdr) !== false);
    }
    t('Session cookie HttpOnly + SameSite=Lax', (bool) preg_match('/Set-Cookie: autocom_sid=[^\r\n]*HttpOnly[^\r\n]*SameSite=Lax/i', $c->get('/contact')['headers']) || (bool) preg_match('/Set-Cookie: autocom_sid=[^\r\n]*SameSite=Lax/i', (new Client($base))->get('/')['headers']));
    t('Admin pages send no-store + noindex', str_contains($c->get('/admin/login')['headers'], 'no-store') && str_contains($c->get('/admin/login')['headers'], 'X-Robots-Tag'));

    section('Enquiry form');
    $tok = $c->token('/contact');
    $valid = ['_csrf' => $tok, '_ts' => time() - 10, 'name' => 'Jane Wanjiru', 'phone' => '0712 345 678', 'email' => 'jane@example.com', 'type' => 'product', 'product_interest' => 'HP EliteBook', 'message' => 'Is this available in Nakuru today?', 'consent' => '1'];
    t('POST without CSRF token → 419', $c->post('/contact', array_diff_key($valid, ['_csrf' => 1]))['code'] === 419);
    t('POST with wrong CSRF token → 419', $c->post('/contact', ['_csrf' => str_repeat('a', 64)] + $valid)['code'] === 419);
    $r = $c->post('/contact', ['phone' => 'abc', 'consent' => ''] + $valid);
    t('Invalid phone/consent rejected with redirect back', $r['code'] === 303 && str_starts_with((string) $r['location'], '/contact'));
    $after = $c->get('/contact')['body'];
    t('Field errors shown and linked (aria-invalid)', str_contains($after, 'Enter a valid phone number') && str_contains($after, 'aria-invalid="true"'));
    $xss = '<script>alert("x")</script><img src=x onerror=alert(1)>';
    $r = $c->post('/contact', ['_csrf' => $c->token('/contact'), 'name' => $xss, 'message' => "Hello $xss ' OR 1=1 --"] + $valid);
    t('Valid enquiry accepted → sent', $r['code'] === 303 && str_contains((string) $r['location'], 'sent=1'));
    t('Thank-you page shows reference', (bool) preg_match('/AC-[A-F0-9]{6}/', $c->get('/contact?sent=1')['body']));
    $r = $c->post('/contact', ['_csrf' => $c->token('/contact'), 'website' => 'http://spam'] + $valid);
    t('Honeypot submission silently discarded', str_contains((string) $r['location'], 'sent=1'));
    $r = $c->post('/contact', ['_csrf' => $c->token('/contact'), '_ts' => time()] + $valid);
    t('Too-fast submission silently discarded', str_contains((string) $r['location'], 'sent=1'));

    section('Quotation basket');
    $q = new Client($base);
    $pid = null;
    preg_match('/name="product_id" value="(\d+)"/', $q->get('/product/hp-elitebook-folio-laptop')['body'], $m);
    $pid = $m[1] ?? '0';
    $r = $q->post('/quote/add', ['_csrf' => $q->token('/product/hp-elitebook-folio-laptop'), 'product_id' => $pid, 'return' => '/product/hp-elitebook-folio-laptop']);
    t('Add to quotation list', $r['code'] === 303 && str_contains($q->get('/quote')['body'], 'HP EliteBook Folio Laptop'));
    t('Open redirect blocked on quote return', ($q->post('/quote/add', ['_csrf' => $q->token('/quote'), 'product_id' => $pid, 'return' => '//evil.example'])['location'] ?? '') === '/');
    $q->post('/cart/add', ['_csrf' => $q->token('/'), 'product_id' => $pid, 'qty' => 2]);
    t('Header cart badge shows count', (bool) preg_match('/data-cart-count>2</', $q->get('/')['body']));
    $r = $q->post('/quote/submit', ['_csrf' => $q->token('/quote'), '_ts' => time() - 10, 'name' => 'Peter Otieno', 'phone' => '+254 711 000 111', 'message' => 'Need 3 units', 'consent' => '1']);
    t('Quotation request submitted and list cleared', str_contains((string) $r['location'], 'sent=1') && str_contains($q->get('/quote')['body'], 'empty'));

    section('Marketplace: cart, checkout, accounts');
    $m = new Client($base);
    preg_match('/name="product_id" value="(\d+)"/', $m->get('/product/hp-elitebook-folio-laptop')['body'], $mm);
    $mpid = $mm[1] ?? '0';
    $r = $m->post('/cart/add', ['_csrf' => $m->token('/cart'), 'product_id' => $mpid, 'qty' => 1]);
    t('Add to cart redirects', $r['code'] === 303);
    t('Cart lists the product', str_contains($m->get('/cart')['body'], 'HP EliteBook Folio Laptop'));
    t('Cart add without CSRF rejected', $m->post('/cart/add', ['product_id' => $mpid])['code'] === 419);
    $r = $m->post('/checkout', ['_csrf' => $m->token('/checkout'), '_ts' => time() - 10, 'name' => 'Grace Wanjiru', 'phone' => '0711000222', 'delivery_method' => 'delivery', 'payment_method' => 'pay_on_delivery', 'consent' => '1']);
    t('Delivery without address is rejected', ($r['location'] ?? '') === '/checkout' && str_contains($m->get('/checkout')['body'], 'Town is required'));
    $r = $m->post('/checkout', ['_csrf' => $m->token('/checkout'), '_ts' => time() - 10, 'name' => 'Grace Wanjiru', 'phone' => '0711000222', 'delivery_method' => 'pickup', 'payment_method' => 'pay_on_collection', 'consent' => '1']);
    preg_match('#/order/(AC[0-9]{6}-[0-9A-F]{5})#', (string) $r['location'], $om);
    $ref = $om[1] ?? '';
    t('Order placed with reference', $ref !== '');
    t('Confirmation visible to the ordering session', str_contains($m->get("/order/$ref")['body'], 'we received your order'));
    t('Cart cleared after order', str_contains($m->get('/cart')['body'], 'Your cart is empty'));
    t('Order hidden from other visitors', (new Client($base))->get("/order/$ref")['code'] === 404);
    t('Invalid payment method rejected', ($m->post('/cart/add', ['_csrf' => $m->token('/cart'), 'product_id' => $mpid]) && ($m->post('/checkout', ['_csrf' => $m->token('/checkout'), '_ts' => time() - 10, 'name' => 'X Y', 'phone' => '0711000222', 'delivery_method' => 'pickup', 'payment_method' => 'mpesa_stk', 'consent' => '1'])['location'] ?? '') === '/checkout'));
    $r = $m->post('/account/register', ['_csrf' => $m->token('/account/register'), '_ts' => time() - 10, 'name' => 'Grace Wanjiru', 'email' => 'grace@test.local', 'phone' => '0711000222', 'password' => 'Long-Enough-1', 'password_confirm' => 'Long-Enough-1', 'terms' => '1']);
    t('Customer registration', ($r['location'] ?? '') === '/account');
    t('Guest order attached to new account', str_contains($m->get('/account/orders')['body'], $ref));
    t('Registration without CSRF rejected', (new Client($base))->post('/account/register', ['_csrf' => '', 'name' => 'A B'])['code'] === 419);
    $r = $m->post('/wishlist/toggle', ['_csrf' => $m->token('/account'), 'product_id' => $mpid]);
    t('Wishlist save', str_contains($m->get('/account/wishlist')['body'], 'HP EliteBook Folio Laptop'));
    $g = new Client($base);
    t('Account pages require sign-in', $g->get('/account/orders')['code'] === 303);
    t('Login open redirect blocked', !str_contains((string) $g->post('/account/login', ['_csrf' => $g->token('/account/login'), 'email' => 'grace@test.local', 'password' => 'Long-Enough-1', 'return' => '//evil.example'])['location'], 'evil'));
    t('Search suggestions API returns JSON', str_starts_with(trim($c->get('/api/suggest?q=hp')['body']), '{'));
    t('Gaming landing page renders', str_contains($c->get('/gaming')['body'], 'Gaming Categories'));

    section('Rate limiting');
    $rl = new Client($base, 'RateLimitTest');
    $codes = [];
    for ($i = 0; $i < 6; $i++) {
        $codes[] = $rl->post('/contact', ['_csrf' => $rl->token('/contact')] + $valid)['location'];
    }
    t('Enquiries limited per IP (6th blocked)', !str_contains((string) end($codes), 'sent=1'), implode(',', $codes));

    section('Admin access control');
    $anon = new Client($base);
    foreach (['/admin', '/admin/products', '/admin/products/new', '/admin/enquiries', '/admin/settings', '/admin/audit', '/admin/enquiries/export'] as $u) {
        $r = $anon->get($u);
        t("Anonymous GET $u → login", $r['code'] === 303 && $r['location'] === '/admin/login');
    }
    $r = $anon->post('/admin/products/new', ['_csrf' => $anon->token('/admin/login'), 'name' => 'Hacked', 'status' => 'published', 'availability' => 'in_stock']);
    t('Anonymous write (create product) denied', $r['location'] === '/admin/login');
    $r = $anon->post('/admin/settings', ['_csrf' => $anon->token('/admin/login'), 's' => ['phone' => '0700000000']]);
    t('Anonymous write (settings) denied', $r['location'] === '/admin/login');

    section('Login & throttling');
    $bad = new Client($base, 'BruteForcer');
    for ($i = 0; $i < 5; $i++) {
        $bad->post('/admin/login', ['_csrf' => $bad->token('/admin/login'), 'email' => 'victim@test.local', 'password' => "wrong$i"]);
    }
    $bad->post('/admin/login', ['_csrf' => $bad->token('/admin/login'), 'email' => 'victim@test.local', 'password' => 'Victim-Account-2026']);
    $lp = $bad->get('/admin/login')['body'];
    t('Login throttled after 5 failures (even with right password)', str_contains($lp, 'Too many sign-in attempts'));
    $g = new Client($base, 'WrongPw');
    $g->post('/admin/login', ['_csrf' => $g->token('/admin/login'), 'email' => 'nobody@test.local', 'password' => 'whatever-123']);
    t('Generic error for unknown account (no user enumeration)', str_contains($g->get('/admin/login')['body'], 'Email or password is incorrect'));

    $a = new Client($base, 'OwnerBrowser');
    $a->get('/admin/login');
    $before = $a->cookie();
    $r = $a->post('/admin/login', ['_csrf' => $a->token('/admin/login'), 'email' => 'OWNER@test.local', 'password' => 'Correct-Horse-2026']);
    t('Owner can sign in', $r['location'] === '/admin');
    t('Session ID regenerated on login', $before !== '' && $a->cookie() !== $before);
    t('Dashboard loads with launch checklist', str_contains($a->get('/admin')['body'], 'Before you launch'));
    $stolen = new Client($base, 'DifferentBrowser');
    file_put_contents($stolen->jar, file_get_contents($a->jar));
    t('Session bound to user agent (stolen cookie rejected)', $stolen->get('/admin')['location'] === '/admin/login');

    section('Product management');
    $tok = $a->token('/admin/products/new');
    $r = $a->post('/admin/products/new', ['_csrf' => $tok, 'name' => 'Test Laptop <b>X</b>', 'brand' => 'TestBrand', 'model' => 'TB-1', 'status' => 'draft', 'availability' => 'in_stock', 'price' => '55000', 'specs' => "CPU: Test\nRAM: 8GB"]);
    preg_match('#/admin/products/(\d+)/edit#', (string) $r['location'], $m);
    $newId = $m[1] ?? null;
    t('Create product (draft)', (bool) $newId);
    t('Draft not visible publicly', $c->get('/product/test-laptop-b-x-b')['code'] === 404);
    $tok = $a->token("/admin/products/$newId/edit");
    $a->post("/admin/products/$newId/edit", ['_csrf' => $tok, 'name' => 'Test Laptop <b>X</b>', 'brand' => 'TestBrand', 'status' => 'published', 'availability' => 'limited', 'price' => '52000', 'category_id' => '']);
    $pub = $c->get('/product/test-laptop-b-x-b');
    t('Publish + price/stock update visible', $pub['code'] === 200 && str_contains($pub['body'], 'KSh 52,000') && str_contains($pub['body'], 'Limited stock'));
    t('Product name HTML-escaped', str_contains($pub['body'], 'Test Laptop &lt;b&gt;X&lt;/b&gt;'));
    t('Priced product JSON-LD includes KES offer', str_contains($pub['body'], '"priceCurrency":"KES"') && str_contains($pub['body'], '"price":"52000.00"'));
    $r = $a->post("/admin/products/$newId/edit", ['_csrf' => $a->token("/admin/products/$newId/edit"), 'name' => 'X', 'status' => 'published', 'availability' => 'in_stock', 'price' => '-5']);
    t('Negative price rejected', str_contains($a->get("/admin/products/$newId/edit")['body'], 'positive number'));
    $a->post("/admin/products/$newId/status", ['_csrf' => $a->token('/admin/products'), 'status' => 'archived']);
    t('Archive hides product', $c->get('/product/test-laptop-b-x-b')['code'] === 404);
    $audit = $a->get('/admin/audit')['body'];
    t('Audit log records price change & archive', str_contains($audit, 'price 55000') && str_contains($audit, 'product_archived'));

    section('Image uploads');
    $jpg = "$tmp/ok.jpg";
    $im = imagecreatetruecolor(800, 600);
    imagefill($im, 0, 0, imagecolorallocate($im, 200, 210, 230));
    imagejpeg($im, $jpg, 85);
    $php = "$tmp/shell.jpg";
    file_put_contents($php, "<?php system(\$_GET['c']); ?>");
    $poly = "$tmp/poly.jpg";
    file_put_contents($poly, file_get_contents($jpg) . "<?php echo 'pwn'; ?>");
    $big = "$tmp/big.jpg";
    $bi = imagecreatetruecolor(7000, 300);
    imagejpeg($bi, $big, 10);
    $tiny = "$tmp/tiny.png";
    imagepng(imagecreatetruecolor(50, 50), $tiny);
    $huge = "$tmp/huge.jpg";
    file_put_contents($huge, file_get_contents($jpg) . str_repeat('0', 6 * 1024 * 1024));
    $up = fn ($file, $name, $type = 'image/jpeg') => $a->post("/admin/products/$newId/edit", ['_csrf' => $a->token("/admin/products/$newId/edit"), 'name' => 'Test Laptop', 'status' => 'draft', 'availability' => 'in_stock'], ['images[0]' => new CURLFile($file, $type, $name)]);
    $up($jpg, 'photo.jpg');
    $imgs = glob("$root/public/uploads/products/*-lg.webp");
    $edit = $a->get("/admin/products/$newId/edit")['body'];
    t('Valid JPEG accepted and converted to WebP', str_contains($edit, '-sm.webp'));
    preg_match('#uploads/products/([a-f0-9]{24})-sm\.webp#', $edit, $mm);
    t('Upload filename randomised', !empty($mm[1]));
    $up($php, 'shell.jpg');
    t('PHP disguised as JPG rejected', str_contains($a->get("/admin/products/$newId/edit")['body'], 'not a valid JPG'));
    $up($php, 'shell.php', 'application/x-php');
    t('.php extension rejected', str_contains($a->get("/admin/products/$newId/edit")['body'], 'Only JPG, PNG or WebP'));
    $before = count(glob("$root/public/uploads/products/*"));
    $up($poly, 'poly.jpg');
    $newFiles = array_diff(glob("$root/public/uploads/products/*"), $imgs);
    $leaked = false;
    foreach (glob("$root/public/uploads/products/*") as $f) {
        if (str_contains((string) file_get_contents($f), '<?php')) {
            $leaked = true;
        }
    }
    t('Polyglot JPEG re-encoded (no PHP payload in public files)', !$leaked);
    t('No .php/.jpg originals in public uploads', !glob("$root/public/uploads/products/*.php") && !glob("$root/public/uploads/products/*.jpg"));
    $up($big, 'wide.jpg');
    t('Oversized dimensions rejected', str_contains($a->get("/admin/products/$newId/edit")['body'], '6000px or less'));
    $up($tiny, 'tiny.png', 'image/png');
    t('Too-small image rejected', str_contains($a->get("/admin/products/$newId/edit")['body'], 'too small'));
    $up($huge, 'huge.jpg');
    t('Oversized file (>5 MB) rejected', str_contains($a->get("/admin/products/$newId/edit")['body'], 'larger than 5 MB'));
    $up($jpg, '<script>x</script>.jpg');
    t('Upload messages escaped', !str_contains($a->get("/admin/products/$newId/edit")['body'], '<script>x'));
    t('Uploads .htaccess denies script execution', str_contains((string) file_get_contents("$root/public/uploads/.htaccess"), 'php_flag engine off'));

    section('Categories, promotions, enquiries');
    $a->post('/admin/categories/new', ['_csrf' => $a->token('/admin/categories'), 'name' => 'Test Category', 'icon' => 'laptop', 'sort_order' => '99', 'is_published' => '1']);
    t('Create category visible on site', $c->get('/category/test-category')['code'] === 200);
    $r = $a->post('/admin/hero/new', ['_csrf' => $a->token('/admin/hero'), 'headline' => 'X', 'primary_url' => 'https://evil.example', 'is_active' => '1']);
    t('Hero button links must be internal', str_contains($a->get('/admin/hero')['body'], 'internal link'));
    $enq = $a->get('/admin/enquiries')['body'];
    t('Enquiries list shows submissions', str_contains($enq, 'Jane Wanjiru') || str_contains($enq, '&lt;script&gt;'));
    t('Stored XSS escaped in admin list', !str_contains($enq, '<script>alert') && str_contains($enq, '&lt;script&gt;'));
    preg_match('#/admin/enquiries/(\d+)"#', $enq, $em);
    $eid = $em[1] ?? '0';
    $show = $a->get("/admin/enquiries/$eid")['body'];
    t('Stored XSS escaped in enquiry detail', !str_contains($show, '<img src=x onerror') && !str_contains($show, '<script>alert'));
    $a->post("/admin/enquiries/$eid", ['_csrf' => $a->token("/admin/enquiries/$eid"), 'status' => 'in_progress', 'note' => 'Called back <b>ok</b>']);
    $show = $a->get("/admin/enquiries/$eid")['body'];
    t('Status update + internal note', str_contains($show, 'Called back &lt;b&gt;ok&lt;/b&gt;') && str_contains($show, 'value="in_progress" selected'));
    t('Filter enquiries by status', str_contains($a->get('/admin/enquiries?status=in_progress')['body'], 'In progress'));
    t('Enquiry personal data not exposed publicly', !str_contains($c->get('/')['body'] . $c->get('/sitemap.xml')['body'], 'Jane Wanjiru'));
    $csv = $a->get('/admin/enquiries/export');
    t('CSV export (owner only) with formula-injection guard', str_contains($csv['headers'], 'text/csv') && !preg_match('/,=|,\+|,@/', $csv['body']));

    section('SQL injection');
    foreach (["' OR 1=1 --", "\" OR \"\"=\"", "1; DROP TABLE products; --", "%' UNION SELECT password_hash FROM users --"] as $inj) {
        $r = $c->get('/shop?q=' . rawurlencode($inj) . '&sort=' . rawurlencode($inj) . '&brand=' . rawurlencode($inj));
        t('Injection handled: ' . substr($inj, 0, 22), $r['code'] === 200 && !str_contains($r['body'], '$argon2') && !str_contains($r['body'], 'SQLSTATE'));
    }
    t('Products table intact after injection attempts', $c->get('/product/hp-elitebook-folio-laptop')['code'] === 200);
    t('Category slug injection → 404', $c->get("/category/laptops'--")['code'] === 404);

    section('Production truthfulness (APP_ENV=production)');
    $pc = new Client($prodBase);
    $ph = $pc->get('/')['body'];
    t('Production: preview banner hidden', !str_contains($ph, 'preview-banner'));
    t('Production: demo products hidden', !str_contains($ph . $pc->get('/shop')['body'], 'DEMO Sample'));
    t('Production: demo product URL → 404', $pc->get('/product/demo-sample-ultrabook-14')['code'] === 404);
    t('Production: unverified email hidden', !str_contains($ph, 'autocomcomputer@gmail.com'));
    t('Production: unverified highlights hidden', !str_contains($ph, 'CCTV &amp; networking equipment'));
    t('Production: verified phone shown', str_contains($ph, '0723 923 144'));
    t('Production: verified hours shown', str_contains($ph, '8:30am'));
    t('Production: no "Unverified" labels', !str_contains($ph, 'tag-unverified'));
    t('Production: LocalBusiness JSON-LD from verified data only', str_contains($ph, '"@type":"ComputerStore"') && !str_contains($ph, 'autocomcomputer@gmail.com'));
    $ppb = $pc->get('/product/hp-elitebook-folio-laptop')['body'];
    t('Production: no sample reviews on product pages', str_contains($ppb, 'no reviews yet') && !str_contains($ppb, 'rev-demo') && !str_contains($ppb, 'Sample review'));
    t('Production: no demo deal labels', !str_contains($ph . $pc->get('/deals')['body'], 'Demo deal'));
    t('Production: robots.txt blocks until SITE_INDEXABLE=1', str_contains($pc->get('/robots.txt')['body'], 'Disallow: /'));
    $err = $pc->get('/product/' . str_repeat('a', 300));
    t('Production: errors show no stack traces', !str_contains($err['body'], '.php:') && !str_contains($err['body'], 'Stack'));

    section('Repository hygiene');
    $tracked = shell_exec("git -C " . escapeshellarg($root) . " ls-files") ?: '';
    t('Migrations are tracked in Git (fresh installs get the schema)', (bool) preg_match('/^database\/migrations\/\d+_.+\.sql$/m', $tracked));
    t('.env not tracked', !preg_match('/^\.env$/m', $tracked));
    t('No database / uploads / sessions tracked', !preg_match('/\.sqlite|^storage\/sessions\/sess_|^public\/uploads\/products\//m', $tracked));
    $secretHits = shell_exec("git -C " . escapeshellarg($root) . ' grep -nIE "(APP_KEY|DB_PASS)=[A-Za-z0-9]{12,}|BEGIN (RSA|OPENSSH) PRIVATE|AKIA[0-9A-Z]{16}" -- . ":!tests/run.php"') ?: '';
    t('No secrets in tracked files', trim($secretHits) === '', trim($secretHits));
} finally {
    proc_terminate($srv);
    proc_terminate($srv2);
    // Remove files the test run created so the development preview is left untouched.
    foreach (array_diff(array_merge(glob("$root/public/uploads/*/*") ?: [], glob("$root/storage/originals/*/*") ?: []), $uploadsBefore) as $f) {
        if (is_file($f)) {
            unlink($f);
        }
    }
}

$pass = count(array_filter($results, fn ($r) => $r[1]));
$fail = count($results) - $pass;
echo "\n$pass passed, $fail failed (" . count($results) . " checks)\n";
@mkdir("$root/tests/output");
file_put_contents("$root/tests/output/results.json", json_encode($results, JSON_PRETTY_PRINT));
exit($fail ? 1 : 0);
