<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kendaraan;
use Carbon\Carbon;

class KendaraanSeeder extends Seeder
{
    /**
     * Data contoh (fiktif) untuk demo aplikasi.
     *
     * @return void
     */
    public function run()
    {
        $kendaraanData = [
            [1, 'roda_dua', 'Honda Beat', 'BL 9001 AA', 'MH1FAKE0000000001', 'FAKE0000001', 2021, 'Budi Santoso', 2026, 'tersedia'],
            [2, 'roda_dua', 'Yamaha NMAX', 'BL 9002 AB', 'MH1FAKE0000000002', 'FAKE0000002', 2022, 'Budi Santoso', 2027, 'terpakai'],
            [3, 'roda_dua', 'Honda Vario 125', 'BL 9003 AC', 'MH1FAKE0000000003', 'FAKE0000003', 2020, 'Siti Aminah', 2026, 'tersedia'],
            [4, 'roda_empat', 'Toyota Avanza', 'BL 9004 AD', 'MH1FAKE0000000004', 'FAKE0000004', 2019, 'Siti Aminah', 2027, 'tersedia'],
            [5, 'roda_empat', 'Suzuki Ertiga', 'BL 9005 AE', 'MH1FAKE0000000005', 'FAKE0000005', 2018, 'Andi Pratama', 2026, 'terpakai'],
            [6, 'roda_empat', 'Toyota Innova', 'BL 9006 AF', 'MH1FAKE0000000006', 'FAKE0000006', 2021, 'Andi Pratama', 2027, 'service'],
            [7, 'roda_dua', 'Honda Supra X 125', 'BL 9007 AG', 'MH1FAKE0000000007', 'FAKE0000007', 2015, 'Rina Wulandari', 2026, 'tersedia'],
            [8, 'roda_dua', 'Yamaha Mio', 'BL 9008 AH', 'MH1FAKE0000000008', 'FAKE0000008', 2016, 'Rina Wulandari', 2027, 'tersedia'],
            [9, 'roda_empat', 'Mitsubishi L300', 'BL 9009 AI', 'MH1FAKE0000000009', 'FAKE0000009', 2017, 'Joko Susilo', 2026, 'tersedia'],
            [10, 'roda_empat', 'Daihatsu Gran Max', 'BL 9010 AJ', 'MH1FAKE0000000010', 'FAKE0000010', 2020, 'Joko Susilo', 2027, 'terpakai'],
            [11, 'roda_dua', 'Honda Revo', 'BL 9011 AK', 'MH1FAKE0000000011', 'FAKE0000011', 2018, 'Dewi Lestari', 2026, 'tersedia'],
            [12, 'roda_empat', 'Toyota Hilux', 'BL 9012 AL', 'MH1FAKE0000000012', 'FAKE0000012', 2022, 'Dewi Lestari', 2027, 'tersedia'],
        ];

        // Tiga kendaraan pajaknya jatuh tempo < 30 hari agar dashboard terisi.
        $pajakDekat = [
            Carbon::now()->addDays(7)->format('Y-m-d'),
            Carbon::now()->addDays(14)->format('Y-m-d'),
            Carbon::now()->addDays(25)->format('Y-m-d'),
        ];

        foreach ($kendaraanData as $i => $row) {
            Kendaraan::create([
                'nup' => $row[0],
                'jenis_kendaraan' => $row[1],
                'merek_kendaraan' => $row[2],
                'nomor_polisi' => $row[3],
                'nomor_rangka' => $row[4],
                'nomor_mesin' => $row[5],
                'tahun_pembuatan' => $row[6],
                'nama_pemilik' => $row[7],
                'pajak_jatuh_tempo' => $pajakDekat[$i] ?? Carbon::now()->addMonths(4)->format('Y-m-d'),
                'stnk_kadaluarsa' => $row[8],
                'status_kendaraan' => $row[9],
            ]);
        }
    }
}
