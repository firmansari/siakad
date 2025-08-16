<div class="bg-primary">
    <div class="content-header">
        <div class="fs-lg fw-light text-white">
            <i class="fa fa-filter me-1"></i> Filter Data
        </div>
        <a class="ms-auto text-white" href="javascript:void(0)" data-toggle="layout" data-action="side_overlay_close">
            <i class="fa fa-times-circle"></i>
        </a>
    </div>
</div>
<div class="content-side">
    <div class="block">
        <div class="block-content py-1 px-1">
            <h3 class="content-heading mb-2">Lokasi Kampus</h3>
            <div class="space-y-2 mb-2">
                @foreach ($list_lokasi as $lokasi)
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="{{ $lokasi->kode }}" id="filter_lokasi_{{ $lokasi->kode }}" name="filter_lokasi">
                    <label class="form-check-label" for="filter_lokasi_{{ $lokasi->kode }}">{{ $lokasi->lokasi }}</label>
                </div>
                @endforeach
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="" id="filter_lokasi_all" name="filter_lokasi" checked>
                    <label class="form-check-label" for="filter_lokasi_all">All</label>
                </div>
            </div>
            <h3 class="content-heading mb-2">Program Studi</h3>
            <div class="space-y-2 mb-2">
                @foreach ($prodis as $prodi)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $prodi->id_sms }}" id="filter_prodi_{{ $prodi->id_sms }}" name="filter_prodi">
                        <label class="form-check-label" for="filter_prodi_{{ $prodi->id_sms }}">{{ $prodi->jenjang }} {{ $prodi->nm_lemb }}</label>
                    </div>
                @endforeach
            </div>
            <h3 class="content-heading mb-2">Angkatan</h3>
            <div class="space-y-2 mb-2">
                @foreach ($angkatan as $row)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $row->thn_angkatan }}" id="filter_angkatan_{{ $row->thn_angkatan }}" name="filter_angkatan">
                        <label class="form-check-label" for="filter_angkatan_{{ $row->thn_angkatan }}">{{ $row->thn_angkatan }}</label>
                    </div>
                @endforeach
            </div>
            <h3 class="content-heading mb-2">Status Mahasiswa</h3>
            <div class="space-y-2 mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="-1" id="filter_status_0" name="filter_status">
                    <label class="form-check-label" for="filter_status_0">Aktif</label>
                </div>
                @foreach ($list_status as $row)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $row->id_jns_keluar }}" id="filter_status_{{ $row->id_jns_keluar }}" name="filter_status">
                        <label class="form-check-label" for="filter_status_{{ $row->id_jns_keluar }}">{{ $row->ket_keluar }}</label>
                    </div>
                @endforeach
            </div>
            <h3 class="content-heading mb-2">Jenis Kelamin</h3>
            <div class="space-y-2 mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="L" id="filter_jk_l" name="filter_jk">
                    <label class="form-check-label" for="filter_jk_l">Laki - Laki</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="P" id="filter_jk_p" name="filter_jk">
                    <label class="form-check-label" for="filter_jk_p">Perempuan</label>
                </div>
            </div>
            <h3 class="content-heading mb-2">Agama</h3>
            <div class="space-y-2 mb-2">
                @foreach ($list_agama as $row)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $row->kode }}" id="filter_agama_{{ $row->kode }}" name="filter_agama">
                        <label class="form-check-label" for="filter_agama_{{ $row->kode }}">{{ $row->keterangan }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>