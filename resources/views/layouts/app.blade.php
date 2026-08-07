<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>NotaDapur — @yield('title', 'Sistem Penjualan & Stok UMKM Kuliner')</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Space+Mono:wght@400;700&family=Inter:wght@400;500;600&display=swap');
:root{
  --ink:#211D19; --ink2:#2C2620; --ink3:#38312A;
  --paper:#F6EFE0; --paper2:#EEE2C8;
  --turmeric:#E3A11C; --turmeric-dark:#7A5A0E;
  --herb:#6C8A5E; --herb-dark:#33421F;
  --chili:#C1440E; --chili-dark:#5A1F09;
  --muted:#B3A791; --line: rgba(246,239,224,0.14); --line-strong: rgba(246,239,224,0.26);
}
*{box-sizing:border-box;}
body{margin:0;font-family:'Inter',sans-serif;background:var(--ink);color:var(--paper);min-height:100vh;}
.mono{font-family:'Space Mono',monospace;}
.shell{min-height:100vh;display:grid;grid-template-columns:210px 1fr;}
.sidebar{background:var(--ink2);border-right:1px solid var(--line);padding:20px 14px;display:flex;flex-direction:column;}
.sb-brand{display:flex;align-items:center;gap:9px;padding:0 6px 20px;border-bottom:1px solid var(--line);margin-bottom:18px;}
.brand-mark{width:28px;height:28px;border-radius:50%;background:var(--herb-dark);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.brand-mark svg{width:16px;height:16px;}
.sb-brand span{font-family:'Sora',sans-serif;font-weight:800;font-size:15.5px;}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:3px;color:var(--muted);font-size:13.5px;font-weight:600;cursor:pointer;margin-bottom:4px;border:1px solid transparent;text-decoration:none;}
.nav-item:hover{background:var(--ink3);color:var(--paper);}
.nav-item.active{background:var(--ink3);color:var(--turmeric);border-color:var(--line-strong);}
.nav-item .dot{width:6px;height:6px;border-radius:50%;background:currentColor;flex-shrink:0;}
.sb-foot{margin-top:auto;padding-top:14px;border-top:1px solid var(--line);}
.role-pill{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:8px;}
.logout-btn{width:100%;padding:9px;border:1px solid var(--line-strong);background:transparent;color:var(--paper);border-radius:3px;font-size:12.5px;font-family:'Inter';cursor:pointer;}
.logout-btn:hover{background:var(--ink3);}
.main{padding:26px 32px 60px;overflow-x:hidden;}
.topline{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:22px;flex-wrap:wrap;gap:10px;}
.view-title{font-family:'Sora',sans-serif;font-weight:800;font-size:22px;letter-spacing:-0.01em;}
.view-sub{color:var(--muted);font-size:13px;margin-top:2px;}
.toast{position:fixed;bottom:22px;left:50%;transform:translateX(-50%);background:var(--turmeric);color:#3A2703;padding:10px 18px;border-radius:4px;font-family:'Sora',sans-serif;font-weight:700;font-size:13px;opacity:0;pointer-events:none;transition:opacity .25s, transform .25s;z-index:50;}
.toast.show{opacity:1;transform:translateX(-50%) translateY(-8px);}
@media(max-width:880px){
  .shell{grid-template-columns:1fr;}
  .sidebar{position:sticky;top:0;z-index:20;flex-direction:row;align-items:center;padding:12px 14px;overflow-x:auto;}
  .sb-brand{border:none;margin:0 12px 0 0;padding:0;}
  .sb-foot{margin-top:0;margin-left:auto;border:none;padding:0;display:flex;align-items:center;gap:10px;}
  .nav-item{margin:0 4px 0 0;white-space:nowrap;}
  .main{padding:18px 16px 50px;}
}
@yield('page-style')
</style>
</head>
<body>
<div class="shell">
  <div class="sidebar">
    <div class="sb-brand">
      <div class="brand-mark">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4 10c0-3 2-6 6-7v2c-2.5 1-4 3-4 5H4z" fill="#E3A11C"/>
          <path d="M6 11h12v2a6 6 0 0 1-6 6 6 6 0 0 1-6-6v-2z" fill="#F6EFE0"/>
          <rect x="5" y="10" width="14" height="1.6" rx="0.8" fill="#F6EFE0"/>
        </svg>
      </div>
      <span>NotaDapur</span>
    </div>

    <a href="{{ route('pos.index') }}" class="nav-item {{ request()->routeIs('pos.*') ? 'active' : '' }}"><span class="dot"></span>Transaksi (POS)</a>
    @if(auth()->user()->isPemilik())
      <a href="{{ route('dashboard.index') }}" class="nav-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}"><span class="dot"></span>Dashboard Analisis</a>
      <a href="{{ route('stok.index') }}" class="nav-item {{ request()->routeIs('stok.*') ? 'active' : '' }}"><span class="dot"></span>Manajemen Stok</a>
    @endif

    <div class="sb-foot">
      <div class="role-pill">{{ auth()->user()->isPemilik() ? 'Pemilik Usaha' : 'Kasir' }} &middot; {{ auth()->user()->name }}</div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="logout-btn" type="submit">Keluar</button>
      </form>
    </div>
  </div>

  <div class="main">
    @yield('content')
  </div>
</div>
<div class="toast" id="toast"></div>
<script>
function showToast(msg){
  var t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'toast show';
  clearTimeout(window._toastT);
  window._toastT = setTimeout(function(){ t.className = 'toast'; }, 2600);
}
@if(session('status'))
  document.addEventListener('DOMContentLoaded', function(){ showToast(@json(session('status'))); });
@endif
</script>
@yield('page-script')
</body>
</html>
