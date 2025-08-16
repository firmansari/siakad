<x-app-modal id="mChangePass" title="Ubah Password">
    <form id="frmChangePass" action="{{ route('changePassword') }}" method="POST">
        @csrf
        <div class="block-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control" name="new_password" id="new_password" autocomplete="new-password">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Ulangi Password Baru</label>
                        <input type="password" class="form-control" name="confirm_new_password" id="confirm_new_password" autocomplete="new-password">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="current_password" id="current_password" autocomplete="current-password">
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
<script>
    jQuery(function() {
        jQuery("#mChangePass").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val();
        });

        var btnSubmitChangePass = Ladda.create(document.querySelector('#frmChangePass button[type="submit"]'));
        jQuery("#frmChangePass").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnSubmitChangePass.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            jQuery('#mChangePass').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnSubmitChangePass.stop();
            },
            error: function (err) {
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