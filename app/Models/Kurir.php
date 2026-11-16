<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Kurir extends Authenticatable
{
    protected $table = 'kurir';

    protected $fillable = ['kode', 'nama', 'telepon', 'password', 'wajib_gantik_password', 'aktif'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'wajib_ganti_password' => 'boolean',
            'aktif' => 'boolean',
        ];
    }
}
