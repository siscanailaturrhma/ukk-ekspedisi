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

        $perStatus = $dasar()
            ->select('status', DB::raw('count(*) as n'))
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        $ringkas = $dasar()->selectRaw(
            'count(*) as jumlah,
             coalesce(sum(ongkir), 0) as ongkir,
             coalesce(sum(biaya_cod), 0) as biaya_cod,
             coalesce(sum(case when is_cod = 1 then nilai_cod else 0 end), 0) as nilai_cod'
        )->first();

        $disetor = DB::table('setoran_cod')
            ->join('paket', 'paket.id', '=', 'setoran_cod.paket_id')
            ->whereBetween('paket.tanggal_masuk', [$dari, $sampai])
            ->sum('setoran_cod.jumlah');

        return view('laporan.index', compact('dari', 'sampai', 'perStatus', 'ringkas', 'disetor'));
    }
}