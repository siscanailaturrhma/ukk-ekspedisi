<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-ink">
<header class="border-b border-garis px-6 py-4 font-bold tracking-wide text-navy">PKE / EKSPEDISI</header>

<div class="grid min-h-[calc(100vh-57px)] md:grid-cols-2">
    <section class="flex flex-col justify-center bg-navy p-10 text-white">
        <p class="text-sm font-bold tracking-wide text-blue-200">PKE / EKSPEDISI</p>
        <h1 class="mt-3 text-3xl font-bold">Priangan Kilat Express</h1>
        <p class="mt-4 max-w-sm text-sm text-blue-100">Kelola paket, kurir, COD, dan laporan pengiriman dalam satu tempat.</p>
    </section>

    <section class="flex items-center p-8 md:p-14">
        <form method="POST" action="/login" class="w-full max-w-md">
            @csrf
            <h2 class="text-2xl font-bold text-navy">Masuk</h2>
            <p class="mb-5 text-sm text-slate-500">Untuk Admin dan Manajer</p>

            @error('email')
                <div class="mb-4 rounded-lg border border-dashed border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
            @enderror

            <label for="email" class="block text-sm font-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="nama@pke.co.id"
                   class="mb-4 mt-1 w-full rounded-lg border border-garis px-3 py-2.5 text-sm focus:border-aksen focus:outline-none">

            <label for="password" class="block text-sm font-semibold">Password</label>
            <input id="password" type="password" name="password" required
                   class="mb-5 mt-1 w-full rounded-lg border border-garis px-3 py-2.5 text-sm focus:border-aksen focus:outline-none">

            <button class="w-full rounded-lg bg-navy py-2.5 text-sm font-semibold text-white hover:opacity-90">Masuk</button>
            <p class="mt-4 text-xs text-slate-500">Pelanggan tidak perlu login. <a href="/cek-resi" class="text-navy underline">Cek resi</a> tersedia di halaman publik.</p>
        </form>
    </section>
</div>
</body>
</html>