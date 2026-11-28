# Momenta

Create, organize, and share beautiful timelines. Momenta is a Laravel monolith using Blade views, session authentication, Eloquent, SQLite, and server-rendered pages.

![PHP](https://img.shields.io/badge/PHP-8.3+-777bb4)
![Laravel](https://img.shields.io/badge/Laravel-13-ff2d20)
![Tests](https://img.shields.io/badge/tests-PHPUnit-9b5de5)

## Features

- Registration, login, remember-me sessions, and logout
- Timeline creation, editing, deletion, and owner authorization
- Personal, project, historical, and custom timeline types
- Private timelines and shareable public timelines
- Chronological events with stable ordering
- CSRF protection, server-side validation, and throttled authentication

## Project layout

- `app/Http/Controllers` — HTTP workflows and ownership checks
- `app/Models` — Eloquent relationships and model casts
- `routes/web.php` — public, guest, and authenticated routes
- `resources/views` — Blade templates and the responsive UI
- `database/migrations` — database schema
- `tests/Feature` — Laravel feature tests

## Prerequisites

- PHP 8.3 or newer
- Composer 2
- SQLite PDO support and these PHP extensions:
  `sqlite3`, `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, and `curl`
- A modern browser
- Node.js 18+ and npm (optional; only needed to rebuild frontend assets)

No database server or Docker is required. Prebuilt CSS is committed, so Node.js is not required at runtime or for deployment.

The application serves committed CSS and JavaScript assets locally.

## Local setup

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Open <http://localhost:8000>, register an account, and create a timeline. Public timelines are available at `/u/{username}/{slug}`. Private timelines remain visible only to their owner.

For an existing SQLite database:

```sh
php artisan migrate --force
php artisan migrate:status
```

Useful local checks:

```sh
php artisan route:list
php artisan view:cache
php artisan view:clear
php artisan migrate:status
```

## Tests

Run the complete feature suite:

```sh
composer test
```

The test environment uses an in-memory SQLite database and covers registration and login, validation, timeline and event CRUD, chronological display, public/private sharing, and owner authorization.

GitHub Actions runs the suite for pushes and pull requests.

## Production deployment

Serve only the `public/` directory. Do not expose the project root, `.env`, SQLite database, `vendor/`, `storage/`, or `bootstrap/cache/`.

Set environment values on the host:

```dotenv
APP_NAME=Momenta
APP_ENV=production
APP_KEY=<generate-a-unique-32-byte-key>
APP_DEBUG=false
APP_URL=https://your-domain.example
SESSION_SECURE_COOKIE=true

DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
LOG_CHANNEL=stack
LOG_LEVEL=warning
```

Generate a key on a trusted machine or server:

```sh
php artisan key:generate --show
```

Deploy and optimize:

```sh
composer install --no-dev --prefer-dist --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
touch /absolute/path/to/database/database.sqlite
php artisan migrate --force
```

The web process needs write access to `storage/` and `bootstrap/cache/`. Back up the SQLite database and `storage/` before and after migrations. Serve the application over HTTPS, rotate the application key only during a planned migration, and monitor `storage/logs/laravel.log`.

For local asset rebuilding, install Node.js and run:

```sh
npm install
npm run build
```

Commit `public/css/app.css` so production deployments do not need Node.js. Set `SESSION_SECURE_COOKIE=true` whenever the application is served over HTTPS; the default in `.env.example` remains `false` for local HTTP development.

## CDN and offline use

Tailwind CSS is now generated locally. Alpine.js and Google Fonts remain loaded from CDNs; a fully offline deployment should replace those resources as well.

## Troubleshooting

- **500 response:** verify `.env`, `APP_KEY`, directory permissions, and PHP extensions.
- **Database missing:** create the SQLite file, make it writable by the web process, and run migrations.
- **Stale configuration:** run `php artisan config:clear`; in production use `php artisan config:cache`.
- **Stale views:** run `php artisan view:clear`.
- **Public timeline unavailable:** confirm public visibility and the correct username and slug.

## Security

Momenta uses Laravel CSRF protection, password hashing, server-side validation, session authentication, throttled login and registration endpoints, and relationship-scoped timeline/event access. Keep dependencies and PHP updated, never commit `.env` or database credentials, and use HTTPS in production.
