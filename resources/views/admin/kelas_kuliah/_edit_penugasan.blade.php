<x-app-modal id="mEditPenugasan" title="Edit Aktivitas Mengajar Dosen">
    <form id="frmEditPenugasan" action="{{ route('admin.kelasKuliah.update.pengajaran', $item->id_kls) }}" method="POST">
        <input type="hidden" name="_token" id="_tokenPenugasan" value="">
        <input type="hidden" name="_method" id="_methodPenugasan" value="POST">
        <div class="block-content">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label d-block">NIDN</label>
                        <span class="cap_nidn">-</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label d-block">Nama Dosen</label>
                        <span class="cap_nama">-</span>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label for="jml_tm_renc" class="form-label">Rencana</label>
                <input type="number" class="form-control" name="jml_tm_renc" id="jml_tm_renc" />
            </div>
            <div class="mb-4">
                <label for="jml_tm_real" class="form-label">Realisasi</label>
                <input type="number" class="form-control" name="jml_tm_real" id="jml_tm_real" />
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-alt-primary">Update</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        jQuery("#mEditPenugasan").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
            let currentTarget = e.currentTarget;
            let tr = ("#" + jQuery(e.relatedTarget).data().row);
            let data = dataTableDosen.row(tr).data();
            
            jQuery("#_tokenPenugasan").val(GICILAB.csrfToken);
            jQuery("#frmEditPenugasan").attr('action',`/admin/akademik/kelas-kuliah/${data.id}/update-pengajaran`);
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("input[name='_method']", currentTarget).val('PUT');
        });

        var btnEditPenugasan = Ladda.create(document.querySelector('#frmEditPenugasan button[type="submit"]'));
        jQuery("#frmEditPenugasan").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnEditPenugasan.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTableDosen.ajax.reload();
                            jQuery('#mEditPenugasan').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnEditPenugasan.stop();
            },
            error: function (err) {
                console.log(err);
                if (err.status == 422) {
                    let msg = '';
                    jQuery.each(err.responseJSON.errors, function (i, error) {
                        msg += `${error[0]} <br/>`;
                    });

                    if (msg == '') {
                        Swal.fire('Error!', 'Trouble Connection.', 'error');
                    } else {
                        Swal.fire('Error!', msg, 'error');
                    }
                } else {
                    Swal.fire('Error!', err.responseJSON.message, 'error');
                }
            }
        });
    });

    var editPenugasan = (e) => {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableDosen.row(tr).data();

        currentTarget = jQuery("#mEditPenugasan");
        currentTarget.find('.cap_nidn').html(data.nidn);
        currentTarget.find('.cap_nama').html(data.nm_sdm);
        jQuery("input[name='jml_tm_renc']", currentTarget).val(data.jml_tm_renc);
        jQuery("input[name='jml_tm_real']", currentTarget).val(data.jml_tm_real);

        jQuery("#mEditPenugasan").modal('show', e);
    }
</script>
@endpush