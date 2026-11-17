<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Services\TeleponService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CekResiController extends Controller
{
    public function index(Request $r, TeleponService $tel)
    {
        $resi = strtoupper(trim(substr((string) $r->query('resi', ''), 0, 30)));
        $dicari = $resi !== '';
        $hasil = null;

        if ($dicari) {
            $paket = Paket::where('no_resi', $resi)->first();

            if ($paket) {
                $hasil = [
                    'no_resi' => $paket->no_resi,
                    'status' => $paket->status,
                    'telepon' => $tel->samarkan($paket->telepon_penerima),
                    'riwayat' => DB::table('riwayat_status')
                        ->where('paket_id', $paket->id)
                        ->orderBy('id')
                        ->get()
                        ->map(fn ($h) => [
                            'waktu' => Carbon::parse($h->waktu)->format('d-m-Y H:i'),
                            'status' => $h->status_ke,
                            'catatan' => preg_replace('/KUR-\d+/i', 'kurir', (string) $h->catatan),
                        ])
                        ->all(),
                ];
            }
        }

        return view('cek-resi', ['resi' => $resi, 'dicari' => $dicari, 'hasil' => $hasil]);
    }
}