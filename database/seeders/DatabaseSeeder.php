<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            OpdSeeder::class,
            UserSeeder::class,
            LiburNasional2026Seeder::class,
            KontenSeeder::class,
        ]);
    }
}
