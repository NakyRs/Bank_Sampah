@extends('layouts.app')
@section('title', 'Riwayat')
@section('content')
<h2>Riwayat</h2><p class="sub">Semua setoran dan penarikan.</p>
<form class="tool" method="get" action="{{ route('riwayat') }}">
  <input name="q" type="search" value="{{ $q }}" placeholder="Cari nama atau jenis">
  <select name="tipe" onchange="this.form.submit()">
    <option value="">Semua transaksi</option>
    <option value="setor" @selected($tipe === 'setor')>Setoran</option>
    <option value="tarik" @selected($tipe === 'tarik')>Penarikan</option>
  </select>
  <input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" title="Dari tanggal">
  <input type="date" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal" title="Sampai tanggal">
  <button class="btn">Terapkan</button>
  <a class="btn alt" style="text-decoration:none" href="{{ route('riwayat.export', request()->only('q', 'tipe', 'dari', 'sampai')) }}">Unduh CSV</a>
</form>
<div class="card wrap">@include('partials.trx-table', ['rows' => $rows, 'aksi' => true])</div>
<div style="margin-top:14px">{{ $rows->links() }}</div>
@endsection
