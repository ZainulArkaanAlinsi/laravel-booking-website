<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Demo accounts for local use only. Do not seed a public server.
        $this->call(UserSeeder::class);
    }
}
