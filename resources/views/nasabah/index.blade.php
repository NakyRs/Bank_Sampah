@extends('layouts.app')
@section('title', 'Nasabah')
@section('content')
<h2>Nasabah</h2><p class="sub">Kelola data anggota bank sampah.</p>
<form class="tool" method="get" action="{{ route('nasabah.index') }}">
  <input name="q" type="search" value="{{ $q }}" placeholder="Cari nama atau nomor HP">
  <button class="btn alt">Cari</button>
  <button type="button" class="btn" onclick="editN()">Tambah nasabah</button>
</form>
<div class="card wrap">
  @if ($nasabahs->isEmpty())
    <p class="empty">Tidak ada nasabah. Klik “Tambah nasabah” untuk mulai.</p>
  @else
    <table>
      <tr><th>Nama</th><th>HP</th><th>Alamat</th><th>Total setor</th><th>Saldo</th><th></th></tr>
      @foreach ($nasabahs as $n)
        <tr>
          <td><b>{{ $n->nama }}</b></td><td>{{ $n->hp ?: '-' }}</td><td>{{ $n->alamat ?: '-' }}</td>
          <td>{{ number_format($n->berat, 1, ',', '.') }} kg</td><td>@rp($n->saldo)</td>
          <td style="white-space:nowrap">
            <button type="button" class="btn sm alt" onclick="editN({{ Js::from(['url' => route('nasabah.update', $n), 'nama' => $n->nama, 'hp' => $n->hp, 'alamat' => $n->alamat]) }})">Ubah</button>
            @if (auth()->user()->isAdmin())
            <form method="post" action="{{ route('nasabah.destroy', $n) }}" style="display:inline"
                  data-confirm="{{ $n->saldo > 0 ? $n->nama.' masih punya saldo Rp'.number_format($n->saldo, 0, ',', '.').'. Tetap hapus?' : 'Hapus '.$n->nama.'?' }}">
              @csrf @method('DELETE')
              <button class="btn sm del">Hapus</button>
            </form>
            @endif
          </td>
        </tr>
      @endforeach
    </table>
  @endif
</div>

<dialog id="dN">
  <form method="post" id="fN" action="{{ route('nasabah.store') }}">
    @csrf <input type="hidden" name="_method" value="POST">
    <h3 id="dNt">Nasabah</h3>
    <label for="nn">Nama</label><input id="nn" name="nama" required maxlength="60">
    <label for="nh">Nomor HP</label><input id="nh" name="hp" inputmode="tel" maxlength="16">
    <label for="na">Alamat</label><input id="na" name="alamat" maxlength="100">
    <div class="tool" style="margin-top:6px"><button class="btn">Simpan</button><button type="button" class="btn alt" onclick="dN.close()">Batal</button></div>
  </form>
</dialog>
@endsection
@push('scripts')
<script>
const dN = document.getElementById('dN'), fN = document.getElementById('fN'), store = fN.action;
function editN(d) {
  fN.action = d ? d.url : store;
  fN.querySelector('[name=_method]').value = d ? 'PUT' : 'POST';
  document.getElementById('dNt').textContent = d ? 'Ubah nasabah' : 'Tambah nasabah';
  nn.value = d?.nama ?? ''; nh.value = d?.hp ?? ''; na.value = d?.alamat ?? '';
  dN.showModal();
}
</script>
@endpush
