<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Turns free-text spec values ("13th Gen Intel Core i5 / i7 options") into clean filter
 * tokens ("Intel Core i5", "Intel Core i7"). A product can carry several tokens per key.
 */
final class Facets
{
    /** Spec keys that share a filter (e.g. "Chip" filters as "Processor"). */
    private const ALIASES = [
        'Chip' => 'Processor', 'Screen size' => 'Display', 'Screen' => 'Display', 'Capacity' => 'Storage',
        'Connection' => 'Connectivity', 'Wi-Fi' => 'Wi-Fi standard', 'GPU' => 'Graphics', 'Video' => 'Resolution', 'OS' => 'Operating system', 'Color' => 'Colour', 'Colours' => 'Colour', 'Colors' => 'Colour',
    ];

    /** @return array<string,string[]> */
    public static function tokens(string $specs, array $keys): array
    {
        if (!$keys) {
            return [];
        }
        $out = [];
        foreach (parse_specs($specs) as [$k, $v]) {
            $k = self::ALIASES[$k] ?? $k;
            if (!in_array($k, $keys, true)) {
                continue;
            }
            $t = self::extract($k, $v);
            if ($t) {
                $out[$k] = array_values(array_unique(array_merge($out[$k] ?? [], $t)));
            }
        }
        // Resolution is often only stated inside "Display".
        if (in_array('Resolution', $keys, true) && empty($out['Resolution'])) {
            foreach (parse_specs($specs) as [$k, $v]) {
                if (in_array($k, ['Display', 'Screen'], true) && ($r = self::extract('Resolution', $v))) {
                    $out['Resolution'] = $r;
                }
            }
        }
        return $out;
    }

    public static function extract(string $key, string $v): array
    {
        $m = [];
        switch ($key) {
            case 'Colour':
                $parts = array_map(fn ($x) => ucfirst(trim(preg_replace('/\(.*?\)/', '', $x) ?? '')), preg_split('/,|\/| or | and |;/i', $v) ?: []);
                return array_values(array_unique(array_filter($parts, fn ($x) => $x !== '' && mb_strlen($x) <= 24)));
            case 'Processor':
                if (preg_match_all('/\bi([3579])\b/', $v, $m) && stripos($v, 'intel') !== false) {
                    return array_map(fn ($n) => 'Intel Core i' . $n, $m[1]);
                }
                if (preg_match_all('/Core Ultra ([579])/', $v, $m)) {
                    return array_map(fn ($n) => 'Intel Core Ultra ' . $n, $m[1]);
                }
                if (preg_match_all('/Ryzen ([3579])/', $v, $m)) {
                    return array_map(fn ($n) => 'AMD Ryzen ' . $n, $m[1]);
                }
                if (preg_match('/Apple (M\d)/', $v, $m)) {
                    return ['Apple ' . $m[1]];
                }
                foreach (['Celeron', 'Snapdragon', 'Exynos', 'MediaTek', 'Unisoc', 'Tensor', 'Xeon', 'Broadcom'] as $w) {
                    if (stripos($v, $w) !== false) {
                        return [$w === 'Xeon' ? 'Intel Xeon' : ($w === 'Celeron' ? 'Intel Celeron' : $w)];
                    }
                }
                if (preg_match('/\bA1\d( Pro| Bionic)?/', $v, $m)) {
                    return ['Apple A-series'];
                }
                return [];
            case 'Memory':
            case 'Storage':
                preg_match_all('/(\d+(?:\.\d+)?)\s?(GB|TB)\b/i', $v, $m, PREG_SET_ORDER);
                $t = array_map(fn ($x) => $x[1] . strtoupper($x[2]), $m);
                if ($key === 'Memory') {
                    $t = array_filter($t, fn ($x) => (int) $x <= 128 && str_ends_with($x, 'GB'));
                }
                return array_values(array_unique($t));
            case 'Display':
                if (preg_match('/(\d{1,2}(?:\.\d)?)[- ]?(?:inch|inches|")/i', $v, $m)) {
                    return [$m[1] . '"'];
                }
                return [];
            case 'Resolution':
                foreach (['4K' => '4K UHD', '4.5K' => '4K UHD', 'QHD' => 'QHD', '2560' => 'QHD', 'WQXGA' => 'QHD', 'WUXGA' => 'Full HD+', 'Full HD' => 'Full HD', '1080p' => 'Full HD', 'XGA' => 'XGA', 'HD' => 'HD'] as $needle => $label) {
                    if (stripos($v, (string) $needle) !== false) { // numeric keys such as '2560' become ints
                        return [$label];
                    }
                }
                return [];
            case 'Refresh rate':
                preg_match_all('/(\d{2,3})Hz/', $v, $m);
                return array_map(fn ($x) => $x . 'Hz', array_unique($m[1]));
            case 'Graphics':
                if (preg_match_all('/RTX \d{4}(?: Ti| SUPER)?/', $v, $m)) {
                    return array_map(fn ($x) => 'GeForce ' . $x, array_unique($m[0]));
                }
                if (stripos($v, 'Radeon') !== false) {
                    return ['AMD Radeon'];
                }
                if (stripos($v, 'NVIDIA') !== false) {
                    return ['NVIDIA'];
                }
                return [];
            case 'Operating system':
                foreach (['Windows 11 Pro', 'Windows 11', 'macOS', 'ChromeOS', 'iPadOS', 'iOS', 'Android', 'FreeDOS', 'Wear OS'] as $os) {
                    if (stripos($v, $os) !== false) {
                        return [$os === 'Windows 11 Pro' ? 'Windows 11' : $os];
                    }
                }
                return [];
            case 'Platform':
                $t = [];
                foreach (['PlayStation 5', 'Xbox Series X|S', 'Xbox One', 'Nintendo Switch 2', 'Nintendo Switch', 'PC', 'Windows', 'Android', 'iOS'] as $p) {
                    if (stripos($v, $p) !== false) {
                        $t[] = $p === 'Windows' ? 'PC' : $p;
                    }
                }
                if (in_array('Nintendo Switch 2', $t, true)) {
                    $t = array_diff($t, ['Nintendo Switch']);
                }
                return array_values(array_unique($t));
            case 'Connectivity':
                $t = [];
                foreach (['Bluetooth', 'USB-C', 'USB', 'Wi-Fi', 'LIGHTSPEED', 'wireless', '3.5mm', 'Ethernet', 'XLR', 'GSM', 'Zigbee'] as $w) {
                    if (stripos($v, $w) !== false) {
                        $t[] = $w === 'LIGHTSPEED' ? 'Wireless' : ucfirst($w);
                    }
                }
                if (in_array('USB-C', $t, true)) {
                    $t = array_diff($t, ['USB']);
                }
                return array_values(array_unique($t));
            case 'Wi-Fi standard':
                if (preg_match('/Wi-Fi (\d)E?/', $v, $m)) {
                    return ['Wi-Fi ' . $m[1]];
                }
                return [];
            case 'Main camera':
                if (preg_match('/(\d+)MP/', $v, $m)) {
                    return [$m[1] . 'MP'];
                }
                return [];
            case 'Battery':
                if (preg_match('/([\d,]+)\s?mAh/', $v, $m)) {
                    return [$m[1] . 'mAh'];
                }
                return [];
            case 'Panel':
                foreach (['Nano IPS', 'IPS Black', 'IPS', 'VA', 'OLED', 'TN'] as $p) {
                    if (stripos($v, $p) !== false) {
                        return [$p];
                    }
                }
                return [];
            case 'Ports':
                if (preg_match('/(\d+)\s?×\s?Gigabit/', $v, $m)) {
                    return [$m[1] . ' × Gigabit'];
                }
                return [];
            case 'PoE':
                return [stripos($v, 'PoE') !== false || preg_match('/\d+W/', $v) ? 'PoE' : 'No PoE'];
            case 'Socket':
            case 'Interface':
            case 'Form factor':
            case 'Type':
            case 'Print technology':
            case 'Licence':
            case 'Mount':
            case 'Channels':
            case 'Output':
            case 'Devices':
            case 'Users':
            default:
                $first = trim(preg_replace('/\(.*?\)/', '', preg_split('/,| \/ | or |;/', $v)[0]) ?? '');
                return ($first !== '' && mb_strlen($first) <= 30) ? [ucfirst($first)] : [];
        }
    }

    /** Natural ordering that also sorts sizes (8GB < 1TB) sensibly. */
    public static function compare(string $a, string $b): int
    {
        $va = self::magnitude($a);
        $vb = self::magnitude($b);
        if ($va !== null && $vb !== null) {
            return $va <=> $vb;
        }
        return strnatcasecmp($a, $b);
    }

    private static function magnitude(string $s): ?float
    {
        if (preg_match('/^(\d+(?:\.\d+)?)\s?(GB|TB|"|Hz|MP|mAh)$/i', str_replace(',', '', $s), $m)) {
            return (float) $m[1] * (strtoupper($m[2]) === 'TB' ? 1024 : 1);
        }
        return null;
    }
}
