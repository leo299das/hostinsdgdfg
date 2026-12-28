#!/usr/bin/env bash
set -euo pipefail

# Mine X Hosting — Ubuntu 22.04 / 24.04 VPS Setup Script
# Usage: sudo bash deploy/vps-setup.sh yourdomain.com db_password

DOMAIN="${1:-minexhosting.com}"
DB_PASS="${2:-}"
APP_DIR="/var/www/minexhosting"
PHP_VER="8.3"

if [ -z "$DB_PASS" ]; then
  echo "Usage: sudo bash deploy/vps-setup.sh <domain> <mysql_minex_password>"
  exit 1
fi

echo "==> Installing Nginx, MySQL, PHP ${PHP_VER}, Composer, Git & Certbot..."
apt-get update -y
apt-get install -y software-properties-common curl unzip git nginx mysql-server certbot python3-certbot-nginx
add-apt-repository -y ppa:ondrej/php || true
apt-get update -y
apt-get install -y "php${PHP_VER}-fpm" "php${PHP_VER}-cli" "php${PHP_VER}-mysql" \
  "php${PHP_VER}-mbstring" "php${PHP_VER}-xml" "php${PHP_VER}-curl" \
  "php${PHP_VER}-zip" "php${PHP_VER}-bcmath" "php${PHP_VER}-intl"

if ! command -v composer >/dev/null 2>&1; then
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi

echo "==> Configuring MySQL database (minex_hosting)..."
mysql -e "CREATE DATABASE IF NOT EXISTS minex_hosting CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -e "CREATE USER IF NOT EXISTS 'minex'@'localhost' IDENTIFIED BY '${DB_PASS}';"
mysql -e "GRANT ALL PRIVILEGES ON minex_hosting.* TO 'minex'@'localhost'; FLUSH PRIVILEGES;"

echo "==> Preparing Laravel application in ${APP_DIR}..."
mkdir -p "${APP_DIR}"
cd "${APP_DIR}"

if [ ! -f ".env" ]; then
  cp .env.example .env
  sed -i "s|APP_ENV=.*|APP_ENV=production|" .env
  sed -i "s|APP_DEBUG=.*|APP_DEBUG=false|" .env
  sed -i "s|APP_URL=.*|APP_URL=https://${DOMAIN}|" .env
  sed -i "s|DB_CONNECTION=.*|DB_CONNECTION=mysql|" .env
  sed -i "s|#\? *DB_HOST=.*|DB_HOST=127.0.0.1|" .env
  sed -i "s|#\? *DB_PORT=.*|DB_PORT=3306|" .env
  sed -i "s|#\? *DB_DATABASE=.*|DB_DATABASE=minex_hosting|" .env
  sed -i "s|#\? *DB_USERNAME=.*|DB_USERNAME=minex|" .env
  sed -i "s|#\? *DB_PASSWORD=.*|DB_PASSWORD=${DB_PASS}|" .env
  sed -i "s|SESSION_DRIVER=.*|SESSION_DRIVER=file|" .env
  sed -i "s|CACHE_STORE=.*|CACHE_STORE=file|" .env
fi

composer install --no-dev --optimize-autoloader --no-interaction
php artisan key:generate --force
php artisan migrate --seed --force
php artisan storage:link --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data "${APP_DIR}"
chmod -R 775 "${APP_DIR}/storage" "${APP_DIR}/bootstrap/cache"

echo "==> Configuring Nginx for ${DOMAIN}..."
sed "s|yourdomain.com|${DOMAIN}|g" "${APP_DIR}/deploy/nginx.conf.example" > /etc/nginx/sites-available/minexhosting
ln -sf /etc/nginx/sites-available/minexhosting /etc/nginx/sites-enabled/minexhosting
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl restart "php${PHP_VER}-fpm"
systemctl reload nginx

echo ""
echo "====================================================="
echo "  Mine X Hosting deployed to http://${DOMAIN}"
echo "  Enable HTTPS SSL:"
echo "    sudo certbot --nginx -d ${DOMAIN} -d www.${DOMAIN}"
echo "  IMPORTANT: Change default admin passwords immediately!"
echo "====================================================="
