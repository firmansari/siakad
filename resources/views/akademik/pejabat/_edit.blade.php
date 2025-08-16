<div class="modal" id="mEditPejabat" role="dialog" aria-labelledby="mAddPejabat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Edit Data</h3>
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
                            <label for="tipe_edit" class="form-label">Tipe <span class="text-danger">*</span></label>
                            <select class="form-select" name="tipe" id="tipe_edit">
                                <option value=""></option>
                                <option value="WAKET1">WAKET1</option>
                                <option value="KAPRODI">KAPRODI</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="nama_edit" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" id="nama_edit">
                        </div>
                        <div class="mb-4">
                            <label for="kd_prodi_edit" class="form-label">Program Studi</label>
                            <select class="form-select" name="kd_prodi" id="kd_prodi_edit">
                                <option value="">Pilih Prodi</option>
                                @foreach ($prodis as $row)
                                    <option value="{{ $row->kode_prodi }}">{{ $row->jenjang }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tanggal_mulai_edit" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="tanggal_mulai" id="tanggal_mulai_edit">
                                </div>
                                
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tanggal_selesai_edit" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="tanggal_selesai" id="tanggal_selesai_edit">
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

        jQuery("#mEditPejabat").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
        });

        var btnAdd = Ladda.create(document.querySelector('#frmAdd button[type="submit"]'));
        jQuery("#frmEdit").ajaxForm({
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
                            jQuery('#mEditPejabat').modal('hide');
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