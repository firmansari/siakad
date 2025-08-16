<x-app-modal id="mUpload" title="Upload Excel">
    <form id="frmUpload" action="" method="POST">
        <input type="hidden" name="_token" id="_tokenEditExcel" value="">
        <input type="hidden" name="_method" id="_methodEditExcel" value="POST">
        <div class="block-content">
            <div class="alert alert-info" role="alert">
                Silahkan download template excel <a href="{{ route('akademik.aktivitas.mhs.template') }}">disini</a>
              </div>
              <div class="mb-4">
                <label for="file" class="form-label">File</label>
                <input type="file" class="form-control" name="file" id="file">
              </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-alt-primary">Submit</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
    <script>
        jQuery(function() {
            jQuery("#mUpload").on('hidden.bs.modal', function (e) {
                jQuery(e.currentTarget).find("input[type=text],input[type=file]").val('');
            }).on('shown.bs.modal', function (e) {
                jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
                let currentTarget = e.currentTarget;
                var urlAction = `/akademik/aktivitas-mhs/upload-excel`;
                jQuery("#frmUpload").attr('action', urlAction);
                jQuery("#_tokenEditExcel").val(GICILAB.csrfToken);
                jQuery("#_methodEditExcel").val('POST');
            });


            var btnUploadExcel = Ladda.create(document.querySelector('#frmUpload button[type="submit"]'));
            jQuery("#frmUpload").ajaxForm({
                beforeSubmit: function (arr, $form, options) {},
                beforeSend: function () {
                    btnUploadExcel.start();
                },
                dataType: 'json',
                success: function (e) {
                    if (e.meta.status == 'success') {
                        Swal.fire('Berhasil!', e.meta.message, 'success')
                            .then(function() {
                                dataTable.ajax.reload();
                                jQuery('#mUpload').modal('hide');
                            });
                    } else {
                        Swal.fire('Error!', e.meta.message, 'error');
                    }
                },
                complete: function (e) {
                    btnUploadExcel.stop();
                },
                error: function (err) {
                    btnUploadExcel.stop();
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
                        Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                    }
                }
            });
        });
    </script>
@endpush