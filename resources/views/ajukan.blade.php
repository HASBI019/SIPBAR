@extends('layouts.app')

@section('judul', 'Ajukan Permintaan')
@section('isi')
<style>
.form-kartu{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:30px 32px}
.form-kartu h2{margin:0;font-size:26px;color:#0f172a}
.kecil{color:#64748b;font-size:13px}
.garis{border:0;border-top:1px solid #e2e8f0;margin:20px 0}
.atas-form{display:grid;grid-template-columns:420px 1fr;gap:22px;align-items:start}
.kotak-seksi{background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:18px 20px}
.kotak-seksi b{display:block;font-size:18px;margin:4px 0 6px;color:#0f172a}
.kotak-seksi .mono{font-family:monospace}
.label{display:block;font-weight:700;margin-bottom:8px;color:#0f172a;font-size:15px}
.label i{color:#dc2626;font-style:normal}
textarea{width:100%;min-height:84px;padding:14px 16px;border:1px solid #cbd5e1;border-radius:12px;font:inherit;font-size:15px;resize:vertical}
.judul-daftar{display:flex;justify-content:space-between;align-items:flex-end;margin:26px 0 12px;gap:14px}
.judul-daftar h3{margin:0;font-size:18px;color:#0f172a}
.btn-tambah{display:inline-flex;gap:8px;align-items:center;padding:11px 18px;border-radius:10px;border:1px solid #fde68a;background:#fffbeb;color:#92400e;font-weight:700;cursor:pointer;white-space:nowrap}
.btn-tambah svg{width:16px;height:16px}
.tabel-barang{border:1px solid #e2e8f0;border-radius:12px;overflow:hidden}
.tabel-barang table{font-size:14px}
.tabel-barang th{background:#f8fafc;padding:14px 16px}
.tabel-barang td{padding:12px 16px;vertical-align:middle}
.tabel-barang input.cari-barang{width:100%;height:46px;border-radius:10px;padding:0 44px 0 14px;font-size:15px}
.tabel-barang input.jml{width:150px;height:46px;border-radius:10px;text-align:center;font-size:16px}
.kolom{position:relative}
.panah{position:absolute;right:6px;top:50%;transform:translateY(-50%);width:34px;height:34px;border:0;background:transparent;color:#475569;font-size:16px;cursor:pointer;border-radius:8px;padding:0}
.panah:hover{background:#f1f5f9}
.mono{font-family:monospace}
.r{text-align:right}
.hapus{background:none;border:0;color:#94a3b8;cursor:pointer;padding:6px}
.hapus:not(:disabled):hover{color:#dc2626}
.hapus:disabled{opacity:.4;cursor:not-allowed}
.hapus svg{width:18px;height:18px}
.peringatan{display:none;gap:10px;align-items:center;background:#fffbeb;border:1px solid #fde68a;color:#92400e;border-radius:10px;padding:14px 16px;margin-top:20px}
.peringatan svg{width:18px;height:18px;flex-shrink:0}
.kirim{display:flex;justify-content:flex-end;border-top:1px solid #e2e8f0;margin-top:22px;padding-top:20px}
.btn-kirim{display:inline-flex;gap:10px;align-items:center;height:52px;padding:0 26px;border:0;border-radius:10px;background:#102a4c;color:#fff;font-weight:700;font-size:16px;cursor:pointer}
.btn-kirim:disabled{background:#94a3b8;cursor:not-allowed}
.btn-kirim svg{width:18px;height:18px}
#menu-barang{display:none;position:fixed;z-index:1000;background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 12px 30px rgba(15,23,42,.22);overflow-y:auto;overscroll-behavior:contain;padding:6px}
#menu-barang .opsi{padding:10px 12px;border-radius:8px;cursor:pointer}
#menu-barang .opsi.sorot,#menu-barang .opsi:hover{background:#f1f5f9}
#menu-barang .opsi b{color:#0f172a}
#menu-barang .kd{font-family:monospace;color:#64748b;font-size:12.5px;margin-left:10px}
#menu-barang .sd{color:#15803d;font-size:12.5px;margin-top:2px}
#menu-barang .kosong{padding:14px;color:#64748b}

@media (max-width:900px){
    .form-kartu{padding:18px 16px}
    .form-kartu h2{font-size:21px}
    .atas-form{grid-template-columns:1fr}
    .judul-daftar{flex-direction:column;align-items:stretch}
    .btn-tambah{justify-content:center}
    .kirim{justify-content:stretch}
    .btn-kirim{width:100%;justify-content:center}
    .tabel-barang{overflow:visible}
}
</style>

@php
    $u = auth()->user();
    $daftar = $barangs->where('saldo', '>', 0)->values();
    $dataBarang = $daftar->map(fn ($b) => [
        'id' => $b->id, 'kode' => $b->kode, 'nama' => $b->nama,
        'satuan' => ucfirst(strtolower($b->satuan)), 'saldo' => (int) $b->saldo,
    ]);
@endphp

<form id="form" class="form-kartu" method="POST" action="/ajukan">
    @csrf
    <h2>Formulir Pengajuan Permintaan Barang</h2>
    <div class="kecil" style="font-size:15px;margin-top:6px">Kode barang, satuan, dan saldo di sistem terisi otomatis. Jumlah diminta tidak dapat melebihi saldo.</div>
    <hr class="garis">

    <div class="atas-form">
        <div class="kotak-seksi">
            <div class="kecil" style="font-size:14px">Bagian / Seksi Pemohon</div>
            <b>{{ $u->bagian->nama ?? '-' }}</b>
            <div class="kecil" style="font-size:14px">{{ $u->name }}@if ($u->nip) · NIP <span class="mono">{{ $u->nip }}</span>@endif</div>
        </div>
        <div>
            <label class="label" for="keperluan">Keperluan Permintaan <i>*</i></label>
            <textarea id="keperluan" name="keperluan" maxlength="200" placeholder="Contoh: Keperluan ATK penyusunan laporan keuangan dan operasional pelayanan bulan ini">{{ old('keperluan') }}</textarea>
        </div>
    </div>

    <div class="judul-daftar">
        <div>
            <h3>Daftar Barang yang Diminta</h3>
            <div class="kecil" style="font-size:14px">Anda dapat menambahkan beberapa jenis barang sekaligus dalam satu pengajuan. Yang tampil hanya barang dengan saldo tersedia.</div>
        </div>
        <button type="button" class="btn-tambah" onclick="tambahBaris()"><i data-lucide="plus"></i>Tambah Barang</button>
    </div>

    <div class="tabel-barang">
        <table>
            <tr>
                <th style="width:50px">No.</th><th>Nama Barang</th><th style="width:170px">Kode Barang</th>
                <th style="width:100px">Satuan</th><th class="r" style="width:120px">Saldo Sistem</th>
                <th style="width:190px;text-align:center">Jumlah Diminta</th><th style="width:70px;text-align:center">Hapus</th>
            </tr>
            <tbody id="baris"></tbody>
        </table>
    </div>

    <div id="peringatan" class="peringatan"><i data-lucide="circle-alert"></i><span id="pesan"></span></div>

    <div class="kirim">
        <button id="kirim" class="btn-kirim" disabled><i data-lucide="send"></i>Kirim Permintaan Barang</button>
    </div>
</form>

<script>
const DATA = @json($dataBarang);
let urut = 0, aktif = null, sorot = -1, hasil = [];
const menu = document.createElement('div');
menu.id = 'menu-barang';
document.body.appendChild(menu);

function esc(t) {
    return String(t).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function gambar() {
    // Ambil semua ID barang yang sudah dipilih
    const dipilih = Array.from(document.querySelectorAll('#baris input[type=hidden]'))
        .map(i => i.value)
        .filter(id => id !== '');

    menu.innerHTML = hasil.length
        ? hasil.map(function (b, n) {
            const isDipilih = dipilih.includes(String(b.id));
            const kelasOpsi = 'opsi' + (n === sorot ? ' sorot' : '') + (isDipilih ? ' dipilih' : '');
            return '<div class="' + kelasOpsi + '" data-n="' + n + '"' + (isDipilih ? ' style="pointer-events:none; opacity:0.4; background:#f1f5f9"' : '') + '>' +
                '<div><b>' + esc(b.nama) + '</b><span class="kd">' + esc(b.kode) + '</span></div>' +
                '<div class="sd">Saldo ' + b.saldo + ' ' + esc(b.satuan) + '</div></div>';
        }).join('')
        : '<div class="kosong">Barang tidak ditemukan atau saldonya habis. Gunakan menu Request Barang Baru.</div>';
}

function tutup() {
    menu.style.display = 'none';
    aktif = null;
}

function tampil(input, semua) {
    const q = semua ? '' : input.value.trim().toLowerCase();
    hasil = DATA.filter(function (b) { return !q || (b.nama + ' ' + b.kode).toLowerCase().indexOf(q) !== -1; }).slice(0, 300);
    sorot = hasil.length ? 0 : -1;
    aktif = input;
    gambar();

    const r = input.getBoundingClientRect();
    const lebar = Math.min(Math.max(r.width, 480), window.innerWidth - 24);
    const bawah = window.innerHeight - r.bottom;
    menu.style.width = lebar + 'px';
    menu.style.left = Math.max(12, Math.min(r.left, window.innerWidth - lebar - 12)) + 'px';
    menu.style.display = 'block';
    if (bawah < 300 && r.top > bawah) {
        menu.style.top = '';
        menu.style.bottom = (window.innerHeight - r.top + 4) + 'px';
        menu.style.maxHeight = Math.min(340, r.top - 16) + 'px';
    } else {
        menu.style.bottom = '';
        menu.style.top = (r.bottom + 4) + 'px';
        menu.style.maxHeight = Math.min(340, bawah - 16) + 'px';
    }
}

function kosongkan(tr) {
    tr.querySelector('input[type=hidden]').value = '';
    tr.querySelector('.kode').textContent = '-';
    tr.querySelector('.sat').textContent = '-';
    tr.querySelector('.saldo').textContent = '-';
    tr.dataset.saldo = '';
}

function pilihHasil(n) {
    const b = hasil[n];
    if (!b || !aktif) return;
    const tr = aktif.closest('tr');
    aktif.value = b.nama;
    tr.querySelector('input[type=hidden]').value = b.id;
    tr.querySelector('.kode').textContent = b.kode;
    tr.querySelector('.sat').textContent = b.satuan;
    tr.querySelector('.saldo').textContent = b.saldo;
    tr.dataset.saldo = b.saldo;
    tutup();
    cek();
    const jml = tr.querySelector('.jml');
    jml.focus();
    jml.select();
}

menu.addEventListener('mousedown', function (e) {
    e.preventDefault();
    const o = e.target.closest('.opsi');
    if (o) pilihHasil(parseInt(o.dataset.n, 10));
});

function tambahBaris() {
    const i = urut++;
    const tr = document.createElement('tr');
    tr.innerHTML =
        '<td class="no"></td>' +
        '<td><div class="kolom"><input class="cari-barang" placeholder="Ketik atau pilih nama barang..." autocomplete="off">' +
        '<button type="button" class="panah" tabindex="-1" title="Lihat daftar barang">&#9662;</button></div>' +
        '<input type="hidden" name="items[' + i + '][barang_id]"></td>' +
        '<td class="mono kode">-</td><td class="sat">-</td><td class="r saldo">-</td>' +
        '<td style="text-align:center"><input class="jml" type="number" min="1" value="1" name="items[' + i + '][jumlah]"></td>' +
        '<td style="text-align:center"><button type="button" class="hapus" title="Hapus baris"><i data-lucide="trash-2"></i></button></td>';
    document.getElementById('baris').appendChild(tr);

    const cari = tr.querySelector('.cari-barang');
    cari.addEventListener('focus', function () { tampil(cari, tr.querySelector('input[type=hidden]').value !== ''); });
    cari.addEventListener('input', function () { kosongkan(tr); tampil(cari, false); cek(); });
    cari.addEventListener('blur', tutup);
    cari.addEventListener('keydown', function (e) {
        if (menu.style.display !== 'block') return;
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            if (!hasil.length) return;
            sorot = e.key === 'ArrowDown' ? Math.min(sorot + 1, hasil.length - 1) : Math.max(sorot - 1, 0);
            gambar();
            const s = menu.querySelector('.sorot');
            if (s) s.scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter') {
            if (sorot >= 0) { e.preventDefault(); pilihHasil(sorot); }
        } else if (e.key === 'Escape') {
            tutup();
        }
    });
    tr.querySelector('.panah').addEventListener('mousedown', function (e) {
        e.preventDefault();
        if (menu.style.display === 'block' && aktif === cari) { tutup(); return; }
        cari.focus();
        tampil(cari, true);
    });
    tr.querySelector('.jml').addEventListener('input', cek);
    tr.querySelector('.hapus').addEventListener('click', function () { tr.remove(); rapikan(); cek(); });

    if (window.lucide) lucide.createIcons();
    rapikan();
    cek();
}

function rapikan() {
    const semua = document.querySelectorAll('#baris tr');
    semua.forEach(function (tr, n) {
        tr.querySelector('.no').textContent = n + 1;
        tr.querySelector('.hapus').disabled = semua.length === 1;
    });
}

function cek() {
    let pesan = '';
    if (document.getElementById('keperluan').value.trim() === '') pesan = 'Keperluan permintaan wajib diisi.';

    const dipakai = {};
    document.querySelectorAll('#baris tr').forEach(function (tr, n) {
        if (pesan) return;
        const id = tr.querySelector('input[type=hidden]').value;
        const jml = parseInt(tr.querySelector('.jml').value, 10);
        const saldo = parseInt(tr.dataset.saldo, 10);
        if (!id) { pesan = 'Pilih barang dari daftar pada baris ' + (n + 1) + '.'; return; }
        if (dipakai[id]) { pesan = 'Barang yang sama dipilih lebih dari sekali.'; return; }
        dipakai[id] = true;
        if (isNaN(jml) || jml < 1) { pesan = 'Jumlah pada baris ' + (n + 1) + ' minimal 1.'; return; }
        if (jml > saldo) { pesan = 'Jumlah pada baris ' + (n + 1) + ' (' + jml + ') melebihi saldo (' + saldo + ').'; }
    });

    document.getElementById('pesan').textContent = pesan;
    document.getElementById('peringatan').style.display = pesan ? 'flex' : 'none';
    document.getElementById('kirim').disabled = pesan !== '';
}

document.getElementById('keperluan').addEventListener('input', cek);
document.getElementById('form').addEventListener('submit', function (e) { cek(); if (document.getElementById('kirim').disabled) e.preventDefault(); });
window.addEventListener('scroll', function (e) { if (e.target === menu || menu.contains(e.target)) return; tutup(); }, true);
window.addEventListener('resize', tutup);
tambahBaris();
</script>
@endsection