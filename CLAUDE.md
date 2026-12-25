# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

goBongDelivery is a food (and laundry) delivery app: Laravel 11, an Inertia + Vue 3 customer site, and Filament 3 back-office panels.

## Commands

```bash
./start.sh                                  # run everything (macOS + Homebrew mariadb@11.4); Ctrl+C stops it
npm run build                               # production frontend build
npm ci                                      # .npmrc sets legacy-peer-deps (laravel-vite-plugin 1.x vs vite 7)
vendor/bin/pint path/to/File.php            # format only the files you touch; most of the repo is not Pint-clean
php artisan test                            # all tests
php artisan test --filter=ExampleTest       # one test class or method
```

`start.sh` serves the site on :8000, Vite on :5173, Adminer on :8081 and a project-only MariaDB on 127.0.0.1:3308 (root/root, database `gobongdelivery_db`). On the first run it creates `.env` and imports `gobongdelivery_db-local-23APR2026.sql`; data lives in `.local/mysql-data`.

- **Do not query the database in a service provider's `boot()`**: Laravel Cloud builds the app without one, so the build would fail.
- **A new database is built with `php artisan migrate`**: the `import_existing_records` migration loads `database/data/records.json` when `users` is empty. Run `php artisan records:export` to refresh that file from the local database before a first deploy.
- **Tests use the real development database**: the SQLite override in `phpunit.xml` is commented out. Do not add `RefreshDatabase` without configuring a separate test database first. Only the example tests exist.

## Architecture

### Two separate login systems

- **Customers** (public site) do not use Laravel auth. `Web\AuthController::customerLogin` takes only a phone number, creates the customer if needed, and stores the `Customer` model in the session as `customerAuth`. Guests get a random `guest_id` in the session, which is used as `carts.customer_id` until login. `CustomAuth` middleware protects customer pages using a hard-coded list of paths, so a new protected page must be added there.
- **Staff** use the `User` model with `role` set to `Admin`, `Shop Manager` or `Rider`. `User::canAccessPanel()` matches the role to a panel and also requires `email_verified_at` to be non-zero (it is used as a flag, not a date), a non-deleted store for shop managers, and an active `Rider` record for riders. The shop and rider panels log in by phone number (`Filament/Helper/CustomLogin`).

### Filament panels

| Panel | Code | Notes |
|---|---|---|
| `/admin` | `app/Filament/{Resources,Pages,Widgets}` | orders, stores, riders, revenue reports |
| `/shop-manager` | `app/Filament/ShopManager` | the store's categories, foods and their translations |
| `/rider` | `app/Filament/Rider` (not created yet) | panel is configured, but only has the default dashboard |

Shop-manager tables are limited to the logged-in store only by calling `->modifyQueryUsing(fn ($query) => $query->owner())`. New resources there must do the same. `scopeOwner` applies no filter when the user has no store.

### Customer site

`routes/web.php` → `app/Http/Controllers/Web/*` → `Inertia::render('Web/...')` → `resources/js/Pages/Web/*.vue`, with `Layouts/Weblayout.vue` as the default layout. Shared props come from both `HandleInertiaRequests` (customer, translations, cart count) and `AppServiceProvider` (languages, locale). Styling is Bootstrap and jQuery plugins loaded from `public/website/assets` in `app.blade.php`; `app.css` (Tailwind) is not imported. `/livewire` and `app/Livewire` are a separate Livewire version of the home page.

IDs and order keys in customer URLs are base64-encoded and decoded in the controllers.

### Orders

- **One order is several `stor_orders` rows**, one per food item, sharing an `order_key` (`BNG-0001`). Totals and statuses are repeated on every row. Update by `order_key`, never by a single id, and reduce to one row per `order_key` (existing code uses `MAX(id)`) before listing or summing totals.
- Flow: `CartController` calculates the totals → `CheckoutController` creates the rows from the totals posted by the browser → the customer uploads a payment slip (`order_status=ordered`, `payment_status=awaiting verification`) → an admin verifies payment and assigns a rider in `StorOrderResource`.
- Three status fields: `payment_status` (pending, awaiting verification, success), `order_status` (pending, ordered, cancelled, delivered) and `assign_status` (delivery progress, a database enum). The edit action in `StorOrderResource` keeps `delivered` and `cancelled` in sync between the last two.
- Tips and reviews link to orders by `order_key`.
- A cart holds items from one store only; adding from another store clears it. Delivery distance is currently hard-coded to 2.0 km in `CartController::distanceInKm`.
- Order times use `Asia/Phnom_Penh`, set inside individual controllers; the app default is UTC.

### Translations

- **Interface text**: `resources/lang/{en,km,th-TH}/message.php`, used as `__('message.Some key')` in PHP and `$page.props.translations` in Vue. Add new keys to all three. The root `lang/` folder is ignored because `resources/lang` exists.
- **Content**: stores, categories and foods each have a `*_translations` table keyed by `language_id`. Use the `translationforvuepage` relation to get the current locale's row. Some code hard-codes language ids (1 = en, 2 = th-TH, 3 = km: admin list tabs, and store search, which only searches language 1).

### Naming and repo quirks

- "Store" is spelled `stor` throughout (`Stor`, `stor_id`, `storLoginId`), and other misspellings are real column names (`suggetion`, `minimum_order_diffrence`). Match them exactly.
- `AppServiceProvider` registers `resources/js/AdminCustom.js` only if it exists; the file is currently missing from the repo.
- Git tracks compiled views, `storage/logs/laravel.log` and uploaded files, so running the app dirties the working tree. Keep those out of commits.

### Uploaded images and Laravel Cloud

- Laravel Cloud wipes local files on every deploy, so uploads live in a bucket there and in `storage/app/public` locally. Always use `config('filesystems.uploads')` as the disk, never `'public'`. `AppServiceProvider::register()` points it at the bucket when the default disk is S3.
- In Vue, build image URLs with `$page.props.storageUrl`, never `/storage/...`.
- Never set public visibility on individual files; the bucket rejects it.
- `php artisan uploads:sync` copies `storage/app/public` to the bucket and skips existing files. A migration runs it on the first deploy.
- Use PHP 8.4 on Cloud: the locked packages do not support 8.5 or later.
