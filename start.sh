#!/usr/bin/env bash
# Runs the whole project locally: database, Adminer, Laravel, queue worker, Vite.
# Usage: ./start.sh      Stop everything: Ctrl+C
set -euo pipefail
cd "$(dirname "$0")"

ROOT="$PWD"
LOCAL="$ROOT/.local"
DATA="$LOCAL/mysql-data"
SOCK="$LOCAL/mysql.sock"
DB_NAME=gobongdelivery_db
DB_PORT=3308
SQL_FILE=gobongdelivery_db-local-23APR2026.sql
MARIADB="$(brew --prefix mariadb@11.4)"
ADMINER_URL=https://github.com/vrana/adminer/releases/download/v6.3.4/adminer-6.3.4-mysql-en.php
ADMINER_SHA=0fd12b339bae50659dd4f98f2da8ebe79126d2e6684ff72a48a98f435d1b6cc7

for port in 8000 8081 5173 $DB_PORT; do
  if lsof -nP -iTCP:$port -sTCP:LISTEN >/dev/null; then
    echo "Port $port is already in use. Is the project already running?" >&2
    exit 1
  fi
done

mkdir -p "$LOCAL/adminer"

# --- First run only: dependencies, .env, Adminer ---
[ -f vendor/autoload.php ] || composer install --no-interaction --no-scripts
[ -x node_modules/.bin/vite ] || npm ci
if [ ! -f .env ]; then
  sed -e "s/^DB_PORT=.*/DB_PORT=$DB_PORT/" -e "s/^DB_PASSWORD=.*/DB_PASSWORD=root/" .env.example > .env
fi
if [ ! -f "$LOCAL/adminer/index.php" ]; then
  curl -fsSL -o "$LOCAL/adminer.tmp" "$ADMINER_URL"
  echo "$ADMINER_SHA  $LOCAL/adminer.tmp" | shasum -a 256 -c -
  mv "$LOCAL/adminer.tmp" "$LOCAL/adminer/index.php"
fi

# --- Database (this project's own MariaDB, data kept in .local/mysql-data) ---
if [ ! -d "$DATA/mysql" ]; then
  "$MARIADB/bin/mariadb-install-db" --no-defaults --basedir="$MARIADB" --datadir="$DATA" \
    --auth-root-authentication-method=normal --skip-test-db >/dev/null
fi
"$MARIADB/bin/mariadbd" --no-defaults --basedir="$MARIADB" --datadir="$DATA" --socket="$SOCK" \
  --port=$DB_PORT --bind-address=127.0.0.1 --max-allowed-packet=256M \
  --pid-file="$LOCAL/mysql.pid" >"$LOCAL/mysql.log" 2>&1 &
DB_PID=$!
trap 'kill $DB_PID 2>/dev/null || true; wait $DB_PID 2>/dev/null || true' EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

client() { "$MARIADB/bin/mariadb" --no-defaults --socket="$SOCK" -uroot "$@"; }
ready=
for _ in $(seq 1 60); do
  if client -proot -e 'SELECT 1' >/dev/null 2>&1; then ready=1; break; fi
  # Fresh database: root has no password yet, so set it.
  client --skip-password -e "ALTER USER root@localhost IDENTIFIED BY 'root'" >/dev/null 2>&1 || true
  kill -0 $DB_PID 2>/dev/null || break
  sleep 0.5
done
[ -n "$ready" ] || { echo "Database did not start. See $LOCAL/mysql.log" >&2; exit 1; }

if [ ! -f "$LOCAL/db-imported" ]; then
  echo "Importing $SQL_FILE ..."
  client -proot -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
  client -proot "$DB_NAME" < "$SQL_FILE"
  touch "$LOCAL/db-imported"
fi

[ -f bootstrap/cache/packages.php ] || php artisan package:discover
[ -d public/js/filament ] || php artisan filament:assets
[ -e public/storage ] || php artisan storage:link

cat <<INFO

  Website : http://127.0.0.1:8000
  Admin   : http://127.0.0.1:8000/admin
  Adminer : http://127.0.0.1:8081/?server=127.0.0.1:$DB_PORT&username=root&db=$DB_NAME   (password: root)
  Stop    : Ctrl+C

INFO

npx concurrently --kill-others --names web,queue,vite,adminer \
  "php artisan serve --host=127.0.0.1 --port=8000" \
  "php artisan queue:listen --tries=1" \
  "npm run dev -- --port 5173 --strictPort" \
  "php -S 127.0.0.1:8081 -t .local/adminer"
