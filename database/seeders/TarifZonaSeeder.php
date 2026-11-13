<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifZonaSeeder extends Seeder
{
    public function run(): void
    {
        // insertOrIgnore: kalau seeder dijalankan ulang, tarif yang sudah
        // diubah Manajer tidak tertimpa.
        DB::table('tarif_zona')->insertOrIgnore([
            ['zona' => 1, 'nama_zona' => 'Bandung Raya',       'tarif_per_kg' => 8000,  'created_at' => now(), 'updated_at' => now()],
            ['zona' => 2, 'nama_zona' => 'Jawa Barat lainnya', 'tarif_per_kg' => 12000, 'created_at' => now(), 'updated_at' => now()],
            ['zona' => 3, 'nama_zona' => 'Luar Jawa Barat',    'tarif_per_kg' => 20000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}