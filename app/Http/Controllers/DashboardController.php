<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Peminjaman;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index()
    {
        $total = Kendaraan::count();
        $tersedia = Kendaraan::where('status_kendaraan', 'tersedia')->count();
        $terpakai = Kendaraan::where('status_kendaraan', 'terpakai')->count();
        $service = Kendaraan::where('status_kendaraan', 'service')->count();

        // Ambil semua data kendaraan 
        $kendaraans = Kendaraan::paginate(5);

        // Mengambil data kendaraan dengan pajak hampir jatuh tempo (30 hari ke depan)
        $today = Carbon::now();
        $thirtyDaysLater = Carbon::now()->addDays(30);

        $pajakHampirJatuhTempo = Kendaraan::whereBetween('pajak_jatuh_tempo', [$today, $thirtyDaysLater])
            ->orderBy('pajak_jatuh_tempo')
            ->paginate(5);

        // Ambil peminjaman yang masih aktif (status: dipinjam)
        $peminjaman_terakhir = Peminjaman::where('status_pinjam', 'dipinjam')
            ->with('kendaraan')
            ->paginate(5);

        return view('pages.dashboard', compact(
            'total',
            'tersedia',
            'terpakai',
            'service',
            'peminjaman_terakhir',
            'kendaraans',
            'pajakHampirJatuhTempo',
        ));
    }
}
