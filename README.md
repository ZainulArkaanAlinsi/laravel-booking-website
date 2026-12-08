# Booking Aja

A portfolio concept of a hotel booking app for Indonesia, built with Laravel 12, Blade, Bootstrap 5 and Vite.

**What is real and what is simulated**

- Hotel names, addresses, photos, facilities and rates come from [LiteAPI](https://docs.nuitee.com) (Nuitee).
- With a **sandbox** key, booking and cancelling run against the provider's test environment. No room is actually reserved.
- Payment is always simulated. No card or account numbers are collected.
- Booking is switched off for any non-sandbox key, because no real payment exists.

## Features

- Search by city, area or island, with sorting and filters (name, maximum price, stars).
- Hotel page with photos, rooms, check-in times, facilities, contact details when the provider sends them, and a map.
- Book, pay (simulated), view a printable voucher, cancel.
- Admin: all bookings, totals and guest accounts.

## Requirements

- PHP 8.2 or newer with Composer
- Node.js and npm
- SQLite or MySQL
- A LiteAPI sandbox key

## Setup

```bash
composer install
npm install
cp .env.example .env        # set the database connection and LITEAPI_KEY
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan hotels:check Bandung
php artisan serve
```

Never commit the key or put it in front-end code.

The seeder creates demo accounts for local development only. Do not seed a server that others can reach.

## Tests

```bash
php vendor/bin/phpunit
```

Tests fake every provider call and force an in-memory SQLite database. They need `pdo_sqlite` and an `APP_KEY`.

## Project layout

| Path | Contents |
|---|---|
| `app/Services/LiteApi.php` | Provider client: search, rates, prebook, book, cancel |
| `app/Http/Controllers` | Search, booking, accounts and admin |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Guards every `/dashboard` route |
| `resources/views` | Blade templates |
| `resources/css/app.css` | Design tokens and styles |
| `docs/design/design-system.md` | Visual rules |
| `docs/deploy.md` | Server setup |

## Provider rules the code follows

- No public price below `suggestedSellingPrice`.
- `package` rates are hidden.
- Charges not included in the rate are shown separately.

## Upgrading from the single-hotel version

The old room, order and payment features were removed. Their database tables are left untouched; nothing is dropped.
