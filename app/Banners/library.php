<?php
/**
 * AutoCom banner library — every campaign, promo strip, category advert and product advert in one place.
 *
 * Each entry is a reusable record rendered by views/partials/ad.php:
 *   key       unique id (also the CSS hook: .ad-{key})
 *   style     design direction: premium | bold | future | luxury | collage | season | gaming | editorial
 *   eyebrow, title, text, label, url   — the words (always HTML, never baked into images)
 *   art       images: [src, class, alt] — cut-outs or photos in public/assets/banners/{cut,cat,bg}
 *   bg        optional background photo (public/assets/banners/bg)
 *   chips     product slugs: the live price is read from the catalogue, so the advert always matches the product page
 *   products  product slugs for collage layouts (only products with their own photo are shown)
 *   when      optional dates: ['md' => [['12-01','12-26']], 'dow' => [6,7], 'dom' => [25,31], 'from' => 'Y-m-d', 'to' => 'Y-m-d']
 *
 * Photos: cut-outs of exact models are used only for that model (chips link to it); category adverts use
 * photos of the kind of product and never show a price or claim to be a particular listing.
 * Sources: see BANNER_LIBRARY.md.
 */
return [
    /* ---------------- Homepage hero campaigns (rotating) ---------------- */
    'hero' => [
        ['key' => 'h-latest', 'style' => 'premium', 'eyebrow' => 'New season · New tech', 'title' => 'Discover the Latest Technology',
            'text' => 'Flagship phones, consoles and streaming gear — order online and collect in Nakuru.', 'label' => 'Explore what’s new', 'url' => '/new-arrivals',
            'label2' => 'Shop phones', 'url2' => '/category/phones-tablets',
            'art' => [['cut/iphone-15-pro.webp', 'a-main', 'Apple iPhone 15 Pro in four finishes'], ['cut/apple-tv-4k.webp', 'a-side', 'Apple TV 4K with Siri Remote']],
            'chips' => ['apple-iphone-15-pro-256gb', 'apple-tv-4k-3rd-generation']],
        ['key' => 'h-lifestyle', 'style' => 'luxury', 'eyebrow' => 'Considered essentials', 'title' => 'Upgrade Your Digital Lifestyle',
            'text' => 'Beautifully made devices for the desk, the sofa and everything in between.', 'label' => 'Shop accessories', 'url' => '/category/accessories-peripherals',
            'art' => [['cut/mx-master-3s.webp', 'a-main', 'Logitech MX Master 3S mouse'], ['cut/apple-tv-4k.webp', 'a-side', 'Apple TV 4K']],
            'chips' => ['logitech-mx-master-3s-wireless-mouse', 'apple-tv-4k-3rd-generation']],
        ['key' => 'h-gaming', 'style' => 'gaming', 'eyebrow' => 'Gaming Zone', 'title' => 'Power Your Gaming Experience',
            'text' => 'Consoles, pro controllers, RTX laptops and RGB gear for every kind of player.', 'label' => 'Enter Gaming Zone', 'url' => '/gaming',
            'label2' => 'Consoles', 'url2' => '/category/consoles', 'bg' => 'bg/gaming-setup.webp',
            // The original HP Collection artwork is the Gaming Zone's dominant visual (moved here from the former HP campaign block).
            'art' => [['campaigns/hp-collection.webp', 'a-hpc', 'The HP laptop collection: three HP laptops floating above a gold stage']],
            'chips' => []],
        ['key' => 'h-smart', 'style' => 'bold', 'eyebrow' => 'Best value picks', 'title' => 'Smart Choices. Better Technology.',
            'text' => 'Hand-picked tech across every budget — see the price, add to cart, we call to arrange collection or delivery.', 'label' => 'See today’s picks', 'url' => '/deals',
            'products' => ['samsung-galaxy-a55-5g-256gb', 'logitech-mx-master-3s-wireless-mouse', 'nintendo-switch-oled-model', 'apple-airpods-pro-2nd-generation-usb-c']],
        ['key' => 'h-phone', 'style' => 'future', 'eyebrow' => 'Smartphones', 'title' => 'Find Your Next Smartphone',
            'text' => 'iPhone, Samsung Galaxy, Tecno, Infinix, Xiaomi and more — compare and choose.', 'label' => 'Browse smartphones', 'url' => '/category/phones-tablets',
            'art' => [['cut/iphone-16.webp', 'a-main', 'Apple iPhone 16 in ultramarine']],
            'chips' => ['apple-iphone-16-128gb', 'samsung-galaxy-s24-ultra-256gb']],
        ['key' => 'h-computing', 'style' => 'editorial', 'eyebrow' => 'Issue 01 · Computing', 'title' => 'Your Complete Computing Destination',
            'text' => 'Laptops, desktops, monitors, components and the accessories that tie them together.', 'label' => 'Shop computing', 'url' => '/category/computing',
            'label2' => 'Laptops', 'url2' => '/category/laptops',
            'art' => [['cut/laptop.webp', 'a-main', 'A slim laptop, open']]],
    ],

    /* ---------------- Seasonal campaigns (shown only on their dates) ---------------- */
    'season' => [
        ['key' => 's-blackfriday', 'style' => 'season', 'tone' => 'bf', 'eyebrow' => 'Black Friday week', 'title' => 'Black Friday Tech Picks',
            'text' => 'Our strongest-value consoles, phones and accessories in one place.', 'label' => 'Shop the picks', 'url' => '/deals',
            'products' => ['sony-playstation-5-pro-console', 'samsung-galaxy-s24-ultra-256gb', 'apple-airpods-pro-2nd-generation-usb-c'], 'when' => ['md' => [['11-20', '11-30']]]],
        ['key' => 's-christmas', 'style' => 'season', 'tone' => 'xmas', 'eyebrow' => 'Christmas gifting', 'title' => 'Tech Gifts They’ll Actually Use',
            'text' => 'Consoles, earbuds, controllers and cameras — order now, collect in Nakuru before the holidays.', 'label' => 'Shop gift ideas', 'url' => '/gaming',
            'products' => ['nintendo-switch-2-console', 'apple-airpods-pro-2nd-generation-usb-c', 'sony-dualsense-wireless-controller'], 'when' => ['md' => [['12-01', '12-26']]]],
        ['key' => 's-newyear', 'style' => 'season', 'tone' => 'ny', 'eyebrow' => 'New year, new setup', 'title' => 'Start the Year Upgraded',
            'text' => 'A faster laptop, a bigger screen or a cleaner desk — begin with the right tools.', 'label' => 'Shop computing', 'url' => '/category/computing',
            'products' => ['apple-macbook-pro-14-inch-m3', 'logitech-mx-master-3s-wireless-mouse', 'apple-iphone-16-128gb'], 'when' => ['md' => [['12-27', '12-31'], ['01-01', '01-10']]]],
        ['key' => 's-school', 'style' => 'season', 'tone' => 'school', 'eyebrow' => 'Back to school', 'title' => 'Ready for the New Term',
            'text' => 'Student laptops, tablets, earbuds and storage for coursework and revision.', 'label' => 'Shop student tech', 'url' => '/category/laptops?sort=price_asc',
            'products' => ['samsung-galaxy-tab-a9-11-inch-64gb', 'logitech-m185-wireless-mouse', 'seagate-barracuda-2tb-3-5-inch-hard-drive'], 'when' => ['md' => [['01-11', '01-31'], ['04-25', '05-10'], ['08-20', '09-05']]]],
        ['key' => 's-valentine', 'style' => 'season', 'tone' => 'love', 'eyebrow' => 'Valentine’s', 'title' => 'Gifts for the One You Love',
            'text' => 'Earbuds, smartwatches and phones to share the moment.', 'label' => 'Find a gift', 'url' => '/category/audio-entertainment',
            'products' => ['apple-airpods-pro-2nd-generation-usb-c', 'apple-iphone-16-128gb', 'dji-osmo-pocket-3-gimbal-camera'], 'when' => ['md' => [['02-01', '02-14']]]],
        ['key' => 's-month-end', 'style' => 'season', 'tone' => 'payday', 'eyebrow' => 'Month end', 'title' => 'Payday Upgrades',
            'text' => 'The month-end moment for the upgrade you have been planning.', 'label' => 'Shop best value', 'url' => '/shop?sort=price_asc',
            'products' => ['samsung-galaxy-a55-5g-256gb', 'logitech-g305-lightspeed-wireless-gaming-mouse', 'jackery-explorer-300-plus-portable-power-station'], 'when' => ['dom' => [25, 31]]],
        ['key' => 's-weekend', 'style' => 'season', 'tone' => 'weekend', 'eyebrow' => 'This weekend', 'title' => 'Weekend Game Night',
            'text' => 'Controllers, consoles and headsets — collect from the shop on Saturday.', 'label' => 'Shop gaming', 'url' => '/gaming',
            'products' => ['sony-dualsense-wireless-controller', 'microsoft-xbox-wireless-controller', 'nintendo-switch-oled-model'], 'when' => ['dow' => [5, 6, 7]]],
    ],

    /* ---------------- Promo strips between homepage sections ---------------- */
    'strip' => [
        ['key' => 'p-power', 'style' => 'premium', 'eyebrow' => 'Power cuts?', 'title' => 'Keep Working Through Every Outage',
            'text' => 'UPS units and portable power stations for laptops, routers and CCTV.', 'label' => 'Shop power', 'url' => '/category/ups-power',
            'products' => ['jackery-explorer-300-plus-portable-power-station']],
        ['key' => 'p-network', 'style' => 'future', 'eyebrow' => 'Home & office Wi-Fi', 'title' => 'Faster Wi-Fi in Every Room',
            'text' => 'Routers, mesh systems, switches and outdoor links.', 'label' => 'Shop networking', 'url' => '/category/networking',
            'art' => [['cut/router.webp', 'a-main', 'A dual-band Wi-Fi router']]],
        ['key' => 'p-creator', 'style' => 'editorial', 'eyebrow' => 'For creators', 'title' => 'Capture It. Edit It. Share It.',
            'text' => 'Cameras, lenses, gimbals and microphones.', 'label' => 'Shop cameras', 'url' => '/category/cameras-photography',
            'products' => ['canon-eos-2000d-dslr-with-ef-s-18-55mm-lens', 'dji-osmo-pocket-3-gimbal-camera', 'canon-rf-50mm-f-1-8-stm-lens']],
        ['key' => 'p-business', 'style' => 'bold', 'eyebrow' => 'For offices & schools', 'title' => 'Equip the Whole Team',
            'text' => 'Business laptops, printers and networking for every desk.', 'label' => 'Shop business', 'url' => '/category/business-laptops',
            'art' => [['cat/printers.webp', 'a-photo', 'Office printers in a workplace']]],
    ],

    /* ---------------- Category advertisements ---------------- */
    'category' => [
        ['key' => 'c-phones', 'cat' => 'phones-tablets', 'tone' => 'sky', 'title' => 'Smartphones', 'text' => 'iPhone, Galaxy, Tecno & more', 'url' => '/category/phones-tablets', 'art' => [['cut/iphone-16.webp', 'a-cut', 'A smartphone']]],
        ['key' => 'c-laptops', 'cat' => 'computing', 'tone' => 'navy', 'title' => 'Laptops & Computers', 'text' => 'For work, study and creating', 'url' => '/category/computing', 'art' => [['cut/laptop.webp', 'a-cut', 'A laptop']]],
        ['key' => 'c-gaming', 'cat' => 'gaming', 'tone' => 'violet', 'title' => 'Gaming', 'text' => 'Consoles, controllers & gear', 'url' => '/gaming', 'art' => [['cut/dualsense.webp', 'a-cut', 'A game controller']]],
        ['key' => 'c-tv', 'cat' => 'monitors-displays', 'tone' => 'ink', 'title' => 'TVs & Displays', 'text' => 'Smart TVs, monitors, projectors', 'url' => '/category/monitors-displays', 'art' => [['cut/tv.webp', 'a-cut', 'A flat-screen TV']]],
        ['key' => 'c-audio', 'cat' => 'audio-entertainment', 'tone' => 'coral', 'title' => 'Audio', 'text' => 'Headphones, earbuds, speakers', 'url' => '/category/audio-entertainment', 'art' => [['cat/audio.webp', 'a-photo', 'Over-ear headphones']]],
        ['key' => 'c-cameras', 'cat' => 'cameras-photography', 'tone' => 'sand', 'title' => 'Cameras', 'text' => 'Mirrorless, DSLR, action & drones', 'url' => '/category/cameras-photography', 'art' => [['cut/canon-eos-2000d.webp', 'a-cut', 'A DSLR camera']]],
        ['key' => 'c-watch', 'cat' => 'smartwatches-wearables', 'tone' => 'mint', 'title' => 'Smartwatches', 'text' => 'Fitness bands & smartwatches', 'url' => '/category/smartwatches-wearables', 'art' => [['cat/watch.webp', 'a-photo', 'A fitness band on a wrist']]],
        ['key' => 'c-acc', 'cat' => 'accessories-peripherals', 'tone' => 'lemon', 'title' => 'Accessories', 'text' => 'Mice, keyboards, hubs & bags', 'url' => '/category/accessories-peripherals', 'art' => [['cut/mx-master-3s.webp', 'a-cut', 'A wireless mouse']]],
        ['key' => 'c-storage', 'cat' => 'components-storage', 'tone' => 'steel', 'title' => 'Storage', 'text' => 'SSDs, hard drives & flash', 'url' => '/category/components-storage', 'art' => [['cut/storage.webp', 'a-cut', 'A portable hard drive']]],
        ['key' => 'c-network', 'cat' => 'networking', 'tone' => 'teal', 'title' => 'Networking', 'text' => 'Routers, mesh & switches', 'url' => '/category/networking', 'art' => [['cut/router.webp', 'a-cut', 'A Wi-Fi router']]],
        ['key' => 'c-print', 'cat' => 'printers-office', 'tone' => 'peach', 'title' => 'Printers', 'text' => 'Ink tank, laser & scanners', 'url' => '/category/printers-office', 'art' => [['cat/printers.webp', 'a-photo', 'Office printers']]],
        ['key' => 'c-home', 'cat' => 'smart-home', 'tone' => 'rose', 'title' => 'Home Electronics', 'text' => 'Smart speakers, plugs & streaming', 'url' => '/category/smart-home', 'art' => [['cat/home.webp', 'a-photo', 'A smart speaker at home']]],
    ],

    /* ---------------- Product campaign adverts (live catalogue price) ---------------- */
    'product' => [
        ['key' => 'x-phone', 'style' => 'future', 'eyebrow' => 'Smartphone of the week', 'product' => 'apple-iphone-16-128gb', 'cut' => 'cut/iphone-16.webp', 'text' => 'A18 chip, 48MP Fusion camera and the new Camera Control button.', 'for' => ['phones-tablets', 'smartphones', 'iphones']],
        ['key' => 'x-laptop', 'style' => 'editorial', 'eyebrow' => 'Laptop spotlight', 'product' => 'apple-macbook-pro-14-inch-m3', 'text' => '14-inch Liquid Retina XDR display and Apple M3 chip.', 'for' => ['computing', 'laptops', 'macbooks', 'business-laptops']],
        ['key' => 'x-gaming', 'style' => 'gaming', 'eyebrow' => 'Console spotlight', 'product' => 'sony-playstation-5-pro-console', 'text' => 'Sony’s most powerful PlayStation, for 4K gaming at higher frame rates.', 'for' => ['gaming', 'consoles']],
        ['key' => 'x-audio', 'style' => 'luxury', 'eyebrow' => 'Audio pick', 'product' => 'apple-airpods-pro-2nd-generation-usb-c', 'text' => 'Active noise cancellation, Adaptive Audio and a USB-C case.', 'for' => ['audio-entertainment', 'earbuds-audio', 'headphones']],
        ['key' => 'x-acc', 'style' => 'bold', 'eyebrow' => 'Accessory of the week', 'product' => 'logitech-mx-master-3s-wireless-mouse', 'cut' => 'cut/mx-master-3s.webp', 'text' => 'Quiet clicks, 8K DPI tracking and MagSpeed scrolling.', 'for' => ['accessories-peripherals', 'keyboards-mice']],
    ],
];
