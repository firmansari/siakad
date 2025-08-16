<form id="frmUpdateSekolah" action="{{ route('akademik.mahasiswa.updateSekolah', $mahasiswa->nim) }}" method="POST">
    @csrf
    <div class="mb-4">
        <label for="slta_nama" class="form-label">Nama Sekolah</label>
        <input type="text" class="form-control" name="slta_nama" id="slta_nama" value="{{ $mahasiswa->slta_nama }}">
    </div>
    <div class="mb-4">
        <label for="slta_alamat" class="form-label">Alamat</label>
        <textarea class="form-control" name="slta_alamat" id="slta_alamat">{{ $mahasiswa->slta_alamat }}</textarea>
    </div>
    <div class="mb-4">
        <label for="slta_jenis" class="form-label">Jenis</label>
        <select class="form-select" name="slta_jenis" id="slta_jenis">
            @foreach ($dataSlta as $row)
                <option value="{{ $row->id_jenjang_slta }}" {{ $mahasiswa->slta_jenis == $row->id_jenjang_slta ? 'selected' : '' }}>{{ $row->keterangan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="slta_jurusan" class="form-label">Jurusan</label>
        <input type="text" class="form-control" name="slta_jurusan" id="slta_jurusan" value="{{ $mahasiswa->slta_jurusan }}">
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
@vite(['resources/js/pages/akademik/mahasiswa/form_edit_sekolah.js'])
@endpush