<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TarifController extends Controller
{
    public function index()
    {
        $daftar = DB::table('tarif_zona')
            ->leftJoin('users', 'users.id', '=', 'tarif_zona.diubah_oleh')
            ->select('tarif_zona.*', 'users.name as pengubah')
            ->orderBy('tarif_zona.zona')
            ->get();

        return view('tarif.index', ['daftar' => $daftar]);
    }

    public function update(Request $r, int $zona)
    {
        if (!DB::table('tarif_zona')->where('zona', $zona)->exists()) {
            abort(404);
        }

        $d = $r->validate([
            'tarif_per_kg' => 'required|integer|min:1|max:10000000',
        ], [
            'tarif_per_kg.required' => 'Tarif per kg wajib diisi.',
            'tarif_per_kg.integer' => 'Tarif per kg harus berupa angka bulat (rupiah).',
            'tarif_per_kg.min' => 'Tarif per kg harus lebih dari 0.',
            'tarif_per_kg.max' => 'Tarif per kg terlalu besar.',
        ]);

        // Hanya tarif zona yang berubah. Paket lama tetap memakai snapshot tarif-nya.
        DB::table('tarif_zona')->where('zona', $zona)->update([
            'tarif_per_kg' => (int) $d['tarif_per_kg'],
            'diubah_oleh' => $r->user()->id,
            'updated_at' => now(),
        ]);

        return redirect('/tarif')->with('sukses',
            "Tarif Zona {$zona} diubah menjadi Rp" . number_format((int) $d['tarif_per_kg'], 0, ',', '.') . '/kg. Berlaku untuk paket baru.');
    }
}