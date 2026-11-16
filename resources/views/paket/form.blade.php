<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Input Paket</title></head>
<body style="font-family:sans-serif;max-width:480px;margin:40px auto">
    <p><a href="/paket">&larr; Daftar paket</a></p>
    <h1>Input Paket</h1>
    <form method="POST" action="/paket">
        @csrf

        <p>Pengirim<br>
            <select name="pelanggan_id" required style="width:100%">
                <option value="">-- pilih pelanggan --</option>
                @foreach ($pelanggan as $p)
                    <option value="{{ $p->id }}" @selected(old('pelanggan_id') == $p->id)>{{ $p->nama }} ({{ $p->telepon }})</option>
                @endforeach
            </select>
        </p>

        <p>Nama penerima<br><input name="nama_penerima" value="{{ old('nama_penerima') }}" required style="width:100%"></p>
        <p>Telepon penerima<br><input name="telepon_penerima" value="{{ old('telepon_penerima') }}" required style="width:100%"></p>
        <p>Alamat penerima (opsional)<br><input name="alamat_penerima" value="{{ old('alamat_penerima') }}" style="width:100%"></p>
        <p>Kota tujuan<br><input name="kota_tujuan" value="{{ old('kota_tujuan') }}" required style="width:100%"></p>

        <p>Zona<br>
            <select name="zona_manual" style="width:100%">
                <option value="">Otomatis dari kota tujuan</option>
                @foreach ($zonaList as $z)
                    <option value="{{ $z->zona }}" @selected(old('zona_manual') == $z->zona)>Zona {{ $z->zona }}: {{ $z->nama_zona }} (manual)</option>
                @endforeach
            </select>
            <small>Pilih manual hanya bila zona tidak bisa ditentukan otomatis.</small>
        </p>

        <p>Berat (kg)<br><input name="berat" type="number" step="0.01" min="0.01" value="{{ old('berat') }}" required style="width:100%"></p>

        <p>Layanan<br>
            <select name="layanan" style="width:100%">
                <option value="REGULER" @selected(old('layanan') === 'REGULER')>Reguler</option>
                <option value="EXPRESS" @selected(old('layanan') === 'EXPRESS')>Express (+50%)</option>
            </select>
        </p>

        <p><label><input type="checkbox" name="is_cod" value="1" @checked(old('is_cod'))> Paket COD</label></p>
        <p>Nilai COD (Rp, isi bila COD)<br><input name="nilai_cod" type="number" min="1" value="{{ old('nilai_cod') }}" style="width:100%"></p>

        @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach
        <button>Simpan</button> <a href="/paket">Batal</a>
    </form>
</body>
</html>