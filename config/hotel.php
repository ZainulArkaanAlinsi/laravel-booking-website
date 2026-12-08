<?php

/*
 | Brand settings. This is a portfolio concept: hotel data comes from the provider,
 | payment is always simulated.
 */
return [
    'name' => 'Booking Aja',

    // Simulated payment choices. No card or account numbers are ever collected.
    'payment_methods' => [
        'va' => ['Virtual account', 'bank'],
        'qris' => ['QRIS', 'qr-code'],
        'ewallet' => ['Dompet digital', 'wallet2'],
        'card' => ['Kartu', 'credit-card'],
    ],
];
