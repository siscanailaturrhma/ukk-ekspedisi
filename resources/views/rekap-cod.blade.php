@extends('layouts.panel')
@section('judul', 'Rekap COD')
@section('isi')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp

<h1 class="text-2xl font-bold text-navy">Rekap COD</h1>
<p class="mb-5 text-sm text-slate-500">Semua paket COD berstatus Terkirim sampai hari ini, per kurir.</p>

<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="rounded-xl border border-garis p-4">
        <p class="text-sm text-slate-500">Total COD</p>
        <p class="mt-1 text-2xl font-bold text-navy">{{ $rp($total) }}</p>
    </div>
    <div class="rounded-xl border border-garis p-4">
        <p class="text-sm text-slate-500">Sudah disetor</p>
        <p class="mt-1 text-2xl font-bold text-navy">{{ $rp($sudah) }}</p>
    </div>
    <div class="rounded-xl border border-garis p-4">
        <p class="text-sm text-slate-500">Belum disetor</p>
        <p class="mt-1 text-2xl font-bold text-navy">{{ $rp($belum) }}</p>
    </div>
</div>

<div class="overflow-x-auto rounded-xl border border-garis">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-garis bg-sisi">
            <tr>
                <th class="px-4 py-3">Kurir</th>
                <th class="px-4 py-3 text-right">Belum setor</th>
                <th class="px-4 py-3 text-right">Sudah setor</th>
                <th class="px-4 py-3 text-right">Paket COD</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($baris as $b)
                <tr class="border-b border-garis last:border-0">
                    <td class="px-4 py-3"><span class="font-semibold">{{ $b->kode }}</span> {{ $b->nama }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-right {{ $b->belum > 0 ? 'font-semibold text-navy' : '' }}">{{ $rp($b->belum) }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">{{ $rp($b->sudah) }}</td>
                    <td class="px-4 py-3 text-right">{{ $b->paket_cod }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada paket COD yang Terkirim.</td></tr>
            @endforelse
        </tbody>
        @if ($baris->isNotEmpty())
            <tfoot class="border-t border-garis bg-sisi font-bold">
                <tr>
                    <td class="px-4 py-3">Total</td>
                    <td class="px-4 py-3 text-right">{{ $rp($belum) }}</td>
                    <td class="px-4 py-3 text-right">{{ $rp($sudah) }}</td>
                    <td class="px-4 py-3 text-right">{{ $baris->sum('paket_cod') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
@endsection