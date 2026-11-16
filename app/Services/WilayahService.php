<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WilayahService
{

    public function zonaUntukKota(string $kota): ?int
    {
        $url = config('services.pusat_wilayah.url');
        $key = config('services.pusat_wilayah.key');
        $kota = trim($kota);

        if (!$url || !$key || $kota === '') {
            return null;
        }

        try {
            $res = Http::withHeaders(['X-API-Key' => $key])
                ->acceptJson()
                ->connectTimeout(3)
                ->timeout(5)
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