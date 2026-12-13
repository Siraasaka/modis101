<?php

namespace App\Exports;

use App\Models\Kendaraan;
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

class KendaraanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle, WithCustomStartCell, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Kendaraan::all();
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Data Kendaraan';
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
            'NUP',
            'Jenis Kendaraan',
            'Merek',
            'Nomor Polisi',
            'Nomor Rangka',
            'Nomor Mesin',
            'Tahun',
            'Nama Pemilik',
            'Pajak Jatuh Tempo',
            'STNK Kadaluarsa',
            'Status'
        ];
    }

    /**
     * @var Kendaraan $kendaraan
     */
    public function map($kendaraan): array
    {
        static $row = 0;
        $row++;

        // Format status kendaraan
        $status = ucfirst(str_replace('_', ' ', $kendaraan->status_kendaraan));

        return [
            $row,
            $kendaraan->nup,
            str_replace('_', ' ', ucfirst($kendaraan->jenis_kendaraan)),
            $kendaraan->merek_kendaraan,
            $kendaraan->nomor_polisi,
            $kendaraan->nomor_rangka,
            $kendaraan->nomor_mesin,
            $kendaraan->tahun_pembuatan,
            $kendaraan->nama_pemilik,
            date('d-m-Y', strtotime($kendaraan->pajak_jatuh_tempo)),
            $kendaraan->stnk_kadaluarsa,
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
                $event->sheet->mergeCells('D1:I1');
                $event->sheet->setCellValue('D1', 'LAPORAN DATA KENDARAAN');
                $event->sheet->getStyle('D1')->getFont()->setBold(true)->setSize(16);
                $event->sheet->getStyle('D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Subtitel
                $event->sheet->mergeCells('D2:I2');
                $event->sheet->setCellValue('D2', 'MODIS101 - SISTEM MANAJEMEN KENDARAAN');
                $event->sheet->getStyle('D2')->getFont()->setBold(true)->setSize(14);
                $event->sheet->getStyle('D2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Tanggal export
                $event->sheet->mergeCells('D3:I3');
                $event->sheet->setCellValue('D3', 'Tanggal Export: ' . date('d-m-Y'));
                $event->sheet->getStyle('D3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Style header tabel
                $event->sheet->getStyle('A6:L6')->getFont()->setBold(true);
                $event->sheet->getStyle('A6:L6')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DDDDDD');
                $event->sheet->getStyle('A6:L6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('A6:L6')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                // Border untuk seluruh tabel
                $event->sheet->getStyle('A6:L' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Center untuk kolom nomor, tahun, pajak, stnk, dan status
                $event->sheet->getStyle('A7:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('H7:H' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('J7:L' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Warna status tersedia (hijau), terpakai (biru), service (merah)
                foreach ($this->collection() as $index => $item) {
                    $row = $index + 7; // Data mulai dari baris 7

                    if ($item->status_kendaraan == 'tersedia') {
                        $event->sheet->getStyle('L' . $row)->getFont()->getColor()->setRGB('008000'); // Hijau
                    } elseif ($item->status_kendaraan == 'terpakai') {
                        $event->sheet->getStyle('L' . $row)->getFont()->getColor()->setRGB('0000FF'); // Biru
                    } elseif ($item->status_kendaraan == 'service') {
                        $event->sheet->getStyle('L' . $row)->getFont()->getColor()->setRGB('FF0000'); // Merah
                    }
                }

                // Footer
                $footerRow = $lastRow + 2;
                $event->sheet->setCellValue('J' . $footerRow, 'Dicetak pada:');
                $event->sheet->setCellValue('K' . $footerRow, date('d-m-Y H:i:s'));
                $event->sheet->getStyle('J' . $footerRow . ':K' . $footerRow)->getFont()->setItalic(true);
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
