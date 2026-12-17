# Technical Decisions

## TD-1 Stack: framework-free PHP 8.2+ with PDO
- Runs on ordinary cPanel shared hosting: no long-running processes, containers or build step.
- No Composer runtime dependencies. You upload the files and point the document root at `public/`.
- Clean separation: `app/Core` (infrastructure), `app/Repositories` (persistence), `app/Controllers` (request handling), `views/` (templates).

## TD-2 Database: MySQL/MariaDB in production, SQLite for development/tests
- One `DB` class over PDO with prepared statements only (`ATTR_EMULATE_PREPARES = false` on MySQL).
- Migrations are plain SQL files with three tokens (`{{PK}}`, `{{TABLE_OPTS}}`, `{{BOOL}}`) translated per driver, applied in order and recorded in a `migrations` table. `php bin/migrate.php` is idempotent.
- Indexes on slug, category, status, flags and created_at for listing, search and filter queries.

## TD-3 Truthfulness enforced in code, not just in docs
- **Business settings** each carry a `verified` flag. In `APP_ENV=production`, unverified values are never rendered; in development they show with an "Unverified" badge.
- **Demo products** carry `is_demo = 1`. In production every public query excludes them, and the admin dashboard warns while any remain.
- **WhatsApp CTA** stays disabled unless a verified WhatsApp number exists.
- **Structured data**: `LocalBusiness` JSON-LD is emitted only when name, address and phone are all verified. `Product` JSON-LD omits `offers` when there is no confirmed price and never includes ratings.
- **Previous price** ("was" price) is shown only when the product is linked to an active, admin-approved promotion.

## TD-4 Quote basket instead of a cart
- A session-based "Quote list" lets customers collect products and submit one quotation request. There is no payment, no card collection and no false "order placed" message.
- M-Pesa/online checkout is deferred (see OWNER_CONFIRMATION_REQUIRED.md).

## TD-5 Server-rendered HTML, minimal JS
- Pages are server-rendered for SEO and slow connections. Vanilla JS (~6 KB) handles the menu, filter drawer, hero carousel and gallery.
- CSP `script-src 'self'`: no inline scripts and no third-party scripts or fonts. Inter is self-hosted (OFL).

## TD-6 Uploads
- Validated by extension allow-list, `finfo` MIME, `getimagesize` signature, size (5 MB) and dimensions (≤ 6000 px).
- Re-encoded by GD into WebP (1600 px and 600 px variants) with random hex filenames, which strips metadata and embedded payloads.
- Originals are kept outside the web root in `storage/originals/`. `public/uploads/.htaccess` disables script execution.

## TD-7 Auth
- Single `owner` role for release 1. `Auth::requireRole()` takes a role list, so staff roles can be added later.
- Passwords use Argon2id (falls back to bcrypt if unavailable). Sessions use HttpOnly, SameSite=Lax and Secure on HTTPS, with ID regeneration at login.
- Login throttling: after 5 failures per IP+username in 15 minutes, further attempts are refused with a generic message.

## TD-8 Testing
- Zero-dependency test runner (`php tests/run.php`) boots PHP's built-in server against a temporary SQLite DB. It runs functional and security tests over real HTTP.
- Visual checks use Playwright + Chrome (`tests/screenshots.py`).
