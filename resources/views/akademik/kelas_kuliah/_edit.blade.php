<div class="modal" id="mEdit" tabindex="-1" role="dialog" aria-labelledby="mEdit" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Edit Kelas Perkuliahan</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmEdit" action="{{ route('akademik.kelasKuliah.update', $item->id_kls) }}" method="POST">
                    @csrf
                    @method('put')
                    <div class="block-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label d-block">Semester</label>
                                    <span>{{ $semesterAktif->nm_smt }}</span>
                                    <input type="hidden" name="id_smt" value="{{ $semesterAktif->id_semester }}" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="kode_lokasi_edit" class="form-label">Lokasi Kampus <span class="text-danger">*</span></label>
                                    <select class="form-select" name="kode_lokasi" id="kode_lokasi_edit">
                                        <option value="">Pilih Lokasi Kampus</option>
                                        @foreach ($lokasi as $row)
                                            <option value="{{ $row->kode }}" {{ $row->kode == $item->kode_lokasi ? 'selected' : '' }}>{{ $row->lokasi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <label for="id_sms_edit" class="form-label">Program Studi <span class="text-danger">*</span></label>
                                    <select class="form-select" name="id_sms" id="id_sms_edit">
                                        <option value="">Pilih Program Studi</option>
                                        @foreach ($prodis as $row)
                                            <option value="{{ $row->id_sms }}" {{ $row->id_sms == $item->id_sms ? 'selected' : '' }}>{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <label for="id_kurikulum_sp_edit" class="form-label">Kurikulum <span class="text-danger">*</span></label>
                                    <select class="form-select" name="id_kurikulum_sp" id="id_kurikulum_sp_edit">
                                        <option value="">Pilih Kurikulum</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <label for="id_mk_edit" class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                                    <select class="form-select" name="id_mk" id="id_mk_edit">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="nm_kls_edit" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nm_kls" id="nm_kls_edit" maxlength="5" value="{{ $item->nm_kls }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="thn_angkatan_edit" class="form-label">Tahun Angkatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="thn_angkatan" id="thn_angkatan_edit" maxlength="4" value="{{ $item->thn_angkatan }}">
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="bahasan_case_edit" class="form-label">Bahasan</label>
                            <textarea class="form-control" name="bahasan_case" id="bahasan_case_edit">{{ $item->bahasan_case }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_mulai_koas_edit" class="form-label">Tgl Mulai Efektif <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_mulai_koas" id="tgl_mulai_koas_edit" value="{{ $item->tgl_mulai_koas ? $item->tgl_mulai_koas->translatedFormat('Y-m-d') : '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_selesai_koas_edit" class="form-label">Tgl Akhir Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_selesai_koas" id="tgl_selesai_koas_edit" value="{{ $item->tgl_selesai_koas ? $item->tgl_selesai_koas->translatedFormat('Y-m-d') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="lingkup1_edit" class="form-label">Lingkup <span class="text-danger">*</span></label>
                                    <div class="space-x-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="lingkup1_edit" name="lingkup" value="1" {{ $item->lingkup == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="lingkup1_edit">Internal</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="lingkup2_edit" name="lingkup" value="2" {{ $item->lingkup == 2 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="lingkup2_edit">External</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="lingkup3_edit" name="lingkup" value="3" {{ $item->lingkup == 3 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="lingkup3_edit">Campuran</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="mode1_edit" class="form-label">Mode Kuliah <span class="text-danger">*</span></label>
                                    <div class="space-x-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="mode1_edit" name="mode" value="F" {{ $item->mode == 'F' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mode1_edit">Offline</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="mode2_edit" name="mode" value="O" {{ $item->mode == 'O' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mode2_edit">Online</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="mode3_edit" name="mode" value="M" {{ $item->mode == 'M' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mode3_edit">Campuran</label>
                                        </div>
                                    </div>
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

        jQuery("#id_kurikulum_sp_edit").select2({
            dropdownParent: jQuery('#mEdit'),
            width: '100%',
            allowClear: true,
            placeholder: 'Pilih Kurikulum',
            ajax: {
                url: "{{ route('akademik.kelasKuliah.dataKurikulum') }}",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: jQuery.map(data, function (item) {
                            return {
                                text: `${item.nm_kurikulum_sp}`,
                                id: item.id_kurikulum_sp,
                                html: `<div class="media py-2">
                                    <div class="media-body">
                                        <div class="fw-600">${item.nm_kurikulum_sp}</div>
                                    </div>
                                </div>`
                            }
                        })
                    }
                },
                data: function (params) {
                    return {
                        search: params.term,
                        prodi: jQuery("#id_sms_edit").val(),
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

        jQuery("#id_kurikulum_sp_edit").change(function() {
            jQuery("#id_mk_edit").val('').trigger('change');
        });

        jQuery("#id_mk_edit").select2({
            dropdownParent: jQuery('#mEdit'),
            width: '100%',
            allowClear: true,
            placeholder: 'Pilih Mata Kuliah',
            ajax: {
                url: "{{ route('akademik.kelasKuliah.dataMatKul') }}",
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
                        kurikulum: jQuery("#id_kurikulum_sp").val()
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

        var selectedKurikulum = new Option('{{ $item->kurikulum ? $item->kurikulum->nm_kurikulum_sp : '' }}', '{{ $item->id_kurikulum_sp }}', true, true);
        jQuery('#id_kurikulum_sp_edit').append(selectedKurikulum).trigger('change');

        var selectedOptMatkul = new Option('{{ $item->matkul->kode_mk }} {{ $item->matkul->nm_mk }}', '{{ $item->matkul->id_mk }}', true, true);
        jQuery('#id_mk_edit').append(selectedOptMatkul).trigger('change');

        var btnEdit = Ladda.create(document.querySelector('#frmEdit button[type="submit"]'));
        jQuery("#frmEdit").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnEdit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            jQuery('#mEdit').modal('hide');
                            window.location = `/akademik/kelas-kuliah/${e.data.id_kls}`;
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnEdit.stop();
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