# JBSD International — Website

Marketing site for **JBSD International Engineering Services** — cold rooms, ice block machines, central air conditioning, blast freezers and building materials. Built with Laravel, Tailwind CSS and Vite.

## Stack

- Laravel 13 / PHP 8.5
- Tailwind CSS v4 via `@tailwindcss/vite`
- Vite 8 with self-hosted Sora + Instrument Sans fonts
- SQLite by default (switch `DB_CONNECTION` in `.env` for MySQL/Postgres)

## Local setup

```sh
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

The site runs at `http://localhost:8000` and the admin studio at `/admin`. The seeder creates the default administrator from `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`. Change those credentials before production.

For development with hot reloading:

```sh
composer run dev
```

## Pages

- `/` — home preview of services, work, about, process and FAQs
- `/services` and `/services/{slug}` — capabilities and service detail
- `/work` — projects and gallery
- `/about` — company story, credentials and team
- `/books` and `/books/{slug}` — publications catalog
- `/faq` — full FAQ page
- `/contact` — enquiry form, offices and direct contact details

## Content management

Most content is stored in the database and managed from `/admin`: site settings, services, projects, books, FAQs, offices, stats, process steps, reasons to choose JBSD, sectors and administrators. `config/site.php` holds fallback brand and contact defaults.

Uploaded images and video are stored in `public/media/uploads`. Books are publications; the public catalog shows an empty state until books are published.

## Photography

Illustrative project and service photography is sourced from Pexels under the [Pexels license](https://www.pexels.com/license/) (free for commercial use; attribution not required). Source photo IDs: `5953713`, `6285154`, `26728029`, `2889347`, `37528609`, `6471911`, `33706880`. Replace these with commissioned JBSD project photography when available.

## Contact enquiries

The form at `/contact#enquiry-form` validates submissions, filters bots with a honeypot, applies throttling and stores each enquiry in the `inquiries` table. It also emails the team at `config('site.primary_email')`.

Email delivery uses Laravel's mailer, so configure `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME` and `MAIL_PASSWORD` in `.env` for production. Locally the default is `log`, so messages are written to `storage/logs/laravel.log`. A database record is kept even if email delivery fails.

## Tests

```sh
php artisan test
```

Feature tests cover public pages and detail routes, heading structure, form validation, honeypot handling, enquiry email delivery, admin authentication and admin content management.

## Production notes

- Set `APP_ENV=production`, `APP_DEBUG=false` and the real `APP_URL`
- Change `ADMIN_EMAIL` and `ADMIN_PASSWORD` before seeding
- Run `php artisan migrate --force --seed` and `npm run build`
- Point the web root at `public/`
- Configure a real mail driver and confirm delivery to `jbsdintl@protonmail.com`
- Ensure `public/media/uploads` is writable by the web server
