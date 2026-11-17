<?php

namespace App\Console\Commands;

use App\Services\OngkirService;
use App\Services\TeleponService;
use App\Services\WilayahService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use RuntimeException;

class ImporDataAwal extends Command
{
    protected $signature = 'impor:data-awal {--folder=database/data : Folder berisi berkas CSV}';
    protected $description = 'Impor data awal klien: tarif zona, kurir, pelanggan, dan paket historis dari CSV';

    // Password sementara akun kurir data awal (wajib diganti saat login pertama). Tulis di README.
    private const PASSWORD_SEMENTARA = 'Kurir#2026';

    private const STATUS_VALID = ['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'];

    // Dipakai HANYA bila Pusat Wilayah tidak tersedia / tidak mengenali kota.
    // Paket seperti itu ditandai "zona manual". Kota lain dianggap Zona 3.
    private const ZONA_CADANGAN = [
        'bandung' => 1, 'soreang' => 1, 'cimahi' => 1,
        'bogor' => 2, 'bekasi' => 2, 'cirebon' => 2, 'garut' => 2, 'sukabumi' => 2, 'tasikmalaya' => 2,
    ];

    private array $cacheZona = [];

    public function handle(TeleponService $telepon, WilayahService $wilayah, OngkirService $ongkir): int
    {
        $folder = base_path($this->option('folder'));

        $adminId = DB::table('users')->where('role', 'ADMIN')->orderBy('id')->value('id');
        if (!$adminId) {
            $this->error('Akun Admin belum ada. Jalankan seeder akun staf terlebih dahulu.');
            return self::FAILURE;
        }

        try {
            // Satu transaksi: bila ada yang gagal, seluruh impor dibatalkan.
            DB::transaction(function () use ($folder, $adminId, $telepon, $wilayah, $ongkir) {
                $this->imporTarif($folder);
                $this->imporKurir($folder, $telepon);
                $this->imporPelanggan($folder, $telepon);
                $this->imporPaket($folder, $adminId, $telepon, $wilayah, $ongkir);
            });
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $this->info('Impor selesai.');
        return self::SUCCESS;
    }

    private function imporTarif(string $folder): void
    {
        $baru = 0; $ada = 0;

        foreach ($this->baca($folder . '/master_zona_tarif.csv') as $b) {
            // Tarif yang sudah ada tidak ditimpa (bisa jadi sudah diubah Manajer).
            if (DB::table('tarif_zona')->where('zona', (int) $b['zona'])->exists()) {
                $ada++;
                continue;
            }

            DB::table('tarif_zona')->insert([
                'zona' => (int) $b['zona'],
                'nama_zona' => $b['nama_zona'],
                'tarif_per_kg' => (int) $b['tarif_per_kg'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $baru++;
        }

        $this->line("Tarif zona: {$baru} baru, {$ada} sudah ada (tidak ditimpa).");
    }

    private function imporKurir(string $folder, TeleponService $telepon): void
    {
        $baru = 0; $ada = 0; $lewat = 0;

        foreach ($this->baca($folder . '/kurir.csv') as $i => $b) {
            try {
                $tel = $telepon->normalisasi($b['telepon']);
            } catch (InvalidArgumentException $e) {
                $this->warn('kurir.csv baris ' . ($i + 2) . " dilewati: {$e->getMessage()}");
                $lewat++;
                continue;
            }

            if (DB::table('kurir')->where('kode', $b['kode'])->exists()) {
                $ada++;
                continue;
            }

            DB::table('kurir')->insert([
                'kode' => $b['kode'],
                'nama' => $this->rapikanNama($b['nama']),
                'telepon' => $tel,
                'password' => Hash::make(self::PASSWORD_SEMENTARA),
                'wajib_ganti_password' => true,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $baru++;
        }

        $this->line("Kurir      : {$baru} baru, {$ada} sudah ada, {$lewat} dilewati.");
    }

    private function imporPelanggan(string $folder, TeleponService $telepon): void
    {
        $baru = 0; $ada = 0; $lewat = 0;

        foreach ($this->baca($folder . '/pelanggan.csv') as $i => $b) {
            try {
                $tel = $telepon->normalisasi($b['telepon']);
            } catch (InvalidArgumentException $e) {
                $this->warn('pelanggan.csv baris ' . ($i + 2) . " dilewati: {$e->getMessage()}");
                $lewat++;
                continue;
            }

            $nama = $this->rapikanNama($b['nama']);

            if (DB::table('pelanggan')->where('telepon', $tel)->where('nama', $nama)->exists()) {
                $ada++;
                continue;
            }

            // Tabel pelanggan tidak punya kolom kota, jadi kota digabung ke alamat.
            $alamat = $b['alamat'] !== '' ? $b['alamat'] . ', ' . $b['kota'] : $b['kota'];

            DB::table('pelanggan')->insert([
                'nama' => $nama,
                'telepon' => $tel,
                'alamat' => $alamat,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $baru++;
        }

        $this->line("Pelanggan  : {$baru} baru, {$ada} sudah ada, {$lewat} dilewati.");
    }

    private function imporPaket(
        string $folder,
        int $adminId,
        TeleponService $telepon,
        WilayahService $wilayah,
        OngkirService $ongkir
    ): void {
        $pelangganId = [];
        foreach (DB::table('pelanggan')->orderBy('id')->get(['id', 'nama']) as $p) {
            $pelangganId[mb_strtolower($p->nama)] ??= $p->id;
        }
        $kurirId = DB::table('kurir')->pluck('id', 'kode')->all();

        $dilihat = [];
        $urutanTertinggi = [];
        $masuk = 0; $ganda = 0; $ada = 0; $lewat = 0; $verifikasi = 0; $disetor = 0; $zonaManual = 0;

        foreach ($this->baca($folder . '/paket_historis.csv') as $i => $b) {
            $resi = strtoupper($b['no_resi']);

            // Resi yang tercatat dua kali menjadi satu.
            if (isset($dilihat[$resi])) {
                $ganda++;
                continue;
            }
            $dilihat[$resi] = true;

            // Catat urutan resi tertinggi per tanggal (untuk resi_counter).
            $tgl = $b['tanggal_terima'];
            $urutanTertinggi[$tgl] = max($urutanTertinggi[$tgl] ?? 0, (int) substr($resi, -4));

            if (DB::table('paket')->where('no_resi', $resi)->exists()) {
                $ada++;
                continue;
            }

            $baris = $i + 2;
            $status = trim($b['status']);
            $layanan = strtoupper(trim($b['layanan']));
            $pid = $pelangganId[mb_strtolower($b['pengirim'])] ?? null;
            $kid = $b['kode_kurir'] !== '' ? ($kurirId[$b['kode_kurir']] ?? null) : null;

            try {
                $telPenerima = $telepon->normalisasi($b['telepon_penerima']);
            } catch (InvalidArgumentException $e) {
                $this->warn("paket_historis.csv baris {$baris} ({$resi}) dilewati: {$e->getMessage()}");
                $lewat++;
                continue;
            }

            if (!$pid || !in_array($status, self::STATUS_VALID, true)
                || !in_array($layanan, ['REGULER', 'EXPRESS'], true)
                || ($status === 'Dikirim' && !$kid)) {
                $this->warn("paket_historis.csv baris {$baris} ({$resi}) dilewati: pengirim, status, layanan, atau kurir tidak valid.");
                $lewat++;
                continue;
            }

            // Berat kosong: ditagih 1 kg (aturan minimum) dan ditandai perlu verifikasi.
            $berat = $b['berat_kg'] === '' ? null : (float) str_replace(',', '.', $b['berat_kg']);
            if ($berat !== null && $berat <= 0) {
                $berat = null;
            }

            [$zona, $manual] = $this->zonaKota(trim($b['kota_tujuan']), $wilayah);
            $hitung = $ongkir->hitungUntukZona($zona, $berat, $layanan);

            $nilaiCod = max(0, (int) $b['nilai_cod']);
            $isCod = $nilaiCod > 0;
            $waktu = Carbon::parse($tgl)->setTime(8, 0);

            $paketId = DB::table('paket')->insertGetId([
                'no_resi' => $resi,
                'tanggal_masuk' => $tgl,
                'pelanggan_id' => $pid,
                'nama_penerima' => $this->rapikanNama($b['penerima']),
                'telepon_penerima' => $telPenerima,
                'alamat_penerima' => null,
                'kota_tujuan' => trim($b['kota_tujuan']),
                'zona' => $zona,
                'zona_manual' => $manual,
                'berat_aktual' => $berat,
                'berat_ditagih' => $hitung['berat_ditagih'],
                'perlu_verifikasi' => $berat === null,
                'layanan' => $layanan,
                'tarif_per_kg_snapshot' => $hitung['tarif_per_kg_snapshot'],
                'ongkir' => $hitung['ongkir'],
                'is_cod' => $isCod,
                'nilai_cod' => $nilaiCod,
                'biaya_cod' => $ongkir->biayaCod($nilaiCod),
                'status' => $status,
                'jumlah_gagal' => 0,
                'kurir_id' => $kid,
                'created_by' => $adminId,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);

            DB::table('riwayat_status')->insert([
                'paket_id' => $paketId,
                'status_dari' => null,
                'status_ke' => $status,
                'waktu' => $waktu,
                'pelaku_tipe' => 'ADMIN',
                'pelaku_id' => $adminId,
                'catatan' => 'Data awal (impor CSV)',
            ]);

            // Paket historis COD yang Terkirim dianggap sudah disetor (aturan klien).
            if ($status === 'Terkirim' && $isCod) {
                DB::table('setoran_cod')->insert([
                    'paket_id' => $paketId,
                    'jumlah' => $nilaiCod,
                    'waktu' => $waktu,
                    'dicatat_oleh' => $adminId,
                ]);
                $disetor++;
            }

            $masuk++;
            if ($berat === null) $verifikasi++;
            if ($manual) $zonaManual++;
        }

        // Nomor resi baru di tanggal yang sama tidak boleh bentrok dengan resi hasil impor.
        foreach ($urutanTertinggi as $tgl => $nomor) {
            DB::table('resi_counter')->insertOrIgnore(['tanggal' => $tgl, 'nomor_terakhir' => 0]);
            DB::table('resi_counter')->where('tanggal', $tgl)->where('nomor_terakhir', '<', $nomor)
                ->update(['nomor_terakhir' => $nomor]);
        }

        $this->line("Paket      : {$masuk} baru, {$ganda} resi ganda digabung, {$ada} sudah ada, {$lewat} dilewati.");
        $this->line("             {$verifikasi} perlu verifikasi (tanpa berat), {$disetor} COD Terkirim dicatat sudah disetor, {$zonaManual} zona manual.");
    }

    /** Zona dari Pusat Wilayah; bila tidak tersedia/tidak dikenal, pakai zona cadangan dan tandai manual. */
    private function zonaKota(string $kota, WilayahService $wilayah): array
    {
        $kunci = mb_strtolower($kota);

        if (!isset($this->cacheZona[$kunci])) {
            $zona = $wilayah->zonaUntukKota($kota);
            $this->cacheZona[$kunci] = $zona !== null
                ? [$zona, false]
                : [self::ZONA_CADANGAN[$kunci] ?? 3, true];
        }

        return $this->cacheZona[$kunci];
    }

    private function rapikanNama(string $nama): string
    {
        $nama = trim(preg_replace('/\s+/', ' ', $nama));

        return mb_convert_case(mb_strtolower($nama), MB_CASE_TITLE, 'UTF-8');
    }

    private function baca(string $jalur): array
    {
        if (!is_file($jalur)) {
            throw new RuntimeException("Berkas tidak ditemukan: {$jalur}");
        }

        $f = fopen($jalur, 'r');
        $judul = fgetcsv($f);
        $judul = array_map(fn ($j) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $j)), $judul);

        $baris = [];
        while (($r = fgetcsv($f)) !== false) {
            if ($r === [null]) {
                continue; // baris kosong
            }
            $r = array_slice(array_pad($r, count($judul), ''), 0, count($judul));
            $baris[] = array_combine($judul, array_map('trim', $r));
        }
        fclose($f);

        return $baris;
    }
}