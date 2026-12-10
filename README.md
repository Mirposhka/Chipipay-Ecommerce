<div align="center">

<h1>Chipipay-Ecommerce</h1>

<p>Full-stack Laravel e-commerce storefront, customer portal, and admin dashboard with atomic inventory checkout and invoice generation.</p>

<p><strong>Live URL:</strong> [TODO: Add live production URL]</p>

<p>
  <img src="https://img.shields.io/badge/status-in%20development-0f766e" alt="Status: In Development" />
  <img src="https://img.shields.io/badge/PHP-%5E8.1-777BB4?logo=php&logoColor=white" alt="PHP ^8.1" />
  <img src="https://img.shields.io/badge/Laravel-8.75-FF2D20?logo=laravel&logoColor=white" alt="Laravel 8.75" />
  <img src="https://img.shields.io/badge/Database-SQLite%20%7C%20MySQL-0f172a" alt="Database: SQLite | MySQL" />
  <img src="https://img.shields.io/badge/License-MIT-475569" alt="License: MIT" />
</p>

</div>

---

## Contents

- [Purpose](#purpose)
- [Goal](#goal)
- [What's in the app](#whats-in-the-app)
- [How it works](#how-it-works)
- [Requirements](#requirements)
- [Run the project](#run-the-project)
- [Connect Database & External Services](#connect-database--external-services)
- [Contributing & Deploy](#contributing--deploy)
- [Repository layout](#repository-layout)
- [Brand](#brand)
- [More documentation](#more-documentation)

---

## Purpose

Chipipay-Ecommerce provides a self-hosted online store and operations backend in a single Laravel codebase, eliminating the need to stitch together separate catalog, cart, order-tracking, blogging, and admin management tools.

**Who it's for**
- **Shoppers:** Browse products by category/brand/price, manage wishlists and carts, apply coupon codes, place orders, track fulfillment status, and download PDF invoices.
- **Store Administrators:** Manage products, categories, brands, banners, shipping tiers, coupons, orders, customer reviews, blog content, media uploads, and support messages from one dashboard.
- **[TODO: Define target retail niche / merchant profile]**

**What makes it different**
1. **Transactional checkout & inventory integrity:** Checkout (`OrderController@store`), status updates, and order deletion run inside `DB::transaction()` with row locking (`lockForUpdate()`), deducting stock atomically at order placement and restoring once on cancellation.
2. **All-in-one storefront + dual dashboards:** Ships with a modern server-rendered storefront, a scoped customer account portal (`/user`), and a role-gated admin console (`/admin`) without requiring a separate SPA backend.
3. **Zero external build complexity:** Runs on standard PHP/Laravel + SQLite (or MySQL) out of the box with Blade templates and Bootstrap 4, keeping hosting and contributor onboarding minimal.

---

## Goal

**Current stage:** Active development / MVP on the `development` branch (core storefront, auth, catalog, cart, atomic COD checkout, and admin/user dashboards verified; payment gateway integration scheduled next).

| Goal | Target / Success Signal | Status |
| --- | --- | --- |
| Core storefront & transactional checkout | Atomic stock deduction, accurate cart/coupon math, zero IDOR/privilege bugs (`phpunit` passing) | Complete |
| Modern storefront & auth UX | Responsive editorial landing page, accessible sign-in/register with password strength & toggles | Complete |
| Payment gateway integration | End-to-end payment capture & webhook/callback verification | Planned |
| Production launch metrics | `[TODO: Add launch KPIs — conversion rate, uptime, target traffic]` | `[TODO]` |

---

## What's in the app

- **Storefront & Catalog:** Editorial hero (banner carousel or default hero), category showcase, grid/list views, category/brand/price filtering, keyword search, product detail galleries, Quick View modals, ratings & reviews.
- **Shopping & Checkout:** Persistent database-backed cart and wishlist, active coupon validation (fixed or percentage), dynamic shipping calculation, atomic checkout with stock checks, and downloadable PDF invoices (`barryvdh/laravel-dompdf`).
- **Order Tracking:** Inline order lookup (`/product/track`) for both authenticated customers and guests (verified by order number + email).
- **Customer Portal (`/user`):** Order history & item breakdowns, order cancellation/deletion for new orders, profile management, password updates, and review/comment management.
- **Admin Console (`/admin`):** Dashboard metrics & charts (SQLite & MySQL compatible), full CRUD for banners, categories, subcategories, products, brands, shipping, coupons, orders, users, blog posts/categories/tags, Laravel File Manager media uploads, site settings, and contact message inbox.
- **Blog & Contact:** Categorized/tagged blog with nested comments, newsletter subscription (`spatie/laravel-newsletter`), and AJAX contact form with validation feedback.

---

## How it works

Chipipay-Ecommerce is a monolithic Laravel 8 MVC application using server-rendered Blade views, Bootstrap 4, and jQuery on the client. Controllers enforce role (`admin`/`user`) and ownership scoping before mutating Eloquent models backed by SQLite or MySQL, while optional integrations handle PDF invoices, OAuth login, newsletter signups, and real-time admin message broadcasts.

```mermaid
flowchart LR
    Client["Browser (Blade + Bootstrap 4 + jQuery)"] --> Web["Laravel 8 App (routes/web.php)"]
    Web --> Auth["Auth & Role Middleware (user / admin)"]
    Auth --> Controllers["Controllers (Storefront, Cart, Order, Admin)"]
    Controllers --> DB[("SQLite / MySQL")]
    Controllers --> PDF["DomPDF Invoice Renderer"]
    Controllers -.-> Social["Socialite OAuth (GitHub / Google / Facebook)"]
    Controllers -.-> Mail["SMTP / Mailchimp Newsletter"]
    Controllers -.-> Pusher["Pusher Broadcast (Messages)"]
    Controllers -.-> Pay["PayPal SDK (Payment deep-dive pending)"]
```

---

## Requirements

### Local runtime

| Tool | Required Version | Source |
| --- | --- | --- |
| PHP | `^8.1` | `composer.json` |
| Composer | 2.x | Dependency management |
| Database | SQLite 3 (default in `.env` & tests) or MySQL 5.7+/8.0+ | `config/database.php` |
| Node.js & npm | Optional (only needed to recompile `resources/js` & `resources/sass`) | `package.json` |

### Full-feature / deploy requirements

| Capability | Requirement |
| --- | --- |
| File uploads / media manager | Public storage symlink (`php artisan storage:link`) + writable `storage/` |
| Password reset emails | SMTP credentials (`MAIL_*`) |
| Newsletter subscriptions | Mailchimp API key & audience list ID (`MAILCHIMP_*`) |
| Real-time admin message alerts | Pusher credentials (`PUSHER_*`) + `BROADCAST_DRIVER=pusher` |
| Social login | OAuth client ID/secret configured in `config/services.php` (move hardcoded defaults to env vars before production) |
| Online payments | PayPal credentials (`PAYPAL_*`) — full payment flow refactor pending |

### Main packages

| Package | Version | Purpose |
| --- | --- | --- |
| `laravel/framework` | `^8.75` | Core web framework, Eloquent ORM, Blade |
| `barryvdh/laravel-dompdf` | `^1.0` | Order invoice PDF downloads |
| `laravel/socialite` | `^5.2` | OAuth authentication (GitHub, Google, Facebook) |
| `unisharp/laravel-filemanager` | `^2.5` | Admin media library & image picker |
| `spatie/laravel-newsletter` | `^4.11` | Mailchimp newsletter integration |
| `pusher/pusher-php-server` | `^5.0` | Real-time contact message broadcasting |
| `srmklive/paypal` | `^3.0` | PayPal API client |
| `phpunit/phpunit` | `^9.5` | Feature & unit test runner |

---

## Run the project

```bash
git clone https://github.com/Mirposhka/Chipipay-Ecommerce.git
cd Chipipay-Ecommerce
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Then open `http://127.0.0.1:8000` in your browser.

### Commands

| Command | Description |
| --- | --- |
| `php artisan serve` | Start local Laravel development server |
| `php artisan migrate --seed` | Run migrations and seed default admin, customer, settings, and coupons |
| `php artisan storage:link` | Link `public/storage` to `storage/app/public` |
| `vendor/bin/phpunit` | Run PHPUnit test suite against in-memory SQLite (`phpunit.xml`) |
| `npm run dev` | Compile `resources/js/app.js` and `resources/sass/app.scss` via Laravel Mix |
| `npm run watch` | Watch and recompile Mix assets during development |
| `npm run prod` | Minify and build production Mix assets |

### Environment variables

| Variable | Required | Purpose & Where to Get It |
| --- | --- | --- |
| `APP_NAME` | Yes | Store name displayed in titles, header wordmark, and footer |
| `APP_KEY` | Yes | Encryption key — generate with `php artisan key:generate` |
| `APP_URL` | Yes | Base application URL (e.g. `http://127.0.0.1:8000`) |
| `DB_CONNECTION` | Yes | `sqlite` or `mysql` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | MySQL only | Your MySQL server credentials (for SQLite, set `DB_CONNECTION=sqlite` and ensure `database/database.sqlite` exists) |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` | Optional | SMTP provider (e.g., Mailtrap for local testing) for password reset emails |
| `BROADCAST_DRIVER`, `PUSHER_APP_ID`, `PUSHER_APP_KEY`, `PUSHER_APP_SECRET`, `PUSHER_APP_CLUSTER` | Optional | Pusher Channels dashboard for live admin contact notifications |
| `MAILCHIMP_DRIVER`, `MAILCHIMP_APIKEY`, `MAILCHIMP_LIST_ID` | Optional | Mailchimp account API keys & Audience ID (`config/newsletter.php`) |
| `PAYPAL_MODE`, `PAYPAL_CURRENCY`, `PAYPAL_SANDBOX_API_*` | Optional | PayPal Developer Dashboard (`config/paypal.php`) |

---

## Connect Database & External Services

### Option A: SQLite (fastest local setup)

1. Create an empty SQLite file if one does not exist:
   ```bash
   touch database/database.sqlite
   ```
2. Set `DB_CONNECTION=sqlite` in `.env` (and remove or leave `DB_DATABASE` unset so Laravel defaults to `database/database.sqlite`).
3. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```

### Option B: MySQL (or importing the SQL dump)

1. Create a MySQL database (e.g. `laravela`) and set `DB_CONNECTION=mysql` plus `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
2. Either run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
   Or import the bundled SQL dump at `DATABASE FILE/ecommerceadvlara.sql`.

### Seeded accounts (`database/seeds/UsersTableSeeder.php`)

- **Admin:** `admin@mail.com` (role: `admin`) — sign in at `/login`
- **Customer:** `customer@mail.com` (role: `user`) — sign in at `/user/login`
- *(Change seeded passwords immediately before deploying outside local development.)*

### Optional integrations

1. **Media Manager:** Run `php artisan storage:link` so uploaded images under `storage/app/public/` serve properly.
2. **OAuth Login (Socialite):** Replace the placeholder provider credentials in `config/services.php` with environment variables from GitHub, Google, and Facebook developer consoles, and register `<APP_URL>/login/{provider}/callback`.
3. **Newsletter:** Add `MAILCHIMP_APIKEY` and `MAILCHIMP_LIST_ID` in `.env` (or set `MAILCHIMP_DRIVER=log` locally).

---

## Contributing & Deploy

This repository uses `main` and `development` branches (no automated CI/CD workflow file is configured yet — `[TODO: Add CI/CD deploy target]`).

```mermaid
flowchart LR
    Feature["feature/* branch"] -->|Pull Request + PHPUnit| Dev["development"]
    Dev -->|Release PR| Main["main"]
    Main -->|"[TODO: Deploy pipeline]"| Prod["Production Server"]
```

1. Branch off `development`: `git checkout development && git checkout -b feat/your-change`.
2. Make focused changes following existing Laravel conventions and `.styleci.yml`.
3. Compile Blade views and run the test suite:
   ```bash
   php artisan view:cache && php artisan view:clear
   vendor/bin/phpunit
   ```
4. Open a pull request targeting `development` with a clear summary and verification notes.

---

## Repository layout

```text
Chipipay-Ecommerce/
├── app/
│   ├── Events/              # MessageSent broadcast event
│   ├── Http/
│   │   ├── Controllers/     # Storefront, Cart, Order, Admin, User, Auth controllers
│   │   ├── Middleware/      # Admin, User, Authenticate, CSRF, etc.
│   │   └── Helpers.php      # Memoized settings, cart/wishlist & category helpers
│   ├── Models/              # Product, Order, Cart, Category, Brand, Coupon, Post, etc.
│   ├── Notifications/       # StatusNotification for admin alerts
│   └── Rules/               # MatchOldPassword validation rule
├── config/                  # Laravel, database, paypal, newsletter, lfm, services configs
├── database/
│   ├── migrations/          # 19 schema migrations
│   └── seeds/               # Users, Settings, and Coupon seeders
├── DATABASE FILE/           # Bundled MySQL dump (ecommerceadvlara.sql)
├── public/
│   ├── backend/             # SB Admin 2 dashboard CSS/JS/assets
│   ├── frontend/            # Storefront CSS/JS/assets
│   └── images/              # PWA icons referenced by manifest.json
├── resources/
│   └── views/
│       ├── auth/            # Admin login & password reset views
│       ├── backend/         # Admin console Blade templates & PDF invoice
│       ├── frontend/        # Storefront landing, catalog, cart, checkout, blog, auth
│       └── user/            # Customer dashboard Blade templates
├── routes/                  # web.php, api.php, channels.php, console.php
└── tests/                   # PHPUnit feature & unit tests
```

---

## Brand

### Color palette (`resources/views/frontend/layouts/head.blade.php`)

| Role | Hex | Usage |
| --- | --- | --- |
| Primary Ink / CTA | `#0F172A` | Headings, primary buttons, dark sidebar & table headers |
| Brand Accent | `#0F766E` | Active indicators, primary brand buttons, links, focus rings |
| Accent Soft | `#F0FDFA` | Eyebrow badges & highlight tags |
| Base Surface | `#FFFFFF` | Page canvas, cards, modals |
| Subtle Surface | `#F8FAFC` | Hero backdrop, inputs, auth shells, dashboard canvas |
| Hairline Border | `#E2E8F0` | Card borders, section dividers, table rules |
| Promo / Discount | `#B45309` | Sale price badges & warning states |
| Danger | `#DC2626` | Validation errors, out-of-stock tags, destructive actions |

### Assets

- Storefront logo (when linked via `storage:link`): `storage/app/public/photos/1/logo.png` (falls back cleanly to wordmark when absent)
- PWA icons: `public/images/hello-icon-{128,144,152,192,256,512}.png`
- Payment badges: `public/backend/img/payments.png`, `public/backend/img/payment-method.png`

---

## More documentation

| File | Description |
| --- | --- |
| [`routes/web.php`](routes/web.php) | All storefront, customer (`/user`), and admin (`/admin`) web routes |
| [`.env.example`](.env.example) | Baseline environment variable template |
| [`phpunit.xml`](phpunit.xml) | Testing configuration (in-memory SQLite) |
| [`.styleci.yml`](.styleci.yml) | PHP code style preset |
| [`DATABASE FILE/ecommerceadvlara.sql`](DATABASE%20FILE/ecommerceadvlara.sql) | Optional MySQL schema & seed dump |

---

<div align="center">
  <p>Built with Laravel 8 · Payment gateway integration coming next.</p>
</div>
