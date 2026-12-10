<p align="center">
  <img src="public/brand/mark.svg" width="88" alt="Booking Aja logo">
</p>

<h1 align="center">Booking Aja</h1>

<p align="center">
  <b>Nginep di mana aja, pesan di Booking Aja.</b><br>
  A lodging marketplace for Indonesia: real hotels and rates, sandbox bookings, simulated payment,<br>
  and a directory of 18,781 places to stay from Sabang to Merauke.
</p>

<p align="center">
  <a href="https://booking-aja-evo6.onrender.com"><b>Live demo</b></a> ·
  <a href="https://booking-aja-evo6.onrender.com/studi-kasus">Case study</a> ·
  <a href="docs/use-cases.md">Use cases</a> ·
  <a href="docs/deploy.md">Deployment</a>
</p>

<p align="center">
  <a href="https://github.com/ZainulArkaanAlinsi/laravel-booking-website/actions/workflows/tests.yml"><img src="https://github.com/ZainulArkaanAlinsi/laravel-booking-website/actions/workflows/tests.yml/badge.svg?branch=main" alt="Tests"></a>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap 5.3">
  <img src="https://img.shields.io/badge/Docker-Render-46E3B7?logo=render&logoColor=white" alt="Deployed on Render">
</p>

![Home page on desktop](docs/screenshots/home-desktop.jpg)

> [!NOTE]
> The interface is in Indonesian. This is a portfolio project, not a travel agency: no room is really reserved and no money is taken.
> The demo runs on a free server that sleeps when idle, so the first visit can take about a minute.

## Try it

1. Open **https://booking-aja-evo6.onrender.com** on a phone or a desktop browser.
2. Search a city, an island or a nickname, for example `Bali`, `Jogja` or `Bandung`.
3. Open a hotel, pick a room, then create an account under **Masuk** to book.
4. Choose a payment method (simulated), get a voucher, and cancel it from **Pesanan**.
5. Browse every kind of lodging in Indonesia under **Direktori**, for example [Ubud](https://booking-aja-evo6.onrender.com/penginapan?place=Ubud) or [Karimunjawa](https://booking-aja-evo6.onrender.com/penginapan?place=Karimunjawa).

Accounts and bookings on the demo server are wiped whenever it restarts.

## Highlights

| | |
|---|---|
| **Real hotel data** | Names, photos, facilities, rates and availability from [LiteAPI](https://docs.liteapi.travel) (Nuitee), in sandbox mode. |
| **Full booking flow** | Search, compare rooms, prebook, guest details, simulated payment, voucher, cancellation. |
| **Every kind of lodging** | A directory of 18,781 hotels, resorts, villas, homestays, hostels, apartments and motels from OpenStreetMap. |
| **Nusantara identity** | Kawung batik motif, songket gold thread, tenun divider, a batik colour palette and city nicknames such as *Paris van Java*. |
| **Feels like an iPhone app** | Large titles that move into the bar, frosted glass tab bar, grouped forms, segmented controls, bottom sheets, 44 px touch targets, splash screen and a short onboarding. |
| **Dark mode** | Follows the phone setting. Warm near-black surfaces; the accent stays readable. |
| **Clear checkout** | The bill comes first on phones (room, fees paid at the hotel, total) with the pay button always in reach. The voucher shows where the booking stands. |
| **Save and come back** | Heart any hotel to keep it in **Disimpan**; recently opened hotels appear on the home page. |
| **Quick to move around** | Links are fetched while the finger is still on them, every tap answers at once, and static files are cached for a year. |
| **Every screen size** | Checked from 320 px phones to 1920 px monitors; wide screens get a wider layout instead of a narrow column. |

## Screenshots

| Home | Search results | Hotel page |
|:---:|:---:|:---:|
| <img src="docs/screenshots/home.jpg" width="250" alt="Home on a phone"> | <img src="docs/screenshots/results.jpg" width="250" alt="Search results"> | <img src="docs/screenshots/detail.jpg" width="250" alt="Hotel page"> |
| **Checkout** | **Voucher** | **Booking status** |
| <img src="docs/screenshots/checkout.jpg" width="250" alt="Checkout with an itemised bill"> | <img src="docs/screenshots/voucher.jpg" width="250" alt="Booking voucher"> | <img src="docs/screenshots/timeline.jpg" width="250" alt="Booking status timeline in dark mode"> |
| **Dark mode** | **Directory map** | **My bookings** |
| <img src="docs/screenshots/dark.jpg" width="250" alt="Home in dark mode"> | <img src="docs/screenshots/directory.jpg" width="250" alt="Lodging directory with a map, dark mode"> | <img src="docs/screenshots/bookings.jpg" width="250" alt="Booking history"> |

<details>
<summary><b>Desktop: results, destinations and admin dashboard</b></summary>
<br>

![Search results on desktop](docs/screenshots/results-desktop.jpg)
![Illustrated destinations](docs/screenshots/destinations.jpg)
![Admin dashboard](docs/screenshots/dashboard.jpg)

</details>

Screenshots show the sandbox environment. Hotel names and photos come from the data provider; guest and booking details are made up.

## Features

**Guests**

- Search by city, area or island, including Bali, Lombok and common nicknames such as Jogja.
- Sort by price or rating; filter by name, maximum price and stars.
- Hotel page with a photo viewer, rooms, check-in times, facilities, contact details and a map.
- Book, choose a simulated payment method, print a voucher, cancel.
- Save hotels with a heart and find them under **Disimpan**; the home page lists the hotels you opened last.
- Share a hotel from the phone's share sheet (or copy the link) and open directions to it.
- Checkout with an itemised bill, and a voucher with a status timeline.
- Account page with profile photo and booking history.
- Home page with island groups, lodging kinds and the busiest places.
- Lodging directory by place, type and name, on a map, with a map link, phone and website when known.
- Light and dark mode, a splash screen once per visit and a four-step introduction on the first visit (open it again from **Lihat pengenalan** in the footer).

**Admin**

- All bookings with status, totals and confirmation rate.
- Guest account management. Admins cannot delete other admins.

The nine use cases and the tests that cover each one are listed in [`docs/use-cases.md`](docs/use-cases.md). The reasoning behind the product is on the [case study page](https://booking-aja-evo6.onrender.com/studi-kasus).

## What is real and what is simulated

| Part | Source | Status |
|---|---|---|
| Hotel names, addresses, photos, facilities | LiteAPI | Real data |
| Rates and availability | LiteAPI sandbox | Test rates |
| Booking and cancellation | LiteAPI sandbox | Sent to the provider; no room is reserved |
| Payment | This app | Always simulated; no card or account number is asked for |
| Lodging directory | OpenStreetMap snapshot | Real data; no prices, not bookable |

Booking is switched off for any key that is not a sandbox key, because there is no real payment.

## How it works

```mermaid
flowchart LR
    Browser --> Laravel["Laravel 12 · Blade"]
    Laravel --> LiteAPI["LiteAPI<br>rates and sandbox bookings"]
    Laravel --> SQLite["SQLite<br>accounts, bookings, directory"]
    OSM["OpenStreetMap extract"] -. "scripts/osm_lodgings.py" .-> Snapshot["lodgings.csv.gz"]
    Snapshot -. "php artisan lodgings:import" .-> SQLite
```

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

- **The browser cannot set the price.** It only sends a random 40-character key; hotel, dates and offer come from the server cache.
- **The price never drops at checkout.** Search and checkout both respect the provider's minimum selling price, and checkout never charges below the price the guest saw.
- **Repeat submits are guarded.** The book route is locked per session and every booking has its own client reference.
- **Unclear results are not guessed.** If the provider fails during booking, the booking is marked unknown and can be checked again.
- **A slow provider does not block the home page.** The hotel rail loads after the page.
- **Every tap answers at once.** A progress bar starts on any link, and pages that wait on the provider show the loading mark. Hotel details are cached for a day; prices are always asked live.
- **Saved hotels stay on the phone.** They live in the browser's storage, are drawn as plain text, and only same-site links and `https` photos are accepted.
- **Provider text is escaped** and shown as plain text.
- **No lodging is dropped from the directory.** Each place gets the nearest city or town, then its address, then the nearest village or island.

## Tech stack

| Layer | Tools |
|---|---|
| Back end | Laravel 12, PHP 8.2+ (8.4 in Docker), SQLite or MySQL |
| Front end | Blade, Bootstrap 5.3, Vite, plain JavaScript, Leaflet for the directory map, hand-drawn SVG illustrations |
| Data | LiteAPI v3, OpenStreetMap via Geofabrik and pyosmium |
| Quality | PHPUnit, GitHub Actions on every push |
| Hosting | Docker (Apache with OPcache), Render free plan, Singapore region |

## Getting started

You need PHP 8.2 or newer with Composer, Node.js with npm, SQLite or MySQL, and a LiteAPI **sandbox** key (create one in the [LiteAPI dashboard](https://dashboard.liteapi.travel)).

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
php artisan lodgings:import          # loads the lodging directory
php artisan storage:link
php artisan hotels:check Bandung     # verifies the key
npm run build
php artisan serve
```

Open http://127.0.0.1:8000.

### Demo accounts (local only)

| Role | Username | Password |
|---|---|---|
| Guest | `Customer` | `admin` |
| Admin | `admin` | `admin` |

These passwords are public. **Never run the seeder on a server other people can reach.** Never commit your API key or put it in front-end code. The live demo has no seeded accounts; create your own.

## Deployment

The app ships as one Docker image. On start, [`docker/start.sh`](docker/start.sh) runs the migrations, loads the lodging directory when the table is empty and caches the configuration. [`render.yaml`](render.yaml) describes the Render service; every push to `main` deploys it.

The only secret is `LITEAPI_KEY`, set in the Render dashboard and never in the repository. Details are in [`docs/deploy.md`](docs/deploy.md).

## Tests

```bash
php vendor/bin/phpunit
```

47 tests. Every provider call is faked and tests use an in-memory SQLite database (`pdo_sqlite` and an `APP_KEY` are required). They cover search and filters, pricing, booking, cancellation, ownership checks, access control, account safety, the lodging directory and the deployment settings.

## Project layout

| Path | Contents |
|---|---|
| `app/Services/LiteApi.php` | Provider client: search, rates, prebook, book, cancel |
| `app/Http/Controllers` | Search, booking, directory, accounts and admin |
| `app/Console/Commands/ImportLodgings.php` | Loads the directory snapshot |
| `app/Models/Lodging.php` | Lodging types and helpers |
| `scripts/osm_lodgings.py` | Builds the snapshot from an OpenStreetMap extract |
| `database/data/lodgings.csv.gz` | Directory snapshot (ODbL) |
| `resources/views` | Blade templates and SVG illustrations |
| `resources/css/app.css` | Design tokens and styles |
| `tests/Feature` | Feature tests |
| [`docs/use-cases.md`](docs/use-cases.md) | Use cases mapped to tests |
| [`docs/design/design-system.md`](docs/design/design-system.md) | Visual rules |
| [`docs/deploy.md`](docs/deploy.md) | Docker and Render setup |

## Known limitations

- No real payment, and rates come from the provider's sandbox, which can change between requests.
- The directory has no prices or photos, and OpenStreetMap coverage is thinner in small towns.
- On the free plan the server sleeps when idle, and demo accounts and bookings are lost on restart.
- Saved and recently viewed hotels are kept in the browser only, so they do not follow an account to another device.
- The first search for a city waits on the provider for a few seconds; the same search is cached for five minutes.
- Checked in desktop browsers at phone, tablet and desktop widths, and on a real phone. No automated cross-device test suite yet.

## Data and licences

Hotel content and rates are provided by LiteAPI (Nuitee). The lodging directory is © [OpenStreetMap contributors](https://www.openstreetmap.org/copyright), available under the Open Database Licence; see [`database/data/README.md`](database/data/README.md).

## Author

Built by [Zainul Arkaan](https://github.com/ZainulArkaanAlinsi).
