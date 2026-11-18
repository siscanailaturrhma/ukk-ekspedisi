<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Kurir extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'kurir';

    protected $fillable = ['kode', 'nama', 'telepon', 'password', 'wajib_ganti_password', 'aktif'];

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