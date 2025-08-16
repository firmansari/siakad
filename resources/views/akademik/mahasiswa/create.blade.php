@extends('layouts.akademik')

@section('title', 'Mahasiswa Baru')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Mahasiswa Baru" />
    <div class="content pt-3">
        <div class="block block-rounded" id="block-create">
            <form id="frmCreate" action="{{ route('akademik.mahasiswa.store') }}" method="POST">
                @csrf
                <div class="block-content">
                    <div class="mb-4">
                        <span class="text-danger">*</span> = Wajib Diisi
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="" class="form-label">Lokasi <span class="text-danger">*</span></label>
                                <select class="form-select" name="kode_lokasi" id="kode_lokasi">
                                    <option value="">Pilih Lokasi</option>
                                    @foreach ($dataLokasi as $row)
                                        <option value="{{ $row->kode }}">{{ $row->lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="nm_mhs" class="form-label">Nama Mahasiswa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nm_mhs" id="nm_mhs" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nim" id="nim" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="nisn" class="form-label">NISN <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nisn" id="nisn" required maxlength="10">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="text" class="form-control" name="nik" id="nik">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="tmp_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="tmp_lahir" id="tmp_lahir">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control js-flatpickr" name="tgl_lahir" id="tgl_lahir">
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <div class="space-x-2">
                            <div class="form-check form-check-inline">
                              <input class="form-check-input" type="radio" id="id_kelamin1" name="id_kelamin" value="L">
                              <label class="form-check-label" for="id_kelamin1">Laki - Laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input" type="radio" id="id_kelamin2" name="id_kelamin" value="P">
                              <label class="form-check-label" for="id_kelamin2">Perempuan</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="no_hp" class="form-label">No Hp <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="no_hp" id="no_hp">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" id="email">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="mb-4">
                                <label for="anak_ke" class="form-label">Anak Ke</label>
                                <input type="number" class="form-control" name="anak_ke" id="anak_ke">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-4">
                                <label for="anak_dari" class="form-label">Dari</label>
                                <input type="number" class="form-control" name="anak_dari" id="anak_dari">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="id_agama" class="form-label">Agama <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_agama" id="agama">
                                    <option value="">Pilih Agama</option>
                                    @foreach ($dataAgama as $row)
                                        <option value="{{ $row->kode }}">{{ $row->keterangan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Kewarganegaraan <span class="text-danger">*</span></label>
                        <div class="space-x-2">
                            <div class="form-check form-check-inline">
                              <input class="form-check-input" type="radio" id="kwn1" name="kwn" value="WNI" checked>
                              <label class="form-check-label" for="kwn1">WNI</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input" type="radio" id="kwn2" name="kwn" value="WNA">
                              <label class="form-check-label" for="kwn2">WNA</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="id_stt_nikah" class="form-label">Status Pribadi <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_stt_nikah" id="id_stt_nikah">
                                    <option value="">Pilih Status Pribadi</option>
                                    @foreach ($dataStatusNikah as $row)
                                        <option value="{{ $row->id_stt_nikah }}">{{ $row->keterangan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-4">
                                <label for="olahraga" class="form-label">Olahraga</label>
                                <input type="text" class="form-control" name="olahraga" id="olahraga">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-4">
                                <label for="olahraga_stt" class="form-label">Status</label>
                                <select class="form-select" name="olahraga_stt" id="olahraga_stt">
                                    <option value="">Pilih Status</option>
                                    <option value="A">Aktif</option>
                                    <option value="B">Cukup</option>
                                    <option value="C">Kurang</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-4">
                                <label for="kesenian" class="form-label">Kesenian</label>
                                <input type="text" class="form-control" name="kesenian" id="kesenian">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-4">
                                <label for="kesenian_stt" class="form-label">Status</label>
                                <select class="form-select" name="kesenian_stt" id="kesenian_stt">
                                    <option value="">Pilih Status</option>
                                    <option value="A">Aktif</option>
                                    <option value="B">Cukup</option>
                                    <option value="C">Kurang</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="id_biaya_studi" class="form-label">Biaya Studi <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_biaya_studi" id="id_biaya_studi">
                                    @foreach ($dataBiayaStudi as $row)
                                        <option value="{{ $row->id_mhs_biaya_studi }}">{{ $row->keterangan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Kartu Perlindungan Sosial</label>
                        <div class="space-x-2">
                            <div class="form-check form-switch form-check-inline">
                                <input class="form-check-input" type="checkbox" value="1" id="a_terima_kps" name="a_terima_kps">
                                <label class="form-check-label" for="a_terima_kps">Ya</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="no_kps" class="form-label">Nomor KPS</label>
                                <input type="text" class="form-control" name="no_kps" id="no_kps">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="jln" class="form-label">Jalan</label>
                                <input type="text" class="form-control" name="jln" id="jln">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="mb-4">
                                <label for="rt" class="form-label">RT</label>
                                <input type="number" class="form-control" name="rt" id="rt">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-4">
                                <label for="rw" class="form-label">RW</label>
                                <input type="number" class="form-control" name="rw" id="rw">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="nm_dsn" class="form-label">Nama Dusun</label>
                                <input type="text" class="form-control" name="nm_dsn" id="nm_dsn">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="ds_kel" class="form-label">Desa / Kelurahan</label>
                                <input type="text" class="form-control" name="ds_kel" id="ds_kel">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="alamat_kota" class="form-label">Kota</label>
                                <input type="text" class="form-control" name="alamat_kota" id="alamat_kota">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="alamat_id_provinsi" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_wilayah" id="id_wilayah">
                                    <option value="">Pilih Kecamatan</option>
                                    @foreach ($dataWilKab as $row)
                                        <optgroup label="{{ $row->nm_wil }}">
                                            @foreach ($row->kecamatans as $rowKec)
                                            <option value="{{ $rowKec->id_wil }}">{{ $rowKec->nm_wil }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="kode_pos" class="form-label">Kode Pos</label>
                                <input type="text" class="form-control" name="kode_pos" id="kode_pos">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="id_stt_tmp_tinggal" class="form-label">Tempat Tinggal</label>
                                <select class="form-select" name="id_stt_tmp_tinggal" id="id_stt_tmp_tinggal">
                                    <option value="">Pilih Status</option>
                                    @foreach ($dataTempatTinggal as $row)
                                        <option value="{{ $row->id_stt_tmp_tinggal }}">{{ $row->keterangan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="id_alat_transport" class="form-label">Alat Transportasi</label>
                                <select class="form-select" name="id_alat_transport" id="id_alat_transport">
                                    <option value="">Pilih Status</option>
                                    @foreach ($dataTransportasi as $row)
                                        <option value="{{ $row->kode }}">{{ $row->keterangan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="telepon_rumah" class="form-label">No Telp Rumah</label>
                                <input type="text" class="form-control" name="telepon_rumah" id="telepon_rumah">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="biaya_masuk_kuliah" class="form-label">Biaya Kuliah Masuk <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="biaya_masuk_kuliah" id="biaya_masuk_kuliah">
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <button type="submit" class="btn btn-alt-primary me-2" data-style="expand-left">
                            <i class="fa fa-save me-2"></i> Submit
                        </button>
                        <a href="{{ route('akademik.mahasiswa.index') }}" class="btn btn-light px-4">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
    @vite(['resources/js/pages/akademik/mahasiswa/create.js'])
@endsection