<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PeminjamanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle, WithCustomStartCell, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Peminjaman::with('kendaraan')->get();
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Data Peminjaman Kendaraan';
    }

    /**
     * @return string
     */
    public function startCell(): string
    {
        return 'A6'; // Header dimulai dari baris ke-6
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Peminjam',
            'NIP',
            'Pangkat',
            'Jabatan',
            'Unit Kerja',
            'Kendaraan (NUP)',
            'Nomor Polisi',
            'Lokasi Tujuan',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Keperluan',
            'Status Pinjam'
        ];
    }

    /**
     * @var Peminjaman $peminjaman
     */
    public function map($peminjaman): array
    {
        static $row = 0;
        $row++;

        // Format status peminjaman
        $status = ucfirst(str_replace('_', ' ', $peminjaman->status_pinjam));

        return [
            $row,
            $peminjaman->nama_peminjam,
            $peminjaman->nip,
            $peminjaman->pangkat,
            $peminjaman->jabatan,
            $peminjaman->unit_kerja,
            $peminjaman->kendaraan ? $peminjaman->kendaraan->nup : 'N/A',
            $peminjaman->kendaraan ? $peminjaman->kendaraan->nomor_polisi : 'N/A',
            $peminjaman->lokasi_tujuan,
            $peminjaman->tanggal_pinjam ? date('d-m-Y', strtotime($peminjaman->tanggal_pinjam)) : 'N/A',
            $peminjaman->tanggal_kembali ? date('d-m-Y', strtotime($peminjaman->tanggal_kembali)) : 'N/A',
            $peminjaman->keperluan,
            $status
        ];
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Jumlah data + 1 header
                $lastRow = $this->collection()->count() + 6;

                // Judul laporan
                $event->sheet->mergeCells('D1:J1');
                $event->sheet->setCellValue('D1', 'LAPORAN DATA PEMINJAMAN KENDARAAN');
                $event->sheet->getStyle('D1')->getFont()->setBold(true)->setSize(16);
                $event->sheet->getStyle('D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Subtitel
                $event->sheet->mergeCells('D2:J2');
                $event->sheet->setCellValue('D2', 'MODIS101 - SISTEM MANAJEMEN KENDARAAN');
                $event->sheet->getStyle('D2')->getFont()->setBold(true)->setSize(14);
                $event->sheet->getStyle('D2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Tanggal export
                $event->sheet->mergeCells('D3:J3');
                $event->sheet->setCellValue('D3', 'Tanggal Export: ' . date('d-m-Y'));
                $event->sheet->getStyle('D3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Style header tabel
                $event->sheet->getStyle('A6:M6')->getFont()->setBold(true);
                $event->sheet->getStyle('A6:M6')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DDDDDD');
                $event->sheet->getStyle('A6:M6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('A6:M6')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                // Border untuk seluruh tabel
                $event->sheet->getStyle('A6:M' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Center untuk kolom nomor, tanggal, dan status
                $event->sheet->getStyle('A7:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('J7:K' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('M7:M' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Warna status dipinjam (orange), selesai (hijau)
                foreach ($this->collection() as $index => $item) {
                    $row = $index + 7; // Data mulai dari baris 7

                    if ($item->status_pinjam == 'dipinjam') {
                        $event->sheet->getStyle('M' . $row)->getFont()->getColor()->setRGB('FF8000'); // Orange
                    } elseif ($item->status_pinjam == 'selesai') {
                        $event->sheet->getStyle('M' . $row)->getFont()->getColor()->setRGB('008000'); // Hijau
                    }
                }

                // Footer
                $footerRow = $lastRow + 2;
                $event->sheet->setCellValue('K' . $footerRow, 'Dicetak pada:');
                $event->sheet->setCellValue('L' . $footerRow, date('d-m-Y H:i:s'));
                $event->sheet->getStyle('K' . $footerRow . ':L' . $footerRow)->getFont()->setItalic(true);
            },
        ];
    }

    /**
     * @param Worksheet $sheet
     */
    public function styles(Worksheet $sheet)
    {
        return [];
    }
}
