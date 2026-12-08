<p align="center">
  <img src="public/brand/mark.svg" width="88" alt="Booking Aja logo">
</p>

<h1 align="center">Booking Aja</h1>

<p align="center">
  A hotel booking app for Indonesia: search real hotels, book in sandbox mode, pay in a simulation.<br>
  Mobile-first, with an iOS-like interface. Built as a portfolio project.
</p>

<p align="center">
  <a href="https://github.com/ZainulArkaanAlinsi/laravel-booking-website/actions/workflows/tests.yml"><img src="https://github.com/ZainulArkaanAlinsi/laravel-booking-website/actions/workflows/tests.yml/badge.svg?branch=main" alt="Tests"></a>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap 5.3">
</p>

![Home page on desktop](docs/screenshots/home-desktop.jpg)

> The interface is in Indonesian. This is not a travel agency: no room is really reserved and no money is taken.

## Screenshots

| Home | Search results | Hotel page |
|:---:|:---:|:---:|
| <img src="docs/screenshots/home.jpg" width="250" alt="Home on a phone"> | <img src="docs/screenshots/results.jpg" width="250" alt="Search results"> | <img src="docs/screenshots/detail.jpg" width="250" alt="Hotel page"> |
| **Checkout** | **Voucher** | **My bookings** |
| <img src="docs/screenshots/checkout.jpg" width="250" alt="Checkout with simulated payment"> | <img src="docs/screenshots/voucher.jpg" width="250" alt="Booking voucher"> | <img src="docs/screenshots/bookings.jpg" width="250" alt="Booking history"> |

<details>
<summary><b>Desktop: destinations, results and admin dashboard</b></summary>
<br>

![Illustrated destinations](docs/screenshots/destinations.jpg)
![Search results on desktop](docs/screenshots/results-desktop.jpg)
![Admin dashboard](docs/screenshots/dashboard.jpg)

</details>

Screenshots show the sandbox environment. Hotel names and photos come from the data provider; guest details are made up.

## Features

**Guests**

- Search by city, area or island, including Bali, Lombok and common city nicknames.
- Sort by price or rating; filter by name, maximum price and stars.
- Hotel page with a photo viewer, rooms, check-in times, facilities, contact details when available and a map.
- Book, choose a simulated payment method, print a voucher, cancel.
- Account page with profile photo and booking history.

**Admin**

- All bookings with status, totals and confirmation rate.
- Guest account management.

## What is real and what is simulated

| Part | Status |
|---|---|
| Hotel names, addresses, photos, facilities | Real data from [LiteAPI](https://docs.nuitee.com) (Nuitee) |
| Rates and availability | From the provider's **sandbox** |
| Booking and cancellation | Sent to the sandbox; no room is reserved |
| Payment | Always simulated; no card or account numbers are asked for |

Booking is switched off for any key that is not a sandbox key, because there is no real payment.

## How it works

```mermaid
flowchart LR
    A[Search] --> B[Hotel and rooms]
    B --> C[Prebook: price and terms checked]
    C --> D[Guest details and simulated payment]
    D --> E[Book]
    E --> F[Voucher]
    F -.-> G[Cancel]
```

Engineering decisions worth a look:

- **The browser cannot set the price.** It only sends a random key; hotel, dates and offer come from the server cache.
- **Repeat submits are guarded.** The book route is locked per session and every booking has its own client reference.
- **Unclear results are not guessed.** If the provider fails during booking, the booking is marked unknown and can be checked again.
- **A slow provider does not block the home page.** The hotel rail loads after the page.
- **Provider text is escaped** and shown as plain text.

## Tech stack

Laravel 12, Blade, Bootstrap 5.3, Vite, plain JavaScript, SQLite or MySQL, PHPUnit and GitHub Actions. The logo and destination illustrations are hand-written SVG.

## Getting started

You need PHP 8.2 or newer with Composer, Node.js with npm, SQLite or MySQL, and a LiteAPI **sandbox** key.

```bash
git clone https://github.com/ZainulArkaanAlinsi/laravel-booking-website.git
cd laravel-booking-website
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set the database connection in `.env` and add your key:

```env
LITEAPI_KEY=your-sandbox-key
```

Then:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan hotels:check Bandung   # verifies the key
npm run build
php artisan serve
```

Open http://127.0.0.1:8000.

### Demo accounts (local only)

| Role | Username | Password |
|---|---|---|
| Guest | `Customer` | `admin` |
| Admin | `admin` | `admin` |

These passwords are public. **Never run the seeder on a server other people can reach.** Never commit your API key or put it in front-end code.

## Tests

```bash
php vendor/bin/phpunit
```

Every provider call is faked and tests use an in-memory SQLite database (`pdo_sqlite` and an `APP_KEY` are required). They cover search and filters, booking, cancellation, ownership checks, access control and account safety.

## Project layout

| Path | Contents |
|---|---|
| `app/Services/LiteApi.php` | Provider client: search, rates, prebook, book, cancel |
| `app/Http/Controllers` | Search, booking, accounts and admin |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Guards every `/dashboard` route |
| `resources/views` | Blade templates and SVG illustrations |
| `resources/css/app.css` | Design tokens and styles |
| `tests/Feature` | Feature tests |
| [`docs/design/design-system.md`](docs/design/design-system.md) | Visual rules |
| [`docs/deploy.md`](docs/deploy.md) | Server setup (not yet tried on a real server) |

## Known limitations

- Not deployed yet, so there is no public demo.
- No real payment.
- The price confirmed at checkout can differ from the price shown on the hotel page.
- Checked in desktop browsers at phone and desktop widths, not yet on a real phone.

## Note on older versions

The project began as a single-hotel room booking system. Those features were removed; their database tables are left untouched.

## Author

[Zainul Arkaan](https://github.com/ZainulArkaanAlinsi)
