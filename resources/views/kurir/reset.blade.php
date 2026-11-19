@extends('layouts.panel')
@section('judul', 'Reset Password Kurir')
@section('isi')
<div class="max-w-md">
    <a href="/kurir" class="text-sm text-navy underline">&larr; Data Kurir</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">Reset Password {{ $k->kode }}</h1>
    <p class="text-sm text-slate-500">{{ $k->nama }}</p>

    <form method="POST" action="/kurir/{{ $k->id }}/reset-password" class="mt-4 space-y-4 rounded-xl border border-garis p-6">
        @csrf
        <div>
            <label class="block text-sm font-semibold">Password sementara baru (min. 8 karakter)</label>
            <input type="text" name="password" required class="mt-1 w-full rounded-lg border border-garis px-3 py-2 text-sm focus:border-aksen focus:outline-none">
            <p class="mt-1 text-xs text-slate-500">Kurir wajib menggantinya saat login berikutnya.</p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
            </div>
        @endif

        <div class="flex items-center gap-3">
            <button class="rounded-lg bg-navy px-5 py-2 text-sm font-semibold text-white hover:opacity-90">Reset</button>
            <a href="/kurir" class="text-sm text-navy underline">Batal</a>
        </div>
    </form>
</div>
@endsection