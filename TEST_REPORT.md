# Test Report

_Run on 25 November 2026 · PHP 8.3.6 · SQLite 3 and MariaDB 10.11.14 · Google Chrome (headless) via Playwright._

## Marketplace rebuild — 17 Dec 2026

* `php tests/run.php`: **145 passed, 0 failed** (now runs on Windows as well as Linux). New checks cover cart,
  checkout validation, order reference, order privacy (404 for other visitors), cart clearing, invalid payment method,
  customer registration with guest-order linking, wishlist, account sign-in gate, login open-redirect, typeahead API,
  gaming page and natural name sorting.
* Note: on Windows the two "PHP disguised as image" upload checks can fail intermittently because antivirus removes the
  deliberately malicious test file before it is sent; they passed on the final run.
* Manual browser checks (desktop 1366px, tablet 800px, mobile 375px): home, categories, listing + filters drawer,
  product, gaming, cart, checkout, account pages, mobile menu drawer; no console errors.

## Summary
| Suite | Result |
|---|---|
| Functional + security HTTP suite (`php tests/run.php`), SQLite | **121/121 passed** |
| Same suite on MariaDB 10.11 (`TEST_DB_DRIVER=mysql`) | **121/121 passed** |
| Accessibility: axe-core 4.x, WCAG 2.0/2.1 A+AA, 9 pages × desktop and mobile (`tests/a11y.py`) | **0 violations** (after fixes, below) |
| Keyboard, reduced motion, carousel, drawer, tap targets (`tests/interaction.py`) | **13/13 passed** |
| Responsive layout: 9 pages × 1440 / 820 / 390 / 320 px, horizontal overflow and broken images (`tests/screenshots.py`) | **No overflow, no broken images** (the only flag is the intentional 404 test page) |
| Performance: homepage on throttled 1.6 Mbps / 150 ms | ~334 KB, 11 requests, LCP ≈ 0.9 s, CLS 0 |
| Backup → restore (`bin/backup.sh`) | Archive created, extracted, DB readable |

## Defects found during testing and fixed
| # | Defect | Fix |
|---|---|---|
| 1 | **MySQL only:** login rate-limit key (135 chars) exceeded `rate_limits.bucket` (120). Login errored, so throttling failed on MySQL. SQLite hid the bug. | Keys hashed to a fixed length; generic length guard in `RateLimiter` |
| 2 | Horizontal overflow at 320 px (grid children, footer email row, spec table, long tags) | `min-width:0` on grid children, wrapping rules, `minmax(min(320px,100%),1fr)` |
| 3 | WhatsApp button contrast below AA (white on #128c4a) | Darkened to #0b7339 |
| 4 | Mobile sort `<select>` lost its label (`display:none`) | Visually hidden but still announced |
| 5 | Upload error messages double-escaped | Escaping only at output |
| 6 | Demo items sorted ahead of real products in New arrivals | Demo records dated earlier |
| 7 | Dashboard gap counts included demo items | Demo excluded |
| 8 | **Fresh-clone install failed:** `.gitignore` excluded `*.sql`, so the migration was never committed | Migrations whitelisted; regression check added; fresh clone verified |
| 9 | `.env` inline `# comments` were read as part of the value | Parser strips inline comments on unquoted values |

## Not tested / limitations
- **Apache `.htaccess` rules** (uploads no-exec, dotfile block, HTTPS redirect) are not exercised by PHP's built-in server. Verify on staging: request `/uploads/x.php` and expect 403, then `/.env` and expect 403.
- **Real devices:** layout was tested in emulated viewports, not on a physical mid-range Android phone. Do a spot check on staging.
- **Email delivery:** not built, so not tested.
- **Admin pages:** only the login page went through the axe audit; the other admin screens were reviewed visually.
- **NEXUS visual comparison:** the screenshot wasn't supplied, so this is pending.
- **Load testing:** not performed (expected traffic is small).

## Full results (functional + security suite)
| Check | SQLite | MySQL |
|---|---|---|
| GET / → 200 | ✅ Pass | ✅ |
| GET /shop → 200 | ✅ Pass | ✅ |
| GET /category/laptops → 200 | ✅ Pass | ✅ |
| GET /new-arrivals → 200 | ✅ Pass | ✅ |
| GET /offers → 200 | ✅ Pass | ✅ |
| GET /about → 200 | ✅ Pass | ✅ |
| GET /contact → 200 | ✅ Pass | ✅ |
| GET /quote → 200 | ✅ Pass | ✅ |
| GET /privacy → 200 | ✅ Pass | ✅ |
| GET /product/hp-elitebook-folio-laptop → 200 | ✅ Pass | ✅ |
| GET /sitemap.xml → 200 | ✅ Pass | ✅ |
| GET /robots.txt → 200 | ✅ Pass | ✅ |
| Unknown product → 404 | ✅ Pass | ✅ |
| Unknown page → 404 with search box | ✅ Pass | ✅ |
| Trailing slash redirects to canonical | ✅ Pass | ✅ |
| Homepage hero headline present | ✅ Pass | ✅ |
| Homepage shows categories | ✅ Pass | ✅ |
| Unique <title> + meta description + canonical | ✅ Pass | ✅ |
| Open Graph tags present | ✅ Pass | ✅ |
| Dev build is noindex | ✅ Pass | ✅ |
| Search by name finds EliteBook | ✅ Pass | ✅ |
| Search by brand (tp-link) finds products | ✅ Pass | ✅ |
| Search by model (M129) finds tablet | ✅ Pass | ✅ |
| Search by keyword (surveillance) finds CCTV | ✅ Pass | ✅ |
| Search with no results shows empty state | ✅ Pass | ✅ |
| Category filter limits results | ✅ Pass | ✅ |
| Sort by name orders A→Z | ✅ Pass | ✅ |
| Brand filter works | ✅ Pass | ✅ |
| Pagination param out of range is clamped | ✅ Pass | ✅ |
| Product page shows specs table | ✅ Pass | ✅ |
| Product page shows Price on request (no invented price) | ✅ Pass | ✅ |
| Product JSON-LD present without offers when no price | ✅ Pass | ✅ |
| No review/rating structured data anywhere | ✅ Pass | ✅ |
| WhatsApp link uses verified number in intl format | ✅ Pass | ✅ |
| WhatsApp message is URL-encoded with product name + page link | ✅ Pass | ✅ |
| Gallery thumbnails render for multi-image product | ✅ Pass | ✅ |
| Related products shown | ✅ Pass | ✅ |
| Images have explicit dimensions | ✅ Pass | ✅ |
| Header Content-Security-Policy | ✅ Pass | ✅ |
| Header X-Content-Type-Options: nosniff | ✅ Pass | ✅ |
| Header X-Frame-Options: DENY | ✅ Pass | ✅ |
| Header Referrer-Policy | ✅ Pass | ✅ |
| Session cookie HttpOnly + SameSite=Lax | ✅ Pass | ✅ |
| Admin pages send no-store + noindex | ✅ Pass | ✅ |
| POST without CSRF token → 419 | ✅ Pass | ✅ |
| POST with wrong CSRF token → 419 | ✅ Pass | ✅ |
| Invalid phone/consent rejected with redirect back | ✅ Pass | ✅ |
| Field errors shown and linked (aria-invalid) | ✅ Pass | ✅ |
| Valid enquiry accepted → sent | ✅ Pass | ✅ |
| Thank-you page shows reference | ✅ Pass | ✅ |
| Honeypot submission silently discarded | ✅ Pass | ✅ |
| Too-fast submission silently discarded | ✅ Pass | ✅ |
| Add to quotation list | ✅ Pass | ✅ |
| Open redirect blocked on quote return | ✅ Pass | ✅ |
| Header badge shows count | ✅ Pass | ✅ |
| Quotation request submitted and list cleared | ✅ Pass | ✅ |
| Enquiries limited per IP (6th blocked) | ✅ Pass | ✅ |
| Anonymous GET /admin → login | ✅ Pass | ✅ |
| Anonymous GET /admin/products → login | ✅ Pass | ✅ |
| Anonymous GET /admin/products/new → login | ✅ Pass | ✅ |
| Anonymous GET /admin/enquiries → login | ✅ Pass | ✅ |
| Anonymous GET /admin/settings → login | ✅ Pass | ✅ |
| Anonymous GET /admin/audit → login | ✅ Pass | ✅ |
| Anonymous GET /admin/enquiries/export → login | ✅ Pass | ✅ |
| Anonymous write (create product) denied | ✅ Pass | ✅ |
| Anonymous write (settings) denied | ✅ Pass | ✅ |
| Login throttled after 5 failures (even with right password) | ✅ Pass | ✅ |
| Generic error for unknown account (no user enumeration) | ✅ Pass | ✅ |
| Owner can sign in | ✅ Pass | ✅ |
| Session ID regenerated on login | ✅ Pass | ✅ |
| Dashboard loads with launch checklist | ✅ Pass | ✅ |
| Session bound to user agent (stolen cookie rejected) | ✅ Pass | ✅ |
| Create product (draft) | ✅ Pass | ✅ |
| Draft not visible publicly | ✅ Pass | ✅ |
| Publish + price/stock update visible | ✅ Pass | ✅ |
| Product name HTML-escaped | ✅ Pass | ✅ |
| Priced product JSON-LD includes KES offer | ✅ Pass | ✅ |
| Negative price rejected | ✅ Pass | ✅ |
| Archive hides product | ✅ Pass | ✅ |
| Audit log records price change & archive | ✅ Pass | ✅ |
| Valid JPEG accepted and converted to WebP | ✅ Pass | ✅ |
| Upload filename randomised | ✅ Pass | ✅ |
| PHP disguised as JPG rejected | ✅ Pass | ✅ |
| .php extension rejected | ✅ Pass | ✅ |
| Polyglot JPEG re-encoded (no PHP payload in public files) | ✅ Pass | ✅ |
| No .php/.jpg originals in public uploads | ✅ Pass | ✅ |
| Oversized dimensions rejected | ✅ Pass | ✅ |
| Too-small image rejected | ✅ Pass | ✅ |
| Oversized file (>5 MB) rejected | ✅ Pass | ✅ |
| Upload messages escaped | ✅ Pass | ✅ |
| Uploads .htaccess denies script execution | ✅ Pass | ✅ |
| Create category visible on site | ✅ Pass | ✅ |
| Hero button links must be internal | ✅ Pass | ✅ |
| Enquiries list shows submissions | ✅ Pass | ✅ |
| Stored XSS escaped in admin list | ✅ Pass | ✅ |
| Stored XSS escaped in enquiry detail | ✅ Pass | ✅ |
| Status update + internal note | ✅ Pass | ✅ |
| Filter enquiries by status | ✅ Pass | ✅ |
| Enquiry personal data not exposed publicly | ✅ Pass | ✅ |
| CSV export (owner only) with formula-injection guard | ✅ Pass | ✅ |
| Injection handled: ' OR 1=1 -- | ✅ Pass | ✅ |
| Injection handled: " OR ""=" | ✅ Pass | ✅ |
| Injection handled: 1; DROP TABLE products | ✅ Pass | ✅ |
| Injection handled: %' UNION SELECT passwo | ✅ Pass | ✅ |
| Products table intact after injection attempts | ✅ Pass | ✅ |
| Category slug injection → 404 | ✅ Pass | ✅ |
| Production: preview banner hidden | ✅ Pass | ✅ |
| Production: demo products hidden | ✅ Pass | ✅ |
| Production: demo product URL → 404 | ✅ Pass | ✅ |
| Production: unverified email hidden | ✅ Pass | ✅ |
| Production: unverified highlights hidden | ✅ Pass | ✅ |
| Production: verified phone shown | ✅ Pass | ✅ |
| Production: verified hours shown | ✅ Pass | ✅ |
| Production: no "Unverified" labels | ✅ Pass | ✅ |
| Production: LocalBusiness JSON-LD from verified data only | ✅ Pass | ✅ |
| Production: robots.txt blocks until SITE_INDEXABLE=1 | ✅ Pass | ✅ |
| Production: errors show no stack traces | ✅ Pass | ✅ |
| Migrations are tracked in Git (fresh installs get the schema) | ✅ Pass | ✅ |
| .env not tracked | ✅ Pass | ✅ |
| No database / uploads / sessions tracked | ✅ Pass | ✅ |
| No secrets in tracked files | ✅ Pass | ✅ |
