<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Setoran COD</title></head>
<body style="font-family:sans-serif;max-width:720px;margin:40px auto">
    <p><a href="/admin">&larr; Beranda</a></p>
    <h1>Setoran COD</h1>

    @if (session('sukses')) <p style="color:#15803d">{{ session('sukses') }}</p> @endif
    @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach

    <table border="1" cellpadding="6" style="border-collapse:collapse;margin-bottom:24px">
        <tr><td>Total COD belum disetor</td><td align="right"><b>Rp{{ number_format($totalBelum, 0, ',', '.') }}</b></td></tr>
        <tr><td>Total sudah disetor</td><td align="right"><b>Rp{{ number_format($totalSudah, 0, ',', '.') }}</b></td></tr>
    </table>

    <h2>Belum disetor</h2>
    @if ($belum->isEmpty())
        <p>Tidak ada COD yang menunggu setoran.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse:collapse;width:100%">
            <tr><th>Resi</th><th>Penerima</th><th>Nilai COD</th><th>Aksi</th></tr>
            @foreach ($belum as $p)
                <tr>
                    <td><a href="/paket/{{ $p->id }}">{{ $p->no_resi }}</a></td>
                    <td>{{ $p->nama_penerima }}</td>
                    <td align="right">Rp{{ number_format($p->nilai_cod, 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="/setoran/{{ $p->id }}" onsubmit="return confirm('Catat setoran paket {{ $p->no_resi }}?')">
                            @csrf
                            <button>Catat setoran</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @endif

    <h2>Sudah disetor</h2>
    @if ($sudah->isEmpty())
        <p>Belum ada setoran tercatat.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse:collapse;width:100%">
            <tr><th>Waktu</th><th>Resi</th><th>Jumlah</th></tr>
            @foreach ($sudah as $s)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($s->waktu)->format('d-m-Y H:i') }}</td>
                    <td>{{ $s->no_resi }}</td>
                    <td align="right">Rp{{ number_format($s->jumlah, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>