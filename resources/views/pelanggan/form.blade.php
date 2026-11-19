@extends('layouts.panel')
@section('judul', $p->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan')
@section('isi')
@php $in = 'mt-1 w-full rounded-lg border border-garis px-3 py-2 text-sm focus:border-aksen focus:outline-none'; @endphp
<div class="max-w-md">
    <a href="/pelanggan" class="text-sm text-navy underline">&larr; Data Pelanggan</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">{{ $p->exists ? 'Ubah' : 'Tambah' }} Pelanggan</h1>

    <form method="POST" action="{{ $p->exists ? '/pelanggan/'.$p->id : '/pelanggan' }}" class="mt-4 space-y-4 rounded-xl border border-garis p-6">
        @csrf
        @if ($p->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold">Nama</label>
            <input name="nama" value="{{ old('nama', $p->nama) }}" required class="{{ $in }}">
        </div>
        <div>
            <label class="block text-sm font-semibold">Telepon</label>
            <input name="telepon" value="{{ old('telepon', $p->telepon) }}" required class="{{ $in }}">
        </div>
        <div>
            <label class="block text-sm font-semibold">Alamat (opsional)</label>
            <input name="alamat" value="{{ old('alamat', $p->alamat) }}" class="{{ $in }}">
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
            </div>
        @endif

        <div class="flex items-center gap-3">
            <button class="rounded-lg bg-navy px-5 py-2 text-sm font-semibold text-white hover:opacity-90">Simpan</button>
            <a href="/pelanggan" class="text-sm text-navy underline">Batal</a>
        </div>
    </form>
</div>
@endsection