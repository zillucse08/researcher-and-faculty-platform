# Researcher & Faculty Platform

A production-quality personal academic website for professors, researchers, and faculty members — built with Laravel and Filament. Content-first, minimal, and fully managed through an admin panel: no code changes needed to publish a publication, update a CV, or post news.

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3.3-FDAE4B)
![Tests](https://img.shields.io/badge/tests-116%20passing-brightgreen)
![License](https://img.shields.io/badge/license-MIT-blue)

## Overview

This platform represents a single academic's professional identity — biography, education, career history, research, publications, teaching, and more — as a fast, accessible, SEO-friendly public website, paired with a Filament-powered admin CMS for managing every piece of content without touching code.

The data model is built around a `Person` entity rather than hard-coded site settings, so while v1 targets one website per person, the architecture doesn't paint itself into a corner for a future multi-person/department version.

## Features

**Public site**
- Home, About, Research, Publications, Teaching, Activities, News, CV, and Contact pages
- Publication manager with structured, ordered authorship (not a single text blob), DOI/PDF/external links, and server-side type/year/search filtering
- Research projects linked to publications, research interests, courses, awards, professional activities
- Working contact form with spam protection (honeypot + rate limiting) and email notifications
- Responsive, accessible (semantic landmarks, skip link, keyboard-navigable), and fast

**Admin CMS (Filament)**
- Every content type manageable from the panel: profile, affiliations, education, experience, research, publications, projects, courses, awards, professional activities, news, media, site settings, and contact messages
- Drag-to-reorder lists, structured author management with corresponding-author flags, image/file uploads normalized into a single media table
- Dashboard with at-a-glance content counters

**SEO & performance**
- Canonical URLs, Open Graph/Twitter meta, schema.org structured data (`Person`, `ScholarlyArticle`, `NewsArticle`) built only from real content — never placeholder data
- Dynamic `sitemap.xml` and `robots.txt`
- Cached lookups for the site owner and settings, invalidated automatically on save

**Security**
- File type/size-validated uploads, CORS-safe media serving, security response headers
- Custom, database-independent error pages (a database outage won't cascade into a broken error page)

## Tech Stack

| Layer | Choice |
|---|---|
| Backend | Laravel 12 (PHP 8.4) |
| Admin CMS | Filament 3.3 |
| Database | MySQL 8 |
| Frontend | Blade, Tailwind CSS 4, Alpine.js |
| Storage | Laravel Filesystem (local disk by default; S3-ready) |

No React/Vue/SPA framework — the public site is server-rendered by design.

## Requirements

- PHP 8.4 with the `mbstring`, `pdo_mysql`, `mysqli`, `bcmath`, `curl`, `zip`, `gd`, and `intl` extensions
- Composer 2.x
- MySQL 8
- Node 20+ and npm

## Getting Started

```bash
# Clone and install dependencies
git clone <your-repo-url>
cd researcher-and-faculty-platform
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials, then create the database and run migrations:

```bash
mysql -u root -e "CREATE DATABASE researcher_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate
php artisan storage:link
```

Create your admin account:

```bash
php artisan make:filament-user
```

Build frontend assets and start the dev server:

```bash
npm run build
php artisan serve
```

Visit `http://localhost:8000` for the public site and `http://localhost:8000/admin` for the CMS. Fill in **Profile → Basic Information** first — every other content resource stays hidden until a profile exists.

> Editing any Blade view that introduces new Tailwind classes requires an `npm run build` (or `npm run dev` while actively developing) before the styling will appear.

## Running Tests

Tests run against a dedicated MySQL database (kept separate from your development data):

```bash
mysql -u root -e "CREATE DATABASE researcher_platform_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan test
```

116 tests cover admin CRUD flows, public page rendering, SEO output, the contact form, and access control.

## Deployment

An example Nginx server block is provided at [`deploy/nginx.conf.example`](deploy/nginx.conf.example). Before deploying:

- Set `APP_ENV=production` and `APP_DEBUG=false`
- Configure real SMTP credentials (`MAIL_MAILER` defaults to `log` locally)
- Ensure `upload_max_filesize`/`post_max_size` in `php.ini` are at least 12M, matching the CMS's file upload limits
- Run `php artisan config:cache route:cache view:cache` as part of your deploy step

## Project Structure

```text
app/
  Enums/            Publication types, statuses, affiliation types, etc.
  Filament/          Admin panel resources, pages, and widgets
  Http/Controllers/  Public-facing controllers
  Models/            Eloquent models
  Support/           Small framework-agnostic helpers (e.g. structured data)
resources/views/     Blade templates for the public site
deploy/              Production deployment references
```

## License

Licensed under the [MIT License](LICENSE).
