# Backup & Rollback

## 1. Backups
`bin/backup.sh` creates `autocom-backup-YYYYmmdd-HHMMSS.tar.gz` containing:
- the database (`database.sql` via mysqldump `--single-transaction`, or `database.sqlite`)
- `public/uploads/` (website images) and `storage/originals/` (original uploads)
- `.env`

The archive contains customer data and secrets. It's created with `chmod 600` in a private folder (default `~/autocom-backups`). **Never commit it or put it in the web root.**

**Schedule** (cPanel → Cron Jobs), daily at 02:15:
```
15 2 * * * cd /home/cpuser/autocom-commercial-website && bash bin/backup.sh /home/cpuser/autocom-backups >/dev/null 2>&1
```
Keep 14 daily backups, and download one off-server weekly:
```
30 2 * * * find /home/cpuser/autocom-backups -name 'autocom-backup-*.tar.gz' -mtime +14 -delete
```
The script was tested on 25 Nov 2026: backup created, extracted, and the restored DB was readable (13 products).

## 2. Code rollback
Every deploy is a Git commit or tag.
```bash
git log --oneline -5            # find the last good commit
git checkout <good-commit> -- . # or: git reset --hard <good-commit> on the deploy branch
```
Migrations only add tables and columns, so older code keeps working with a newer schema. If a future migration changes data, restore the database too (§3).

## 3. Database restore
```bash
mkdir /tmp/restore && tar -xzf ~/autocom-backups/autocom-backup-<stamp>.tar.gz -C /tmp/restore
# MySQL
mysql -u <user> -p <dbname> < /tmp/restore/database.sql
# SQLite
cp /tmp/restore/database.sqlite storage/db/autocom.sqlite
# Media
rsync -a /tmp/restore/public/uploads/ public/uploads/
rsync -a /tmp/restore/storage/originals/ storage/originals/
rm -rf /tmp/restore
```

## 4. Emergency: take the site offline
Rename `public/index.php` to `index.php.off` and upload a static `index.html` that says "We'll be back shortly" with the shop's phone number. Customer data stays untouched.

## 5. After a rollback
Check `/`, `/shop`, a product, `/contact` (submit a test), and `/admin` (sign in, then confirm the test enquiry arrived). Record what happened in the activity log notes or the repo.
