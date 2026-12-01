# UCCIT PHP PWA

## Requirements

- PHP 8.3 or newer, with the extensions required by Composer and SQLite support (`pdo_sqlite`).
- Composer
- Node.js 20.19 or newer within the 20.x release line, or Node.js 22.12 or newer, and npm

## First-time setup

Run these commands from the project directory:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci
npm run build
```

The example configuration uses SQLite. If you prefer another database, update the `DB_*` settings in `.env` and create the database before running the migrations. If you already have an `.env` file or database, keep them instead of replacing them.

## Start the application

```bash
php artisan serve
```

Open <http://localhost:8000>. The `npm run build` step creates the frontend files required by Laravel. If you see **Vite manifest not found**, run `npm ci` if needed, then run `npm run build`.

For frontend development with automatic updates, run `npm run dev` in a second terminal while `php artisan serve` is running. Alternatively, rebuild with `npm run build` after changing frontend assets.

## Tests

```bash
php artisan test
```
