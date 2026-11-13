<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OngkirService
{
    public const LAYANAN_REGULER = 'REGULER';
    public const LAYANAN_EXPRESS = 'EXPRESS';

    /**
     * Hitung ongkir dari tarif per kg yang sudah diketahui (tanpa akses database).
     *
     * Aturan: berat dibulatkan ke atas per kg, minimum 1 kg; Express = +50%.
     * Hasilnya dipakai sebagai snapshot yang disimpan di tabel paket.
     */
    public function hitung(?float $berat, int $tarifPerKg, string $layanan): array
    {
        if (!in_array($layanan, [self::LAYANAN_REGULER, self::LAYANAN_EXPRESS], true)) {
            throw new InvalidArgumentException("Layanan tidak dikenal: {$layanan}");
        }
        if ($berat !== null && $berat <= 0) {
            throw new InvalidArgumentException('Berat harus lebih dari 0.');
        }

        $beratDitagih = $this->beratDitagih($berat);
        $ongkir = $beratDitagih * $tarifPerKg;

        if ($layanan === self::LAYANAN_EXPRESS) {
            $ongkir = (int) round($ongkir * 1.5); // +50%, dibulatkan ke rupiah terdekat
        }

        return [
            'berat_ditagih'         => $beratDitagih,
            'tarif_per_kg_snapshot' => $tarifPerKg,
            'ongkir'                => $ongkir,
        ];
    }

    /**
     * Sama seperti hitung(), tetapi tarif per kg diambil dari tabel tarif_zona
     * berdasarkan zona saat ini.
     */
    public function hitungUntukZona(int $zona, ?float $berat, string $layanan): array
    {
        $tarif = DB::table('tarif_zona')->where('zona', $zona)->value('tarif_per_kg');

        if ($tarif === null) {
            throw new InvalidArgumentException("Zona {$zona} tidak ditemukan.");
        }

        return $this->hitung($berat, (int) $tarif, $layanan);
    }

    /** Berat dibulatkan ke atas, minimum 1 kg. Berat kosong (data historis) dianggap 1 kg. */
    public function beratDitagih(?float $berat): int
    {
        if ($berat === null) {
            return 1;
        }

        // round(…, 2) dulu supaya error pecahan desimal tidak menaikkan berat
        // (mis. 2.0000000001 menjadi 3 kg).
        return max(1, (int) ceil(round($berat, 2)));
    }

    /** Biaya COD: 2% dari nilai COD, minimum Rp2.000. Dibayar pengirim di loket. */
    public function biayaCod(int $nilaiCod): int
    {
        if ($nilaiCod <= 0) {
            return 0;
        }

        return max(2000, (int) round($nilaiCod * 0.02));
    }
}
