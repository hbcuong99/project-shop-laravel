# Installation guide

## Requirements

- PHP 8.3 or later with the `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`,
  `openssl`, `pdo`, `tokenizer` and `xml` extensions, plus `pdo_mysql` or
  `pdo_sqlite`
- Composer 2
- MySQL 8, or SQLite for a quick local setup

## Local setup

1. Get the code and install the packages:

   ```bash
   git clone https://github.com/hbcuong99/project-shop-laravel.git
   cd project-shop-laravel
   composer install
   ```

2. Create the configuration:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Choose a database.

   **MySQL**: create an empty database and set `DB_DATABASE`, `DB_USERNAME`
   and `DB_PASSWORD` in `.env`:

   ```sql
   CREATE DATABASE laravel_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

   **SQLite**: set `DB_CONNECTION=sqlite` in `.env`, delete the `DB_DATABASE`
   line, and create the file:

   ```bash
   touch database/database.sqlite
   ```

4. Create the tables with demo data, and make uploaded images public:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Start the server with `php artisan serve` and open <http://localhost:8000>.

The demo data adds categories, products, sliders, one order and the admin user
`admin@example.com` / `password`. The seeder only runs when `APP_ENV` is `local`
or `testing`. It does not add products to a shop that already has some.

## Create an admin

There is no public registration. Add an admin with:

```bash
php artisan shop:create-admin you@example.com --name="Your Name"
```

The command asks for the password.

## E-mail

With `MAIL_MAILER=log`, the default, order confirmations are written to
`storage/logs/laravel.log`. To send them, set `MAIL_MAILER=smtp` and fill in
the other `MAIL_*` values.

With `QUEUE_CONNECTION=sync` the e-mail is sent while the customer waits. To
send it in the background, set `QUEUE_CONNECTION=database` and keep a worker
running:

```bash
php artisan queue:work
```

## Production

1. Set these values in `.env`:

   ```ini
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://shop.example.com
   SESSION_SECURE_COOKIE=true
   ```

2. Install and prepare the application:

   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize
   php artisan shop:create-admin you@example.com
   ```

3. Point the web server at the `public` directory, never at the project root.
4. Make `storage` and `bootstrap/cache` writable for the web server user.
5. Keep `queue:work` running with a process manager if you use a queue.

Behind a reverse proxy, set `$proxies` in
`app/Http/Middleware/TrustProxies.php` so that links use HTTPS.

## Upgrading from the Laravel 9 version

1. Back up the database and the `storage` directory.
2. Install PHP 8.3 or later, then run `composer install`.
3. Run `php artisan optimize:clear`.
4. Sign in again: existing sessions, including open carts, are reset.

There are no new migrations. Products saved with the old form may have a wrong
category, because the form listed products instead of categories. Check them in
the admin area.

## Troubleshooting

| Problem | Solution |
| --- | --- |
| `No application encryption key has been specified` | Run `php artisan key:generate`. |
| Uploaded images return 404 | Run `php artisan storage:link`. |
| An upload is rejected | Use a JPG, PNG, GIF or WebP file up to 4 MB, and check `upload_max_filesize` in `php.ini` (often 2 MB). |
| `Class ... not found` after an update | Run `composer install`, then `php artisan optimize:clear`. |
