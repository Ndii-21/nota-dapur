<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — NotaDapur</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;700;800&family=Space+Mono:wght@400;700&family=Inter:wght@400;500;600&display=swap');
*{box-sizing:border-box;}
body{margin:0;font-family:'Inter',sans-serif;background:#211D19;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;
  background-image:radial-gradient(circle at 15% 20%, rgba(227,161,28,0.08), transparent 40%), radial-gradient(circle at 85% 80%, rgba(108,138,94,0.10), transparent 45%);}
.login-card{width:100%;max-width:380px;background:#F6EFE0;color:#211D19;border-radius:4px;padding:32px 28px 28px;box-shadow:0 24px 60px rgba(0,0,0,0.45);}
.brand-row{display:flex;align-items:center;gap:10px;margin-bottom:4px;}
.brand-mark{width:34px;height:34px;border-radius:50%;background:#33421F;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.brand-mark svg{width:18px;height:18px;}
.brand-name{font-family:'Sora',sans-serif;font-weight:800;font-size:19px;letter-spacing:-0.02em;}
.brand-tag{font-size:11.5px;color:#6B5F49;margin:2px 0 22px;letter-spacing:0.02em;}
.field-label{font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:#8A7D5F;font-weight:600;display:block;margin:14px 0 6px;}
.field-input{width:100%;padding:11px 12px;border:1.5px solid #D9CBAA;border-radius:3px;font-family:'Space Mono',monospace;font-size:14px;background:#FDFAF2;color:#211D19;}
.field-input:focus{outline:none;border-color:#33421F;}
.login-btn{width:100%;margin-top:20px;padding:12px;border:none;border-radius:3px;background:#E3A11C;color:#3A2703;font-family:'Sora',sans-serif;font-weight:700;font-size:14px;cursor:pointer;}
.login-btn:hover{background:#EFAE33;}
.login-foot{margin-top:16px;font-size:11.5px;color:#9A8C6C;line-height:1.5;}
.login-err{background:#FBEAE1;color:#5A1F09;border:1px solid #E9C3AB;font-size:12.5px;padding:8px 10px;border-radius:3px;margin-top:14px;}
</style>
</head>
<body>
  <div class="login-card">
    <div class="brand-row">
      <div class="brand-mark">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4 10c0-3 2-6 6-7v2c-2.5 1-4 3-4 5H4z" fill="#E3A11C"/>
          <path d="M6 11h12v2a6 6 0 0 1-6 6 6 6 0 0 1-6-6v-2z" fill="#F6EFE0"/>
          <rect x="5" y="10" width="14" height="1.6" rx="0.8" fill="#F6EFE0"/>
        </svg>
      </div>
      <span class="brand-name">NotaDapur</span>
    </div>
    <div class="brand-tag">Sistem Penjualan &amp; Manajemen Stok — UMKM Kuliner</div>

    <form method="POST" action="{{ route('login.attempt') }}">
      @csrf
      <label class="field-label">Nama pengguna</label>
      <input class="field-input" type="text" name="username" value="{{ old('username') }}" placeholder="kasir / pemilik" autofocus>

      <label class="field-label">Kata sandi</label>
      <input class="field-input" type="password" name="password" placeholder="••••••••">

      <button class="login-btn" type="submit">Masuk</button>
    </form>

    @error('username')
      <div class="login-err">{{ $message }}</div>
    @enderror

    <div class="login-foot">Akun demo: <strong>kasir</strong> / kasir123 (Kasir) atau <strong>pemilik</strong> / pemilik123 (Pemilik Usaha).</div>
  </div>
</body>
</html>
