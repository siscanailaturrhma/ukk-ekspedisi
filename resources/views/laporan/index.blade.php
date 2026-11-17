<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan</title></head>
<body style="font-family:sans-serif;max-width:760px;margin:40px auto">
    <p><a href="/manajer">&larr; Beranda</a></p>
    <h1>Laporan</h1>

    @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach

    <form method="GET" action="/laporan" style="margin-bottom:20px">
        Tanggal masuk dari
        <input type="date" name="dari" value="{{ $dari }}">
        sampai
        <input type="date" name="sampai" value="{{ $sampai }}">
        <button>Tampilkan</button>
    </form>

    <h2>Laporan pengiriman</h2>
    <p>Paket yang masuk di loket pada periode ini: <b>{{ $ringkas->jumlah }}</b>, menurut status saat ini.</p>
    @if ($perStatus->isEmpty())
        <p>Tidak ada paket pada rentang tanggal ini.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse:collapse;margin-bottom:24px">
            <tr><th>Status</th><th>Jumlah</th></tr>
            @foreach ($perStatus as $s)
                <tr><td>{{ $s->status }}</td><td align="right">{{ $s->n }}</td></tr>
            @endforeach
        </table>
    @endif

    <h2>Pendapatan per zona</h2>
    @if ($perZona->isEmpty())
        <p>Tidak ada paket pada rentang tanggal ini.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse:collapse;margin-bottom:24px;width:100%">
            <tr><th>Zona</th><th>Paket</th><th>Ongkir</th><th>Biaya COD</th><th>Total</th></tr>
            @foreach ($perZona as $z)
                <tr>
                    <td>{{ $z->zona }} - {{ $z->nama_zona }}</td>
                    <td align="right">{{ $z->jumlah }}</td>
                    <td align="right">Rp{{ number_format($z->ongkir, 0, ',', '.') }}</td>
                    <td align="right">Rp{{ number_format($z->biaya_cod, 0, ',', '.') }}</td>
                    <td align="right"><b>Rp{{ number_format($z->ongkir + $z->biaya_cod, 0, ',', '.') }}</b></td>
                </tr>
            @endforeach
            <tr>
                <td><b>Jumlah</b></td>
                <td align="right"><b>{{ $perZona->sum('jumlah') }}</b></td>
                <td align="right"><b>Rp{{ number_format($perZona->sum('ongkir'), 0, ',', '.') }}</b></td>
                <td align="right"><b>Rp{{ number_format($perZona->sum('biaya_cod'), 0, ',', '.') }}</b></td>
                <td align="right"><b>Rp{{ number_format($perZona->sum('ongkir') + $perZona->sum('biaya_cod'), 0, ',', '.') }}</b></td>
            </tr>
        </table>
    @endif

    <h2>Rekap COD per kurir</h2>
    <p><small>Semua paket COD berstatus Terkirim sampai hari ini (tidak dibatasi periode di atas).</small></p>
    @if ($rekapCod->isEmpty())
        <p>Belum ada paket COD Terkirim.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse:collapse;width:100%">
            <tr><th>Kurir</th><th>Belum disetor</th><th>Sudah disetor</th></tr>
            @foreach ($rekapCod as $k)
                <tr>
                    <td>{{ $k->kode }} - {{ $k->nama }}</td>
                    <td align="right">Rp{{ number_format($k->belum, 0, ',', '.') }}</td>
                    <td align="right">Rp{{ number_format($k->sudah, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td><b>Jumlah</b></td>
                <td align="right"><b>Rp{{ number_format($rekapCod->sum('belum'), 0, ',', '.') }}</b></td>
                <td align="right"><b>Rp{{ number_format($rekapCod->sum('sudah'), 0, ',', '.') }}</b></td>
            </tr>
        </table>
    @endif
</body>
</html>