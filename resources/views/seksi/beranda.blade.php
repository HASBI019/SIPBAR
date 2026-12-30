@extends('layouts.app')

@section('judul', 'Beranda')
@section('isi')
<style>
.btn{display:inline-flex;gap:8px;align-items:center;padding:10px 16px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;font-weight:600;cursor:pointer;text-decoration:none}
.btn svg{width:16px;height:16px}
.btn-biru{background:#102a4c;border-color:#102a4c;color:#fff}
.btn-hijau{background:#059669;border-color:#059669;color:#fff}
.btn-emas{background:#c99d25;border-color:#c99d25;color:#fff}
.btn-krem{background:#fffbeb;border-color:#fde68a;color:#92400e}

/* Dropdown styling */
details.ekspor{position:relative;display:inline-block}
details.ekspor summary::-webkit-details-marker{display:none}
details.ekspor summary{list-style:none;outline:none}
.ekspor-isi{position:absolute;top:100%;right:0;margin-top:8px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:6px;min-width:110px;box-shadow:0 10px 25px rgba(0,0,0,0.12);z-index:100;display:flex;flex-direction:column;gap:2px}
.ekspor-isi a{display:block;padding:10px 14px;border-radius:8px;text-decoration:none;color:#334155;font-size:14px;font-weight:600;transition:0.2s}
.ekspor-isi a:hover{background:#f1f5f9;color:#102a4c}
details[open] .ekspor-isi{animation:pop .2s ease}
@keyframes pop{from{opacity:0;transform:translateY(-10px) scale(0.95)}to{opacity:1;transform:none}}

.kecil{color:#64748b;font-size:13px}
.mono{font-family:monospace;font-weight:700}
.sambutan{display:flex;justify-content:space-between;align-items:center;gap:20px;padding:26px 28px}
.sambutan .label{color:#b08a14;font-weight:700;font-size:13px;letter-spacing:.5px}
.sambutan h2{margin:6px 0;font-size:30px;color:#0f172a}
.sambutan .aksi{display:flex;gap:12px;flex-shrink:0}
.stat{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:16px}
.stat .kartu{margin:0;display:flex;flex-direction:column;gap:8px}
.stat .atasan{display:flex;justify-content:space-between;align-items:flex-start;color:#475569}
.stat .angka-besar{font-size:34px;font-weight:700;color:#0f172a}
.stat .ket{border-top:1px solid #e2e8f0;padding-top:10px;color:#64748b;font-size:13px}
.ikon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center}
.ikon svg{width:20px;height:20px}
.i-abu{background:#eef2f8;color:#102a4c}.i-emas{background:#fdf6e3;color:#b45309}
.i-hijau{background:#e7f6ee;color:#15803d}.i-merah{background:#fee2e2;color:#dc2626}
.panel{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden}
.panel-atas{display:flex;justify-content:space-between;align-items:center;padding:22px 24px}
.panel-atas h3{margin:0;font-size:20px;color:#0f172a}
.panel table{font-size:14px}
.panel th,.panel td{padding:14px 18px;vertical-align:top}
.st{font-weight:700;display:flex;gap:6px;align-items:center}
.st svg{width:16px;height:16px}
.st-disetujui{color:#15803d}.st-menunggu{color:#b45309}.st-ditolak{color:#dc2626}
.tautan{background:none;border:0;color:#0f172a;text-decoration:underline;font-weight:600;cursor:pointer;padding:0}
dialog.spb{border:0;border-radius:16px;padding:0;width:min(900px,94vw);max-height:92vh;overflow:auto}
dialog::backdrop{background:rgba(15,23,42,.55)}
.spb-kepala{background:#102a4c;color:#fff;padding:16px 24px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:2}
.spb-kepala .aksi{display:flex;gap:8px;align-items:center}
.spb-kepala .btn{padding:8px 14px}
.m-x{background:none;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer;padding:0 6px}
.spb-isi{padding:32px 44px;background:#fff}
.rinci{padding:24px 32px}
@include('admin._spb-css')
</style>

@php $u = auth()->user(); @endphp

<div class="kartu sambutan">
    <div>
        <div class="label">{{ strtoupper($u->bagian->nama ?? '') }}</div>
        <h2>Selamat Datang, {{ $u->name }}</h2>
        <div class="kecil" style="font-size:15px">Pantau ringkasan status permintaan barang persediaan untuk {{ $u->bagian->nama ?? 'seksi Anda' }}.</div>
    </div>
    <div class="aksi">
        <a class="btn" href="/request-barang"><i data-lucide="package-plus"></i>Request Barang Baru</a>
        <a class="btn btn-biru" href="/ajukan"><i data-lucide="clipboard-list"></i>Ajukan Permintaan</a>
    </div>
</div>

<div class="stat">
    <div class="kartu">
        <div class="atasan"><span>Total Permintaan</span><div class="ikon i-abu"><i data-lucide="history"></i></div></div>
        <div class="angka-besar">{{ $total }}</div>
        <div class="ket">Seluruh pengajuan seksi</div>
    </div>
    <div class="kartu">
        <div class="atasan"><span>Menunggu Persetujuan</span><div class="ikon i-emas"><i data-lucide="clock"></i></div></div>
        <div class="angka-besar">{{ $menunggu }}</div>
        <div class="ket">Menunggu keputusan Pengelola BMN</div>
    </div>
    <div class="kartu">
        <div class="atasan"><span>Disetujui &amp; Terbit SPB</span><div class="ikon i-hijau"><i data-lucide="circle-check"></i></div></div>
        <div class="angka-besar">{{ $disetujui }}</div>
        <div class="ket">Siap diunduh (PDF, Word, Excel)</div>
    </div>
    <div class="kartu">
        <div class="atasan"><span>Ditolak</span><div class="ikon i-merah"><i data-lucide="circle-x"></i></div></div>
        <div class="angka-besar">{{ $ditolak }}</div>
        <div class="ket">{{ $requestMenunggu }} request barang baru menunggu</div>
    </div>
</div>

<div class="panel">
    <div class="panel-atas">
        <div>
            <h3>Permintaan Terbaru Seksi Anda</h3>
            <div class="kecil">Menampilkan pengajuan terkini milik {{ $u->bagian->nama ?? 'seksi Anda' }}</div>
        </div>
        <a href="/riwayat" style="color:#0f172a;font-weight:700;text-decoration:none">Lihat Semua Riwayat →</a>
    </div>
    <table>
        <tr>
            <th>Kode / Tanggal</th><th>Keperluan</th><th style="text-align:right">Item</th>
            <th>Status</th><th>Nomor SPB / Keterangan</th><th style="text-align:right">Aksi</th>
        </tr>
        @forelse ($terbaru as $p)
            <tr>
                <td>
                    <span class="mono">REQ-{{ $p->created_at->format('Y') }}-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</span>
                    <div class="kecil">{{ $p->created_at->format('d/m/Y H:i') }}</div>
                </td>
                <td style="max-width:420px">
                    {{ $p->keperluan ?: '-' }}
                    <div class="kecil">{{ $p->items->map(fn ($i) => ($i->barang?->nama ?? $i->nama_barang_baru).' ('.($i->jumlah_disetujui ?? $i->jumlah).' '.ucfirst(strtolower($i->satuan)).')')->implode(' · ') }}</div>
                </td>
                <td style="text-align:right" class="mono">{{ $p->items->count() }} jenis</td>
                <td>
                    <span class="st st-{{ $p->status }}">
                        <i data-lucide="{{ ['menunggu' => 'clock', 'disetujui' => 'circle-check', 'ditolak' => 'circle-x'][$p->status] ?? 'clock' }}"></i>{{ ucfirst($p->status) }}
                    </span>
                </td>
                <td>
                    @if ($p->status === 'disetujui') <span class="mono" style="color:#15803d">{{ $p->nomor_spb }}</span>
                    @elseif ($p->status === 'ditolak') <span style="color:#b91c1c">{{ $p->alasan_tolak }}</span>
                    @else <span class="kecil">-</span>
                    @endif
                </td>
                <td style="text-align:right;white-space:nowrap">
                    @if ($p->status === 'disetujui')
                        <button type="button" class="btn btn-krem" onclick="buka('s{{ $p->id }}')"><i data-lucide="file-text"></i>Lihat SPB</button>
                    @else
                        <button type="button" class="tautan" onclick="buka('d{{ $p->id }}')">Detail</button>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada permintaan. Klik <b>Ajukan Permintaan</b> untuk memulai.</td></tr>
        @endforelse
    </table>
</div>

@foreach ($terbaru as $p)
    @if ($p->status === 'disetujui')
    <dialog class="spb" id="s{{ $p->id }}">
        <div class="spb-kepala">
            <div><b>Dokumen Resmi Surat Permintaan Barang</b><br><span class="mono" style="font-size:13px">{{ $p->nomor_spb }}</span></div>
            <div class="aksi">
                <a class="btn btn-hijau" href="/spb/{{ $p->id }}/excel"><i data-lucide="file-spreadsheet"></i>Excel</a>
                <details class="ekspor">
                    <summary class="btn btn-emas"><i data-lucide="file-text"></i>PDF <i data-lucide="chevron-down"></i></summary>
                    <div class="ekspor-isi">
                        <a href="/spb/{{ $p->id }}/pdf?kertas=f4">F4</a>
                        <a href="/spb/{{ $p->id }}/pdf?kertas=a4">A4</a>
                    </div>
                </details>
                <details class="ekspor">
                    <summary class="btn"><i data-lucide="file-pen-line"></i>Word <i data-lucide="chevron-down"></i></summary>
                    <div class="ekspor-isi">
                        <a href="/spb/{{ $p->id }}/word?kertas=f4">F4</a>
                        <a href="/spb/{{ $p->id }}/word?kertas=a4">A4</a>
                    </div>
                </details>
                <button type="button" class="m-x" onclick="this.closest('dialog').close()">&times;</button>
            </div>
        </div>
        <div class="spb-isi">@include('admin._spb', ['p' => $p])</div>
    </dialog>
    @else
    <dialog class="spb" id="d{{ $p->id }}">
        <div class="spb-kepala">
            <div><b>Rincian Permintaan</b><br><span class="mono" style="font-size:13px">REQ-{{ $p->created_at->format('Y') }}-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</span></div>
            <button type="button" class="m-x" onclick="this.closest('dialog').close()">&times;</button>
        </div>
        <div class="rinci">
            <p><b>Keperluan:</b> {{ $p->keperluan ?: '-' }}</p>
            <p><b>Status:</b> {{ ucfirst($p->status) }}
                @if ($p->status === 'ditolak') <br><span style="color:#b91c1c">Alasan: {{ $p->alasan_tolak }}</span> @endif
            </p>
            <table>
                <tr><th>No.</th><th>Nama Barang</th><th>Kode</th><th style="text-align:right">Diminta</th><th>Satuan</th></tr>
                @foreach ($p->items as $n => $i)
                    <tr>
                        <td>{{ $n + 1 }}</td>
                        <td>{{ $i->barang?->nama ?? $i->nama_barang_baru }}</td>
                        <td class="mono">{{ $i->barang?->kode }}</td>
                        <td style="text-align:right"><b>{{ $i->jumlah }}</b></td>
                        <td>{{ ucfirst(strtolower($i->satuan)) }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    </dialog>
    @endif
@endforeach

<script>
function buka(id) {
    var d = document.getElementById(id);
    d.showModal();
    d.scrollTop = 0;
}
</script>
@endsection