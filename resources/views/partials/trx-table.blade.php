@php $admin = auth()->user()->isAdmin(); @endphp
@if ($rows->isEmpty())
  <p class="empty">Belum ada transaksi.</p>
@else
  <table>
    <tr><th>Tanggal</th><th>Nasabah</th><th>Keterangan</th><th>Nilai</th>@if ($aksi ?? false)<th></th>@endif</tr>
    @foreach ($rows as $t)
      <tr>
        <td>{{ $t->created_at->translatedFormat('j M Y') }}</td>
        <td>{{ $t->nama }}</td>
        <td>{{ $t->tipe === 'setor' ? $t->jenis.' · '.(float) $t->kg.' kg' : 'Penarikan saldo' }}</td>
        <td class="{{ $t->tipe === 'setor' ? 'in' : 'out' }}">{{ $t->tipe === 'setor' ? '+' : '−' }}@rp($t->nilai)</td>
        @if ($aksi ?? false)
          <td style="white-space:nowrap">
            <a class="btn sm alt" style="text-decoration:none;display:inline-block" href="{{ route('transaksi.struk', $t) }}" target="_blank">Cetak</a>
            @if ($admin)
              <form method="post" action="{{ route('transaksi.destroy', $t) }}" style="display:inline" data-confirm="Hapus transaksi ini? Saldo nasabah akan disesuaikan.">
                @csrf @method('DELETE')
                <button class="btn sm del">Hapus</button>
              </form>
            @endif
          </td>
        @endif
      </tr>
    @endforeach
  </table>
@endif
