<?php

namespace App\Support;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;

class Dokumen
{
    public static function pdf(string $html, string $nama)
    {
        $opsi = new Options();
        $opsi->set('defaultFont', 'Helvetica');
        $opsi->set('isRemoteEnabled', false);

        $d = new Dompdf($opsi);
        $d->loadHtml($html, 'UTF-8');
        $d->setPaper([0, 0, 609.4488, 935.4331]); // F4: 215 x 330 mm
        $d->render();

        return response($d->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$nama.'"',
        ]);
    }

    public static function word(PhpWord $w, string $nama)
    {
        return response()->streamDownload(function () use ($w) {
            IOFactory::createWriter($w, 'Word2007')->save('php://output');
        }, $nama);
    }

    private static function baru(): array
    {
        Settings::setOutputEscapingEnabled(true);
        $w = new PhpWord();
        $w->setDefaultFontName('Arial');
        $w->setDefaultFontSize(10);
        $s = $w->addSection([
            'pageSizeW' => (int) Converter::cmToTwip(21.5),
            'pageSizeH' => (int) Converter::cmToTwip(33),
            'marginLeft' => (int) Converter::cmToTwip(2),
            'marginRight' => (int) Converter::cmToTwip(2),
            'marginTop' => (int) Converter::cmToTwip(2),
            'marginBottom' => (int) Converter::cmToTwip(2),
        ]);
        return [$w, $s];
    }

    public static function spbWord($p): PhpWord
    {
        [$w, $s] = self::baru();
        $kode = 'REQ-'.$p->created_at->format('Y').'-'.str_pad($p->id, 3, '0', STR_PAD_LEFT);
        $tgl = Laporan::tanggal($p->tanggal_disetujui ?? $p->created_at);
        $rapat = ['spaceAfter' => 40, 'spaceBefore' => 40];

        // Kop: rata tengah, garis di bawah (sama seperti PDF)
        $s->addText('PEMERINTAH REPUBLIK INDONESIA - UNIT PENGELOLA PERSEDIAAN BMN',
            ['size' => 8, 'color' => '475569'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $s->addText('Kantor Pelayanan Perbendaharaan Negara (KPPN) Tasikmalaya',
            ['bold' => true, 'size' => 14], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $s->addText('Kode Permintaan: '.$kode, ['size' => 8, 'color' => '64748B'],
            ['alignment' => Jc::CENTER, 'borderBottomSize' => 12, 'borderBottomColor' => '0F172A', 'spaceAfter' => 280]);

        $s->addText('SURAT PERMINTAAN BARANG (SPB)',
            ['bold' => true, 'underline' => 'single', 'size' => 16], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $s->addText('Nomor: '.$p->nomor_spb, ['size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 240]);

        // Blok info: latar abu-abu muda, Tanggal Terbit sejajar Kanwil, Pemohon sejajar Kantor
        $kotak = [
            'borderTopSize' => 6, 'borderBottomSize' => 6, 'borderLeftSize' => 6, 'borderRightSize' => 6,
            'borderTopColor' => 'E2E8F0', 'borderBottomColor' => 'E2E8F0',
            'borderLeftColor' => 'E2E8F0', 'borderRightColor' => 'E2E8F0',
            'cellMargin' => 60,
        ];
        $latar = ['bgColor' => 'F8FAFC'];
        $info = $s->addTable($kotak);

        $info->addRow();
        $info->addCell(1500, $latar)->addText('Kanwil', ['color' => '64748B'], $rapat);
        $info->addCell(250, $latar)->addText(':', null, $rapat);
        $info->addCell(4000, $latar)->addText('Kanwil DJPb Propinsi Jawa Barat', null, $rapat);
        $info->addCell(1500, $latar)->addText('Tanggal Terbit', ['color' => '64748B'], $rapat);
        $info->addCell(250, $latar)->addText(':', null, $rapat);
        $info->addCell(2400, $latar)->addText($tgl, null, $rapat);

        $info->addRow();
        $info->addCell(1500, $latar)->addText('Kantor', ['color' => '64748B'], $rapat);
        $info->addCell(250, $latar)->addText(':', null, $rapat);
        $info->addCell(4000, $latar)->addText('KPPN Tasikmalaya', null, $rapat);
        $info->addCell(1500, $latar)->addText('Pemohon', ['color' => '64748B'], $rapat);
        $info->addCell(250, $latar)->addText(':', null, $rapat);
        $info->addCell(2400, $latar)->addText((string) ($p->user?->name ?? '-'), null, $rapat);

        $info->addRow();
        $info->addCell(1500, $latar)->addText('Seksi/Subbag', ['color' => '64748B'], $rapat);
        $info->addCell(250, $latar)->addText(':', null, $rapat);
        $info->addCell(8150, $latar + ['gridSpan' => 4])->addText((string) ($p->bagian->nama ?? '-'), null, $rapat);

        $info->addRow();
        $info->addCell(1500, $latar)->addText('Keperluan', ['color' => '64748B'], $rapat);
        $info->addCell(250, $latar)->addText(':', null, $rapat);
        $info->addCell(8150, $latar + ['gridSpan' => 4])->addText((string) ($p->keperluan ?: '-'), null, $rapat);

        $s->addTextBreak(1);

        // Tabel barang: selebar halaman, rata teks sama seperti PDF
        $t = $s->addTable(['borderSize' => 6, 'borderColor' => 'CBD5E1', 'cellMargin' => 70]);
        $t->addRow();
        $kolom = [['No.', 700, Jc::LEFT], ['Nama Barang', 4300, Jc::LEFT], ['Kode Barang', 2300, Jc::LEFT], ['Jumlah', 1100, Jc::RIGHT], ['Satuan', 1500, Jc::LEFT]];
        foreach ($kolom as [$jdl, $lebar, $rata]) {
            $t->addCell($lebar, ['bgColor' => '102A4C'])->addText($jdl, ['bold' => true, 'color' => 'FFFFFF'], ['alignment' => $rata, 'spaceAfter' => 0]);
        }
        foreach ($p->items as $n => $i) {
            $t->addRow();
            $t->addCell(700)->addText((string) ($n + 1), null, ['spaceAfter' => 0]);
            $t->addCell(4300)->addText((string) ($i->barang?->nama ?? $i->nama_barang_baru), null, ['spaceAfter' => 0]);
            $t->addCell(2300)->addText((string) ($i->barang?->kode ?? ''), null, ['spaceAfter' => 0]);
            $t->addCell(1100)->addText((string) ($i->jumlah_disetujui ?? $i->jumlah), null, ['alignment' => Jc::RIGHT, 'spaceAfter' => 0]);
            $t->addCell(1500)->addText(ucfirst(strtolower($i->satuan)), null, ['spaceAfter' => 0]);
        }

        // Tanda tangan: dikunci di pojok kanan bawah halaman (seperti PDF)
        $kotak = $s->addTextBox([
            'width' => Converter::cmToPoint(8.6),
            'height' => Converter::cmToPoint(5.6),
            'positioning' => 'absolute',
            'posHorizontal' => 'right',
            'posHorizontalRel' => 'margin',
            'posVertical' => 'bottom',
            'posVerticalRel' => 'margin',
            'wrappingStyle' => 'square',
            'innerMargin' => 0,
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);
        $tengah = ['alignment' => Jc::CENTER, 'spaceAfter' => 0];

        $kotak->addText('Tasikmalaya, '.$tgl, null, $tengah);
        $kotak->addText((string) ($p->user?->jabatan ?: ($p->bagian->nama ?? '')), ['bold' => true], $tengah);
        $kotak->addTextBreak(5);                       // ruang kosong untuk QR (5 baris)
        $kotak->addText('Ditandatangani secara elektronik', ['size' => 10, 'color' => '94A3B8'], $tengah);
        $kotak->addText((string) ($p->user?->name ?? ''), ['bold' => true, 'underline' => 'single'], $tengah);
        if ($p->user?->nip) {
            $kotak->addText('NIP '.$p->user->nip, null, $tengah);
        }
        return $w;
    }

    public static function laporanWord($rows, array $f, $bagian): PhpWord
    {
        [$w, $s] = self::baru();

        $s->addText('LAPORAN PERMINTAAN & PENGELUARAN BARANG', ['bold' => true, 'size' => 13], ['alignment' => Jc::CENTER]);
        $s->addText('KPPN Tasikmalaya', null, ['alignment' => Jc::CENTER]);
        $s->addText('Periode '.Laporan::tanggal($f['dari']).' s.d. '.Laporan::tanggal($f['sampai'])
            .' | '.($bagian->nama ?? 'Semua Seksi / Bagian').' | Status: '.ucfirst($f['status']),
            ['size' => 9], ['alignment' => Jc::CENTER, 'spaceAfter' => 240]);

        $kolom = [['No', 450], ['Nomor SPB', 1300], ['Tanggal', 1200], ['Bagian / Seksi', 1500], ['Nama Barang', 2300], ['Kode Barang', 1500], ['Jml', 700], ['Satuan', 750]];
        $t = $s->addTable(['borderSize' => 6, 'borderColor' => '94A3B8', 'cellMargin' => 50]);
        $t->addRow();
        foreach ($kolom as [$jdl, $lebar]) {
            $t->addCell($lebar, ['bgColor' => 'E2E8F0'])->addText($jdl, ['bold' => true, 'size' => 8], ['alignment' => Jc::CENTER]);
        }

        $no = 0; $volume = 0;
        foreach ($rows as $p) {
            foreach ($p->items as $k => $i) {
                $no++;
                $jml = (int) ($i->jumlah_disetujui ?? $i->jumlah);
                $volume += $jml;
                $isi = [
                    (string) $no,
                    $k === 0 ? (string) ($p->nomor_spb ?: '-') : '',
                    $k === 0 ? Laporan::tanggal($p->tanggal_disetujui ?? $p->created_at) : '',
                    $k === 0 ? (string) ($p->bagian->nama ?? '-') : '',
                    (string) ($i->barang?->nama ?? $i->nama_barang_baru),
                    (string) ($i->barang?->kode ?? ''),
                    (string) $jml,
                    ucfirst(strtolower($i->satuan)),
                ];
                $t->addRow();
                foreach ($kolom as $n => [$jdl, $lebar]) {
                    $t->addCell($lebar)->addText($isi[$n], ['size' => 8]);
                }
            }
        }

        $s->addTextBreak(1);
        $s->addText('Jumlah permintaan: '.count($rows).' | Total rincian item: '.$no.' | Akumulasi volume: '.$volume.' satuan', ['bold' => true, 'size' => 9]);
        return $w;
    }
}