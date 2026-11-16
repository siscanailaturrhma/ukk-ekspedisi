<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paket extends Model
{
    protected $table = 'paket';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'zona_manual' => 'boolean',
            'perlu_verifikasi' => 'boolean',
            'is_cod' => 'boolean',
        ];

    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
