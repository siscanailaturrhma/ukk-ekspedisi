<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Reset Password Kurir</title></head>
<body style="font-family:sans-serif;max-width:420px;margin:40px auto">
    <h1>Reset Password {{ $k->kode }}</h1>
    <p>{{ $k->nama }}</p>
    <form method="POST" action="/kurir/{{ $k->id }}/reset-password">
        @csrf
        <p>Password sementara baru (min. 8 karakter)<br><input type="text" name="password" required style="width:100%"></p>
        <p><small>Kurir wajib menggantinya saat login berikutnya.</small></p>

        @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach
        <button>Reset</button> <a href="/kurir">Batal</a>
    </form>
</body>
</html>