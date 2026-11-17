<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Paket</title></head>
<body style="font-family:sans-serif;max-width:1000px;margin:40px auto">
    <p><a href="/dashboard">&larr; Beranda</a></p>
    <h1>Paket</h1>
    @if (session('sukses')) <p style="color:green">{{ session('sukses') }}</p> @endif
    <p><a href="/paket/tambah">+ Input paket</a></p>

    @php $perluVerifikasi = $daftar->where('perlu_verifikasi', true)->count(); @endphp
    @if ($perluVerifikasi > 0)
        <p style="color:#b45309">{{ $perluVerifikasi }} paket perlu verifikasi (data berat belum ada). Ditandai "perlu verifikasi" pada kolom Resi.</p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <tr>
            <th>Resi</th><th>Tanggal masuk</th><th>Penerima</th><th>Kota</th><th>Zona</th><th>Ongkir</th><th>Status</th>
        </tr>
        @forelse ($daftar as $p)
            <tr>
                <td>
                    <a href="/paket/{{ $p->id }}">{{ $p->no_resi }}</a>
                    @if ($p->perlu_verifikasi)
                        <br><small style="color:#b45309"><strong>perlu verifikasi</strong></small>
                    @endif
                </td>
                <td>{{ $p->tanggal_masuk->format('d-m-Y') }}</td>
                <td>{{ $p->nama_penerima }}</td>
                <td>{{ $p->kota_tujuan }}</td>
                <td>{{ $p->zona }}{{ $p->zona_manual ? ' (manual)' : '' }}</td>
                <td>Rp{{ number_format($p->ongkir, 0, ',', '.') }}</td>
                <td>{{ $p->status }}</td>
            </tr>
        @empty
            <tr><td colspan="7">Belum ada paket.</td></tr>
        @endforelse
    </table>
</body>
</html>