<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setoran_cod', function (Blueprint $table) {
            $table->id();
            // unique: satu paket tidak bisa dicatat sudah disetor dua kali
            $table->foreignId('paket_id')->unique()->constrained('paket')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->timestamp('waktu')->useCurrent();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setoran_cod');
    }
};
