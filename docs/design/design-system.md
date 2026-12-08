# Design system: guest pages

Scope: guest-facing pages that use `frontend.inc.main`. Login, register and account pages share these tokens (`resources/css/app.css`). The admin dashboard keeps SB Admin 2 and is re-themed by `public/db/theme.css`, loaded last in `dashboard/layout/main.blade.php`.

## Direction
Calm resort, editorial layout: large photography, serif headings, generous spacing, flat surfaces.

## Source of truth
- Tokens and components: `resources/css/app.css`
- Behaviour (Bootstrap, header state, date limits, scroll reveal): `resources/js/app.js`
- Loaded through `resources/views/frontend/inc/links.blade.php` with `@vite`

## Tokens
- Color: ivory `#f6f1e7` (page), cream `#ece4d2`, sand `#ddd2ba` (borders), forest `#14291f` (primary),
  champagne `#c9ae80` (accent on dark), champagne ink `#6f5830` (accent text on light).
- Type: Cormorant Garamond for headings and prices, Manrope for body text and controls.
- Radius: see Mobile section tokens (`--radius`, `--radius-control`). No gradients on surfaces, only the hero and header scrims.

## Components
`.btn-primary`, `.btn-line`, `.btn-line-light`, `.btn-gold`, `.booking-bar`, `.room-tile`, `.panel`,
`.summary`, `.total`, `.split`, `.frame`, `.gallery-grid`, `.eyebrow`.

## Rules
- Bootstrap 5.3.3 comes from npm. Do not add CDN or `public/bs` copies to guest views.
- Prices: `Rp 650.000`. Dates: Indonesian locale. Copy: Indonesian.
- Keep the skip link, visible focus, labelled inputs, and `prefers-reduced-motion` support.
- Large photos: serve resized copies from `public/img/opt/`; keep originals.

## Not covered yet
The invoice page still carries its own inline styles.

## Mobile (below 992px)

- Bottom tab bar (`frontend/inc/tabbar.blade.php`): Beranda, Kamar, Pesanan, Akun.
- Radius: 1.125rem for surfaces, 0.875rem for fields, full pill for buttons.
- Facility and gallery rows swipe horizontally; room entries are single cards.
- Room detail keeps a fixed price + book bar above the tab bar.
- Touch targets at least 48px, 16px form text, safe-area insets.
- `public/manifest.webmanifest` lets phones add the site to the home screen.


## iOS-inspired layer

- Glass (blur + translucency) only on navigation: header, floating tab bar, bottom sheets. Content stays on solid surfaces.
- The tab bar shrinks to icons while scrolling down. Dialogs are bottom sheets below 992px.
- Below 992px headings use the system font in bold; the serif stays for the wordmark and desktop.
- Spring easing `--spring`; page cross-fade via `@view-transition`. Reduced motion and reduced transparency are honoured.

## Section identities

Every section has its own composition. Do not reuse one card pattern across them.

| Place | Pattern |
|---|---|
| Landing rooms | Horizontal poster rail |
| Facilities | Bento grid |
| Gallery | Large photo with thumbnail strip |
| Location | Map with floating place card |
| Contact page | Grouped list |
| Booking history | Ticket stubs |
| Search results | Compact rows |
| Room specs | Icon widgets |

## iPhone look

- System font and sentence case on all screens; the serif is only for the wordmark.
- Forms use inset grouped lists (`.ios-group` / `.ios-row`), switches and a guest stepper.
- The mobile menu is a light grouped list.
