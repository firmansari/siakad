<div class="modal" id="mTransferAdd" role="dialog" aria-labelledby="mTransferAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah Nilai Transfer</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmStoreTransfer" action="{{ route('akademik.nilaitransfer.store', ['id_pd' => $mahasiswa->id_pd]) }}" method="post">
                    <input type="hidden" name="_token" id="_tokenNilaiTransfer" value="">
                    <input type="hidden" name="_method" id="_methodNilaiTransfer" value="POST">
                    <div class="block-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-4">
                                            <label for="kode_mk_asal" class="form-label">Kode MK Asal <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="kode_mk_asal" id="kode_mk_asal" required>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="mb-4">
                                            <label for="nm_mk_asal" class="form-label">Mata Kuliah Asal <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="nm_mk_asal" id="nm_mk_asal" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="sks_asal" class="form-label">SKS Asal <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="sks_asal" id="sks_asal" required min="1">
                                </div>
                                <div class="mb-4">
                                    <label for="nilai_huruf_asal" class="form-label">Nilai Huruf Asal <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nilai_huruf_asal" id="nilai_huruf_asal" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="id_mk" class="form-label">Mata Kuliah Diakui <span class="text-danger">*</span></label>
                                    <select class="form-select" name="id_mk" id="id_mk" required>
                                        <option value="">Pilih Mata Kuliah</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="nt_sks_diakui" class="form-label">SKS Diakui <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" readonly name="sks_diakui" id="nt_sks_diakui" required min="1">
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="nilai_huruf_diakui" class="form-label">Nilai Huruf Diakui <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="nilai_huruf_diakui" id="nilai_huruf_diakui" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="nilai_angka_diakui" class="form-label">Nilai Angka Diakui <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="nilai_angka_diakui" id="nilai_angka_diakui" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full bg-body text-end">
                        <button type="submit" class="btn btn-alt-primary btn-lg">Submit</button>
                        <button type="button" class="btn btn-alt-secondary btn-lg" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script>
    jQuery(function() {
        jQuery("#mTransferAdd").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery("#_tokenNilaiTransfer").val(GICILAB.csrfToken);
        });

        jQuery("#id_mk").select2({
            dropdownParent: jQuery("#mTransferAdd"),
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
                                sks_mk: item.sks_mk,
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

        jQuery("#id_mk").change(function() {
            var data = jQuery("#id_mk").select2('data')[0];
            jQuery("#nt_sks_diakui").val(data.sks_mk);
        });

        var btnSubmitNilaiTransfer = Ladda.create(document.querySelector('#frmStoreTransfer button[type="submit"]'));
        jQuery("#frmStoreTransfer").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnSubmitNilaiTransfer.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTableTransfer.ajax.reload();
                            jQuery('#mTransferAdd').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnSubmitNilaiTransfer.stop();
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
                    if (err.responseJSON.hasOwnProperty('meta')) {
                        Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                    } else {
                        Swal.fire('Error!', err.responseJSON.message, 'error');
                    }
                }
            }
        });
    });
</script>
@endpush