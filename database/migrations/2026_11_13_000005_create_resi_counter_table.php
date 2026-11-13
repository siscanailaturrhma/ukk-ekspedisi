<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Satu baris per tanggal. Nomor urut resi diambil dari sini di dalam transaksi
// (lockForUpdate), sehingga reset harian dan tidak ada nomor ganda.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resi_counter', function (Blueprint $table) {
            $table->date('tanggal')->primary();
            $table->unsignedInteger('nomor_terakhir')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resi_counter');
    }
};
