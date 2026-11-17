<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tarif Zona</title></head>
<body style="font-family:sans-serif;max-width:720px;margin:40px auto">
    @php $manajer = auth()->user()->role === 'MANAJER'; @endphp
    <p><a href="{{ $manajer ? '/manajer' : '/admin' }}">&larr; Beranda</a></p>
    <h1>Tarif Zona</h1>

    @if (session('sukses')) <p style="color:#15803d">{{ session('sukses') }}</p> @endif
    @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach

    <p><small>Perubahan tarif hanya berlaku untuk paket baru. Paket yang sudah tercatat tetap memakai tarif saat diinput.</small></p>
    @unless ($manajer)
        <p><small>Tarif hanya dapat diubah oleh Manajer.</small></p>
    @endunless

    <table border="1" cellpadding="6" style="border-collapse:collapse;width:100%">
        <tr><th>Zona</th><th>Nama</th><th>Tarif per kg (Rp)</th><th>Terakhir diubah</th></tr>
        @foreach ($daftar as $z)
            <tr>
                <td>{{ $z->zona }}</td>
                <td>{{ $z->nama_zona }}</td>
                <td>
                    @if ($manajer)
                        <form method="POST" action="/tarif/{{ $z->zona }}" style="display:flex;gap:6px">
                            @csrf
                            @method('PUT')
                            <input name="tarif_per_kg" type="number" min="1" value="{{ $z->tarif_per_kg }}" required style="width:110px">
                            <button>Simpan</button>
                        </form>
                    @else
                        Rp{{ number_format($z->tarif_per_kg, 0, ',', '.') }}
                    @endif
                </td>
                <td>
                    @if ($z->pengubah)
                        {{ $z->pengubah }}, {{ \Carbon\Carbon::parse($z->updated_at)->format('d-m-Y H:i') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>