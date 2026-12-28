#!/usr/bin/env bash
set -euo pipefail

# Mine X Hosting — True One-Command VPS Deploy (Ubuntu 22.04 / 24.04)
# Usage:
#   Cloudflare Tunnel (port 8080):
#     curl -fsSL https://raw.githubusercontent.com/leo299das/hostinsdgdfg/main/deploy/one-click.sh | sudo bash
#   Direct Nginx (port 80):
#     curl -fsSL https://raw.githubusercontent.com/leo299das/hostinsdgdfg/main/deploy/one-click.sh | sudo PORT=80 DOMAIN=minexhosting.com bash

export DEBIAN_FRONTEND=noninteractive
REPO_URL="https://github.com/leo299das/hostinsdgdfg.git"
APP_DIR="/var/www/minexhosting"
DOMAIN="${DOMAIN:-minexhosting.com}"
PORT="${PORT:-8080}"
PHP_VER="${PHP_VER:-8.3}"

if [ "$(id -u)" -ne 0 ]; then
  echo "Please run with sudo."
  exit 1
fi

echo "==> [1/6] Installing system packages (Nginx, MySQL, PHP ${PHP_VER}, Composer, Git)..."
apt-get update -y
apt-get install -y software-properties-common curl unzip git nginx mysql-server openssl certbot python3-certbot-nginx
add-apt-repository -y ppa:ondrej/php >/dev/null 2>&1 || true
apt-get update -y
apt-get install -y "php${PHP_VER}-fpm" "php${PHP_VER}-cli" "php${PHP_VER}-mysql" \
  "php${PHP_VER}-mbstring" "php${PHP_VER}-xml" "php${PHP_VER}-curl" \
  "php${PHP_VER}-zip" "php${PHP_VER}-bcmath" "php${PHP_VER}-intl"

if ! command -v composer >/dev/null 2>&1; then
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi

systemctl enable --now mysql "php${PHP_VER}-fpm" nginx

echo "==> [2/6] Cloning / updating Mine X Hosting repository..."
mkdir -p "$(dirname "$APP_DIR")"
if [ -d "${APP_DIR}/.git" ]; then
  cd "$APP_DIR"
  git fetch origin main
  git reset --hard origin/main
else
  rm -rf "$APP_DIR"
  git clone "$REPO_URL" "$APP_DIR"
  cd "$APP_DIR"
fi

echo "==> [3/6] Configuring MySQL database & .env..."
FRESH_DB=0
if [ ! -f ".env" ]; then
  FRESH_DB=1
  DB_PASS="$(openssl rand -hex 16)"
  mysql -e "CREATE DATABASE IF NOT EXISTS minex_hosting CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  mysql -e "CREATE USER IF NOT EXISTS 'minex'@'localhost' IDENTIFIED BY '${DB_PASS}';"
  mysql -e "ALTER USER 'minex'@'localhost' IDENTIFIED BY '${DB_PASS}';"
  mysql -e "GRANT ALL PRIVILEGES ON minex_hosting.* TO 'minex'@'localhost'; FLUSH PRIVILEGES;"

  cp .env.example .env
  sed -i "s|APP_NAME=.*|APP_NAME=\"Mine X Hosting\"|" .env
  sed -i "s|APP_ENV=.*|APP_ENV=production|" .env
  sed -i "s|APP_DEBUG=.*|APP_DEBUG=false|" .env
  sed -i "s|APP_URL=.*|APP_URL=https://www.${DOMAIN}|" .env
  sed -i "s|DB_CONNECTION=.*|DB_CONNECTION=mysql|" .env
  sed -i "s|#\? *DB_HOST=.*|DB_HOST=127.0.0.1|" .env
  sed -i "s|#\? *DB_PORT=.*|DB_PORT=3306|" .env
  sed -i "s|#\? *DB_DATABASE=.*|DB_DATABASE=minex_hosting|" .env
  sed -i "s|#\? *DB_USERNAME=.*|DB_USERNAME=minex|" .env
  sed -i "s|#\? *DB_PASSWORD=.*|DB_PASSWORD=${DB_PASS}|" .env
  sed -i "s|SESSION_DRIVER=.*|SESSION_DRIVER=file|" .env
  sed -i "s|CACHE_STORE=.*|CACHE_STORE=file|" .env
  sed -i "s|QUEUE_CONNECTION=.*|QUEUE_CONNECTION=sync|" .env
fi

echo "==> [4/6] Installing PHP dependencies & migrating database..."
export COMPOSER_ALLOW_SUPERUSER=1
composer install --no-dev --optimize-autoloader --no-interaction

if [ "$FRESH_DB" -eq 1 ]; then
  php artisan key:generate --force
  php artisan migrate --seed --force
else
  php artisan migrate --force
fi

php artisan storage:link --force || true
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> [5/6] Setting permissions & Nginx (port ${PORT})..."
chown -R www-data:www-data "$APP_DIR"
chmod -R 775 "${APP_DIR}/storage" "${APP_DIR}/bootstrap/cache"

cat > /etc/nginx/sites-available/minexhosting <<EOF
server {
    listen ${PORT};
    listen [::]:${PORT};
    server_name ${DOMAIN} www.${DOMAIN};
    root ${APP_DIR}/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    add_header Cross-Origin-Opener-Policy "same-origin-allow-popups" always;

    gzip on;
    gzip_vary on;
    gzip_proxied any;
    gzip_comp_level 6;
    gzip_min_length 256;
    gzip_types text/plain text/css text/xml application/json application/javascript application/xml+rss image/svg+xml font/woff2;

    index index.php;
    charset utf-8;
    client_max_body_size 10M;

    location ~* \.(css|js|webp|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
        try_files \$uri =404;
    }

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php\$ {
        fastcgi_pass unix:/var/run/php/php${PHP_VER}-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_buffers 16 16k;
        fastcgi_buffer_size 32k;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF

ln -sf /etc/nginx/sites-available/minexhosting /etc/nginx/sites-enabled/minexhosting
rm -f /etc/nginx/sites-enabled/default
nginx -t

echo "==> [6/6] Restarting PHP-FPM & Nginx..."
systemctl restart "php${PHP_VER}-fpm"
systemctl reload nginx

echo ""
echo "=========================================================="
echo "  Mine X Hosting is LIVE on http://localhost:${PORT}"
echo "  Cloudflare Tunnel: https://www.${DOMAIN} -> localhost:${PORT}"
echo "  DB credentials saved safely inside: ${APP_DIR}/.env"
if [ "$PORT" = "80" ]; then
  echo "  Enable HTTPS SSL:"
  echo "    sudo certbot --nginx -d ${DOMAIN} -d www.${DOMAIN}"
fi
echo "  Login: admin@minexhosting.com / Admin@12345"
echo "  IMPORTANT: Change all default passwords immediately!"
echo "=========================================================="
