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
