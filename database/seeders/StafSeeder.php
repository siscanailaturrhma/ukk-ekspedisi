<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StafSeeder extends Seeder
{
    public function run(): void
    {
        // updateOrCreate: dijalankan ulang tidak menggandakan akun.
        User::updateOrCreate(
            ['email' => 'admin@priangankilat.test'],
            ['name' => 'Admin', 'password' => 'admin12345', 'role' => 'ADMIN']
        );

        User::updateOrCreate(
            ['email' => 'manajer@priangankilat.test'],
            ['name' => 'Manajer', 'password' => 'manajer12345', 'role' => 'MANAJER']
        );
    }
}