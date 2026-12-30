@php
    $tgl = \App\Support\Laporan::tanggal($p->tanggal_disetujui ?? $p->created_at);
    $kodeReq = 'REQ-'.$p->created_at->format('Y').'-'.str_pad($p->id, 3, '0', STR_PAD_LEFT);
@endphp
<div class="doc">
    @if ($tetap ?? false)
        {{-- Versi cetak dan PDF: tanpa logo SB, teks di tengah --}}
        <div style="text-align:center;border-bottom:2px solid #0f172a;padding-bottom:12px;margin-bottom:20px">
            <div class="doc-instansi">PEMERINTAH REPUBLIK INDONESIA - UNIT PENGELOLA PERSEDIAAN BMN</div>
            <div class="doc-kantor">Kantor Pelayanan Perbendaharaan Negara (KPPN) Tasikmalaya</div>
            <div style="font-size:8pt;color:#64748b;margin-top:4px">Kode Permintaan: {{ $kodeReq }}</div>
        </div>
    @else
        {{-- Versi layar: tetap ada logo --}}
        <table class="doc-kop">
            <tr>
                <td style="width:60px"><div class="doc-logo">SB</div></td>
                <td>
                    <div class="doc-instansi">PEMERINTAH REPUBLIK INDONESIA - UNIT PENGELOLA PERSEDIAAN BMN</div>
                    <div class="doc-kantor">Kantor Pelayanan Perbendaharaan Negara (KPPN) Tasikmalaya</div>
                </td>
                <td class="doc-kode" style="width:130px">Kode Permintaan<span>{{ $kodeReq }}</span></td>
            </tr>
        </table>
    @endif

    <div class="doc-judul">SURAT PERMINTAAN BARANG (SPB)</div>
    <div class="doc-nomor">Nomor: {{ $p->nomor_spb }}</div>

    <table class="doc-info" style="width: 100%; table-layout: fixed;">
        <tr>
            <td class="l" style="width:15%; white-space:nowrap">Kanwil</td><td class="t" style="width:2%">:</td>
            <td style="width:43%; white-space:nowrap">Kanwil DJPb Propinsi Jawa Barat</td>
            <td class="l" style="width:15%; white-space:nowrap">Tanggal Terbit</td><td class="t" style="width:2%">:</td>
            <td style="width:23%">{{ $tgl }}</td>
        </tr>
        <tr>
            <td class="l" style="white-space:nowrap">Kantor</td><td class="t">:</td><td>KPPN Tasikmalaya</td>
            <td class="l" style="white-space:nowrap">Pemohon</td><td class="t">:</td><td>{{ $p->user?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="l" style="white-space:nowrap">Seksi/Subbag</td><td class="t">:</td><td colspan="4">{{ $p->bagian->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="l" style="white-space:nowrap">Keperluan</td><td class="t">:</td><td colspan="4">{{ $p->keperluan ?: '-' }}</td>
        </tr>
    </table>

    <table class="doc-tabel">
        <tr>
            <th style="width:50px">No.</th><th>Nama Barang</th>
            <th style="width:150px">Kode Barang</th><th class="r" style="width:70px">Jumlah</th><th style="width:80px">Satuan</th>
        </tr>
        @foreach ($p->items as $n => $i)
            <tr>
                <td>{{ $n + 1 }}</td>
                <td>{{ $i->barang?->nama ?? $i->nama_barang_baru }}</td>
                <td class="mono">{{ $i->barang?->kode }}</td>
                <td class="r">{{ $i->jumlah_disetujui ?? $i->jumlah }}</td>
                <td>{{ ucfirst(strtolower($i->satuan)) }}</td>
            </tr>
        @endforeach
    </table>

    <div style="margin-top: 40px; width: 100%; font-size: 10.5pt; page-break-inside: avoid;">
        <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">
            <tr>
                <td style="width: 54%;"></td>
                <td style="text-align: center; vertical-align: top; width: 46%;">
                    Tasikmalaya, {{ $tgl }}<br>
                    <b>{{ $p->user?->jabatan ?: ($p->bagian->nama ?? '') }}</b>
                    <div style="height: 80px;"></div>
                    <div style="color:#94a3b8;font-size:10pt;margin-bottom:2px">Ditandatangani secara elektronik</div>
                    <b><u>{{ $p->user?->name }}</u></b><br>
                    @if ($p->user?->nip) NIP {{ $p->user->nip }} @endif
                </td>
            </tr>
        </table>
    </div>
</div>