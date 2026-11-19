@extends('layouts.panel')
@section('judul', 'Ganti Password')
@section('isi')
    <div class="max-w-[420px]">
        <h1 class="text-2xl font-bold text-navy">Ganti Password</h1>
        <form method="POST" action="/ganti-password" class="mt-4 rounded-xl border border-garis p-6">
            @csrf
            <label class="block text-sm font-semibold" for="password_lama">Password lama</label>
            <input id="password_lama" type="password" name="password_lama" required class="mb-4 mt-1 w-full rounded-lg border border-garis px-3 py-2.5 text-sm">

            <label class="block text-sm font-semibold" for="password_baru">Password baru</label>
            <input id="password_baru" type="password" name="password_baru" required class="mb-4 mt-1 w-full rounded-lg border border-garis px-3 py-2.5 text-sm">

            <label class="block text-sm font-semibold" for="password_baru_confirmation">Konfirmasi password baru</label>
            <input id="password_baru_confirmation" type="password" name="password_baru_confirmation" required class="mb-4 mt-1 w-full rounded-lg border border-garis px-3 py-2.5 text-sm">

            @foreach ($errors->all() as $e)
                <p class="mb-2 text-sm text-red-700">{{ $e }}</p>
            @endforeach

            <button class="w-full rounded-lg bg-navy py-2.5 text-sm font-semibold text-white hover:opacity-90">Simpan password</button>
            <p class="mt-3 text-xs text-slate-500">Minimal 8 karakter dan harus sama dengan konfirmasi.</p>
        </form>
    </div>
@endsection