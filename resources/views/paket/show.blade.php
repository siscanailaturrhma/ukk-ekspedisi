<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Paket {{ $paket->no_resi }}</title></head>
<body style="font-family:sans-serif;max-width:700px;margin:40px auto">
    <p><a href="/paket">&larr; Daftar paket</a></p>
    @if (session('sukses')) <p style="color:green">{{ session('sukses') }}</p> @endif
    @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach

    <h1>{{ $paket->no_resi }}</h1>
    <p>Status: <strong>{{ $paket->status }}</strong></p>

    @if ($paket->perlu_verifikasi)
        <p style="color:#b45309"><strong>Perlu verifikasi:</strong> data berat paket ini belum ada, sehingga ongkos kirim dihitung dengan berat minimum 1 kg.</p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <tr><td>Tanggal masuk</td><td>{{ $paket->tanggal_masuk->format('d-m-Y') }}</td></tr>
        <tr><td>Pengirim</td><td>{{ $paket->pelanggan->nama }} ({{ $paket->pelanggan->telepon }})</td></tr>
        <tr><td>Penerima</td><td>{{ $paket->nama_penerima }} ({{ $paket->telepon_penerima }})</td></tr>
        <tr><td>Kota tujuan</td><td>{{ $paket->kota_tujuan }}</td></tr>
        <tr><td>Zona</td><td>{{ $paket->zona }}{{ $paket->zona_manual ? ' (zona manual)' : '' }}</td></tr>
        <tr><td>Layanan</td><td>{{ $paket->layanan }}</td></tr>
        <tr>
            <td>Berat</td>
            <td>
                @if ($paket->berat_aktual === null)
                    belum ada (ditagih {{ $paket->berat_ditagih }} kg)
                    <strong style="color:#b45309">- perlu verifikasi</strong>
                @else
                    {{ $paket->berat_aktual }} kg (ditagih {{ $paket->berat_ditagih }} kg)
                @endif
            </td>
        </tr>
        <tr><td>Tarif per kg (saat input)</td><td>Rp{{ number_format($paket->tarif_per_kg_snapshot, 0, ',', '.') }}</td></tr>
        <tr><td>Ongkos kirim</td><td>Rp{{ number_format($paket->ongkir, 0, ',', '.') }}</td></tr>
        @if ($paket->is_cod)
            <tr><td>Nilai COD</td><td>Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</td></tr>
            <tr><td>Biaya COD</td><td>Rp{{ number_format($paket->biaya_cod, 0, ',', '.') }}</td></tr>
        @endif
        <tr><td><strong>Dibayar pengirim di loket</strong></td><td><strong>Rp{{ number_format($paket->ongkir + $paket->biaya_cod, 0, ',', '.') }}</strong></td></tr>
        <tr><td>Kurir</td><td>{{ $kurirPaket ? $kurirPaket->kode.' '.$kurirPaket->nama : '-' }}</td></tr>
        <tr><td>Gagal kirim</td><td>{{ $paket->jumlah_gagal }} kali</td></tr>
    </table>

    <h2>Tindakan</h2>
    @if ($paket->status === 'Diterima')
        <form method="POST" action="/paket/{{ $paket->id }}/transit">
            @csrf
            <button>Ubah ke Transit</button>
        </form>

    @elseif ($paket->status === 'Transit' || ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2))
        <form method="POST" action="/paket/{{ $paket->id }}/tugaskan">
            @csrf
            <select name="kurir_id" required>
                <option value="">-- pilih kurir --</option>
                @foreach ($kurirAktif as $k)
                    <option value="{{ $k->id }}">{{ $k->kode }} {{ $k->nama }} ({{ $beban->get($k->id, 0) }}/20 dikirim)</option>
                @endforeach
            </select>
            <button>{{ $paket->status === 'Transit' ? 'Tugaskan ke kurir' : 'Kirim ulang' }}</button>
        </form>

    @elseif ($paket->status === 'Gagal Kirim')
        <p>Paket sudah gagal dikirim 2 kali dan tidak boleh dikirim ulang. Status berikutnya hanya Retur.</p>
        <form method="POST" action="/paket/{{ $paket->id }}/retur">
            @csrf
            <input name="catatan" placeholder="Catatan (opsional)" size="30">
            <button>Ubah ke Retur</button>
        </form>

    @elseif ($paket->status === 'Dikirim')
        <p>Paket sedang dibawa kurir. Perubahan berikutnya (Terkirim atau Gagal Kirim) dilakukan kurir di aplikasi.</p>

    @else
        <p>Status {{ $paket->status }} bersifat final dan tidak bisa diubah.</p>
    @endif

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