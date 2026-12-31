<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class SpbExcel
{
    /**
     * Blok tanda tangan: digabung dari kolom $dari s.d. $sampai, rata tengah.
     * Urutan: tanggal, jabatan, 5 baris kosong (ruang QR), "Ditandatangani secara elektronik", nama, NIP.
     */
    private static function ttd($ws, string $dari, string $sampai, int $r, string $tanggal, ?string $jabatan, ?string $nama, ?string $nip, bool $elektronik = false): void
    {
        $kosong = $elektronik ? 5 : 3;
        $jumlah = $elektronik ? 10 : 7;
        for ($k = 0; $k < $jumlah; $k++) {
            $ws->mergeCells($dari.($r + $k).':'.$sampai.($r + $k));
        }

        $ws->setCellValue($dari.$r, 'Tasikmalaya, '.$tanggal);
        $ws->setCellValue($dari.($r + 1), $jabatan);
        $ws->getStyle($dari.($r + 1))->getFont()->setBold(true);

        $baris = $r + 2 + $kosong;
        if ($elektronik) {
            $ws->setCellValue($dari.$baris, 'Ditandatangani secara elektronik');
            $ws->getStyle($dari.$baris)->getFont()->setSize(10)->getColor()->setRGB('94A3B8');
            $baris++;
        }

        $ws->setCellValue($dari.$baris, $nama);
        $ws->getStyle($dari.$baris)->getFont()->setBold(true)->setUnderline(true);
        if ($nip) {
            $ws->setCellValueExplicit($dari.($baris + 1), 'NIP '.$nip, DataType::TYPE_STRING);
        }

        $ws->getStyle($dari.$r.':'.$sampai.($r + $jumlah - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        if ($elektronik) {
            for ($k = 2; $k < 2 + $kosong; $k++) {
                $ws->getRowDimension($r + $k)->setRowHeight(18);   // ruang kosong untuk QR
            }
        }
    }

    public static function spb($p): Spreadsheet
    {
        $ss = new Spreadsheet();
        $ws = $ss->getActiveSheet();
        $ws->setTitle('SPB');

        $ws->mergeCells('A1:E1');
        $ws->mergeCells('A2:E2');
        $ws->setCellValue('A1', 'SURAT PERMINTAAN BARANG ( SPB )');
        $ws->setCellValue('A2', 'Nomor : '.$p->nomor_spb);
        $ws->getStyle('A1:A2')->getFont()->setBold(true);
        $ws->getStyle('A1:A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $ws->setCellValue('A4', 'Kanwil : Kanwil DJPb Propinsi Jawa Barat');
        $ws->setCellValue('A5', 'Kantor : KPPN Tasikmalaya');
        $ws->setCellValue('A6', 'Seksi/Subbag : '.($p->bagian->nama ?? '-'));
        $ws->setCellValue('A7', 'Keperluan : '.$p->keperluan);

        $ws->fromArray(['No. Urut', 'Nama Barang', 'Kode Barang', 'Jumlah', 'Satuan'], null, 'A9');
        $r = 10; $no = 1;
        foreach ($p->items as $i) {
            $ws->setCellValue("A$r", $no++);
            $ws->setCellValue("B$r", $i->barang?->nama ?? $i->nama_barang_baru);
            $ws->setCellValueExplicit("C$r", (string) ($i->barang?->kode ?? ''), DataType::TYPE_STRING);
            $ws->setCellValue("D$r", $i->jumlah_disetujui ?? $i->jumlah);
            $ws->setCellValue("E$r", $i->satuan);
            $r++;
        }
        $akhir = $r - 1;
        $ws->getStyle("A9:E$akhir")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $ws->getStyle('A9:E9')->getFont()->setBold(true);
        $ws->getStyle("A9:E9")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("A10:A$akhir")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("D10:E$akhir")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        self::ttd(
            $ws, 'C', 'E', $r + 2,
            Laporan::tanggal($p->tanggal_disetujui ?? $p->created_at),
            $p->user?->jabatan ?: ($p->bagian->nama ?? ''),
            $p->user?->name,
            $p->user?->nip,
            true
        );

        foreach (['A' => 10, 'B' => 42, 'C' => 24, 'D' => 10, 'E' => 12] as $k => $w) {
            $ws->getColumnDimension($k)->setWidth($w);
        }
        return $ss;
    }

    public static function spmb($s): Spreadsheet
    {
        $p = $s->permintaan;
        $ss = new Spreadsheet();
        $ws = $ss->getActiveSheet();
        $ws->setTitle('SPMB');

        $ws->mergeCells('A1:E1');
        $ws->mergeCells('A2:E2');
        $ws->setCellValue('A1', 'SURAT PERINTAH MENGGELUARKAN BARANG ( SPMB )');
        $ws->setCellValue('A2', 'Nomor : '.$s->nomor_spmb);
        $ws->getStyle('A1:A2')->getFont()->setBold(true);
        $ws->getStyle('A1:A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $ws->setCellValue('A4', 'Kanwil : Kanwil DJPb Propinsi Jawa Barat');
        $ws->setCellValue('A5', 'Kantor : KPPN Tasikmalaya');
        $ws->setCellValue('A6', 'Seksi/Subbag : '.($p->bagian->nama ?? '-'));
        $ws->setCellValue('A7', 'Keperluan : '.$p->keperluan ?: '-');

        $ps = $ws->getPageSetup();
        $ps->setPaperSize(PageSetup::PAPERSIZE_A4);
        $ps->setOrientation(PageSetup::ORIENTATION_PORTRAIT);
        $ps->setFitToPage(true);
        $ps->setFitToWidth(1);
        $ps->setFitToHeight(0);

        $ws->fromArray(['No. Urut', 'Nama Barang', 'Kode Barang', 'Jumlah', 'Satuan'], null, 'A9');
        $r = 10; $no = 1;
        foreach ($p->items as $i) {
            $ws->setCellValue("A$r", $no++);
            $ws->setCellValue("B$r", $i->barang?->nama ?? $i->nama_barang_baru);
            $ws->setCellValueExplicit("C$r", (string) ($i->barang?->kode ?? ''), DataType::TYPE_STRING);
            $ws->setCellValue("D$r", $i->jumlah_disetujui ?? $i->jumlah);
            $ws->setCellValue("E$r", $i->satuan);
            $r++;
        }
        $akhir = $r - 1;
        $ws->getStyle("A9:E$akhir")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $ws->getStyle('A9:E9')->getFont()->setBold(true);
        $ws->getStyle('A9:E9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("A10:A$akhir")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("D10:E$akhir")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Blok tanda tangan SPMB: tabel 2 kolom (Diterima kiri, Dikeluarkan kanan, KPB di bawah kanan)
        $blokKiri = ['A', 'B'];
        $blokKanan = ['D', 'E'];
        $baris = $r + 2;

        // Baris 1: Diterima tanggal | Dikeluarkan tanggal
        $ws->mergeCells($blokKiri[0].$baris.':'.$blokKiri[1].$baris);
        $ws->setCellValue($blokKiri[0].$baris, 'Diterima tanggal '.Laporan::tanggal($s->tanggal_diterima ?? $s->created_at));
        $ws->getStyle($blokKiri[0].$baris.':'.$blokKiri[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
        $ws->setCellValue($blokKanan[0].$baris, 'Dikeluarkan tanggal '.Laporan::tanggal($s->tanggal_dikeluarkan ?? $s->created_at));
        $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 2: jabatan Diterima | Petugas Pengelola Barang
        $baris++;
        $ws->mergeCells($blokKiri[0].$baris.':'.$blokKiri[1].$baris);
        $ws->setCellValue($blokKiri[0].$baris, $s->kasie_jabatan ?: '');
        $ws->getStyle($blokKiri[0].$baris.':'.$blokKiri[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
        $ws->setCellValue($blokKanan[0].$baris, 'Petugas Pengelola Barang');
        $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 3-5: ruang kosong untuk e-ttd Diterima dan Dikeluarkan (~70px = 3 baris)
        for ($k = 0; $k < 3; $k++) {
            $baris++;
            $ws->mergeCells($blokKiri[0].$baris.':'.$blokKiri[1].$baris);
            $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
            $ws->getRowDimension($baris)->setRowHeight(24);
        }

        // Baris 6: nama Diterima (underline, tidak bold) | nama Dikeluarkan (underline, tidak bold)
        $baris++;
        $ws->mergeCells($blokKiri[0].$baris.':'.$blokKiri[1].$baris);
        $ws->setCellValue($blokKiri[0].$baris, $s->kasie_nama ?? '');
        $ws->getStyle($blokKiri[0].$baris.':'.$blokKiri[1].$baris)->getFont()->setUnderline(true)->setBold(false);
        $ws->getStyle($blokKiri[0].$baris.':'.$blokKiri[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
        $ws->setCellValue($blokKanan[0].$baris, $s->pengelola_nama ?? '');
        $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getFont()->setUnderline(true)->setBold(false);
        $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 7: NIP Diterima | NIP Dikeluarkan
        $baris++;
        if ($s->kasie_nip) {
            $ws->mergeCells($blokKiri[0].$baris.':'.$blokKiri[1].$baris);
            $ws->setCellValueExplicit($blokKiri[0].$baris, 'NIP '.$s->kasie_nip, DataType::TYPE_STRING);
            $ws->getStyle($blokKiri[0].$baris.':'.$blokKiri[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }
        if ($s->pengelola_nip) {
            $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
            $ws->setCellValueExplicit($blokKanan[0].$baris, 'NIP '.$s->pengelola_nip, DataType::TYPE_STRING);
            $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Baris 8-9: kolom kiri kosong; kolom kanan Tasikmalaya tanggal + jabatan KPB
        $baris++;
        $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
        $ws->setCellValue($blokKanan[0].$baris, 'Tasikmalaya, '.Laporan::tanggal($s->tanggal_surat ?? $s->created_at));
        $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $baris++;
        $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
        $ws->setCellValue($blokKanan[0].$baris, $s->kpb_jabatan ?: 'Kuasa Pengguna Barang');
        $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 10-12: ruang kosong untuk e-ttd KPB (~70px = 3 baris)
        for ($k = 0; $k < 3; $k++) {
            $baris++;
            $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
            $ws->getRowDimension($baris)->setRowHeight(24);
        }

        // Baris 13: nama KPB (underline, tidak bold)
        $baris++;
        $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
        $ws->setCellValue($blokKanan[0].$baris, $s->kpb_nama ?? '');
        $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getFont()->setUnderline(true)->setBold(false);
        $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 14: NIP KPB
        $baris++;
        if ($s->kpb_nip) {
            $ws->mergeCells($blokKanan[0].$baris.':'.$blokKanan[1].$baris);
            $ws->setCellValueExplicit($blokKanan[0].$baris, 'NIP '.$s->kpb_nip, DataType::TYPE_STRING);
            $ws->getStyle($blokKanan[0].$baris.':'.$blokKanan[1].$baris)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        foreach (['A' => 10, 'B' => 42, 'C' => 24, 'D' => 10, 'E' => 12] as $k => $w) {
            $ws->getColumnDimension($k)->setWidth($w);
        }
        return $ss;
    }

    public static function laporan($rows, array $f): Spreadsheet
    {
        $ss = new Spreadsheet();
        $ws = $ss->getActiveSheet();
        $ws->setTitle('Laporan');

        $ws->setCellValue('A1', 'LAPORAN PERMINTAAN & PENGELUARAN BARANG');
        $ws->setCellValue('A2', 'Periode '.Laporan::tanggal($f['dari']).' s.d. '.Laporan::tanggal($f['sampai']).' | Status: '.ucfirst($f['status']));
        $ws->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $ws->fromArray(['No', 'Nomor SPB', 'Tanggal', 'Bagian / Seksi', 'Keperluan', 'Status', 'Kode Barang', 'Nama Barang', 'Jumlah', 'Satuan'], null, 'A4');
        $r = 5; $no = 1;
        foreach ($rows as $p) {
            foreach ($p->items as $i) {
                $ws->setCellValue("A$r", $no++);
                $ws->setCellValue("B$r", $p->nomor_spb ?: '-');
                $ws->setCellValue("C$r", Laporan::tanggal($p->tanggal_disetujui ?? $p->created_at));
                $ws->setCellValue("D$r", $p->bagian->nama ?? '-');
                $ws->setCellValue("E$r", $p->keperluan);
                $ws->setCellValue("F$r", ucfirst($p->status));
                $ws->setCellValueExplicit("G$r", (string) ($i->barang?->kode ?? ''), DataType::TYPE_STRING);
                $ws->setCellValue("H$r", $i->barang?->nama ?? $i->nama_barang_baru);
                $ws->setCellValue("I$r", $i->jumlah_disetujui ?? $i->jumlah);
                $ws->setCellValue("J$r", $i->satuan);
                $r++;
            }
        }
        $akhir = max($r - 1, 4);
        $ws->getStyle("A4:J$akhir")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $ws->getStyle('A4:J4')->getFont()->setBold(true);

        // Tanda tangan di bawah tabel (kolom H s.d. J), diisi akun yang mengekspor
        $u = auth()->user();
        self::ttd(
            $ws, 'H', 'J', $akhir + 3,
            Laporan::tanggal(now()),
            $u?->jabatan ?: 'Pengelola BMN',
            $u?->name,
            $u?->nip
        );

        foreach (['A' => 6, 'B' => 20, 'C' => 18, 'D' => 30, 'E' => 42, 'F' => 12, 'G' => 20, 'H' => 38, 'I' => 10, 'J' => 10] as $k => $w) {
            $ws->getColumnDimension($k)->setWidth($w);
        }
        return $ss;
    }

    public static function unduh(Spreadsheet $ss, string $nama)
    {
        return response()->streamDownload(fn () => (new Xlsx($ss))->save('php://output'), $nama);
    }
}