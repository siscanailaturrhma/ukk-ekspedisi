@extends('layouts.panel')
@section('judul', 'Setoran COD')
@section('isi')
<div class="max-w-4xl">
    <a href="/admin" class="text-sm text-navy underline">&larr; Beranda</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">Setoran COD</h1>
    <p class="text-sm text-slate-500">Pantau COD yang menunggu setoran dan riwayat setoran yang sudah dicatat.</p>

    @if (session('sukses'))
        <div class="mt-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-xs text-slate-500">Total COD belum disetor</p>
            <p class="mt-2 text-3xl font-bold text-navy">Rp{{ number_format($totalBelum, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 border-t-4 border-t-navy p-4">
            <p class="text-xs text-slate-500">Total sudah disetor</p>
            <p class="mt-2 text-3xl font-bold text-navy">Rp{{ number_format($totalSudah, 0, ',', '.') }}</p>
        </div>
    </div>

    <h2 class="mt-8 text-lg font-semibold text-navy">Belum disetor</h2>
    @if ($belum->isEmpty())
        <div class="mt-3 rounded-lg border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
            Tidak ada COD yang menunggu setoran.
        </div>
    @else
        <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[560px] text-sm">
                <thead class="bg-slate-50 text-left text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Resi</th>
                        <th class="px-4 py-3">Penerima</th>
                        <th class="px-4 py-3 text-right">Nilai COD</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($belum as $p)
                        <tr class="border-t border-slate-200">
                            <td class="px-4 py-3"><a href="/paket/{{ $p->id }}" class="font-semibold text-navy underline">{{ $p->no_resi }}</a></td>
                            <td class="px-4 py-3">{{ $p->nama_penerima }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp{{ number_format($p->nilai_cod, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="/setoran/{{ $p->id }}" onsubmit="return confirm('Catat setoran paket {{ $p->no_resi }}?')">
                                    @csrf
                                    <button class="rounded-lg bg-navy px-3 py-1.5 text-sm font-semibold text-white">Catat setoran</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <h2 class="mt-8 text-lg font-semibold text-navy">Sudah disetor</h2>
    @if ($sudah->isEmpty())
        <div class="mt-3 rounded-lg border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
            Belum ada setoran tercatat.
        </div>
    @else
        <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[480px] text-sm">
                <thead class="bg-slate-50 text-left text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Resi</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sudah as $s)
                        <tr class="border-t border-slate-200">
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($s->waktu)->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-3 font-semibold text-navy">{{ $s->no_resi }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp{{ number_format($s->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection