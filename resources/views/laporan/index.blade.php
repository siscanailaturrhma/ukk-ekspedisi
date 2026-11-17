<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan</title></head>
<body style="font-family:sans-serif;max-width:720px;margin:40px auto">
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

    <h2>Ringkasan</h2>
    <table border="1" cellpadding="6" style="border-collapse:collapse;margin-bottom:24px">
        <tr><td>Jumlah paket</td><td align="right"><b>{{ $ringkas->jumlah }}</b></td></tr>
        <tr><td>Total ongkir</td><td align="right"><b>Rp{{ number_format($ringkas->ongkir, 0, ',', '.') }}</b></td></tr>
        <tr><td>Total biaya COD</td><td align="right"><b>Rp{{ number_format($ringkas->biaya_cod, 0, ',', '.') }}</b></td></tr>
        <tr><td>Total nilai COD</td><td align="right"><b>Rp{{ number_format($ringkas->nilai_cod, 0, ',', '.') }}</b></td></tr>
        <tr><td>COD sudah disetor</td><td align="right"><b>Rp{{ number_format($disetor, 0, ',', '.') }}</b></td></tr>
    </table>

    <h2>Paket per status</h2>
    @if ($perStatus->isEmpty())
        <p>Tidak ada paket pada rentang tanggal ini.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse:collapse">
            <tr><th>Status</th><th>Jumlah</th></tr>
            @foreach ($perStatus as $s)
                <tr><td>{{ $s->status }}</td><td align="right">{{ $s->n }}</td></tr>
            @endforeach
        </table>
    @endif
</body>
</html>