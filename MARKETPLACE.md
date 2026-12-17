# AutoCom Marketplace (December 2026 rebuild)

The storefront follows the layout conventions of large Kenyan marketplaces (top promo strip, search-first header,
department mega-menu, hero carousel with side tiles, coloured product rails, filter sidebar, product page with a
delivery & returns box). It uses AutoCom's own brand: logo blue `#0b4ea2` with the cyan accent `#16b8d4` from the logo.
No third-party code, logos, artwork or trademarks were copied.

## Pages
Home · All categories (`/categories`) · Department / subcategory (`/category/{slug}`) · Search (`/shop?q=`, `/search`) ·
Product (`/product/{slug}`) · Gaming landing (`/gaming`) · Deals (`/deals`, `/offers` → 301) · New arrivals · Cart ·
Checkout · Order confirmation (`/order/{ref}`) · Sign in / Register · My account, Orders, Order detail, Saved items,
Account details · About · Contact · Help Center (`/support`) · Warranty & repairs (`/warranty`) · Quotation list · Privacy.

## Catalogue
* 14 departments, 74 subcategories (`tools/catalogue/categories.py`). Existing categories kept their slugs and were
  attached to a department, so no URL or product was lost.
* 248 researched products (`tools/catalogue/products.py`): real current models with manufacturer-published specs.
  They are **catalogue listings** (`listing_type = catalogue`): **no price** ("Price on request") and availability
  "Available on request". They are *not* claimed as AutoCom shelf stock.
* AutoCom's own photographed stock keeps `listing_type = stock` and is labelled "In shop".
* Seed: `php bin/seed-catalogue.php` (idempotent; never modifies an existing product except to add a photo to a
  catalogue item that has none). Data: `database/seed/catalogue.json` (regenerate with `python tools/catalogue/export.py`).

## Ordering model (no online payment)
Cart → checkout (name, phone, collect at the shop or delivery, pay on collection / pay on delivery) → an order with a
reference like `AC261217-4658E` and status *Awaiting confirmation*. Staff open **Admin → Orders**, call the customer,
enter confirmed unit prices and delivery fee, and move the status on (Confirmed → Being prepared → Ready / Out for
delivery → Completed). Customers see prices and the staff note in **My account → Orders**. No card or M-Pesa data is
collected and no payment integration exists.

## Images
* 25 products have an openly licensed photo of the **exact model** (Wikimedia Commons; CC0 / CC BY / CC BY-SA), each
  credited on the product page and listed in `IMAGE_SOURCE_REGISTER.csv`. Candidates were matched by model tokens and
  then reviewed by hand: wrong generations, special editions, adverts, screenshots and look-alikes were rejected
  (list in `tools/catalogue/rejected.txt`).
* All other catalogue items show a branded illustrative tile ("Illustration — photo to be added"). Replace it by
  uploading a real photo in **Admin → Products → Edit**.
* Banners are built from CSS artwork (no stock photos).

## Search & filters
Full-text search across name, brand, model, SKU, keywords, specs and category; typeahead (`/api/suggest`).
Filters: category, brand, per-department spec facets (e.g. Processor, Memory, Storage, Platform, Panel), price (only once
prices exist) and "in stock at the shop". Sort: popularity, newest, name, price (when prices exist).
