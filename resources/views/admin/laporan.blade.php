@extends('layouts.app')

@section('judul', 'Laporan')
@section('isi')
<style>
.panel{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;margin-bottom:16px}
.panel-atas{padding:24px}
.atas-baris{display:flex;justify-content:space-between;gap:24px;align-items:flex-start}
.panel-atas h2{margin:0;font-size:26px;color:#0f172a}
.kecil{color:#64748b;font-size:13px}
.btn{display:inline-flex;gap:8px;align-items:center;padding:10px 16px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;font-weight:600;cursor:pointer;text-decoration:none}
.btn svg{width:16px;height:16px}
.btn-hijau{background:#059669;border-color:#059669;color:#fff}
.btn-emas{background:#c99d25;border-color:#c99d25;color:#fff}
.btn-krem{background:#fffbeb;border-color:#fde68a;color:#92400e}
.ekspor{position:relative}
.ekspor summary{list-style:none;cursor:pointer}
.ekspor summary::-webkit-details-marker{display:none}
.ekspor-isi{position:absolute;right:0;top:calc(100% + 6px);background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 10px 25px rgba(15,23,42,.18);min-width:250px;padding:6px;z-index:5}
.ekspor-isi a{display:flex;gap:10px;align-items:center;padding:10px 12px;border-radius:8px;color:#0f172a;text-decoration:none;font-weight:600}
.ekspor-isi a:hover{background:#f1f5f9}
.ekspor-isi svg{width:16px;height:16px;color:#475569}
.filter{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:20px;padding-top:20px;border-top:1px solid #e2e8f0}
.filter label{display:block;font-weight:700;margin-bottom:8px;color:#334155}
.filter select,.filter input{width:100%;height:46px;border-radius:10px}
.angka{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:16px}
.angka .kartu{margin:0}
.angka b{display:block;font-size:34px;margin-top:6px}
.panel table{font-size:14px}
.panel th,.panel td{padding:14px 16px;vertical-align:top}
.mono{font-family:monospace;font-weight:700}
.sel-rinci{min-width:280px;max-width:460px}
.rincian-daftar{display:flex;flex-direction:column;gap:2px;margin-top:6px}
.rincian-baris{display:grid;grid-template-columns:auto 1fr auto;gap:10px;align-items:baseline;font-size:12.5px;line-height:1.5;color:#475569}
.rincian-baris .r-kode{font-family:monospace;font-size:11.5px;color:#94a3b8;white-space:nowrap}
.rincian-baris .r-nama{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.rincian-baris .r-jml{font-weight:600;color:#334155;white-space:nowrap;font-size:12px}
.rincian-daftar .lebih{display:none}
.rincian-daftar.buka .lebih{display:grid}
.r-tombol{background:none;border:0;padding:4px 0 0;cursor:pointer;color:#b08a14;font-weight:700;font-size:12.5px;text-decoration:underline}
.r-tombol:hover{color:#8f6e0e}
.st{font-weight:700;display:flex;gap:6px;align-items:center}
.st svg{width:16px;height:16px}
.st-disetujui{color:#15803d}.st-menunggu{color:#b45309}.st-ditolak{color:#dc2626}
dialog.spb{border:0;border-radius:16px;padding:0;width:min(900px,94vw);max-height:92vh;overflow:auto}
dialog::backdrop{background:rgba(15,23,42,.55)}
.spb-kepala{background:#102a4c;color:#fff;padding:16px 24px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:2}
.spb-kepala .aksi{display:flex;gap:8px;align-items:center}
.spb-kepala .btn{padding:8px 14px}
.m-x{background:none;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer;padding:0 6px}
.spb-isi{padding:32px 44px;background:#fff}
@include('admin._spb-css')
</style>

@php $qs = http_build_query(array_filter($f, fn ($v) => $v !== null && $v !== '')); @endphp

<div class="panel" style="overflow:visible">
    <div class="panel-atas">
        <div class="atas-baris">
            <div>
                <h2>Laporan Permintaan &amp; Pengeluaran Barang</h2>
                <div class="kecil" style="font-size:15px;margin-top:6px">Saring laporan berdasarkan Bagian/Seksi dan rentang periode tanggal, lalu ekspor sebagai Excel, PDF, atau Word.</div>
            </div>
            <details class="ekspor">
                <summary class="btn btn-hijau"><i data-lucide="download"></i>Export<i data-lucide="chevron-down"></i></summary>
                <div class="ekspor-isi">
                    <a href="/laporan/export?{{ $qs }}"><i data-lucide="file-spreadsheet"></i>Excel (.xlsx)</a>
                    <a href="/laporan/pdf?{{ $qs }}&kertas=f4"><i data-lucide="file-text"></i>PDF (F4)</a>
                    <a href="/laporan/pdf?{{ $qs }}&kertas=a4"><i data-lucide="file-text"></i>PDF (A4)</a>
                    <a href="/laporan/word?{{ $qs }}&kertas=f4"><i data-lucide="file-pen-line"></i>Word (F4)</a>
                    <a href="/laporan/word?{{ $qs }}&kertas=a4"><i data-lucide="file-pen-line"></i>Word (A4)</a>
                </div>
            </details>
        </div>

        <form class="filter" method="GET" action="/laporan">
            <div>
                <label>Filter Seksi / Bagian</label>
                <select name="bagian" onchange="this.form.submit()">
                    <option value="">Semua Seksi / Bagian</option>
                    @foreach ($bagians as $b) <option value="{{ $b->id }}" @selected($f['bagian'] == $b->id)>{{ $b->nama }}</option> @endforeach
                </select>
            </div>
            <div>
                <label>Status Permintaan</label>
                <select name="status" onchange="this.form.submit()">
                    @foreach (['disetujui' => 'Disetujui (Terbit SPB)', 'menunggu' => 'Menunggu', 'ditolak' => 'Ditolak', 'semua' => 'Semua Status'] as $k => $n)
                        <option value="{{ $k }}" @selected($f['status'] === $k)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div><label>Dari Tanggal</label><input type="date" name="dari" value="{{ $f['dari'] }}" onchange="this.form.submit()"></div>
            <div><label>Sampai Tanggal</label><input type="date" name="sampai" value="{{ $f['sampai'] }}" onchange="this.form.submit()"></div>
        </form>
    </div>
</div>

<div class="angka">
    <div class="kartu"><span class="kecil" style="font-size:15px">Jumlah Permintaan</span><b>{{ $jumlahPermintaan }}</b></div>
    <div class="kartu"><span class="kecil" style="font-size:15px">Total Rincian Item</span><b>{{ $jumlahItem }}</b></div>
    <div class="kartu"><span class="kecil" style="font-size:15px">Akumulasi Volume Barang</span><b style="color:#b08a14">{{ $volume }} satuan</b></div>
</div>

<div class="panel">
    <table>
        <tr><th>Nomor SPB / Kode</th><th>Tanggal</th><th>Bagian / Seksi</th><th>Keperluan &amp; Rincian Barang</th><th>Status</th><th style="text-align:right">SPB</th><th style="text-align:right">SPMB</th></tr>
        @forelse ($daftar as $p)
            <tr>
                <td>
                    @if ($p->nomor_spb) <div class="mono" style="font-size:15px">{{ $p->nomor_spb }}</div> @endif
                    <div class="kecil mono" style="font-weight:400">REQ-{{ $p->created_at->format('Y') }}-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</div>
                </td>
                <td class="kecil" style="font-size:14px">{{ \App\Support\Laporan::tanggal($p->tanggal_disetujui ?? $p->created_at) }}</td>
                <td><b style="font-size:15px">{{ $p->bagian->nama ?? '-' }}</b><div class="kecil">{{ $p->user->name ?? '-' }}</div></td>
                <td class="sel-rinci">
                    <div style="font-size:15px">{{ $p->keperluan ?: '-' }}</div>
                    @php $count = count($p->items); @endphp
                    <div class="rincian-daftar" id="r{{ $p->id }}">
                        @foreach ($p->items as $idx => $i)
                            <div class="rincian-baris {{ $idx >= 3 ? 'lebih' : '' }}">
                                <span class="r-kode">{{ $i->barang?->kode }}</span>
                                <span class="r-nama" title="{{ $i->barang?->nama ?? $i->nama_barang_baru }}">{{ $i->barang?->nama ?? $i->nama_barang_baru }}</span>
                                <span class="r-jml">{{ $i->jumlah_disetujui ?? $i->jumlah }} {{ ucfirst(strtolower($i->satuan)) }}</span>
                            </div>
                        @endforeach
                        @if ($count > 3)
                            <button type="button" class="r-tombol" onclick="toggleRincian({{ $p->id }}, this)">+{{ $count - 3 }} item lainnya...</button>
                        @endif
                    </div>
                </td>
                <td>
                    <span class="st st-{{ $p->status }}">
                        <i data-lucide="{{ ['menunggu' => 'clock', 'disetujui' => 'circle-check', 'ditolak' => 'circle-x'][$p->status] ?? 'clock' }}"></i>{{ ucfirst($p->status) }}
                    </span>
                </td>
                <td style="text-align:right">
                    @if ($p->status === 'disetujui')
                        <button type="button" class="btn btn-krem" onclick="document.getElementById('s{{ $p->id }}').showModal()"><i data-lucide="file-text"></i>Lihat SPB</button>
                    @endif
                </td>
                <td style="text-align:right">
                    @if ($p->spmb)
                        <button type="button" class="btn btn-krem" onclick="document.getElementById('spmb{{ $p->id }}').showModal()"><i data-lucide="file-text"></i>Lihat SPMB</button>
                    @elseif ($p->status === 'disetujui')
                        <form action="{{ route('permintaan.terbitkan-spmb', $p->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            <input type="hidden" name="tanggal_dikeluarkan" value="{{ now()->toDateString() }}">
                            <input type="hidden" name="tanggal_surat" value="{{ now()->toDateString() }}">
                            <button class="btn btn-biru" style="padding:6px 12px;font-size:13px"><i data-lucide="plus-circle"></i>Terbitkan SPMB</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">Tidak ada data pada filter ini.</td></tr>
        @endforelse
    </table>
    <div class="kaki" style="display:flex;justify-content:space-between;align-items:center;padding:16px 24px;border-top:1px solid #e2e8f0;gap:12px;flex-wrap:wrap">
        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
            <span>Menampilkan <b>{{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }}</b> dari <b>{{ $daftar->total() }}</b> data</span>
            <form method="GET" action="/laporan" style="display:flex;gap:8px;align-items:center;margin:0">
                @foreach($f as $key => $val)
                    @if($val !== null && $val !== '') <input type="hidden" name="{{ $key }}" value="{{ $val }}"> @endif
                @endforeach
                Baris:
                <select name="per" onchange="this.form.submit()" style="padding:8px 10px">
                    @foreach ([5, 8, 10, 20] as $n)
                        <option value="{{ $n }}" @selected(($per ?? 10) == $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="hal" style="display:flex;gap:6px">
            @if ($daftar->previousPageUrl()) <a class="btn" href="{{ $daftar->appends(request()->all())->previousPageUrl() }}">‹ Sebelumnya</a> @else <span class="btn" style="color:#cbd5e1;cursor:default">‹ Sebelumnya</span> @endif
            <span class="btn" style="background:#102a4c;color:#fff;border-color:#102a4c;cursor:default">{{ $daftar->currentPage() }}</span>
            @if ($daftar->nextPageUrl()) <a class="btn" href="{{ $daftar->appends(request()->all())->nextPageUrl() }}">Berikutnya ›</a> @else <span class="btn" style="color:#cbd5e1;cursor:default">Berikutnya ›</span> @endif
        </div>
    </div>
</div>

@foreach ($daftar as $p)
    @if ($p->status === 'disetujui')
    <dialog class="spb" id="s{{ $p->id }}">
        <div class="spb-kepala">
            <div><b>Dokumen Resmi Surat Permintaan Barang</b><br><span class="mono" style="font-size:13px">{{ $p->nomor_spb }}</span></div>
            <div class="aksi">
                <a class="btn btn-hijau" href="/spb/{{ $p->id }}/excel"><i data-lucide="file-spreadsheet"></i>Excel</a>
                <details class="ekspor" style="display:inline-block">
                    <summary class="btn btn-emas"><i data-lucide="file-text"></i>PDF <i data-lucide="chevron-down"></i></summary>
                    <div class="ekspor-isi" style="min-width:100px">
                        <a href="/spb/{{ $p->id }}/pdf?kertas=f4">F4</a>
                        <a href="/spb/{{ $p->id }}/pdf?kertas=a4">A4</a>
                    </div>
                </details>
                <details class="ekspor" style="display:inline-block">
                    <summary class="btn"><i data-lucide="file-pen-line"></i>Word <i data-lucide="chevron-down"></i></summary>
                    <div class="ekspor-isi" style="min-width:100px">
                        <a href="/spb/{{ $p->id }}/word?kertas=f4">F4</a>
                        <a href="/spb/{{ $p->id }}/word?kertas=a4">A4</a>
                    </div>
                </details>
                <button type="button" class="m-x" onclick="this.closest('dialog').close()">&times;</button>
            </div>
        </div>
        <div class="spb-isi">@include('admin._spb', ['p' => $p])</div>
    </dialog>
    @endif
@endforeach

@foreach ($daftar as $p)
    @if ($p->status === 'disetujui' && $p->spmb)
    <dialog class="spb" id="spmb{{ $p->id }}">
        <div class="spb-kepala">
            <div><b>Dokumen Resmi Surat Perintah Mengeluarkan Barang</b><br><span class="mono" style="font-size:13px">{{ $p->spmb->nomor_spmb }}</span></div>
            <div class="aksi">
                <form action="{{ route('spmb.tanggal', $p->spmb->id) }}" method="POST" style="display:flex;gap:8px;align-items:center;background:rgba(255,255,255,0.1);padding:4px 10px;border-radius:8px">
                    @csrf @method('PUT')
                    <div style="display:flex;flex-direction:column;gap:2px">
                        <small style="font-size:10px;color:#cbd5e1;text-transform:uppercase">Tgl Keluar</small>
                        <input type="date" name="tanggal_dikeluarkan" value="{{ $p->spmb->tanggal_dikeluarkan->toDateString() }}" style="height:28px;padding:0 4px;font-size:12px;border-radius:4px;border:0">
                    </div>
                    <div style="display:flex;flex-direction:column;gap:2px">
                        <small style="font-size:10px;color:#cbd5e1;text-transform:uppercase">Tgl Surat</small>
                        <input type="date" name="tanggal_surat" value="{{ $p->spmb->tanggal_surat->toDateString() }}" style="height:28px;padding:0 4px;font-size:12px;border-radius:4px;border:0">
                    </div>
                    <button class="btn btn-hijau" style="padding:6px 10px;font-size:12px;height:34px;margin-top:12px"><i data-lucide="save"></i>Simpan</button>
                </form>
                <a class="btn btn-hijau" href="/spmb/{{ $p->spmb->id }}/excel"><i data-lucide="file-spreadsheet"></i>Excel</a>
                <details class="ekspor" style="display:inline-block">
                    <summary class="btn btn-emas"><i data-lucide="file-text"></i>PDF <i data-lucide="chevron-down"></i></summary>
                    <div class="ekspor-isi" style="min-width:100px">
                        <a href="/spmb/{{ $p->spmb->id }}/pdf?kertas=f4">F4</a>
                        <a href="/spmb/{{ $p->spmb->id }}/pdf?kertas=a4">A4</a>
                    </div>
                </details>
                <details class="ekspor" style="display:inline-block">
                    <summary class="btn"><i data-lucide="file-pen-line"></i>Word <i data-lucide="chevron-down"></i></summary>
                    <div class="ekspor-isi" style="min-width:100px">
                        <a href="/spmb/{{ $p->spmb->id }}/word?kertas=f4">F4</a>
                        <a href="/spmb/{{ $p->spmb->id }}/word?kertas=a4">A4</a>
                    </div>
                </details>
                <button type="button" class="m-x" onclick="this.closest('dialog').close()">&times;</button>
            </div>
        </div>
        <div class="spb-isi">@include('admin._spmb', ['p' => $p->spmb])</div>
    </dialog>
    @endif
@endforeach
<script>
function toggleRincian(id, btn) {
    const list = document.getElementById('r' + id);
    const isOpen = list.classList.toggle('buka');
    btn.innerText = isOpen ? 'Sembunyikan' : '+' + (list.querySelectorAll('.lebih').length) + ' item lainnya...';
}
</script>
@endsection