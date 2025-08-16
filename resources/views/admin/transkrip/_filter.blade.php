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
            <h3 class="content-heading mb-2">Program Studi</h3>
            <div class="space-y-2 mb-2">
                @foreach ($prodis as $row)
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="{{  $row->id_sms }}" id="filter_prodi_{{ $row->id_sms }}" 
                        name="filter_prodi" data-id="{{ $row->id_sms }}" >
                    <label class="form-check-label" for="filter_prodi_{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</label>
                </div>
                @endforeach
                <input type="hidden" id="filter-prodi" />
            </div>
            <h3 class="content-heading mb-2">Lokasi Kampus</h3>
            <div class="space-y-2 mb-2">
                @foreach ($list_lokasi as $row)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $row->kode }}" id="filter_lokasi_{{ $row->kode }}"  name="filter_lokasi">
                        <label class="form-check-label" for="filter_lokasi_{{ $row->kode }}">{{ $row->lokasi }}</label>
                    </div>
                @endforeach
            </div>
            <h3 class="content-heading mb-2">Angkatan</h3>
            <div class="space-y-2 mb-2">
                @foreach ($angkatan as $row)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $row->thn_angkatan }}" id="filter_angkatan_{{ $row->thn_angkatan }}" 
                            name="filter_angkatan">
                        <label class="form-check-label" for="filter_angkatan_{{ $row->thn_angkatan }}">{{ $row->thn_angkatan }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>