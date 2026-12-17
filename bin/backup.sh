#!/usr/bin/env bash
# AutoCom backup: database dump + uploaded media + private originals + .env.
# Usage (on the server, from the project root):  bash bin/backup.sh [/path/outside/webroot]
# Output: autocom-backup-YYYYmmdd-HHMMSS.tar.gz (contains customer data — store privately, never in Git).
set -euo pipefail
cd "$(dirname "$0")/.."
DEST="${1:-$HOME/autocom-backups}"
STAMP="$(date +%Y%m%d-%H%M%S)"
WORK="$(mktemp -d)"
mkdir -p "$DEST"
chmod 700 "$DEST"

get() { grep -E "^$1=" .env | head -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//"; }
DRIVER="$(get DB_DRIVER)"

if [ "$DRIVER" = "mysql" ]; then
  CNF="$WORK/my.cnf"
  printf "[client]\nuser=%s\npassword=%s\nhost=%s\nport=%s\n" "$(get DB_USER)" "$(get DB_PASS)" "$(get DB_HOST)" "$(get DB_PORT || echo 3306)" > "$CNF"
  chmod 600 "$CNF"
  mysqldump --defaults-extra-file="$CNF" --single-transaction --routines --no-tablespaces "$(get DB_NAME)" > "$WORK/database.sql"
  rm -f "$CNF"
else
  DBP="$(get DB_PATH)"; DBP="${DBP:-storage/db/autocom.sqlite}"
  php -r '$s=new SQLite3($argv[1]); $s->exec("VACUUM INTO \"".$argv[2]."\"");' "$DBP" "$WORK/database.sqlite"
fi

tar -czf "$DEST/autocom-backup-$STAMP.tar.gz" -C "$WORK" . -C "$PWD" public/uploads storage/originals .env
chmod 600 "$DEST/autocom-backup-$STAMP.tar.gz"
rm -rf "$WORK"
echo "Backup written: $DEST/autocom-backup-$STAMP.tar.gz"
tar -tzf "$DEST/autocom-backup-$STAMP.tar.gz" > /dev/null && echo "Archive verified (readable)."
