@extends('layouts.panel')
@section('judul', 'Laporan Operasional')
@section('isi')
@php
    $rp = fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
    $urut = ['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'];
    $jumlahStatus = $perStatus->pluck('n', 'status');
    $totalPendapatan = $perZona->sum(fn ($z) => $z->ongkir + $z->biaya_cod);
    $in = 'mt-1 rounded-lg border border-garis px-3 py-2 text-sm';
@endphp
<div class="max-w-5xl">
    <a href="/manajer" class="text-sm text-navy underline">&larr; Beranda</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">Laporan Operasional</h1>
    <p class="text-sm text-slate-500">Pilih rentang tanggal berdasarkan tanggal paket masuk.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    {{-- Filter tanggal --}}
    <form method="GET" action="/laporan" class="mt-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-semibold">Tanggal awal</label>
            <input type="date" name="dari" value="{{ $dari }}" class="{{ $in }}">
        </div>
        <div>
            <label class="block text-xs font-semibold">Tanggal akhir</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="{{ $in }}">
        </div>
        <button class="rounded-lg bg-navy px-5 py-2 text-sm font-semibold text-white hover:opacity-90">Tampilkan</button>
    </form>

    {{-- Ringkasan --}}
    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-garis bg-sisi p-4">
            <p class="text-xs text-slate-500">Total paket periode ini</p>
            <p class="mt-2 text-3xl font-bold text-navy">{{ number_format($ringkas->jumlah ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-garis bg-sisi p-4">
            <p class="text-xs text-slate-500">Pendapatan ongkir + COD</p>
            <p class="mt-2 text-3xl font-bold text-navy">{{ $rp($totalPendapatan) }}</p>
        </div>
    </div>

    {{-- Jumlah paket menurut status --}}
    <div class="mt-5 rounded-xl border border-garis p-4">
        <h2 class="text-base font-semibold text-navy">Jumlah paket menurut status</h2>
        <div class="mt-3 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($urut as $s)
                <div>
                    <span class="inline-block rounded-full border border-garis bg-pale px-3 py-0.5 text-xs font-semibold text-navy">{{ $s }}</span>
                    <p class="mt-2 text-2xl font-bold">{{ number_format($jumlahStatus->get($s, 0), 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-2">
        {{-- Pendapatan per zona --}}
        <div class="rounded-xl border border-garis p-4">
            <h2 class="text-base font-semibold text-navy">Pendapatan per zona</h2>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full min-w-[420px] text-left text-sm">
                    <thead class="border-b border-garis text-xs text-slate-500">
                        <tr>
                            <th class="py-2 pr-3">Zona</th>
                            <th class="py-2 pr-3 text-right">Paket</th>
                            <th class="py-2 pr-3 text-right">Ongkir</th>
                            <th class="py-2 pr-3 text-right">Biaya COD</th>
                            <th class="py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perZona as $z)
                            <tr class="border-b border-garis last:border-0">
                                <td class="py-2.5 pr-3"><b>Zona {{ $z->zona }}</b><br><span class="text-xs text-slate-500">{{ $z->nama_zona }}</span></td>
                                <td class="py-2.5 pr-3 text-right">{{ $z->jumlah }}</td>
                                <td class="py-2.5 pr-3 text-right">{{ $rp($z->ongkir) }}</td>
                                <td class="py-2.5 pr-3 text-right">{{ $rp($z->biaya_cod) }}</td>
                                <td class="py-2.5 text-right font-semibold">{{ $rp($z->ongkir + $z->biaya_cod) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-500">Belum ada paket pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Rekap COD per kurir --}}
        <div class="rounded-xl border border-garis p-4">
            <h2 class="text-base font-semibold text-navy">Rekap COD per kurir <span class="text-xs font-normal text-slate-500">(sampai hari ini)</span></h2>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full min-w-[340px] text-left text-sm">
                    <thead class="border-b border-garis text-xs text-slate-500">
                        <tr>
                            <th class="py-2 pr-3">Kurir</th>
                            <th class="py-2 pr-3 text-right">Belum setor</th>
                            <th class="py-2 text-right">Sudah setor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapCod as $c)
                            <tr class="border-b border-garis last:border-0">
                                <td class="py-2.5 pr-3"><b>{{ $c->kode }}</b> {{ $c->nama }}</td>
                                <td class="py-2.5 pr-3 text-right">{{ $rp($c->belum) }}</td>
                                <td class="py-2.5 text-right">{{ $rp($c->sudah) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-6 text-center text-slate-500">Belum ada COD yang terkirim.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-slate-500">Rekap COD mencakup semua paket COD Terkirim, tidak dibatasi rentang tanggal di atas.</p>
        </div>
    </div>
</div>
@endsection