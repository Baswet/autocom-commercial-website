# AutoCom Commercial Website

Storefront, product catalogue, enquiry/quotation system and owner admin for **AutoCom**, a computer and electronics shop at Highway Towers, 1st Floor, Rooms 110, 115 & 116, Nakuru.

- **Stack:** PHP 8.2+ (no framework, no Composer runtime dependencies) with MySQL/MariaDB in production and SQLite for development and tests. Runs on ordinary cPanel hosting.
- **Status:** ready for owner review. **Not launched.** See OWNER_CONFIRMATION_REQUIRED.md.

## Quick start (local preview)
```bash
cp .env.example .env                       # set APP_ENV=development and a random APP_KEY
php bin/migrate.php                        # create tables (idempotent)
php bin/seed.php --demo                    # owner-confirmed info, categories, real products (+ demo items)
php bin/create-admin.php you@example.com "Your Name"   # prompts for a password (12+ chars)
php -S 127.0.0.1:8000 -t public public/index.php
```
Open http://127.0.0.1:8000 for the shop and http://127.0.0.1:8000/admin for the admin.

## What's included
| Area | Features |
|---|---|
| Storefront | Homepage (hero carousel, highlights, categories, new arrivals, featured, offers, why-us, visit panel), shop with search, category, brand and stock filters, sorting, pagination, product pages with gallery, specs, related products, WhatsApp and quotation CTAs, quotation basket, contact form, about/support, privacy notice, 404 page |
| Admin | Sign-in with throttling, dashboard with launch checklist, products (create/edit/publish/archive, photos, price, stock, featured/new, SEO), categories, hero slides, promotions (approval + genuine previous prices), enquiries (status, notes, search, filter, CSV export), business info with **Confirmed** flags, activity log, password change |
| SEO | Unique titles and descriptions, canonical URLs, Open Graph, XML sitemap, robots.txt (blocks indexing until `SITE_INDEXABLE=1`), breadcrumbs, Product/Breadcrumb/ComputerStore JSON-LD built from verified data only |
| Truthfulness | Unconfirmed business details and demo products **cannot appear in production** (enforced in code). No fake prices, offers, reviews or ratings. |

## Project layout
```
app/Core           infrastructure: DB, router, auth, CSRF, sessions, uploads, settings, validator
app/Controllers    storefront + admin controllers
app/Repositories   catalogue queries
views/             PHP templates (escaped with e())
public/            web root: index.php, assets, uploads (no script execution)
database/migrations  SQL migrations (MySQL + SQLite)
bin/               migrate, seed, create-admin, backup
assets/images/     image collection (sources for the website photos)
research/          business/social/competitor research + screenshot archive (not published)
tests/             run.php (HTTP suite), screenshots.py, a11y.py, interaction.py
```

## Tests
```bash
php tests/run.php                                  # 121 functional + security checks (SQLite)
TEST_DB_DRIVER=mysql TEST_DB_USER=… TEST_DB_PASS=… php tests/run.php   # same suite on MySQL (drops/creates autocom_test)
python3 tests/screenshots.py && python3 tests/a11y.py && python3 tests/interaction.py   # needs a dev server on :8000
```
Results: TEST_REPORT.md.

## Documentation

* **MARKETPLACE.md** — the marketplace rebuild: pages, catalogue, ordering model, images, filters.
PROJECT_DISCOVERY · IMPLEMENTATION_PLAN · TECHNICAL_DECISIONS · OWNER_CONFIRMATION_REQUIRED · SECURITY · TEST_REPORT · DEPLOYMENT · ROLLBACK · ASSET_REGISTER.csv · CONTENT_SOURCE_REGISTER.csv · IMAGE_SOURCE_REGISTER.csv · IMAGE_PERMISSION_REPORT · IMAGE_ATTRIBUTION · IMAGE_RESEARCH_REPORT · research/BUSINESS_RESEARCH_REPORT · research/COMPETITOR_DESIGN_RESEARCH · research/SCREENSHOT_INDEX.csv

## Known limitations
- The NEXUS reference screenshot was never supplied, so the design follows the written brief and a side-by-side comparison is still pending.
- Product prices and stock aren't confirmed yet, so products show "Price on request / Available on request".
- Several photos are screen captures from Facebook (324–1152 px). Request the originals.
- There's no online payment or M-Pesa (deliberate; see TECHNICAL_DECISIONS TD-4). No customer accounts.
- No email notifications for new enquiries yet. The owner checks the admin dashboard; SMTP can be added once hosting is known.
- The `public/uploads/.htaccess` protections are Apache-specific. On Nginx/LiteSpeed, replicate them (see DEPLOYMENT.md).
