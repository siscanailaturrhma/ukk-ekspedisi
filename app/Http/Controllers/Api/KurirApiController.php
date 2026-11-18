<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use App\Models\Paket;
use App\Services\StatusPaketService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class KurirApiController extends Controller
{

    public function login(Request $r): JsonResponse
    {
        $d = $r->validate([
            'kode' => 'required|string|max:20',
            'password' => 'required|string',
        ], [
            'kode.required' => 'Kode kurir wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $kurir = Kurir::where('kode', strtoupper(trim($d['kode'])))->first();

        if (!$kurir || !Hash::check($d['password'], $kurir->password)) {
            return response()->json(['message' => 'Kode kurir atau password salah.'], 401);
        }
        if (!$kurir->aktif) {
            return response()->json(['message' => 'Akun kurir nonaktif. Hubungi Admin.'], 403);
        }

        return response()->json([
            'token' => $kurir->createToken('apk-kurir')->plainTextToken,
            'wajib_ganti_password' => $kurir->wajib_ganti_password,
            'kurir' => $this->dataKurir($kurir),
        ]);
    }

    public function logout(Request $r): JsonResponse
    {
        $r->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil logout.']);
    }

    public function gantiPassword(Request $r): JsonResponse
    {
        $d = $r->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:8',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
        ]);

        $kurir = $r->user();

        if (!Hash::check($d['password_lama'], $kurir->password)) {
            throw ValidationException::withMessages(['password_lama' => 'Password lama salah.']);
        }
        if ($d['password_baru'] === $d['password_lama']) {
            throw ValidationException::withMessages(['password_baru' => 'Password baru tidak boleh sama dengan password lama.']);
        }

        $kurir->update(['password' => $d['password_baru'], 'wajib_ganti_password' => false]);

        // Token di perangkat lain dicabut; token yang dipakai sekarang tetap berlaku.
        $kurir->tokens()->where('id', '!=', $kurir->currentAccessToken()->id)->delete();

        return response()->json(['message' => 'Password berhasil diganti.']);
    }

    public function profil(Request $r): JsonResponse
    {
        return response()->json(['kurir' => $this->dataKurir($r->user())]);
    }


    public function daftarPaket(Request $r): JsonResponse
    {
        $daftar = Paket::where('kurir_id', $r->user()->id)
            ->where('status', 'Dikirim')
            ->orderBy('id')
            ->get()
            ->map(fn (Paket $p) => $this->ringkas($p))
            ->values();

        return response()->json(['jumlah' => $daftar->count(), 'data' => $daftar]);
    }

    public function detailPaket(Request $r, Paket $paket): JsonResponse
    {
        $this->pastikanMilik($r, $paket);

        $riwayat = DB::table('riwayat_status')
            ->where('paket_id', $paket->id)
            ->orderBy('id')
            ->get(['waktu', 'status_ke as status', 'pelaku_tipe', 'catatan']);

        return response()->json(['data' => $this->ringkas($paket), 'riwayat' => $riwayat]);
    }

    public function terkirim(Request $r, Paket $paket, StatusPaketService $status): JsonResponse
    {
        $this->pastikanMilik($r, $paket);
        $d = $r->validate(['catatan' => 'nullable|string|max:255']);

        try {
            $baru = $status->selesaikan($paket->id, $r->user()->id, $d['catatan'] ?? null);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Paket ditandai Terkirim.', 'data' => $this->ringkas($baru->fresh())]);
    }

    public function gagal(Request $r, Paket $paket, StatusPaketService $status): JsonResponse
    {
        $this->pastikanMilik($r, $paket);
        $d = $r->validate(['catatan' => 'required|string|max:255'], [
            'catatan.required' => 'Catatan wajib diisi untuk Gagal Kirim.',
        ]);

        try {
            $baru = $status->gagalkan($paket->id, $r->user()->id, $d['catatan']);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Paket ditandai Gagal Kirim.', 'data' => $this->ringkas($baru->fresh())]);
    }


    public function cod(Request $r): JsonResponse
    {
        $baris = DB::table('paket')
            ->leftJoin('setoran_cod', 'setoran_cod.paket_id', '=', 'paket.id')
            ->where('paket.kurir_id', $r->user()->id)
            ->where('paket.status', 'Terkirim')
            ->where('paket.is_cod', true)
            ->orderByDesc('paket.id')
            ->get(['paket.id', 'paket.no_resi', 'paket.nama_penerima', 'paket.nilai_cod', 'setoran_cod.id as setoran_id']);

        $data = $baris->map(fn ($b) => [
            'id' => $b->id,
            'no_resi' => $b->no_resi,
            'nama_penerima' => $b->nama_penerima,
            'nilai_cod' => (int) $b->nilai_cod,
            'sudah_disetor' => $b->setoran_id !== null,
        ])->values();

        return response()->json([
            'total_belum_disetor' => (int) $data->where('sudah_disetor', false)->sum('nilai_cod'),
            'total_sudah_disetor' => (int) $data->where('sudah_disetor', true)->sum('nilai_cod'),
            'data' => $data,
        ]);
    }

    // Paket kurir lain tidak bisa dibuka maupun diubah: dijawab seolah tidak ada.
    private function pastikanMilik(Request $r, Paket $paket): void
    {
        if ((int) $paket->kurir_id !== (int) $r->user()->id) {
            abort(404, 'Paket tidak ditemukan.');
        }
    }

    private function dataKurir(Kurir $k): array
    {
        return ['id' => $k->id, 'kode' => $k->kode, 'nama' => $k->nama, 'telepon' => $k->telepon];
    }

    private function ringkas(Paket $p): array
    {
        return [
            'id' => $p->id,
            'no_resi' => $p->no_resi,
            'status' => $p->status,
            'nama_penerima' => $p->nama_penerima,
            'telepon_penerima' => $p->telepon_penerima,
            'alamat_penerima' => $p->alamat_penerima,
            'kota_tujuan' => $p->kota_tujuan,
            'layanan' => $p->layanan,
            'berat_ditagih' => $p->berat_ditagih,
            'is_cod' => (bool) $p->is_cod,
            'nilai_cod' => (int) $p->nilai_cod,
            'jumlah_gagal' => (int) $p->jumlah_gagal,
            'tanggal_masuk' => $p->tanggal_masuk->toDateString(),
        ];
    }
}