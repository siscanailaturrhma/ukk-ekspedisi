@extends('layouts.panel')
@section('judul', 'Paket ' . $paket->no_resi)
@section('isi')
@php $in = 'rounded-lg border border-garis px-3 py-2 text-sm'; @endphp
<div class="max-w-3xl">
    <a href="/paket" class="text-sm text-navy underline">&larr; Daftar paket</a>

    @if ($errors->any())
        <div class="mt-3 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    <div class="mt-3 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold text-navy">{{ $paket->no_resi }}</h1>
        <span class="inline-block rounded-full border border-garis bg-pale px-3 py-0.5 text-xs font-semibold text-navy">{{ $paket->status }}</span>
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-garis">
        <table class="w-full text-sm">
            <tbody class="divide-y divide-garis">
                <tr><td class="w-2/5 bg-sisi px-4 py-2.5">Tanggal masuk</td><td class="px-4 py-2.5">{{ $paket->tanggal_masuk->format('d-m-Y') }}</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Pengirim</td><td class="px-4 py-2.5">{{ $paket->pelanggan->nama }} ({{ $paket->pelanggan->telepon }})</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Penerima</td><td class="px-4 py-2.5">{{ $paket->nama_penerima }} ({{ $paket->telepon_penerima }})</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Kota tujuan</td><td class="px-4 py-2.5">{{ $paket->kota_tujuan }}</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Zona</td><td class="px-4 py-2.5">{{ $paket->zona }}{{ $paket->zona_manual ? ' (zona manual)' : '' }}</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Layanan</td><td class="px-4 py-2.5">{{ $paket->layanan }}</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Berat</td><td class="px-4 py-2.5">{{ $paket->berat_aktual ?? '-' }} kg (ditagih {{ $paket->berat_ditagih }} kg){{ $paket->perlu_verifikasi ? ' - perlu verifikasi' : '' }}</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Tarif per kg (saat input)</td><td class="px-4 py-2.5">Rp{{ number_format($paket->tarif_per_kg_snapshot, 0, ',', '.') }}</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Ongkos kirim</td><td class="px-4 py-2.5">Rp{{ number_format($paket->ongkir, 0, ',', '.') }}</td></tr>
                @if ($paket->is_cod)
                    <tr><td class="bg-sisi px-4 py-2.5">Nilai COD</td><td class="px-4 py-2.5">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</td></tr>
                    <tr><td class="bg-sisi px-4 py-2.5">Biaya COD</td><td class="px-4 py-2.5">Rp{{ number_format($paket->biaya_cod, 0, ',', '.') }}</td></tr>
                @endif
                <tr><td class="bg-sisi px-4 py-2.5 font-bold">Dibayar pengirim di loket</td><td class="px-4 py-2.5 font-bold">Rp{{ number_format($paket->ongkir + $paket->biaya_cod, 0, ',', '.') }}</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Kurir</td><td class="px-4 py-2.5">{{ $kurirPaket ? $kurirPaket->kode.' '.$kurirPaket->nama : '-' }}</td></tr>
                <tr><td class="bg-sisi px-4 py-2.5">Gagal kirim</td><td class="px-4 py-2.5">{{ $paket->jumlah_gagal }} kali</td></tr>
            </tbody>
        </table>
    </div>

    <h2 class="mb-2 mt-6 text-lg font-bold text-navy">Tindakan</h2>
    <div class="rounded-xl border border-garis p-4 text-sm">
        @if ($paket->status === 'Diterima')
            <form method="POST" action="/paket/{{ $paket->id }}/transit">
                @csrf
                <button class="rounded-lg bg-navy px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Ubah ke Transit</button>
            </form>

        @elseif ($paket->status === 'Transit' || ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2))
            <form method="POST" action="/paket/{{ $paket->id }}/tugaskan" class="flex flex-wrap items-center gap-2">
                @csrf
                <select name="kurir_id" required class="{{ $in }}">
                    <option value="">-- pilih kurir --</option>
                    @foreach ($kurirAktif as $k)
                        <option value="{{ $k->id }}">{{ $k->kode }} {{ $k->nama }} ({{ $beban->get($k->id, 0) }}/20 dikirim)</option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-navy px-4 py-2 text-sm font-semibold text-white hover:opacity-90">{{ $paket->status === 'Transit' ? 'Tugaskan ke kurir' : 'Kirim ulang' }}</button>
            </form>

        @elseif ($paket->status === 'Gagal Kirim')
            <p class="mb-3">Paket sudah gagal dikirim 2 kali dan tidak boleh dikirim ulang. Status berikutnya hanya Retur.</p>
            <form method="POST" action="/paket/{{ $paket->id }}/retur" class="flex flex-wrap items-center gap-2">
                @csrf
                <input name="catatan" placeholder="Catatan (opsional)" class="{{ $in }}">
                <button class="rounded-lg bg-navy px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Ubah ke Retur</button>
            </form>

        @elseif ($paket->status === 'Dikirim')
            <p>Paket sedang dibawa kurir. Perubahan berikutnya (Terkirim atau Gagal Kirim) dilakukan kurir di aplikasi.</p>

        @else
            <p>Status {{ $paket->status }} bersifat final dan tidak bisa diubah.</p>
        @endif
    </div>

    <h2 class="mb-2 mt-6 text-lg font-bold text-navy">Riwayat status</h2>
    <div class="overflow-x-auto rounded-xl border border-garis">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-garis bg-sisi">
                <tr><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Oleh</th><th class="px-4 py-3">Catatan</th></tr>
            </thead>
            <tbody>
                @foreach ($riwayat as $h)
                    <tr class="border-b border-garis last:border-0">
                        <td class="whitespace-nowrap px-4 py-3">{{ \Illuminate\Support\Carbon::parse($h->waktu)->format('d-m-Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full border border-garis bg-pale px-3 py-0.5 text-xs font-semibold text-navy">{{ $h->status_ke }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $h->pelaku_tipe }}</td>
                        <td class="px-4 py-3">{{ $h->catatan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection