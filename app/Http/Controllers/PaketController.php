<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Pelanggan;
use App\Services\OngkirService;
use App\Services\ResiService;
use App\Services\TeleponService;
use App\Services\WilayahService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class PaketController extends Controller
{
    public function index()
    {
        return view('paket.index', ['daftar' => Paket::latest('id')->limit(100)->get()]);
    }

    public function create()
    {
        return view('paket.form', [
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'zonaList' => DB::table('tarif_zona')->orderBy('zona')->get(),
        ]);
    }

    public function store(
        Request $r,
        TeleponService $tel,
        WilayahService $wilayah,
        OngkirService $ongkir,
        ResiService $resi
    ) {
        $d = $r->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'nama_penerima' => 'required|string|max:100',
            'telepon_penerima' => 'required|string|max:30',
            'alamat_penerima' => 'nullable|string|max:255',
            'kota_tujuan' => 'required|string|max:100',
            'berat' => 'required|numeric|gt:0|max:10000',
            'layanan' => 'required|in:REGULER,EXPRESS',
            'zona_manual' => 'nullable|in:1,2,3',
            'nilai_cod' => 'required_if:is_cod,1|nullable|integer|min:1',
        ], [
            'pelanggan_id.required' => 'Pengirim wajib dipilih.',
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'telepon_penerima.required' => 'Nomor telepon penerima wajib diisi.',
            'kota_tujuan.required' => 'Kota tujuan wajib diisi.',
            'berat.required' => 'Berat wajib diisi.',
            'berat.numeric' => 'Berat harus berupa angka.',
            'berat.gt' => 'Berat harus lebih dari 0.',
            'nilai_cod.required_if' => 'Nilai COD wajib diisi untuk paket COD.',
            'nilai_cod.integer' => 'Nilai COD harus berupa angka bulat (rupiah).',
        ]);

        try {
            $telepon = $tel->normalisasi($d['telepon_penerima']);
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['telepon_penerima' => $e->getMessage()]);
        }

        // Zona: pilihan manual Admin, atau otomatis dari Pusat Wilayah.
        $zonaManual = !empty($d['zona_manual']);
        $zona = $zonaManual ? (int) $d['zona_manual'] : $wilayah->zonaUntukKota($d['kota_tujuan']);

        if ($zona === null) {
            throw ValidationException::withMessages([
                'zona_manual' => 'Zona kota tujuan tidak dapat ditentukan otomatis. Pilih zona secara manual.',
            ]);
        }

        $isCod = $r->boolean('is_cod');
        $nilaiCod = $isCod ? (int) $d['nilai_cod'] : 0;

        // Satu transaksi: resi + paket + riwayat pertama. Bila salah satu gagal, semuanya dibatalkan.
        $paket = DB::transaction(function () use ($r, $d, $telepon, $zona, $zonaManual, $isCod, $nilaiCod, $ongkir, $resi) {
            $hitung = $ongkir->hitungUntukZona($zona, (float) $d['berat'], $d['layanan']);

            $paket = Paket::create([
                'no_resi' => $resi->generate(),
                'tanggal_masuk' => now()->toDateString(),
                'pelanggan_id' => $d['pelanggan_id'],
                'nama_penerima' => $d['nama_penerima'],
                'telepon_penerima' => $telepon,
                'alamat_penerima' => $d['alamat_penerima'] ?? null,
                'kota_tujuan' => $d['kota_tujuan'],
                'zona' => $zona,
                'zona_manual' => $zonaManual,
                'berat_aktual' => $d['berat'],
                'berat_ditagih' => $hitung['berat_ditagih'],
                'perlu_verifikasi' => false,
                'layanan' => $d['layanan'],
                // Snapshot harga: tidak berubah walau tarif zona diubah kemudian.
                'tarif_per_kg_snapshot' => $hitung['tarif_per_kg_snapshot'],
                'ongkir' => $hitung['ongkir'],
                'is_cod' => $isCod,
                'nilai_cod' => $nilaiCod,
                'biaya_cod' => $ongkir->biayaCod($nilaiCod),
                'status' => 'Diterima',
                'jumlah_gagal' => 0,
                'created_by' => $r->user()->id,
            ]);

            DB::table('riwayat_status')->insert([
                'paket_id' => $paket->id,
                'status_dari' => null,
                'status_ke' => 'Diterima',
                'waktu' => now(),
                'pelaku_tipe' => 'ADMIN',
                'pelaku_id' => $r->user()->id,
                'catatan' => 'Paket diterima di loket',
            ]);

            return $paket;
        });

        return redirect("/paket/{$paket->id}")->with('sukses', "Paket tercatat dengan resi {$paket->no_resi}.");
    }

    public function show(Paket $paket)
    {
        return view('paket.show', [
            'paket' => $paket->load('pelanggan'),
            'riwayat' => DB::table('riwayat_status')->where('paket_id', $paket->id)->orderBy('id')->get(),
        ]);
    }
}