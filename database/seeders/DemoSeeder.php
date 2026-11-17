<?php

namespace Database\Seeders;

use App\Services\OngkirService;
use App\Services\ResiService;
use App\Services\TeleponService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    private const KODE_KURIR = 'KUR-02';
    private const TARGET_DIKIRIM = 20;

    /**
     * Menyiapkan satu kurir (KUR-02) dengan TEPAT 20 paket berstatus Dikirim.
     * Paket Dikirim milik KUR-02 dari data awal dihitung dulu; seeder hanya menambah selisihnya.
     * Aman dijalankan ulang: paket demo dikenali dari nomor telepon penerima, tidak digandakan.
     */
    public function run(ResiService $resi, OngkirService $ongkir, TeleponService $telepon): void
    {
        $kurirId = DB::table('kurir')->where('kode', self::KODE_KURIR)->value('id');
        $adminId = DB::table('users')->where('role', 'ADMIN')->orderBy('id')->value('id');

        if (!$kurirId || !$adminId) {
            $this->command->error('Kurir ' . self::KODE_KURIR . ' atau akun Admin belum ada. Jalankan impor data awal dan seeder akun dulu.');
            return;
        }

        $jalur = database_path('data/seed_paket_dikirim.csv');
        if (!is_file($jalur)) {
            $this->command->error("Berkas tidak ditemukan: {$jalur}");
            return;
        }

        $baris = $this->baca($jalur);
        $teleponDemo = array_map(fn ($b) => $telepon->normalisasi($b['telepon_penerima']), $baris);

        // Paket Dikirim milik kurir ini yang BUKAN paket demo (berasal dari data awal).
        $dasar = DB::table('paket')
            ->where('kurir_id', $kurirId)
            ->where('status', 'Dikirim')
            ->whereNotIn('telepon_penerima', $teleponDemo)
            ->count();

        if ($dasar > self::TARGET_DIKIRIM) {
            $this->command->warn("Kurir " . self::KODE_KURIR . " sudah membawa {$dasar} paket Dikirim dari data awal (lebih dari 20). Tidak ada yang ditambah.");
            return;
        }

        $dipakai = array_slice($baris, 0, self::TARGET_DIKIRIM - $dasar);
        $ditambah = 0;

        DB::transaction(function () use ($dipakai, $kurirId, $adminId, $resi, $ongkir, $telepon, &$ditambah) {
            $pengirimId = null;

            foreach ($dipakai as $b) {
                $tel = $telepon->normalisasi($b['telepon_penerima']);

                if (DB::table('paket')->where('telepon_penerima', $tel)->exists()) {
                    continue; // sudah pernah disiapkan
                }

                $pengirimId ??= $this->pengirimDemo();

                $zona = (int) $b['zona'];
                $layanan = strtoupper(trim($b['layanan']));
                $hitung = $ongkir->hitungUntukZona($zona, (float) $b['berat_kg'], $layanan);
                $sekarang = now();

                $paketId = DB::table('paket')->insertGetId([
                    'no_resi' => $resi->generate($sekarang),
                    'tanggal_masuk' => $sekarang->toDateString(),
                    'pelanggan_id' => $pengirimId,
                    'nama_penerima' => $b['penerima'],
                    'telepon_penerima' => $tel,
                    'alamat_penerima' => $b['alamat_penerima'] ?: null,
                    'kota_tujuan' => $b['kota_tujuan'],
                    'zona' => $zona,
                    'zona_manual' => false,
                    'berat_aktual' => (float) $b['berat_kg'],
                    'berat_ditagih' => $hitung['berat_ditagih'],
                    'perlu_verifikasi' => false,
                    'layanan' => $layanan,
                    'tarif_per_kg_snapshot' => $hitung['tarif_per_kg_snapshot'],
                    'ongkir' => $hitung['ongkir'],
                    'is_cod' => false,
                    'nilai_cod' => 0,
                    'biaya_cod' => 0,
                    'status' => 'Dikirim',
                    'jumlah_gagal' => 0,
                    'kurir_id' => $kurirId,
                    'created_by' => $adminId,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);

                DB::table('riwayat_status')->insert([
                    'paket_id' => $paketId,
                    'status_dari' => null,
                    'status_ke' => 'Dikirim',
                    'waktu' => $sekarang,
                    'pelaku_tipe' => 'ADMIN',
                    'pelaku_id' => $adminId,
                    'catatan' => 'Data demo (seeder)',
                ]);

                $ditambah++;
            }
        });

        $total = DB::table('paket')->where('kurir_id', $kurirId)->where('status', 'Dikirim')->count();
        $this->command->info("Seeder demo: {$ditambah} paket ditambahkan. " . self::KODE_KURIR . " kini membawa {$total} paket Dikirim.");
    }

    private function pengirimDemo(): int
    {
        $id = DB::table('pelanggan')->where('telepon', '081200000000')->value('id');

        return $id ?? DB::table('pelanggan')->insertGetId([
            'nama' => 'Toko Demo',
            'telepon' => '081200000000',
            'alamat' => 'Jl. Contoh Demo No. 1, Bandung',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function baca(string $jalur): array
    {
        $f = fopen($jalur, 'r');
        $judul = fgetcsv($f);
        $judul = array_map(fn ($j) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $j)), $judul);

        $baris = [];
        while (($r = fgetcsv($f)) !== false) {
            if ($r === [null]) {
                continue;
            }
            $r = array_slice(array_pad($r, count($judul), ''), 0, count($judul));
            $baris[] = array_combine($judul, array_map('trim', $r));
        }
        fclose($f);

        return $baris;
    }
}