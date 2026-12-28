<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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