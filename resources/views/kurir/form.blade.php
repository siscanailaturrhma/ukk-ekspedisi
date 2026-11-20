@extends('layouts.panel')
@section('judul', ($k->exists ? 'Ubah' : 'Tambah') . ' Kurir')
@section('isi')
@php $in = 'mt-1 w-full rounded-lg border border-garis px-3 py-2 text-sm'; @endphp
<div class="max-w-md">
    <a href="/kurir" class="text-sm text-navy underline">&larr; Data Kurir</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">{{ $k->exists ? 'Ubah' : 'Tambah' }} Kurir {{ $k->kode }}</h1>
    <p class="text-sm text-slate-500">
        {{ $k->exists ? 'Perbarui nama dan nomor telepon kurir.' : 'Isi data kurir baru. Kode kurir dibuat otomatis.' }}
    </p>

    <form method="POST" action="{{ $k->exists ? '/kurir/'.$k->id : '/kurir' }}" class="mt-4 space-y-4">
        @csrf
        @if ($k->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold">Nama</label>
            <input name="nama" value="{{ old('nama', $k->nama) }}" required class="{{ $in }}">
        </div>

        <div>
            <label class="block text-sm font-semibold">Telepon</label>
            <input name="telepon" value="{{ old('telepon', $k->telepon) }}" required class="{{ $in }}">
            <p class="mt-1 text-xs text-slate-500">Contoh: 0812xxxxxxx. Nomor dirapikan otomatis saat disimpan.</p>
        </div>

        @unless ($k->exists)
            <div>
                <label class="block text-sm font-semibold">Password sementara (min. 8 karakter)</label>
                <input type="text" name="password" required class="{{ $in }}">
                <p class="mt-1 text-xs text-slate-500">Kurir wajib menggantinya saat login pertama.</p>
            </div>
        @endunless

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
            </div>
        @endif

        <div class="flex items-center gap-3">
            <button class="rounded-lg bg-navy px-5 py-2 text-sm font-semibold text-white hover:opacity-90">Simpan</button>
            <a href="/kurir" class="text-sm text-navy underline">Batal</a>
        </div>
    </form>
</div>
@endsection