<x-app-modal id="mExcel" title="Upload Excel">
    <form id="frmUpload" action="" method="POST">
        <input type="hidden" name="_token" id="_tokenEditExcel" value="">
        <input type="hidden" name="_method" id="_methodEditExcel" value="POST">
        <div class="block-content">
            <div class="alert alert-success" role="alert">
                Silahkan download template excel <a href="{{ route('akademik.nilai.downloadExcel', $item->id_kls) }}">disini</a>
            </div>
            <div class="mb-4">
                <label for="file" class="form-label">File Excel</label>
                <input type="file" class="form-control" name="file" id="file">
            </div>
            @foreach ($bobot as $rowBobot)
                <input type="hidden" name="komponens[]" value="{{ $rowBobot->kode }}">
                <input type="hidden" name="bobot[]" value="{{ $rowBobot->bobot }}">
            @endforeach
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-alt-primary">Upload</button>
        </div>
        <input type="hidden" name="id_sms" id="id_sms_upload" value="{{ $item->id_sms }}" />
        <input type="hidden" name="id_smt" id="id_smt_upload" value="{{ $item->id_smt }}" />
        <input type="hidden" name="id_mk" id="id_mk_upload" value="{{ $item->id_mk }}" />
    </form>
</x-app-modal>

@push('js_after')
    <script>
        jQuery(function() {
            jQuery("#mExcel").on('hidden.bs.modal', function (e) {
                jQuery(e.currentTarget).find("input[type=text],input[type=file]").val('');
            }).on('shown.bs.modal', function (e) {
                jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
                let currentTarget = e.currentTarget;

                var urlAction = `/akademik/nilai/{{ $item->id_kls }}/update-from-excel`;
                jQuery("#frmUpload").attr('action', urlAction);
                jQuery("#_tokenEditExcel").val(GICILAB.csrfToken);
                jQuery("#_methodEditExcel").val('PUT');

                jQuery("#id_sms_upload").val('{{ $item->id_sms }}');
                jQuery("#id_smt_upload").val('{{ $item->id_smt }}');
                jQuery("#id_mk_upload").val('{{ $item->id_mk }}');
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
                                dataTableMhs.ajax.reload();
                                jQuery('#mExcel').modal('hide');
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