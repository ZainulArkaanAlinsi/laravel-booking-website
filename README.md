# Booking-Aj

Hotel room booking application built with Laravel 11, Blade, Bootstrap 5 and Vite.

## Features

- Guests: search free rooms by date, book, upload a payment receipt, view history and invoices.
- Admins: manage rooms, room types, statuses and users; take walk-in orders; confirm or reject payments; see earnings.
- Server-side checks for date ranges, double booking, prices, ownership and admin access.

## Requirements

- PHP 8.2 or newer with Composer
- Node.js and npm
- MySQL

## Setup

```bash
composer install
npm install
cp .env.example .env        # then set the database connection
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

The app runs at http://127.0.0.1:8000.

The seeders create demo accounts for local development. Change or remove them before the app is reachable by anyone else.

## Booking rules

- The guest pays a 50% down payment for the whole stay; the rest is paid at the hotel.
- An online booking with no transfer receipt after 24 hours is marked `Expired` and the room is free again. Nothing is deleted.

The expiry runs through the Laravel scheduler. Locally use `php artisan schedule:work`. On a server add one cron entry:

```cron
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

The first run also expires older unpaid bookings that are already past the window.

## Tests

```bash
php vendor/bin/phpunit
```

The feature tests force an in-memory SQLite database, so they need the `pdo_sqlite` extension and do not touch the development database. Set `APP_KEY` first (`php artisan key:generate`).

## Project layout

| Path | Contents |
|---|---|
| `app/Http/Controllers` | Booking, payment, account and admin logic |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Guards every `/dashboard` route |
| `resources/views` | Blade templates for guests, accounts and the dashboard |
| `resources/css/app.css` | Design tokens and guest styles |
| `public/db/theme.css` | Dashboard theme on top of SB Admin 2 |
| `docs/design/design-system.md` | Visual rules |
| `tests/Feature` | Availability, booking security and access control tests |

## Deployment checklist

- `APP_ENV=production` and `APP_DEBUG=false`
- `composer install --no-dev --optimize-autoloader`
- `npm run build`
- Serve over HTTPS
- Remove or change the seeded accounts

## Hotel marketplace

`/hotels` searches real hotel inventory in Indonesia through [LiteAPI](https://docs.nuitee.com). With a **sandbox** key, logged-in users can also book and cancel as a simulation: no card is collected and nothing is charged. Booking is switched off for any other key until real payment is built. Run `php artisan migrate` to create the `hotel_bookings` table.

1. Create an account and copy a **sandbox** key.
2. Add `LITEAPI_KEY=your-key` to `.env`. Never commit it or put it in front-end code.
3. Run `php artisan hotels:check Bandung` to verify the key and see coverage.
4. Open `/hotels`.

Server setup: [docs/deploy.md](docs/deploy.md).

With a key set, `/` becomes the marketplace front page; without one it stays the single-hotel landing page and `/hotels` says the search is not active. Provider rules the code follows: no public price below `suggestedSellingPrice`, and `package` rates are hidden.
