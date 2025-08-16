<x-app-modal id="mEditTransfer" title="Edit Nilai Transfer" modalSize="modal-xl">
    <form id="frmEditTransfer" action="" method="post">
        <input type="hidden" name="_token" id="_tokenEditTransfer" value="">
        <input type="hidden" name="_method" id="_methodEditTransfer" value="POST">
        <div class="block-content">
            <div class="row">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="kode_mk_asal_edit" class="form-label">Kode MK Asal <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="kode_mk_asal" id="kode_mk_asal_edit" required>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-4">
                                <label for="nm_mk_asal_edit" class="form-label">Mata Kuliah Asal <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nm_mk_asal" id="nm_mk_asal_edit" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="sks_asal_edit" class="form-label">SKS Asal <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="sks_asal" id="sks_asal_edit" required min="1">
                    </div>
                    <div class="mb-4">
                        <label for="nilai_huruf_asal_edit" class="form-label">Nilai Huruf Asal <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nilai_huruf_asal" id="nilai_huruf_asal_edit" required>
                    </div>
                </div>
                <div class="col-md-6 border-start">
                    <div class="mb-4">
                        <label for="id_mk" class="form-label">Mata Kuliah Diakui <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_mk" id="id_mk_edit" required>
                            <option value="">Pilih Mata Kuliah</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="nilai_huruf_diakui_edit" class="form-label">Nilai Huruf Diakui <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nilai_huruf_diakui" id="nilai_huruf_diakui_edit" required>
                    </div>
                    <div class="mb-4">
                        <label for="nilai_angka_diakui_edit" class="form-label">Nilai Angka Diakui <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="nilai_angka_diakui" id="nilai_angka_diakui_edit" required>
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content block-content-full bg-body text-end">
            <button type="submit" class="btn btn-alt-primary btn-lg">Update</button>
            <button type="button" class="btn btn-alt-secondary btn-lg" data-bs-dismiss="modal">Batal</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script>
    jQuery(function() {
        jQuery("#mEditTransfer").on('hidden.bs.modal', function(e) {
            jQuery(e.currentTarget).find("input").val('');
        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).on('focus', function(e) {
                jQuery(this).blur();
            });
            
            let currentTarget = e.currentTarget;
            var tr = ("#" + jQuery(e.relatedTarget).data().row);
            var data = dataTableTransfer.row(tr).data();
            var urlAction = `/akademik/nilai-transfer/${data.id_ekuivalensi}`;
            jQuery("#frmEditTransfer").attr('action', urlAction);
            jQuery("#_tokenEditTransfer").val(GICILAB.csrfToken);
            jQuery("#_methodEditTransfer").val('PUT');

            jQuery("#kode_mk_asal_edit").val(data.kode_mk_asal);
            jQuery("#nm_mk_asal_edit").val(data.nm_mk_asal);
            jQuery("#sks_asal_edit").val(data.sks_asal);
            jQuery("#nilai_huruf_asal_edit").val(data.nilai_huruf_asal);
            jQuery("#nilai_huruf_diakui_edit").val(data.nilai_huruf_diakui);
            jQuery("#nilai_angka_diakui_edit").val(data.nilai_angka_diakui);
            jQuery("#id_mk_edit").val(data.matkul.id_mk).trigger('change');
            var optMatkulEdit = new Option(`${data.matkul.nm_mk} - ${data.matkul.kode_mk}`, data.matkul.id_mk, true, true);
            jQuery("#id_mk_edit").append(optMatkulEdit);

            console.log(data);
        });

        jQuery("#id_mk_edit").select2({
            dropdownParent: jQuery("#mEditTransfer"),
            width: '100%',
            allowClear: true,
            placeholder: 'Pilih Mata Kuliah',
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataMatkul') }}",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: jQuery.map(data, function (item) {
                            return {
                                text: `${item.nm_mk} - ${item.kode_mk}`,
                                id: item.id_mk,
                                html: `<div class="media py-2">
                                    <div class="media-body">
                                        <div class="fw-600">${item.nm_mk}</div>
                                        <span class="badge bg-secondary">${item.kode_mk}</span>    
                                        <span class="badge bg-secondary">${item.nm_kurikulum_sp}</span>
                                    </div>
                                </div>`
                            }
                        })
                    }
                },
                data: function (params) {
                    return {
                        search: params.term,
                    }
                }
            },
            templateResult: function (data) {
                return data.html;
            },
            escapeMarkup: function(m) {
                return m;
            }
        });

        var btnUpdateTransfer = Ladda.create(document.querySelector('#frmEditTransfer button[type="submit"]'));
        jQuery("#frmEditTransfer").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnUpdateTransfer.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTableTransfer.ajax.reload();
                            jQuery('#mEditTransfer').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnUpdateTransfer.stop();
            },
            error: function (err) {
                btnUpdateTransfer.stop();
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
                    if (err.responseJSON.hasOwnProperty('meta')) {
                        Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                    } else {
                        Swal.fire('Error!', err.responseJSON.message, 'error');
                    }
                }
            }
        });
    });

    var editTransfer = function (e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableTransfer.row(tr).data();
        currentTarget = jQuery("#mEditTransfer");

        jQuery("#mEditTransfer").modal('show', e);
    }
</script>
@endpush