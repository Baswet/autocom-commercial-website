<?php
/**
 * Campaign compositions (design language v6). Each entry picks a template ('tpl') from
 * views/partials/campaign.php; see design-research/banner-blueprints for the blueprint behind each.
 *
 * - 'products' are real product slugs: their live KSh price is shown and the item links to it.
 * - 'art' cut-outs are only used for the exact product they show, or for a category link.
 * - All text is HTML, not baked into images.
 */
return [
    'cinematic-gaming' => ['tpl' => 'cinematic', 'kicker' => 'Next-gen gaming', 'title' => 'Play at the edge of 4K',
        'text' => 'PlayStation 5 Pro, Switch 2 and the controllers to match — ready to order in Nakuru.',
        'cta' => 'Shop consoles', 'href' => '/category/consoles', 'products' => ['sony-playstation-5-pro-console', 'nintendo-switch-2-console']],
    'trails-phones' => ['tpl' => 'trails', 'kicker' => 'Smartphones', 'title' => 'Fast phones. Faster choices.',
        'text' => 'iPhone, Galaxy, Pixel, Tecno and Infinix — compare and order online.',
        'cta' => 'Shop smartphones', 'href' => '/category/smartphones',
        'art' => [['cut/iphone-16.webp', 'apple-iphone-16-128gb'], ['cut/iphone-15-pro.webp', 'apple-iphone-15-pro-256gb']]],
    'split-work-play' => ['tpl' => 'split', 'left' => ['kicker' => 'Work', 'title' => 'Laptops that keep up', 'href' => '/category/laptops', 'cta' => 'Shop laptops', 'art' => 'cut/laptop.webp', 'alt' => 'An open laptop'],
        'right' => ['kicker' => 'Play', 'title' => 'Gaming anywhere', 'href' => '/product/nintendo-switch-oled-model', 'cta' => 'See Switch OLED', 'art' => 'cut/switch-oled.webp', 'alt' => 'Nintendo Switch OLED Model', 'product' => 'nintendo-switch-oled-model']],
    'bigtype-play' => ['tpl' => 'bigtype', 'word' => 'PLAY', 'kicker' => 'Controllers & gear', 'title' => 'Feel every move',
        'text' => 'DualSense Edge, Xbox controllers and pro accessories.', 'cta' => 'Shop controllers', 'href' => '/category/controllers-console-accessories',
        'art' => [['cut/dualsense-edge.webp', 'sony-dualsense-edge-wireless-controller']]],
    'float-desk' => ['tpl' => 'float', 'kicker' => 'Accessories', 'title' => 'Small upgrades, big difference',
        'text' => 'Mice, chargers and controllers that make every day smoother.', 'cta' => 'Shop accessories', 'href' => '/category/accessories-peripherals',
        'art' => [['cut/mx-master-3s.webp', 'logitech-mx-master-3s-wireless-mouse'], ['cut/ugreen-car-charger.webp', 'ugreen-30w-usb-c-usb-a-car-charger'], ['cut/dualsense.webp', 'sony-dualsense-wireless-controller']]],
    'cover-laptops' => ['tpl' => 'cover', 'masthead' => 'AutoCom Edit', 'issue' => 'The laptop issue', 'product' => 'apple-macbook-pro-14-inch-m3',
        'lines' => [['Business laptops', '/category/business-laptops'], ['MacBooks', '/category/macbooks'], ['Gaming laptops', '/category/gaming-laptops'], ['Chromebooks', '/category/chromebooks']]],
    'angle-gaming' => ['tpl' => 'angle', 'kicker' => 'Gaming accessories', 'title' => 'Gear up. Level up.',
        'text' => 'Headsets, keyboards, mice and controllers for every platform.', 'cta' => 'Shop gaming gear', 'href' => '/gaming',
        'art' => [['cut/dualsense.webp', 'sony-dualsense-wireless-controller']]],
    'road-car' => ['tpl' => 'road', 'kicker' => 'New: Car Electronics', 'title' => 'Ready for the road',
        'text' => 'Dash cams, fast car chargers, phone mounts, jump starters and tyre inflators.', 'cta' => 'Shop car electronics', 'href' => '/category/car-electronics',
        'art' => [['cut/ugreen-car-charger.webp', 'ugreen-30w-usb-c-usb-a-car-charger']], 'products' => ['70mai-dash-cam-a500s', 'noco-boost-plus-gb40-jump-starter']],
    'room-smart' => ['tpl' => 'room', 'kicker' => 'Smart home', 'title' => 'Make your home a little smarter',
        'text' => 'Speakers, plugs, bulbs and cameras that work together.', 'cta' => 'Shop smart home', 'href' => '/category/smart-home',
        'spots' => [['speaker', 'Smart speakers', '/category/smart-speakers-displays'], ['bulb', 'Smart bulbs & plugs', '/category/smart-plugs-lighting'], ['cam', 'Wi-Fi cameras', '/category/wifi-cameras-doorbells'], ['sensor', 'Sensors & hubs', '/category/smart-sensors']]],
    'wall-tv' => ['tpl' => 'wall', 'kicker' => 'TVs & displays', 'title' => 'The big screen, sorted',
        'text' => 'Smart TVs, monitors and projectors for home and office.', 'cta' => 'Shop TVs', 'href' => '/category/televisions', 'art' => 'cut/tv.webp'],
    'wave-audio' => ['tpl' => 'wave', 'kicker' => 'Audio', 'title' => 'Hear the difference',
        'text' => 'Headphones, earbuds, speakers and soundbars.', 'cta' => 'Shop audio', 'href' => '/category/audio-entertainment', 'art' => 'cat/audio.webp',
        'products' => ['apple-airpods-pro-2nd-generation-usb-c']],
    'glass-tv-stream' => ['tpl' => 'glass', 'kicker' => 'Streaming', 'title' => 'Turn any screen into a smart one',
        'text' => 'Apple TV 4K and streaming sticks for movies, sport and music.', 'cta' => 'Shop streaming', 'href' => '/category/streaming-devices',
        'art' => [['cut/apple-tv-4k.webp', 'apple-tv-4k-3rd-generation']]],
];
