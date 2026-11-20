<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RekapCodController extends Controller
{
    public function index()
    {
        $baris = DB::table('paket as p')
            ->join('kurir as k', 'k.id', '=', 'p.kurir_id')
            ->leftJoin('setoran_cod as s', 's.paket_id', '=', 'p.id')
            ->where('p.status', 'Terkirim')
            ->where('p.is_cod', true)
            ->groupBy('k.id', 'k.kode', 'k.nama')
            ->orderBy('k.kode')
            ->selectRaw('k.kode, k.nama, COUNT(*) as paket_cod,
                SUM(CASE WHEN s.id IS NULL THEN p.nilai_cod ELSE 0 END) as belum,
                SUM(CASE WHEN s.id IS NOT NULL THEN p.nilai_cod ELSE 0 END) as sudah')
            ->get();

        $belum = (int) $baris->sum('belum');
        $sudah = (int) $baris->sum('sudah');

        return view('rekap-cod', [
            'baris' => $baris,
            'belum' => $belum,
            'sudah' => $sudah,
            'total' => $belum + $sudah,
        ]);
    }
}