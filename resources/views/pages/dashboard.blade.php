@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 ">Dashboard</h1>
        <button class="btn btn-primary shadow mb-4" data-toggle="modal" data-target="#exportModal">
            <i class="fas fa-file-export mr-1"></i> Export
        </button>

    </div>

    <div class="row">
        <!-- Total Kendaraan Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-bottom-primary shadow mb-4">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Kendaraan</div>
                            <div class="h5 mb-2 font-weight-bold text-gray-800 text-center p-3">{{ $total }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Kendaraan Tersedia Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-bottom-primary shadow mb-4">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Kendaraan Tersedia</div>
                            <div class="h5 mb-2 font-weight-bold text-gray-800 text-center p-3">{{ $tersedia }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sedang Digunakan Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-bottom-primary shadow mb-4">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Sedang Digunakan</div>
                            <div class="h5 mb-2 font-weight-bold text-gray-800 text-center p-3">{{ $terpakai }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servis Terjadwal Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-bottom-primary shadow mb-4">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Sedang Service</div>
                            <div class="h5 mb-2 font-weight-bold text-gray-800 text-center p-3">{{ $service }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Peminjaman Terakhir -->
    <div class="table-container shadow mb-4">
        <div class="table-header">
            <h6 class="m-0 font-weight-bold text-primary">Peminjaman Aktif</h6>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kendaraan</th>
                        <th>Peminjam</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($peminjaman_terakhir->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data</td>
                        </tr>
                    @else
                        @foreach ($peminjaman_terakhir as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->kendaraan->merek_kendaraan }} - {{ $p->kendaraan->nomor_polisi }}</td>
                                <td>{{ $p->nama_peminjam }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }} s/d
                                    {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                                <td>
                                    @if ($p->status_pinjam == 'dipinjam')
                                        <span class="status in-use">Dipinjam</span>
                                    @else
                                        <span class="status service">Selesai</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-info btn-sm mr-1" data-toggle="modal"
                                            data-target="#detailModal{{ $p->id }}">
                                            Detail
                                        </button>
                                        <button class="btn btn-success btn-sm" data-toggle="modal"
                                            data-target="#konfirmasiSelesaiModal{{ $p->id }}">
                                            Selesai
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @include('pages.peminjaman.lihat-detail', ['p' => $p])
                            @include('pages.peminjaman.konfirmasi-selesai', ['p' => $p])
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="pagination-container py-3 px-4 flex-column align-items-end">
            {{ $peminjaman_terakhir->links('vendor.pagination.modern') }}
        </div>
    </div>

    {{-- Table Pajak Terdekat --}}
    <div class="table-container shadow mb-4">
        <div class="table-header">
            <h6 class="m-0 font-weight-bold text-primary">Jatuh Tempo Pembayaran Pajak</h6>
        </div>
        <div class="table-responsive">
            <table width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>NUP</th>
                        <th>Jenis</th>
                        <th>Merek</th>
                        <th>Nomor Polisi</th>
                        <th>Tanggal Pajak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($pajakHampirJatuhTempo->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data kendaraan</td>
                        </tr>
                    @else
                        @foreach ($pajakHampirJatuhTempo as $p)
                            <tr>
                                <td>{{ $p->nup }}</td>
                                <td>
                                    @if ($p->jenis_kendaraan == 'roda_dua')
                                        Roda Dua
                                    @else
                                        Roda Empat
                                    @endif
                                </td>
                                <td>{{ $p->merek_kendaraan }}</td>
                                <td>{{ $p->nomor_polisi }}</td>
                                <td>{{ $p->pajak_jatuh_tempo->format('d-m-Y') }}</td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-info btn-sm mr-1" data-toggle="modal"
                                            data-target="#detailModal{{ $p->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="pagination-container py-3 px-4 flex-column align-items-end">
            <div>
                {{ $pajakHampirJatuhTempo->links('vendor.pagination.modern') }}
            </div>
        </div>
    </div>

    <!-- Include Modal -->
    @include('pages.export-modal')
    @foreach ($pajakHampirJatuhTempo as $k)
        @include('pages.kendaraan.detail-modal', ['k' => $k])
    @endforeach

@endsection
