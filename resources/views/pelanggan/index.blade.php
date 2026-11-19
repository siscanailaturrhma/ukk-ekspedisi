@extends('layouts.panel')
@section('judul', 'Data Pelanggan')
@section('isi')
@php $admin = auth()->user()->role === 'ADMIN'; @endphp
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-navy">Data Pelanggan</h1>
        @unless ($admin)
            <p class="text-sm text-slate-500">Hanya dapat dilihat. Perubahan data dilakukan Admin.</p>
        @endunless
    </div>
    @if ($admin)
        <a href="/pelanggan/tambah" class="rounded-lg bg-navy px-4 py-2 text-sm font-semibold text-white hover:opacity-90">+ Tambah Pelanggan</a>
    @endif
</div>

<div class="overflow-x-auto rounded-xl border border-garis">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-garis bg-sisi">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Telepon</th>
                <th class="px-4 py-3">Alamat</th>
                @if ($admin) <th class="px-4 py-3"></th> @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $p)
                <tr class="border-b border-garis last:border-0">
                    <td class="px-4 py-3">{{ $p->nama }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $p->telepon }}</td>
                    <td class="px-4 py-3">{{ $p->alamat }}</td>
                    @if ($admin)
                        <td class="px-4 py-3"><a href="/pelanggan/{{ $p->id }}/ubah" class="font-semibold text-navy underline">Ubah</a></td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $admin ? 4 : 3 }}" class="px-4 py-6 text-center text-slate-500">Belum ada pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection