@extends('layouts.app')

@section('judul', 'Request Barang Baru')
@section('isi')
<style>
.panel{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden}
.panel-atas{padding:24px}
.panel-atas>.baris{flex-wrap:nowrap;gap:24px;align-items:flex-start}
.panel-atas h2{margin:0;font-size:26px;color:#0f172a}
.kecil{color:#64748b;font-size:13px}
.tab{display:flex;gap:4px;background:#f1f5f9;border-radius:10px;padding:6px;flex-shrink:0}
.tab a{padding:8px 14px;border-radius:8px;text-decoration:none;color:#475569;font-weight:600}
.tab a.pilih{background:#fff;color:#0f172a;box-shadow:0 1px 3px rgba(0,0,0,.1)}
.cari{display:flex;gap:12px;margin-top:20px}
.cari input{flex:1}
.cari select{min-width:220px}
.panel table{font-size:14px}
.panel th,.panel td{padding:14px 16px;vertical-align:middle}
.st{font-weight:700;display:flex;gap:6px;align-items:center}
.st svg{width:16px;height:16px}
.st-menunggu{color:#b45309}.st-disetujui{color:#15803d}.st-ditolak{color:#dc2626}
.tombol{display:inline-flex;gap:8px;align-items:center;padding:9px 14px;border-radius:8px;background:#102a4c;color:#fff;border:0;cursor:pointer;font-weight:600}
.tombol svg{width:16px;height:16px}
.tombol.merah-muda{background:#fef2f2;color:#dc2626;border:1px solid #fecaca}
.kaki{display:flex;justify-content:space-between;align-items:center;padding:16px 24px;border-top:1px solid #e2e8f0;gap:12px;flex-wrap:wrap}
.hal{display:flex;gap:6px;align-items:center}
.hal a,.hal span{padding:9px 14px;border:1px solid #e2e8f0;border-radius:8px;text-decoration:none;color:#475569}
.hal .skr{background:#102a4c;color:#fff;border-color:#102a4c;font-weight:700}
.hal .mati{color:#cbd5e1}
dialog{border:0;border-radius:14px;padding:0;width:min(460px,94vw)}
dialog::backdrop{background:rgba(15,23,42,.55)}
.dlg{padding:24px}
.dlg h3{margin:0 0 6px;color:#102a4c}
.dlg input{width:100%;margin:12px 0}
.tutup{background:#fff;color:#0f172a;border:1px solid #cbd5e1}
.hal a{color:#0f172a !important;font-weight:600;border-color:#94a3b8}
.hal a:hover{background:#f1f5f9}
.hal .mati{color:#cbd5e1 !important;border-color:#e2e8f0;font-weight:400}
</style>

@php $admin = auth()->user()->role === 'admin'; @endphp

@if (! $admin)
<div class="kartu">
    <h3 style="margin-top:0">Ajukan barang yang belum ada di daftar</h3>
    <form class="baris" method="POST" action="/request-barang">
        @csrf
        <input name="nama_barang" placeholder="Nama barang" value="{{ old('nama_barang') }}" required style="min-width:240px">
        <input type="number" name="jumlah" min="1" placeholder="Jumlah" value="{{ old('jumlah') }}" required style="width:110px">
        <input name="satuan" placeholder="Satuan (Buah, Rim...)" value="{{ old('satuan') }}" required style="width:170px">
        <input name="keperluan" placeholder="Keperluan" value="{{ old('keperluan') }}" style="flex:1;min-width:220px">
        <button>Kirim Request</button>
    </form>
</div>
@endif

<div class="panel">
    <div class="panel-atas">
        <div class="baris" style="margin:0">
            <div>
                <h2>Tinjauan Request Barang Baru</h2>
                <div class="kecil" style="font-size:15px;margin-top:6px">Tinjau usulan barang baru dari seksi, tambahkan langsung ke Data Barang atau tolak dengan alasan.</div>
            </div>
            <div class="tab">
                @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $k => $n)
                    <a class="{{ $status === $k ? 'pilih' : '' }}" href="{{ url('/request-barang') }}?{{ http_build_query(array_filter(['status' => $k, 'q' => $q, 'bagian' => $bagianId, 'per' => $per])) }}">{{ $n }}</a>
                @endforeach
            </div>
        </div>

        <form class="cari" method="GET" action="{{ url('/request-barang') }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="hidden" name="per" value="{{ $per }}">
            <input name="q" value="{{ $q }}" placeholder="Cari nama barang, seksi, atau keperluan...">
            @if ($admin)
            <select name="bagian" onchange="this.form.submit()">
                <option value="">Semua Bagian / Seksi</option>
                @foreach ($bagians as $b)
                    <option value="{{ $b->id }}" @selected($bagianId == $b->id)>{{ $b->nama }}</option>
                @endforeach
            </select>
            @endif
            <button>Cari</button>
        </form>
    </div>

    <table>
        <tr>
            <th>Tanggal</th><th>Bagian / Seksi</th><th>Usulan Barang</th>
            <th style="text-align:right">Jumlah</th><th>Keperluan</th><th>Status</th>
            <th style="text-align:right">Aksi</th>
        </tr>
        @forelse ($daftar as $r)
            <tr>
                <td class="kecil" style="font-size:14px">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                <td><b>{{ $r->bagian->nama ?? '-' }}</b><div class="kecil">{{ $r->user->name ?? '-' }}</div></td>
                <td><b>{{ $r->nama_barang }}</b></td>
                <td style="text-align:right;font-family:monospace;font-weight:700">{{ $r->jumlah }}<br>{{ $r->satuan }}</td>
                <td>{{ $r->keperluan ?: '-' }}</td>
                <td>
                    <span class="st st-{{ $r->status }}">
                        <i data-lucide="{{ ['menunggu' => 'clock', 'disetujui' => 'circle-check', 'ditolak' => 'circle-x'][$r->status] ?? 'clock' }}"></i>{{ ucfirst($r->status) }}
                    </span>
                    @if ($r->catatan_admin && $r->status !== 'menunggu') <div class="kecil">{{ $r->catatan_admin }}</div> @endif
                </td>
                <td style="text-align:right;white-space:nowrap">
                    @if ($admin && $r->status === 'menunggu')
                        <button class="tombol" onclick="document.getElementById('t{{ $r->id }}').showModal()"><i data-lucide="circle-check"></i>Setujui</button>
                        <button class="tombol merah-muda" onclick="document.getElementById('x{{ $r->id }}').showModal()"><i data-lucide="circle-x"></i>Tolak</button>
                    @elseif ($r->status !== 'menunggu')
                        <span class="kecil" style="font-size:14px">Selesai</span>
                    @else
                        <span class="kecil" style="font-size:14px">Menunggu admin</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">Tidak ada request yang cocok.</td></tr>
        @endforelse
    </table>

    <div class="kaki">
        <div>
            Menampilkan <b>{{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }}</b> dari <b>{{ $daftar->total() }}</b> data
            <form method="GET" action="{{ url('/request-barang') }}" style="display:inline;margin-left:14px">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="q" value="{{ $q }}">
                <input type="hidden" name="bagian" value="{{ $bagianId }}">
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

@if ($admin)
@foreach ($daftar as $r)
    @if ($r->status === 'menunggu')
    <dialog id="t{{ $r->id }}">
        <form class="dlg" method="POST" action="/request-barang/{{ $r->id }}/setujui">
            @csrf
            <h3>Setujui Request</h3>
            <div class="kecil">{{ $r->nama_barang }} · {{ $r->jumlah }} {{ $r->satuan }}</div>
            <input name="catatan_admin" maxlength="255" placeholder="Keterangan, contoh: Siap, akan dibeli dulu" required>
            <div class="baris" style="justify-content:flex-end;margin:0">
                <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
                <button>Setujui</button>
            </div>
        </form>
    </dialog>
    <dialog id="x{{ $r->id }}">
        <form class="dlg" method="POST" action="/request-barang/{{ $r->id }}/tolak">
            @csrf
            <h3>Tolak Request</h3>
            <div class="kecil">{{ $r->nama_barang }} · {{ $r->bagian->nama ?? '-' }}</div>
            <input name="catatan_admin" maxlength="255" placeholder="Alasan penolakan (wajib)" required>
            <div class="baris" style="justify-content:flex-end;margin:0">
                <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
                <button style="background:#b91c1c">Tolak</button>
            </div>
        </form>
    </dialog>
    @endif
@endforeach
@endif
@endsection