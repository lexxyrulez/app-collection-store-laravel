# App Collection Store

A Laravel website that works like an app store for PWAs (web apps people install on their phones).

- **Public store, no login:** app list with search and categories, an app page with an **Install** button,
  install counts, star ratings and comments. The store itself can be installed too.
- **Super admin panel** at `/admin`: add apps with a link, name, description, features and icon;
  edit, hide or remove apps; hide or delete reviews; see install totals.
- **Diary** and **Home Expenses** are included in `public/diary` and `public/expenses`
  (built from the separate React app project). Until Supabase is connected, their data stays on each phone.

## Server requirements
PHP 8.3+, Composer, and SQLite or MySQL. PHP extensions: mbstring, xml, curl, fileinfo, pdo_sqlite or pdo_mysql.

## Install on your server
```bash
# 1. Upload the folder (or git clone it), then inside it:
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate

# 2. Edit .env:
#    APP_NAME="App Collection Store"
#    APP_ENV=production
#    APP_DEBUG=false
#    APP_URL=https://your-domain.co.tz      <- must be your real address (used for icons and app links)
#    For MySQL instead of SQLite: DB_CONNECTION=mysql, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
#    For SQLite: touch database/database.sqlite

# 3. Create tables and the first two apps
php artisan migrate --seed --force
php artisan storage:link

# 4. Create your super admin account (you'll be asked for a password)
php artisan store:admin you@example.com

# 5. Speed up production
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Point your web server's document root to the **`public`** folder. Use HTTPS: phones only install PWAs from secure (https) sites.
Make sure `storage/` and `bootstrap/cache/` are writable by the web server.

On cPanel shared hosting: upload everything outside `public_html`, then put the contents of `public/` in `public_html`
and fix the two paths in `public_html/index.php` to point to the app folder.

## Adding a new app
1. Sign in at `https://your-domain/admin/login`.
2. Click **+ Add app**, paste the app's link, fill in the name, tagline, description and features, upload a square icon (512×512 PNG is best), save.
3. It appears in the store straight away. Untick **Show in the store** to hide it.

## How installs and reviews are counted
- **Install** counts once per visitor per app per day, then opens the app so the phone can install it.
- **Reviews**: anyone can rate without an account. One review per visitor per app (posting again updates it).
  There is a spam trap and a limit of 5 reviews per hour per visitor. You can hide or delete any review in Admin > Reviews.
