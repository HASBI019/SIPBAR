<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - SiPBar</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html, body {
    min-height: 100%;
}

body {
    min-height: 100vh;
    padding: 25px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'DM Sans', sans-serif;
    background: linear-gradient(135deg, #1b72c9, #0958a8);
    color: #334155;
}

button, input {
    font-family: inherit;
}

/* ==============================
   KARTU LOGIN
================================ */

.kartu-login {
    position: relative;
    width: min(1020px, 100%);
    min-height: 560px;
    background: #ffffff;
    border-radius: 24px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 28px 65px rgba(0, 35, 85, 0.30);
}

/* ==============================
   DEKORASI BOLA 3D
================================ */

.bola-3d {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle at 30% 28%, #4da1f0 0%, #1971c7 48%, #07468c 100%);
    box-shadow: 12px 18px 36px rgba(4, 42, 92, 0.28);
}

/* Lingkaran biru raksasa di kiri (melengkung ke kanan) */
.bola-utama {
    width: 780px;
    height: 780px;
    top: -135px;
    left: -260px;
    background: radial-gradient(circle at 28% 25%, #2e84d8 0%, #0e62b5 52%, #084487 100%);
    box-shadow: 10px 0 30px rgba(7, 56, 112, 0.12);
    z-index: 1;
}

/* Bola kecil terpotong di kiri bawah */
.bola-kiri-bawah {
    width: 240px;
    height: 240px;
    bottom: -95px;
    left: -55px;
    z-index: 3;
}

/* Bola sedang di tengah bawah (menimpa lengkungan) */
.bola-tengah {
    width: 235px;
    height: 235px;
    bottom: 22px;
    left: 225px;
    z-index: 4;
}

/* Bola terpotong di pojok kanan bawah */
.bola-kanan-bawah {
    width: 190px;
    height: 190px;
    bottom: -75px;
    right: -65px;
    z-index: 2;
}

/* ==============================
   BAGIAN KIRI (TEKS WELCOME)
================================ */

.panggung {
    position: relative;
    width: 50%;
    min-height: 560px;
    display: flex;
    align-items: flex-start;
    padding: 115px 40px 60px 85px;
    color: #ffffff;
    z-index: 5;
}

.panggung-isi {
    position: relative;
    width: 100%;
    max-width: 310px;
    text-align: left;
}

.salam {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 40px;
    font-weight: 800;
    letter-spacing: 1.5px;
    line-height: 1.15;
    margin-bottom: 10px;
}

.sub {
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.94);
    margin-bottom: 20px;
}

.deskripsi {
    font-size: 12.5px;
    line-height: 1.85;
    color: rgba(255, 255, 255, 0.80);
}

/* ==============================
   BAGIAN KANAN (FORM)
================================ */

.kanan {
    flex: 1;
    min-width: 0;
    padding: 60px 70px 55px 55px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    z-index: 5;
}

.form {
    width: 100%;
    max-width: 350px;
}

.form h2 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #2b3445;
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 8px;
}

.ket {
    font-size: 12.5px;
    color: #8c98a9;
    margin-bottom: 28px;
    line-height: 1.65;
}

/* ==============================
   INPUT
================================ */

.kolom {
    position: relative;
    margin-bottom: 16px;
}

.kolom input {
    width: 100%;
    height: 52px;
    padding: 0 58px 0 48px;
    background: #f3f5f8;
    border: 1px solid #eef1f5;
    border-radius: 10px;
    outline: none;
    font-size: 13.5px;
    color: #334155;
    transition: all 0.25s ease;
}

.kolom input::placeholder {
    color: #9aa5b4;
}

.kolom input:focus {
    background: #ffffff;
    border-color: #0e5ca8;
    box-shadow: 0 0 0 3px rgba(14, 92, 168, 0.10);
}

.kolom .ikon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    color: #475569;
    pointer-events: none;
}

.tombol-lihat {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #0e5ca8;
    font-size: 10.5px;
    font-weight: 800;
    cursor: pointer;
    letter-spacing: 0.5px;
}

/* ==============================
   INGAT SAYA & LUPA SANDI
================================ */

.baris-ingat {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin: 10px 0 24px;
    font-size: 12px;
}

.baris-ingat label {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #64748b;
    cursor: pointer;
}

.baris-ingat input {
    accent-color: #0c4d91;
    width: 14px;
    height: 14px;
    cursor: pointer;
}

.baris-ingat a {
    color: #0c58a6;
    text-decoration: none;
    font-weight: 600;
}

.baris-ingat a:hover {
    text-decoration: underline;
}

/* ==============================
   TOMBOL LOGIN
================================ */

.masuk {
    width: 100%;
    height: 50px;
    background: #0c4b8e;
    color: #ffffff;
    border: none;
    border-radius: 9px;
    font-size: 14.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 8px 18px rgba(12, 75, 142, 0.22);
}

.masuk:hover {
    background: #093b70;
    transform: translateY(-1px);
    box-shadow: 0 10px 22px rgba(12, 75, 142, 0.30);
}

/* ==============================
   PEMISAH & FOOTER
================================ */

.footer-login {
    text-align: center;
    margin-top: 26px;
    font-size: 12px;
    color: #8c98a9;
}

.footer-login a {
    color: #0c58a6;
    text-decoration: none;
    font-weight: 700;
}

.footer-login a:hover {
    text-decoration: underline;
}

/* ==============================
   ERROR
================================ */

.galat {
    margin-bottom: 15px;
    padding: 11px 13px;
    border-radius: 8px;
    color: #dc2626;
    background: #fef2f2;
    border: 1px solid #fecaca;
    font-size: 12px;
}

/* ==============================
   DIALOG LUPA KATA SANDI
================================ */

.lp {
    border: none;
    border-radius: 18px;
    padding: 30px;
    width: min(400px, calc(100% - 30px));
    margin: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.22);
}

.lp::backdrop {
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(3px);
}

.lp-isi h3 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 20px;
    color: #172033;
}

.lp-isi p {
    color: #64748b;
    font-size: 13px;
    margin: 12px 0 24px;
    line-height: 1.8;
}

.lp-isi button {
    width: 100%;
    background: #0c4b8e;
    color: #ffffff;
    border: none;
    padding: 13px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

/* ==============================
   RESPONSIVE TABLET
================================ */

@media(max-width: 900px) {
    .bola-utama {
        width: 680px;
        height: 680px;
        left: -270px;
    }

    .bola-tengah {
        width: 190px;
        height: 190px;
        left: 190px;
    }

    .panggung {
        padding: 95px 30px 50px 50px;
    }

    .kanan {
        padding: 45px 40px 45px 30px;
    }

    .salam {
        font-size: 33px;
    }
}

/* ==============================
   RESPONSIVE HP
================================ */

@media(max-width: 680px) {
    body {
        padding: 15px;
    }

    .kartu-login {
        flex-direction: column;
        min-height: auto;
        border-radius: 20px;
    }

    .bola-utama {
        width: 620px;
        height: 620px;
        top: -360px;
        left: 50%;
        transform: translateX(-50%);
    }

    .bola-kiri-bawah {
        width: 120px;
        height: 120px;
        top: 150px;
        bottom: auto;
        left: -40px;
    }

    .bola-tengah {
        width: 110px;
        height: 110px;
        top: 165px;
        bottom: auto;
        left: auto;
        right: -25px;
    }

    .bola-kanan-bawah {
        width: 120px;
        height: 120px;
        bottom: -60px;
        right: -45px;
    }

    .panggung {
        width: 100%;
        min-height: 230px;
        padding: 45px 28px 35px;
        align-items: center;
    }

    .panggung-isi {
        max-width: 100%;
        text-align: center;
    }

    .salam {
        font-size: 30px;
    }

    .sub {
        font-size: 12px;
        margin-bottom: 10px;
    }

    .deskripsi {
        font-size: 11.5px;
        max-width: 280px;
        margin: 0 auto;
    }

    .kanan {
        padding: 45px 26px 40px;
    }

    .form h2 {
        font-size: 29px;
    }
}
</style>
</head>

<body>

<div class="kartu-login">

    <!-- BOLA DEKORASI 3D -->
    <div class="bola-3d bola-utama"></div>
    <div class="bola-3d bola-kiri-bawah"></div>
    <div class="bola-3d bola-tengah"></div>
    <div class="bola-3d bola-kanan-bawah"></div>

    <!-- BAGIAN KIRI -->
    <div class="panggung">
        <div class="panggung-isi">
            <div class="salam">
                SELAMAT DATANG
            </div>

            <div class="sub">
                PORTAL SISTEM SIPBAR
            </div>

            <p class="deskripsi">
                Sistem Permintaan Barang untuk membantu
                pengelolaan dan proses pengajuan kebutuhan
                barang secara lebih mudah, cepat, dan terstruktur.
            </p>
        </div>
    </div>

    <!-- BAGIAN KANAN -->
    <main class="kanan">
        <form class="form" method="POST" action="/login">
            @csrf

            <h2>Masuk</h2>

            <p class="ket">
                Silakan masuk menggunakan akun Anda untuk mengakses sistem.
            </p>

            <!-- ERROR LOGIN -->
            @error('username')
                <div class="galat">
                    {{ $message }}
                </div>
            @enderror

            <!-- NAMA PENGGUNA -->
            <div class="kolom">
                <svg class="ikon" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                    <path d="M3 22a9 9 0 0 1 18 0H3Z"/>
                </svg>

                <input
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Nama Pengguna"
                    required
                    autofocus
                >
            </div>

            <!-- KATA SANDI -->
            <div class="kolom">
                <svg class="ikon" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17 8h-1V6a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2ZM10 6a2 2 0 1 1 4 0v2h-4V6Zm3 10.73V19h-2v-2.27a2 2 0 1 1 2 0Z"/>
                </svg>

                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Kata Sandi"
                    required
                >

                <button
                    type="button"
                    class="tombol-lihat"
                    onclick="togglePassword()"
                    id="lihatPassword"
                >
                    LIHAT
                </button>
            </div>

            <!-- INGAT SAYA -->
            <div class="baris-ingat">
                <label>
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <a href="#" onclick="document.getElementById('dlg-lupa').showModal(); return false;">
                    Lupa Kata Sandi?
                </a>
            </div>

            <!-- TOMBOL MASUK -->
            <button type="submit" class="masuk">
                Masuk
            </button>

            <!-- FOOTER -->
            <div class="footer-login">
                Belum punya akun?
                <a href="#" onclick="document.getElementById('dlg-lupa').showModal(); return false;">
                    Hubungi Admin
                </a>
            </div>
        </form>
    </main>

</div>

<!-- DIALOG LUPA KATA SANDI -->
<dialog class="lp" id="dlg-lupa">
    <div class="lp-isi">
        <h3>Lupa Kata Sandi?</h3>
        <p>
            Silakan hubungi Administrator (Pengelola SPB)
            untuk melakukan reset kata sandi akun Anda.
        </p>
        <button type="button" onclick="this.closest('dialog').close()">
            Dimengerti
        </button>
    </div>
</dialog>

<!-- TOAST LARAVEL -->
<x-toast />

<!-- JAVASCRIPT -->
<script>
function togglePassword() {
    const password = document.getElementById('password');
    const tombol = document.getElementById('lihatPassword');

    if (password.type === 'password') {
        password.type = 'text';
        tombol.textContent = 'TUTUP';
    } else {
        password.type = 'password';
        tombol.textContent = 'LIHAT';
    }
}
</script>

</body>
</html>