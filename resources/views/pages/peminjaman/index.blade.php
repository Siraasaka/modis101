@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Peminjaman</h1>
        <div class="flex gap-2">
            <a href="#" class="btn btn-primary shadow mb-4" data-toggle="modal" data-target="#createPeminjamanModal">
                <i class="fas fa-plus fa-sm text-white-50"></i> Peminjaman Baru</a>
            <div class="dropdown d-inline-block">
                <button class="btn btn-secondary dropdown-toggle shadow mb-4" type="button" id="exportDropdown"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-download fa-sm text-white-50 "></i> Export
                </button>
                <div class="dropdown-menu" aria-labelledby="exportDropdown">
                    <a class="dropdown-item" href="{{ url('/peminjaman/export/excel') }}">Excel</a>
                    <a class="dropdown-item" href="{{ url('/peminjaman/export/pdf') }}">PDF</a>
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
            <form action="{{ url('/peminjaman') }}" method="GET">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="search">Cari Peminjaman:</label>
                        <input type="text" class="form-control" id="search" name="search"
                            placeholder="Nama, NIP, nomor polisi..." value="{{ request('search') }}">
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
                        <label for="status_pinjam">Status Peminjaman:</label>
                        <select class="form-control" id="status_pinjam" name="status_pinjam">
                            <option value="">Semua Status</option>
                            <option value="dipinjam" {{ request('status_pinjam') == 'dipinjam' ? 'selected' : '' }}>Dipinjam
                            </option>
                            <option value="selesai" {{ request('status_pinjam') == 'selesai' ? 'selected' : '' }}>Selesai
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
    <div class="table-container shadow mb-4">
        <div class="table-header">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Peminjaman</h6>
        </div>
        <div class="table-responsive">
            <table width="100%" cellspacing="0">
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
                @if ($peminjaman->isEmpty())
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center">
                                <p>Tidak ada Data</p>
                            </td>
                        </tr>
                    </tbody>
                @else
                    <tbody>
                        @foreach ($peminjaman as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>
                                    {{ $p->kendaraan->merek_kendaraan }} - {{ $p->kendaraan->nomor_polisi }}
                                    <div class="small text-muted">
                                        {{ $p->kendaraan->jenis_kendaraan == 'roda_dua' ? 'Roda Dua' : 'Roda Empat' }}
                                    </div>
                                </td>
                                <td>
                                    {{ $p->nama_peminjam }}
                                    <div class="small text-muted">{{ $p->unit_kerja }}</div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}@if ($p->tanggal_kembali) - {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') }}@endif</td>
                                <td>
                                    @if ($p->status_pinjam == 'dipinjam')
                                        <span class="status in-use">Dipinjam</span>
                                    @else
                                        <span class="status available">Selesai</span>
                                    @endif
                                </td>

                                {{-- bagian aksi --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-info btn-sm mr-1" data-toggle="modal"
                                            data-target="#detailModal{{ $p->id }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>

                                        @if ($p->status_pinjam == 'dipinjam')
                                            <button class="btn btn-success btn-sm" data-toggle="modal"
                                                data-target="#konfirmasiSelesaiModal{{ $p->id }}">
                                                <i class="fas fa-check"></i> Selesai
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @include('pages.peminjaman.lihat-detail', ['p' => $p])
                            @include('pages.peminjaman.konfirmasi-selesai', ['p' => $p])
                        @endforeach
                    </tbody>
                @endif
            </table>
        </div>
        <div class="pagination-container py-3 px-4 flex-column align-items-end">
            {{ $peminjaman->links('vendor.pagination.modern') }}
        </div>
    </div>

    {{-- include modal partials --}}
    @include('pages.peminjaman.create-peminjaman', ['kendaraan' => $kendaraan])
@endsection


@section('scripts')
    <script>
        $(document).ready(function() {
            // Reset filter form when reset button is clicked
            $('#resetFilter').click(function() {
                $('#search').val('');
                $('#jenis_kendaraan').val('');
                $('#status_pinjam').val('');
                $(this).closest('form').submit();
            });

            // Pinjam modal
            $('#pinjamModal').on('show.bs.modal', function(e) {
                var btn = $(e.relatedTarget);
                $(this).find('input[name=kendaraan_id]').val(btn.data('id'));
            });
        });
    </script>
@endsection
