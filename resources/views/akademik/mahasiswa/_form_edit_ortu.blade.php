<form id="frmUpdateOrtu" action="{{ route('akademik.mahasiswa.updateOrangTua', $mahasiswa->nim) }}" method="POST">
    @csrf
    <div class="mb-4">
        <label for="nm_ayah" class="form-label">Nama Ayah</label>
        <input type="text" class="form-control" name="nm_ayah" id="nm_ayah" value="{{ $mahasiswa->nm_ayah }}">
    </div>
    <div class="mb-4">
        <label for="tgl_lahir_ayah" class="form-label">Tanggal Lahir Ayah</label>
        <input type="text" class="form-control" name="tgl_lahir_ayah" id="tgl_lahir_ayah" value="{{ $mahasiswa->tgl_lahir_ayah_formatted }}">
    </div>
    <div class="mb-4">
        <label for="id_jenjang_pendidikan_ayah" class="form-label">Jenjang Pendidikan Ayah</label>
        <select class="form-select" name="id_jenjang_pendidikan_ayah" id="id_jenjang_pendidikan_ayah">
            <option value="0">Pilih Jenjang Pendidikan</option>
            @foreach ($dataPendidikan as $row)
                <option value="{{ $row->id }}" {{ $row->id == $mahasiswa->id_jenjang_pendidikan_ayah ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="id_pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
        <input type="text" class="form-control" name="id_pekerjaan_ayah" id="id_pekerjaan_ayah" value="{{ $mahasiswa->id_pekerjaan_ayah }}">
    </div>
    <div class="mb-4">
        <label for="id_penghasilan_ayah" class="form-label">Penghasilan Ayah</label>
        <input type="text" class="form-control" name="id_penghasilan_ayah" id="id_penghasilan_ayah" value="{{ $mahasiswa->id_penghasilan_ayah }}">
    </div>
    <div class="mb-4">
        <label for="nm_ibu_kandung" class="form-label">Nama Ibu Kandung</label>
        <input type="text" class="form-control" name="nm_ibu_kandung" id="nm_ibu_kandung" value="{{ $mahasiswa->nm_ibu_kandung }}">
    </div>
    <div class="mb-4">
        <label for="tgl_lahir_ibu" class="form-label">Tanggal Lahir Ibu</label>
        <input type="text" class="form-control" name="tgl_lahir_ibu" id="tgl_lahir_ibu" value="{{ $mahasiswa->tgl_lahir_ibu_formatted }}">
    </div>
    <div class="mb-4">
        <label for="id_jenjang_pendidikan_ibu" class="form-label">Jenjang Pendidikan Ibu</label>
        <select class="form-select" name="id_jenjang_pendidikan_ibu" id="id_jenjang_pendidikan_ibu">
            <option value="0">Pilih Jenjang Pendidikan</option>
            @foreach ($dataPendidikan as $row)
                <option value="{{ $row->id }}" {{ $row->id == $mahasiswa->id_jenjang_pendidikan_ibu ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="id_pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
        <input type="text" class="form-control" name="id_pekerjaan_ibu" id="id_pekerjaan_ibu" value="{{ $mahasiswa->id_pekerjaan_ibu }}">
    </div>
    <div class="mb-4">
        <label for="id_penghasilan_ibu" class="form-label">Penghasilan Ibu</label>
        <input type="text" class="form-control" name="id_penghasilan_ibu" id="id_penghasilan_ibu" value="{{ $mahasiswa->id_penghasilan_ibu }}">
    </div>
    <div class="mb-4">
        <label for="nm_wali" class="form-label">Nama Wali</label>
        <input type="text" class="form-control" name="nm_wali" id="nm_wali" value="{{ $mahasiswa->nm_wali }}">
    </div>
    <div class="mb-4">
        <label for="tgl_lahir_wali" class="form-label">Tanggal Lahir Wali</label>
        <input type="text" class="form-control" name="tgl_lahir_wali" id="tgl_lahir_wali" value="{{ $mahasiswa->tgl_lahir_wali_formatted }}">
    </div>
    <div class="mb-4">
        <label for="id_jenjang_pendidikan_wali" class="form-label">Jenjang Pendidikan Wali</label>
        <select class="form-select" name="id_jenjang_pendidikan_wali" id="id_jenjang_pendidikan_wali">
            <option value="0">Pilih Jenjang Pendidikan</option>
            @foreach ($dataPendidikan as $row)
                <option value="{{ $row->id }}" {{ $row->id == $mahasiswa->id_jenjang_pendidikan_wali ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="id_pekerjaan_wali" class="form-label">Pekerjaan Wali</label>
        <input type="text" class="form-control" name="id_pekerjaan_wali" id="id_pekerjaan_wali" value="{{ $mahasiswa->id_pekerjaan_wali }}">
    </div>
    <div class="mb-4">
        <label for="id_penghasilan_wali" class="form-label">Penghasilan Wali</label>
        <input type="text" class="form-control" name="id_penghasilan_wali" id="id_penghasilan_wali" value="{{ $mahasiswa->id_penghasilan_wali }}">
    </div>
    @can('data.mhs.update')
    <div class="mb-4">
        <button type="submit" class="btn btn-primary" data-style="expand-left">
            <i class="fa fa-save me-2"></i> Update
        </button>
    </div>
    @endcan
</form>

@push('js_after')
@vite(['resources/js/pages/akademik/mahasiswa/form_edit_ortu.js'])
@endpush