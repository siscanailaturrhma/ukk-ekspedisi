<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ekspedisi') · Ekspedisi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-dark-text">
    @php
        $role = auth()->user()?->role;
        $isAdmin = $role === 'ADMIN';
    @endphp

    <div class="min-h-screen lg:flex">
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-navy lg:flex">
            <a href="/dashboard" class="flex h-20 items-center gap-3 px-6 text-white">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-lg font-bold">E</span>
                <span>
                    <span class="block text-base font-bold tracking-wide">Ekspedisi</span>
                    <span class="block text-xs text-white/60">{{ $isAdmin ? 'Admin' : 'Manajer' }}</span>
                </span>
            </a>

            <nav class="flex-1 space-y-1 px-3 py-5" aria-label="Navigasi utama">
                <a href="{{ $isAdmin ? '/admin' : '/manajer' }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <span class="h-2 w-2 rounded-full bg-sky"></span>
                    Dashboard
                </a>

                @if ($isAdmin)
                    <a href="/paket" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                        <span class="h-2 w-2 rounded-full bg-white/40"></span>
                        Paket
                    </a>
                    <a href="/setoran" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                        <span class="h-2 w-2 rounded-full bg-white/40"></span>
                        Setoran COD
                    </a>
                @endif

                @if (!$isAdmin)
                    <a href="/laporan" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                        <span class="h-2 w-2 rounded-full bg-white/40"></span>
                        Laporan
                    </a>
                @endif

                <a href="/pelanggan" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <span class="h-2 w-2 rounded-full bg-white/40"></span>
                    Pelanggan
                </a>
                <a href="/kurir" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <span class="h-2 w-2 rounded-full bg-white/40"></span>
                    Kurir
                </a>
                <a href="/tarif" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <span class="h-2 w-2 rounded-full bg-white/40"></span>
                    Tarif Zona
                </a>
            </nav>

            <div class="border-t border-white/10 p-4">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-left text-sm font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1 lg:pl-64">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
                    <div class="min-w-0">
                        <h1 class="truncate text-base font-bold text-dark-text sm:text-lg">@yield('page-title', 'Beranda')</h1>
                    </div>

                    <details class="relative lg:hidden">
                        <summary class="grid h-10 w-10 cursor-pointer list-none place-items-center rounded-lg border border-slate-200 text-dark-text">☰</summary>
                        <div class="absolute right-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                            <a href="/dashboard" class="block rounded-lg px-3 py-2 text-sm hover:bg-light-blue">Dashboard</a>
                            <a href="/pelanggan" class="block rounded-lg px-3 py-2 text-sm hover:bg-light-blue">Pelanggan</a>
                            <a href="/kurir" class="block rounded-lg px-3 py-2 text-sm hover:bg-light-blue">Kurir</a>
                            <a href="/tarif" class="block rounded-lg px-3 py-2 text-sm hover:bg-light-blue">Tarif</a>
                            @if ($isAdmin)
                                <a href="/paket" class="block rounded-lg px-3 py-2 text-sm hover:bg-light-blue">Paket</a>
                                <a href="/setoran" class="block rounded-lg px-3 py-2 text-sm hover:bg-light-blue">Setoran COD</a>
                            @else
                                <a href="/laporan" class="block rounded-lg px-3 py-2 text-sm hover:bg-light-blue">Laporan</a>
                            @endif
                        </div>
                    </details>

                    <div class="hidden items-center gap-3 sm:flex">
                        <div class="text-right">
                            <p class="text-sm font-semibold text-dark-text">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ $role }}</p>
                        </div>
                        <a href="/ganti-password" class="grid h-10 w-10 place-items-center rounded-full bg-light-blue text-sm font-bold text-navy" title="Ganti password">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </a>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1440px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if (session('sukses'))
                    <x-ui.alert type="success" :message="session('sukses')" class="mb-5" />
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
