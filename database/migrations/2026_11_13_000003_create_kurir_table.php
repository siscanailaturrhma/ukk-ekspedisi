<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurir', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique(); // KUR-01, KUR-02, ...
            $table->string('nama', 100);
            $table->string('telepon', 20);
            $table->string('password');
            $table->boolean('wajib_ganti_password')->default(true);
            $table->boolean('aktif')->default(true); // nonaktif, bukan dihapus: riwayat tetap ada
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurir');
    }
};
