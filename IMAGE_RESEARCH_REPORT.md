# Image Research Report

## Sources investigated
| Source | Result |
|---|---|
| **AutoCom Facebook — "Autocom System Solution"** | 60+ photos. Best: shop interior, laptop counter, HP laptop and desktop stock, Hikvision/TP-Link/Mercury stock, Modio tablet, promo artwork. **Used: 13 captures** (owner-approved). |
| **AutoCom Facebook — "Autocom computers Nakuru"** | 24+ photos: branded mugs/T-shirts, Dell/HP mice, HP laptops, HP Elite desktops. Used: logo reference only. |
| **Unsplash** (licence verified at unsplash.com/license; filtered `license=free` to exclude paid Unsplash+ and sponsored iStock results) | Used 1 clean laptop-on-white image for the hero. Candidates rejected: images with prominent Apple/HP logos (would imply brand association) and dark or busy setups. |
| Pexels / Pixabay | Not needed once owner photos were available. |
| Manufacturer media (HP, Dell, Lenovo, TP-Link, Hikvision, Epson, Canon, Logitech) | Not used. Product pack-shots on clean backgrounds would suit product cards, but reseller use usually depends on partner/press terms. **Recommend asking suppliers or distributors for their reseller image packs.** |
| Instagram / TikTok / YouTube / X / LinkedIn | No AutoCom Nakuru accounts found. |

## Quality and optimisation
- Captures were trimmed of viewer margins, saved as high-quality JPEG in `assets/images/…`, then run through the site's image pipeline. The pipeline validates the file, re-encodes it to WebP at 1600 px and 600 px, randomises filenames and stores originals privately.
- Aspect ratios are preserved. Cards use a consistent `aspect-ratio` with `object-fit: cover`, and the product gallery uses `contain` so products are never stretched.
- Every `<img>` has explicit width and height; below-the-fold images use `loading="lazy"`.
- Duplicate check: the shop-counter photo is used for both the Laptops category and the hero/visit panel on purpose. No duplicate product images.
- Low-resolution captures (≤ 700 px): shop shelves, TP-Link router, Lenovo mice, Mercury UPS. They're acceptable in cards but should be replaced with originals.

## Photos to request from AutoCom (priority order)
1. **Original files** of the Facebook photos already used, ideally straight from the phone at full resolution.
2. **Shopfront / entrance** at Highway Towers, 1st floor, showing the AutoCom signage and room numbers. Useful for "Find us".
3. **Logo files** (SVG/PNG): "AUTOCOM Systems & Solutions" and/or the "AUTOCOM Computers Nakuru" mark.
4. Clean product shots on a plain white or grey background, one per listed product: EliteBook Folio, EliteDesk 800 G3, Modio M129, TP-Link switch and router, Hikvision cameras, Maverick 850, Lenovo mouse.
5. Category photos still missing: **TFT/LED screens, printers, point of sale**.
6. HP EliteBook 1030 G4 (draft listing waiting for a photo).
7. Optional: team or service desk photo (repairs/maintenance) for the About page, with staff consent.

Shooting tips for staff: shoot in daylight near a window, use a plain white sheet as background, keep the phone level, and take 3–4 angles per product plus the label or spec sticker.
