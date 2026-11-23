<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Priangan Kilat Express</title>
    <style>
        :root{
            --navy:#173B70; --sky:#2878D0; --biru-muda:#EAF2FC;
            --teks:#263449; --redup:#6B7A90; --garis:#D5DCE8;
            --latar:#F4F7FB; --kartu:#FFFFFF; --hover:#F0F5FB;
            --err:#B3261E; --err-bg:#FDECEA;
        }
        @media (prefers-color-scheme: dark){
            :root{
                --teks:#E3EAF5; --redup:#9AA9C0; --garis:#2B3B57;
                --latar:#0E1829; --kartu:#15223A; --hover:#1A2A47;
                --navy:#2878D0; --err:#FF8A80; --err-bg:#3A1F24;
            }
        }
        *{box-sizing:border-box}
        body{
            margin:0;min-height:100vh;padding:24px;
            display:flex;align-items:center;justify-content:center;
            font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
            font-size:14px;line-height:1.5;background:var(--latar);color:var(--teks);
        }
        a{color:var(--sky);text-decoration:none}
        a:hover{text-decoration:underline}

        .kartu{
            width:100%;max-width:440px;padding:32px;
            background:var(--kartu);border:1px solid var(--garis);border-radius:12px;
        }
        .merek{text-align:center;margin-bottom:22px}
        .merek small{display:block;letter-spacing:.08em;font-size:11px;color:var(--redup)}
        .merek strong{display:block;font-size:18px;color:var(--navy);margin-top:2px}
        .merek h1{margin:14px 0 0;font-size:26px;color:var(--navy)}
        .merek p{margin:4px 0 0;color:var(--redup)}

        .pesan{
            margin-bottom:16px;padding:10px 14px;border-radius:10px;
            background:var(--err-bg);color:var(--err);border:1px solid var(--err);
        }

        label{display:block;margin-bottom:16px;font-weight:600;font-size:13px}
        .wajib{color:var(--err)}
        input[type=email],input[type=password],input[type=text]{
            display:block;width:100%;margin-top:5px;padding:10px 12px;
            border:1px solid var(--garis);border-radius:8px;
            background:var(--kartu);color:var(--teks);font:inherit;font-weight:400;
        }
        input:focus{outline:2px solid var(--sky);border-color:var(--sky)}

        .sandi{display:flex;margin-top:5px}
        .sandi input{margin-top:0;border-radius:8px 0 0 8px}
        .sandi button{
            flex:none;width:46px;display:flex;align-items:center;justify-content:center;
            border:1px solid var(--garis);border-left:0;border-radius:0 8px 8px 0;
            background:var(--kartu);color:var(--redup);cursor:pointer;
        }
        .sandi button:hover{background:var(--hover)}
        .sandi svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}

        .ingat{display:flex;align-items:center;margin:4px 0 20px;font-weight:400}
        .ingat input{margin:0 8px 0 0}

        .tombol{
            display:block;width:100%;padding:11px 16px;border:0;border-radius:8px;
            background:var(--navy);color:#fff;font:inherit;font-weight:600;cursor:pointer;
        }
        .tombol:hover{filter:brightness(1.12)}

        .catatan{margin:18px 0 0;text-align:center;font-size:12px;color:var(--redup)}
    </style>
</head>
<body>
<div class="kartu">
    <div class="merek">
        <strong>Priangan Kilat Express</strong>
        <h1>Masuk</h1>
        <p>Untuk Admin dan Manajer</p>
    </div>

    @if ($errors->any())
        <div class="pesan">
            @foreach ($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <label>Email <span class="wajib">*</span>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </label>

        <label>Password <span class="wajib">*</span>
            <div class="sandi">
                <input type="password" name="password" id="sandi" required autocomplete="current-password">
                <button type="button" id="lihatSandi" aria-label="Tampilkan password">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
        </label>

        <label class="ingat">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> Ingat saya
        </label>

        <button type="submit" class="tombol">Masuk</button>
    </form>

    <p class="catatan">Pelanggan tidak perlu login. <a href="/cek-resi">Cek resi</a> tersedia di halaman publik.</p>
</div>

<script>
(function () {
    var tombol = document.getElementById('lihatSandi');
    var isi = document.getElementById('sandi');
    tombol.addEventListener('click', function () {
        var tampil = isi.type === 'password';
        isi.type = tampil ? 'text' : 'password';
        tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
    });
})();
</script>
</body>
</html>