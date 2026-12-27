# Production Deployment Guide

How to put the Darile Wilson portfolio on a live server. Read it once from top to
bottom, then follow the checklist at the end.

> No secrets belong in this file or in git. Passwords and keys go only in the
> server's `.env`.

---

## 1. What the server needs

| Requirement | Notes |
|---|---|
| PHP **8.3 or newer** (8.4 recommended) | `composer.json` requires `^8.3` |
| PHP extensions | `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `bcmath`, `curl`, **`gd` with WebP support** (image uploads), `exif` (optional: fixes sideways phone photos) |
| MySQL 8 or MariaDB 10.4+ | Laravel 13 supports both |
| Composer 2 | Installs PHP dependencies |
| HTTPS certificate | Let's Encrypt is free. The site sends HSTS once it runs over HTTPS in production |
| Node 20+ | Only on the machine that **builds** the assets. Not needed on the server if you build locally |

Check GD's WebP support on the server:

```bash
php -r "var_dump(gd_info()['WebP Support'] ?? false);"
```

The site does **not** use mail, queues or scheduled tasks today. You don't need a
mail server, a queue worker or cron. Contact messages are stored in the database
and read in the admin dashboard under **Messages**.

---

## 2. What is *not* in git (and must be moved separately)

| Item | Where it lives | How it gets to the server |
|---|---|---|
| `.env` | project root | Create it by hand on the server (section 4) |
| `vendor/` | project root | `composer install` on the server |
| `public/build/` (CSS, JS, fonts) | built by Vite | `npm run build`, locally or on the server (section 5) |
| Uploaded images (profile photo, project covers) | `storage/app/public/` | Copy the folder (section 6) |
| Uploaded CV PDFs | `storage/app/private/cv/` | Copy the folder, or re-upload in the admin |
| Database content | MariaDB `darile_portfolio` | Export and import (section 6) |
| `public/storage` link | symlink | `php artisan storage:link` |

---

## 3. Get the code onto the server

On a VPS (SSH access):

```bash
cd /var/www
git clone <your-repository-url> darile-portfolio
cd darile-portfolio
composer install --no-dev --optimize-autoloader
```

On shared hosting (cPanel) without SSH, build everything locally instead
(`composer install --no-dev --optimize-autoloader` and `npm run build`). Then
upload the project **outside** `public_html` and point the domain's document root
at the project's `public/` folder. If the host can't change the document root, ask
its support how to serve a Laravel app. Never expose the project root itself.

**The web server's document root must be `public/`.** Otherwise `.env` and the
source code could be downloaded.

---

## 4. The production `.env`

Copy `.env.example` to `.env` on the server, then change these values:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com        # exact public URL, https, no trailing slash

LOG_LEVEL=warning

DB_CONNECTION=mariadb                  # or mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<production database name>
DB_USERNAME=<production database user>
DB_PASSWORD=<strong unique password>

SESSION_DRIVER=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true             # cookies only over HTTPS
SESSION_DOMAIN=null

CACHE_STORE=database                   # or file / redis
QUEUE_CONNECTION=sync                  # nothing is queued today
```

Then generate a new application key. Never reuse your local one:

```bash
php artisan key:generate
```

Why each setting matters:

- **`APP_ENV=production`** turns on the public `robots.txt` (allows indexing,
  blocks `/admin` and `/cv`, lists the sitemap) and the HSTS header.
  Any other value tells search engines not to index the site.
- **`APP_DEBUG=false`**: with debug on, error pages reveal code and settings.
- **`APP_URL`** is used for the sitemap, canonical links and social-sharing tags.
- **`SESSION_SECURE_COOKIE=true`** stops the admin login cookie from being sent over plain HTTP.

Restrict the file's permissions: `chmod 600 .env`.

---

## 5. Build the front-end assets

The fonts are self-hosted. Vite downloads them **at build time**, so the build
machine needs internet access.

```bash
npm ci
npm run build
```

This creates `public/build/`. If you build on your PC, upload `public/build/` to
the same path on the server.

---

## 6. Database and uploaded content

### Fresh database

```bash
php artisan migrate --force
php artisan db:seed --class=SettingsSeeder --force   # default site settings only
php artisan admin:create                              # your admin account (asks for a password)
```

### Moving your local content instead

Export locally (from the XAMPP folder; it asks for the root password if one is set):

```bash
C:/xampp/mysql/bin/mysqldump.exe -u root --single-transaction darile_portfolio > portfolio.sql
```

Import on the server, then run any newer migrations:

```bash
mysql -u <user> -p <database> < portfolio.sql
php artisan migrate --force
```

Delete `portfolio.sql` from both machines afterwards. It contains your content
and the admin password hash.

Copy the uploaded files, keeping the same folder layout:

- `storage/app/public/` → server `storage/app/public/`
- `storage/app/private/cv/` → server `storage/app/private/cv/`

Then:

```bash
php artisan storage:link        # makes /storage/... URLs work
php artisan media:variants      # creates any missing WebP / 800px image versions
```

**Never upload `photo-original.*`.** That file is your unprocessed original photo
and is excluded from git on purpose.

---

## 7. Permissions

The web server user (often `www-data`) must be able to write to `storage/` and
`bootstrap/cache/`:

```bash
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
```

Everything else should be read-only for the web server.

---

## 8. Optimise for production

Run these after every deployment:

```bash
php artisan optimize      # caches config, routes, views and events
```

Once the config is cached, changes to `.env` take effect only after you run
`php artisan optimize` again. To undo the caches, run `php artisan optimize:clear`.

Enable OPcache in the server's `php.ini` (usually on by default):
`opcache.enable=1`.

---

## 9. Web server configuration

### Nginx (VPS)

```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    return 301 https://your-domain.com$request_uri;
}

server {
    listen 443 ssl http2;
    server_name your-domain.com;
    root /var/www/darile-portfolio/public;
    index index.php;

    # ssl_certificate / ssl_certificate_key: added by certbot

    client_max_body_size 20M;   # profile photo up to 15 MB, CV PDFs

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~* \.(?:css|js|woff2|webp|jpg|jpeg|png|svg|ico)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        try_files $uri =404;
    }

    location ~ /\.(?!well-known) { deny all; }
}
```

Get the certificate with `sudo certbot --nginx -d your-domain.com`.

Raise PHP's upload limits to match (`php.ini`): `upload_max_filesize = 16M`,
`post_max_size = 20M`.

### Apache / cPanel

Laravel's `public/.htaccess` already handles routing. Make sure `mod_rewrite` is
on, the document root is `public/`, and HTTPS is forced (cPanel: **Domains → Force
HTTPS Redirect**).

### Behind Cloudflare or a load balancer

If HTTPS ends at a proxy, Laravel must trust it, or it thinks requests are plain
HTTP. The symptoms are no HSTS, insecure redirect URLs and login problems with
secure cookies. In `bootstrap/app.php`, inside `withMiddleware`, add:

```php
$middleware->trustProxies(at: '*');
```

Only do this when the server can be reached **only** through the proxy.

---

## 10. After going live: verify

Check each item rather than assuming it works:

- [ ] `https://your-domain.com` loads. `http://` redirects to `https://`.
- [ ] `https://your-domain.com/up` returns 200 (health check).
- [ ] `https://your-domain.com/robots.txt` shows `Disallow: /admin` and a `Sitemap:` line (not `Disallow: /`).
- [ ] `https://your-domain.com/sitemap.xml` lists URLs with your real domain.
- [ ] Response headers include `Strict-Transport-Security`, `Content-Security-Policy` and `X-Frame-Options`
      (`curl -I https://your-domain.com`).
- [ ] Hero photo, About photo and project covers load (no broken images, so `storage:link` worked).
- [ ] Admin: log in at `/admin/login`, upload the CV, change a setting and see it on the site.
- [ ] Public **Download CV** downloads the PDF.
- [ ] Send a test message through the contact form and find it under **Messages** in the admin.
- [ ] A missing page (`/does-not-exist`) shows the branded 404 with no error details.
- [ ] Lighthouse on the live URL: SEO should now pass `is-crawlable`.
- [ ] Submit the sitemap in Google Search Console (optional).

---

## 11. Updating the site later

```bash
php artisan down
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build          # or upload a locally built public/build/
php artisan migrate --force
php artisan optimize
php artisan up
```

Content changes (text, projects, CV, photo) need no deployment. Make them in the
admin dashboard.

---

## 12. Backups

Back up two things regularly:

1. **The database**: `mysqldump --single-transaction <database> > backup-$(date +%F).sql`
2. **Uploads**: `storage/app/public/` and `storage/app/private/`

Keep the copies off the server and test a restore at least once.

---

## Quick checklist

1. Server has PHP 8.3+ with GD (WebP), a database and HTTPS.
2. Code uploaded. Document root is `public/`.
3. `composer install --no-dev --optimize-autoloader`
4. `.env` created: `APP_ENV=production`, `APP_DEBUG=false`, real `APP_URL`,
   database credentials, `SESSION_SECURE_COOKIE=true`. Run `php artisan key:generate`.
5. `public/build/` present (`npm run build`).
6. `php artisan migrate --force`. Then either seed and `admin:create`, or import your database.
7. Copy `storage/app/public` and `storage/app/private/cv`. Run `php artisan storage:link` and `php artisan media:variants`.
8. Permissions on `storage/` and `bootstrap/cache/`.
9. `php artisan optimize`
10. Work through every item in section 10.
