<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Paket {{ $paket->no_resi }}</title></head>
<body style="font-family:sans-serif;max-width:700px;margin:40px auto">
    <p><a href="/paket">&larr; Daftar paket</a></p>
    @if (session('sukses')) <p style="color:green">{{ session('sukses') }}</p> @endif

    <h1>{{ $paket->no_resi }}</h1>
    <p>Status: <strong>{{ $paket->status }}</strong></p>

    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <tr><td>Tanggal masuk</td><td>{{ $paket->tanggal_masuk->format('d-m-Y') }}</td></tr>
        <tr><td>Pengirim</td><td>{{ $paket->pelanggan->nama }} ({{ $paket->pelanggan->telepon }})</td></tr>
        <tr><td>Penerima</td><td>{{ $paket->nama_penerima }} ({{ $paket->telepon_penerima }})</td></tr>
        <tr><td>Kota tujuan</td><td>{{ $paket->kota_tujuan }}</td></tr>
        <tr><td>Zona</td><td>{{ $paket->zona }}{{ $paket->zona_manual ? ' (zona manual)' : '' }}</td></tr>
        <tr><td>Layanan</td><td>{{ $paket->layanan }}</td></tr>
        <tr><td>Berat</td><td>{{ $paket->berat_aktual }} kg (ditagih {{ $paket->berat_ditagih }} kg)</td></tr>
        <tr><td>Tarif per kg (saat input)</td><td>Rp{{ number_format($paket->tarif_per_kg_snapshot, 0, ',', '.') }}</td></tr>
        <tr><td>Ongkos kirim</td><td>Rp{{ number_format($paket->ongkir, 0, ',', '.') }}</td></tr>
        @if ($paket->is_cod)
            <tr><td>Nilai COD</td><td>Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</td></tr>
            <tr><td>Biaya COD</td><td>Rp{{ number_format($paket->biaya_cod, 0, ',', '.') }}</td></tr>
        @endif
        <tr><td><strong>Dibayar pengirim di loket</strong></td><td><strong>Rp{{ number_format($paket->ongkir + $paket->biaya_cod, 0, ',', '.') }}</strong></td></tr>
    </table>

    <h2>Riwayat status</h2>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <tr><th>Waktu</th><th>Status</th><th>Oleh</th><th>Catatan</th></tr>
        @foreach ($riwayat as $h)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($h->waktu)->format('d-m-Y H:i') }}</td>
                <td>{{ $h->status_ke }}</td>
                <td>{{ $h->pelaku_tipe }}</td>
                <td>{{ $h->catatan }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>