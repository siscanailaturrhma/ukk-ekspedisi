<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Masuk</title></head>
<body style="font-family:sans-serif;max-width:340px;margin:60px auto">
    <h1>Masuk</h1>
    <form method="POST" action="/login">
        @csrf
        <p>Email<br><input type="email" name="email" value="{{ old('email') }}" required autofocus style="width:100%"></p>
        <p>Password<br><input type="password" name="password" required style="width:100%"></p>
        @error('email') <p style="color:#b91c1c">{{ $message }}</p> @enderror
        <button>Masuk</button>
    </form>
</body>
</html>