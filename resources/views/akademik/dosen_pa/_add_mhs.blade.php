<x-app-modal id="mAdd" title="Daftar Mahasiswa" modalSize="modal-lg">
    <div class="block-content">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-2">
                    <label for="filter-angkatan" class="form-label">Angkatan</label>
                    <select class="form-select" name="filter-angkatan" id="filter-angkatan">
                        <option value="">-- Pilih Angkatan --</option>
                        @foreach ($tahun_ajaran as $row)
                            <option value="{{ $row->id_thn_ajaran }}" {{ $row->a_periode_aktif == "1" ? 'selected' : '' }}>{{ $row->nm_thn_ajaran }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-2">
                    <label for="" class="form-label d-block">Program Studi</label>
                    <span class="fw-bold">{{ $prodi->jenjang->nm_jenj_didik }} {{ $prodi->nm_lemb }}</span>
                </div>
            </div>
        </div>
        <div class="input-group mb-2">
            <input type="text" class="form-control" placeholder="Cari Mahasiswa..." name="filter_mhs" id="filter_mhs" value="">
            <button type="button" id="btnFilterDosen" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
        </div>
        <div class="table-responsive mb-3">
            <table class="table table-hover table-bordered table-sm w-100" id="dataTableMhsProdi">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center"></th>
                        <th class="text-center">No</th>
                        <th class="text-center">NIM</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Angkatan</th>
                        <th class="text-center">Dosen PA</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</x-app-modal>