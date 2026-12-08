# Booking Aja design system

Tokens and styles live in `resources/css/app.css`.

## Brand

- Name: Booking Aja. Wordmark: lowercase `booking` in ink, `aja` in accent.
- Mark: open door inside an arch on an accent square (`public/brand/mark.svg`, `resources/views/brand/logo.blade.php`).
- Voice: casual, plain Indonesian. State clearly what is simulated.

## Visual rules

- One typeface: Plus Jakarta Sans (400, 600, 700, 800).
- One accent: `--accent` (#c2410c). Ink, paper and hairlines carry everything else.
- Flat surfaces with 1px borders. No decorative gradients or stock photography; photos come from hotel data.
- iOS patterns: translucent header, floating tab bar, grouped list forms, segmented control, bottom sheet on phones, switch.
- Motion only for feedback (press, tab bar, page transition) and off under `prefers-reduced-motion`.

## Honesty rules

- Missing provider data shows "Tidak tersedia". Never invent contact details.
- Every booking and voucher screen says payment is simulated.
- Never ask for card or bank account numbers.

## Checked

Browser check on 390px and 1280px widths. Not checked: real iOS Safari, screen reader.
