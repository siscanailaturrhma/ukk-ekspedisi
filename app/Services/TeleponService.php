<?php

namespace App\Services;

use InvalidArgumentException;

class TeleponService
{
    public const MIN_DIGIT = 10;
    public const MAX_DIGIT = 13;

    /**
     * Rapikan nomor telepon ke format lokal (0812...). Melempar
     * InvalidArgumentException dengan pesan yang jelas bila nomor tidak valid.
     */
    public function normalisasi(?string $input): string
    {
        $input = trim((string) $input);

        if ($input === '') {
            throw new InvalidArgumentException('Nomor telepon wajib diisi.');
        }
        if (preg_match('/[A-Za-z]/', $input)) {
            throw new InvalidArgumentException('Nomor telepon tidak boleh mengandung huruf.');
        }

        $bersih = preg_replace('/[\s\-\.\(\)]/', '', $input);

        if (!preg_match('/^\+?\d+$/', $bersih)) {
            throw new InvalidArgumentException('Nomor telepon hanya boleh berisi angka (boleh diawali +).');
        }

        $digit = ltrim($bersih, '+');

        // Syarat dari soal: kurang dari 10 digit ditolak (dihitung dari angka yang diinput).
        if (strlen($digit) < self::MIN_DIGIT) {
            throw new InvalidArgumentException('Nomor telepon minimal ' . self::MIN_DIGIT . ' digit.');
        }

        if (str_starts_with($digit, '62')) {
            $lokal = '0' . substr($digit, 2);
        } elseif (str_starts_with($digit, '0')) {
            $lokal = $digit;
        } elseif (str_starts_with($digit, '8')) {
            $lokal = '0' . $digit;
        } else {
            throw new InvalidArgumentException('Nomor telepon harus diawali 0, 62, atau +62.');
        }

        if (strlen($lokal) < self::MIN_DIGIT) {
            throw new InvalidArgumentException('Nomor telepon minimal ' . self::MIN_DIGIT . ' digit.');
        }
        if (strlen($lokal) > self::MAX_DIGIT) {
            throw new InvalidArgumentException('Nomor telepon maksimal ' . self::MAX_DIGIT . ' digit.');
        }

        return $lokal;
    }

    public function valid(?string $input): bool
    {
        try {
            $this->normalisasi($input);
            return true;
        } catch (InvalidArgumentException) {
            return false;
        }
    }

    /**
     * Samarkan nomor untuk halaman cek resi publik: 7 karakter pertama tampil,
     * sisanya diganti *. Dipanggil di server.
     */
    public function samarkan(string $nomor): string
    {
        $panjang = strlen($nomor);

        if ($panjang <= 7) {
            return str_repeat('*', $panjang);
        }

        return substr($nomor, 0, 7) . str_repeat('*', $panjang - 7);
    }
}