<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Services\TeleponService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class PelangganController extends Controller
{
    public function index()
    {
        return view('pelanggan.index', ['daftar' => Pelanggan::orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('pelanggan.form', ['p' => new Pelanggan]);
    }

    public function store(Request $r, TeleponService $tel)
    {
        Pelanggan::create($this->data($r, $tel));
        return redirect('/pelanggan')->with('sukses', 'Pelanggan ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', ['p' => $pelanggan]);
    }

    public function update(Request $r, Pelanggan $pelanggan, TeleponService $tel)
    {
        $pelanggan->update($this->data($r, $tel));
        return redirect('/pelanggan')->with('sukses', 'Data pelanggan diperbarui.');
    }

    // Validasi + rapikan data: nama jadi Title Case, telepon jadi format 08...
    private function data(Request $r, TeleponService $tel): array
    {
        $d = $r->validate([
            'nama' => 'required|string|max:100',
            'telepon' => 'required|string|max:30',
            'alamat' => 'nullable|string|max:255',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
        ]);

        try {
            $d['telepon'] = $tel->normalisasi($d['telepon']);
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['telepon' => $e->getMessage()]);
        }

        $d['nama'] = Str::title(mb_strtolower($d['nama']));

        return $d;
    }
}