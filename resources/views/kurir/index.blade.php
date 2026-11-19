<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kurir</title></head>
<body style="font-family:sans-serif;max-width:900px;margin:40px auto">
    <p><a href="/dashboard">&larr; Beranda</a></p>
    <h1>Kurir</h1>
    @if (session('sukses')) <p style="color:green">{{ session('sukses') }}</p> @endif
    @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach

    @if (auth()->user()->role === 'ADMIN')
        <p><a href="/kurir/tambah">+ Tambah kurir</a></p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <tr>
            <th>Kode</th><th>Nama</th><th>Telepon</th><th>Status</th>
            @if (auth()->user()->role === 'ADMIN') <th>Aksi</th> @endif
        </tr>
        @forelse ($daftar as $k)
            <tr>
                <td>{{ $k->kode }}</td>
                <td>{{ $k->nama }}</td>
                <td>{{ $k->telepon }}</td>
                <td>{{ $k->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                @if (auth()->user()->role === 'ADMIN')
                    <td>
                        <a href="/kurir/{{ $k->id }}/ubah">Ubah</a> |
                        <a href="/kurir/{{ $k->id }}/reset-password">Reset password</a> |
                        <form method="POST" action="/kurir/{{ $k->id }}/status" style="display:inline">
                            @csrf
                            {{-- Tujuan tombol ini: 0 = nonaktifkan, 1 = aktifkan --}}
                            <input type="hidden" name="aktif" value="{{ $k->aktif ? 0 : 1 }}">
                            <button>{{ $k->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="5">Belum ada kurir.</td></tr>
        @endforelse
    </table>
</body>
</html>