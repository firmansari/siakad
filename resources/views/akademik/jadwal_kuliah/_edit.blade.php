<x-app-modal id="mEdit" title="Edit Jadwal Kuliah">
    <form id="frmEdit" action="" method="POST">
        <input type="hidden" name="_token" id="_tokenEdit" value="">
        <input type="hidden" name="_method" id="_methodEdit" value="POST">
        <div class="block-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="kode_lokasi_edit" class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <select class="form-select" name="kode_lokasi" id="kode_lokasi_edit">
                            <option value="">Pilih Lokasi Kampus</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->kode }}">{{ $location->lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="id_sms_edit" class="form-label">Program Studi <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_sms" id="id_sms_edit">
                            <option value="">Pilih Prodi</option>
                            @foreach ($prodis as $row)
                                <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="id_smt_edit" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_smt_edit" name="id_smt">
                            <option value="">Pilih Semester</option>
                            @foreach ($semesters as $row)
                                <option value="{{ $row->id_semester }}" {{ $row->id_semester == $semester_aktif->id_semester ? 'selected' : '' }}>{{ $row->nm_smt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="id_kls" class="form-label">Kelas Kuliah <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_kls" id="id_kls_edit">
                            <option value="">Pilih Kelas Kuliah</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="id_sms" class="form-label d-block">Dosen Pengempu</label>
                        <span id="dosen_pengempu_edit">-</span>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="id_ruang_edit" class="form-label">Ruang Kuliah <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_ruang_edit" name="id_ruang">
                            <option value="">Pilih Ruangan</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="hari" class="form-label">Hari <span class="text-danger">*</span></label>
                        <select class="form-select" name="hari" id="hari_edit">
                            <option value="">Pilih Hari</option>
                            @for ($i = 1; $i < 8; $i++)
                                <option value="{{ $i }}">{{ nama_hari($i) }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="jamke" class="form-label">Jam Ke <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="jamke" id="jamke_edit" min="1" max="10" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="mulai" class="form-label">Dari Jam <span class="text-danger">*</span></label>
                        <input type="text" class="form-control js-masked-time" name="mulai" id="mulai_edit" placeholder="00:00" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="akhir" class="form-label">Sampai Jam<span class="text-danger">*</span></label>
                        <input type="text" class="form-control js-masked-time" name="akhir" id="akhir_edit" placeholder="00:00" />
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
<script src="{{ asset('js/plugins/jquery.maskedinput/jquery.maskedinput.min.js') }}"></script>
<script type="text/javascript">
    jQuery(function() {
        Dashmix.helpersOnLoad('jq-masked-inputs');

        jQuery("#id_kls_edit").select2({
            dropdownParent: jQuery("#mEdit"),
            width: '100%',
            placeholder: 'Pilih Kelas Kuliah',
            allowClear: true,
            ajax: {
                url: "{{ route('common.kelaskuliah.data') }}",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: jQuery.map(data.results, function (item) {
                            var dosen = '';
                            if (item.dosen) {
                                const itemDosen = item.dosen.map(dosen => dosen.nm_sdm);
                                dosen += `<div class="fs-sm">Dosen : ${itemDosen.join(', ')}</div>`;
                            }
                            
                            return {
                                id: item.id,
                                text: `${item.nm_kls} - ${item.nm_mk}`,
                                dosen: item.dosen,
                                html: `<div class="media py-2">
                                    <div class="media-body">
                                        <div class="fw-bold">${item.nm_kls}</div>
                                        <div class="fs-sm">${item.nm_mk} (${item.kode_mk})</div>    
                                        ${dosen}    
                                    </div>
                                </div>`
                            }
                        }),
                        pagination: {
                            more: data.pagination.more
                        }
                    }
                },
                data: function (params) {
                    return {
                        search: params.term || '',
                        page: params.page || 1,
                        lokasi: jQuery("#kode_lokasi").val(),
                        prodi: jQuery("#id_sms").val(),
                        semester: jQuery("#id_smt").val(),
                    }
                },
                cache: true
            },
            templateResult: function (data) {
                return data.html;
            },
            escapeMarkup: function (m) {
                return m;
            },
            templateSelection: function (data) {
                if (data.dosen) {
                    const dosenSelected = data.dosen.map(dosen => dosen.nm_sdm);
                    jQuery("#dosen_pengempu_edit").html(dosenSelected.join(', '));
                }
                return data.text;
            }
        });

        jQuery("#id_ruang_edit").select2({
            dropdownParent: jQuery("#mEdit"),
            width: '100%',
            placeholder: 'Pilih Ruangan',
            allowClear: true,
            ajax: {
                url: "{{ route('common.ruangan.data') }}",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: jQuery.map(data, function (item) {
                            return {
                                id: item.id_ruang,
                                text: item.keterangan
                            }
                        })
                    }
                },
                data: function (params) {
                    return {
                        search: params.term,
                        lokasi: jQuery("#kode_lokasi_edit").val()
                    }
                }
            }
        });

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
                            dataTable.ajax.reload();
                            jQuery('#mEdit').modal('hide');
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

    var editAction = function (e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTable.row(tr).data();
        var currentTarget = jQuery("#mEdit");
        currentTarget.data("row", jQuery(e).data().row);
        console.log(data);
        var urlAction = `/akademik/jadwal-kuliah/${data.id}`;
        jQuery("#frmEdit").attr('action', urlAction);
        jQuery("#_tokenEdit").val(GICILAB.csrfToken);
        jQuery("#_methodEdit").val('PUT');
        jQuery("#kode_lokasi_edit").val(data.kode_lokasi);
        jQuery("#id_sms_edit").val(data.id_sms);
        jQuery("#hari_edit").val(data.hari);
        jQuery("#jamke_edit").val(data.jamke);
        jQuery("#mulai_edit").val(data.mulai);
        jQuery("#akhir_edit").val(data.akhir);

        var dosen = '';
        data.dosen.forEach(function (item) {
            dosen += `${item.nm_sdm} <br />`;
        });
        jQuery("#dosen_pengempu_edit").html(dosen);

        var optKelasKuliah = new Option(`${data.nm_kls} - ${data.matkul.nm_mk}`, data.id_kls, true, true);
        jQuery("#id_kls_edit").append(optKelasKuliah);

        var optRuang = new Option(data.ruangan, data.id_ruang, true, true);
        jQuery("#id_ruang_edit").append(optRuang);

        currentTarget.modal('show', e);
    }
</script>
@endpush