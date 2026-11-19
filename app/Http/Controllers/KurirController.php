<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Services\TeleponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class KurirController extends Controller
{
    public function index()
    {
        return view('kurir.index', ['daftar' => Kurir::orderBy('kode')->get()]);
    }

    public function create()
    {
        return view('kurir.form', ['k' => new Kurir]);
    }

    public function store(Request $r, TeleponService $tel)
    {
        $d = $this->data($r, $tel);
        $r->validate(['password' => 'required|string|min:8'], [
            'password.required' => 'Password sementara wajib diisi.',
            'password.min' => 'Password sementara minimal 8 karakter.',
        ]);

        // Kode otomatis: KUR-01, KUR-02, ... dari kode kurir terakhir.
        $nomor = (int) substr((string) Kurir::orderByDesc('id')->value('kode'), 4) + 1;

        Kurir::create($d + [
            'kode' => sprintf('KUR-%02d', $nomor),
            'password' => $r->password,
            'wajib_ganti_password' => true, // wajib ganti saat login pertama
            'aktif' => true,
        ]);

        return redirect('/kurir')->with('sukses', 'Kurir ditambahkan.');
    }

    public function edit(Kurir $kurir)
    {
        return view('kurir.form', ['k' => $kurir]);
    }

    public function update(Request $r, Kurir $kurir, TeleponService $tel)
    {
        $kurir->update($this->data($r, $tel));
        return redirect('/kurir')->with('sukses', 'Data kurir diperbarui.');
    }

    public function resetForm(Kurir $kurir)
    {
        return view('kurir.reset', ['k' => $kurir]);
    }

    public function reset(Request $r, Kurir $kurir)
    {
        $r->validate(['password' => 'required|string|min:8'], [
            'password.required' => 'Password sementara wajib diisi.',
            'password.min' => 'Password sementara minimal 8 karakter.',
        ]);

        $kurir->update(['password' => $r->password, 'wajib_ganti_password' => true]);

        // Sesi lama di APK dicabut: kurir harus login lagi dengan password sementara.
        $kurir->tokens()->delete();

        return redirect('/kurir')->with('sukses', "Password {$kurir->kode} direset. Kurir wajib menggantinya saat login berikutnya.");
    }

    public function ubahStatus(Request $r, Kurir $kurir)
    {
        // Tujuan dikirim dari tombol (1 = aktifkan, 0 = nonaktifkan), bukan sekadar membalik status.
        $r->validate(['aktif' => 'required|in:0,1'], [
            'aktif.required' => 'Halaman sudah usang. Muat ulang halaman kurir lalu coba lagi.',
            'aktif.in' => 'Tindakan tidak valid.',
        ]);
        $tujuan = $r->boolean('aktif');

        // Status sudah sesuai tujuan (misalnya halaman belum dimuat ulang): tidak ada yang diubah.
        if ($kurir->aktif === $tujuan) {
            return redirect('/kurir')->with('sukses',
                "{$kurir->kode} sudah " . ($tujuan ? 'aktif' : 'nonaktif') . '. Tampilan sudah diperbarui.');
        }

        // Kurir yang masih membawa paket Dikirim tidak boleh dinonaktifkan.
        if (!$tujuan) {
            $masihBawa = DB::table('paket')
                ->where('kurir_id', $kurir->id)
                ->where('status', 'Dikirim')
                ->exists();

            if ($masihBawa) {
                return redirect('/kurir')->withErrors([
                    'status' => "{$kurir->kode} masih membawa paket berstatus Dikirim, tidak bisa dinonaktifkan.",
                ]);
            }
        }

        $kurir->update(['aktif' => $tujuan]);

        // Kurir yang baru dinonaktifkan tidak boleh tetap login di APK.
        if (!$tujuan) {
            $kurir->tokens()->delete();
        }

        return redirect('/kurir')->with('sukses', $tujuan ? 'Kurir diaktifkan.' : 'Kurir dinonaktifkan.');
    }

    private function data(Request $r, TeleponService $tel): array
    {
        $d = $r->validate([
            'nama' => 'required|string|max:100',
            'telepon' => 'required|string|max:30',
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