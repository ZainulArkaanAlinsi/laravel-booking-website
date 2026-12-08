<?php

/*
 * Public details of the hotel. Placeholder values: replace them with the real
 * ones here and every page follows.
 */
return [
    'name' => 'Booking-Aj',
    'area' => 'Sentul, Bogor',
    'address' => 'Sentul, Bogor, Indonesia',
    'phone' => '+62 812-3456-7890',
    'email' => 'info@idnschool.sch.id',
    'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.729472588433!2d106.92765581426374!3d-6.586679295238573!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69b9df518b588d%3A0x2e3c9705698fa0fd!2sIDN%20Boarding%20School%20Sentul!5e0!3m2!1sid!2sid!4v1680000000000',

    // Single list used by the landing page and /facilities. 'img' is a file in public/frontend/img/fasilitas,
    // 'icon' a Bootstrap Icons name. Entries 2 and 4 show the icon instead of the photo.
    'facilities' => [
        ['img' => '1.jpg', 'icon' => 'water', 'name' => 'Kolam renang', 'text' => 'Luas, bersih, dengan kedalaman untuk semua umur.'],
        ['img' => '2.jpg', 'icon' => 'wifi', 'name' => 'Wifi gratis', 'text' => 'Koneksi berkecepatan tinggi.'],
        ['img' => '3.jpg', 'icon' => 'cup-hot', 'name' => 'Sarapan', 'text' => 'Gratis, dengan pilihan beberapa menu.'],
        ['img' => '4.jpg', 'icon' => 'droplet-half', 'name' => 'Air hangat', 'text' => 'Tersedia untuk tamu.'],
        ['img' => '5.jpg', 'icon' => 'egg-fried', 'name' => 'Makan siang', 'text' => 'Gratis, dengan pilihan beberapa menu.'],
        ['img' => 'ball.jpg', 'icon' => '8-circle', 'name' => 'Biliar', 'text' => 'Meja 8-ball untuk waktu santai.'],
    ],
];
