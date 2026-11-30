@extends('layouts.app')
@section('title', 'Setor & Tarik')
@section('content')
<h2>Setor &amp; Tarik</h2><p class="sub">Catat setoran sampah dan penarikan saldo nasabah.</p>
@if (session('struk'))
  <div class="card tip" style="margin-bottom:14px"><b>Transaksi tersimpan.</b>
    <a class="btn sm gold" style="text-decoration:none;display:inline-block;margin:0 0 0 8px" href="{{ route('transaksi.struk', session('struk')) }}" target="_blank">Cetak bukti</a></div>
@endif
<div class="two">
  <form class="card" method="post" action="{{ route('transaksi.setor') }}">
    @csrf
    <h3>Setor sampah</h3>
    <label for="sn">Nasabah</label>
    <select id="sn" name="nasabah_id" required>
      @forelse ($nasabahs as $n)<option value="{{ $n->id }}" @selected(old('nasabah_id') == $n->id)>{{ $n->nama }}</option>
      @empty<option value="">(belum ada data)</option>@endforelse
    </select>
    <label for="sj">Jenis sampah</label>
    <select id="sj" name="jenis_id" required>
      @forelse ($jenis as $j)<option value="{{ $j->id }}" data-harga="{{ $j->harga }}" data-co2="{{ $j->co2 }}" @selected(old('jenis_id') == $j->id)>{{ $j->nama }} (@rp($j->harga)/kg)</option>
      @empty<option value="">(belum ada data)</option>@endforelse
    </select>
    <label for="sk">Berat (kg)</label>
    <input id="sk" name="kg" type="number" step="0.1" min="0" placeholder="0.0" value="{{ old('kg') }}" required>
    <div class="pv">Nilai setoran <b id="sv">Rp0</b><br><small id="sc"></small></div>
    <button class="btn">Simpan setoran</button>
  </form>

  <form class="card" method="post" action="{{ route('transaksi.tarik') }}">
    @csrf
    <h3>Tarik saldo</h3>
    <label for="tn">Nasabah</label>
    <select id="tn" name="nasabah_id" required>
      @forelse ($nasabahs as $n)<option value="{{ $n->id }}" data-saldo="{{ $n->saldo }}">{{ $n->nama }}</option>
      @empty<option value="">(belum ada data)</option>@endforelse
    </select>
    <p class="sub" style="margin:6px 0 0" id="ts"></p>
    <label for="tk">Nominal (Rp)</label><small class="sub">Minimal @rp($minTarik)</small>
    <input id="tk" name="nominal" type="number" min="{{ $minTarik }}" step="500" placeholder="0" value="{{ old('nominal') }}" required>
    <button type="button" class="btn sm alt" style="margin-top:8px" id="tAll">Tarik semua saldo</button><br>
    <button class="btn gold">Proses penarikan</button>
  </form>
</div>
@endsection
@push('scripts')
<script>
const $ = s => document.querySelector(s), rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
function hitung() {
  const o = $('#sj').selectedOptions[0], kg = parseFloat($('#sk').value) || 0;
  $('#sv').textContent = rp(o && o.dataset.harga ? kg * o.dataset.harga : 0);
  $('#sc').textContent = o && o.dataset.co2 && kg ? `Perkiraan menghindari ${(kg * o.dataset.co2).toFixed(1)} kg CO₂` : '';
}
function saldoInfo() {
  const o = $('#tn').selectedOptions[0];
  $('#ts').textContent = o && o.dataset.saldo ? 'Saldo saat ini: ' + rp(o.dataset.saldo) : '';
}
$('#sj').onchange = $('#sk').oninput = hitung;
$('#tn').onchange = saldoInfo;
$('#tAll').onclick = () => { const o = $('#tn').selectedOptions[0]; if (o) $('#tk').value = Math.floor(o.dataset.saldo); };
hitung(); saldoInfo();
</script>
@endpush
