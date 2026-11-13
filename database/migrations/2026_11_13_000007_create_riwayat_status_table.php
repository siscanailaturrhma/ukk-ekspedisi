<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_id')->constrained('paket')->cascadeOnDelete();
            $table->string('status_dari', 20)->nullable(); // null = pencatatan awal
            $table->string('status_ke', 20);
            $table->timestamp('waktu')->useCurrent();
            $table->string('pelaku_tipe', 10);              // ADMIN | KURIR
            $table->unsignedBigInteger('pelaku_id')->nullable();
            $table->text('catatan')->nullable();
            $table->index(['paket_id', 'waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status');
    }
};
