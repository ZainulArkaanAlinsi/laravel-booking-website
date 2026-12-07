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
- Radius: 2px. No gradients on surfaces, only the hero and header scrims.

## Components
`.btn-primary`, `.btn-line`, `.btn-line-light`, `.btn-gold`, `.booking-bar`, `.room-tile`, `.panel`,
`.summary`, `.total`, `.split`, `.frame`, `.gallery-grid`, `.eyebrow`.

## Rules
- Bootstrap 5.3.3 comes from npm. Do not add CDN or `public/bs` copies to guest views.
- Prices: `Rp 650.000`. Dates: Indonesian locale. Copy: Indonesian.
- Keep the skip link, visible focus, labelled inputs, and `prefers-reduced-motion` support.
- Large photos: serve resized copies from `public/img/opt/`; keep originals.

## Not covered yet
About, contact, facilities, account, history, and invoice pages still carry their own inline styles.
