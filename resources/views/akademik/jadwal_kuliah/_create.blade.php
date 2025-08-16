<x-app-modal id="mAdd" title="Tambah Jadwal Kuliah">
    <form id="frmAdd" action="" method="POST">
        <input type="hidden" name="_token" id="_token" value="">
        <input type="hidden" name="_method" id="_method" value="POST">
        <div class="block-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="kode_lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <select class="form-select" name="kode_lokasi" id="kode_lokasi">
                            <option value="">Pilih Lokasi Kampus</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->kode }}">{{ $location->lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="id_sms" class="form-label">Program Studi <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_sms" id="id_sms">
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
                        <label for="id_smt" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_smt" name="id_smt">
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
                        <select class="form-select" name="id_kls" id="id_kls">
                            <option value="">Pilih Kelas Kuliah</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="id_sms" class="form-label d-block">Dosen Pengempu</label>
                        <span id="dosen_pengempu">-</span>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="id_ruang" class="form-label">Ruang Kuliah <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_ruang" name="id_ruang">
                            <option value="">Pilih Ruangan</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="hari" class="form-label">Hari <span class="text-danger">*</span></label>
                        <select class="form-select" name="hari" id="hari">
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
                        <input type="number" class="form-control" name="jamke" id="jamke" min="1" max="10" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="mulai" class="form-label">Dari Jam <span class="text-danger">*</span></label>
                        <input type="text" class="form-control js-masked-time" name="mulai" id="mulai" placeholder="00:00" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="akhir" class="form-label">Sampai Jam<span class="text-danger">*</span></label>
                        <input type="text" class="form-control js-masked-time" name="akhir" id="akhir" placeholder="00:00" />
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-alt-primary">Submit</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script src="{{ asset('js/plugins/jquery.maskedinput/jquery.maskedinput.min.js') }}"></script>
<script type="text/javascript">
    jQuery(function() {
        Dashmix.helpersOnLoad('jq-masked-inputs');

        jQuery("#mAdd").on('hidden.bs.modal', function() {
            
        }).on('shown.bs.modal', function() {
            jQuery("#_token").val(GICILAB.csrfToken);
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

        jQuery("#id_kls").select2({
            dropdownParent: jQuery("#mAdd"),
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
                    jQuery("#dosen_pengempu").html(dosenSelected.join(', '));
                }
                return data.text;
            }
        });

        jQuery("#id_ruang").select2({
            dropdownParent: jQuery("#mAdd"),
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
                        lokasi: jQuery("#kode_lokasi").val()
                    }
                }
            }
        });
    });
</script>
@endpush