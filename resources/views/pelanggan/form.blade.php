<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pelanggan</title></head>
<body style="font-family:sans-serif;max-width:420px;margin:40px auto">
    <h1>{{ $p->exists ? 'Ubah' : 'Tambah' }} Pelanggan</h1>
    <form method="POST" action="{{ $p->exists ? '/pelanggan/'.$p->id : '/pelanggan' }}">
        @csrf
        @if ($p->exists) @method('PUT') @endif

        <p>Nama<br><input name="nama" value="{{ old('nama', $p->nama) }}" required style="width:100%"></p>
        <p>Telepon<br><input name="telepon" value="{{ old('telepon', $p->telepon) }}" required style="width:100%"></p>
        <p>Alamat (opsional)<br><input name="alamat" value="{{ old('alamat', $p->alamat) }}" style="width:100%"></p>

        @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach
        <button>Simpan</button> <a href="/pelanggan">Batal</a>
    </form>
</body>
</html>