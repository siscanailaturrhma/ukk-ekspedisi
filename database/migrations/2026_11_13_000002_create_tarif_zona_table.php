<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif_zona', function (Blueprint $table) {
            $table->unsignedTinyInteger('zona')->primary(); // 1, 2, 3
            $table->string('nama_zona', 50);
            $table->unsignedInteger('tarif_per_kg');
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_zona');
    }
};
