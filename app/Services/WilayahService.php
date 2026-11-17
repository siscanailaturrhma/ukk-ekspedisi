<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WilayahService
{
    /**
     * Zona (1-3) dari kota tujuan, atau null bila:
     *  - layanan tidak tersedia (mati, timeout, URL salah),
     *  - API key ditolak (401) atau parameter salah (400),
     *  - kota tidak dikenal (respons 200 dengan "zona": null).
     * Null berarti Admin mengisi zona manual dan paket ditandai "zona manual".
     * Tidak pernah melempar error ke pemanggil, sehingga loket tetap bisa menerima paket.
     */
    public function zonaUntukKota(string $kota): ?int
    {
        $url = config('services.pusat_wilayah.url');
        $key = config('services.pusat_wilayah.key');
        $kota = trim($kota);

        if (!$url || !$key || $kota === '') {
            return null;
        }

        try {
            // Batas waktu dilonggarkan: koneksi/SSL ke layanan bisa lambat di jaringan tertentu.
            $res = Http::withHeaders(['X-API-Key' => $key])
                ->acceptJson()
                ->connectTimeout(10)
                ->timeout(15)
                ->get(rtrim($url, '/') . '/wilayah', ['kota' => $kota]);

            if (!$res->successful()) {
                Log::warning("Pusat Wilayah menjawab status {$res->status()}.");
                return null;
            }

            $zona = $res->json('zona');

            return is_numeric($zona) && in_array((int) $zona, [1, 2, 3], true) ? (int) $zona : null;
        } catch (Throwable $e) {
            Log::warning('Pusat Wilayah tidak tersedia: ' . $e->getMessage());
            return null;
        }
    }
}