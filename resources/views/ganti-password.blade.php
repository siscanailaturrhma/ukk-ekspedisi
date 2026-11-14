<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Ganti Password</title></head>
<body style="font-family:sans-serif;max-width:340px;margin:60px auto">
    <h1>Ganti Password</h1>
    <form method="POST" action="/ganti-password">
        @csrf
        <p>Password lama<br><input type="password" name="password_lama" required style="width:100%"></p>
        <p>Password baru (min. 8 karakter)<br><input type="password" name="password_baru" required style="width:100%"></p>
        <p>Ulangi password baru<br><input type="password" name="password_baru_confirmation" required style="width:100%"></p>
        @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach
        <button>Simpan</button> <a href="/dashboard">Batal</a>
    </form>
</body>
</html>