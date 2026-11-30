@extends('layouts.app')
@section('title', 'Harga')
@section('content')
<h2>Harga sampah</h2><p class="sub">Harga per kilogram. Perubahan harga berlaku untuk setoran berikutnya.</p>
@if (auth()->user()->isAdmin())
<div class="tool"><button type="button" class="btn" onclick="editH()">Tambah jenis sampah</button></div>
@endif
<div class="card wrap">
  @if ($items->isEmpty())
    <p class="empty">Belum ada jenis sampah.</p>
  @else
    <table>
      <tr><th>Jenis sampah</th><th>Harga per kg</th><th>CO₂ dihindari per kg</th>@if (auth()->user()->isAdmin())<th></th>@endif</tr>
      @foreach ($items as $h)
        <tr>
          <td><b>{{ $h->nama }}</b></td><td>@rp($h->harga)</td><td>{{ (float) $h->co2 }} kg</td>
          @if (auth()->user()->isAdmin())
          <td style="white-space:nowrap">
            <button type="button" class="btn sm alt" onclick="editH({{ Js::from(['url' => route('harga.update', $h), 'nama' => $h->nama, 'harga' => $h->harga, 'co2' => $h->co2]) }})">Ubah</button>
            <form method="post" action="{{ route('harga.destroy', $h) }}" style="display:inline" data-confirm="Hapus jenis sampah ini? Riwayat lama tetap tersimpan.">
              @csrf @method('DELETE')
              <button class="btn sm del">Hapus</button>
            </form>
          </td>
          @endif
        </tr>
      @endforeach
    </table>
  @endif
</div>

<dialog id="dH">
  <form method="post" id="fH" action="{{ route('harga.store') }}">
    @csrf <input type="hidden" name="_method" value="POST">
    <h3 id="dHt">Jenis sampah</h3>
    <label for="hn">Nama jenis</label><input id="hn" name="nama" required maxlength="40">
    <label for="hh">Harga per kg (Rp)</label><input id="hh" name="harga" type="number" min="0" step="100" required>
    <label for="hc">Estimasi CO₂ dihindari per kg</label><input id="hc" name="co2" type="number" min="0" step="0.1" value="1">
    <div class="tool" style="margin-top:6px"><button class="btn">Simpan</button><button type="button" class="btn alt" onclick="dH.close()">Batal</button></div>
  </form>
</dialog>
@endsection
@push('scripts')
<script>
const dH = document.getElementById('dH'), fH = document.getElementById('fH'), store = fH.action;
function editH(d) {
  fH.action = d ? d.url : store;
  fH.querySelector('[name=_method]').value = d ? 'PUT' : 'POST';
  document.getElementById('dHt').textContent = d ? 'Ubah jenis sampah' : 'Tambah jenis sampah';
  hn.value = d?.nama ?? ''; hh.value = d?.harga ?? ''; hc.value = d?.co2 ?? 1;
  dH.showModal();
}
</script>
@endpush
