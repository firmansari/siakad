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
                @foreach ($prodis as $prodi)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $prodi->id_sms }}" id="filter_prodi_{{ $prodi->id_sms }}" name="filter_prodi">
                        <label class="form-check-label" for="filter_prodi_{{ $prodi->id_sms }}">{{ $prodi->jenjang->nm_jenj_didik }} {{ $prodi->nm_lemb }}</label>
                    </div>
                @endforeach
            </div>
            <h3 class="content-heading mb-2">Jenis Mata Kuliah</h3>
            <div class="space-y-2 mb-2">
              @foreach ($jenis_mk as $jenis)
                <div class="form-check">
                    <input class="form-check-input" type="radio" value="{{ $jenis->kode }}" id="filter_jenis{{ $jenis->kode }}" name="filter_jenis">
                    <label class="form-check-label" for="filter_jenis{{ $jenis->kode }}">{{ $jenis->keterangan }}</label>
                </div>
              @endforeach
            </div>
            <h3 class="content-heading mb-2">Kelompok Mata Kuliah</h3>
            <div class="space-y-2 mb-2">
                @foreach ($kelompok_mk as $kelompok)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="{{ $kelompok->kode }}" id="filter_kel_{{ $kelompok->kode }}" name="filter_kelompok">
                        <label class="form-check-label" for="filter_kel_{{ $kelompok->kode }}">{{ $kelompok->keterangan }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        jQuery("input[name='filter_prodi'], input[name='filter_jenis'], input[name='filter_kelompok']").change(function() {
            dataTable.ajax.reload();
        });
    });
</script>   
@endpush