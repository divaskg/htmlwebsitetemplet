# PROMOTECH India website

Laravel 12 site for PROMOTECH India. The full project brief is in [CLAUDE.md](CLAUDE.md).

## Run it locally

Requirements: PHP 8.3 (with `pdo_sqlite` or `pdo_mysql`, `intl`, `gd`, `zip`, `mbstring`), Composer, Node 20+.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Database. MySQL 8 is the target. For a quick local run you can use SQLite instead: in `.env` set
`DB_CONNECTION=sqlite`, remove the other `DB_*` lines, then `touch database/database.sqlite`.

```bash
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

- Site: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin
- Local admin login (only when `APP_ENV=local` and `ADMIN_EMAIL` is empty): `admin@promotech.test` / `password`.
  In any other environment set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding.

For live reload while editing CSS or JS use `npm run dev` instead of `npm run build`.

## Tests and code style

```bash
vendor/bin/pest
vendor/bin/pint
```

## Production queue and scheduler (cron)

```
* * * * * cd /path/to/site && php artisan schedule:run >> /dev/null 2>&1
* * * * * cd /path/to/site && php artisan queue:work --stop-when-empty --max-time=55 >> /dev/null 2>&1
```
