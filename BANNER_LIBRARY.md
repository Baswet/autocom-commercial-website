# AutoCom banner library

All banners, promo strips, category adverts and product adverts are defined in **one file**,
`app/Banners/library.php`, and drawn by **one component**, `views/partials/ad.php`
(styles: `public/assets/css/banners.css`; loader: `app/Repositories/Banners.php`).

## Folders

| Folder | Contents |
|---|---|
| `public/assets/banners/cut/` | Products with the background removed (transparent WebP) |
| `public/assets/banners/cat/` | Photos of a *kind* of product, for category adverts |
| `public/assets/banners/bg/`  | Background photographs |
| `tools/banners/cutout.py`    | The background-removal script used to make `cut/` |

## Entry fields

`key`, `style`, `eyebrow`, `title`, `text`, `label`/`url` (button), `label2`/`url2`, `art` (images),
`bg`, `chips` / `products` (product slugs; live prices), `product` (product adverts), `when` (dates).
Words are always HTML, never part of an image, so they stay sharp and editable.

## Design directions (from Pinterest research, 18 Dec 2026)

| Style | Direction | Used by |
|---|---|---|
| `premium` | A — dark navy, gold rings and gold button | Hero "Discover the Latest Technology", power strip |
| `bold` | B — split orange and yellow, heavy uppercase | Hero "Smart Choices", business strip, accessory advert |
| `future` | C — teal gradient, concentric rings, glass price chips | Hero "Find Your Next Smartphone", Wi-Fi strip, phone advert |
| `luxury` | D — cream, serif type, podium shadow | Hero "Upgrade Your Digital Lifestyle", audio advert |
| collage | E — tilted product cards with live prices | Hero "Smart Choices", creator strip, seasonal panels |
| `season` | F — Black Friday, Christmas, New Year, back-to-school, Valentine's, month end, weekend | Seasonal hero slide, deals and gaming pages |
| `gaming` | G — RGB photo, neon glow, perspective grid | Hero "Power Your Gaming Experience", console advert |
| `editorial` | H — paper, italic serif, rules, outlined issue number | Hero "Your Complete Computing Destination", creator strip, laptop advert |

## Rules

* Product adverts and price chips read the price from the catalogue (`shown_price`), so the advert,
  the product card, the product page and the cart always show the same figure.
* A product advert or chip only uses a product that has **its own photo** (never a similar-model photo).
* Category adverts show a photo of the *kind* of product with no price and no model claim.
* Seasonal entries show only on their dates (`when`); the first matching season leads the homepage carousel.
* No discounts are invented: adverts show the normal price only.

## Placements

| Page | Adverts |
|---|---|
| Home | 7-slide hero carousel (season + 6 campaigns), 12 category adverts, 5 product adverts and 4 promo strips between rails |
| Category pages | Matching product advert (phones, laptops, gaming, audio, accessories) + 6 adverts for other departments |
| Search, shop, deals, new arrivals | 2 product adverts + 6 department adverts after the results; seasonal panel on Deals |
| Gaming | Console advert + seasonal panel (Christmas / Black Friday / weekend) |
| Product pages | Matching product advert (when it is a different product) + 6 department adverts |

## Image sources

Public list: `/image-credits`. Full rows are in `IMAGE_SOURCE_REGISTER.csv`.

| Banner file | Source file | Creator | Licence | Page |
|---|---|---|---|---|
| `public/assets/banners/cut/iphone-15-pro.webp` | `assets/images/catalogue/apple-iphone-15-pro-256gb.jpg` | IPHONE 15 | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Apple_iPhone_15_Pro.jpg |
| `public/assets/banners/cut/iphone-16.webp` | `assets/images/catalogue/apple-iphone-16-128gb.jpg` | Padgriffin | CC BY 4.0 | https://commons.wikimedia.org/w/index.php?curid=171390877 |
| `public/assets/banners/cut/apple-tv-4k.webp` | `assets/images/catalogue/apple-tv-4k-3rd-generation.jpg` | Dillan Payne | CC BY-SA 4.0 | https://commons.wikimedia.org/w/index.php?curid=163985530 |
| `public/assets/banners/cut/canon-eos-2000d.webp` | `assets/images/catalogue/canon-eos-2000d-dslr-with-ef-s-18-55mm-lens.jpg` | Chris Calvin | CC BY-SA 4.0 | https://commons.wikimedia.org/w/index.php?curid=87369412 |
| `public/assets/banners/cut/mx-master-3s.webp` | `assets/images/catalogue/logitech-mx-master-3s-wireless-mouse.jpg` | Hayden Schiff | CC BY 4.0 | https://commons.wikimedia.org/w/index.php?curid=176469746 |
| `public/assets/banners/cut/switch-2.webp` | `assets/images/catalogue/nintendo-switch-2-console.jpg` | Crisco 1492 | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Nintendo_Switch_2_in_Docking_Console.jpg |
| `public/assets/banners/cut/dualsense.webp` | `assets/images/catalogue/sony-dualsense-wireless-controller.jpg` | Alex Cochrane | CC BY-SA 4.0 | https://commons.wikimedia.org/w/index.php?curid=99051832 |
| `public/assets/banners/cut/dualsense-edge.webp` | `assets/images/catalogue/sony-dualsense-edge-wireless-controller.jpg` | Sonson2 | CC0 | https://commons.wikimedia.org/w/index.php?curid=142183910 |
| `public/assets/banners/cut/laptop.webp` | `assets/images/hero/unsplash-giorgio-trovato-laptop-white.jpg` | Giorgio Trovato (@giorgiotrovato) | Unsplash License (free commercial use; no sale of unaltered copies) | https://unsplash.com/photos/macbook-pro-on-white-table-8krX0HkXw8c |
| `public/assets/banners/cut/router.webp` | `public/assets/types/wifi-routers-rep0-8.jpg` | Evan-Amos | Public domain | https://commons.wikimedia.org/wiki/File:Netgear-Nighthawk-AC1900-WiFi-Router.jpg |
| `public/assets/banners/cut/storage.webp` | `public/assets/types/external-storage-rep2-2.jpg` | Hayden Schiff | CC BY 4.0 | https://commons.wikimedia.org/wiki/File:Seagate_SRD0NF1_portable_hard_drive_HS1.jpg |
| `public/assets/banners/cut/tv.webp` | `public/assets/types/televisions-rep1-7.jpg` | LG전자 | CC BY 2.0 | https://commons.wikimedia.org/wiki/File:LG_smart_TV.jpg |
| `public/assets/banners/cat/audio.webp` | `public/assets/types/headphones-rep0-4.jpg` | MIKI Yoshihito from Sapporo City,Hokkaido., JAPAN | CC BY 2.0 | https://commons.wikimedia.org/wiki/File:JBL_LIVE_650_BTNC_(Over-Ear_Noise_Cancelling_Headphone)._(51127342181).jpg |
| `public/assets/banners/cat/home.webp` | `public/assets/types/smart-speakers-displays-rep0-1.jpg` | Robert Wetzlmayr | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Sonos_PLAY_1_wireless_speaker.jpg |
| `public/assets/banners/cat/printers.webp` | `public/assets/types/printers-rep1-0.jpg` | Dinkun Chen | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Canon_imageRUNNER_ADVANCE_DX_C5860_Color_Laser_Multifunction_Printer_%26_Canon_imageRUNNER_ADVANCE_DX_C7770_Color_Laser_Multifunction_Printer.jpg |
| `public/assets/banners/cat/watch.webp` | `public/assets/types/smartwatches-wearables-rep0-1.jpg` | TheArchivistMan | CC0 | https://commons.wikimedia.org/wiki/File:Huawei_Smartwatch_(Band_4).jpg |
| `public/assets/banners/bg/gaming-setup.webp` | `assets/images/promo/gaming-pc-setup.jpg` | Prolete | CC0 | https://commons.wikimedia.org/wiki/File:Informatique_gaming_pc.jpg |
