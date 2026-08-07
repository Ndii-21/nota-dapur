@extends('layouts.app')

@section('title', 'Manajemen Stok Bahan Baku')

@section('page-style')
.stok-table{width:100%;border-collapse:collapse;background:var(--ink2);border:1px solid var(--line);border-radius:6px;overflow:hidden;}
.stok-table th{text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);padding:12px 14px;border-bottom:1px solid var(--line);font-weight:600;}
.stok-table td{padding:11px 14px;border-bottom:1px solid var(--line);font-size:13px;}
.stok-table tr:last-child td{border-bottom:none;}
.status-pill{padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;}
.status-aman{background:rgba(108,138,94,0.18);color:#A9CB93;}
.status-menipis{background:rgba(193,68,14,0.20);color:#F0A47C;}
.receive-btn{padding:6px 10px;font-size:11.5px;border:1px solid var(--line-strong);background:transparent;color:var(--paper);border-radius:3px;cursor:pointer;}
.receive-btn:hover{background:var(--ink3);}
.qty-inline{width:64px;padding:5px 6px;font-family:'Space Mono',monospace;font-size:12px;border:1px solid var(--line-strong);background:var(--ink);color:var(--paper);border-radius:3px;margin-right:6px;}
@endsection

@section('content')
<div class="topline">
  <div>
    <div class="view-title">Manajemen stok bahan baku</div>
    <div class="view-sub">Status diperbarui otomatis setiap transaksi tersimpan atau barang diterima dari supplier.</div>
  </div>
</div>

<table class="stok-table">
  <thead>
    <tr><th>Bahan baku</th><th>Stok</th><th>Ambang minimum</th><th>Status</th><th>Terima dari supplier</th></tr>
  </thead>
  <tbody id="stokBody">
    @foreach($bahanBakus as $b)
      <tr data-row="{{ $b->id }}">
        <td>{{ $b->nama }}</td>
        <td class="mono" data-stok>{{ rtrim(rtrim($b->stok, '0'), '.') }} {{ $b->satuan }}</td>
        <td class="mono">{{ rtrim(rtrim($b->ambang_minimum, '0'), '.') }} {{ $b->satuan }}</td>
        <td data-status>
          <span class="status-pill {{ $b->isMenipis() ? 'status-menipis' : 'status-aman' }}">{{ $b->status }}</span>
        </td>
        <td>
          <input type="number" min="0" step="0.1" class="qty-inline" id="qty-{{ $b->id }}" placeholder="jml">
          <button type="button" class="receive-btn" onclick="terimaBarang({{ $b->id }}, '{{ $b->satuan }}')">Terima</button>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection

@section('page-script')
<script>
function terimaBarang(id, satuan){
  var input = document.getElementById('qty-'+id);
  var val = parseFloat(input.value);
  if(!val || val <= 0) return;

  fetch('/stok/'+id+'/terima', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      'Accept': 'application/json'
    },
    body: JSON.stringify({ jumlah: val })
  })
  .then(function(res){
    if(!res.ok) throw new Error('Gagal memperbarui stok.');
    return res.json();
  })
  .then(function(data){
    var row = document.querySelector('tr[data-row="'+id+'"]');
    row.querySelector('[data-stok]').textContent = (data.stok % 1 === 0 ? data.stok : data.stok) + ' ' + satuan;
    var pill = row.querySelector('[data-status] .status-pill');
    pill.textContent = data.status;
    pill.className = 'status-pill ' + (data.status === 'Aman' ? 'status-aman' : 'status-menipis');
    input.value = '';
    showToast(data.message);
  })
  .catch(function(err){
    showToast(err.message || 'Terjadi kesalahan.');
  });
}
</script>
@endsection
