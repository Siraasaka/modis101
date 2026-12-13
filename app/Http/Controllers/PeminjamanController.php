<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\PeminjamanExport;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar untuk kendaraan (untuk form peminjaman)
        $kendaraan = Kendaraan::where('status_kendaraan', 'tersedia')
            ->orderBy('merek_kendaraan')
            ->get();

        // Query dasar untuk peminjaman
        $query = Peminjaman::query()->with('kendaraan');

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_peminjam', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('unit_kerja', 'like', "%{$search}%")
                    ->orWhereHas('kendaraan', function ($q2) use ($search) {
                        $q2->where('merek_kendaraan', 'like', "%{$search}%")
                            ->orWhere('nomor_polisi', 'like', "%{$search}%");
                    });
            });
        }

        // Filter Status Peminjaman
        if ($request->has('status_pinjam') && $request->status_pinjam != '') {
            $query->where('status_pinjam', $request->status_pinjam);
        }

        // Filter Jenis Kendaraan
        if ($request->has('jenis_kendaraan') && $request->jenis_kendaraan != '') {
            $jenis = $request->jenis_kendaraan;
            $query->whereHas('kendaraan', function ($q) use ($jenis) {
                $q->where('jenis_kendaraan', $jenis);
            });
        }

        // Urutan
        $query->latest();

        $peminjaman = $query->paginate(4)->withQueryString();

        return view('pages.peminjaman.index', compact('kendaraan', 'peminjaman'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'kendaraan_id' => 'required',
                'nama_peminjam' => ['required', 'max:255'],
                'nip' => ['required', 'max:50'],
                'pangkat' => ['required', 'max:100'],
                'jabatan' => ['required', 'max:255'],
                'unit_kerja' => ['required', 'max:255'],
                'tanggal_pinjam' => 'required|date',
                'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
                'lokasi_tujuan' => ['required'],
                'keperluan' => ['required']
            ], [
                'kendaraan_id.required' => 'Kendaraan wajib dipilih.',

                'nama_peminjam.required' => 'Nama peminjam tidak boleh kosong.',
                'nama_peminjam.max' => 'Nama peminjam maksimal 255 karakter.',

                'nip.required' => 'NIP wajib diisi.',
                'nip.max' => 'NIP maksimal 50 karakter.',

                'pangkat.required' => 'Pangkat wajib diisi.',
                'pangkat.max' => 'Pangkat maksimal 100 karakter.',

                'jabatan.required' => 'Jabatan wajib diisi.',
                'jabatan.max' => 'Jabatan maksimal 255 karakter.',

                'unit_kerja.required' => 'Unit kerja wajib diisi.',
                'unit_kerja.max' => 'Unit kerja maksimal 255 karakter.',

                'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
                'tanggal_pinjam.date' => 'Format tanggal pinjam tidak valid.',

                'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
                'tanggal_kembali.date' => 'Format tanggal kembali tidak valid.',
                'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal pinjam.',

                'lokasi_tujuan.required' => 'Tujuan Lokasi wajib diisi.',

                'keperluan.required' => 'Keperluan wajib diisi.'
            ]);

            $validatedData['status_pinjam'] = 'dipinjam'; // tambahkan status

            Peminjaman::create($validatedData);

            $kendaraan = Kendaraan::findOrFail($validatedData['kendaraan_id']);
            $kendaraan->update(['status_kendaraan' => 'terpakai']);

            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman kendaraan berhasil dicatat!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mencatat peminjaman: ' . $e->getMessage());
        }
    }

    public function selesaikan($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            $peminjaman->update(['status_pinjam' => 'selesai']);

            Kendaraan::where('id', $peminjaman->kendaraan_id)
                ->update(['status_kendaraan' => 'tersedia']);

            return back()->with('success', 'Status peminjaman berhasil diselesaikan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyelesaikan peminjaman: ' . $e->getMessage());
        }
    }

    public function export($format)
    {
        try {
            if (!in_array($format, ['pdf', 'excel'])) {
                return redirect()->back()->with('error', 'Format yang dipilih tidak didukung');
            }

            $data = Peminjaman::with('kendaraan')->get();

            // Cek jika data kosong
            if ($data->isEmpty()) {
                return redirect()->back()->with('warning', 'Tidak ada data peminjaman untuk diekspor');
            }

            // Export ke Excel
            if ($format == 'excel') {
                $excelFile = Excel::raw(new PeminjamanExport(), \Maatwebsite\Excel\Excel::XLSX);
                $response = response($excelFile)
                    ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                    ->header('Content-Disposition', 'attachment; filename="data_peminjaman_' . date('d-m-Y') . '.xlsx"')
                    ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                    ->header('Pragma', 'no-cache')
                    ->header('Expires', '0');

                // Flash success message untuk setelah download selesai
                session()->flash('success', 'Data peminjaman berhasil diekspor ke Excel!');

                return $response;
            }

            // Export ke PDF
            if ($format == 'pdf') {
                $pdf = PDF::loadView('pages.peminjaman.export-pdf', ['data' => $data]);
                $pdf->setPaper('a4', 'landscape');

                // Flash success message untuk setelah download selesai
                session()->flash('success', 'Data peminjaman berhasil diekspor ke PDF!');

                return $pdf->download('data_peminjaman_' . date('d-m-Y') . '.pdf');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal melakukan ekspor data: ' . $e->getMessage());
        }
    }
}
