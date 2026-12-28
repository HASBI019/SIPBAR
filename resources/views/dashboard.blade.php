@extends('layouts.app')
@section('judul', 'Dashboard')
@section('isi')
@can('admin')
@php

    $totalBarang = \App\Models\Barang::count();
    $menunggu = \App\Models\Permintaan::where('status', 'menunggu')->count();
    $requestBaru = \DB::table('request_barangs')->where('status', 'menunggu')->count();
    $menipis = \App\Models\Barang::where('saldo', '>', 0)->whereColumn('saldo', '<=', 'stok_minimum')->count();
    $habis = \App\Models\Barang::where('saldo', 0)->count();

    $hitung = \App\Models\Permintaan::selectRaw('bagian_id, status, count(*) as c')
        ->groupBy('bagian_id', 'status')->get()->groupBy('bagian_id');
    $unit = \DB::table('permintaan_items as i')
        ->join('permintaans as p', 'p.id', '=', 'i.permintaan_id')
        ->where('p.status', 'disetujui')
        ->selectRaw('p.bagian_id, sum(coalesce(i.jumlah_disetujui, i.jumlah)) as u')
        ->groupBy('p.bagian_id')->pluck('u', 'bagian_id');

    $seksi = \App\Models\Bagian::where('aktif', true)->orderBy('nama')->get()->map(function ($b) use ($hitung, $unit) {
        $per = ($hitung[$b->id] ?? collect())->pluck('c', 'status');
        $b->setuju = (int) ($per['disetujui'] ?? 0);
        $b->tunggu = (int) ($per['menunggu'] ?? 0);
        $b->tolak = (int) ($per['ditolak'] ?? 0);
        $b->total = $b->setuju + $b->tunggu + $b->tolak;
        $b->unit = (int) ($unit[$b->id] ?? 0);
        return $b;
    });
    $maks = max(1, $seksi->max('total'));

    $perhatian = \App\Models\Barang::whereColumn('saldo', '<=', 'stok_minimum')->orderBy('saldo')->limit(6)->get();
    $antrean = \App\Models\Permintaan::with(['bagian', 'user', 'items'])->where('status', 'menunggu')->latest()->limit(5)->get();
@endphp

<style>
.stat{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:18px}
.stat .kartu{margin:0;display:flex;flex-direction:column;gap:8px}
.stat .atasan{display:flex;justify-content:space-between;align-items:flex-start;color:#475569}
.stat .angka-besar{font-size:34px;font-weight:700;color:#0f172a}
.stat .ket{border-top:1px solid #e2e8f0;padding-top:10px;color:#64748b;font-size:13px}
.ikon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center}
.ikon svg{width:20px;height:20px}
.i-biru{background:#eef2f8;color:#102a4c}.i-emas{background:#fdf6e3;color:#b45309}.i-merah{background:#fee2e2;color:#dc2626}
.grid2{display:grid;grid-template-columns:3fr 2fr;gap:16px;margin-bottom:18px;align-items:start}
.grid2 .kartu{margin:0}
.judul-kartu{display:flex;align-items:center;gap:10px;font-size:17px;font-weight:700;color:#0f172a}
.judul-kartu svg{width:20px;height:20px}
.sub{color:#64748b;font-size:13px;margin:4px 0 14px}
.legenda{display:flex;gap:16px;font-size:13px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid #e2e8f0}
.titik{display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:6px;vertical-align:middle}
.seksi-baris{padding:12px 4px}
.seksi-atas{display:flex;justify-content:space-between;font-size:14px;margin-bottom:8px}
.seksi-atas code{font-weight:700;margin-right:8px}
.batang{height:26px;background:#eef2f8;border-radius:4px;overflow:hidden;display:flex}
.s-setuju{background:#102a4c}.s-tunggu{background:#c99d25}.s-tolak{background:#ef4444}
.rinci{display:flex;gap:16px;margin-top:6px;font-size:12px;color:#64748b}
.stok-baris{display:flex;justify-content:space-between;padding:12px 0;border-top:1px solid #e2e8f0}
.stok-baris small{display:block;color:#64748b;font-family:monospace}
.kanan{text-align:right;font-weight:700}
.st-habis{color:#dc2626;font-size:13px}.st-tipis{color:#b45309;font-size:13px}
.tombol-biru{display:inline-flex;gap:8px;align-items:center;background:#102a4c;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px;font-weight:600}
.tombol-biru svg{width:16px;height:16px}
.antrean-kepala{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.mono{font-family:monospace;font-weight:700}
@@media (max-width:1100px){.stat{grid-template-columns:1fr 1fr}.grid2{grid-template-columns:1fr}}
</style>

<div class="stat">
    <div class="kartu">
        <div class="atasan"><span>Total Jenis Barang</span><div class="ikon i-biru"><i data-lucide="package"></i></div></div>
        <div class="angka-besar">{{ $totalBarang }}</div>
        <div class="ket">Terdaftar di Data Barang</div>
    </div>
    <div class="kartu">
        <div class="atasan"><span>Permintaan Menunggu</span><div class="ikon i-emas"><i data-lucide="clock"></i></div></div>
        <div class="angka-besar">{{ $menunggu }}</div>
        <div class="ket">{{ $requestBaru }} request barang baru menunggu</div>
    </div>
    <div class="kartu">
        <div class="atasan"><span>Stok Menipis</span><div class="ikon i-emas"><i data-lucide="triangle-alert"></i></div></div>
        <div class="angka-besar">{{ $menipis }}</div>
        <div class="ket">Saldo di bawah batas minimum</div>
    </div>
    <div class="kartu">
        <div class="atasan"><span>Stok Habis</span><div class="ikon i-merah"><i data-lucide="circle-x"></i></div></div>
        <div class="angka-besar">{{ $habis }}</div>
        <div class="ket">Saldo sistem 0 (perlu pengadaan)</div>
    </div>
</div>

<div class="grid2">
    <div class="kartu">
        <div class="judul-kartu"><i data-lucide="chart-column"></i>Grafik Permintaan Barang per Seksi</div>
        <div class="sub">Distribusi pengajuan Disetujui, Menunggu, Ditolak, dan total unit keluar</div>
        <div class="legenda">
            <span><i class="titik s-setuju"></i>Disetujui</span>
            <span><i class="titik s-tunggu"></i>Menunggu</span>
            <span><i class="titik s-tolak"></i>Ditolak</span>
        </div>
        @forelse ($seksi as $s)
            <div class="seksi-baris">
                <div class="seksi-atas">
                    <span><code>{{ strtoupper(\App\Models\User::where('bagian_id', $s->id)->value('username') ?? '-') }}</code>{{ $s->nama }}</span>
                    <span>{{ $s->total }} pengajuan · <b>{{ $s->unit }} unit keluar</b></span>
                </div>
                <div class="batang">
                    <div class="s-setuju" style="width: {{ $s->setuju / $maks * 100 }}%"></div>
                    <div class="s-tunggu" style="width: {{ $s->tunggu / $maks * 100 }}%"></div>
                    <div class="s-tolak" style="width: {{ $s->tolak / $maks * 100 }}%"></div>
                </div>
                <div class="rinci"><span>Disetujui: {{ $s->setuju }}</span><span>Menunggu: {{ $s->tunggu }}</span><span>Ditolak: {{ $s->tolak }}</span></div>
            </div>
        @empty
            <p>Belum ada bagian.</p>
        @endforelse
    </div>

    <div class="kartu">
        <div class="antrean-kepala">
            <div>
                <div class="judul-kartu">Perhatian Stok Persediaan</div>
                <div class="sub" style="margin-bottom:0">Barang dengan stok habis atau menipis</div>
            </div>
            <a href="/barang" style="color:#0f172a;font-weight:600;text-decoration:none">Data Barang →</a>
        </div>
        @forelse ($perhatian as $b)
            <div class="stok-baris">
                <div><b>{{ $b->nama }}</b><small>{{ $b->kode }} · Min. {{ $b->stok_minimum }} {{ $b->satuan }}</small></div>
                <div class="kanan">
                    {{ $b->saldo }} {{ $b->satuan }}
                    <div class="{{ $b->saldo == 0 ? 'st-habis' : 'st-tipis' }}">{{ $b->saldo == 0 ? 'Stok Habis' : 'Menipis' }}</div>
                </div>
            </div>
        @empty
            <p>Semua stok aman.</p>
        @endforelse
    </div>
</div>

<div class="kartu">
    <div class="antrean-kepala">
        <div>
            <div class="judul-kartu">Antrean Permintaan Menunggu Persetujuan</div>
            <div class="sub" style="margin-bottom:0">Segera tinjau untuk menerbitkan Surat Permintaan Barang (SPB)</div>
        </div>
        <a class="tombol-biru" href="/permintaan">Kelola Permintaan Masuk <i data-lucide="arrow-right"></i></a>
    </div>
    <table>
        <tr><th>Kode &amp; Waktu</th><th>Bagian / Seksi</th><th>Keperluan</th><th style="text-align:right">Total Item</th></tr>
        @forelse ($antrean as $p)
            <tr>
                <td><span class="mono">REQ-{{ $p->created_at->format('Y') }}-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</span><br><small style="color:#64748b">{{ $p->created_at->format('d/m/Y H:i') }}</small></td>
                <td><b>{{ $p->bagian->nama ?? '-' }}</b><br><small style="color:#64748b">{{ $p->user->name ?? '-' }}</small></td>
                <td>{{ $p->keperluan ?: '-' }}</td>
                <td style="text-align:right" class="mono">{{ $p->items->count() }} jenis</td>
            </tr>
        @empty
            <tr><td colspan="4">Tidak ada permintaan yang menunggu.</td></tr>
        @endforelse
    </table>
</div>
@else
    <div class="kartu">Halo, {{ auth()->user()->name }}. Selamat datang di SiPBar.</div>
@endcan
@endsection