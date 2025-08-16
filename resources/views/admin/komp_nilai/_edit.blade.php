<div class="modal" id="mEdit" tabindex="-1" role="dialog" aria-labelledby="mEdit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Edit Komponen Penilaian</h3>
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
                            <label for="id_sms" class="form-label">Program Studi</label>
                            <select class="form-select" name="id_sms" id="id_sms_edit">
                                <option value="">Pilih Program Studi</option>
                                @foreach ($prodis as $row)
                                    <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="" class="form-label">Tahun Angkatan</label>
                            <select class="form-select" name="tahun" id="tahun_edit">
                                <option value="">Pilih Tahun</option>
                                @foreach ($tahun_ajaran as $row)
                                    <option value="{{ $row->id_thn_ajaran }}">{{ $row->nm_thn_ajaran }}</option>
                                @endforeach
                            </select>
                        </div>
                        @foreach ($bobots as $row)
                            <div class="mb-4">
                                <label for="bobot_{{ $row->kode }}_edit" class="form-label">{{ $row->unsur }}</label>
                                <input type="text" class="js-rangeslider" id="bobot_{{ $row->kode }}_edit" name="bobot[]" value="0" data-min="0" data-max="100">
                                <input type="hidden" name="kode[]" id="kode_{{ $row->kode }}_edit" value="{{ $row->kode }}">
                            </div>
                        @endforeach
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-alt-primary">Simpan</button>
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
        console.log(data);
        currentTarget = jQuery("#mEdit");
        jQuery("#frmEdit").attr('action', `/admin/data-master/komponen-nilai/${data.id}`);
        jQuery("#_tokenEdit").val(GICILAB.csrfToken);
        jQuery("#_methodEdit").val('PUT');

        jQuery('#id_sms_edit').val(data.id_sms);
        jQuery('#tahun_edit').val(data.tahun);

        var dataBobotA = jQuery('#bobot_A_edit').data('ionRangeSlider');
        var dataBobotB = jQuery('#bobot_B_edit').data('ionRangeSlider');
        var dataBobotC = jQuery('#bobot_C_edit').data('ionRangeSlider');
        var dataBobotD = jQuery('#bobot_D_edit').data('ionRangeSlider');
        var dataBobotE = jQuery('#bobot_E_edit').data('ionRangeSlider');

        jQuery("#kode_A_edit").val('A');
        jQuery("#kode_B_edit").val('B');
        jQuery("#kode_C_edit").val('C');
        jQuery("#kode_D_edit").val('D');
        jQuery("#kode_E_edit").val('E');

        dataBobotA.update({ from: data.bobot_A.nilai });
        dataBobotB.update({ from: data.bobot_B.nilai });
        dataBobotC.update({ from: data.bobot_C.nilai });
        dataBobotD.update({ from: data.bobot_D.nilai });
        dataBobotE.update({ from: data.bobot_E.nilai });

        jQuery("#mEdit").modal('show', e);
    }
</script>
@endpush