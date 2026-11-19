@extends('layouts.panel')
@section('judul', 'Input Paket')
@section('isi')
@php
    $in = 'mt-1 w-full rounded-lg border border-garis px-3 py-2 text-sm focus:border-aksen focus:outline-none';
    $tampilManual = $errors->has('zona_manual') || old('zona_manual');
@endphp
<div class="max-w-xl">
    <a href="/paket" class="text-sm text-navy underline">&larr; Daftar paket</a>
    <h1 class="mt-2 text-2xl font-bold text-navy">Input Paket</h1>

    <form method="POST" action="/paket" id="formPaket" class="mt-4 space-y-4 rounded-xl border border-garis p-6">
        @csrf

        <div>
            <label for="pelanggan_id" class="block text-sm font-semibold">Pengirim</label>
            <select id="pelanggan_id" name="pelanggan_id" required class="{{ $in }}">
                <option value="">-- pilih pelanggan --</option>
                @foreach ($pelanggan as $p)
                    <option value="{{ $p->id }}" @selected(old('pelanggan_id') == $p->id)>{{ $p->nama }} ({{ $p->telepon }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold">Nama penerima</label>
            <input name="nama_penerima" value="{{ old('nama_penerima') }}" required class="{{ $in }}">
        </div>
        <div>
            <label class="block text-sm font-semibold">Telepon penerima</label>
            <input name="telepon_penerima" value="{{ old('telepon_penerima') }}" required class="{{ $in }}">
        </div>
        <div>
            <label class="block text-sm font-semibold">Alamat penerima (opsional)</label>
            <input name="alamat_penerima" value="{{ old('alamat_penerima') }}" class="{{ $in }}">
        </div>
        <div>
            <label class="block text-sm font-semibold">Kota tujuan</label>
            <input name="kota_tujuan" value="{{ old('kota_tujuan') }}" required class="{{ $in }}">
        </div>

        <div id="zonaBox" @if (!$tampilManual) hidden @endif>
            <label class="block text-sm font-semibold">Zona</label>
            <select name="zona_manual" id="zonaManual" class="{{ $in }}" @disabled(!$tampilManual)>
                <option value="">-- pilih zona --</option>
                @foreach ($zonaList as $z)
                    <option value="{{ $z->zona }}" @selected(old('zona_manual') == $z->zona)>Zona {{ $z->zona }}: {{ $z->nama_zona }} (manual)</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Zona kota ini tidak ditemukan otomatis. Pilih manual, lalu klik Cek lagi.</p>
        </div>

        <div>
            <label class="block text-sm font-semibold">Berat (kg)</label>
            <input name="berat" type="number" step="0.01" min="0.01" value="{{ old('berat') }}" required class="{{ $in }}">
        </div>

        <div>
            <label class="block text-sm font-semibold">Layanan</label>
            <select name="layanan" class="{{ $in }}">
                <option value="REGULER" @selected(old('layanan') === 'REGULER')>Reguler</option>
                <option value="EXPRESS" @selected(old('layanan') === 'EXPRESS')>Express (+50%)</option>
            </select>
        </div>

        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_cod" value="1" @checked(old('is_cod'))> Paket COD
        </label>
        <div>
            <label class="block text-sm font-semibold">Nilai COD (Rp, isi bila COD)</label>
            <input name="nilai_cod" type="number" min="1" value="{{ old('nilai_cod') }}" class="{{ $in }}">
        </div>

        <button type="button" id="cekZona" class="rounded-lg border border-garis px-4 py-2 text-sm font-semibold text-navy hover:bg-pale">Cek zona &amp; biaya</button>
        <div id="hasilPratinjau"></div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
            </div>
        @endif

        <div class="flex items-center gap-3">
            <button class="rounded-lg bg-navy px-5 py-2 text-sm font-semibold text-white hover:opacity-90">Simpan</button>
            <a href="/paket" class="text-sm text-navy underline">Batal</a>
        </div>
    </form>
</div>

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
        d.className = 'text-sm text-red-700';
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
                <table class="w-full border border-garis text-sm">
                    <tr class="border-b border-garis bg-sisi"><td class="px-3 py-2" colspan="2">${j.zona}${j.manual ? ' (manual)' : ''} &middot; ${rp(j.tarif_per_kg)}/kg</td></tr>
                    <tr class="border-b border-garis"><td class="px-3 py-2">Ongkir</td><td class="px-3 py-2 text-right">${rp(j.ongkir)}</td></tr>
                    <tr class="border-b border-garis"><td class="px-3 py-2">Biaya COD</td><td class="px-3 py-2 text-right">${rp(j.biaya_cod)}</td></tr>
                    <tr><td class="px-3 py-2 font-bold">Total dibayar pengirim</td><td class="px-3 py-2 text-right font-bold">${rp(j.total)}</td></tr>
                </table>`;
        } catch (err) {
            pesan('Gagal menghubungi server. Coba lagi.');
        }
    });
})();
</script>
@endsection