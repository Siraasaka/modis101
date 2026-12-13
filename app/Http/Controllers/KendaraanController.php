<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\KendaraanExport;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar
        $query = Kendaraan::query();

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nup', 'like', "%{$search}%")
                    ->orWhere('merek_kendaraan', 'like', "%{$search}%")
                    ->orWhere('nomor_polisi', 'like', "%{$search}%")
                    ->orWhere('nomor_rangka', 'like', "%{$search}%")
                    ->orWhere('nomor_mesin', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%");
            });
        }

        // Filter Jenis Kendaraan
        if ($request->has('jenis_kendaraan') && $request->jenis_kendaraan != '') {
            $query->where('jenis_kendaraan', $request->jenis_kendaraan);
        }

        // Filter Status Kendaraan
        if ($request->has('status_kendaraan') && $request->status_kendaraan != '') {
            $query->where('status_kendaraan', $request->status_kendaraan);
        }

        // Ambil data sesuai filter dengan pagination (10 item per halaman)
        $kendaraans = $query->paginate(5)->withQueryString();

        return view('pages.kendaraan.index', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'nup' => ['required', 'integer', 'unique:kendaraans,nup'],
                'jenis_kendaraan' => ['required', Rule::in(['roda_dua', 'roda_empat'])],
                'merek_kendaraan' => 'required|max:255',
                'nomor_polisi' => ['required', 'max:50'],
                'nomor_rangka' => ['required', 'max:100'],
                'nomor_mesin' => ['required', 'max:100'],
                'tahun_pembuatan' => ['required', 'integer', 'digits:4', 'min:1900', 'max:' . date('Y')],
                'nama_pemilik' => ['required', 'max:255'],
                'pajak_jatuh_tempo' => ['required', 'date'],
                'stnk_kadaluarsa' => ['required', 'integer', 'digits:4', 'min:' . date('Y')],
            ], [
                'nup.required' => 'NUP wajib diisi dan harus berupa angka.',
                'nup.integer' => 'NUP harus berupa angka.',
                'nup.unique' => 'NUP sudah terdaftar. Silakan masukkan NUP yang berbeda.',

                'jenis_kendaraan.required' => 'Jenis Kendaraan wajib dipilih.',
                'jenis_kendaraan.in' => 'Jenis Kendaraan harus berupa Roda Dua atau Roda Empat.',

                'merek_kendaraan.required' => 'Merek Kendaraan wajib diisi.',
                'merek_kendaraan.max' => 'Merek Kendaraan maksimal 255 karakter.',

                'nomor_polisi.required' => 'Nomor Polisi wajib diisi.',
                'nomor_polisi.max' => 'Nomor Polisi maksimal 50 karakter.',

                'nomor_rangka.required' => 'Nomor Rangka wajib diisi.',
                'nomor_rangka.max' => 'Nomor Rangka maksimal 100 karakter.',

                'nomor_mesin.required' => 'Nomor Mesin wajib diisi.',
                'nomor_mesin.max' => 'Nomor Mesin maksimal 100 karakter.',

                'tahun_pembuatan.required' => 'Tahun Pembuatan wajib diisi.',
                'tahun_pembuatan.integer' => 'Tahun Pembuatan harus berupa angka.',
                'tahun_pembuatan.digits' => 'Tahun Pembuatan harus 4 digit.',
                'tahun_pembuatan.min' => 'Tahun Pembuatan minimal 1900.',
                'tahun_pembuatan.max' => 'Tahun Pembuatan tidak boleh lebih dari tahun sekarang.',

                'nama_pemilik.required' => 'Nama Pemilik wajib diisi.',
                'nama_pemilik.max' => 'Nama Pemilik maksimal 255 karakter.',

                'pajak_jatuh_tempo.required' => 'Tanggal Pajak wajib diisi.',
                'pajak_jatuh_tempo.date' => 'Tanggal Pajak harus dalam format tanggal yang benar.',

                'stnk_kadaluarsa.required' => 'Tahun STNK wajib diisi.',
                'stnk_kadaluarsa.integer' => 'Tahun STNK harus berupa angka.',
                'stnk_kadaluarsa.digits' => 'Tahun STNK harus 4 digit.',
                'stnk_kadaluarsa.min' => 'Tahun Kadaluaraa STNK tidak boleh sebelum tahun sekarang.',

                'status_kendaraan.in' => 'Status Kendaraan harus berupa salah satu dari: terpakai, tidak_terpakai, service.',
            ]);

            Kendaraan::create($validatedData);

            return redirect('/kendaraan')->with('success', 'Data kendaraan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data kendaraan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'jenis_kendaraan' => ['required', Rule::in(['roda_dua', 'roda_empat'])],
                'merek_kendaraan' => 'required|max:255',
                'nomor_polisi' => ['required', 'max:50'],
                'nomor_rangka' => ['required', 'max:100'],
                'nomor_mesin' => ['required', 'max:100'],
                'tahun_pembuatan' => ['required', 'integer', 'digits:4', 'min:1900', 'max:' . date('Y')],
                'nama_pemilik' => ['required', 'max:255'],
                'pajak_jatuh_tempo' => ['required', 'date'],
                'stnk_kadaluarsa' => ['required', 'integer', 'digits:4', 'min:' . date('Y')],
                'status_kendaraan' => ['nullable', Rule::in(['tersedia', 'terpakai', 'service'])],
            ], [
                'jenis_kendaraan.required' => 'Jenis Kendaraan wajib dipilih.',
                'jenis_kendaraan.in' => 'Jenis Kendaraan harus berupa Roda Dua atau Roda Empat.',

                'merek_kendaraan.required' => 'Merek Kendaraan wajib diisi.',
                'merek_kendaraan.max' => 'Merek Kendaraan maksimal 255 karakter.',

                'nomor_polisi.required' => 'Nomor Polisi wajib diisi.',
                'nomor_polisi.max' => 'Nomor Polisi maksimal 50 karakter.',

                'nomor_rangka.required' => 'Nomor Rangka wajib diisi.',
                'nomor_rangka.max' => 'Nomor Rangka maksimal 100 karakter.',

                'nomor_mesin.required' => 'Nomor Mesin wajib diisi.',
                'nomor_mesin.max' => 'Nomor Mesin maksimal 100 karakter.',

                'tahun_pembuatan.required' => 'Tahun Pembuatan wajib diisi.',
                'tahun_pembuatan.integer' => 'Tahun Pembuatan harus berupa angka.',
                'tahun_pembuatan.digits' => 'Tahun Pembuatan harus 4 digit.',
                'tahun_pembuatan.min' => 'Tahun Pembuatan minimal 1900.',
                'tahun_pembuatan.max' => 'Tahun Pembuatan tidak boleh lebih dari tahun sekarang.',

                'nama_pemilik.required' => 'Nama Pemilik wajib diisi.',
                'nama_pemilik.max' => 'Nama Pemilik maksimal 255 karakter.',

                'pajak_jatuh_tempo.required' => 'Tanggal Pajak wajib diisi.',
                'pajak_jatuh_tempo.date' => 'Tanggal Pajak harus dalam format tanggal yang benar.',

                'stnk_kadaluarsa.required' => 'Tahun STNK wajib diisi.',
                'stnk_kadaluarsa.integer' => 'Tahun STNK harus berupa angka.',
                'stnk_kadaluarsa.digits' => 'Tahun STNK harus 4 digit.',
                'stnk_kadaluarsa.min' => 'Tahun Kadaluaraa STNK tidak boleh sebelum tahun sekarang.',

                'status_kendaraan.in' => 'Status Kendaraan harus berupa salah satu dari: tersedia, terpakai, service.',
            ]);

            $kendaraan = Kendaraan::findOrFail($id);
            $kendaraan->update($validatedData);

            return redirect('/kendaraan')->with('success', 'Data kendaraan berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengubah data kendaraan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $kendaraan = Kendaraan::findOrFail($id);
            $nomor_polisi = $kendaraan->nomor_polisi; // Simpan untuk pesan konfirmasi
            $kendaraan->delete();

            return redirect('/kendaraan')->with('success', "Kendaraan dengan Nomor Polisi '{$nomor_polisi}' berhasil dihapus!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data kendaraan: ' . $e->getMessage());
        }
    }

    public function export($format)
    {
        try {
            if (!in_array($format, ['pdf', 'excel'])) {
                return redirect()->back()->with('error', 'Format yang dipilih tidak didukung');
            }

            $data = Kendaraan::all();

            // Cek jika data kosong
            if ($data->isEmpty()) {
                return redirect()->back()->with('warning', 'Tidak ada data kendaraan untuk diekspor');
            }

            // Export ke Excel
            if ($format == 'excel') {
                $excelFile = Excel::raw(new KendaraanExport(), \Maatwebsite\Excel\Excel::XLSX);
                $response = response($excelFile)
                    ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                    ->header('Content-Disposition', 'attachment; filename="data_kendaraan_' . date('d-m-Y') . '.xlsx"')
                    ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                    ->header('Pragma', 'no-cache')
                    ->header('Expires', '0');

                // Flash success message untuk setelah download selesai
                session()->flash('success', 'Data kendaraan berhasil diekspor ke Excel!');

                return $response;
            }

            // Export ke PDF
            if ($format == 'pdf') {
                $pdf = PDF::loadView('pages.kendaraan.export_pdf', ['data' => $data]);
                $pdf->setPaper('a4', 'landscape');

                // Flash success message untuk setelah download selesai
                session()->flash('success', 'Data kendaraan berhasil diekspor ke PDF!');

                return $pdf->download('data_kendaraan_' . date('d-m-Y') . '.pdf');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal melakukan ekspor data: ' . $e->getMessage());
        }
    }
}
