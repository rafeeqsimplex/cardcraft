# CardCraft (Laravel 13)

Multi-business digital visiting card platform. Laravel 13 port of the original PHP app, same design (CSS/JS unchanged).

## Local
    composer install
    cp .env.example .env && php artisan key:generate
    touch database/database.sqlite   # or configure MySQL in .env
    php artisan migrate --seed
    php artisan serve

Requires PHP 8.3+. Run tests: `php artisan test`.

## Production notes
- Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, MySQL credentials, `SESSION_SECURE_COOKIE=true` in the server `.env` (never commit it).
- Set `SEED_ADMIN_PASSWORD` before the first `php artisan migrate --seed`; leave `SHOW_DEMO_HINT` unset/false; use `SEED_DEMO=false` to skip the demo card.
- Web root must point to `public/`. Uploads are stored in `public/uploads/` (shared hosting blocks `storage:link`).
