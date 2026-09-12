#!/bin/bash
set -euo pipefail

APP_DIR=/var/www/vsimports
mkdir -p "$APP_DIR"
tar -xzf /tmp/vsimports.tgz -C "$APP_DIR"
cd "$APP_DIR"

mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache

APP_KEY="base64:$(openssl rand -base64 32)"
DB_PASSWORD="$(openssl rand -hex 16)"
DB_ROOT_PASSWORD="$(openssl rand -hex 16)"

cat > .env <<EOF
APP_NAME="VS IMPORTS"
APP_ENV=production
APP_KEY=${APP_KEY}
APP_DEBUG=false
APP_URL=http://62.238.120.251

APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=pt_BR
APP_FAKER_LOCALE=pt_BR

APP_MAINTENANCE_DRIVER=file

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=kicks
DB_USERNAME=kicks
DB_PASSWORD=${DB_PASSWORD}
DB_ROOT_PASSWORD=${DB_ROOT_PASSWORD}

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
CACHE_STORE=database

MAIL_MAILER=log
MAIL_FROM_ADDRESS="sac@vsimports.test"
MAIL_FROM_NAME="VS IMPORTS"
EOF

chmod 600 .env
cat > /root/vsimports-credentials.txt <<EOF
URL: http://62.238.120.251
Admin: http://62.238.120.251/admin
Admin user: admin@vsimports.test
Admin password: password
EOF
chmod 600 /root/vsimports-credentials.txt

docker compose -f docker-compose.prod.yml up -d --build
