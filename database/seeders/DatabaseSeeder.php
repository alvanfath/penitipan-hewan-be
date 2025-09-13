<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('hewan')->insert([
            ['jenis_hewan' => 'Anjing', 'created_at' => now(), 'updated_at' => now()],
            ['jenis_hewan' => 'Kucing', 'created_at' => now(), 'updated_at' => now()],
            ['jenis_hewan' => 'Kelinci', 'created_at' => now(), 'updated_at' => now()],
            ['jenis_hewan' => 'Reptil', 'created_at' => now(), 'updated_at' => now()],
            ['jenis_hewan' => 'Lainnya', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
