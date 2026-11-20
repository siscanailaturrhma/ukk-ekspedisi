<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Models\Paket;
use App\Services\StatusPaketService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenugasanController extends Controller
{
    public function index(Request $r)
    {
        // Paket yang boleh ditugaskan: Transit, atau Gagal Kirim yang belum 2 kali gagal.
        $dasar = Paket::query()->where(function ($q) {
            $q->where('status', 'Transit')
              ->orWhere(fn ($g) => $g->where('status', 'Gagal Kirim')->where('jumlah_gagal', '<', 2));
        });

        $kotaList = (clone $dasar)->distinct()->orderBy('kota_tujuan')->pluck('kota_tujuan');

        $daftar = (clone $dasar)
            ->when($r->filled('zona'), fn ($q) => $q->where('zona', (int) $r->zona))
            ->when($r->filled('kota'), fn ($q) => $q->where('kota_tujuan', $r->kota))
            ->orderBy('id')
            ->limit(200)
            ->get();

        return view('penugasan.index', [
            'daftar' => $daftar,
            'kotaList' => $kotaList,
            'zonaList' => DB::table('tarif_zona')->orderBy('zona')->get(),
            'kurirAktif' => Kurir::where('aktif', true)->orderBy('kode')->get(),
            // Jumlah paket Dikirim per kurir, ditampilkan di pilihan kurir.
            'beban' => DB::table('paket')->where('status', 'Dikirim')
                ->select('kurir_id', DB::raw('count(*) as n'))->groupBy('kurir_id')->pluck('n', 'kurir_id'),
        ]);
    }

    public function store(Request $r, StatusPaketService $status)
    {
        $d = $r->validate([
            'kurir_id' => 'required|exists:kurir,id',
            'paket_id' => 'required|array|min:1',
            'paket_id.*' => 'integer|exists:paket,id',
        ], [
            'kurir_id.required' => 'Pilih kurir terlebih dahulu.',
            'kurir_id.exists' => 'Kurir tidak ditemukan.',
            'paket_id.required' => 'Pilih minimal satu paket.',
            'paket_id.min' => 'Pilih minimal satu paket.',
        ]);

        $paketList = Paket::whereIn('id', $d['paket_id'])->get()->keyBy('id');
        $berhasil = 0;
        $pesan = [];

        // Setiap paket diproses sendiri lewat aturan status yang sudah ada.
        foreach ($d['paket_id'] as $id) {
            try {
                $status->tugaskan((int) $id, (int) $d['kurir_id'], $r->user()->id);
                $berhasil++;
            } catch (DomainException $e) {
                $pesan[] = 'Paket ' . ($paketList[$id]->no_resi ?? $id) . ': ' . $e->getMessage();
            }
        }

        $kurir = Kurir::find($d['kurir_id']);
        $redirect = redirect('/penugasan');

        if ($berhasil > 0) {
            $redirect->with('sukses', "{$berhasil} paket ditugaskan ke {$kurir->kode} {$kurir->nama}.");
        }
        if ($pesan) {
            $redirect->withErrors(['penugasan' => $pesan]);
        }

        return $redirect;
    }
}