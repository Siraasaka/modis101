<!-- Modal Detail Kendaraan -->
<div class="modal fade" id="detailModal{{ $k->id }}" tabindex="-1" role="dialog"
    aria-labelledby="detailModalLabel{{ $k->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel{{ $k->id }}">Detail Kendaraan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">NUP</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->nup }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Kendaraan</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->jenis_kendaraan == 'roda_dua' ? 'Roda Dua' : 'Roda Empat' }}</td>
                            </tr>
                            <tr>
                                <th>Merek Kendaraan</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->merek_kendaraan }}</td>
                            </tr>
                            <tr>
                                <th>Nomor Polisi</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->nomor_polisi }}</td>
                            </tr>
                            <tr>
                                <th>Nomor Rangka</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->nomor_rangka }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Nomor Mesin</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->nomor_mesin }}</td>
                            </tr>
                            <tr>
                                <th>Tahun Pembuatan</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->tahun_pembuatan }}</td>
                            </tr>
                            <tr>
                                <th>Nama Pemilik</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->nama_pemilik }}</td>
                            </tr>
                            <tr>
                                <th>Pajak Jatuh Tempo</th>
                                <td style="width: 10px">:</td>
                                <td>{{ \Carbon\Carbon::parse($k->pajak_jatuh_tempo)->format('d-m-Y') }}</td>
                            </tr>
                            <tr>
                                <th>STNK Kadaluarsa</th>
                                <td style="width: 10px">:</td>
                                <td>{{ $k->stnk_kadaluarsa }}</td>
                            </tr>
                            <tr>
                                <th>Status Kendaraan</th>
                                <td style="width: 10px">:</td>
                                <td>
                                    @if ($k->status_kendaraan == 'tersedia')
                                        <span class="badge badge-success">Tersedia</span>
                                    @elseif($k->status_kendaraan == 'terpakai')
                                        <span class="badge badge-warning">Terpakai</span>
                                    @else
                                        <span class="badge badge-danger">Service</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
