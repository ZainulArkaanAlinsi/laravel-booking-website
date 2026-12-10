# Booking Aja design system

Tokens and styles live in `resources/css/app.css`.

## Brand

- Name: Booking Aja. Wordmark: lowercase `booking` in ink, `aja` in accent.
- Mark: open door inside an arch on an accent square (`public/brand/mark.svg`, `resources/views/brand/logo.blade.php`).
- Voice: casual, plain Indonesian. State clearly what is simulated.

## Visual rules

- One typeface: Plus Jakarta Sans (400, 600, 700, 800).
- One accent: `--accent` (#c2410c). Ink, paper and hairlines carry everything else.
- Home has a drawn hero landscape and illustrated destination tiles (`resources/views/art/scene.blade.php`). No stock photography; photos come from hotel data.
- Hotel cards are photo-first with the rating on the photo and the price at the bottom. Loading uses skeletons and the animated mark.
- iOS patterns: translucent header, floating tab bar, grouped list forms, segmented control, bottom sheet on phones, switch.
- Apple layer (Mix 4, Cupertino + Stripe/Wise clarity): large title that moves into the bar on scroll, 44px touch targets, tabular numbers for prices, an itemised bill with a sticky pay button at checkout, and a vertical status timeline on the voucher (`hotels/timeline.blade.php`).
- Dark mode follows the phone (`prefers-color-scheme`). Text and icons in the accent colour use `--tint`; fills keep `--accent`. Never hard-code light colours; use `--card`, `--paper`, `--fill`, `--line`.
- Motion: press feedback, tab bar, page transition, scroll reveal and the hero sun. All off or static under `prefers-reduced-motion`.

## Honesty rules

- Missing provider data shows "Tidak tersedia". Never invent contact details.
- Every booking and voucher screen says payment is simulated.
- Never ask for card or bank account numbers.

## Checked

Browser check on 390px and 1280px widths, light and dark. Not checked: real iOS Safari, screen reader.
