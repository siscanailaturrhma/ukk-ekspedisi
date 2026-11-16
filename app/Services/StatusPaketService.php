<?php

namespace App\Services;

use App\Models\Kurir;
use App\Models\Paket;
use DomainException;
use Illuminate\Support\Facades\DB;

class StatusPaketService
{
    public const MAKS_PAKET_DIKIRIM = 20; 
    public const MAKS_GAGAL = 2;

    private const ALUR = [
        'Diterima'    => ['Transit'],
        'Transit'     => ['Dikirim'],
        'Dikirim'     => ['Terkirim', 'Gagal Kirim'],
        'Gagal Kirim' => ['Dikirim', 'Retur'],
        'Terkirim'    => [],
        'Retur'       => [],
    ];

    public function keTransit(int $paketId, int $adminId): Paket
    {
        return DB::transaction(function () use ($paketId, $adminId) {
            $paket = $this->kunci($paketId);
            return $this->ubah($paket, 'Transit', 'ADMIN', $adminId, 'Paket diteruskan ke transit');
        });
    }

    public function tugaskan(int $paketId, int $kurirId, int $adminId): Paket
    {
        return DB::transaction(function () use ($paketId, $kurirId, $adminId) {
            $kurir = Kurir::whereKey($kurirId)->lockForUpdate()->first();

            if (!$kurir) {
                throw new DomainException('Kurir tidak ditemukan.');
            }
            if (!$kurir->aktif) {
                throw new DomainException("Kurir {$kurir->kode} nonaktif dan tidak bisa ditugaskan.");
            }

            $paket = $this->kunci($paketId);
            $this->periksaAlur($paket, 'Dikirim'); 

            $dibawa = Paket::where('kurir_id', $kurir->id)->where('status', 'Dikirim')->count();
            if ($dibawa >= self::MAKS_PAKET_DIKIRIM) {
                throw new DomainException(
                    "Kurir {$kurir->kode} sudah membawa " . self::MAKS_PAKET_DIKIRIM . ' paket berstatus Dikirim. Penugasan ditolak.'
                );
            }

            $ulang = $paket->status === 'Gagal Kirim';

            return $this->ubah(
                $paket, 'Dikirim', 'ADMIN', $adminId,
                $ulang ? "Dikirim ulang ke {$kurir->kode}" : "Ditugaskan ke {$kurir->kode}",
                ['kurir_id' => $kurir->id]
            );
        });
    }

    public function selesaikan(int $paketId, int $kurirId, ?string $catatan = null): Paket
    {
        return DB::transaction(function () use ($paketId, $kurirId, $catatan) {
            $paket = $this->kunci($paketId);
            $this->pastikanMilik($paket, $kurirId);
            return $this->ubah($paket, 'Terkirim', 'KURIR', $kurirId, $catatan ?: 'Paket diterima penerima');
        });
    }

    public function gagalkan(int $paketId, int $kurirId, ?string $catatan): Paket
    {
        $catatan = trim((string) $catatan);
        if ($catatan === '') {
            throw new DomainException('Catatan wajib diisi untuk Gagal Kirim.');
        }

        return DB::transaction(function () use ($paketId, $kurirId, $catatan) {
            $paket = $this->kunci($paketId);
            $this->pastikanMilik($paket, $kurirId);
            return $this->ubah($paket, 'Gagal Kirim', 'KURIR', $kurirId, $catatan, [
                'jumlah_gagal' => $paket->jumlah_gagal + 1,
            ]);
        });
    }

    public function retur(int $paketId, int $adminId, ?string $catatan = null): Paket
    {
        return DB::transaction(function () use ($paketId, $adminId, $catatan) {
            $paket = $this->kunci($paketId);
            return $this->ubah($paket, 'Retur', 'ADMIN', $adminId, $catatan ?: 'Paket dikembalikan ke pengirim');
        });
    }


    private function kunci(int $id): Paket
    {
        return Paket::whereKey($id)->lockForUpdate()->firstOrFail();
    }

    private function pastikanMilik(Paket $paket, int $kurirId): void
    {
        if ((int) $paket->kurir_id !== $kurirId) {
            throw new DomainException('Paket ini bukan milik Anda.');
        }
    }

    private function periksaAlur(Paket $paket, string $ke): void
    {
        if (!in_array($ke, self::ALUR[$paket->status] ?? [], true)) {
            if (in_array($paket->status, ['Terkirim', 'Retur'], true)) {
                throw new DomainException("Paket berstatus {$paket->status} bersifat final dan tidak bisa diubah.");
            }
            throw new DomainException("Status tidak boleh loncat: {$paket->status} tidak bisa langsung menjadi {$ke}.");
        }

        if ($paket->status === 'Gagal Kirim') {
            if ($ke === 'Dikirim' && $paket->jumlah_gagal >= self::MAKS_GAGAL) {
                throw new DomainException('Paket sudah gagal dikirim 2 kali dan tidak boleh dikirim ulang. Status berikutnya hanya Retur.');
            }
            if ($ke === 'Retur' && $paket->jumlah_gagal < self::MAKS_GAGAL) {
                throw new DomainException('Paket baru bisa diubah ke Retur setelah gagal dikirim 2 kali.');
            }
        }
    }

    private function ubah(Paket $paket, string $ke, string $pelakuTipe, int $pelakuId, ?string $catatan, array $tambahan = []): Paket
    {
        $this->periksaAlur($paket, $ke);

        $dari = $paket->status;
        $paket->update(['status' => $ke] + $tambahan);

        DB::table('riwayat_status')->insert([
            'paket_id' => $paket->id,
            'status_dari' => $dari,
            'status_ke' => $ke,
            'waktu' => now(),
            'pelaku_tipe' => $pelakuTipe,
            'pelaku_id' => $pelakuId,
            'catatan' => $catatan,
        ]);

        return $paket;
    }
}