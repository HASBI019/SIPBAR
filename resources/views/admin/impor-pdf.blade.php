@extends('layouts.app')

@section('judul', 'Pratinjau Import PDF')
@section('isi')
<style>
.ringkas{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:16px}
.ringkas .kartu{margin:0}
.ringkas b{display:block;font-size:30px;margin-top:4px}
.peringatan{background:#fffbeb;border:1px solid #fde68a;color:#92400e;border-radius:10px;padding:12px 16px;margin-bottom:16px}
.bahaya{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;border-radius:10px;padding:14px 16px;margin-bottom:16px}
.mono{font-family:monospace}
.naik{color:#15803d;font-weight:700}.turun{color:#dc2626;font-weight:700}
</style>

<div class="ringkas">
    <div class="kartu">Barang terbaca<b>{{ $total }}</b></div>
    <div class="kartu">Barang baru<b>{{ count($baru) }}</b></div>
    <div class="kartu">Diperbarui<b>{{ count($ubah) }}</b></div>
    <div class="kartu">Tidak berubah<b>{{ $sama }}</b></div>
    <div class="kartu" style="{{ $hapus->count() ? 'color:#b91c1c' : '' }}">Akan dihapus<b>{{ $hapus->count() }}</b></div>
</div>

@if ($menunggu > 0)
<div class="peringatan"><b>Perhatian:</b> masih ada {{ $menunggu }} permintaan yang menunggu persetujuan. Sebaiknya proses dulu sebelum menyimpan import, supaya saldonya tidak bertabrakan.</div>
@endif

@if ($hapus->count())
<div class="bahaya">
    <b>{{ $hapus->count() }} barang akan dihapus</b> karena tidak ada di PDF ini (beserta riwayatnya):
    <div style="margin-top:6px;font-size:13px">
        @foreach ($hapus->take(10) as $h) {{ $h->kode }} - {{ $h->nama }}<br> @endforeach
        @if ($hapus->count() > 10) …dan {{ $hapus->count() - 10 }} lainnya @endif
    </div>
</div>
@endif

<div class="kartu">
    <p>Data di aplikasi akan <b>diganti mengikuti PDF</b>: saldo diperbarui, barang baru ditambahkan, dan barang yang tidak ada di PDF <b>dihapus</b>. Hanya barang baru dan barang yang berubah ditampilkan di bawah.</p>
    <div class="baris">
        <form method="POST" action="/barang/impor-pdf/simpan"
              onsubmit="return confirm('Simpan hasil import ini? Data di aplikasi akan diganti mengikuti pilihan kamu.')">
            @csrf
            <div style="margin-bottom:12px">
                <label style="display:block;margin-bottom:6px;cursor:pointer">
                    <input type="radio" name="mode" value="semua" checked style="width:auto">
                    <b>Semua barang</b> ({{ $total }} barang), {{ $hapus->count() }} barang di aplikasi akan dihapus
                </label>
                <label style="display:block;cursor:pointer">
                    <input type="radio" name="mode" value="saldo" style="width:auto">
                    <b>Hanya yang ada saldo</b> ({{ $nSaldo }} barang), {{ $hapusSaldo }} barang di aplikasi akan dihapus
                </label>
            </div>
            <button>Simpan Import</button>
        </form>
        <a href="/barang" class="btn" style="padding:9px 15px;border:1px solid #cbd5e1;border-radius:8px;text-decoration:none;color:#0f172a">Batal</a>
    </div>
</div>

@php $tampil = array_slice(array_merge($baru, $ubah), 0, 300); @endphp
<div class="kartu">
    <table>
        <tr><th>Status</th><th>Kode</th><th>Nama Barang</th><th>Satuan</th><th style="text-align:right">Saldo Lama</th><th style="text-align:right">Saldo Baru</th></tr>
        @forelse ($tampil as $r)
            <tr>
                <td>{{ isset($r['lama']) ? 'Diperbarui' : 'Baru' }}</td>
                <td class="mono">{{ $r['kode'] }}</td>
                <td>{{ $r['nama'] }}</td>
                <td>{{ $r['satuan'] }}</td>
                <td style="text-align:right">{{ $r['lama'] ?? '-' }}</td>
                <td style="text-align:right" class="{{ isset($r['lama']) ? ($r['saldo'] < $r['lama'] ? 'turun' : ($r['saldo'] > $r['lama'] ? 'naik' : '')) : '' }}">{{ $r['saldo'] }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Tidak ada perubahan.</td></tr>
        @endforelse
    </table>
    @if (count($baru) + count($ubah) > 300)
        <p class="kecil">Menampilkan 300 baris pertama dari {{ count($baru) + count($ubah) }}. Semua tetap diproses saat disimpan.</p>
    @endif
</div>
@endsection