<x-app-modal id="mEdit" title="Edit Kegiatan" modalSize="">
    <form id="frmEdit" action="" method="POST">
        <input type="hidden" name="_token" id="_tokenEdit" value="">
        <input type="hidden" name="_method" id="_methodEdit" value="POST">
        <div class="block-content">
            <div class="mb-4">
                <label for="" class="form-label">Tahun Ajaran</label>
                <select class="form-select" name="thn_ajar" id="thn_ajar_edit">
                    <option value="">Pilih Tahun Ajaran</option>
                    @foreach ($ta as $row)
                        <option value="{{ $row->id_thn_ajaran }}">{{ $row->nm_thn_ajaran }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control" name="keterangan" id="keterangan_edit" rows="2"></textarea>
            </div>
            <div class="mb-4">
                <label for="" class="form-label d-block">Warna</label>
                <input type="color" class="form-control" name="color" id="color_edit" style="width: 50px !important; height: 40px !important;">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="start" class="form-label">Mulai</label>
                        <input type="text" class="form-control js-flatpickr" name="start" id="start_edit" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="end" class="form-label">Selesai</label>
                        <input type="text" class="form-control js-flatpickr" name="end" id="end_edit" />
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-alt-primary">Update</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        jQuery("#mEdit").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).one('focus', function(e) {
                jQuery(this).blur();
            });
            var tr = ("#" + jQuery(e.relatedTarget).data().row);
            var data = dataTable.row(tr).data();
            var urlAction = `/akademik/kalender-akademik/${data.id}`;
            jQuery("#frmEdit").attr('action', urlAction);
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("#_methodEdit").val('PUT');
            jQuery("#thn_ajar_edit").val(data.thn_ajar);
            jQuery("#keterangan_edit").val(data.keterangan);
            jQuery("#color_edit").val(data.color);
            jQuery("#start_edit").val(data.mulai);
            jQuery("#end_edit").val(data.selesai);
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
</script>
@endpush