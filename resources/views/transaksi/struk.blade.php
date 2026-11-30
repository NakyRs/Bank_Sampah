<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Struk #{{ str_pad($t->id, 6, '0', STR_PAD_LEFT) }}</title>
<style>
body{font:13px/1.5 ui-monospace,Menlo,Consolas,monospace;max-width:320px;margin:16px auto;padding:0 10px;color:#000;background:#fff}
h1{font-size:16px;text-align:center;margin:0}.c{text-align:center}hr{border:0;border-top:1px dashed #000;margin:8px 0}
.r{display:flex;justify-content:space-between;gap:10px}.b{font-weight:700}
.no button,.no a{font:inherit;padding:8px 14px;margin:6px 4px 0 0;cursor:pointer;color:#000;text-decoration:none;border:1px solid #000;background:#fff;display:inline-block}
@media print{.no{display:none}}
</style>
</head>
<body>
<h1>BANK SAMPAH DIGITAL</h1>
<p class="c">{{ $t->tipe === 'setor' ? 'Bukti Setoran' : 'Bukti Penarikan' }}</p>
<hr>
<div class="r"><span>No.</span><span>#{{ str_pad($t->id, 6, '0', STR_PAD_LEFT) }}</span></div>
<div class="r"><span>Tanggal</span><span>{{ $t->created_at->translatedFormat('j M Y H:i') }}</span></div>
<div class="r"><span>Nasabah</span><span>{{ $t->nama }}</span></div>
<hr>
@if ($t->tipe === 'setor')
  <div class="r"><span>Jenis</span><span>{{ $t->jenis }}</span></div>
  <div class="r"><span>Berat</span><span>{{ (float) $t->kg }} kg</span></div>
  @if ($t->kg > 0)<div class="r"><span>Harga/kg</span><span>@rp($t->nilai / $t->kg)</span></div>@endif
  <hr>
  <div class="r b"><span>TOTAL</span><span>@rp($t->nilai)</span></div>
@else
  <div class="r b"><span>DITARIK</span><span>@rp($t->nilai)</span></div>
@endif
@if ($t->nasabah)
  <div class="r"><span>Saldo saat ini</span><span>@rp($t->nasabah->saldo)</span></div>
@endif
<hr>
<p class="c">Petugas: {{ auth()->user()->name }}<br>Terima kasih telah menjaga lingkungan</p>
<div class="no"><button onclick="print()">Cetak</button><a href="{{ url()->previous() }}">Kembali</a></div>
</body>
</html>
