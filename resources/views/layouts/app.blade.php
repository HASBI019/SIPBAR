<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('judul', 'SiPBar') - SiPBar</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
html{zoom:.84}
*{box-sizing:border-box}
body{margin:0;font-family:'DM Sans','Segoe UI',sans-serif;font-size:14px;background:#f7f8fc;color:#1e293b}
.sidebar{position:fixed;top:0;bottom:0;left:0;width:270px;background:#102a4c;color:#fff;display:flex;flex-direction:column}
.merek{display:flex;gap:12px;align-items:center;padding:16px 18px;border-bottom:1px solid #24405f;font-weight:700;font-size:18px}
.logo{width:42px;height:42px;border-radius:10px;background:#c99d25;color:#102a4c;display:flex;align-items:center;justify-content:center}
.merek small{display:block;font-size:12px;font-weight:400;color:#e0b43c}
.peran{padding:14px 18px;border-bottom:1px solid #24405f;background:#0b2140}
.peran small{display:block;color:#94a3b8;font-size:13px}
.peran b{font-size:16px}
.menu{flex:1;min-height:0;overflow:auto;padding:12px 14px}
.menu a{display:flex;gap:12px;align-items:center;color:#e2e8f0;text-decoration:none;padding:11px 12px;border-radius:10px;margin-bottom:4px;font-weight:600;font-size:15px;white-space:nowrap}
.menu a svg{width:19px;height:19px;color:#e0b43c;flex-shrink:0}
.menu a:hover{background:#1d3a5f}
.menu a.aktif,.menu a.aktif svg{color:#102a4c}
.menu a.aktif{background:#c99d25}
.lencana{margin-left:auto;background:#102a4c;color:#fff;border-radius:6px;padding:1px 9px;font-size:12px}
.menu a:not(.aktif) .lencana{background:#24405f}
.pengguna{padding:14px 18px;border-top:1px solid #24405f;background:#0b2140}
.pengguna b{display:block}
.pengguna small{color:#94a3b8}
.pengguna button{width:100%;margin-top:10px;background:#3a2a45;color:#fff;border:1px solid #5a4a65}
.utama{margin-left:270px}
.atas{background:#fff;border-bottom:1px solid #e2e8f0;padding:12px 28px;display:flex;justify-content:space-between;align-items:center}
.jejak{display:flex;gap:10px;align-items:center;color:#94a3b8;font-size:15px}
.jejak b{color:#0f172a;font-size:22px}
.akun{display:flex;gap:14px;align-items:center;text-align:right}
.akun b{display:block}
.akun small{color:#64748b;font-size:12px}
.akun button{background:#fff;color:#1e293b;border:1px solid #cbd5e1}
.isi{padding:24px 28px;overflow-x:auto}
.kartu{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px;margin-bottom:16px}
input,select{padding:9px 11px;border:1px solid #cbd5e1;border-radius:8px;font:inherit}
button{padding:9px 15px;border:0;border-radius:8px;background:#102a4c;color:#fff;font:inherit;cursor:pointer}
.baris{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:10px}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px;border-bottom:1px solid #e2e8f0;vertical-align:top}
th{background:#f8fafc;color:#334155}
.info{color:#166534}.galat,.merah{color:#b91c1c}
.tbl-ikon{display:inline-flex;gap:8px;align-items:center;justify-content:center}
.tbl-ikon svg{width:16px;height:16px}

/* scrollbar tipis */
.menu::-webkit-scrollbar,.tabel-geser::-webkit-scrollbar{width:6px;height:6px}
.menu::-webkit-scrollbar-thumb{background:#2c4a70;border-radius:6px}
.tabel-geser::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:6px}

/* pesan error form */
.salah{border-color:#dc2626 !important;background:#fef2f2}
.pesan-salah{color:#dc2626;font-size:12.5px;margin-top:4px;flex-basis:100%;order:9}

/* kotak konfirmasi */
dialog.kfm{border:0;border-radius:16px;padding:0;width:min(420px,92vw);box-shadow:0 20px 50px rgba(15,23,42,.35)}
dialog.kfm::backdrop{background:rgba(15,23,42,.55)}
.kfm-isi{padding:26px 26px 22px;text-align:center}
.kfm-ikon{width:52px;height:52px;border-radius:50%;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;background:#fffbeb;color:#c99d25}
.kfm-ikon.bahaya{background:#fef2f2;color:#dc2626}
.kfm-isi h3{margin:0 0 8px;font-size:18px;color:#0f172a}
.kfm-isi p{margin:0 0 22px;color:#475569;font-size:15px;line-height:1.5}
.kfm-aksi{display:flex;gap:10px;justify-content:center}
.kfm-aksi button{flex:1;height:44px;border-radius:10px;font-weight:700;font-size:15px}
.kfm-batal{background:#fff;color:#0f172a;border:1px solid #cbd5e1}
.kfm-ok{background:#102a4c;color:#fff}
.kfm-ok.bahaya{background:#dc2626}

/* notifikasi langsung */
#live-wadah{position:fixed;top:18px;right:18px;z-index:300;display:flex;flex-direction:column;gap:10px;width:min(340px,92vw)}
.live-toast{display:flex;gap:12px;align-items:center;background:#fff;border:1px solid #e2e8f0;border-left:5px solid #c99d25;border-radius:12px;padding:13px 15px;box-shadow:0 12px 32px rgba(15,23,42,.22);animation:liveMasuk .3s ease}
.live-toast b{display:block;color:#0f172a;font-size:14px}
.live-toast span{display:block;color:#64748b;font-size:12.5px;margin-top:2px}
.live-toast button{margin-left:auto;white-space:nowrap;padding:8px 12px;font-size:13px;font-weight:700}
.live-toast .x{background:none;color:#94a3b8;font-size:20px;line-height:1;padding:0 2px}
@keyframes liveMasuk{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:none}}

/* ===== Responsif ===== */
.burger{display:none;background:#fff;color:#102a4c;border:1px solid #cbd5e1;padding:8px 10px;margin-right:6px}
.burger svg{width:20px;height:20px}
.gelap{display:none;position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:90}

@media (max-width:900px){
    html{zoom:1}
    body{font-size:15px}

    /* sidebar jadi laci */
    .sidebar{transform:translateX(-100%);transition:transform .25s ease;z-index:100;width:280px;max-width:84vw;height:100dvh;bottom:auto}
    .sidebar.buka{transform:none;box-shadow:0 0 40px rgba(0,0,0,.4)}
    .gelap.buka{display:block}
    .utama{margin-left:0}
    .burger{display:inline-flex}

    /* header menempel di atas */
    .atas{position:sticky;top:0;z-index:50;padding:10px 14px;padding-top:max(10px,env(safe-area-inset-top))}
    .jejak{gap:6px;min-width:0}
    .jejak>span{display:none}
    .jejak b{font-size:18px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .akun>div:first-child{display:none}
    .isi{padding:14px 12px;padding-bottom:max(24px,env(safe-area-inset-bottom))}

    /* hanya tabel yang bisa digeser ke samping */
    .isi{overflow-x:hidden}
    .panel{overflow:hidden !important}
    .kartu{overflow:visible !important}
    .tabel-geser{overflow-x:auto;-webkit-overflow-scrolling:touch;max-width:100%}
    .tabel-geser table{min-width:640px}
    dialog .tabel-geser table{min-width:560px}

    /* susunan berdampingan jadi bertumpuk */
    .atas-baris,.panel-atas>.baris{flex-direction:column !important;align-items:stretch !important;gap:14px !important}
    .aksi-atas{justify-content:flex-start !important}
    .cari{flex-direction:column !important;align-items:stretch !important}
    .cari input,.cari select{width:100% !important;min-width:0 !important}
    .tab{max-width:100%;overflow-x:auto}
    .tab a{white-space:nowrap}
    .panel-atas{padding:16px}
    .panel-atas h2{font-size:21px}
    .kaki{flex-direction:column;align-items:flex-start !important}
    .ringkas{grid-template-columns:1fr 1fr !important}
    .meta,.pm-meta,.dua{grid-template-columns:1fr !important}
    .pm-meta>div+div{border-left:0 !important;border-top:1px solid #e2e8f0}

    /* pop-up hampir selebar layar */
    dialog{width:96vw !important;max-width:96vw !important;overflow-x:hidden}
    .m-isi,.pm-isi,.dlg{padding:18px !important}
    .pm-kepala,.m-kepala{padding:16px 18px !important}

    /* dokumen SPB di pop-up */
    .doc{font-size:10pt;overflow-wrap:anywhere}
    .doc table{min-width:0 !important}
    .doc-kop,.doc-kop tbody{display:block}
    .doc-kop tr{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
    .doc-kop td{width:auto !important}
    .doc-kop td:nth-child(2){flex:1;min-width:0}
    .doc-kode{width:100% !important;text-align:left !important}
    .doc-judul{font-size:14pt}
    .doc-nomor{font-size:10pt}
    .doc-info,.doc-info tbody{display:block}
    .doc-info tr{display:grid;grid-template-columns:120px 10px 1fr;margin-bottom:2px}
    .doc-info td{width:auto !important;padding:4px 8px}
    .doc>div:last-child{margin-left:25% !important;width:75% !important}

    /* cegah layar zoom sendiri di iPhone saat mengetik */
    input,select,textarea{font-size:16px}
    #live-wadah{left:12px;right:12px;width:auto}
}
@media (max-width:480px){
    .ringkas{grid-template-columns:1fr !important}
}
</style>
</head>
<body>
@php
$admin = auth()->user()->role === 'admin';
$jumlahMenunggu = $admin ? \App\Models\Permintaan::where('status', 'menunggu')->count() : 0;
$jumlahRequest = $admin ? \DB::table('request_barangs')->where('status', 'menunggu')->count() : 0;
$jumlahRiwayat = 0;
if (! $admin && auth()->user()->bagian_id) {
    $kunci = 'riwayat_dilihat_'.auth()->id();
    $terakhir = \Illuminate\Support\Facades\Cache::get($kunci);
    if (! $terakhir) {
        \Illuminate\Support\Facades\Cache::forever($kunci, now()->toDateTimeString());
    } else {
        $jumlahRiwayat = \App\Models\Permintaan::where('bagian_id', auth()->user()->bagian_id)
            ->whereIn('status', ['disetujui', 'ditolak'])
            ->where('updated_at', '>', $terakhir)
            ->count();
    }
}
$menu = $admin ? [
    ['dashboard', 'Dashboard', 'layout-dashboard', 0],
    ['permintaan', 'Permintaan Masuk', 'inbox', $jumlahMenunggu],
    ['request-barang', 'Request Barang Baru', 'package-plus', $jumlahRequest],
    ['barang', 'Data Barang', 'package', 0],
    ['bagian', 'Bagian & Akun', 'users', 0],
    ['laporan', 'Laporan', 'file-bar-chart', 0],
] : [
    ['dashboard', 'Beranda', 'layout-dashboard', 0],
    ['ajukan', 'Ajukan Permintaan', 'clipboard-list', 0],
    ['request-barang', 'Request Barang Baru', 'package-plus', 0],
    ['riwayat', 'Riwayat Saya', 'history', $jumlahRiwayat],
];
@endphp
<div class="gelap" id="gelap"></div>
<aside class="sidebar">
    <div class="merek" style="padding: 16px 20px; justify-content: center;">
        <img src="{{ asset('logo.png') }}" alt="SiPBar" style="width: 100%; max-height: 75px; object-fit: contain;">
    </div>
    <div class="peran"><small>{{ $admin ? 'Administrator Persediaan' : 'Unit Pemohon' }}</small><b>{{ $admin ? 'Pengelola BMN' : (auth()->user()->bagian->nama ?? auth()->user()->name) }}</b></div>
    <nav class="menu">
        @foreach ($menu as [$url, $nama, $ikon, $jumlah])
            <a href="/{{ $url }}" class="{{ request()->is($url) ? 'aktif' : '' }}">
                <i data-lucide="{{ $ikon }}"></i>{{ $nama }}
                @if ($jumlah > 0) <span class="lencana">{{ $jumlah }}</span> @endif
            </a>
        @endforeach
    </nav>
    <div class="pengguna">
        <b>{{ auth()->user()->name }}</b>
        <small>{{ auth()->user()->nip ? 'NIP '.auth()->user()->nip : ($admin ? 'Pengelola BMN' : 'Seksi') }}</small>
        <div style="display:flex;gap:8px;margin-top:10px">
            <button type="button" class="tbl-ikon" onclick="document.getElementById('ganti-pw').showModal()" style="flex:1;background:#1d3a5f;border:1px solid #2c4a70"><i data-lucide="key-round"></i>Password</button>
            <form method="POST" action="/logout" style="flex:1" onsubmit="return confirm('Yakin ingin keluar dari akun?')">@csrf <button class="tbl-ikon" style="width:100%;background:#3a2a45;border:1px solid #5a4a65"><i data-lucide="log-out"></i>Keluar</button></form>
        </div>
    </div>
</aside>
<div class="utama">
    <header class="atas">
        <div class="jejak">
            <button type="button" class="burger" id="btn-burger" aria-label="Menu"><i data-lucide="menu"></i></button>
            <span>SiPBar</span><span>›</span><b>@yield('judul')</b>
        </div>
        <div class="akun">
            <div><b>{{ auth()->user()->name }}</b><small>{{ $admin ? 'Pengelola SiPBar' : (auth()->user()->jabatan ?: 'Seksi').(auth()->user()->bagian?->kode ? ' · '.auth()->user()->bagian->kode : '') }}</small></div>
            <form method="POST" action="/logout" onsubmit="return confirm('Yakin ingin keluar dari akun?')">@csrf <button class="tbl-ikon"><i data-lucide="log-out"></i>Logout</button></form>
        </div>
    </header>
    <main class="isi">
        @if (session('info')) <p class="info">{{ session('info') }}</p> @endif
        @foreach ($errors->all() as $e) <p class="galat">{{ $e }}</p> @endforeach
        @yield('isi')
    </main>
</div>

{{-- ===== Dialog ganti password ===== --}}
<dialog id="ganti-pw" style="border:0;border-radius:14px;padding:0;width:min(440px,94vw)">
    <form method="POST" action="/password" id="form-pw" autocomplete="off">
        @csrf
        <div style="background:#102a4c;color:#fff;padding:16px 22px;font-weight:700">Ganti Password Akun</div>
        <div style="padding:20px 22px">
            <label style="font-weight:600">Password Saat Ini</label>
            <input type="password" id="pw-lama" name="password_lama" required style="width:100%;margin:6px 0 12px">
            <label style="font-weight:600">Password Baru</label>
            <input type="password" id="pw-baru" name="password" minlength="6" placeholder="Minimal 6 karakter" required style="width:100%;margin:6px 0 12px">
            <label style="font-weight:600">Konfirmasi Password Baru</label>
            <input type="password" id="pw-konf" name="password_confirmation" required style="width:100%;margin:6px 0 0">
            <div id="pw-pesan" style="font-size:13px;margin-top:6px;min-height:18px"></div>
            <label style="display:flex;gap:8px;align-items:center;margin:10px 0 16px;font-weight:600;font-size:14px;cursor:pointer">
                <input type="checkbox" id="pw-lihat" style="padding:0"> Tampilkan sandi
            </label>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" style="background:#fff;color:#0f172a;border:1px solid #cbd5e1" onclick="this.closest('dialog').close()">Batal</button>
                <button id="pw-simpan">Simpan Password</button>
            </div>
        </div>
    </form>
</dialog>

{{-- ===== Dialog konfirmasi ===== --}}
<dialog id="konfirmasi" class="kfm">
    <div class="kfm-isi">
        <div class="kfm-ikon" id="kfm-ikon">?</div>
        <h3 id="kfm-judul">Konfirmasi</h3>
        <p id="kfm-pesan"></p>
        <div class="kfm-aksi">
            <button type="button" class="kfm-batal" id="kfm-batal">Batal</button>
            <button type="button" class="kfm-ok" id="kfm-ok">Ya, lanjutkan</button>
        </div>
    </div>
</dialog>

<div id="live-wadah"></div>

{{-- ===== Cek sandi ===== --}}
<script>
(function () {
    const form = document.getElementById('form-pw');
    const lama = document.getElementById('pw-lama');
    const baru = document.getElementById('pw-baru');
    const konf = document.getElementById('pw-konf');
    const pesan = document.getElementById('pw-pesan');
    const lihat = document.getElementById('pw-lihat');
    const tombol = document.getElementById('pw-simpan');

    function cek() {
        let teks = '', warna = '', salah = false;
        const pendek = baru.value !== '' && baru.value.length < 6;
        const beda = konf.value !== '' && konf.value !== baru.value;

        if (pendek) { teks = 'Sandi baru minimal 6 karakter.'; warna = '#dc2626'; salah = true; }
        else if (beda) { teks = 'Sandi tidak sama.'; warna = '#dc2626'; salah = true; }
        else if (konf.value !== '') { teks = 'Sandi cocok.'; warna = '#15803d'; }

        pesan.textContent = teks;
        pesan.style.color = warna;
        baru.style.borderColor = pendek ? '#dc2626' : '';
        konf.style.borderColor = beda ? '#dc2626' : (konf.value !== '' ? '#15803d' : '');
        tombol.disabled = salah;
        tombol.style.opacity = salah ? '.5' : '1';
        tombol.style.cursor = salah ? 'not-allowed' : 'pointer';
    }

    baru.addEventListener('input', cek);
    konf.addEventListener('input', cek);

    lihat.addEventListener('change', function () {
        const tipe = lihat.checked ? 'text' : 'password';
        [lama, baru, konf].forEach(i => i.type = tipe);
    });

    document.getElementById('ganti-pw').addEventListener('close', function () {
        form.reset();
        [lama, baru, konf].forEach(i => i.type = 'password');
        cek();
    });
})();
</script>

{{-- ===== Konfirmasi dan pesan error form ===== --}}
<script>
(function () {
    const dlg = document.getElementById('konfirmasi');
    const ikon = document.getElementById('kfm-ikon');
    const judul = document.getElementById('kfm-judul');
    const pesan = document.getElementById('kfm-pesan');
    const ok = document.getElementById('kfm-ok');
    let aksi = null;

    function tampil(teks, lanjut) {
        const keluar = /keluar/i.test(teks);
        const bahaya = keluar || /hapus|nonaktifkan|tolak/i.test(teks);
        pesan.textContent = teks;
        judul.textContent = keluar ? 'Keluar dari akun?' : (bahaya ? 'Yakin?' : 'Konfirmasi');
        ikon.textContent = bahaya ? '!' : '?';
        ikon.classList.toggle('bahaya', bahaya);
        ok.classList.toggle('bahaya', bahaya);
        ok.textContent = keluar ? 'Ya, keluar' : (bahaya ? 'Ya, lanjutkan' : 'Ya, setujui');
        aksi = lanjut;
        dlg.showModal();
    }

    // Konfirmasi: dari tombol (data-konfirmasi) atau form (onsubmit="return confirm('...')")
    document.addEventListener('submit', function (e) {
        const f = e.target;
        if (f.dataset.sudah) return;
        const s = e.submitter;
        const attr = f.getAttribute('onsubmit');
        const m = attr && attr.match(/confirm\(\s*(['"])([\s\S]*)\1\s*\)/);
        const teks = (s && s.dataset.konfirmasi) || (m && m[2]);
        if (!teks) return;

        e.preventDefault();
        e.stopImmediatePropagation();
        tampil(teks, function () {
            f.dataset.sudah = '1';
            if (attr || !s) f.submit(); else f.requestSubmit(s);
        });
    }, true);

    ok.addEventListener('click', function () { dlg.close(); if (aksi) aksi(); });
    document.getElementById('kfm-batal').addEventListener('click', () => dlg.close());

    // Pesan error sendiri, menggantikan balon bawaan browser
    let sudahFokus = false;
    document.addEventListener('invalid', function (e) {
        e.preventDefault();
        const el = e.target, v = el.validity;
        let teks = el.validationMessage;
        if (v.valueMissing) teks = el.dataset.pesan || 'Wajib diisi.';
        else if (v.rangeOverflow) teks = 'Maksimal ' + el.max + '.';
        else if (v.rangeUnderflow) teks = 'Minimal ' + el.min + '.';
        else if (v.tooShort) teks = 'Minimal ' + el.minLength + ' karakter.';

        el.classList.add('salah');
        let p = el.parentNode.querySelector('.pesan-salah[data-untuk="' + (el.name || el.id) + '"]');
        if (!p) {
            p = document.createElement('div');
            p.className = 'pesan-salah';
            p.dataset.untuk = el.name || el.id;
            el.insertAdjacentElement('afterend', p);
        }
        p.textContent = teks;

        if (!sudahFokus) { el.focus(); sudahFokus = true; setTimeout(() => sudahFokus = false, 0); }
    }, true);

    document.addEventListener('input', function (e) {
        const el = e.target;
        el.classList.remove('salah');
        const p = el.parentNode && el.parentNode.querySelector('.pesan-salah[data-untuk="' + (el.name || el.id) + '"]');
        if (p) p.remove();
    });
})();
</script>

{{-- ===== Notifikasi langsung (tanpa refresh) ===== --}}
<script>
(function () {
    if (!document.querySelector('.menu')) return;
    const ADMIN = @json($admin);
    const wadah = document.getElementById('live-wadah');
    const pesan = {
        'permintaan': 'Ada permintaan baru masuk',
        'request-barang': ADMIN ? 'Ada request barang baru' : 'Request barang kamu sudah diproses admin',
        'riwayat': 'Permintaan kamu sudah diproses admin'
    };
    // halaman yang isinya ikut diperbarui otomatis
    const halamanData = ['/dashboard', '/riwayat', '/permintaan', '/request-barang'];
    let siap = false, versiLama = null, perluSegar = false, sudahTawar = false;

    function buatToast(judul, isi, tombol, aksi) {
        const t = document.createElement('div');
        t.className = 'live-toast';
        t.innerHTML = '<div><b></b><span></span></div>';
        t.querySelector('b').textContent = judul;
        t.querySelector('span').textContent = isi;
        if (tombol) {
            const b = document.createElement('button');
            b.type = 'button'; b.textContent = tombol; b.onclick = aksi;
            t.appendChild(b);
        }
        const x = document.createElement('button');
        x.type = 'button'; x.className = 'x'; x.innerHTML = '&times;';
        x.onclick = () => t.remove();
        t.appendChild(x);
        wadah.appendChild(t);
        setTimeout(() => t.remove(), 12000);
    }

    function toast(kunci) {
        const disini = location.pathname === '/' + kunci;
        buatToast(pesan[kunci] || 'Ada pembaruan', disini ? 'Halaman ini sedang diperbarui' : 'Klik untuk melihat',
            disini ? null : 'Buka', () => { location.href = '/' + kunci; });
    }

    // aman dimuat ulang kalau tidak ada pop-up terbuka dan tidak sedang mengetik
    function aman() {
        if (document.querySelector('dialog[open]')) return false;
        const a = document.activeElement;
        if (a && /^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName) && a.type !== 'checkbox' && a.type !== 'radio') return false;
        return true;
    }

    function segarkan() {
        try { sessionStorage.setItem('diperbarui', '1'); } catch (e) {}
        location.reload();
    }

    // setelah dimuat ulang otomatis, beri tahu sebentar
    try {
        if (sessionStorage.getItem('diperbarui')) {
            sessionStorage.removeItem('diperbarui');
            buatToast('Data diperbarui', 'Data terbaru sudah ditampilkan.');
        }
    } catch (e) {}

    async function cek() {
        if (document.hidden) return;
        try {
            const p = new URLSearchParams();
            if (location.pathname === '/riwayat') p.set('riwayat', '1');
            if (location.pathname === '/request-barang') p.set('request', '1');
            const q = p.toString() ? '?' + p.toString() : '';

            const r = await fetch('/notifikasi/hitung' + q, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            if (!r.ok) return;
            const d = await r.json();

            Object.keys(d).forEach(function (k) {
                if (k === 'versi') return;
                const a = document.querySelector('.menu a[href="/' + k + '"]');
                if (!a) return;
                let lencana = a.querySelector('.lencana');
                const lama = lencana ? Number(lencana.textContent) : 0;
                const n = Number(d[k]);

                if (n > 0) {
                    if (!lencana) { lencana = document.createElement('span'); lencana.className = 'lencana'; a.appendChild(lencana); }
                    lencana.textContent = n;
                } else if (lencana) {
                    lencana.remove();
                }
                if (siap && n > lama) toast(k);
            });

            // isi halaman ikut diperbarui kalau datanya berubah
            if (d.versi) {
                if (versiLama !== null && d.versi !== versiLama && halamanData.indexOf(location.pathname) !== -1) {
                    perluSegar = true;
                }
                versiLama = d.versi;
            }
            if (perluSegar) {
                if (aman()) { segarkan(); return; }
                if (!sudahTawar) {
                    sudahTawar = true;
                    buatToast('Ada pembaruan data', 'Selesaikan isian kamu, lalu muat ulang.', 'Muat ulang', segarkan);
                }
            }
            siap = true;
        } catch (e) {}
    }

    cek();
    setInterval(cek, 10000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) cek(); });
})();
</script>

{{-- ===== Laci menu di HP ===== --}}
<script>
(function () {
    const s = document.querySelector('.sidebar');
    const g = document.getElementById('gelap');
    const b = document.getElementById('btn-burger');
    if (!s || !g || !b) return;
    const toggle = (buka) => { s.classList.toggle('buka', buka); g.classList.toggle('buka', buka); };
    b.addEventListener('click', () => toggle(!s.classList.contains('buka')));
    g.addEventListener('click', () => toggle(false));
    s.querySelectorAll('.menu a').forEach(a => a.addEventListener('click', () => toggle(false)));
})();
</script>

{{-- ===== Bungkus tabel supaya hanya tabel yang bergeser di HP ===== --}}
<script>
document.querySelectorAll('.isi table, dialog table').forEach(function (t) {
    if (t.parentElement.classList.contains('tabel-geser')) return;
    // tabel kop dan info di dalam dokumen SPB nggak perlu digeser, cuma tabel barangnya
    if (t.closest('.doc') && !t.classList.contains('doc-tabel')) return;
    const w = document.createElement('div');
    w.className = 'tabel-geser';
    t.parentNode.insertBefore(w, t);
    w.appendChild(t);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/lucide@0.546.0/dist/umd/lucide.min.js"></script>
<script>if (window.lucide) lucide.createIcons();</script>
<script>
// Auto-tutup dropdown export jika klik di luar area
document.addEventListener('click', function(e) {
    const isDropdownClick = e.target.closest('details.ekspor');
    if (!isDropdownClick) {
        document.querySelectorAll('details.ekspor').forEach(d => d.removeAttribute('open'));
    }
});
</script>
<x-toast />
</body>
</html>