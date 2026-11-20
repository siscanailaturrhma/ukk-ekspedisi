<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Services\TeleponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ImporController extends Controller
{
    public function index()
    {
        return view('impor.index');
    }

    // Unduh contoh file CSV.
    public function template()
    {
        return response()->streamDownload(function () {
            echo "nama,telepon,alamat\n";
            echo "Toko Maju Jaya,081234567801,Jl. Asia Afrika 8 Bandung\n";
            echo "Warung Sari,082134567802,\n";
        }, 'template-pelanggan.csv', ['Content-Type' => 'text/csv']);
    }

    public function store(Request $r, TeleponService $tel)
    {
        $r->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ], [
            'file.required' => 'Pilih file CSV terlebih dahulu.',
            'file.mimes' => 'File harus berformat CSV.',
            'file.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $isi = file_get_contents($r->file('file')->getRealPath());
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $isi); // buang BOM dari Excel
        if (! mb_check_encoding($isi, 'UTF-8')) {
            $isi = mb_convert_encoding($isi, 'UTF-8', 'Windows-1252');
        }

        $lines = preg_split('/\R/', $isi);

        if (count($lines) > 1001) {
            return back()->withErrors(['file' => 'Maksimal 1000 baris data per file.']);
        }

        // Excel Indonesia sering memakai titik koma sebagai pemisah.
        $delim = substr_count($lines[0] ?? '', ';') > substr_count($lines[0] ?? '', ',') ? ';' : ',';
        $header = array_map(fn ($h) => Str::lower(trim($h)), str_getcsv($lines[0] ?? '', $delim));
        $iNama = array_search('nama', $header);
        $iTelp = array_search('telepon', $header);
        $iAlamat = array_search('alamat', $header);

        if ($iNama === false || $iTelp === false) {
            return back()->withErrors(['file' => 'Baris pertama harus berisi judul kolom: nama, telepon, alamat.']);
        }

        $ada = Pelanggan::pluck('telepon')->flip()->all(); // telepon yang sudah terdaftar
        $valid = [];
        $gagal = [];
        $dilewati = 0;

        foreach ($lines as $i => $line) {
            if ($i === 0 || trim($line) === '') {
                continue;
            }
            $no = $i + 1; // nomor baris di file
            $k = str_getcsv($line, $delim);
            $nama = trim($k[$iNama] ?? '');
            $telp = trim($k[$iTelp] ?? '');
            $alamat = $iAlamat !== false ? trim($k[$iAlamat] ?? '') : '';

            if ($nama === '') { $gagal[] = [$no, 'Nama wajib diisi.']; continue; }
            if (mb_strlen($nama) > 100) { $gagal[] = [$no, 'Nama maksimal 100 karakter.']; continue; }
            if ($telp === '') { $gagal[] = [$no, 'Nomor telepon wajib diisi.']; continue; }
            if (mb_strlen($alamat) > 255) { $gagal[] = [$no, 'Alamat maksimal 255 karakter.']; continue; }

            try {
                $telp = $tel->normalisasi($telp);
            } catch (InvalidArgumentException $e) {
                $gagal[] = [$no, $e->getMessage()];
                continue;
            }

            if (isset($ada[$telp])) { // sudah ada di database atau di baris sebelumnya
                $dilewati++;
                continue;
            }
            $ada[$telp] = true;

            $valid[] = [
                'nama' => Str::title(mb_strtolower($nama)),
                'telepon' => $telp,
                'alamat' => $alamat !== '' ? $alamat : null,
            ];
        }

        DB::transaction(function () use ($valid) {
            foreach ($valid as $d) {
                Pelanggan::create($d);
            }
        });

        return redirect('/impor')
            ->with('sukses', count($valid) . ' pelanggan berhasil diimpor.')
            ->with('hasil', [
                'berhasil' => count($valid),
                'dilewati' => $dilewati,
                'gagal' => $gagal,
            ]);
    }
}