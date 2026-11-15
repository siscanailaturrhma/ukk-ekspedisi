<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pelanggan</title></head>
<body style="font-family:sans-serif;max-width:800px;margin:40px auto">
    <p><a href="/dashboard">&larr; Beranda</a></p>
    <h1>Pelanggan</h1>
    @if (session('sukses')) <p style="color:green">{{ session('sukses') }}</p> @endif

    @if (auth()->user()->role === 'ADMIN')
        <p><a href="/pelanggan/tambah">+ Tambah pelanggan</a></p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <tr>
            <th>Nama</th><th>Telepon</th><th>Alamat</th>
            @if (auth()->user()->role === 'ADMIN') <th></th> @endif
        </tr>
        @forelse ($daftar as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->telepon }}</td>
                <td>{{ $p->alamat }}</td>
                @if (auth()->user()->role === 'ADMIN')
                    <td><a href="/pelanggan/{{ $p->id }}/ubah">Ubah</a></td>
                @endif
            </tr>
        @empty
            <tr><td colspan="4">Belum ada pelanggan.</td></tr>
        @endforelse
    </table>
</body>
</html>