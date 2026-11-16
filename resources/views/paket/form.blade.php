<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Input Paket</title></head>
<body style="font-family:sans-serif;max-width:480px;margin:40px auto">
    <p><a href="/paket">&larr; Daftar paket</a></p>
    <h1>Input Paket</h1>
    <form method="POST" action="/paket" id="formPaket">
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

        @php $tampilManual = $errors->has('zona_manual') || old('zona_manual'); @endphp
        <p id="zonaBox" @if (!$tampilManual) hidden @endif>Zona<br>
            <select name="zona_manual" id="zonaManual" style="width:100%" @disabled(!$tampilManual)>
                <option value="">-- pilih zona --</option>
                @foreach ($zonaList as $z)
                    <option value="{{ $z->zona }}" @selected(old('zona_manual') == $z->zona)>Zona {{ $z->zona }}: {{ $z->nama_zona }} (manual)</option>
                @endforeach
            </select>
            <small>Zona kota ini tidak ditemukan otomatis. Pilih manual, lalu klik Cek lagi.</small>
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

        <p><button type="button" id="cekZona">Cek zona &amp; biaya</button></p>
        <div id="hasilPratinjau"></div>

        @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach
        <button>Simpan</button> <a href="/paket">Batal</a>
    </form>

<script>
(function () {
    const f = document.getElementById('formPaket');
    const tombol = document.getElementById('cekZona');
    const hasil = document.getElementById('hasilPratinjau');
    const box = document.getElementById('zonaBox');
    const pilih = document.getElementById('zonaManual');
    const rp = n => 'Rp' + Number(n).toLocaleString('id-ID');

    function pesan(teks) {
        hasil.innerHTML = '';
        const d = document.createElement('p');
        d.style.color = '#b91c1c';
        d.textContent = teks;
        hasil.appendChild(d);
    }

    // Kota diganti -> sembunyikan lagi zona manual (kota baru bisa saja dikenal otomatis).
    f.kota_tujuan.addEventListener('input', () => {
        hasil.innerHTML = '';
        box.hidden = true;
        pilih.disabled = true;
        pilih.value = '';
    });

    ['berat', 'layanan', 'nilai_cod', 'is_cod', 'zona_manual'].forEach(n =>
        f[n].addEventListener('input', () => { hasil.innerHTML = ''; }));

    tombol.addEventListener('click', async () => {
        const data = {
            kota_tujuan: f.kota_tujuan.value,
            berat: f.berat.value,
            layanan: f.layanan.value,
            zona_manual: pilih.disabled ? '' : pilih.value,
        };
        if (f.is_cod.checked && f.nilai_cod.value) data.nilai_cod = f.nilai_cod.value;

        hasil.textContent = 'Memeriksa...';
        try {
            const res = await fetch('/paket/cek-zona', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify(data),
            });
            const j = await res.json();

            if (res.status === 422) {
                pesan(Object.values(j.errors).flat().join(' '));
                return;
            }
            if (!j.zona_ditemukan) {
                box.hidden = false;
                pilih.disabled = false;
                pesan('Zona tidak ditemukan otomatis. Pilih zona manual di atas, lalu klik Cek lagi.');
                return;
            }
            hasil.innerHTML = `
                <table border="1" cellpadding="6" style="border-collapse:collapse;width:100%;margin-bottom:12px">
                    <tr><td colspan="2">${j.zona}${j.manual ? ' (manual)' : ''} &middot; ${rp(j.tarif_per_kg)}/kg</td></tr>
                    <tr><td>Ongkir</td><td align="right">${rp(j.ongkir)}</td></tr>
                    <tr><td>Biaya COD</td><td align="right">${rp(j.biaya_cod)}</td></tr>
                    <tr><td><b>Total dibayar pengirim</b></td><td align="right"><b>${rp(j.total)}</b></td></tr>
                </table>`;
        } catch (err) {
            pesan('Gagal menghubungi server. Coba lagi.');
        }
    });
})();
</script>
</body>
</html>