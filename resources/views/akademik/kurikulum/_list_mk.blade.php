<div class="modal" id="mListMK" tabindex="-1" role="dialog" aria-labelledby="mListMK" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Data Mata Kuliah</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content px-2">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" placeholder="Cari Mata Kuliah..." name="search-mk" id="search-mk" value="">
                        <button type="button" id="btnSearchMk" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <select class="form-select" id="filter-prodi-mk">
                                <option value="">Semua Program Studi</option>
                                @foreach ($prodis as $row)
                                    <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="table table-hover table-bordered table-sm w-100" id="dataTableMk">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Kode Mata Kuliah</th>
                                    <th class="text-center">Nama Mata Kuliah</th>
                                    <th class="text-center">Program Studi Pengampu</th>
                                    <th class="text-center">Semester</th>
                                    <th class="text-center">Wajib ?</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTableMk;
    jQuery(function() {
        dataTableMk = jQuery("#dataTableMk").DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.kurikulum.data.listMk') }}",
                data: function (d) {
                    d.search = jQuery("#search-mk").val();
                    d.prodi = jQuery("#filter-prodi-mk").val();
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[1, 'asc']],
            columns: [
                { data: null, orderable: false, width: 10 },
                { data: "kode_mk", className: 'text-nowrap' },
                { data: "nm_mk", className: 'text-nowrap' },
                { data: "nama_prodi", className: 'text-nowrap', orderable: false },
                { data: null },
                { data: null },
                { data: null }
            ],
            aoColumnDefs: [
                {
                    aTargets: [4],
                    orderable: false,
                    mRender: function(data, type, row) {
                        var html = `<input type="number" class="form-control" min="1" max="8" id="smt_${row.id}">`;
                        return html;
                    }
                },
                {
                    aTargets: [5],
                    orderable: false,
                    className: 'text-center',
                    mRender: function(data, type, row) {
                        var checked = '';
                        if (row.jns_mk == 'A') {
                            checked = 'checked';
                        }
                        var html = `<div class="space-y-2">
                            <div class="form-check form-switch form-check-inline">
                                <input class="form-check-input" type="checkbox" value="1" 
                                    id="w_${row.id}" name="w_${row.id}" ${checked}>
                            </div>
                        </div>`;
                        return html;
                    }
                },
                {
                    aTargets: [6],
                    orderable: false,
                    className: 'text-end text-nowrap',
                    mRender: function(data, type, row) {
                        var html = `<button class="btn btn-sm btn-primary" data-id="${row.id}" onclick="chooseMK(this)">
                            <i class="fa fa-check fa-fw"></i> Pilih
                        </button>`;
                        return html;
                    }
                }
            ],
            dom: '<"toolbar"B>r<"table-responsive"t>ip',
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            language: datatable_lang
        });

        jQuery("#btnSearchMk").click(function() {
            dataTableMk.ajax.reload();
        });
        jQuery("#search-mk").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTableMk.ajax.reload();
                e.preventDefault();
            }
        });

        jQuery("#filter-prodi-mk").change(function() {
            dataTableMk.ajax.reload();
        });
    });

    var chooseMK = (e) => {
        var data = jQuery(e).data();
        var semester = jQuery("#smt_" + data.id).val();
        var wajib = 0;
        if (document.getElementById(`w_${data.id}`).checked) {
            wajib = 1;
        }

        if (semester == '') {
            Swal.fire('Error!', 'silahkan isi semester', 'error');
        }

        jQuery.ajax({
            url: "{{ route('akademik.kurikulum.store.mk', $kurikulum->id_kurikulum_sp) }}",
            type: 'post',
            data: {
                id_mk: data.id,
                smt: semester,
                a_wajib: wajib,
                _token: GICILAB.csrfToken
            },
            dataType: 'json',
            success: function (res) {
                if (res.meta.status == 'success') {
                    Swal.fire('Berhasil', res.meta.message, 'success')
                        .then(function() {
                            dataTable.ajax.reload();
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
                    Swal.fire('Error!', err.responseJSON.message, 'error');
                }
            }
        })
    }
</script>
@endpush