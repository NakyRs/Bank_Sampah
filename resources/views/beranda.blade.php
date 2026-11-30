@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<h2>Beranda</h2><p class="sub">Ringkasan kegiatan bank sampah Anda.</p>
<div class="card hero">
  <span>Sampah yang sudah diselamatkan</span>
  <div class="big">{{ number_format($kg, 1, ',', '.') }} kg</div>
  <span>Menghindari ±{{ number_format($co2, 0, ',', '.') }} kg CO₂, setara penyerapan {{ number_format($co2 / 21, 1, ',', '.') }} pohon selama setahun.</span>
</div>
<div class="grid">
  <div class="card stat"><b>{{ $jumlahNasabah }}</b><span>Nasabah</span></div>
  <div class="card stat"><b>@rp($saldo)</b><span>Total saldo nasabah</span></div>
  <div class="card stat"><b>@rp($ditarik)</b><span>Total sudah ditarik</span></div>
  <div class="card stat"><b>{{ $jumlahSetor }}</b><span>Kali setoran</span></div>
</div>
<div class="two">
  <div class="card"><h3>Sampah per jenis</h3>
    @php $mx = max(1, (float) ($perJenis->first()->kg ?? 1)); @endphp
    @forelse ($perJenis as $p)
      <div class="bar"><span>{{ $p->jenis }}</span><i style="width:{{ $p->kg / $mx * 100 }}%"></i><b>{{ number_format($p->kg, 1, ',', '.') }}</b></div>
    @empty
      <p class="empty">Belum ada setoran.</p>
    @endforelse
  </div>
  <div class="card"><h3>Transaksi terbaru</h3><div class="wrap">@include('partials.trx-table', ['rows' => $terbaru])</div></div>
</div>
<div class="card tip" style="margin-top:14px">
  <b>Tahukah Anda?</b><p id="tip">{{ $tips[0] }}</p>
  <button type="button" class="btn sm alt" style="margin-top:8px" id="tipBtn">Tips lain</button>
</div>
@endsection
@push('scripts')
<script>
const TIPS = @json($tips); let ti = 0;
document.getElementById('tipBtn').onclick = () => document.getElementById('tip').textContent = TIPS[++ti % TIPS.length];
</script>
@endpush
