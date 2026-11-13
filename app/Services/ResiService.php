<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ResiService
{
    /**
     * Buat nomor resi berformat PKE-YYMMDD-0001.
     *
     * Urutan diambil dari tabel resi_counter (satu baris per tanggal), sehingga
     * otomatis mulai dari 0001 lagi di hari berikutnya. Baris dikunci dengan
     * lockForUpdate() di dalam transaksi: dua admin yang menyimpan paket pada
     * saat bersamaan tidak akan mendapat nomor yang sama. UNIQUE pada
     * paket.no_resi adalah pengaman kedua di level database.
     */
    public function generate(?Carbon $tanggal = null): string
    {
        $tanggal = $tanggal ?? now();
        $tgl = $tanggal->toDateString();

        return DB::transaction(function () use ($tanggal, $tgl) {
            // Buat baris hari ini bila belum ada (diabaikan bila sudah ada).
            DB::table('resi_counter')->insertOrIgnore([
                'tanggal' => $tgl,
                'nomor_terakhir' => 0,
            ]);

            // Kunci baris itu sampai transaksi selesai.
            $nomorTerakhir = DB::table('resi_counter')
                ->where('tanggal', $tgl)
                ->lockForUpdate()
                ->value('nomor_terakhir');

            $berikutnya = $nomorTerakhir + 1;

            DB::table('resi_counter')
                ->where('tanggal', $tgl)
                ->update(['nomor_terakhir' => $berikutnya]);

            return sprintf('PKE-%s-%04d', $tanggal->format('ymd'), $berikutnya);
        });
    }
}
