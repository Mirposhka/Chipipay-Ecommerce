<p align="center">
  <img src="public/images/logo.png" alt="ChiPipay logo" width="120">
</p>

<h1 align="center">ChiPipay</h1>

<p align="center">
  A Laravel storefront and admin back office for a tight catalog of everyday essentials.
</p>

<p align="center">
  <img alt="Status: v1" src="https://img.shields.io/badge/status-v1-brightgreen">
  <img alt="PHP 8.1+" src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white">
  <img alt="Laravel 8.83.27" src="https://img.shields.io/badge/Laravel-8.83.27-FF2D20?logo=laravel&logoColor=white">
  <img alt="SQLite or MySQL" src="https://img.shields.io/badge/database-SQLite%20%7C%20MySQL-003B57?logo=sqlite&logoColor=white">
  <img alt="10 tests passing" src="https://img.shields.io/badge/tests-10_passing-brightgreen">
</p>

## Contents

- [Purpose](#purpose)
- [Goal](#goal)
- [What's in the app](#whats-in-the-app)
- [How it works](#how-it-works)
- [Requirements](#requirements)
- [Run the project](#run-the-project)
- [Connect external services, auth and database](#connect-external-services-auth-and-database)
- [Contributing & Deploy](#contributing--deploy)
- [Scripts / Pipeline](#scripts--pipeline)
- [Repository layout](#repository-layout)
- [Brand](#brand)
- [More documentation](#more-documentation)

## Purpose

ChiPipay is a Laravel e-commerce application for a small everyday-goods store. The landing copy and seeded settings frame the problem as too much choice and disposable quality: the store keeps a deliberately tight catalog of home, desk, and routine goods that are "well made, fairly priced, and easy to live with."

**Who it's for**

- **Small-scale businesses and independent retailers** that need an online storefront for their products, with content pages to present their services and updates.
- **Shop owners who run the catalog themselves**: products, variants, stock, categories, brands, banners, coupons, shipping options, and orders are all managed from one admin panel.
- **Small teams with limited technical staff**: the app is one Laravel codebase with SQLite by default, and PayPal, email, Pusher, Mailchimp, and social login are optional integrations.
- **Storefront customers**: shoppers who want a focused catalog, Cash on Delivery or PayPal checkout, order tracking, and an account with order history, wishlists, reviews, and invoices.
- **Content-led businesses**: the journal, contact form, and newsletter provide space to publish updates and service information alongside the product catalog.

Each installation serves one business and its customers; this is a single-store application, not a multi-tenant marketplace.

**What makes it different**

1. **A small catalog, not an endless marketplace.** The storefront sells a handful of categories, brands, and products, and the copy explicitly frames the tight catalog as a way to make choosing faster.
2. **Checkout is built for retries and concurrency.** Orders use idempotency keys, database transactions with row locks, server-side price recomputation, stock checks, stock restore on cancellation, and PayPal webhook reconciliation (`docs/ARCHITECTURE.md`, `app/Http/Controllers/OrderController.php`).
3. **One codebase runs the whole operation.** The same Laravel app serves the storefront, guest and customer carts, the customer portal, and the admin back office with catalog, order, content, and settings management.

## Goal

**Current stage:** Version 1 (`v1`).

**Success metrics:** None defined in the repository.

| Goal | Evidence in repo | Success signal |
| --- | --- | --- |
| Sell a curated everyday-essentials catalog online | Hero/settings copy; seeded 8-product catalog | None defined |
| Keep checkout correct across duplicate submits, stock limits, and payment failure | `docs/ARCHITECTURE.md`; feature tests | 10 tests / 234 assertions pass, including idempotency, stock, PayPal capture, and webhook cases |
| Run storefront, customer portal, and admin from one Laravel app | `routes/web.php`, controllers, Blade views | None defined |

No business KPIs or analytics targets are defined; the test suite is the only measurable signal in the repo.

## What's in the app

**Storefront**

- Home hero banners, new arrivals, category cards, guarantees band, and journal teasers.
- Catalog grid/list with category and brand filters, search, search suggestions, product variants, and reviews.
- Guest session cart that merges into the account cart on sign-in.
- Wishlist, coupon codes, flat-rate shipping, free store pickup, and free standard shipping over ₱1,500.
- Journal with categories, tags, comments, search, and filters; contact form and Mailchimp newsletter signup.

**Checkout and orders**

- Cash on Delivery and PayPal REST v2 hosted checkout.
- Server-side total recomputation, idempotency keys, stock reservation, and stock restore on cancellation.
- Guest/customer order tracking, an order status timeline, lifecycle emails, and DomPDF invoices.

**Customer account**

- Registration and login, plus GitHub, Google, and Facebook OAuth routes.
- Order history, reviews, comments, profile, and password change.

**Admin back office**

- Dashboard with revenue and order-status charts, KPI cards, recent orders, and low-stock products.
- CRUD for products and variants, categories, brands, banners, shipping methods, coupons, and users.
- Order lifecycle (`new → process → delivered / cancel`) with audit history.
- Review and comment moderation, customer inquiries, notifications, store settings, and a file manager.

## How it works

ChiPipay is a server-rendered Laravel monolith: Blade views and Laravel controllers handle the storefront, customer portal, and admin panel against one relational database. Checkout runs inside database transactions with row locks and idempotency keys; PayPal hosted checkout and its webhook provide payment reconciliation, while email, Pusher broadcasting, Mailchimp, and OAuth are optional integrations.

```mermaid
flowchart LR
    Client["Browser<br/>storefront · account · admin"] -->|HTTP| App["Laravel 8 monolith<br/>Blade · controllers · Eloquent"]
    App --> DB[("SQLite (default)<br/>MySQL / pgsql / sqlsrv configs")]
    App -->|create + capture| PayPal["PayPal REST v2"]
    PayPal -->|POST /webhooks/paypal| App
    App -->|order lifecycle emails| Mail["SMTP or log mailer"]
    App -->|broadcast notifications| Pusher["Pusher Channels"]
    App -->|newsletter API| Mailchimp["Mailchimp"]
    OAuth["GitHub / Google / Facebook OAuth"] --> App
```

## Requirements

### Local runtime

| Requirement | Version / notes |
| --- | --- |
| PHP | `^8.1` per `composer.json` (verified locally on PHP 8.5.12) |
| Composer | 2.x (verified locally with 2.10.2) |
| Database | SQLite by default in `.env.example`; MySQL is configured in `config/database.php` |
| Node.js + npm | Only needed to rebuild frontend assets; `package.json` pins no Node version |
| Web server | `php artisan serve` for local work; otherwise point the docroot at `public/` |

### Full-feature integrations

| Requirement | Needed for |
| --- | --- |
| PayPal developer app (sandbox or live) | PayPal checkout, capture, and `/webhooks/paypal` reconciliation |
| SMTP or other mail transport | Order lifecycle emails (`MAIL_MAILER=log` out of the box) |
| Pusher Channels app | Broadcasting admin notifications |
| Mailchimp account + audience | Newsletter subscriptions |
| GitHub / Google / Facebook OAuth apps | Social login routes |
| Writable `storage/` and `public/storage` link | Seeded and uploaded product, category, banner, and post media |

### Main packages

| Package | Declared version | Role |
| --- | --- | --- |
| `laravel/framework` | `^8.75` (lock: 8.83.27) | Application framework |
| `srmklive/paypal` | `^3.0` | PayPal REST v2 checkout |
| `barryvdh/laravel-dompdf` | `^1.0` | PDF invoices |
| `laravel/socialite` | `^5.2` | GitHub / Google / Facebook login |
| `spatie/laravel-newsletter` | `^4.11` | Mailchimp newsletter |
| `unisharp/laravel-filemanager` | `^2.5` | Admin media browser |
| `pusher/pusher-php-server` | `^5.0` | Broadcast notifications |
| `laravel-mix` | `^5.0.1` | Asset build |
| `bootstrap` / `jquery` | `^4.0.0` / `^3.2` | Frontend and admin UI dependencies |

## Run the project

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000`. Rebuild assets only if you change frontend source: `npm install && npm run dev`.

The seeders create a demo catalog and four accounts. All demo passwords are `password` — change them before any public deployment.

| Role | Email |
| --- | --- |
| Admin | `admin@chipipay.test` |
| Customer | `customer@chipipay.test` |
| Customer | `sofia@chipipay.test` |
| Customer | `marco@chipipay.test` |

Demo data includes 8 products, 4 categories, 5 brands, 6 variants, 3 shipping methods, 2 coupons, 3 banners, 4 posts, 3 post categories, 4 post tags, 10 orders, and 4 users.

### Commands

| Command | Purpose |
| --- | --- |
| `php artisan serve` | Start the local development server |
| `php artisan migrate` | Apply pending migrations |
| `php artisan db:seed` | Add or refresh demo data (seeders guard against duplicates) |
| `php artisan migrate:fresh --seed` | **Destructive:** drop all tables, migrate, and seed |
| `php artisan storage:link` | Expose `storage/app/public` at `public/storage` |
| `composer dump-autoload` | Rebuild the classmap after adding seeders or classes |
| `npm install` | Install frontend build dependencies |
| `npm run dev` / `npm run watch` | Compile assets once / on change |
| `npm run prod` | Production asset build |
| `php vendor\bin\phpunit` | Run the PHPUnit suite (Windows path; POSIX: `vendor/bin/phpunit`) |

### Environment variables

| Variable | Default / example | Used for / where to get it |
| --- | --- | --- |
| `APP_NAME` | `ChiPipay` | Store name |
| `APP_ENV` | `local` | Runtime environment |
| `APP_KEY` | empty | Generate with `php artisan key:generate` |
| `APP_URL` | `http://localhost:8000` | Base URL for your host and port |
| `DB_CONNECTION` | `sqlite` | Database driver |
| `DB_DATABASE` | `database/database.sqlite` (config fallback) | SQLite file path |
| `DB_HOST` / `DB_PORT` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | commented MySQL block in `.env.example` | MySQL server credentials |
| `MAIL_MAILER` | `log` | Mail transport; set `smtp` and provider credentials to send real mail |
| `MAIL_HOST` / `MAIL_PORT` / `MAIL_USERNAME` / `MAIL_PASSWORD` / `MAIL_ENCRYPTION` | `smtp.mailtrap.io` / `2525` / empty | SMTP mailbox credentials |
| `MAIL_FROM_ADDRESS` / `MAIL_FROM_NAME` | `support@chipipay.com` / `${APP_NAME}` | Sender identity |
| `PAYPAL_MODE` | `sandbox` | `sandbox` or `live` |
| `PAYPAL_CURRENCY` | `PHP` | Checkout currency |
| `PAYPAL_SANDBOX_CLIENT_ID` / `PAYPAL_SANDBOX_CLIENT_SECRET` | empty | PayPal Developer Dashboard → Sandbox app |
| `PAYPAL_LIVE_CLIENT_ID` / `PAYPAL_LIVE_CLIENT_SECRET` | empty | PayPal Developer Dashboard → Live app |
| `PAYPAL_WEBHOOK_ID` | empty | PayPal webhook signature verification |
| `PUSHER_APP_ID` / `PUSHER_APP_KEY` / `PUSHER_APP_SECRET` / `PUSHER_APP_CLUSTER` | empty / `mt1` | Pusher Channels dashboard |
| `MIX_PUSHER_APP_KEY` / `MIX_PUSHER_APP_CLUSTER` | mirrors `PUSHER_*` | Browser-side Pusher config |
| `BROADCAST_DRIVER` | `log` | Set to `pusher` to broadcast admin notifications |
| `AWS_ACCESS_KEY_ID` / `AWS_SECRET_ACCESS_KEY` / `AWS_DEFAULT_REGION` / `AWS_BUCKET` | empty / `us-east-1` | Optional S3 disk in `config/filesystems.php` |
| `MAILCHIMP_DRIVER` | `api` | `api`, `log`, or `null` in `config/newsletter.php` |
| `MAILCHIMP_APIKEY` / `MAILCHIMP_LIST_ID` | not in `.env.example` | Mailchimp API key and audience ID |

## Connect external services, auth and database

1. **SQLite (default).** Create `database/database.sqlite` and run `php artisan migrate --seed`.
2. **MySQL instead.** Set `DB_CONNECTION=mysql` and the `DB_*` values from the commented block in `.env.example`, then run `php artisan config:clear` and `php artisan migrate --seed`. Use `migrate:fresh --seed` only when you can wipe the database.
3. **PayPal.** Create a sandbox (or live) app at [developer.paypal.com](https://developer.paypal.com/dashboard/applications/sandbox), fill the matching `PAYPAL_*` variables, set the webhook URL to `https://your-host/webhooks/paypal`, then run `php artisan config:clear`.
4. **Mail.** Set `MAIL_MAILER=smtp` and your provider's host, port, username, password, and encryption. The default `log` driver writes messages to `storage/logs/laravel.log`.
5. **Pusher.** Fill `PUSHER_*` (and `MIX_PUSHER_*`) and set `BROADCAST_DRIVER=pusher`. Admin notifications use the `database` and `broadcast` channels.
6. **Mailchimp.** Add `MAILCHIMP_APIKEY` and `MAILCHIMP_LIST_ID` to `.env`; the newsletter form posts to `/subscribe`.
7. **Social auth.** Routes are `/login/{provider}` with callbacks under `/login/{provider}/callback` for GitHub, Google, and Facebook. Credentials and redirect URLs are currently hardcoded in `config/services.php` and point at `http://localhost:8000`; move them to environment variables and update the redirect URLs before deploying.
8. **Migrations.** After configuring the environment, run:

   ```bash
   php artisan migrate --seed
   ```

## Contributing & Deploy

```mermaid
flowchart LR
    A["Branch from development"] --> B["Install + migrate --seed"]
    B --> C["Implement change + tests"]
    C --> D["Run phpunit"]
    D -->|pass| E["Pull request to development"]
    E --> F["Review + merge"]
    F --> G["Deployment: none configured"]
```

1. Branch from `development` (the checked-out branch); `main` also exists in the repository.
2. Run the local setup above, then `php artisan migrate --seed`.
3. Add or update tests in `tests/Feature` or `tests/Unit`.
4. Run `php vendor\bin\phpunit` (or `vendor/bin/phpunit`) and keep the suite green.
5. Build assets with `npm run dev` if you changed frontend source.
6. Commit, push, and open a pull request against `development`.

**Deployment:** none. This repository includes no deployment target, CI pipeline, Dockerfile, Procfile, CNAME, or host-specific configuration. Version 1 is documented for local installation only; add a deployment runbook if a hosting target is chosen. See [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) for the runtime design.

## Scripts / Pipeline

No CI/CD pipeline is configured. `.styleci.yml` configures StyleCI analysis.

| Command | Purpose |
| --- | --- |
| `npm run dev` | Development asset build |
| `npm run watch` | Rebuild assets on change |
| `npm run prod` | Production asset build |
| `npm run hot` | Webpack dev server with HMR |
| `php vendor\bin\phpunit` | Run the 10-test / 234-assertion feature suite |
| `composer dump-autoload` | Rebuild the seed/factory classmap |

## Repository layout

```text
.
├── app/                        Controllers, models, middleware, notifications, Helpers.php
├── config/                     Framework + service config (paypal, newsletter, services)
├── database/
│   ├── migrations/             Schema
│   ├── seeds/                  Users, settings, coupons, catalog, commerce demo
│   └── database.sqlite         Local SQLite database (gitignored)
├── docs/ARCHITECTURE.md        System design, ERD, checkout/PayPal sequence, RBAC
├── public/                     Web root, images, frontend/backend assets, manifest
├── resources/views/            Blade templates: frontend, backend, user, auth
├── routes/web.php              Storefront, account, admin, PayPal webhook routes
├── storage/app/public/         Seeded/uploaded media
├── tests/Feature/              PHPUnit feature tests
├── composer.json               PHP dependencies
├── package.json                Asset build dependencies and scripts
└── webpack.mix.js              Laravel Mix build definition
```

## Brand

| Token | Hex | Role |
| --- | --- | --- |
| `--bg` | `#FAF8F5` | Page canvas |
| `--surface` | `#F3EFEA` | Linen section background |
| `--card` | `#FFFFFF` | Cards and inputs |
| `--ink` | `#1C1917` | Primary text |
| `--brand` | `#1E40AF` | Primary accent |
| `--brand-hover` | `#1E3A8A` | Hover state |
| `--brand-soft` | `#EFF4FF` | Tinted accent |
| `--border` | `#E6E0D6` | Borders and dividers |

Typography: **DM Serif Display** for editorial display text and **Plus Jakarta Sans** for UI text, loaded from Google Fonts.

| Asset | Path |
| --- | --- |
| Logo | `public/images/logo.png` |
| App icons | `public/images/chipipay-icon-{128,144,152,192,256,512}.png` |
| Favicons | `public/favicon.ico`, `public/favicon-16x16.png`, `public/favicon-32x32.png`, `public/apple-touch-icon.png` |
| Web manifest | `public/manifest.json` (`theme_color` `#1E40AF`, `background_color` `#FAF8F5`) |

## More documentation

| Document | Contents |
| --- | --- |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | ERD, transactional checkout and PayPal sequence, order state machine, guest cart merge, RBAC matrix |
| [docs/NEXT-CHANGES.md](docs/NEXT-CHANGES.md) | Proposed post-v1 backlog: order confirmation page and Buy Now, saved addresses, cancellation workflow, verified reviews, coupon rules, local payments |
| [.env.example](.env.example) | Local defaults and the commented MySQL block |
| [tests/Feature/ExampleTest.php](tests/Feature/ExampleTest.php) | Storefront/admin rendering, cart/coupon/order lifecycle, PayPal idempotency and webhook, variants, portal redirects |
| [database/seeds](database/seeds) | Demo accounts, catalog, orders, banners, comments, messages, and notifications |

<p align="center"><sub>ChiPipay — everyday essentials, built with Laravel.</sub></p>
