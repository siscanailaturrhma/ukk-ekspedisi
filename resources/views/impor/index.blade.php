@extends('layouts.panel')
@section('judul', 'Impor Data Awal')
@section('isi')
@php $hasil = session('hasil'); @endphp
<div class="max-w-4xl">
    <a href="/admin" class="text-sm text-navy underline">&larr; Beranda</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">Impor Data Awal</h1>
    <p class="text-sm text-slate-500">Unggah file CSV untuk memasukkan data pelanggan sekaligus.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
        <p class="font-semibold text-navy">Format file</p>
        <ul class="mt-1 list-disc pl-5">
            <li>Baris pertama berisi judul kolom: <b>nama, telepon, alamat</b>. Kolom alamat boleh dikosongkan.</li>
            <li>Maksimal 1000 baris dan ukuran file 2 MB.</li>
            <li>Nomor telepon dirapikan otomatis. Nomor yang sudah terdaftar dilewati.</li>
            <li>Baris yang salah tidak ikut diimpor, sisanya tetap masuk.</li>
        </ul>
        <a href="/impor/template" class="mt-2 inline-block font-semibold text-navy underline">Unduh template CSV</a>
    </div>

    <form method="POST" action="/impor" enctype="multipart/form-data" class="mt-4 rounded-lg border border-dashed border-slate-300 p-6">
        @csrf
        <label class="block text-sm font-semibold">Pilih file CSV</label>
        <input type="file" name="file" accept=".csv,text/csv" required
               class="mt-2 block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-navy file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
        <button class="mt-4 rounded-lg bg-navy px-5 py-2 text-sm font-semibold text-white">Impor Data</button>
    </form>

    @if ($hasil)
        <h2 class="mt-8 text-lg font-semibold text-navy">Hasil impor</h2>
        <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-lg border border-slate-200 p-4">
                <p class="text-xs text-slate-500">Berhasil diimpor</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $hasil['berhasil'] }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-4">
                <p class="text-xs text-slate-500">Dilewati (sudah terdaftar)</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $hasil['dilewati'] }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-4">
                <p class="text-xs text-slate-500">Gagal</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ count($hasil['gagal']) }}</p>
            </div>
        </div>

        @if (count($hasil['gagal']))
            <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full min-w-[420px] text-sm">
                    <thead class="bg-slate-50 text-left text-xs text-slate-500">
                        <tr><th class="px-4 py-3">Baris</th><th class="px-4 py-3">Alasan</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($hasil['gagal'] as [$no, $alasan])
                            <tr class="border-t border-slate-200">
                                <td class="px-4 py-3 font-semibold">{{ $no }}</td>
                                <td class="px-4 py-3 text-red-700">{{ $alasan }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif
</div>
@endsection