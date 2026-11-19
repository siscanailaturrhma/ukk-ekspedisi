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
    <div class="mx-auto min-h-screen w-full max-w-md bg-white sm:border-x sm:border-slate-200">
        @hasSection('header')
            @yield('header')
        @else
            <header class="sticky top-0 z-30 flex h-16 items-center border-b border-slate-100 bg-white/95 px-4 backdrop-blur">
                @if ($backUrl ?? false)
                    <a href="{{ $backUrl }}" class="mr-3 grid h-9 w-9 place-items-center rounded-lg border border-slate-200 text-dark-text" aria-label="Kembali">←</a>
                @endif
                <h1 class="text-base font-bold text-dark-text">@yield('title', 'Ekspedisi')</h1>
            </header>
        @endif

        <main class="pb-24">
            @if (session('sukses'))
                <div class="px-4 pt-4">
                    <x-ui.alert type="success" :message="session('sukses')" />
                </div>
            @endif
            @yield('content')
        </main>

        @if (isset($showBottomNav) && $showBottomNav)
            <nav class="fixed bottom-0 left-1/2 z-40 flex h-16 w-full max-w-md -translate-x-1/2 border-t border-slate-200 bg-white px-4" aria-label="Navigasi mobile">
                <a href="/api/paket" class="flex flex-1 flex-col items-center justify-center gap-1 text-xs text-slate-500">
                    <span class="text-lg">□</span>
                    Paket
                </a>
                <a href="/cek-resi" class="flex flex-1 flex-col items-center justify-center gap-1 text-xs text-slate-500">
                    <span class="text-lg">⌕</span>
                    Cek Resi
                </a>
                <a href="/ganti-password" class="flex flex-1 flex-col items-center justify-center gap-1 text-xs text-slate-500">
                    <span class="text-lg">⚙</span>
                    Akun
                </a>
            </nav>
        @endif
    </div>
</body>
</html>
