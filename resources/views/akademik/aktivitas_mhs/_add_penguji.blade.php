<x-app-modal id="mAddPenguji" title="Tambah Penguji">
    <form id="frmAddPenguji" action="" method="post">
        <input type="hidden" name="_token" id="_tokenAddPenguji" value="">
        <input type="hidden" name="_method" id="_methodAddPenguji" value="POST">
        <input type="hidden" name="id_akt_mhs" value="{{ $item->id_akt_mhs }}" />
        <div class="block-content">
            <div class="mb-4">
                <label for="sdm_penguji" class="form-label">Dosen <span class="text-danger">*</span></label>
                <select class="form-select" name="id_sdm" id="sdm_penguji">
                    <option value="">Pilih Dosen</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="urutan_uji" class="form-label">Penguji Ke <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="urutan_uji" id="urutan_uji" min="1" />
            </div>
            <div class="mb-4">
                <label for="id_katgiat" class="form-label">Kategori Kegiatan <span class="text-danger">*</span></label>
                <select class="form-select" name="id_katgiat" id="id_katgiat">
                    <option value="">Pilih Kategori Kegiatan</option>
                    @foreach ($kategori as $row)
                        <option value="{{ $row->id_katgiat }}">{{ $row->id_katgiat }} - {{ $row->nm_kat }}</option>
                    @endforeach
                </select>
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
            jQuery("#mAddPenguji").on('hidden.bs.modal', function (e) {
                jQuery(e.currentTarget).find('input[text],select').val('');
                jQuery(e.currentTarget).find('select').trigger('change');
            }).on('shown.bs.modal', function (e) {
                jQuery(e.relatedTarget).one('focus', function(e) {
                    jQuery(this).blur();
                });
                var tr = ("#" + jQuery(e.relatedTarget).data().row);
                var urlAction = `/akademik/aktivitas-mhs/{{ $item->id_akt_mhs }}/store-penguji`;
                jQuery("#frmAddPenguji").attr('action', urlAction);
                jQuery("#_tokenAddPenguji").val(GICILAB.csrfToken);
                jQuery("#_methodAddPenguji").val('POST');
            });

            jQuery("#sdm_penguji").select2({
                dropdownParent: jQuery('#mAddPenguji'),
                width: '100%',
                allowClear: true,
                placeholder: 'Pilih Dosen',
                ajax: {
                    url: "{{ route('akademik.dosenpa.data.dosenForSelect') }}",
                    dataType: 'json',
                    delay: 250,
                    processResults: function (data) {
                        return {
                            results: jQuery.map(data.results, function (item) {
                                return {
                                    text: `${item.nm_sdm}`,
                                    id: item.id_sdm,
                                    html: `<div class="media">
                                        <div class="media-body">
                                            ${item.nm_sdm}
                                        </div>
                                    </div>
                                    `
                                }
                            }),
                            pagination: data.pagination,
                        }
                    },
                    data: function (params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        }
                    },
                    cache: true,
                },
                templateResult: function(data) {
                    return data.html;
                },
                escapeMarkup: function (m) {
                    return m;
                }
            });

            var btnSubmitPenguji = Ladda.create(document.querySelector('#frmAddPenguji button[type="submit"]'));
            jQuery("#frmAddPenguji").ajaxForm({
                beforeSubmit: function (arr, $form, options) {},
                beforeSend: function () {
                    btnSubmitPenguji.start();
                },
                dataType: 'json',
                success: function (e) {
                    if (e.meta.status == 'success') {
                        Swal.fire('Berhasil!', e.meta.message, 'success')
                            .then(function() {
                                window.location = `/akademik/aktivitas-mhs/${e.data.id_akt_mhs}`;
                            });
                    } else {
                        Swal.fire('Error!', e.meta.message, 'error');
                    }
                },
                complete: function (e) {
                    btnSubmitPenguji.stop();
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
                        if (Object.keys(err.responseJSON.meta).length > 0) {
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