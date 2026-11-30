@extends('layouts.app')
@section('title', 'Akun saya')
@section('content')
<h2>Akun saya</h2><p class="sub">{{ auth()->user()->email }} · {{ auth()->user()->isAdmin() ? 'Admin' : 'Petugas' }}</p>
<form class="card" style="max-width:440px" method="post" action="{{ route('profil.update') }}">
  @csrf @method('PUT')
  <label for="name">Nama</label>
  <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="60">
  <h3 style="margin-top:20px">Ganti kata sandi</h3>
  <p class="sub" style="margin-bottom:0">Kosongkan jika tidak ingin mengganti.</p>
  <label for="cp">Kata sandi saat ini</label><input id="cp" name="current_password" type="password" autocomplete="current-password">
  <label for="np">Kata sandi baru (min. 8 karakter)</label><input id="np" name="password" type="password" minlength="8" autocomplete="new-password">
  <label for="np2">Ulangi kata sandi baru</label><input id="np2" name="password_confirmation" type="password" autocomplete="new-password">
  <button class="btn">Simpan</button>
</form>
@endsection
