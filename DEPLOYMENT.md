# Deployment Guide (cPanel / shared hosting)

> **Do not deploy until the owner has approved launch** (OWNER_CONFIRMATION_REQUIRED.md). Deploy to a staging subdomain first. Never touch other sites on the account (CampusHub, Ngazi, Germaine Institute, AU-ELECT, CARN).

## 1. Requirements
- PHP **8.2+** with extensions pdo_mysql, gd (WebP), fileinfo, mbstring, sodium (Argon2id). Check with `php -m`.
- MySQL 5.7+/8 or MariaDB 10.4+ (tested on MariaDB 10.11).
- Apache/LiteSpeed with `.htaccess` (mod_rewrite), or Nginx with equivalent rules.
- SSH/Terminal access is recommended (for `bin/` scripts). Without it, see §6.

## 2. Create the database (cPanel → MySQL® Databases)
Create a database (e.g. `cpuser_autocom`) and a user with a strong password. Grant ALL PRIVILEGES on that database only.

## 3. Upload the code
- Preferred: create a **new** subdomain (e.g. `staging.autocom.co.ke`) or addon domain whose document root is `…/autocom-commercial-website/public`.
- Upload via `git clone` (private repo) or the zip from the release, **outside** `public_html` where possible: `/home/cpuser/autocom-commercial-website/`.
- If the document root can't point at `public/`, put the project outside the web root and copy only `public/*` into the domain folder. Then edit the `require` path at the top of `index.php` to point to the real `app/bootstrap.php`.

## 4. Configure
```bash
cd ~/autocom-commercial-website
cp .env.example .env && chmod 600 .env
# Edit .env:
#   APP_ENV=production
#   APP_URL=https://staging.autocom.co.ke
#   APP_KEY=<php -r "echo bin2hex(random_bytes(32));">
#   DB_DRIVER=mysql, DB_HOST=localhost, DB_NAME/DB_USER/DB_PASS
#   SITE_INDEXABLE=0   (set to 1 only at go-live)
chmod -R 755 storage public/uploads
```

## 5. Install
```bash
php bin/migrate.php
php bin/seed.php                 # NO --demo in production (it is refused anyway)
php bin/create-admin.php owner@autocom… "Owner Name"
```
Then sign in at `/admin`. Review **Business info** and tick **Confirmed** only for verified details. Add real prices and stock, and upload original photos.

## 6. Without SSH
Run the same steps locally against the production database (if remote MySQL is allowed). Alternatively, export the local MySQL DB (`mysqldump`) and import it with phpMyAdmin. Create the admin locally first.

## 7. Go-live checklist
- [ ] Staging reviewed and approved by the owner
- [ ] HTTPS active; HTTPS redirect uncommented in `public/.htaccess`
- [ ] `APP_ENV=production`, the preview banner is gone, and no demo items are visible
- [ ] Dashboard "Before you launch" box is empty
- [ ] Test enquiry submitted and visible in admin; WhatsApp button opens the right number
- [ ] Backup cron configured (ROLLBACK.md §1) and a first backup taken
- [ ] `SITE_INDEXABLE=1`, then submit `https://domain/sitemap.xml` in Google Search Console
- [ ] Optionally create/claim the Google Business Profile for the shop (separate from the building's listing)

## 8. Nginx equivalent
```nginx
root /home/cpuser/autocom-commercial-website/public;
location / { try_files $uri /index.php?$query_string; }
location ~ ^/uploads/.*\.(php|phtml|phar|pl|py|cgi|sh|html?|svg|js)$ { deny all; }
location ~ /\.(?!well-known) { deny all; }
location ~ \.php$ { include fastcgi_params; fastcgi_param SCRIPT_FILENAME $document_root/index.php; fastcgi_pass unix:/run/php/php8.2-fpm.sock; }
```

## 9. Updating later
1. `bash bin/backup.sh` (verify the archive)
2. `git pull` (or upload the changed files)
3. `php bin/migrate.php`
4. Smoke test `/`, `/shop`, one product, `/contact`, `/admin`. If anything fails, follow ROLLBACK.md.

## 10. This account (germaineinstitute.ac.ke cPanel) — marketplace release
* Target: a **new subdomain with its own folder** (proposed `autocom.germaineinstitute.ac.ke`), document root
  `~/autocom.germaineinstitute.ac.ke/public`. No other site's folder, database or DNS record is touched.
* PHP: select **8.2** for that subdomain only (MultiPHP Manager). The account default stays 7.4.
* Database: **SQLite** at `storage/db/autocom.sqlite` (outside the web root) — no MySQL user or password to create.
* Upload `ac-code.zip`, `ac-img1a.zip`, `ac-img1b.zip`, `ac-img2.zip` into the folder and extract.
* Create `.env` in the folder (not in `public/`): `APP_ENV=production`, `APP_URL=https://autocom.germaineinstitute.ac.ke`,
  a new random `APP_KEY`, `DB_DRIVER=sqlite`, `SITE_INDEXABLE=0`, and a one-time `SETUP_TOKEN` (48+ random hex chars).
* Open `https://<domain>/setup.php?token=<SETUP_TOKEN>` → **Run install** → the owner creates the admin account with
  their own password → setup locks. Then delete `public/setup.php` and the `SETUP_TOKEN` line.
* Enable AutoSSL for the subdomain, then uncomment the HTTPS redirect in `public/.htaccess`.
* Backup/rollback: before any later update, copy the folder to `~/autocom-backups/<date>/` (includes the SQLite DB);
  rollback = restore that copy. A brand-new subdomain can be rolled back by removing the subdomain and its folder.

### Deploy log — 17 Dec 2026
* Created subdomain `autocom.germaineinstitute.ac.ke` → `/home2/germaine/autocom.germaineinstitute.ac.ke/public`, PHP ea-php82
  (8.2.36; pdo_sqlite, gd+WebP, sodium, mbstring, fileinfo present). No other site, folder or setting was changed.
* No pre-existing autocom folder/subdomain, so no backup was needed for this first release.
* Uploaded 4 zips, extracted, removed the zips. `.env` written on the server (0600, fresh keys, SQLite, SITE_INDEXABLE=0).
  Note: re-applying the PHP version is needed if `public/.htaccess` is replaced (cPanel keeps its handler block there).
* setup.php install: 2 migrations, 88 categories, 8 shop products + 248 catalogue products, 25 photos, banners.
* Let's Encrypt certificate active (valid to 17 Mar 2027); HTTP→HTTPS redirect and secure session cookie enabled.
* Live checks: all public pages 200, 404 page, robots `Disallow: /` (pre-launch), security headers present,
  `.env`/DB/app files not web-accessible, cart add (AJAX) and checkout page work. No test orders were placed on production.
* Pending: owner creates the admin in setup.php → then delete `public/setup.php` and `SETUP_TOKEN` from `.env`.

## 11. v2 storefront deploy — 17 Dec 2026
- Backup taken first: `/home2/germaine/autocom-backups/autocom-2026-12-17-before-v2.zip` (includes the database and .env; kept outside the web root).
- Uploaded the code and promo-image archives (from `git archive`, no .env), extracted them, deleted the archives, and re-applied PHP 8.2 and the HTTPS redirect.
- setup.php "Run install" applied `003_market_prices.sql` and added 46 indicative prices, 25 category images and banner photos. No existing rows were overwritten.
- Live smoke test: all pages return 200, no errors, no preview banner, and http redirects to https.
- Still to do by the owner: create the admin in setup.php, then delete `public/setup.php` and remove `SETUP_TOKEN` from `.env`.

## 12. v3 storefront deploy — 18 Dec 2026
- Backup taken first: `/home2/germaine/autocom-backups/autocom-2026-12-18-before-v3.zip` (39 MB, includes the database and .env; outside the web root).
- Uploaded only the files changed since v2 (from `git archive`, no .env) plus four archives of the similar-model photos (`public/assets/types/`, 434 files). Extracted them and deleted the archives. `public/.htaccess` was not replaced, so the PHP 8.2 handler and the HTTPS redirect are unchanged.
- setup.php "Run install" applied 004 and 005; added 286 catalogue products and 248 descriptions; set 501 similar-model photos; added or refreshed 126 indicative prices; withdrew 3 v1 prices rejected on review. No customer data was touched.
- Rollback: restore the backup zip above over the folder.
- Still to do by the owner: create the admin in setup.php, then delete `public/setup.php` and remove `SETUP_TOKEN` from `.env`.

## 13. v4 deploy (pricing clean-up + banner library) — 18 Dec 2026
- Backup taken first: `/home2/germaine/autocom-backups/autocom-2026-12-18-before-v4.zip` (68.8 MB, includes the database and .env; outside the web root).
- Uploaded the 49 files changed since v3 (`git archive`, no .env), extracted, deleted the archive; then `views/pages/privacy.php`.
- Setup was already locked (the owner has created the admin), so the database update ran in cPanel Terminal with
  PHP 8.2: `bin/migrate.php`, `bin/seed.php`, `bin/seed-catalogue.php` (idempotent; only seeded prices and the exact
  seeded description sentence are changed; staff-saved prices are never touched). No customer data was touched.
- Live check: sitemap crawl of 640 pages, all 200; every product page shows a KSh price; no shelf, estimate or
  price-request wording; `/.env` 403, database 404, `/setup.php` 404; no preview banner; no horizontal scroll.
- Rollback: restore the backup zip above over the folder.
- Still for the owner: delete `public/setup.php` and remove `SETUP_TOKEN` from `.env` (setup is locked, so it is inert).

## 14. v5 deploy (storefront experience redesign) — 18 Dec 2026
- Commits d623ce9 (redesign) and 07c988a (overflow fix). 19 changed files, no schema change, no seed run.
- Backup first: `/home2/germaine/autocom-backups/autocom-2026-12-18-before-v5.zip` (72.9 MB).
- Upload via File Manager API, extract, zip removed. `.env`, database and uploads untouched.
- Live checks: sitemap crawl 640/640 URLs return 200; every product page shows a KSh price and the
  delivery & returns panel; no estimate/quotation wording, no PHP errors, no sample reviews on live;
  `/.env` 403, `/setup.php` 404; no horizontal scroll.
- Newsletter sign-ups are stored as enquiries of type "newsletter" (Admin → Enquiries).

## 15. v6 deploy (design language v6 + marketplace) — 19 Dec 2026
- Commits 4d2782e (count labels removed) and f10acc7 (v6). 66 changed files; no schema change.
  `bin/seed-demo-deals.php` was deliberately NOT uploaded (preview-only; it also refuses to run in production).
- Backup first: `/home2/germaine/autocom-backups/autocom-2026-12-19-before-v6.zip` (72.9 MB).
- Upload via File Manager API, extract, zip removed. `.env`, database and uploads untouched.
- Server: `php bin/seed-catalogue.php` via cPanel Terminal, output logged to
  `~/autocom-backups/seed-v6.log`: 14 car products added, 14 photos set, 14 display prices, exit 0.
- Live checks: sitemap crawl 659/659 URLs return 200; every product page shows a KSh price; no
  estimate/quotation wording, demo-deal labels, item-count labels or PHP errors; 8 homepage campaign
  templates, gaming campaigns, category skyscraper + grid insert, Car Electronics page; `/.env` 403,
  `/setup.php` 404; no horizontal scroll. Flash Sales / price drops stay hidden until staff create a
  real promotion in Admin → Promotions.

## 16. v7 deploy (homepage refinement, Jumia-style hierarchy) — 19 Dec 2026
- Commit d1da9d6. 9 changed files (homepage, header, listing, gaming, brands page, controller, router, v6.css);
  no schema or catalogue change, so no seed run.
- Backup first: `/home2/germaine/autocom-backups/autocom-2026-12-19-before-v7.zip` (75.0 MB).
  Git tag `pre-home-refinement` marks the previous homepage in the repository.
- Upload via File Manager API (new cPanel session after re-login), extract, zip removed.
- Live checks: sitemap crawl 659/659 URLs return 200, every product priced, no demo/estimate wording or PHP
  errors; homepage 13 sections (was 29), 6,885px tall (was 14,348px), 80 product cards with no repeats,
  15 category tiles, 3 shortcuts, one Smartphones & Tablets section (6 products), deals block shows
  "Featured Products" (no live promotions yet); /brands 200; `/.env` 403, `/setup.php` 404; no horizontal scroll.
