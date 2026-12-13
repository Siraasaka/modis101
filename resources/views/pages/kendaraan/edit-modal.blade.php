<!-- Modal Edit Kendaraan -->
<div class="modal fade" id="editModal{{ $k->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kendaraan.update', $k->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kendaraan</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>NUP</label>
                            <input type="number" name="nup" class="form-control" value="{{ $k->nup }}"
                                readonly>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Jenis Kendaraan</label>
                            <select name="jenis_kendaraan" class="form-control" required>
                                <option value="roda_dua" {{ $k->jenis_kendaraan == 'roda_dua' ? 'selected' : '' }}>Roda
                                    Dua</option>
                                <option value="roda_empat" {{ $k->jenis_kendaraan == 'roda_empat' ? 'selected' : '' }}>
                                    Roda Empat</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Merek</label>
                            <input type="text" name="merek_kendaraan" class="form-control"
                                value="{{ $k->merek_kendaraan }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Nomor Polisi</label>
                            <input type="text" name="nomor_polisi" class="form-control"
                                value="{{ $k->nomor_polisi }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Nomor Rangka</label>
                            <input type="text" name="nomor_rangka" class="form-control"
                                value="{{ $k->nomor_rangka }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Nomor Mesin</label>
                            <input type="text" name="nomor_mesin" class="form-control" value="{{ $k->nomor_mesin }}"
                                required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Tahun Pembuatan</label>
                            <input type="number" name="tahun_pembuatan" class="form-control"
                                value="{{ $k->tahun_pembuatan }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Nama Pemilik</label>
                            <input type="text" name="nama_pemilik" class="form-control"
                                value="{{ $k->nama_pemilik }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Pajak Jatuh Tempo</label>
                            <input type="date" name="pajak_jatuh_tempo" class="form-control"
                                value="{{ $k->pajak_jatuh_tempo ? $k->pajak_jatuh_tempo->format('Y-m-d') : '' }}"
                                required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>STNK Kadaluarsa</label>
                            <input type="number" name="stnk_kadaluarsa" class="form-control"
                                value="{{ $k->stnk_kadaluarsa }}" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Status Kendaraan</label>
                            <select name="status_kendaraan" class="form-control" required>
                                <option value="tersedia" {{ $k->status_kendaraan == 'tersedia' ? 'selected' : '' }}>
                                    Tersedia</option>
                                <option value="terpakai" {{ $k->status_kendaraan == 'terpakai' ? 'selected' : '' }}>
                                    Terpakai</option>
                                <option value="service" {{ $k->status_kendaraan == 'service' ? 'selected' : '' }}>
                                    Service</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan!</button>
                </div>
            </div>
        </form>
    </div>
</div>
