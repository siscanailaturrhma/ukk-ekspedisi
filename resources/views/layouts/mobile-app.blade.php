<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ekspedisi') · Ekspedisi</title>
    <link rel="stylesheet" href="{{ asset('css/foundation.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-dark-text">
    <div class="mx-auto min-h-screen w-full max-w-md bg-white shadow-sm sm:border-x sm:border-slate-200">
        <header class="sticky top-0 z-30 flex h-16 items-center border-b border-slate-100 bg-white/95 px-4 backdrop-blur">
            @if ($backUrl ?? false)
                <a href="{{ $backUrl }}" class="mr-3 grid h-9 w-9 place-items-center rounded-lg border border-slate-200" aria-label="Kembali">←</a>
            @endif
            <h1 class="text-base font-bold text-dark-text">@yield('title', 'Ekspedisi')</h1>
        </header>
        <main class="pb-6">
            @if (session('sukses'))
                <div class="px-4 pt-4"><x-ui.alert type="success" :message="session('sukses')" /></div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
