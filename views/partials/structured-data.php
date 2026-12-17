<?php
// JSON-LD is emitted only from verified facts (production) — see TECHNICAL_DECISIONS TD-3.
use App\Core\Settings;

$blocks = [];
$name = Settings::verified('business_name');
$addr = Settings::verified('address_line');
$phone = Settings::verified('phone');
if ($name && $addr && $phone && (($meta['canonical'] ?? '') === '/' || ($meta['canonical'] ?? '') === '/about')) {
    $lb = [
        '@context' => 'https://schema.org', '@type' => 'ComputerStore', 'name' => $name, 'url' => base_url('/'), 'telephone' => $phone,
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => trim($addr . ' ' . (Settings::verified('address_detail') ?? '')), 'addressLocality' => Settings::verified('city') ?: 'Nakuru', 'addressCountry' => 'KE'],
    ];
    if ($e = Settings::verified('email')) {
        $lb['email'] = $e;
    }
    $same = array_values(array_filter(array_map(fn ($k) => Settings::verified($k), ['facebook_url', 'instagram_url', 'tiktok_url', 'youtube_url', 'x_url', 'linkedin_url'])));
    if ($same) {
        $lb['sameAs'] = $same;
    }
    $blocks[] = $lb;
}

if (isset($p) && empty($p['is_demo'])) {
    $prod = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'url' => base_url('/product/' . $p['slug'])];
    if (!empty($p['brand'])) {
        $prod['brand'] = ['@type' => 'Brand', 'name' => $p['brand']];
    }
    if (!empty($p['sku'])) {
        $prod['sku'] = $p['sku'];
    }
    if (!empty($p['model'])) {
        $prod['model'] = $p['model'];
    }
    if (!empty($p['short_description'])) {
        $prod['description'] = $p['short_description'];
    }
    if (!empty($images)) {
        $prod['image'] = array_map(fn ($i) => base_url($i['path_large']), $images);
    }
    // Offer only with a real price; no ratings/reviews are ever emitted.
    if ($p['price'] !== null) {
        $prod['offers'] = [
            '@type' => 'Offer', 'priceCurrency' => 'KES', 'price' => number_format((float) $p['price'], 2, '.', ''),
            'availability' => 'https://schema.org/' . (['in_stock' => 'InStock', 'limited' => 'LimitedAvailability', 'out_of_stock' => 'OutOfStock', 'preorder' => 'PreOrder'][$p['availability']] ?? 'InStoreOnly'),
            'url' => base_url('/product/' . $p['slug']),
        ];
    }
    $blocks[] = $prod;
}

if (!empty($breadcrumbs)) {
    $items = [];
    foreach (array_values($breadcrumbs) as $i => [$label, $href]) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $label] + ($href ? ['item' => base_url($href)] : []);
    }
    $blocks[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

foreach ($blocks as $b) {
    echo '<script type="application/ld+json">' . json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . "</script>\n";
}
