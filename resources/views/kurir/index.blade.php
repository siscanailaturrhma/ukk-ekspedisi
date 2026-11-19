@extends('layouts.panel')
@section('judul', 'Data Kurir')
@section('isi')
@php $admin = auth()->user()->role === 'ADMIN'; @endphp
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-navy">Data Kurir</h1>
        @unless ($admin)
            <p class="text-sm text-slate-500">Hanya dapat dilihat. Perubahan data dilakukan Admin.</p>
        @endunless
    </div>
    @if ($admin)
        <a href="/kurir/tambah" class="rounded-lg bg-navy px-4 py-2 text-sm font-semibold text-white hover:opacity-90">+ Tambah Kurir</a>
    @endif
</div>

@if ($errors->any())
    <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
        @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
    </div>
@endif

<div class="overflow-x-auto rounded-xl border border-garis">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-garis bg-sisi">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Telepon</th>
                <th class="px-4 py-3">Status</th>
                @if ($admin) <th class="px-4 py-3">Aksi</th> @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $k)
                <tr class="border-b border-garis last:border-0">
                    <td class="whitespace-nowrap px-4 py-3 font-semibold">{{ $k->kode }}</td>
                    <td class="px-4 py-3">{{ $k->nama }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $k->telepon }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-block rounded-full border border-garis px-3 py-0.5 text-xs font-semibold {{ $k->aktif ? 'bg-pale text-navy' : 'bg-slate-100 text-slate-500' }}">
                            {{ $k->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    @if ($admin)
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="/kurir/{{ $k->id }}/ubah" class="font-semibold text-navy underline">Ubah</a>
                                <a href="/kurir/{{ $k->id }}/reset-password" class="font-semibold text-navy underline">Reset password</a>
                                <form method="POST" action="/kurir/{{ $k->id }}/status">
                                    @csrf
                                    <button class="rounded-lg border border-garis px-3 py-1 text-xs font-semibold text-navy hover:bg-pale">{{ $k->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $admin ? 5 : 4 }}" class="px-4 py-6 text-center text-slate-500">Belum ada kurir.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection