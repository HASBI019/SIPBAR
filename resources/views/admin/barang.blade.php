@extends('layouts.app')

@section('judul', 'Data Barang')
@section('isi')
<style>
.panel{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden}
.panel-atas{padding:24px}
.atas-baris{display:flex;justify-content:space-between;gap:24px;align-items:flex-start}
.panel-atas h2{margin:0;font-size:26px;color:#0f172a}
.kecil{color:#64748b;font-size:13px}
.aksi-atas{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end}
.btn{display:inline-flex;gap:8px;align-items:center;padding:10px 16px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;font-weight:600;text-decoration:none;cursor:pointer}
.btn svg{width:16px;height:16px}
.btn-kuning{background:#fffbeb;border-color:#fde68a;color:#92400e}
.btn-hijau{background:#f0fdf4;border-color:#bbf7d0;color:#15803d}
.btn-biru{background:#102a4c;border-color:#102a4c;color:#fff}
.btn-merah{background:#fef2f2;border-color:#fecaca;color:#dc2626}
.cari{display:flex;gap:12px;margin-top:20px;justify-content:space-between;align-items:center}
.cari input{width:min(640px,100%)}
.tab{display:flex;gap:4px;background:#f1f5f9;border-radius:10px;padding:6px;flex-shrink:0}
.tab a{padding:8px 14px;border-radius:8px;text-decoration:none;color:#475569;font-weight:600}
.tab a.pilih{background:#fff;color:#0f172a;box-shadow:0 1px 3px rgba(0,0,0,.1)}
.panel table{font-size:14px}
.panel th,.panel td{padding:14px 16px;vertical-align:middle}
.mono{font-family:monospace;font-weight:700}
.st{font-weight:700;display:flex;gap:6px;align-items:center}
.st svg{width:16px;height:16px}
.st-tersedia{color:#15803d}.st-menipis{color:#b45309}.st-habis{color:#dc2626}
.kaki{display:flex;justify-content:space-between;align-items:center;padding:16px 24px;border-top:1px solid #e2e8f0;gap:12px;flex-wrap:wrap}
.hal{display:flex;gap:6px}
.hal a,.hal span{padding:9px 14px;border:1px solid #e2e8f0;border-radius:8px;text-decoration:none;color:#475569}
.hal .skr{background:#102a4c;color:#fff;border-color:#102a4c;font-weight:700}
.hal .mati{color:#cbd5e1}
dialog{border:0;border-radius:14px;padding:0;width:min(480px,94vw)}
dialog::backdrop{background:rgba(15,23,42,.55)}
.dlg{padding:24px}
.dlg h3{margin:0 0 12px;color:#102a4c}
.dlg label{display:block;margin:10px 0 4px;font-weight:600;font-size:13px;color:#334155}
.dlg input{width:100%}
.dlg .kanan{display:flex;justify-content:flex-end;gap:8px;margin-top:18px}
.dd{position:relative}
.dd summary{list-style:none}
.dd summary::-webkit-details-marker{display:none}
.dd-menu{position:absolute;right:0;top:calc(100% + 6px);min-width:200px;background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 8px 24px rgba(15,23,42,.12);padding:6px;z-index:20}
.dd-menu a,.dd-menu button{display:flex;gap:8px;align-items:center;width:100%;padding:10px 12px;border:0;background:none;border-radius:6px;color:#0f172a;font-weight:600;font-size:14px;text-decoration:none;cursor:pointer;text-align:left}
.dd-menu a:hover,.dd-menu button:hover{background:#f1f5f9}
.dd-menu svg{width:16px;height:16px}
.tutup{background:#fff;color:#0f172a;border:1px solid #cbd5e1}
.hal a{color:#0f172a !important;font-weight:600;border-color:#94a3b8}
.hal a:hover{background:#f1f5f9}
.hal .mati{color:#cbd5e1 !important;border-color:#e2e8f0;font-weight:400}
</style>

<div class="panel">
    <div class="panel-atas">
        <div class="atas-baris">
            <div>
                <h2>Master Data Barang Persediaan</h2>
                <div class="kecil" style="font-size:15px;margin-top:6px;max-width:560px">Kelola kode barang, nama barang, satuan, dan saldo di sistem. Mendukung Import Export Excel/PDF.</div>
            </div>
            <div class="aksi-atas">
                <details class="dd">
                    <summary class="btn btn-kuning"><i data-lucide="upload"></i>Import<i data-lucide="chevron-down"></i></summary>
                        <div class="dd-menu">
                    <button type="button" onclick="document.getElementById('dlg-excel').showModal()"><i data-lucide="file-spreadsheet"></i>Import Excel</button>
                    <button type="button" onclick="document.getElementById('berkas-pdf').click()"><i data-lucide="file-text"></i>Import PDF</button>
                         </div>
                </details>

                <details class="dd">
                    <summary class="btn btn-hijau"><i data-lucide="download"></i>Export<i data-lucide="chevron-down"></i></summary>
                        <div class="dd-menu">
                            <a href="/barang/export"><i data-lucide="file-spreadsheet"></i>Export Excel</a>
                            <a href="/barang/export-pdf" target="_blank"><i data-lucide="file-text"></i>Export PDF</a>
                        </div>
                </details>

                <button type="button" class="btn btn-biru" onclick="document.getElementById('tambah').showModal()"><i data-lucide="plus"></i>Tambah Barang</button>
                        </div>
            </div>

        <dialog id="dlg-excel">
            <form class="dlg" method="POST" action="/barang/import" enctype="multipart/form-data">
                @csrf
                <h3>Import Excel</h3>
                <label style="cursor:pointer"><input type="radio" name="mode" value="semua" checked style="width:auto"> Semua barang</label>
                <label style="cursor:pointer"><input type="radio" name="mode" value="saldo" style="width:auto"> Hanya yang ada saldo (saldo di atas 0)</label>
                <label>File Excel (.xlsx)</label>
                <input type="file" name="file" accept=".xlsx" required>
                <div class="kanan">
                    <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
                    <button>Import</button>
                </div>
            </form>
        </dialog>
        <form method="POST" action="/barang/impor-pdf" enctype="multipart/form-data" style="display:none">
            @csrf
            <input id="berkas-pdf" type="file" name="file" accept=".pdf" onchange="this.form.submit()">
        </form>

        <form class="cari" method="GET" action="/barang">
            <input type="hidden" name="status" value="{{ $status }}">
           <input id="q" autocomplete="off" name="q" value="{{ $q }}" placeholder="Cari kode barang, nama barang, atau satuan...">
            <div class="tab" id="tab">
                @foreach (['semua' => 'Semua', 'tersedia' => 'Tersedia', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $k => $n)
                    <a class="{{ $status === $k ? 'pilih' : '' }}" href="/barang?{{ http_build_query(array_filter(['status' => $k, 'q' => $q])) }}">{{ $n }}</a>
                @endforeach
            </div>
        </form>
    </div>

    <div id="hasil"><table>
        <tr>
            <th>No.</th><th>Kode Barang</th><th>Nama Barang</th><th>Satuan</th>
            <th style="text-align:right">Saldo di Sistem</th><th>Status</th><th style="text-align:right">Aksi</th>
        </tr>
        @forelse ($barangs as $i => $b)
            @php $st = $b->saldo == 0 ? 'habis' : ($b->saldo <= $b->stok_minimum ? 'menipis' : 'tersedia'); @endphp
            <tr>
                <td class="kecil" style="font-size:14px">{{ $barangs->firstItem() + $i }}</td>
                <td class="mono">{{ $b->kode }}</td>
                <td>{{ $b->nama }}</td>
                <td>{{ ucfirst(strtolower($b->satuan)) }}</td>
                <td style="text-align:right;font-weight:700;font-size:16px">{{ $b->saldo }}</td>
                <td>
                    <span class="st st-{{ $st }}">
                        <i data-lucide="{{ ['tersedia' => 'circle-check', 'menipis' => 'triangle-alert', 'habis' => 'circle-x'][$st] }}"></i>{{ ucfirst($st) }}
                    </span>
                </td>
                <td style="text-align:right;white-space:nowrap">
                    <button type="button" class="btn" onclick="document.getElementById('e{{ $b->id }}').showModal()"><i data-lucide="pencil"></i>Edit</button>
                    <form method="POST" action="/barang/{{ $b->id }}" style="display:inline" onsubmit="return confirm('Hapus barang ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-merah"><i data-lucide="trash-2"></i>Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">Tidak ada barang yang cocok.</td></tr>
        @endforelse
    </table></div>

    <div class="kaki" id="kaki">
        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
    <span>Menampilkan <b>{{ $barangs->firstItem() ?? 0 }}–{{ $barangs->lastItem() ?? 0 }}</b> dari <b>{{ $barangs->total() }}</b> data</span>
    <form method="GET" action="/barang" style="display:flex;gap:8px;align-items:center;margin:0">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="hidden" name="q" value="{{ $q }}">
        Baris:
        <select id="per" name="per" onchange="this.form.submit()" style="padding:8px 10px">
            @foreach ([5, 8, 10, 20] as $n)
                <option value="{{ $n }}" @selected($per == $n)>{{ $n }}</option>
            @endforeach
        </select>
    </form>
</div>
        <div class="hal">
            @if ($barangs->previousPageUrl()) <a href="{{ $barangs->previousPageUrl() }}">‹ Sebelumnya</a> @else <span class="mati">‹ Sebelumnya</span> @endif
            <span class="skr">{{ $barangs->currentPage() }}</span>
            @if ($barangs->nextPageUrl()) <a href="{{ $barangs->nextPageUrl() }}">Berikutnya ›</a> @else <span class="mati">Berikutnya ›</span> @endif
        </div>
    </div>
</div>

<dialog id="tambah">
    <form class="dlg" method="POST" action="/barang">
        @csrf
        <h3>Tambah Barang</h3>
        <label>Kode Barang</label><input name="kode" required maxlength="20">
        <label>Nama Barang</label><input name="nama" required maxlength="150">
        <label>Satuan</label><input name="satuan" required maxlength="20" placeholder="Buah, Rim, Pak...">
        <label>Saldo Awal</label><input type="number" name="saldo" min="0" value="0" required>
        <label>Stok Minimum</label><input type="number" name="stok_minimum" min="0" value="5" required>
        <div class="kanan">
            <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
            <button>Simpan</button>
        </div>
    </form>
</dialog>

<div id="dialog-edit">
@foreach ($barangs as $b)
<dialog id="e{{ $b->id }}">
    <form class="dlg" method="POST" action="/barang/{{ $b->id }}">
        @csrf @method('PUT')
        <h3>Edit Barang</h3>
        <label>Kode Barang</label><input name="kode" value="{{ $b->kode }}" required maxlength="20">
        <label>Nama Barang</label><input name="nama" value="{{ $b->nama }}" required maxlength="150">
        <label>Satuan</label><input name="satuan" value="{{ $b->satuan }}" required maxlength="20">
        <label>Saldo di Sistem</label><input type="number" name="saldo" min="0" value="{{ $b->saldo }}" required>
        <label>Stok Minimum</label><input type="number" name="stok_minimum" min="0" value="{{ $b->stok_minimum }}" required>
        <div class="kanan">
            <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
            <button>Simpan</button>
        </div>
    </form>
</dialog>
@endforeach
</div>

<script>
(function () {
    const input = document.getElementById('q');
    const status = document.querySelector('input[name="status"]').value;
    let timer, controller;

    input.form.addEventListener('submit', e => e.preventDefault());

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(cari, 300);
    });

    function cari() {
        if (controller) controller.abort();
        controller = new AbortController();

        const params = new URLSearchParams();
        if (status) params.set('status', status);
        if (input.value.trim()) params.set('q', input.value.trim());
                const per = document.getElementById('per');
        if (per) params.set('per', per.value);
        const url = '/barang?' + params.toString();

        fetch(url, { signal: controller.signal })
            .then(r => r.text())
            .then(html => {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                ['hasil', 'kaki', 'tab', 'dialog-edit'].forEach(id => {
                    document.getElementById(id).innerHTML = doc.getElementById(id).innerHTML;
                });
                if (window.lucide) lucide.createIcons();
                history.replaceState(null, '', url);
            })
            .catch(err => { if (err.name !== 'AbortError') console.error(err); });
    }
})();
document.addEventListener('click', e => {
    document.querySelectorAll('details.dd[open]').forEach(d => { if (!d.contains(e.target)) d.removeAttribute('open'); });
});
</script>
@endsection