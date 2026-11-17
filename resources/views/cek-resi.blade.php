<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Cek Resi</title></head>
<body style="font-family:sans-serif;max-width:640px;margin:40px auto">
    <h1>Cek Resi</h1>
    <form method="GET" action="/cek-resi">
        <input name="resi" value="{{ $resi }}" placeholder="PKE-YYMMDD-0001" required maxlength="30" style="width:70%">
        <button>Cek</button>
    </form>

    @if ($dicari && !$hasil)
        <p style="color:#b91c1c">Nomor resi tidak ditemukan.</p>
    @endif

    @if ($hasil)
        <h2>{{ $hasil['no_resi'] }}</h2>
        <p>Status: <strong>{{ $hasil['status'] }}</strong></p>
        <p>Telepon penerima: {{ $hasil['telepon'] }}</p>

        <h3>Riwayat status</h3>
        <table border="1" cellpadding="6" cellspacing="0" width="100%">
            <tr><th>Waktu</th><th>Status</th><th>Catatan</th></tr>
            @foreach ($hasil['riwayat'] as $h)
                <tr>
                    <td>{{ $h['waktu'] }}</td>
                    <td>{{ $h['status'] }}</td>
                    <td>{{ $h['catatan'] }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>