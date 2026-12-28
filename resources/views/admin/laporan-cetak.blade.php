<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Permintaan dan Pengeluaran Barang</title>
<style>
@@page{size:215mm 330mm;margin:15mm}
body{margin:0;font-family:Arial,sans-serif;font-size:9.5pt;color:#000}
h2{text-align:center;margin:0;font-size:13pt}
.sub{text-align:center;margin:4px 0 14px}
table{border-collapse:collapse;width:100%}
thead{display:table-header-group}
tr{page-break-inside:avoid}
th,td{border:1px solid #000;padding:4px 6px;vertical-align:top}
th{background:#eee}
.c{text-align:center}
.total{margin-top:12px;font-weight:700}
</style>
</head>
<body onload="window.print()">
    <h2>LAPORAN PERMINTAAN &amp; PENGELUARAN BARANG</h2>
    <div class="sub">
        KPPN Tasikmalaya<br>
        Periode {{ \App\Support\Laporan::tanggal($f['dari']) }} s.d. {{ \App\Support\Laporan::tanggal($f['sampai']) }}
        · {{ $bagian->nama ?? 'Semua Seksi / Bagian' }} · Status: {{ ucfirst($f['status']) }}
    </div>

    @php $no = 0; $volume = 0; @endphp
    <table>
        <thead>
            <tr><th>No</th><th>Nomor SPB</th><th>Tanggal</th><th>Bagian / Seksi</th><th>Nama Barang</th><th>Kode Barang</th><th>Jumlah</th><th>Satuan</th></tr>
        </thead>
        <tbody>
        @forelse ($rows as $p)
            @foreach ($p->items as $k => $i)
                @php $no++; $jml = $i->jumlah_disetujui ?? $i->jumlah; $volume += $jml; @endphp
                <tr>
                    <td class="c">{{ $no }}</td>
                    <td>{{ $k === 0 ? ($p->nomor_spb ?: '-') : '' }}</td>
                    <td>{{ $k === 0 ? \App\Support\Laporan::tanggal($p->tanggal_disetujui ?? $p->created_at) : '' }}</td>
                    <td>{{ $k === 0 ? ($p->bagian->nama ?? '-') : '' }}</td>
                    <td>{{ $i->barang?->nama ?? $i->nama_barang_baru }}</td>
                    <td class="c">{{ $i->barang?->kode }}</td>
                    <td class="c">{{ $jml }}</td>
                    <td class="c">{{ ucfirst(strtolower($i->satuan)) }}</td>
                </tr>
            @endforeach
        @empty
            <tr><td colspan="8" class="c">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="total">Jumlah permintaan: {{ $rows->count() }} · Total rincian item: {{ $no }} · Akumulasi volume: {{ $volume }} satuan</div>
</body>
</html>