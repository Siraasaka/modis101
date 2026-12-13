@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Kendaraan</h1>
        <div class="flex gap-2">
            <a href="#" class="btn btn-primary shadow mb-4" data-toggle="modal" data-target="#createModal">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Kendaraan</a>
            <div class="dropdown d-inline-block">
                <button class="btn btn-secondary dropdown-toggle shadow mb-4" type="button" id="exportDropdown"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-download fa-sm text-white-50 "></i> Export
                </button>
                <div class="dropdown-menu" aria-labelledby="exportDropdown">
                    <a class="dropdown-item" href="{{ url('/kendaraan/export/excel') }}">Excel</a>
                    <a class="dropdown-item" href="{{ url('/kendaraan/export/pdf') }}">PDF</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter dan Pencarian</h6>
        </div>
        <div class="card-body">
            <form action="{{ url('/kendaraan') }}" method="GET">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="search">Cari Kendaraan:</label>
                        <input type="text" class="form-control" id="search" name="search"
                            placeholder="NUP, merek, nomor polisi..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="jenis_kendaraan">Jenis Kendaraan:</label>
                        <select class="form-control" id="jenis_kendaraan" name="jenis_kendaraan">
                            <option value="">Semua Jenis</option>
                            <option value="roda_dua" {{ request('jenis_kendaraan') == 'roda_dua' ? 'selected' : '' }}>Roda
                                Dua</option>
                            <option value="roda_empat" {{ request('jenis_kendaraan') == 'roda_empat' ? 'selected' : '' }}>
                                Roda Empat</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="status_kendaraan">Status Kendaraan:</label>
                        <select class="form-control" id="status_kendaraan" name="status_kendaraan">
                            <option value="">Semua Status</option>
                            <option value="tersedia" {{ request('status_kendaraan') == 'tersedia' ? 'selected' : '' }}>
                                Tersedia</option>
                            <option value="terpakai" {{ request('status_kendaraan') == 'terpakai' ? 'selected' : '' }}>
                                Terpakai</option>
                            <option value="service" {{ request('status_kendaraan') == 'service' ? 'selected' : '' }}>Service
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search fa-sm"></i> Terapkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-container shadow mb-4 sticky-top">
        <div class="table-header">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kendaraan</h6>
        </div>
        <div class="table-responsive">
            <table width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>NUP</th>
                        <th>Jenis</th>
                        <th>Merek</th>
                        <th>Nomor Polisi</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($kendaraans->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data kendaraan</td>
                        </tr>
                    @else
                        @foreach ($kendaraans as $k)
                            <tr>
                                <td>{{ $k->nup }}</td>
                                <td>
                                    @if ($k->jenis_kendaraan == 'roda_dua')
                                        Roda Dua
                                    @else
                                        Roda Empat
                                    @endif
                                </td>
                                <td>{{ $k->merek_kendaraan }}</td>
                                <td>{{ $k->nomor_polisi }}</td>
                                <td>{{ $k->tahun_pembuatan }}</td>
                                <td>
                                    @if ($k->status_kendaraan == 'tersedia')
                                        <span class="status available">Tersedia</span>
                                    @elseif ($k->status_kendaraan == 'terpakai')
                                        <span class="status in-use">Terpakai</span>
                                    @elseif ($k->status_kendaraan == 'service')
                                        <span class="status service">Service</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-info btn-sm mr-1" data-toggle="modal"
                                            data-target="#detailModal{{ $k->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-warning btn-sm mr-1" data-toggle="modal"
                                            data-target="#editModal{{ $k->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteModal{{ $k->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="pagination-container py-3 px-4 flex-column align-items-end sticky-bottom">
            <div>
                {{ $kendaraans->links('vendor.pagination.modern') }}
            </div>
        </div>
    </div>

    {{-- Include modal partials --}}
    @foreach ($kendaraans as $k)
        @include('pages.kendaraan.edit-modal', ['k' => $k])
        @include('pages.kendaraan.detail-modal', ['k' => $k])
        @include('pages.kendaraan.delete-modal', ['k' => $k])
    @endforeach

    @include('pages.kendaraan.create-modal')

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Reset filter form when reset button is clicked
            $('#resetFilter').click(function() {
                $('#search').val('');
                $('#jenis_kendaraan').val('');
                $('#status_kendaraan').val('');
                $(this).closest('form').submit();
            });
        });
    </script>
@endsection
