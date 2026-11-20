<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'PKE / Ekspedisi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-ink">
@php
    $peran = auth()->user()->role;
    $menu = $peran === 'MANAJER'
        ? [['Dashboard', '/manajer'], ['Laporan', '/laporan'], ['Rekap COD', '/rekap-cod'], ['Tarif', '/tarif'], ['Data Pelanggan', '/pelanggan'], ['Data Kurir', '/kurir']]
        : [['Dashboard', '/admin'], ['Data Paket', '/paket'], ['Penugasan Kurir', '/penugasan'], ['Data Kurir', '/kurir'], ['COD / Setoran', '/setoran'], ['Data Pelanggan', '/pelanggan'], ['Tarif', '/tarif'], ['Impor Data Awal', '/impor']];
@endphp

<header class="flex items-center justify-between border-b border-garis px-6 py-4">
    <span class="font-bold tracking-wide text-navy">PKE / EKSPEDISI</span>
    <div class="flex items-center gap-4 text-sm">
        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
        <a href="/cek-resi" class="rounded-full border border-garis px-3 py-1 font-semibold text-navy hover:bg-pale">Cek Resi</a>
    </div>
</header>

<div class="md:flex md:min-h-[calc(100vh-61px)]">
    <aside class="border-b border-garis bg-sisi p-3 md:flex md:w-56 md:shrink-0 md:flex-col md:justify-between md:border-b-0 md:border-r">
        <nav class="flex gap-1 overflow-x-auto md:flex-col md:overflow-visible">
            @foreach ($menu as [$nama, $url])
                @php $aktif = request()->is(trim($url, '/')) || request()->is(trim($url, '/') . '/*'); @endphp
                <a href="{{ $url }}"
                   class="whitespace-nowrap rounded-lg px-4 py-2.5 text-sm {{ $aktif ? 'bg-navy font-semibold text-white' : 'hover:bg-pale' }}">
                    {{ $nama }}
                </a>
            @endforeach
        </nav>

        <div class="mt-3 space-y-1 text-xs md:mt-0">
            <p>Peran: {{ $peran === 'MANAJER' ? 'Manajer' : 'Admin' }}</p>
            <a href="/ganti-password" class="block text-navy underline">Ganti Password</a>
            <form method="POST" action="/logout">
                @csrf
                <button class="text-navy underline">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="min-w-0 flex-1 p-6">
        @if (session('sukses'))
            <div class="mb-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('sukses') }}</div>
        @endif
        @yield('isi')
    </main>
</div>
</body>
</html>