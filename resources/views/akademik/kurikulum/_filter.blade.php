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
      </div>
  </div>
</div>