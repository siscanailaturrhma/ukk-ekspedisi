<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>{{ $judul }}</title></head>
<body style="font-family:sans-serif;max-width:700px;margin:40px auto">
    <p>
        {{ auth()->user()->name }} ({{ auth()->user()->role }}) |
        <a href="/ganti-password">Ganti password</a> |
        <form method="POST" action="/logout" style="display:inline">@csrf <button>Keluar</button></form>
    </p>
    @if (session('sukses')) <p style="color:green">{{ session('sukses') }}</p> @endif
    <h1>{{ $judul }}</h1>
    <ul>
        @if (auth()->user()->role === 'ADMIN')
            <li><a href="/paket">Paket</a></li>
            <li><a href="/setoran">Setoran COD</a></li>
        @endif
        @if (auth()->user()->role === 'MANAJER')
            <li><a href="/laporan">Laporan</a></li>
            <li><a href="/tarif">Tarif zona</a></li>
        @endif
        <li><a href="/pelanggan">Pelanggan</a></li>
        <li><a href="/kurir">Kurir</a></li>
    </ul>
</body>
</html>