<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan'; // nama tabel kita tunggal, bukan "pelanggans"

    protected $fillable = ['nama', 'telepon', 'alamat'];
}