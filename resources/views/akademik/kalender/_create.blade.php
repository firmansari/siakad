<x-app-modal id="mAdd" title="Tambahkan Kegiatan" modalSize="">
    <form id="frmAdd" action="" method="POST">
        <input type="hidden" name="_token" id="_token" value="">
        <input type="hidden" name="_method" id="_method" value="POST">
        <div class="block-content">
            <div class="mb-4">
                <label for="" class="form-label">Tahun Ajaran</label>
                <select class="form-select" name="thn_ajar" id="thn_ajar">
                    <option value="">Pilih Tahun Ajaran</option>
                    @foreach ($ta as $row)
                        <option value="{{ $row->id_thn_ajaran }}">{{ $row->nm_thn_ajaran }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control" name="keterangan" id="ketrangan" rows="2"></textarea>
            </div>
            <div class="mb-4">
                <label for="" class="form-label d-block">Warna</label>
                <input type="color" class="form-control" name="color" id="color" style="width: 50px !important; height: 40px !important;">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="start" class="form-label">Mulai</label>
                        <input type="text" class="form-control js-flatpickr" name="start" id="start" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="end" class="form-label">Selesai</label>
                        <input type="text" class="form-control js-flatpickr" name="end" id="end" />
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-alt-primary">Submit</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        jQuery("#mAdd").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery("#_token").val(GICILAB.csrfToken);
        });

        var btnAdd = Ladda.create(document.querySelector('#frmAdd button[type="submit"]'));
        jQuery("#frmAdd").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnAdd.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTable.ajax.reload();
                            jQuery('#mAdd').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnAdd.stop();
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