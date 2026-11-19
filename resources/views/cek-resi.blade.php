<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Resi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-ink">
<main class="mx-auto my-8 max-w-[420px] px-4">
    <div class="rounded-xl border border-garis p-6">
        <h1 class="text-2xl font-bold">Cek Resi</h1>
        <p class="text-sm text-slate-500">Lacak kiriman Anda</p>

        <form method="GET" action="/cek-resi" class="mt-5">
            <label for="resi" class="block text-sm font-semibold">Nomor resi</label>
            <input id="resi" name="resi" value="{{ $resi }}" placeholder="PKE-YYMMDD-0001" required maxlength="30"
                   class="mt-1 w-full rounded-lg border border-garis px-3 py-2.5 text-sm focus:border-aksen focus:outline-none">
            <button class="mt-3 w-full rounded-lg bg-navy py-2.5 text-sm font-semibold text-white hover:opacity-90">Lacak Paket</button>
        </form>

        @if ($dicari && !$hasil)
            <p class="mt-4 text-sm text-red-700">Nomor resi tidak ditemukan.</p>
        @endif

        @if ($hasil)
            <h2 class="mt-6 font-bold">Hasil pelacakan</h2>
            <p class="mt-2 font-bold text-navy">{{ $hasil['no_resi'] }}</p>
            <span class="mt-1 inline-block rounded-full border border-garis bg-pale px-3 py-0.5 text-xs font-semibold text-navy">{{ $hasil['status'] }}</span>

            <ol class="ml-1 mt-5 border-l-2 border-navy pl-5">
                @foreach ($hasil['riwayat'] as $h)
                    <li class="relative mb-5">
                        <span class="absolute -left-[28px] top-1 h-3.5 w-3.5 rounded-full bg-navy"></span>
                        <p class="font-semibold">{{ $h['status'] }}</p>
                        <p class="text-xs text-slate-500">{{ $h['waktu'] }}@if ($h['catatan']) &bull; {{ $h['catatan'] }}@endif</p>
                    </li>
                @endforeach
            </ol>

            <p class="text-xs text-slate-500">Telepon penerima: {{ $hasil['telepon'] }}</p>
        @endif
    </div>
</main>
</body>
</html>