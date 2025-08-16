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
                        <input class="form-check-input" type="radio" value="{{ $row->id_sms }}" id="filter_prodi_{{ $row->id_sms }}" name="filter_prodi" onchange="addFilter(this)" data-id="{{ $row->id_thn_ajaran }}" data-type="agama" data-name="{{ $row->keterangan }}">
                        <label class="form-check-label" for="filter_prodi_{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</label>
                    </div>
                @endforeach
                <input type="hidden" id="filter-tahun" />
            </div>
            <h3 class="content-heading mb-2">Jenis Kelamin</h3>
            <div class="space-y-2 mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="L" id="filter_jk_l" name="filter_jk" onchange="addFilter(this)" data-id="L" data-type="jk" data-name="Laki - Laki">
                    <label class="form-check-label" for="filter_jk_l">Laki - Laki</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="P" id="filter_jk_p" name="filter_jk" onchange="addFilter(this)" data-id="P" data-type="jk" data-name="Perempuan">
                    <label class="form-check-label" for="filter_jk_p">Perempuan</label>
                </div>
                <input type="hidden" id="filter-jk" />
            </div>
            <h3 class="content-heading mb-2">Tahun Ajaran</h3>
            <div class="space-y-2 mb-2">
                @foreach ($tahun_ajaran as $row)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $row->id_thn_ajaran }}" id="filter_tahun_{{ $row->id_thn_ajaran }}" name="filter_tahun" onchange="addFilter(this)" data-id="{{ $row->id_thn_ajaran }}" data-type="agama" data-name="{{ $row->keterangan }}">
                        <label class="form-check-label" for="filter_tahun_{{ $row->id_thn_ajaran }}">{{ $row->nm_thn_ajaran }} ({{ $row->id_thn_ajaran }})</label>
                    </div>
                @endforeach
                <input type="hidden" id="filter-tahun" />
            </div>
        </div>
    </div>
</div>