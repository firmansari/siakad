<div class="modal" id="mEdit" tabindex="-1" role="dialog" aria-labelledby="mEdit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Edit Skala Penilaian</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmEdit" action="" method="POST">
                    <input type="hidden" name="_token" id="_tokenEdit" value="">
                    <input type="hidden" name="_method" id="_methodEdit" value="POST">
                    <div class="block-content">
                        <div class="mb-4">
                            <label for="id_sms_edit" class="form-label">Program Studi</label>
                            <select class="form-select" name="id_sms" id="id_sms_edit">
                                <option value="">Pilih Program Studi</option>
                                @foreach ($prodis as $row)
                                    <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="nilai_huruf_edit" class="form-label">Nilai Huruf</label>
                                    <input type="text" class="form-control" name="nilai_huruf" id="nilai_huruf_edit">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="nilai_indeks_edit" class="form-label">Nilai Indeks</label>
                                    <input type="text" class="form-control" name="nilai_indeks" id="nilai_indeks_edit">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="bobot_nilai_min_edit" class="form-label">Bobot Nilai Minimum</label>
                                    <input type="text" class="form-control" name="bobot_nilai_min" id="bobot_nilai_min_edit">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="bobot_nilai_maks_edit" class="form-label">Bobot Nilai Maksimum</label>
                                    <input type="text" class="form-control" name="bobot_nilai_maks" id="bobot_nilai_maks_edit">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_mulai_efektif_edit" class="form-label">Tanggal Mulai Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_mulai_efektif" id="tgl_mulai_efektif_edit">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_akhir_efektif_edit" class="form-label">Tanggal Selesai Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_akhir_efektif" id="tgl_akhir_efektif_edit">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="submit" class="btn btn-alt-primary">Update</button>
                        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        jQuery("#mEdit").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
            let currentTarget = e.currentTarget;
            let tr = ("#" + jQuery(e.relatedTarget).data().row);
            let data = dataTable.row(tr).data();

            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("input[name='_method']", currentTarget).val('PUT');

            console.log(data);
        });

        var btnEdit = Ladda.create(document.querySelector('#frmEdit button[type="submit"]'));
        jQuery("#frmEdit").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnEdit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTable.ajax.reload();
                            jQuery('#mEdit').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnEdit.stop();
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

    var editAction = function(e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTable.row(tr).data();
        currentTarget = jQuery("#mEdit");
        jQuery("#frmEdit").attr('action', `/admin/data-master/skala-nilai/${data.id}`);
        jQuery("#_tokenEdit").val(GICILAB.csrfToken);
        jQuery("#_methodEdit").val('PUT');

        jQuery('#id_sms_edit').val(data.id_sms);
        jQuery('#nilai_huruf_edit').val(data.nilai_huruf);
        jQuery('#nilai_indeks_edit').val(data.nilai_indeks);
        jQuery('#bobot_nilai_min_edit').val(data.bobot_nilai_min);
        jQuery('#bobot_nilai_maks_edit').val(data.bobot_nilai_maks);
        jQuery('#tgl_mulai_efektif_edit').val(data.tgl_mulai_efektif);
        jQuery('#tgl_akhir_efektif_edit').val(data.tgl_akhir_efektif);

        jQuery("#mEdit").modal('show', e);
    }
</script>
@endpush