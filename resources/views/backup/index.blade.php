@extends('layouts.app')
@section('title', 'Cadangan')
@section('content')
<h2>Cadangan data</h2>
<p class="sub">Cadangan otomatis dibuat tiap hari pukul 01:00 (butuh cron scheduler) dan {{ \App\Services\BackupService::KEEP }} terbaru disimpan.</p>
<form class="tool" method="post" action="{{ route('backup.store') }}">@csrf<button class="btn">Buat cadangan sekarang</button></form>
<div class="card wrap">
  @if (! count($files))
    <p class="empty">Belum ada cadangan.</p>
  @else
    <table>
      <tr><th>File</th><th>Waktu</th><th>Ukuran</th><th></th></tr>
      @foreach ($files as $f)
        <tr>
          <td>{{ $f['nama'] }}</td>
          <td>{{ \Illuminate\Support\Carbon::createFromTimestamp($f['waktu'])->translatedFormat('j M Y H:i') }}</td>
          <td>{{ number_format($f['ukuran'] / 1024, 1, ',', '.') }} KB</td>
          <td><a class="btn sm alt" style="text-decoration:none;display:inline-block" href="{{ route('backup.download', $f['nama']) }}">Unduh</a></td>
        </tr>
      @endforeach
    </table>
  @endif
</div>
<div class="card tip" style="margin-top:14px"><b>Memulihkan data</b>
  <p>Letakkan file cadangan di <code>storage/app/backups</code>, lalu jalankan <code>php artisan bank-sampah:restore nama-file.json</code>. Cadangan tidak menyertakan akun pengguna.</p></div>
@endsection
