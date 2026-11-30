@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<h2>Pengguna</h2><p class="sub">Admin bisa mengelola semua data. Petugas hanya mencatat setoran dan penarikan serta mengelola nasabah.</p>
<div class="tool"><button type="button" class="btn" onclick="editU()">Tambah pengguna</button></div>
<div class="card wrap">
  <table>
    <tr><th>Nama</th><th>Email</th><th>Peran</th><th></th></tr>
    @foreach ($users as $u)
      <tr>
        <td><b>{{ $u->name }}</b></td><td>{{ $u->email }}</td>
        <td><span class="badge {{ $u->isAdmin() ? 'g' : '' }}">{{ $u->isAdmin() ? 'Admin' : 'Petugas' }}</span></td>
        <td style="white-space:nowrap">
          <button type="button" class="btn sm alt" onclick="editU({{ Js::from(['url' => route('users.update', $u), 'name' => $u->name, 'email' => $u->email, 'role' => $u->role]) }})">Ubah</button>
          @unless ($u->is(auth()->user()))
            <form method="post" action="{{ route('users.destroy', $u) }}" style="display:inline" data-confirm="Hapus pengguna {{ $u->name }}?">
              @csrf @method('DELETE')
              <button class="btn sm del">Hapus</button>
            </form>
          @endunless
        </td>
      </tr>
    @endforeach
  </table>
</div>

<dialog id="dU">
  <form method="post" id="fU" action="{{ route('users.store') }}">
    @csrf <input type="hidden" name="_method" value="POST">
    <h3 id="dUt">Pengguna</h3>
    <label for="un">Nama</label><input id="un" name="name" required maxlength="60">
    <label for="ue">Email</label><input id="ue" name="email" type="email" required maxlength="100">
    <label for="ur">Peran</label>
    <select id="ur" name="role"><option value="petugas">Petugas</option><option value="admin">Admin</option></select>
    <label for="up">Kata sandi <small id="upHint"></small></label>
    <input id="up" name="password" type="password" minlength="8" autocomplete="new-password">
    <div class="tool" style="margin-top:6px"><button class="btn">Simpan</button><button type="button" class="btn alt" onclick="dU.close()">Batal</button></div>
  </form>
</dialog>
@endsection
@push('scripts')
<script>
const dU = document.getElementById('dU'), fU = document.getElementById('fU'), store = fU.action;
function editU(d) {
  fU.action = d ? d.url : store;
  fU.querySelector('[name=_method]').value = d ? 'PUT' : 'POST';
  document.getElementById('dUt').textContent = d ? 'Ubah pengguna' : 'Tambah pengguna';
  un.value = d?.name ?? ''; ue.value = d?.email ?? ''; ur.value = d?.role ?? 'petugas'; up.value = '';
  up.required = !d; upHint.textContent = d ? '(kosongkan jika tidak diganti)' : '(min. 8 karakter)';
  dU.showModal();
}
</script>
@endpush
