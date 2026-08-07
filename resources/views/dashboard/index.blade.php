@extends('layouts.app')

@section('title', 'Dashboard Analisis Penjualan')

@section('page-style')
.cards-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
.stat-card{background:var(--ink2);border:1px solid var(--line);border-radius:6px;padding:16px;border-left:3px solid var(--turmeric);}
.stat-card.herb{border-left-color:var(--herb);}
.stat-card.chili{border-left-color:var(--chili);}
.stat-card .sc-label{font-size:11px;text-transform:uppercase;letter-spacing:0.06em;color:var(--muted);font-weight:600;}
.stat-card .sc-val{font-family:'Sora',sans-serif;font-size:24px;font-weight:800;margin-top:8px;}
.panels{display:grid;grid-template-columns:1.3fr 1fr;gap:16px;margin-bottom:16px;align-items:stretch;}
.panel{background:var(--ink2);border:1px solid var(--line);border-radius:6px;padding:18px;}
.panel h3{font-family:'Sora',sans-serif;font-size:14px;margin:0 0 4px;}
.panel .p-sub{font-size:11.5px;color:var(--muted);margin-bottom:16px;}
.bars{display:flex;align-items:flex-end;gap:10px;height:160px;}
.bar-col{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;}
.bar-val{font-family:'Space Mono',monospace;font-size:9.5px;color:var(--muted);margin-bottom:4px;}
.bar-rect{width:100%;max-width:26px;background:var(--turmeric-dark);border-radius:3px 3px 0 0;}
.bar-rect.today{background:var(--turmeric);}
.bar-lab{font-size:10.5px;color:var(--muted);margin-top:6px;}
.cat-row{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.cat-row .cn{width:96px;font-size:12px;flex-shrink:0;}
.cat-row .track{flex:1;height:8px;background:var(--ink3);border-radius:4px;overflow:hidden;}
.cat-row .fill{height:100%;background:var(--herb);border-radius:4px;}
.cat-row .cp{width:38px;text-align:right;font-family:'Space Mono',monospace;font-size:11px;color:var(--muted);}
.notif-list{display:flex;flex-direction:column;gap:8px;}
.notif{display:flex;justify-content:space-between;align-items:center;background:#3A2013;border:1px solid #5A2A15;border-radius:4px;padding:9px 12px;}
.notif .nn{font-size:12.5px;font-weight:600;}
.notif .ns{font-family:'Space Mono',monospace;font-size:11px;color:#E9B79A;}
.notif-empty{color:var(--muted);font-size:12.5px;padding:8px 0;}
@media(max-width:880px){ .cards-row{grid-template-columns:repeat(2,1fr);} .panels{grid-template-columns:1fr;} }
@endsection

@section('content')
<div class="topline">
  <div>
    <div class="view-title">Dashboard analisis penjualan</div>
    <div class="view-sub">Ringkasan operasional hari ini &amp; tren penjualan.</div>
  </div>
</div>

<div class="cards-row">
  <div class="stat-card">
    <div class="sc-label">Pendapatan hari ini</div>
    <div class="sc-val">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
  </div>
  <div class="stat-card herb">
    <div class="sc-label">Jumlah transaksi</div>
    <div class="sc-val">{{ $jumlahTransaksi }}</div>
  </div>
  <div class="stat-card herb">
    <div class="sc-label">Menu terjual</div>
    <div class="sc-val">{{ $menuTerjual }}</div>
  </div>
  <div class="stat-card chili">
    <div class="sc-label">Bahan baku menipis</div>
    <div class="sc-val">{{ $bahanMenipis->count() }}</div>
  </div>
</div>

<div class="panels">
  <div class="panel">
    <h3>Tren pendapatan 7 hari terakhir</h3>
    <div class="p-sub">Batang "Hari ini" akan bertambah setiap kali kasir menyimpan transaksi baru.</div>
    @php $maxTrend = max(1000000, $trend->max('total')); @endphp
    <div class="bars">
      @foreach($trend as $i => $t)
        @php $pct = max(4, ($t['total'] / $maxTrend) * 100); $isToday = $i === $trend->count() - 1; @endphp
        <div class="bar-col">
          <div class="bar-val">{{ number_format($t['total']/1000, 0) }}rb</div>
          <div class="bar-rect {{ $isToday ? 'today' : '' }}" style="height:{{ $pct }}%"></div>
          <div class="bar-lab">{{ $isToday ? 'Hari ini' : $t['label'] }}</div>
        </div>
      @endforeach
    </div>
  </div>

  <div class="panel">
    <h3>Kontribusi kategori menu</h3>
    <div class="p-sub">Berdasarkan jumlah porsi terjual hari ini.</div>
    @forelse($kontribusiKategori as $k)
      @php $pct = round(($k->total_qty / $totalMenu) * 100); @endphp
      <div class="cat-row">
        <div class="cn">{{ $k->nama }}</div>
        <div class="track"><div class="fill" style="width:{{ $pct }}%"></div></div>
        <div class="cp mono">{{ $pct }}%</div>
      </div>
    @empty
      <div style="color:var(--muted);font-size:11.5px;">Belum ada transaksi hari ini — mulai simpan transaksi di halaman POS.</div>
    @endforelse
  </div>
</div>

<div class="panel">
  <h3>Notifikasi stok menipis</h3>
  <div class="p-sub">Bahan baku dengan jumlah di bawah ambang batas minimum.</div>
  <div class="notif-list">
    @forelse($bahanMenipis as $b)
      <div class="notif">
        <span class="nn">{{ $b->nama }}</span>
        <span class="ns">{{ rtrim(rtrim($b->stok, '0'), '.') }} {{ $b->satuan }} (ambang {{ rtrim(rtrim($b->ambang_minimum, '0'), '.') }})</span>
      </div>
    @empty
      <div class="notif-empty">Semua bahan baku dalam kondisi aman.</div>
    @endforelse
  </div>
</div>
@endsection
