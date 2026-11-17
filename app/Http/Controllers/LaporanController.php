<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $r)
    {
        $r->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ], [
            'dari.date' => 'Tanggal awal tidak valid.',
            'sampai.date' => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $dari = $r->query('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $r->query('sampai') ?: now()->toDateString();

        $dasar = fn () => DB::table('paket')->whereBetween('tanggal_masuk', [$dari, $sampai]);

        // Laporan pengiriman: paket yang masuk pada periode, menurut status saat ini.
        $perStatus = $dasar()
            ->select('status', DB::raw('count(*) as n'))
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        $ringkas = $dasar()->selectRaw('count(*) as jumlah')->first();

        // Pendapatan per zona: ongkir + biaya COD (angka saat transaksi, bukan tarif sekarang).
        $perZona = DB::table('paket')
            ->join('tarif_zona', 'tarif_zona.zona', '=', 'paket.zona')
            ->whereBetween('paket.tanggal_masuk', [$dari, $sampai])
            ->groupBy('paket.zona', 'tarif_zona.nama_zona')
            ->orderBy('paket.zona')
            ->selectRaw('paket.zona, tarif_zona.nama_zona, count(*) as jumlah,
                         sum(paket.ongkir) as ongkir, sum(paket.biaya_cod) as biaya_cod')
            ->get();

        // Rekap COD per kurir: semua paket COD Terkirim sampai hari ini (tidak dibatasi periode).
        $rekapCod = DB::table('paket')
            ->join('kurir', 'kurir.id', '=', 'paket.kurir_id')
            ->leftJoin('setoran_cod', 'setoran_cod.paket_id', '=', 'paket.id')
            ->where('paket.status', 'Terkirim')
            ->where('paket.is_cod', true)
            ->groupBy('kurir.id', 'kurir.kode', 'kurir.nama')
            ->orderBy('kurir.kode')
            ->selectRaw('kurir.kode, kurir.nama,
                         coalesce(sum(case when setoran_cod.id is null then paket.nilai_cod else 0 end), 0) as belum,
                         coalesce(sum(case when setoran_cod.id is not null then paket.nilai_cod else 0 end), 0) as sudah')
            ->get();

        return view('laporan.index', compact('dari', 'sampai', 'perStatus', 'ringkas', 'perZona', 'rekapCod'));
    }
}