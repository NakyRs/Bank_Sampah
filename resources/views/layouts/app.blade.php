<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Beranda') · Bank Sampah Digital</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<aside>
  <div class="brand"><span class="logo"></span>Bank Sampah</div>
  <nav>
    @foreach ([['beranda','beranda','Beranda'],['transaksi.form','transaksi.*','Setor & Tarik'],['nasabah.index','nasabah.*','Nasabah'],['harga.index','harga.*','Harga'],['riwayat','riwayat*','Riwayat'],['peringkat','peringkat','Peringkat']] as [$route, $pattern, $label])
      <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'on' : '' }}">{{ $label }}</a>
    @endforeach
    @if (auth()->user()->isAdmin())
      <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'on' : '' }}">Pengguna</a>
      <a href="{{ route('backup.index') }}" class="{{ request()->routeIs('backup.*') ? 'on' : '' }}">Cadangan</a>
    @endif
    <a href="{{ route('profil.edit') }}" class="{{ request()->routeIs('profil.*') ? 'on' : '' }}">Akun saya</a>
  </nav>
  <form method="post" action="{{ route('logout') }}" style="margin-top:auto">
    @csrf
    <button class="btn sm alt" style="width:100%">Keluar ({{ auth()->user()->name }})</button>
  </form>
</aside>
<main>
  @yield('content')
</main>

@php $msg = session('ok') ?? $errors->first(); @endphp
<div id="toast" role="status" class="{{ $msg ? 'show'.(session('ok') ? '' : ' err') : '' }}">{{ $msg }}</div>
<script>
const toastEl = document.getElementById('toast');
if (toastEl.textContent.trim()) setTimeout(() => toastEl.className = '', 3500);
// konfirmasi untuk form dengan atribut data-confirm
document.addEventListener('submit', e => {
  const m = e.target.dataset.confirm;
  if (m && !confirm(m)) e.preventDefault();
});
</script>
@stack('scripts')
</body>
</html>
