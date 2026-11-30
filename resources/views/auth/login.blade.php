<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk · Bank Sampah Digital</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<style>body{display:grid;place-items:center;grid-template-columns:1fr;padding:20px}.box{width:min(380px,100%)}.box .brand{color:var(--ink);justify-content:center}.chk{display:flex;gap:8px;align-items:center;font-weight:500}.chk input{width:auto}.err{color:var(--red);font-size:14px;margin-top:6px}</style>
</head>
<body>
<form class="card box" method="post" action="{{ route('login.attempt') }}">
  @csrf
  <div class="brand"><span class="logo"></span>Bank Sampah</div>
  <h3>Masuk</h3>
  <label for="email">Email</label>
  <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
  <label for="password">Kata sandi</label>
  <input id="password" name="password" type="password" required autocomplete="current-password">
  <label class="chk"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
  @error('email')<p class="err" role="alert">{{ $message }}</p>@enderror
  <button class="btn" style="width:100%">Masuk</button>
</form>
</body>
</html>
