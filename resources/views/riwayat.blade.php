@extends('layouts.app')

@section('judul', 'Riwayat Saya')
@section('isi')
<style>
.panel{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden}
.panel-atas{padding:24px}
.atas-baris{display:flex;justify-content:space-between;gap:24px;align-items:flex-start}
.panel-atas h2{margin:0;font-size:26px;color:#0f172a}
.kecil{color:#64748b;font-size:13px}
.tab{display:flex;gap:4px;background:#f1f5f9;border-radius:10px;padding:6px;flex-shrink:0}
.tab a{padding:8px 14px;border-radius:8px;text-decoration:none;color:#475569;font-weight:600}
.tab a.pilih{background:#fff;color:#0f172a;box-shadow:0 1px 3px rgba(0,0,0,.1)}
.cari{display:flex;gap:10px;align-items:center;margin-top:20px}
.cari input[name=q]{flex:1;height:46px;border-radius:10px;padding:0 16px}
.cari input[type=date]{height:46px;border-radius:10px;padding:0 12px}
.btn{display:inline-flex;gap:8px;align-items:center;padding:9px 15px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;font-weight:600;cursor:pointer;text-decoration:none}
.btn svg{width:16px;height:16px}
.btn-merah{background:#fef2f2;border-color:#fecaca;color:#dc2626}
.btn-krem{background:#fffbeb;border-color:#fde68a;color:#92400e}
.btn-hijau{background:#059669;border-color:#059669;color:#fff}
.btn-emas{background:#c99d25;border-color:#c99d25;color:#fff}
.btn-biru{background:#102a4c;border-color:#102a4c;color:#fff}

/* Dropdown styling */
details.ekspor{position:relative;display:inline-block}
details.ekspor summary::-webkit-details-marker{display:none}
details.ekspor summary{list-style:none;outline:none}
.ekspor-isi{position:absolute;top:100%;right:0;margin-top:8px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:6px;min-width:110px;box-shadow:0 10px 25px rgba(0,0,0,0.12);z-index:100;display:flex;flex-direction:column;gap:2px}
.ekspor-isi a{display:block;padding:10px 14px;border-radius:8px;text-decoration:none;color:#334155;font-size:14px;font-weight:600;transition:0.2s}
.ekspor-isi a:hover{background:#f1f5f9;color:#102a4c}
details[open] .ekspor-isi{animation:pop .2s ease}
@keyframes pop{from{opacity:0;transform:translateY(-10px) scale(0.95)}to{opacity:1;transform:none}}

.panel table{font-size:14px}
.panel th,.panel td{padding:16px 20px;vertical-align:top}
.mono{font-family:monospace}
.rinci{color:#64748b;font-size:13.5px;margin-top:4px}
.rinci b{color:#0f172a}
.st{font-weight:700;display:flex;gap:6px;align-items:center}
.st svg{width:16px;height:16px}
.st-disetujui{color:#15803d}.st-menunggu{color:#b45309}.st-ditolak{color:#dc2626}.st-dibatalkan{color:#64748b}
.rincian-daftar{display:flex;flex-direction:column;gap:2px;margin-top:6px}
.rincian-baris{display:grid;grid-template-columns:auto 1fr auto;gap:10px;align-items:baseline;font-size:12.5px;line-height:1.5;color:#475569}
.rincian-baris .r-kode{font-family:monospace;font-size:11.5px;color:#94a3b8;white-space:nowrap}
.rincian-baris .r-nama{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.rincian-baris .r-jml{font-weight:600;color:#334155;white-space:nowrap;font-size:12px}
.rincian-daftar .lebih{display:none}
.rincian-daftar.buka .lebih{display:grid}
.r-tombol{background:none;border:0;padding:4px 0 0;cursor:pointer;color:#b08a14;font-weight:700;font-size:12.5px;text-decoration:underline;text-align:left}
.r-tombol:hover{color:#8f6e0e}
.alasan{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;border-radius:8px;padding:10px 12px;max-width:290px;font-size:13.5px}
.kaki{display:flex;justify-content:space-between;align-items:center;padding:16px 24px;border-top:1px solid #e2e8f0;gap:12px;flex-wrap:wrap}
.hal{display:flex;gap:6px}
.hal a,.hal span{padding:9px 14px;border:1px solid #e2e8f0;border-radius:8px;text-decoration:none;color:#475569}
.hal .skr{background:#102a4c;color:#fff;border-color:#102a4c;font-weight:700}
.hal .mati{color:#cbd5e1}
dialog.spb{border:0;border-radius:16px;padding:0;width:min(900px,94vw);max-height:92vh;overflow:auto}
dialog.ubah{border:0;border-radius:16px;padding:0;width:min(640px,94vw);max-height:92vh;overflow:auto}
dialog::backdrop{background:rgba(15,23,42,.55)}
.spb-kepala{background:#102a4c;color:#fff;padding:16px 24px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:2}
.spb-kepala .aksi{display:flex;gap:8px;align-items:center}
.spb-kepala .btn{padding:8px 14px}
.m-x{background:none;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer;padding:0 6px}
.spb-isi{padding:32px 44px;background:#fff}
.ubah-isi{padding:24px}
.ubah-isi label{display:block;font-weight:700;margin:14px 0 6px;color:#334155}
.ubah-isi textarea{min-height:70px}
.ubah-baris{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px 0;border-top:1px solid #e2e8f0}
.ubah-baris input{width:110px;height:42px;text-align:center;border-radius:8px}
.ubah-kaki{display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0}
@include('admin._spb-css')
.hal a{color:#0f172a !important;font-weight:600;border-color:#94a3b8}
.hal a:hover{background:#f1f5f9}
.hal .mati{color:#cbd5e1 !important;border-color:#e2e8f0;font-weight:400}
</style>

@php
    $adaFilter = $q !== '' || $dari || $sampai;
    $qs = fn ($k) => http_build_query(array_filter(['status' => $k, 'q' => $q, 'dari' => $dari, 'sampai' => $sampai, 'per' => $per]));
    $ikon = ['menunggu' => 'clock', 'disetujui' => 'circle-check', 'ditolak' => 'circle-x', 'dibatalkan' => 'ban'];
@endphp

<div class="panel">
    <div class="panel-atas">
        <div class="atas-baris">
            <div>
                <h2>Riwayat Permintaan Seksi</h2>
                <div class="kecil" style="font-size:15px;margin-top:6px;max-width:640px">Menampilkan seluruh pengajuan milik seksi Anda. Permintaan berstatus Menunggu masih dapat diubah atau dibatalkan.</div>
            </div>
            <div class="tab">
                @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $k => $n)
                    <a class="{{ $status === $k ? 'pilih' : '' }}" href="/riwayat?{{ $qs($k) }}">{{ $n }}</a>
                @endforeach
            </div>
        </div>

        <form class="cari" method="GET" action="/riwayat">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="hidden" name="per" value="{{ $per }}">
            <input name="q" value="{{ $q }}" placeholder="Cari kode permintaan, nomor SPB, keperluan, atau nama barang...">
            <input type="date" name="dari" value="{{ $dari }}" onchange="this.form.submit()">
            <span class="kecil" style="font-size:14px">s.d.</span>
            <input type="date" name="sampai" value="{{ $sampai }}" onchange="this.form.submit()">
            <button class="btn btn-biru">Cari</button>
            @if ($adaFilter) <a class="btn" href="/riwayat?status={{ $status }}">Reset</a> @endif
        </form>
    </div>

    <table>
        <tr>
            <th>Kode &amp; Tanggal</th><th>Keperluan &amp; Rincian Barang</th><th>Status</th>
            <th>SPB / Alasan Penolakan</th><th style="text-align:right">Aksi</th>
        </tr>
        @forelse ($daftar as $p)
            <tr>
                <td>
                    <b class="mono" style="font-size:15px">REQ-{{ $p->created_at->format('Y') }}-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</b>
                    <div class="kecil" style="font-size:14px">{{ $p->created_at->format('d/m/Y H:i') }}</div>
                </td>
                <td style="max-width:480px">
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
                    <span class="st st-{{ $p->status }}"><i data-lucide="{{ $ikon[$p->status] ?? 'clock' }}"></i>{{ ucfirst($p->status) }}</span>
                </td>
                <td>
                    @if ($p->status === 'disetujui')
                        <div class="mono" style="color:#15803d;font-weight:700;font-size:15px">{{ $p->nomor_spb }}</div>
                        <div class="kecil" style="font-size:14px">Disetujui oleh {{ $p->diprosesOleh->name ?? 'Pengelola BMN' }}</div>
                    @elseif ($p->status === 'ditolak')
                        <div class="alasan"><b>Alasan:</b> {{ $p->alasan_tolak }}</div>
                    @elseif ($p->status === 'dibatalkan')
                        <span class="kecil" style="font-size:14px">Dibatalkan oleh seksi</span>
                    @else
                        <span class="kecil" style="font-size:14px">Menunggu tinjauan Pengelola BMN</span>
                    @endif
                </td>
                <td style="text-align:right;white-space:nowrap">
                    @if ($p->status === 'menunggu')
                        <button type="button" class="btn" onclick="buka('u{{ $p->id }}')"><i data-lucide="pencil"></i>Ubah</button>
                        <form method="POST" action="/riwayat/{{ $p->id }}/batal" style="display:inline"
                              onsubmit="return confirm('Batalkan permintaan ini?')">
                            @csrf
                            <button class="btn btn-merah"><i data-lucide="ban"></i>Batalkan</button>
                        </form>
                    @elseif ($p->status === 'disetujui')
                        <button type="button" class="btn btn-krem" onclick="buka('s{{ $p->id }}')"><i data-lucide="file-text"></i>Lihat / Cetak SPB</button>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada permintaan yang cocok.</td></tr>
        @endforelse
    </table>

    <div class="kaki">
        <div>
            Menampilkan <b>{{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }}</b> dari <b>{{ $daftar->total() }}</b> data
            <form method="GET" action="/riwayat" style="display:inline;margin-left:14px">
                <input type="hidden" name="status" value="{{ $status }}"><input type="hidden" name="q" value="{{ $q }}">
                <input type="hidden" name="dari" value="{{ $dari }}"><input type="hidden" name="sampai" value="{{ $sampai }}">
                Baris:
                <select name="per" onchange="this.form.submit()">
                    @foreach ([5, 8, 10, 20] as $n) <option value="{{ $n }}" @selected($per == $n)>{{ $n }}</option> @endforeach
                </select>
            </form>
        </div>
        <div class="hal">
            @if ($daftar->previousPageUrl()) <a href="{{ $daftar->previousPageUrl() }}">‹ Sebelumnya</a> @else <span class="mati">‹ Sebelumnya</span> @endif
            <span class="skr">{{ $daftar->currentPage() }}</span>
            @if ($daftar->nextPageUrl()) <a href="{{ $daftar->nextPageUrl() }}">Berikutnya ›</a> @else <span class="mati">Berikutnya ›</span> @endif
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
    @elseif ($p->status === 'menunggu')
    <dialog class="ubah" id="u{{ $p->id }}">
        <div class="spb-kepala">
            <b>Ubah Permintaan REQ-{{ $p->created_at->format('Y') }}-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</b>
            <button type="button" class="m-x" onclick="this.closest('dialog').close()">&times;</button>
        </div>
        <form class="ubah-isi" method="POST" action="/riwayat/{{ $p->id }}">
            @csrf @method('PUT')
            <label>Keperluan</label>
            <textarea name="keperluan" maxlength="200" required style="width:100%">{{ $p->keperluan }}</textarea>
            <label>Jumlah Barang</label>
            @foreach ($p->items as $i)
                <div class="ubah-baris">
                    <div>
                        <b>{{ $i->barang?->nama ?? $i->nama_barang_baru }}</b>
                        <div class="kecil">Saldo {{ $i->barang?->saldo ?? '-' }} {{ ucfirst(strtolower($i->satuan)) }}</div>
                    </div>
                    <input type="number" name="jumlah[{{ $i->id }}]" min="1" value="{{ $i->jumlah }}" @if ($i->barang) max="{{ $i->barang->saldo }}" @endif required>
                </div>
            @endforeach
            <div class="kecil" style="margin-top:12px">Untuk mengganti jenis barang, batalkan permintaan ini lalu ajukan permintaan baru.</div>
            <div class="ubah-kaki">
                <button type="button" class="btn" onclick="this.closest('dialog').close()">Batal</button>
                <button class="btn btn-biru">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>
    @endif
@endforeach

<script>
function buka(id) {
    var d = document.getElementById(id);
    d.showModal();
    d.scrollTop = 0;
}
function toggleRincian(id, btn) {
    const list = document.getElementById('r' + id);
    const isOpen = list.classList.toggle('buka');
    btn.innerText = isOpen ? 'Sembunyikan' : '+' + (list.querySelectorAll('.lebih').length) + ' item lainnya...';
}
</script>
@endsection