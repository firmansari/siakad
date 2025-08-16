<div class="modal" id="mHistoryInfo" tabindex="-1" role="dialog" aria-labelledby="mHistoryInfo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="block block-rounded block-themed block-transparent mb-0">
          <div class="block-header bg-primary-dark">
            <h3 class="block-title">History Pendidikan</h3>
            <div class="block-options">
              <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                <i class="fa fa-fw fa-times"></i>
              </button>
            </div>
          </div>
          <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-borderless table-sm w-100">
                        <tr><th width="150">NIM</th><td>: <span class="cap_nim">-</span></td></tr>
                        <tr><th>Jenis Pendaftaran</th><td>: <span class="cap_jenis">-</span></td></tr>
                        <tr><th>Jalur Pendaftaran</th><td>: <span class="cap_jalur">-</span></td></tr>
                        <tr><th>Tanggal Masuk</th><td>: <span class="cap_tgl_masuk">-</span></td></tr>
                        <tr><th>Pembiayan Awal</th><td>: <span class="cap_pembiayaan_awal">Mandiri</span></td></tr>
                        <tr><th>Perguruan Tinggi</th><td>: <span class="cap_pt">Sekolah Tinggi Ilmu Ekonomi Gici</span></td></tr>
                        <tr><th>Program Studi</th><td>: <span class="cap_prodi">-</span></td></tr>
                        <tr><th class="text-nowrap">Periode Pendaftaran</th><td>: <span class="cap_periode">-</span></td></tr>
                    </table>
                </div>
          </div>
          <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    var showFormEditHistory = false;
    jQuery(function() {
        jQuery("#mHistoryInfo").on('hidden.bs.modal', function (e) {
            jQuery('.modal_label').html("-");
            if (showFormEditHistory) {
                editHistory(e.currentTarget);
            }
            showFormEditHistory = false;
        }).on('shown.bs.modal', function (e) {
            var tr = ("#" + jQuery(e.relatedTarget).data().row);
            var data = dataTableHistory.row(tr).data();
        });
    });

    var infoHistory = (e) => {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableHistory.row(tr).data();

        var currentTarget = jQuery("#mHistoryInfo");
        currentTarget.data("row", jQuery(e).data().row);
        currentTarget.find('.cap_nim').html(data.nim);
        currentTarget.find('.cap_jenis').html(data.nm_jns_daftar);
        currentTarget.find('.cap_jalur').html(data.nm_jalur_masuk);
        currentTarget.find('.cap_tgl_masuk').html(data.tgl_masuk_sp);
        currentTarget.find('.cap_prodi').html(data.nm_prodi);
        currentTarget.find('.cap_periode').html(data.nm_smt);

        currentTarget.modal('show', e);
    }
</script>
@endpush