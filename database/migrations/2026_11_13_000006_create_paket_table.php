<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
            $table->string('no_resi', 20)->unique(); // PKE-YYMMDD-0001
            $table->date('tanggal_masuk')->index();

            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->string('nama_penerima', 100);
            $table->string('telepon_penerima', 20);
            $table->string('alamat_penerima')->nullable();
            $table->string('kota_tujuan', 100);

            $table->unsignedTinyInteger('zona');
            $table->boolean('zona_manual')->default(false);
            $table->foreign('zona')->references('zona')->on('tarif_zona');

            $table->decimal('berat_aktual', 8, 2)->nullable(); // null = data historis tanpa berat
            $table->unsignedInteger('berat_ditagih');           // dibulatkan ke atas, min 1 kg
            $table->boolean('perlu_verifikasi')->default(false);
            $table->string('layanan', 10)->default('REGULER');  // REGULER | EXPRESS

            // Snapshot harga saat paket diinput: tidak berubah walau tarif diubah
            $table->unsignedInteger('tarif_per_kg_snapshot');
            $table->unsignedInteger('ongkir');

            $table->boolean('is_cod')->default(false);
            $table->unsignedInteger('nilai_cod')->default(0);
            $table->unsignedInteger('biaya_cod')->default(0);

            $table->string('status', 20)->default('Diterima')->index();
            $table->unsignedTinyInteger('jumlah_gagal')->default(0);
            $table->foreignId('kurir_id')->nullable()->constrained('kurir')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Constraint di level database (MySQL 8 / MariaDB 10.2+)
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE paket ADD CONSTRAINT chk_paket_status CHECK (status IN ('Diterima','Transit','Dikirim','Terkirim','Gagal Kirim','Retur'))");
            DB::statement("ALTER TABLE paket ADD CONSTRAINT chk_paket_layanan CHECK (layanan IN ('REGULER','EXPRESS'))");
            DB::statement("ALTER TABLE paket ADD CONSTRAINT chk_paket_gagal CHECK (jumlah_gagal BETWEEN 0 AND 2)");
            DB::statement("ALTER TABLE paket ADD CONSTRAINT chk_paket_dikirim_kurir CHECK (status <> 'Dikirim' OR kurir_id IS NOT NULL)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
