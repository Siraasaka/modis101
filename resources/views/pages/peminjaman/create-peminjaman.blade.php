<!-- Modal Create Peminjaman -->
<div class="modal fade" id="createPeminjamanModal" tabindex="-1" role="dialog" aria-labelledby="createPeminjamanModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createPeminjamanModalLabel">Buat Peminjaman Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/peminjaman') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="kendaraanSelect" class="font-weight-bold">Kendaraan <span
                                    class="text-danger">*</span></label>
                            <select class="form-control" id="kendaraanSelect" name="kendaraan_id" required>
                                <option value="">Pilih Kendaraan</option>
                                @foreach ($kendaraan as $k)
                                    <option value="{{ $k->id }}">
                                        {{ $k->merek_kendaraan }} - {{ $k->nomor_polisi }}
                                        ({{ $k->jenis_kendaraan == 'roda_dua' ? 'Roda Dua' : 'Roda Empat' }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Hanya menampilkan kendaraan yang tersedia</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_peminjam" class="font-weight-bold">Nama Peminjam <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_peminjam" name="nama_peminjam" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nip" class="font-weight-bold">NIP <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nip" name="nip" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="pangkat" class="font-weight-bold">Pangkat <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="pangkat" name="pangkat" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jabatan" class="font-weight-bold">Jabatan <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="unit_kerja" class="font-weight-bold">Unit Kerja <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_kerja" name="unit_kerja" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_pinjam" class="font-weight-bold">Tanggal Pinjam <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam"
                                required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_kembali" class="font-weight-bold">Tanggal Kembali <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali"
                                required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="lokasi_tujuan" class="font-weight-bold">Lokasi Tujuan<span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="lokasi_tujuan" name="lokasi_tujuan" rows="2" required></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="keperluan" class="font-weight-bold">Keperluan <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="keperluan" name="keperluan" rows="2" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
