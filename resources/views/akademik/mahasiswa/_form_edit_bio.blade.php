<form id="frmUpdateBio" action="{{ route('akademik.mahasiswa.updateBio', $mahasiswa->nim) }}" method="POST">
    @csrf
    <div class="mb-4">
        <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-alt" name="nim" id="nim" value="{{ $mahasiswa->nim }}" readonly>
    </div>
    <div class="mb-4">
        <label for="" class="form-label">Lokasi <span class="text-danger">*</span></label>
        <select class="form-select" name="kode_lokasi" id="kode_lokasi">
            <option value="">Pilih Lokasi</option>
            @foreach ($dataLokasi as $row)
                <option value="{{ $row->kode }}" {{ $row->kode == $mahasiswa->kode_lokasi ? 'selected' : '' }}>{{ $row->lokasi }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="nisn" class="form-label">NISN <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="nisn" id="nisn" value="{{ $mahasiswa->nisn }}" required maxlength="10">
    </div>
    <div class="mb-4">
        <label for="nik" class="form-label">NIK <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="nik" id="nik" value="{{ $mahasiswa->nik }}" required maxlength="16">
    </div>
    <div class="mb-4">
        <label for="nm_mhs" class="form-label">Nama Mahasiswa <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="nm_mhs" id="nm_mhs" value="{{ $mahasiswa->nm_mhs }}" required>
    </div>
    <div class="row mb-4">
        <div class="col-md-8">
            <label for="tmp_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="tmp_lahir" id="tmp_lahir" value="{{ $mahasiswa->tmp_lahir }}">
        </div>
        <div class="col-md-4">
            <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
            <input type="text" class="form-control tgl" name="tgl_lahir" id="tgl_lahir" value="{{ $mahasiswa->tgl_lahir->format('d-m-Y') }}">
        </div>
    </div>
    <div class="mb-4">
        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
        <div class="space-x-2">
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="id_kelamin1" name="id_kelamin" value="L" {{ $mahasiswa->id_kelamin == 'L' ? 'checked' : '' }}>
              <label class="form-check-label" for="id_kelamin1">Laki - Laki</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="id_kelamin2" name="id_kelamin" value="P" {{ $mahasiswa->id_kelamin == 'P' ? 'checked' : '' }}>
              <label class="form-check-label" for="id_kelamin2">Perempuan</label>
            </div>
        </div>
    </div>
    <div class="mb-4">
        <label for="no_hp" class="form-label">No Hp <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="no_hp" id="no_hp" value="{{ $mahasiswa->no_hp }}">
    </div>
    <div class="mb-4">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control" name="email" id="email" value="{{ $mahasiswa->email }}">
    </div>
    <div class="row mb-4">
        <div class="col-md-4">
            <label for="anak_ke" class="form-label">Anak Ke</label>
            <input type="number" class="form-control" name="anak_ke" id="anak_ke" value="{{ $mahasiswa->anak_ke }}">
        </div>
        <div class="col-md-4">
            <label for="anak_dari" class="form-label">Dari</label>
            <input type="number" class="form-control" name="anak_dari" id="anak_dari" value="{{ $mahasiswa->anak_dari }}">
        </div>
    </div>
    <div class="mb-4">
        <label for="id_agama" class="form-label">Agama <span class="text-danger">*</span></label>
        <select class="form-select" name="id_agama" id="agama">
            <option value="">Pilih Agama</option>
            @foreach ($dataAgama as $row)
                <option value="{{ $row->kode }}" {{ $mahasiswa->id_agama == $row->kode ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label class="form-label">Kewarganegaraan <span class="text-danger">*</span></label>
        <div class="space-x-2">
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="kwn1" name="kwn" value="WNI" {{ $mahasiswa->kwn == 'WNI' ? 'checked' : '' }}>
              <label class="form-check-label" for="kwn1">WNI</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="kwn2" name="kwn" value="WNA" {{ $mahasiswa->kwn != 'WNI' ? 'checked' : '' }}>
              <label class="form-check-label" for="kwn2">WNA</label>
            </div>
        </div>
    </div>
    <div class="mb-4">
        <label for="id_stt_nikah" class="form-label">Status Pribadi <span class="text-danger">*</span></label>
        <select class="form-select" name="id_stt_nikah" id="id_stt_nikah">
            <option value="">Pilih Status Pribadi</option>
            @foreach ($dataStatusNikah as $row)
                <option value="{{ $row->id_stt_nikah }}" {{ $mahasiswa->id_stt_nikah == $row->id_stt_nikah ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="row mb-4">
        <div class="col-md-8">
            <label for="olahraga" class="form-label">Olahraga</label>
            <input type="text" class="form-control" name="olahraga" id="olahraga" value="{{ $mahasiswa->olahraga }}">
        </div>
        <div class="col-md-4">
            <label for="olahraga_stt" class="form-label">Status</label>
            <select class="form-select" name="olahraga_stt" id="olahraga_stt">
                <option value="">Pilih Status</option>
                <option value="A" {{ $mahasiswa->olahraga_stt == 'A' ? 'selected' : '' }}>Aktif</option>
                <option value="B" {{ $mahasiswa->olahraga_stt == 'B' ? 'selected' : '' }}>Cukup</option>
                <option value="C" {{ $mahasiswa->olahraga_stt == 'C' ? 'selected' : '' }}>Kurang</option>
            </select>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-8">
            <label for="kesenian" class="form-label">Kesenian</label>
            <input type="text" class="form-control" name="kesenian" id="kesenian" value="{{ $mahasiswa->kesenian }}">
        </div>
        <div class="col-md-4">
            <label for="kesenian_stt" class="form-label">Status</label>
            <select class="form-select" name="kesenian_stt" id="kesenian_stt">
                <option value="">Pilih Status</option>
                <option value="A" {{ $mahasiswa->kesenian_stt == 'A' ? 'selected' : '' }}>Aktif</option>
                <option value="B" {{ $mahasiswa->kesenian_stt == 'B' ? 'selected' : '' }}>Cukup</option>
                <option value="C" {{ $mahasiswa->kesenian_stt == 'C' ? 'selected' : '' }}>Kurang</option>
            </select>
        </div>
    </div>
    <div class="mb-4">
        <label for="id_biaya_studi" class="form-label">Biaya Studi <span class="text-danger">*</span></label>
        <select class="form-select" name="id_biaya_studi" id="id_biaya_studi">
            @foreach ($dataBiayaStudi as $row)
                <option value="{{ $row->id_mhs_biaya_studi }}" {{ (string)$mahasiswa->id_biaya_studi == (string)$row->id_mhs_biaya_studi ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label class="form-label">Kartu Perlindungan Sosial</label>
        <div class="space-x-2">
            <div class="form-check form-switch form-check-inline">
                <input class="form-check-input" type="checkbox" value="1" id="a_terima_kps" name="a_terima_kps" {{ $mahasiswa->a_terima_kps == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="a_terima_kps">Ya</label>
            </div>
        </div>
    </div>
    <div class="mb-4">
        <label for="no_kps" class="form-label">Nomor KPS</label>
        <input type="text" class="form-control" name="no_kps" id="no_kps" value="{{ $mahasiswa->no_kps }}">
    </div>
    <div class="mb-4">
        <label for="jln" class="form-label">Jalan</label>
        <input type="text" class="form-control" name="jln" id="jln" value="{{ $mahasiswa->jln }}">
    </div>
    <div class="row mb-4">
        <div class="col-md-6">
            <label for="rt" class="form-label">RT</label>
            <input type="text" class="form-control" name="rt" id="rt" value="{{ $mahasiswa->rt }}">
        </div>
        <div class="col-md-6">
            <label for="rw" class="form-label">RW</label>
            <input type="text" class="form-control" name="rw" id="rw" value="{{ $mahasiswa->rw }}">
        </div>
    </div>
    <div class="mb-4">
        <label for="nm_dsn" class="form-label">Nama Dusun</label>
        <input type="text" class="form-control" name="nm_dsn" id="nm_dsn" value="{{ $mahasiswa->nm_dsn }}">
    </div>
    <div class="mb-4">
        <label for="ds_kel" class="form-label">Desa / Kelurahan <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="ds_kel" id="ds_kel" value="{{ $mahasiswa->ds_kel }}" required>
    </div>
    <div class="mb-4">
        <label for="alamat_kota" class="form-label">Kota</label>
        <input type="text" class="form-control" name="alamat_kota" id="alamat_kota" value="{{ $mahasiswa->alamat_kota }}">
    </div>
    <div class="mb-4">
        <label for="alamat_id_provinsi" class="form-label">Kecamatan <span class="text-danger">*</span></label>
        <select class="form-select" name="id_wilayah" id="id_wilayah">
            <option value="">Pilih Kecamatan</option>
            @foreach ($dataWilKab as $row)
                <optgroup label="{{ $row->nm_wil }}">
                    @foreach ($row->kecamatans as $rowKec)
                    <option value="{{ $rowKec->id_wil }}" {{ $rowKec->id_wil == $mahasiswa->id_wilayah ? 'selected' : '' }}>{{ $rowKec->nm_wil }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="kode_pos" class="form-label">Kode Pos</label>
        <input type="text" class="form-control" name="kode_pos" id="kode_pos" value="{{ $mahasiswa->kode_pos }}">
    </div>
    <div class="mb-4">
        <label for="id_stt_tmp_tinggal" class="form-label">Tempat Tinggal</label>
        <select class="form-select" name="id_stt_tmp_tinggal" id="id_stt_tmp_tinggal">
            <option value="">Pilih Status</option>
            @foreach ($dataTempatTinggal as $row)
                <option value="{{ $row->id_stt_tmp_tinggal }}" {{ $mahasiswa->id_stt_tmp_tinggal == $row->id_stt_tmp_tinggal ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="id_alat_transport" class="form-label">Alat Transportasi</label>
        <select class="form-select" name="id_alat_transport" id="id_alat_transport">
            <option value="">Pilih Status</option>
            @foreach ($dataTransportasi as $row)
                <option value="{{ $row->kode }}" {{ $mahasiswa->id_alat_transport == $row->kode ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="telepon_rumah" class="form-label">No Telp Rumah</label>
        <input type="text" class="form-control" name="telepon_rumah" id="telepon_rumah" value="{{ $mahasiswa->telepon_rumah }}">
    </div>
    <div class="mb-4">
        <label for="biaya_masuk_kuliah" class="form-label">Biaya Kuliah Masuk <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="biaya_masuk_kuliah" id="biaya_masuk_kuliah" value="{{ $mahasiswa->biaya_masuk_kuliah }}">
    </div>
    @can('data.mhs.update')
    <div class="mb-4">
        <button type="submit" class="btn btn-primary" data-style="expand-left">
            <i class="fa fa-save me-2"></i> Update
        </button>
    </div>
    @endcan

    <div class="alert alert-secondary" role="alert">
        <p class="mb-0 small">Terakhir update tanggal <span class="update_at">{{ $mahasiswa->updated_at }}</span></p>
    </div>
</form>

@push('js_after')
@vite(['resources/js/pages/akademik/mahasiswa/form_edit_bio.js'])
@endpush