@extends('layouts.app')
@section('title', 'Peringkat')
@section('content')
<h2>Peringkat nasabah</h2><p class="sub">Semakin banyak menyetor, semakin tinggi level pahlawan lingkungannya.</p>
<div class="card wrap">
  @if ($nasabahs->isEmpty())
    <p class="empty">Belum ada nasabah.</p>
  @else
    <table>
      <tr><th>#</th><th>Nasabah</th><th>Total setor</th><th>Level</th></tr>
      @foreach ($nasabahs as $i => $n)
        @php $l = $n->level(); @endphp
        <tr>
          <td>{{ $i + 1 }}</td><td><b>{{ $n->nama }}</b></td><td>{{ number_format($n->berat, 1, ',', '.') }} kg</td>
          <td>
            <span class="badge {{ $l['kelas'] }}">{{ $l['nama'] }}</span>
            <div class="prog"><i style="width:{{ $l['pct'] }}%"></i></div>
            <small>{{ $l['next'] ? number_format($l['sisa'], 1, ',', '.').' kg lagi menuju '.$l['next'] : 'Level tertinggi' }}</small>
          </td>
        </tr>
      @endforeach
    </table>
  @endif
</div>
@endsection
