<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    @page { margin: 160px 35px 40px 35px; }
    body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #000; }

    /* judul: hanya halaman 1, di atas kop */
    .judul { position: absolute; top: -145px; left: 0; right: 0; text-align: center; }
    .judul .t1 { font-size: 17px; font-weight: bold; margin-bottom: 8px; }
    .judul .t2 { font-size: 15px; }

    /* kop: setiap halaman */
    .kop { position: fixed; top: -85px; left: 0; right: 0; height: 70px; font-size: 10px; }
    .kop table { width: 100%; border-collapse: collapse; }
    .kop td { border: 0; padding: 3px 0; vertical-align: top; }
    .kop .kiri { width: 62%; }
    .kop .lbl { width: 14%; }

    table.data { width: 100%; border-collapse: collapse; }
    table.data th { border: 1.5px solid #000; padding: 6px 6px; font-weight: normal; text-align: center; font-size: 10px; }
    table.data td { border: 1px solid #000; padding: 5px 6px; height: 17px; font-size: 10px; }
    thead { display: table-header-group; }
    tr { page-break-inside: avoid; }
    .c { text-align: center; }
    .r { text-align: right; }
</style>
</head>
<body>

    <div class="judul">
        <div class="t1">BAHAN OPNAME</div>
        <div class="t2">NO : ..................................................</div>
    </div>

    <div class="kop">
        <table>
            <tr>
                <td class="kiri">KODE UAKPB : 015.08.1200.527141.000.KD</td>
                <td class="lbl">Tanggal Cetak :</td>
                <td>{{ now()->format('d/m/Y H.i.s') }}</td>
            </tr>
            <tr>
                <td class="kiri">UAKPB : KANTOR PELAYANAN PERBENDAHARAAN NEGARA TASIKMALAYA</td>
                <td class="lbl">Tanggal Opnam :</td>
                <td>......................................</td>
            </tr>
            <tr>
                <td class="kiri"></td>
                <td class="lbl">Halaman :</td>
                <td>&nbsp;</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:6%">No.</th>
                <th style="width:17%">Kode Barang</th>
                <th style="width:37%">Nama Barang</th>
                <th style="width:11%">Satuan</th>
                <th style="width:15%">Saldo di Sistem</th>
                <th style="width:14%">Hasil Opsik</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangs as $i => $b)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td class="c">{{ $b->kode }}</td>
                    <td>{{ $b->nama }}</td>
                    <td class="c">{{ $b->satuan }}</td>
                    <td class="r">{{ $b->saldo }}</td>
                    <td>&nbsp;</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>