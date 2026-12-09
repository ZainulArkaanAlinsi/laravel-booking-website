<?php

/*
 | Brand settings. This is a portfolio concept: hotel data comes from the provider,
 | payment is always simulated.
 */
return [
    'name' => 'Booking Aja',

    'tagline' => 'Nginep di mana aja, pesan di Booking Aja.',

    // Well-known nicknames shown on destination cards.
    'nicknames' => [
        'Bali' => 'Pulau Dewata', 'Jakarta' => 'Kota Metropolitan', 'Bandung' => 'Paris van Java',
        'Yogyakarta' => 'Kota Pelajar', 'Surabaya' => 'Kota Pahlawan', 'Lombok' => 'Pulau Seribu Masjid',
        'Bogor' => 'Kota Hujan', 'Malang' => 'Kota Apel', 'Semarang' => 'Kota Lumpia',
        'Medan' => 'Parijs van Sumatra', 'Makassar' => 'Kota Daeng', 'Labuan Bajo' => 'Gerbang Komodo',
    ],

    // Simulated payment choices. No card or account numbers are ever collected.
    'payment_methods' => [
        'va' => ['Virtual account', 'bank'],
        'qris' => ['QRIS', 'qr-code'],
        'ewallet' => ['Dompet digital', 'wallet2'],
        'card' => ['Kartu', 'credit-card'],
    ],
];
