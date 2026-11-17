<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SetoranController extends Controller
{
    public function index()
    {
        $belum = Paket::where('is_cod', true)
            ->where('status', 'Terkirim')
            ->whereNotIn('id', DB::table('setoran_cod')->select('paket_id'))
            ->orderBy('id')
            ->get();

        $sudah = DB::table('setoran_cod')
            ->join('paket', 'paket.id', '=', 'setoran_cod.paket_id')
            ->select('setoran_cod.*', 'paket.no_resi')
            ->orderByDesc('setoran_cod.id')
            ->limit(100)
            ->get();

        return view('setoran.index', [
            'belum' => $belum,
            'sudah' => $sudah,
            'totalBelum' => $belum->sum('nilai_cod'),
            'totalSudah' => DB::table('setoran_cod')->sum('jumlah'),
        ]);
    }

    public function store(Request $r, Paket $paket)
    {
        if (!$paket->is_cod || $paket->status !== 'Terkirim') {
            return redirect('/setoran')->withErrors([
                'setoran' => 'Hanya paket COD berstatus Terkirim yang dapat dicatat setorannya.',
            ]);
        }

        try {
            DB::table('setoran_cod')->insert([
                'paket_id' => $paket->id,
                'jumlah' => $paket->nilai_cod,
                'waktu' => now(),
                'dicatat_oleh' => $r->user()->id,
            ]);
        } catch (QueryException $e) {
            return redirect('/setoran')->withErrors([
                'setoran' => "Setoran paket {$paket->no_resi} sudah pernah dicatat.",
            ]);
        }

        return redirect('/setoran')->with('sukses',
            "Setoran paket {$paket->no_resi} sebesar Rp" . number_format($paket->nilai_cod, 0, ',', '.') . ' dicatat.');
    }
}