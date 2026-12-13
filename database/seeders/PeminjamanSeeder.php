<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use App\Models\Kendaraan;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    /**
     * Data contoh (fiktif) untuk demo aplikasi.
     *
     * @return void
     */
    public function run()
    {
        $kendaraanIds = Kendaraan::pluck('id')->toArray();

        if (empty($kendaraanIds)) {
            $this->command->info('Jalankan KendaraanSeeder terlebih dahulu.');
            return;
        }

        $pegawai = [
            ['Budi Santoso', '199001012015011001', 'Penata Muda', 'Staf Administrasi'],
            ['Siti Aminah', '199102022016012002', 'Penata Muda Tk. I', 'Bendahara'],
            ['Andi Pratama', '198803032014011003', 'Penata', 'Staf Umum'],
            ['Rina Wulandari', '199304042017012004', 'Pengatur', 'Staf Kepegawaian'],
            ['Joko Susilo', '198705052013011005', 'Penata Muda', 'Staf Umum'],
            ['Dewi Lestari', '199506062018012006', 'Pengatur Muda', 'Staf Keuangan'],
            ['Ahmad Fauzi', '199007072015011007', 'Penata Muda', 'Staf Umum'],
        ];

        $tujuan = ['Kantor Wilayah', 'Dinas Perpajakan Daerah', 'Rapat Koordinasi', 'Kunjungan Lapangan'];
        $keperluan = ['Perjalanan dinas', 'Rapat koordinasi', 'Pengiriman dokumen', 'Kunjungan kerja'];

        foreach (array_slice($kendaraanIds, 0, 5) as $i => $id) {
            Peminjaman::create([
                'kendaraan_id' => $id,
                'nama_peminjam' => $pegawai[$i][0],
                'nip' => $pegawai[$i][1],
                'pangkat' => $pegawai[$i][2],
                'jabatan' => $pegawai[$i][3],
                'unit_kerja' => 'Bagian Umum',
                'lokasi_tujuan' => $tujuan[$i % count($tujuan)],
                'tanggal_pinjam' => Carbon::now()->subDays($i + 1)->format('Y-m-d'),
                'tanggal_kembali' => null,
                'status_pinjam' => 'dipinjam',
                'keperluan' => $keperluan[$i % count($keperluan)],
            ]);
        }

        // Riwayat peminjaman yang sudah selesai.
        foreach (array_slice($kendaraanIds, 5, 2) as $i => $id) {
            $p = $pegawai[5 + $i];
            Peminjaman::create([
                'kendaraan_id' => $id,
                'nama_peminjam' => $p[0],
                'nip' => $p[1],
                'pangkat' => $p[2],
                'jabatan' => $p[3],
                'unit_kerja' => 'Bagian Umum',
                'lokasi_tujuan' => $tujuan[$i % count($tujuan)],
                'tanggal_pinjam' => Carbon::now()->subDays(20 + $i)->format('Y-m-d'),
                'tanggal_kembali' => Carbon::now()->subDays(18 + $i)->format('Y-m-d'),
                'status_pinjam' => 'selesai',
                'keperluan' => $keperluan[$i % count($keperluan)],
            ]);
        }
    }
}
