# Deploy

## Render free plan (demo)

`Dockerfile`, `docker/start.sh` and `render.yaml` run the app with SQLite. Free services sleep after 15 minutes without traffic and have no persistent disk, so accounts, bookings and uploaded photos are lost on every restart.

1. In the Render dashboard choose **New > Blueprint** and select this repository (branch `main`).
2. When asked, enter `LITEAPI_KEY`. Use a **sandbox** key; booking stays closed with any other key.
3. Wait for the first build, then open the `onrender.com` address.

No demo accounts are created. Register on the site to try booking.

### Speed on the free plan

- The image enables OPcache, and `docker/start.sh` caches config, routes and events on start.
- `public/.htaccess` sends `Cache-Control` headers: one week for static files, one year (`immutable`) for the hashed files in `/build/assets/`.
- Pages tell Chrome and Edge to prefetch links while the finger is on them (speculation rules), with a plain prefetch as fallback for Safari and Firefox.
- The first visit after 15 idle minutes still waits for the service to wake up (about 30 to 60 seconds). Only a paid instance avoids that.

## Ubuntu server (permanent data)

Target: Ubuntu 24.04 (Oracle Cloud Always Free or a small VPS). **These steps have not been run on a real server yet.** Check each one.

## 1. You do these first

- Create the server and keep its SSH key private.
- Open ports 80 and 443 in the provider's firewall **and** on the server.
- Point a domain or free subdomain at the server's public IP.

## 2. Packages

```bash
sudo add-apt-repository -y ppa:ondrej/php
sudo apt update
sudo apt install -y nginx mariadb-server git unzip composer \
  php8.4-fpm php8.4-cli php8.4-mysql php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-bcmath
```

Install Node 22 (needed only to build assets) from the official Node instructions.

## 3. Database and code

```bash
sudo mysql -e "CREATE DATABASE booking; CREATE USER 'booking'@'localhost' IDENTIFIED BY 'CHOOSE-A-PASSWORD'; GRANT ALL ON booking.* TO 'booking'@'localhost';"
sudo git clone https://github.com/ZainulArkaanAlinsi/laravel-booking-website.git /var/www/booking
sudo chown -R $USER:www-data /var/www/booking
cd /var/www/booking
git checkout main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.example .env
```

Edit `.env` on the server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, the database values and `LITEAPI_KEY` (sandbox key for a demo). Then:

```bash
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
sudo chown -R www-data:www-data storage bootstrap/cache
php artisan hotels:check Bandung
```

**Do not run `db:seed` on a public server:** it creates accounts with well-known passwords.

Register a new account on the site, then set `is_admin = 1` for it in the database.

## 4. Nginx

`/etc/nginx/sites-available/booking`:

```nginx
server {
    listen 80;
    server_name your-domain.example;
    root /var/www/booking/public;
    index index.php;
    client_max_body_size 5M;

    location / { try_files $uri $uri/ /index.php?$query_string; }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }

    location ~ /\. { deny all; }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/booking /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.example
```

## Updating

Back up the database first, then `git pull`, repeat the `composer`, `npm`, `migrate --force` and cache commands.
