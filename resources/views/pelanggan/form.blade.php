<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kurir</title></head>
<body style="font-family:sans-serif;max-width:420px;margin:40px auto">
    <h1>{{ $k->exists ? 'Ubah' : 'Tambah' }} Kurir {{ $k->kode }}</h1>
    <form method="POST" action="{{ $k->exists ? '/kurir/'.$k->id : '/kurir' }}">
        @csrf
        @if ($k->exists) @method('PUT') @endif

        <p>Nama<br><input name="nama" value="{{ old('nama', $k->nama) }}" required style="width:100%"></p>
        <p>Telepon<br><input name="telepon" value="{{ old('telepon', $k->telepon) }}" required style="width:100%"></p>

        @unless ($k->exists)
            <p>Password sementara (min. 8 karakter)<br><input type="text" name="password" required style="width:100%"></p>
            <p><small>Kode kurir dibuat otomatis. Kurir wajib mengganti password saat login pertama.</small></p>
        @endunless

        @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach
        <button>Simpan</button> <a href="/kurir">Batal</a>
    </form>
</body>
</html>