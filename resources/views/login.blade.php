<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - SiPBar</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
html,body{height:100%}
body{margin:0;padding:14px;background:#eef2f7;font-family:'DM Sans','Segoe UI',sans-serif;font-size:14px;color:#475569}
h1,h2{font-family:'Plus Jakarta Sans','Segoe UI',sans-serif;margin:0}

/* kartu utama */
.kartu-login{--H:calc(100vh - 28px);position:relative;height:var(--H);background:#fff;border-radius:22px;overflow:hidden;box-shadow:0 10px 40px rgba(15,23,42,.10)}
@supports (height:100dvh){.kartu-login{--H:calc(100dvh - 28px)}}

/* panggung persegi (sisi = tinggi kartu) tempat lingkaran-lingkaran */
.panggung{position:absolute;left:0;top:0;height:100%;aspect-ratio:1/1}
.bola{position:absolute;border-radius:50%}
.besar{left:-1%;top:-6%;width:92%;height:92%;z-index:1;
    background:radial-gradient(circle at 30% 25%,#2c3f5c,#102a4c 55%,#0b2140);
    display:flex;flex-direction:column;justify-content:center;padding:0 19% 17% 16%;color:#d5deea}
.k1{left:-14%;top:66%;width:44%;height:44%;z-index:2;background:linear-gradient(135deg,#27507f,#1d3a5f)}
.k2{left:46%;top:68%;width:32%;height:32%;z-index:3;background:linear-gradient(135deg,#2f5f9a,#24456f);box-shadow:0 14px 34px rgba(11,33,64,.30)}
.k3{position:absolute;right:-2%;bottom:-9%;height:26%;aspect-ratio:1/1;border-radius:50%;z-index:1;background:linear-gradient(135deg,#e0b43c,#c99d25)}

/* teks dalam lingkaran */
.merek{display:flex;gap:12px;align-items:center;color:#fff;font-size:18px;font-weight:700;margin-bottom:3.5vh}
.logo{width:46px;height:46px;border-radius:10px;background:#c99d25;color:#102a4c;display:flex;align-items:center;justify-content:center;font-weight:700}
.merek small{display:block;font-size:12px;font-weight:400;color:#e0b43c}
.salam{font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:#fff;font-size:clamp(24px,5vh,44px);letter-spacing:.04em;line-height:1.1}
.sub{margin-top:10px;color:#e0b43c;font-weight:700;letter-spacing:.12em;font-size:clamp(11px,1.6vh,13px)}
.paragraf{line-height:1.7;margin:2vh 0 0;font-size:clamp(12px,1.7vh,14px)}

/* form kanan */
.kanan{position:absolute;z-index:4;top:0;bottom:0;left:calc(var(--H) * .92);right:0;display:flex;align-items:center;justify-content:center;padding:24px;overflow:auto}
.form{width:100%;max-width:400px;margin:auto 0}
.form h2{color:#1e293b;font-size:clamp(30px,5.4vh,44px)}
.ket{margin:8px 0 0;line-height:1.5}
.kolom{position:relative;margin-top:16px}
.kolom .ikon{position:absolute;left:16px;top:50%;transform:translateY(-50%);width:20px;height:20px;color:#102a4c;pointer-events:none}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)}
input[type=text],input[type=password]{width:100%;height:54px;padding:0 74px 0 48px;background:#f1f5f9;border:0;border-radius:12px;font:inherit;font-size:15px;color:#0f172a}
input::placeholder{color:#94a3b8}
input[type=text]:focus,input[type=password]:focus{outline:none;background:#e9eef5;box-shadow:0 0 0 2px rgba(16,42,76,.25)}
input:-webkit-autofill{-webkit-box-shadow:0 0 0 1000px #f1f5f9 inset;-webkit-text-fill-color:#0f172a}
.mata{position:absolute;right:14px;top:50%;transform:translateY(-50%);border:0;background:none;color:#102a4c;font:700 12px 'DM Sans',sans-serif;letter-spacing:.08em;text-transform:uppercase;cursor:pointer;padding:6px}
.baris-ingat{display:flex;justify-content:space-between;align-items:center;margin-top:14px;font-size:13px}
.baris-ingat label{display:flex;gap:8px;align-items:center;cursor:pointer;color:#475569}
.baris-ingat input{width:16px;height:16px;accent-color:#102a4c}
.lupa{background:none;border:0;color:#102a4c;font:700 13px 'DM Sans',sans-serif;cursor:pointer;padding:0}
.lupa:hover{text-decoration:underline}
.masuk{width:100%;height:54px;margin-top:22px;border:0;border-radius:12px;background:#102a4c;color:#fff;font:700 16px 'DM Sans',sans-serif;cursor:pointer;transition:.15s;box-shadow:0 8px 20px rgba(16,42,76,.25)}
.masuk:hover{background:#0b2140}
.galat{margin-top:16px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:10px 14px;border-radius:10px;font-size:13px}
.catatan{text-align:center;margin:26px 0 0;font-size:12.5px;line-height:1.6;color:#64748b}
.merek-hp{display:none}

dialog.lp{border:0;border-radius:16px;padding:0;width:min(400px,92vw);box-shadow:0 20px 50px rgba(15,23,42,.35)}
dialog.lp::backdrop{background:rgba(15,23,42,.55)}
.lp-isi{padding:26px;text-align:center}
.lp-isi h3{margin:0 0 8px;font-family:'Plus Jakarta Sans',sans-serif;color:#102a4c;font-size:19px}
.lp-isi p{margin:0 0 20px;line-height:1.6}
.lp-isi button{height:44px;padding:0 28px;border:0;border-radius:10px;background:#102a4c;color:#fff;font:700 14px 'DM Sans',sans-serif;cursor:pointer}

.hero-hp{display:none}

@media (max-width:900px){
    body{padding:0;background:#f6f2e7}
    .kartu-login{display:flex;flex-direction:column;height:auto;min-height:100dvh;border-radius:0;box-shadow:none;overflow:visible;background:#f6f2e7}
    .panggung,.k3{display:none}

    /* banner yang memudar ke bawah */
    .hero-hp{display:flex;flex-direction:column;align-items:center;text-align:center;position:relative;overflow:hidden;padding:120px 24px 14px}
    .hero-hp::before{content:"";position:absolute;left:0;right:0;top:0;height:270px;
        background:
            radial-gradient(circle at 12% 18%,rgba(224,180,60,.38) 0,rgba(224,180,60,0) 36%),
            radial-gradient(circle at 88% 8%,rgba(70,115,170,.65) 0,rgba(70,115,170,0) 46%),
            linear-gradient(180deg,#0b2140 0%,#102a4c 36%,rgba(16,42,76,.5) 68%,#f6f2e7 100%)}
    .hero-hp>*{position:relative;z-index:1}
    .hero-hp .logo{width:78px;height:78px;font-size:26px;border-radius:22px;box-shadow:0 0 0 6px rgba(246,242,231,.9),0 14px 30px rgba(16,42,76,.28)}
    .hero-hp .nama{margin-top:16px;color:#102a4c;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:26px}
    .hero-hp .tag{color:#64748b;font-size:13px;margin-top:2px}

    /* form */
    .kanan{position:static;flex:1;background:none;margin:0;border-radius:0;align-items:flex-start;padding:14px 30px 34px;overflow:visible}
    .form{max-width:440px;margin:0 auto}
    .merek-hp{display:none}
    .form h2{text-align:center;font-size:20px;color:#102a4c}
    .form h2::after{content:"";display:block;width:44px;height:3px;border-radius:3px;background:#c99d25;margin:8px auto 0}
    .ket{text-align:center;font-size:13px;margin-top:10px}

    .kolom{margin-top:18px}
    .kolom .ikon{display:none}
    .kolom label.sr{position:static;width:auto;height:auto;clip:auto;overflow:visible;display:block;font-size:12px;color:#64748b;margin-bottom:2px}
    input[type=text],input[type=password]{height:40px;padding:0 64px 6px 0;background:transparent;border:0;border-bottom:1.5px solid #cfc8b0;border-radius:0;font-size:16px}
    input[type=text]:focus,input[type=password]:focus{background:transparent;box-shadow:none;border-bottom-color:#102a4c}
    input:-webkit-autofill{-webkit-box-shadow:0 0 0 1000px #f6f2e7 inset;-webkit-text-fill-color:#0f172a}
    .mata{right:0;top:auto;bottom:6px;transform:none}

    .baris-ingat{margin-top:16px}
    .masuk{height:52px;margin-top:24px;border-radius:999px;box-shadow:0 10px 22px rgba(16,42,76,.28)}
    .catatan{margin-top:22px}
}
</style>
</head>
<body>
<div class="kartu-login">
    <div class="panggung">
        <div class="bola besar" style="align-items: center; text-align: center; padding: 0 16% 8% 16%;">
            <div class="merek" style="margin-bottom: 30px; justify-content: center; width: 100%;">
                <img src="{{ asset('logo.png') }}" alt="SiPBar" style="width: 85%; max-height: 130px; object-fit: contain; filter: drop-shadow(0 4px 12px rgba(0,0,0,0.25));">
            </div>
            <div class="salam" style="font-size: clamp(22px, 4vh, 34px); letter-spacing: 0.08em; margin-top: 10px;">SELAMAT DATANG</div>
            <div class="sub" style="margin-top: 8px; font-size: clamp(11px, 1.5vh, 13px); color: #e0b43c; letter-spacing: 0.15em;">PORTAL PERSEDIAAN KANTOR PEMERINTAH</div>
        </div>
        <div class="bola k1"></div>
        <div class="bola k2"></div>
    </div>
    <div class="k3"></div>
    <div class="hero-hp" style="padding: 90px 24px 24px;">
        <img src="{{ asset('logo.png') }}" alt="SiPBar" style="width: 200px; max-height: 100px; object-fit: contain; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.2));">
    </div>

    <main class="kanan">
        <form class="form" method="POST" action="/login">
            @csrf
            <div class="merek-hp" style="margin-bottom: 20px; text-align: center;">
                <img src="{{ asset('logo.png') }}" alt="SiPBar" style="width: 160px; max-height: 80px; object-fit: contain;">
            </div>

            <h2>Masuk</h2>
            <p class="ket">Gunakan akun yang telah terdaftar oleh Admin.</p>

            @error('username') <div class="galat">{{ $message }}</div> @enderror

            <div class="kolom">
                <label class="sr" for="username">Username</label>
                <svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Username" required autofocus autocomplete="username">
            </div>

            <div class="kolom">
                <label class="sr" for="password">Password</label>
                <svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                <input id="password" name="password" type="password" placeholder="Password" required autocomplete="current-password">
                <button class="mata" type="button" onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password'; this.textContent=p.type==='password'?'Lihat':'Tutup'">Lihat</button>
            </div>

            <div class="baris-ingat">
                <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button type="button" class="lupa" onclick="document.getElementById('dlg-lupa').showModal()">Lupa password?</button>
            </div>

            <button class="masuk">Masuk ke Sistem</button>

            <p class="catatan">Pendaftaran akun mandiri dinonaktifkan.<br>Hubungi Admin jika memerlukan akses.</p>
        </form>
    </main>
</div>

<dialog class="lp" id="dlg-lupa">
    <div class="lp-isi">
        <h3>Lupa password?</h3>
        <p>Hubungi Admin (Pengelola BMN) untuk mengatur ulang password akun kamu.</p>
        <button type="button" onclick="this.closest('dialog').close()">Mengerti</button>
    </div>
</dialog>
<x-toast />
</body>
</html>