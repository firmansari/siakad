<div class="modal" id="mListMhs" tabindex="-1" role="dialog" aria-labelledby="mListMhs" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Data Mahasiswa</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" placeholder="Cari Mahasiswa..." name="search-mhs" id="search-mhs" value="">
                        <button type="button" id="btnSearchMhs" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <select class="form-select" id="filter-angkatan-mhs">
                                <option value="">Semua Angkatan</option>
                                @foreach ($angkatans as $row)
                                    <option value="{{ $row->tahun }}">{{ $row->tahun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filter-lokasi">
                                @if ($my_lokasi == 'Z')
                                <option value="">Lokasi Kampus</option>
                                @endif
                                @foreach ($lokasi as $row)
                                    <option value="{{ $row->kode }}" {{ $row->kode == $my_lokasi ? 'selected' : '' }}>{{ $row->lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive pb-3">
                        <table class="table table-hover table-bordered table-sm w-100" id="dataTableMhsAll">
                            <thead class="bg-light">
                                <tr>
                                    <th width="10">No</th>
                                    <th class="text-center">NIM</th>
                                    <th class="text-center">Nama Mahasiswa</th>
                                    <th class="text-center">L/P</th>
                                    <th class="text-center">Jurusan</th>
                                    <th class="text-center">Angkatan</th>
                                    <th class="text-center">Kampus</th>
                                    <th class="text-center">
                                        <div class="d-flex justify-content-center">
                                            <div class="form-check form-switch">
                                                <input type="checkbox" class="form-check-input" name="checkAllMhs" id="checkAllMhs">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <div class="block-content block-content-full bg-body py-2">
                    <span id="totalMhsSelected" class="fw-bold">0</span> Mahasiswa dipilih
                </div>
                @if ($is_status_imput_krs)
                <div class="block-content block-content-full text-end bg-body">
                    <button type="button" class="btn btn-primary" id="btnSubmitMhs">
                        <i class="fa fa-save"></i> Submit
                    </button>
                    <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                </div>
                @else 
                <div class="block-content block-content-full text-end bg-body">
                    <p class="text-center">Jadwal Input KRS sudah ditutup</p>
                    <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTableMhsAll;
    var arrSelectedMhs = [];

    jQuery(function() {
        dataTableMhsAll = jQuery("#dataTableMhsAll").DataTable({
            iDisplayLength: 35,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataActive') }}",
                type: 'POST',
                data: function (d) {
                    d._token = GICILAB.csrfToken;
                    d.search = jQuery("#search-mhs").val();
                    d.prodi = '{{ $item->id_sms }}';
                    d.angkatan = jQuery("#filter-angkatan-mhs").val();
                    d.lokasi = jQuery("#filter-lokasi").val();
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[1, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "nim" },
                { data: "nm_mhs", className: 'text-nowrap fw-semibold' },
                { data: "id_kelamin", className: 'text-center', orderable: false },
                { data: "jenjangprodi", orderable: false },
                { data: "thn_angkatan", className: 'text-center', orderable: false },
                { data: "lokasi", className: 'text-center', orderable: false },
                { data: null, orderable: false, className: 'text-nowrap text-center',
                    mRender: function (data, type, row) {
                        var checked = '';

                        var existMhs = arrSelectedMhs.some(function(item) {
                            return item.id === row.id;
                        });

                        if (existMhs) {
                            checked = 'checked';
                        }

                        var htmlCheck = `<div class="d-flex justify-content-center">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input dataCheckboxMhs" name="check-item[]" id="check-item-${row.id}" 
                                    data-row="${row.DT_RowId}" onclick="checboxCheck(this)" ${checked}>
                            </div>
                        </div>`;

                        var btnHtml = `<button class="btn btn-sm btn-outline-primary btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Pilih ${row.nm_mhs}" data-row="${row.DT_RowId}" onclick="pilihMhs(this)">
                            <i class="fa fa-check"></i> Pilih
                        </button>`;

                        var html = `${htmlCheck}
                        `;
                        return html;
                    }
                }
            ],
            dom: '<"table-responsive"t><"d-md-flex justify-content-between py-1"<"mr-auto font-size-sm"i>p>',
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            language: datatable_lang,
            stateSave: true,
        });

        jQuery("#btnSearchMhs").click(function() {
            dataTableMhsAll.ajax.reload();
        });

        jQuery("#search-mhs").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTableMhsAll.ajax.reload();
                e.preventDefault();
            }
        });

        jQuery("#filter-angkatan-mhs").change(function() {
            dataTableMhsAll.ajax.reload();
        });

        jQuery("#filter-lokasi").change(function() {
            dataTableMhsAll.ajax.reload();
        });

        jQuery("#checkAllMhs").click(function() {
            var isChecked = $(this).is(':checked');
            jQuery('.dataCheckboxMhs').prop('checked', !isChecked).trigger('click');
        });

        jQuery("#btnSubmitMhs").click(function() {
            if (arrSelectedMhs.length == 0) {
                Swal.fire({
                    title: 'Warning',
                    text: 'Silahkan pilih mahasiswa terlebih dahulu',
                    icon: 'error',
                });
            } else {
                const mhsIds = arrSelectedMhs.map(obj => obj.id).join(',');

                console.log(mhsIds);
                jQuery.ajax({
                    url: "{{ route('akademik.kelasKuliah.store.mhs.bulk', $item->id_kls) }}",
                    type: 'POST',
                    data: {
                        _token: GICILAB.csrfToken,
                        id_pd: mhsIds,
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            jQuery("#mListMhs").modal('hide');
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    dataTableMhsAll.ajax.reload(null, false);
                                    dataTableMhs.ajax.reload(null, false);
                                    arrSelectedMhs = [];
                                });
                        } else {
                            Swal.fire('Error!', res.meta.message, 'error');
                        }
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
            }
        });
    });

    var pilihMhs = (e) => {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableMhsAll.row(tr).data();

        jQuery.ajax({
            url: "{{ route('akademik.kelasKuliah.store.mhs', $item->id_kls) }}",
            type: 'POST',
            data: {
                _token: GICILAB.csrfToken,
                id_pd: data.id
            },
            dataType: 'json',
            success: function (res) {
                if (res.meta.status == 'success') {
                    Swal.fire('Berhasil', res.meta.message, 'success')
                        .then(function() {
                            dataTableMhsAll.ajax.reload(null, false);
                        });
                } else {
                    Swal.fire('Error!', res.meta.message, 'error');
                }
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
    }

    function checboxCheck(e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableMhsAll.row(tr).data();

        var isChecked = jQuery(`#check-item-${data.id}`).prop('checked');

        if (isChecked) {
            var index = arrSelectedMhs.findIndex(item => item.id === data.id);
            if (index === -1) {
                arrSelectedMhs.push(data);
            }
        } else {
            var index = arrSelectedMhs.findIndex(item => item.id === data.id);
            if (index != -1) {
                arrSelectedMhs.splice(index, 1);
            }
        }

        jQuery("#totalMhsSelected").html(arrSelectedMhs.length);
    }
</script>
@endpush