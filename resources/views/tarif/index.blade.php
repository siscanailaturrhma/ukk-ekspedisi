@extends('layouts.panel')
@section('judul', 'Tarif Zona')
@section('isi')
@php $manajer = auth()->user()->role === 'MANAJER'; @endphp
<div class="max-w-3xl">
    <a href="{{ $manajer ? '/manajer' : '/admin' }}" class="text-sm text-navy underline">&larr; Beranda</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">Tarif Zona</h1>
    <p class="text-sm text-slate-500">Tarif per kilogram untuk setiap zona pengiriman.</p>

    @if (session('sukses'))
        <div class="mt-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
        <p>Perubahan tarif hanya berlaku untuk paket baru. Paket yang sudah tercatat tetap memakai tarif saat diinput.</p>
        @unless ($manajer)
            <p class="mt-1 font-semibold text-navy">Tarif hanya dapat diubah oleh Manajer.</p>
        @endunless
    </div>

    <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
        <table class="w-full min-w-[600px] text-sm">
            <thead class="bg-slate-50 text-left text-xs text-slate-500">
                <tr>
                    <th class="px-4 py-3">Zona</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Tarif per kg (Rp)</th>
                    <th class="px-4 py-3">Terakhir diubah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftar as $z)
                    <tr class="border-t border-slate-200">
                        <td class="px-4 py-3 font-semibold text-navy">{{ $z->zona }}</td>
                        <td class="px-4 py-3">{{ $z->nama_zona }}</td>
                        <td class="px-4 py-3">
                            @if ($manajer)
                                <form method="POST" action="/tarif/{{ $z->zona }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input name="tarif_per_kg" type="number" min="1" value="{{ $z->tarif_per_kg }}" required class="w-32 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                                    <button class="rounded-lg bg-navy px-3 py-1.5 text-sm font-semibold text-white">Simpan</button>
                                </form>
                            @else
                                <span class="font-semibold">Rp{{ number_format($z->tarif_per_kg, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-500">
                            @if ($z->pengubah)
                                {{ $z->pengubah }}, {{ \Carbon\Carbon::parse($z->updated_at)->format('d-m-Y H:i') }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection