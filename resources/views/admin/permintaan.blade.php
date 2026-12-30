@extends('layouts.app')

@section('judul', 'Permintaan Masuk')
@section('isi')
<style>
.panel{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden}
.panel-atas{padding:24px}
.panel-atas h2{margin:0;font-size:26px;color:#0f172a}
.panel-atas>.baris{flex-wrap:nowrap;gap:24px}
.panel-atas .kecil{max-width:620px}
.tab{display:flex;gap:4px;background:#f1f5f9;border-radius:10px;padding:6px;flex-shrink:0}
.tab a{padding:8px 14px;border-radius:8px;text-decoration:none;color:#475569;font-weight:600}
.tab a.pilih{background:#fff;color:#0f172a;box-shadow:0 1px 3px rgba(0,0,0,.1)}
.cari{display:flex;gap:12px;margin-top:20px}
.cari input{flex:1}
.cari select{min-width:220px}
.panel table{font-size:14px}
.panel th,.panel td{padding:14px 16px}
.mono{font-family:monospace;font-weight:700}
.kecil{color:#64748b;font-size:13px}
.st{font-weight:700;display:flex;gap:6px;align-items:center}
.st svg{width:16px;height:16px}
.st-menunggu{color:#b45309}.st-disetujui{color:#15803d}.st-ditolak{color:#dc2626}
.tombol{display:inline-flex;gap:8px;align-items:center;padding:10px 16px;border-radius:8px;background:#102a4c;color:#fff;border:0;cursor:pointer;font-weight:600}
.tombol svg{width:16px;height:16px}
.tautan{background:none;color:#0f172a;text-decoration:underline;padding:0}
dialog{border:0;border-radius:14px;padding:0;width:min(920px,94vw);max-height:90vh}
dialog::backdrop{background:rgba(15,23,42,.55)}
.dlg{padding:24px}
.dlg-kepala{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px}
.dlg-kepala h3{margin:0;color:#102a4c}
.tutup{background:#fff;color:#0f172a;border:1px solid #cbd5e1}
.kaki{display:flex;justify-content:space-between;allign-items:center;padding:16px 24px;boder-top:1px solid #e2e8f0;gap:12px;flex-wrap:wrap}
.kaki-kiri{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.kaki select{padding:8px 10px}
.hal{display:flex;gap:6px}
.hal a,.hal span{padding:9px 14px;border:1px solid #e3e8f0;border-radius:8px;text-decoration:none;color:#475569}
.hal .skr{background:#102a4c !important;color:#fff !important;border-color:#102a4c !important;font-weight:700 !important}
dialog.pm{border:0;border-radius:18px;padding:0;width:min(860px,94vw);max-height:92vh;overflow:auto;box-shadow:0 20px 50px rgba(15,23,42,.35)}
dialog.pm::backdrop{background:rgba(15,23,42,.55)}
.pm-kepala{background:#102a4c;color:#fff;padding:20px 28px;display:flex;justify-content:space-between;align-items:center;gap:16px}
.pm-kepala h3{margin:0;font-size:20px;color:#fff}
.pm-kepala .sub{font-size:13px;color:#cbd5e1;margin-top:4px}
.pm-x{background:none;border:0;color:#fff;font-size:30px;line-height:1;cursor:pointer;opacity:.85;padding:0 4px}
.pm-pil{display:inline-flex;gap:6px;align-items:center;padding:5px 14px;border-radius:999px;font-weight:700;font-size:13px}
.pm-pil svg{width:15px;height:15px}
.pm-pil.menunggu{background:#fef3c7;color:#92400e}
.pm-pil.disetujui{background:#dcfce7;color:#15803d}
.pm-pil.ditolak{background:#fee2e2;color:#b91c1c}
.pm-isi{padding:24px 28px 28px}
.pm-meta{display:grid;grid-template-columns:repeat(3,1fr);background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:14px}
.pm-meta>div{padding:14px 18px}
.pm-meta>div+div{border-left:1px solid #e2e8f0}
.pm-meta small,.pm-ket small{display:block;color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px}
.pm-meta b{font-size:16px;color:#0f172a}
.pm-ket{margin-bottom:20px;padding:0 4px}
.pm-ket span{font-size:15px;color:#0f172a}
.pm-judul{font-weight:700;color:#102a4c;margin:0 0 10px;font-size:15px}
.pm-tabel{width:100%;border-collapse:collapse}
.pm-tabel th{background:none;color:#64748b;font-size:12px;text-transform:uppercase;letter-spacing:.04em;padding:8px 12px;border-bottom:2px solid #e2e8f0}
.pm-tabel td{padding:14px 12px;border-bottom:1px solid #eef2f6;vertical-align:middle;font-size:15px}
.pm-tabel tr:last-child td{border-bottom:0}
.pm-tabel .r{text-align:right}.pm-tabel .c{text-align:center}
.pm-kode{font-family:monospace;font-weight:700;font-size:14px;color:#334155}
.pm-jml{display:inline-block;min-width:46px;padding:5px 12px;border-radius:8px;background:#102a4c;color:#fff;font-weight:700;text-align:center}
.pm-jml.beda{background:#c99d25}
.pm-catat{display:block;font-size:12px;color:#92400e;margin-top:4px}
.pm-aksi{display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:18px;border-top:1px solid #e2e8f0}
.pm-aksi button{height:44px;padding:0 22px;border-radius:10px;font-weight:700}
.pm-input{width:90px;text-align:center;font-weight:700;height:42px}
.pm-input.beda{border-color:#f59e0b;background:#fffbeb}
.pm-kotak{display:flex;gap:14px;align-items:center;margin-top:22px;padding:16px 20px;border-radius:12px}
.pm-kotak svg{width:30px;height:30px;flex-shrink:0}
.pm-kotak small{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.04em;opacity:.8}
.pm-kotak b{font-size:18px}
.pm-kotak.ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d}
.pm-kotak.no{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c}
.pm-tolak{margin-top:20px;padding:16px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px}
.pm-tolak label{display:block;font-weight:700;color:#991b1b;margin-bottom:8px;font-size:14px}
.pm-tolak .baris{margin:0;flex-wrap:wrap}
dialog{ overflow:auto}
.meta{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:12px}
.meta div{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 14px}
.meta small{display:block;color:#64748b;font-size:12px;margin-bottom:2px}
.keperluan{background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:10px 14px;margin-bottom:16px;color:#92400e}
.tbl-rinci{border:1px solid #e2e8f0;border-radius:10px;overflow:hidden}
.tbl-rinci th{background:#f1f5f9;font-size:13px}
.tbl-rinci th,.tbl-rinci td{padding:11px 14px;vertical-align:middle}
.tbl-rinci tr:last-child td{border-bottom:0}
.inp-jml{width:90px;text-align:center;font-weight:700}
.inp-jml.beda{border-color:#f59e0b;background:#fffbeb}
.sisa{font-size:12px;color:#64748b;margin-top:3px}
.aksi-bawah{display:flex;justify-content:flex-end;gap:10px;margin-top:16px}
.tolak-box{margin-top:18px;padding:16px;background:#fef2f2;border:1px solid #fecaca;border-radius:10px}
.tolak-box label{display:block;font-weight:700;color:#991b1b;margin-bottom:8px;font-size:14px}
.tolak-box .baris{margin:0;flex-wrap:wrap}
.hal a{color:#0f172a !important;font-weight:600;border-color:#94a3b8}
.hal a:hover{background:#f1f5f9}
.hal .mati{color:#cbd5e1 !important;border-color:#e2e8f0;font-weight:400}
</style>

@if (session('sukses')) <p class="info">{{ session('sukses') }}</p> @endif
@if (session('galat')) <p class="galat">{{ session('galat') }}</p> @endif

<div class="panel">
    <div class="panel-atas">
        <div class="baris" style="justify-content:space-between;align-items:flex-start">
            <div>
                <h2>Permintaan Barang Masuk</h2>
                <div class="kecil" style="font-size:15px;margin-top:6px">Tinjau pengajuan dari seluruh seksi. Anda dapat menyesuaikan jumlah sebelum menyetujui atau menolak dengan alasan.</div>
            </div>
            <div class="tab">
                @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $k => $n)
                    <a class="{{ $status === $k ? 'pilih' : '' }}" href="{{ route('permintaan.index', array_filter(['status' => $k, 'q' => $q, 'bagian' => $bagianId, 'per' => $per])) }}">{{ $n }}</a>
                @endforeach
            </div>
        </div>

        <form class="cari" method="GET" action="{{ route('permintaan.index') }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="hidden" name="per" value="{{ $per }}">
            <input name="q" value="{{ $q }}" placeholder="Cari kode, seksi, pemohon, keperluan, atau barang...">
            <select name="bagian" onchange="this.form.submit()">
                <option value="">Semua Bagian / Seksi</option>
                @foreach ($bagians as $b)
                    <option value="{{ $b->id }}" @selected($bagianId == $b->id)>{{ $b->nama }}</option>
                @endforeach
            </select>
            <button>Cari</button>
        </form>
    </div>

    <table>
        <tr>
            <th>Kode &amp; Waktu</th><th>Bagian / Seksi</th><th>Keperluan &amp; Rincian</th>
            <th>Status</th><th>Nomor SPB / Keterangan</th><th style="text-align:right">Aksi</th>
        </tr>
        @forelse ($permintaans as $p)
            <tr>
                <td>
                    <span class="mono">REQ-{{ $p->created_at->format('Y') }}-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</span>
                    <div class="kecil">{{ $p->created_at->format('d/m/Y H:i') }}</div>
                </td>
                <td><b>{{ $p->bagian->nama ?? '-' }}</b><div class="kecil">{{ $p->user->name ?? '-' }}</div></td>
                <td>
                    {{ $p->keperluan ?: '-' }}
                    <div class="kecil">{{ $p->items->map(fn ($i) => ($i->barang?->nama ?? $i->nama_barang_baru).' ('.$i->jumlah.' '.$i->satuan.')')->implode(' · ') }}</div>
                </td>
                <td>
                    <span class="st st-{{ $p->status }}">
                        <i data-lucide="{{ ['menunggu' => 'clock', 'disetujui' => 'circle-check', 'ditolak' => 'circle-x'][$p->status] ?? 'clock' }}"></i>{{ ucfirst($p->status) }}
                    </span>
                </td>
                <td>
                    @if ($p->status === 'disetujui') <span class="mono">{{ $p->nomor_spb }}</span>
                    @elseif ($p->status === 'ditolak') <span class="merah">{{ $p->alasan_tolak }}</span>
                    @else <span class="kecil">Menunggu keputusan</span>
                    @endif
                </td>
                <td style="text-align:right">
                    @if ($p->status === 'menunggu')
                        <button class="tombol" onclick="document.getElementById('d{{ $p->id }}').showModal()"><i data-lucide="eye"></i>Tinjau &amp; Proses</button>
                    @else
                        <button class="tautan" onclick="document.getElementById('d{{ $p->id }}').showModal()">Detail</button>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Tidak ada permintaan yang cocok.</td></tr>
          @endforelse
    </table>

    <div class="kaki">
        <div class="kaki-kiri">
            <span>Menampilkan <b>{{ $permintaans->firstItem() ?? 0 }}–{{ $permintaans->lastItem() ?? 0 }}</b> dari <b>{{ $permintaans->total() }}</b> data</span>
            <form method="GET" action="{{ route('permintaan.index') }}" style="display:flex;gap:8px;align-items:center;margin:0">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="q" value="{{ $q }}">
                <input type="hidden" name="bagian" value="{{ $bagianId }}">
                Baris:
                <select name="per" onchange="this.form.submit()">
                    @foreach ([5, 8, 10, 20] as $n)
                        <option value="{{ $n }}" @selected($per == $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="hal">
            @if ($permintaans->previousPageUrl()) <a href="{{ $permintaans->previousPageUrl() }}">‹ Sebelumnya</a> @else <span class="mati">‹ Sebelumnya</span> @endif
            <span class="skr">{{ $permintaans->currentPage() }}</span>
            @if ($permintaans->nextPageUrl()) <a href="{{ $permintaans->nextPageUrl() }}">Berikutnya ›</a> @else <span class="mati">Berikutnya ›</span> @endif
        </div>
    </div>
</div>

@foreach ($permintaans as $p)
@php $kodeReq = 'REQ-'.$p->created_at->format('Y').'-'.str_pad($p->id, 3, '0', STR_PAD_LEFT); @endphp
<dialog class="pm" id="d{{ $p->id }}">
    <div class="pm-kepala">
        <div>
            <h3>{{ $kodeReq }}</h3>
            <div class="sub">Diajukan {{ $p->created_at->format('d/m/Y H:i') }}</div>
        </div>
        <div style="display:flex;align-items:center;gap:14px">
            <span class="pm-pil {{ $p->status }}">
                <i data-lucide="{{ ['menunggu' => 'clock', 'disetujui' => 'circle-check', 'ditolak' => 'circle-x'][$p->status] ?? 'clock' }}"></i>{{ ucfirst($p->status) }}
            </span>
            <button type="button" class="pm-x" onclick="this.closest('dialog').close()">&times;</button>
        </div>
    </div>

    <div class="pm-isi">
        <div class="pm-meta">
            <div><small>Bagian / Seksi</small><b>{{ $p->bagian->nama ?? '-' }}</b></div>
            <div><small>Pemohon</small><b>{{ $p->user->name ?? '-' }}</b></div>
            <div><small>Jumlah Barang</small><b>{{ $p->items->count() }} item</b></div>
        </div>
        <div class="pm-ket"><small>Keperluan</small><span>{{ $p->keperluan ?: '-' }}</span></div>

        <div class="pm-judul">Rincian Barang</div>
        <form method="POST" action="{{ route('permintaan.setujui', $p->id) }}">
            @csrf
            <table class="pm-tabel">
                <tr>
                    <th style="width:40px">No.</th><th>Kode</th><th>Nama Barang</th><th>Satuan</th>
                    <th class="r">Saldo</th><th class="r">Diminta</th><th class="c">Disetujui</th>
                </tr>
                @foreach ($p->items as $i => $item)
                    @php
                        $saldo = $item->barang?->saldo;
                        $nilai = $item->jumlah_disetujui ?? $item->jumlah;
                        $kurang = ! is_null($saldo) && $saldo < $item->jumlah;
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="pm-kode">{{ $item->barang?->kode ?? '-' }}</td>
                        <td><b>{{ $item->barang?->nama ?? $item->nama_barang_baru ?? '-' }}</b></td>
                        <td>{{ $item->satuan }}</td>
                        <td class="r" style="{{ $kurang && $p->status === 'menunggu' ? 'color:#dc2626;font-weight:700' : '' }}">{{ $saldo ?? '-' }}</td>
                        <td class="r">{{ $item->jumlah }}</td>
                        <td class="c">
                            @if ($p->status === 'menunggu')
                                <input type="number" class="pm-input inp-jml" name="jumlah_disetujui[{{ $item->id }}]" value="{{ $nilai }}" min="1"
                                       data-diminta="{{ $item->jumlah }}" @if (! is_null($saldo)) max="{{ $saldo }}" @endif required>
                                @if ($kurang) <span class="pm-catat" style="color:#dc2626">Saldo kurang dari diminta</span> @endif
                            @else
                                <span class="pm-jml {{ $nilai != $item->jumlah ? 'beda' : '' }}">{{ $nilai }}</span>
                                @if ($nilai != $item->jumlah) <span class="pm-catat">dikurangi dari {{ $item->jumlah }}</span> @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>

            @if ($p->status === 'menunggu')
                <div class="pm-aksi">
                    <button type="submit" formaction="{{ route('permintaan.jumlah', $p->id) }}" class="tutup">Simpan Jumlah</button>
                    <button type="submit" data-konfirmasi="Setujui permintaan ini? Saldo akan dikurangi dan nomor SPB diterbitkan.">Setujui &amp; Terbitkan SPB</button>
                </div>
            @endif
        </form>

        @if ($p->status === 'menunggu')
            <form class="pm-tolak" method="POST" action="{{ route('permintaan.tolak', $p->id) }}" onsubmit="return confirm('Tolak permintaan ini?')">
                @csrf
                <label>Tolak permintaan</label>
                <div class="baris">
                    <input name="alasan_tolak" maxlength="255" required data-pesan="Alasan penolakan wajib diisi." placeholder="Alasan penolakan (wajib)" style="flex:1;min-width:220px;height:42px">
                    <button style="background:#b91c1c;height:42px;padding:0 20px;font-weight:700">Tolak</button>
                </div>
            </form>
        @elseif ($p->status === 'ditolak')
            <div class="pm-kotak no">
                <i data-lucide="circle-x"></i>
                <div><small>Alasan penolakan</small><b style="font-size:16px">{{ $p->alasan_tolak }}</b></div>
            </div>
        @else
            <div class="pm-kotak ok">
                <i data-lucide="file-check-2"></i>
                <div style="flex:1">
                    <small>SPB diterbitkan</small>
                    <b style="font-family:monospace">{{ $p->nomor_spb }}</b>
                    <span style="margin-left:10px;font-size:14px">· Disetujui {{ $p->tanggal_disetujui?->format('d/m/Y') }}</span>
                    @if ($p->spmb)
                        <div style="margin-top:8px">
                            <small>SPMB diterbitkan</small>
                            <b style="font-family:monospace">{{ $p->spmb->nomor_spmb }}</b>
                            <div style="display:flex;gap:6px;margin-top:6px">
                                <details class="ekspor" style="display:inline-block">
                                    <summary class="btn btn-emas" style="padding:4px 8px;font-size:12px"><i data-lucide="file-text"></i>PDF <i data-lucide="chevron-down"></i></summary>
                                    <div class="ekspor-isi" style="min-width:80px">
                                        <a href="/spmb/{{ $p->spmb->id }}/pdf?kertas=f4">F4</a>
                                        <a href="/spmb/{{ $p->spmb->id }}/pdf?kertas=a4">A4</a>
                                    </div>
                                </details>
                                <a class="btn btn-hijau" href="/spmb/{{ $p->spmb->id }}/excel" style="padding:4px 8px;font-size:12px">Excel</a>
                                <details class="ekspor" style="display:inline-block">
                                    <summary class="btn" style="padding:4px 8px;font-size:12px"><i data-lucide="file-pen-line"></i>Word <i data-lucide="chevron-down"></i></summary>
                                    <div class="ekspor-isi" style="min-width:80px">
                                        <a href="/spmb/{{ $p->spmb->id }}/word?kertas=f4">F4</a>
                                        <a href="/spmb/{{ $p->spmb->id }}/word?kertas=a4">A4</a>
                                    </div>
                                </details>
                                <details class="ekspor" style="display:inline-block">
                                    <summary class="btn btn-biru" style="padding:4px 8px;font-size:12px"><i data-lucide="file-text"></i>SPB <i data-lucide="chevron-down"></i></summary>
                                    <div class="ekspor-isi" style="min-width:95px">
                                        <a href="/spb/{{ $p->id }}/word?kertas=f4">Word (F4)</a>
                                        <a href="/spb/{{ $p->id }}/pdf?kertas=f4">PDF (F4)</a>
                                    </div>
                                </details>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</dialog>
@endforeach

<script>
document.querySelectorAll('.inp-jml').forEach(function (i) {
    const cek = () => i.classList.toggle('beda', Number(i.value) !== Number(i.dataset.diminta));
    i.addEventListener('input', cek);
    cek();
});
</script>
@endsection