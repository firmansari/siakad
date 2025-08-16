<div class="modal" id="mUpload" tabindex="-1" role="dialog" aria-labelledby="mMhsLulusAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Upload Mahasiswa Lulus</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmUpload" action="{{ route('akademik.mahasiswaLulus.updateFromExcel') }}" method="POST">
                    <input type="hidden" name="_token" id="_tokenUpload" value="">
                    <input type="hidden" name="_method" id="_methodUpload" value="POST">
                    <div class="block-content">
                        <div class="alert alert-info" role="alert">
                            Sebelum upload menggunakan file excel, silahkan download template terlebih dahulu 
                            <a href="{{ route('akademik.mahasiswaLulus.template') }}" class="btn btn-sm btn-outline-secondary">disini</a>
                        </div>
                        <div class="mb-4">
                            <label for="file" class="form-label">File Excel</label>
                            <input type="file" class="form-control" name="file" id="file">
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="submit" class="btn btn-alt-primary">Submit</button>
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
        Dashmix.helpersOnLoad('js-flatpickr');

        jQuery("#mUpload").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery("#_tokenUpload").val(GICILAB.csrfToken);
        });

        var btnAdd = Ladda.create(document.querySelector('#frmUpload button[type="submit"]'));
        jQuery("#frmUpload").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnAdd.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            window.dataTable.ajax.reload();
                            jQuery('#mUpload').modal('hide');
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