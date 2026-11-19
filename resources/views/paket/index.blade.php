@extends('layouts.panel')
@section('judul', 'Data Paket')
@section('isi')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-navy">Data Paket</h1>
            <p class="text-sm text-slate-500">100 paket terbaru</p>
        </div>
        <a href="/paket/tambah" class="rounded-lg bg-navy px-4 py-2 text-sm font-semibold text-white hover:opacity-90">+ Tambah Paket</a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-garis">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-garis bg-sisi">
                <tr>
                    <th class="px-4 py-3">No. Resi</th>
                    <th class="px-4 py-3">Tanggal masuk</th>
                    <th class="px-4 py-3">Penerima</th>
                    <th class="px-4 py-3">Kota</th>
                    <th class="px-4 py-3">Zona</th>
                    <th class="px-4 py-3">Ongkir</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $p)
                    <tr class="border-b border-garis last:border-0">
                        <td class="whitespace-nowrap px-4 py-3"><a href="/paket/{{ $p->id }}" class="font-semibold text-navy underline">{{ $p->no_resi }}</a></td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $p->tanggal_masuk->format('d-m-Y') }}</td>
                        <td class="px-4 py-3">{{ $p->nama_penerima }}</td>
                        <td class="px-4 py-3">{{ $p->kota_tujuan }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $p->zona }}{{ $p->zona_manual ? ' (manual)' : '' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">Rp{{ number_format($p->ongkir, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full border border-garis bg-pale px-3 py-0.5 text-xs font-semibold text-navy">{{ $p->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada paket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection