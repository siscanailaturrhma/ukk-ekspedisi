@extends('layouts.panel')
@section('judul', 'Penugasan Kurir')
@section('isi')
@php $in = 'rounded-lg border border-garis px-3 py-2 text-sm'; @endphp
<div class="max-w-5xl">
    <a href="/admin" class="text-sm text-navy underline">&larr; Beranda</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">Penugasan ke Kurir</h1>
    <p class="text-sm text-slate-500">Tugaskan paket berstatus Transit atau Gagal Kirim ke kurir aktif.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    {{-- Filter --}}
    <form method="GET" action="/penugasan" class="mt-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-semibold">Filter zona</label>
            <select name="zona" class="{{ $in }} mt-1">
                <option value="">Semua zona</option>
                @foreach ($zonaList as $z)
                    <option value="{{ $z->zona }}" @selected(request('zona') == $z->zona)>Zona {{ $z->zona }} - {{ $z->nama_zona }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold">Filter kota</label>
            <select name="kota" class="{{ $in }} mt-1">
                <option value="">Semua kota</option>
                @foreach ($kotaList as $k)
                    <option value="{{ $k }}" @selected(request('kota') === $k)>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-lg border border-navy px-4 py-2 text-sm font-semibold text-navy hover:bg-pale">Terapkan filter</button>
        @if (request()->hasAny(['zona', 'kota']))
            <a href="/penugasan" class="py-2 text-sm text-navy underline">Reset</a>
        @endif
    </form>

    {{-- Pilih kurir + pilih paket --}}
    <form method="POST" action="/penugasan" class="mt-5">
        @csrf
        <h2 class="text-lg font-semibold text-navy">Pilih kurir</h2>
        <div class="mt-2 flex flex-wrap items-center gap-3">
            <select name="kurir_id" required class="{{ $in }} min-w-[260px] flex-1">
                <option value="">-- pilih kurir --</option>
                @foreach ($kurirAktif as $k)
                    <option value="{{ $k->id }}" @selected(old('kurir_id') == $k->id)>{{ $k->kode }} {{ $k->nama }} ({{ $beban->get($k->id, 0) }}/20 dikirim)</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-navy px-5 py-2 text-sm font-semibold text-white hover:opacity-90">Tugaskan</button>
        </div>
        <p class="mt-2 rounded-lg border border-dashed border-garis px-3 py-2 text-xs text-slate-500">
            Penugasan ditolak jika kurir nonaktif atau jumlah paket Dikirim melebihi 20.
        </p>

        <div class="mt-6 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-navy">Pilih paket (status Transit atau Gagal Kirim)</h2>
            <span class="text-xs font-semibold">Dipilih: <span id="dipilih">0</span> paket</span>
        </div>

        <div class="mt-2 overflow-x-auto rounded-xl border border-garis">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="border-b border-garis bg-sisi">
                    <tr>
                        <th class="w-10 px-4 py-3"><input type="checkbox" id="semua" aria-label="Pilih semua"></th>
                        <th class="px-4 py-3">No. Resi</th>
                        <th class="px-4 py-3">Penerima</th>
                        <th class="px-4 py-3">No. Telepon Penerima</th>
                        <th class="px-4 py-3">Kota</th>
                        <th class="px-4 py-3">Zona</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $p)
                        <tr class="border-b border-garis last:border-0">
                            <td class="px-4 py-3"><input type="checkbox" name="paket_id[]" value="{{ $p->id }}" class="pilih"></td>
                            <td class="px-4 py-3"><a href="/paket/{{ $p->id }}" class="font-semibold text-navy underline">{{ $p->no_resi }}</a></td>
                            <td class="px-4 py-3">{{ $p->nama_penerima }}</td>
                            <td class="px-4 py-3">{{ $p->telepon_penerima }}</td>
                            <td class="px-4 py-3">{{ $p->kota_tujuan }}</td>
                            <td class="px-4 py-3">Zona {{ $p->zona }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full border border-garis bg-pale px-3 py-0.5 text-xs font-semibold text-navy">{{ $p->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Tidak ada paket yang menunggu penugasan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-3 text-xs text-slate-500">
            Batas maksimal 20 paket Dikirim per kurir. Paket yang sudah gagal 2 kali hanya dapat diproses Retur dari halaman detail paket.
            Gunakan filter zona atau kota untuk mempersempit daftar, lalu centang paket dan pilih kurir.
        </p>
    </form>
</div>

<script>
    (function () {
        var semua = document.getElementById('semua');
        var kotak = document.querySelectorAll('.pilih');
        var label = document.getElementById('dipilih');
        function hitung() {
            var n = 0;
            kotak.forEach(function (c) { if (c.checked) n++; });
            label.textContent = n;
            semua.checked = kotak.length > 0 && n === kotak.length;
        }
        semua.addEventListener('change', function () {
            kotak.forEach(function (c) { c.checked = semua.checked; });
            hitung();
        });
        kotak.forEach(function (c) { c.addEventListener('change', hitung); });
    })();
</script>
@endsection