@extends('layouts.app')

@section('title', 'Input Transaksi Penjualan')

@section('page-style')
.pos-grid{display:grid;grid-template-columns:1fr 320px;gap:22px;align-items:start;}
.cat-tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;}
.cat-tab{padding:7px 14px;border-radius:20px;border:1px solid var(--line-strong);background:transparent;color:var(--muted);font-size:12.5px;font-weight:600;cursor:pointer;}
.cat-tab.active{background:var(--herb-dark);border-color:var(--herb-dark);color:#E9F1E2;}
.menu-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;}
.menu-card{background:var(--ink2);border:1px solid var(--line);border-radius:6px;padding:14px;cursor:pointer;transition:border-color .12s;}
.menu-card:hover{border-color:var(--turmeric);}
.menu-card .mc-cat{font-size:10px;color:var(--herb);text-transform:uppercase;letter-spacing:0.06em;font-weight:700;}
.menu-card .mc-name{font-family:'Sora',sans-serif;font-weight:700;font-size:14px;margin:6px 0 8px;line-height:1.25;}
.menu-card .mc-price{font-family:'Space Mono',monospace;font-size:13px;color:var(--turmeric);}
.receipt{background:var(--paper);color:var(--ink);border-radius:4px;padding:18px 16px 4px;position:sticky;top:20px;}
.receipt-head{font-family:'Space Mono',monospace;text-align:center;border-bottom:1px dashed #B7A67C;padding-bottom:10px;margin-bottom:10px;}
.receipt-head b{font-family:'Sora',sans-serif;font-size:14px;letter-spacing:0.03em;}
.receipt-head div{font-size:10.5px;color:#7A6C50;margin-top:3px;}
.receipt-items{min-height:60px;max-height:280px;overflow-y:auto;font-family:'Space Mono',monospace;font-size:12px;}
.r-item{display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px dotted #D9CBAA;gap:6px;}
.r-item .rn{flex:1;line-height:1.3;}
.r-item .rq{display:flex;align-items:center;gap:5px;}
.rq button{width:19px;height:19px;border:1px solid #C7B78E;background:#FDFAF2;border-radius:2px;cursor:pointer;font-size:12px;line-height:1;color:var(--ink);}
.r-empty{text-align:center;color:#A2916C;font-size:12px;padding:26px 0;}
.receipt-total{border-top:1px dashed #B7A67C;margin-top:10px;padding:12px 0;display:flex;justify-content:space-between;font-family:'Space Mono',monospace;font-weight:700;font-size:15px;}
.receipt-edge{height:11px;background:repeating-linear-gradient(115deg, var(--paper) 0 9px, transparent 9px 16px);background-color:var(--ink);margin:0 -16px;}
.save-btn{width:100%;margin:14px 0 6px;padding:12px;border:none;border-radius:3px;background:var(--herb-dark);color:#E9F1E2;font-family:'Sora',sans-serif;font-weight:700;font-size:13.5px;cursor:pointer;}
.save-btn:hover{background:#3E5030;}
.save-btn:disabled{opacity:0.4;cursor:not-allowed;}
@media(max-width:880px){ .pos-grid{grid-template-columns:1fr;} }
@endsection

@section('content')
<div class="topline">
  <div>
    <div class="view-title">Input transaksi penjualan</div>
    <div class="view-sub">Pilih menu yang dipesan pelanggan, lalu simpan sebagai satu nota transaksi. Stok bahan baku berkurang otomatis mengikuti resep.</div>
  </div>
</div>

<div class="pos-grid">
  <div>
    <div class="cat-tabs" id="catTabs">
      @foreach($kategoris as $i => $k)
        <button type="button" class="cat-tab {{ $i === 0 ? 'active' : '' }}" data-kat="{{ $k->id }}">{{ $k->nama }}</button>
      @endforeach
    </div>
    @foreach($kategoris as $i => $k)
      <div class="menu-grid" data-kat-group="{{ $k->id }}" style="{{ $i === 0 ? '' : 'display:none;' }}">
        @foreach($k->produks as $p)
          <div class="menu-card" data-id="{{ $p->id }}" data-nama="{{ $p->nama }}" data-harga="{{ (int) $p->harga }}">
            <div class="mc-cat">{{ $k->nama }}</div>
            <div class="mc-name">{{ $p->nama }}</div>
            <div class="mc-price mono">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
          </div>
        @endforeach
      </div>
    @endforeach
  </div>

  <div class="receipt">
    <div class="receipt-head">
      <b>NOTA &middot; NOTADAPUR</b>
      <div id="receiptTime">—</div>
    </div>
    <div class="receipt-items" id="receiptItems">
      <div class="r-empty">Belum ada pesanan.<br>Ketuk menu di sebelah kiri untuk menambahkan.</div>
    </div>
    <div class="receipt-total"><span>TOTAL</span><span id="receiptTotal">Rp 0</span></div>
    <div class="receipt-edge"></div>
    <button class="save-btn" id="saveBtn" disabled>Simpan transaksi</button>
  </div>
</div>
@endsection

@section('page-script')
<script>
var cart = {};

document.querySelectorAll('.cat-tab').forEach(function(tab){
  tab.addEventListener('click', function(){
    document.querySelectorAll('.cat-tab').forEach(function(t){ t.className = 'cat-tab'; });
    tab.className = 'cat-tab active';
    var kat = tab.getAttribute('data-kat');
    document.querySelectorAll('[data-kat-group]').forEach(function(g){
      g.style.display = g.getAttribute('data-kat-group') === kat ? 'grid' : 'none';
    });
  });
});

document.querySelectorAll('.menu-card').forEach(function(card){
  card.addEventListener('click', function(){
    var id = card.getAttribute('data-id');
    if(!cart[id]){
      cart[id] = { nama: card.getAttribute('data-nama'), harga: parseInt(card.getAttribute('data-harga'), 10), qty: 0 };
    }
    cart[id].qty++;
    renderCart();
  });
});

function changeQty(id, delta){
  if(!cart[id]) return;
  cart[id].qty += delta;
  if(cart[id].qty <= 0) delete cart[id];
  renderCart();
}

function rupiah(n){ return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

function renderCart(){
  var wrap = document.getElementById('receiptItems');
  var ids = Object.keys(cart);
  var d = new Date();
  document.getElementById('receiptTime').textContent = d.toLocaleDateString('id-ID') + ' · ' + d.toLocaleTimeString('id-ID');

  if(ids.length === 0){
    wrap.innerHTML = '<div class="r-empty">Belum ada pesanan.<br>Ketuk menu di sebelah kiri untuk menambahkan.</div>';
    document.getElementById('receiptTotal').textContent = rupiah(0);
    document.getElementById('saveBtn').disabled = true;
    return;
  }

  var total = 0;
  wrap.innerHTML = '';
  ids.forEach(function(id){
    var item = cart[id];
    var sub = item.harga * item.qty;
    total += sub;
    var row = document.createElement('div');
    row.className = 'r-item';
    row.innerHTML = '<div class="rn">'+item.nama+'<br><span style="color:#8A7D5F">'+rupiah(item.harga)+'</span></div>'+
      '<div class="rq"><button type="button" onclick="changeQty(\''+id+'\',-1)">-</button><span>'+item.qty+'</span><button type="button" onclick="changeQty(\''+id+'\',1)">+</button></div>'+
      '<div style="width:70px;text-align:right;">'+rupiah(sub)+'</div>';
    wrap.appendChild(row);
  });
  document.getElementById('receiptTotal').textContent = rupiah(total);
  document.getElementById('saveBtn').disabled = false;
}

document.getElementById('saveBtn').addEventListener('click', function(){
  var items = Object.keys(cart).map(function(id){ return { produk_id: id, qty: cart[id].qty }; });
  if(items.length === 0) return;

  fetch("{{ route('pos.store') }}", {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      'Accept': 'application/json'
    },
    body: JSON.stringify({ items: items })
  })
  .then(function(res){
    if(!res.ok) throw new Error('Gagal menyimpan transaksi.');
    return res.json();
  })
  .then(function(data){
    cart = {};
    renderCart();
    showToast('Transaksi disimpan · ' + rupiah(data.transaksi.total));
  })
  .catch(function(err){
    showToast(err.message || 'Terjadi kesalahan.');
  });
});
</script>
@endsection
