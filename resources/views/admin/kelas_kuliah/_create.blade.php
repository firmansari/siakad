<x-app-modal id="mAdd" title="Tambah Kelas Perkuliahan" modalSize="modal-lg">
    <form id="frmAdd" action="" method="POST">
        <input type="hidden" name="_token" id="_token" value="">
        <input type="hidden" name="_method" id="_method" value="POST">
        <div class="block-content">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label d-block">Semester</label>
                        <span>{{ $semesterAktif->nm_smt }}</span>
                        <input type="hidden" name="id_smt" value="{{ $semesterAktif->id_semester }}" >
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label">Lokasi Kampus <span class="text-danger">*</span></label>
                        <select class="form-select" name="kode_lokasi" id="kode_lokasi">
                            <option value="">Pilih Lokasi Kampus</option>
                            @foreach ($lokasi as $row)
                                <option value="{{ $row->kode }}">{{ $row->lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label">Program Studi <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_sms" id="id_sms">
                            <option value="">Pilih Program Studi</option>
                            @foreach ($prodis as $row)
                                <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_mk" id="id_mk">
                            <option value=""></option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label for="nm_kls" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nm_kls" id="nm_kls" maxlength="5">
            </div>
            <div class="mb-4">
                <label for="" class="form-label">Bahasan</label>
                <textarea class="form-control" name="bahasan_case" id="bahasan_case"></textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_mulai_koas" class="form-label">Tgl Mulai Efektif <span class="text-danger">*</span></label>
                        <input type="text" class="form-control js-flatpickr" name="tgl_mulai_koas" id="tgl_mulai_koas">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_selesai_koas" class="form-label">Tgl Akhir Efektif</label>
                        <input type="text" class="form-control js-flatpickr" name="tgl_selesai_koas" id="tgl_selesai_koas">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label">Lingkup <span class="text-danger">*</span></label>
                        <div class="space-x-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="lingkup1" name="lingkup" value="1">
                                <label class="form-check-label" for="lingkup1">Internal</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="lingkup2" name="lingkup" value="2">
                                <label class="form-check-label" for="lingkup2">External</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="lingkup3" name="lingkup" value="3">
                                <label class="form-check-label" for="lingkup3">Campuran</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label">Mode Kuliah <span class="text-danger">*</span></label>
                        <div class="space-x-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="mode1" name="mode" value="F">
                                <label class="form-check-label" for="mode1">Offline</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="mode2" name="mode" value="O">
                                <label class="form-check-label" for="mode2">Online</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="mode3" name="mode" value="M">
                                <label class="form-check-label" for="mode3">Campuran</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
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

        jQuery("#id_mk").select2({
            dropdownParent: jQuery('#mAdd'),
            width: '100%',
            allowClear: true,
            placeholder: 'Pilih Mata Kuliah',
            ajax: {
                url: "{{ route('admin.kelasKuliah.dataMatKul') }}",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: jQuery.map(data, function (item) {
                            return {
                                text: `${item.nm_mk} - ${item.kode_mk}`,
                                id: item.id,
                                html: `<div class="media py-2">
                                    <div class="media-body">
                                        <div class="fw-600">${item.nm_mk}</div>    
                                        <span class="fs-sm">${item.kode_mk}</span>
                                    </div>
                                </div>`
                            }
                        })
                    }
                },
                data: function (params) {
                    return {
                        search: params.term,
                        prodi: jQuery("#id_sms").val()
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
                            window.location = `/admin/akademik/kelas-kuliah/${e.data.id_kls}`;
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