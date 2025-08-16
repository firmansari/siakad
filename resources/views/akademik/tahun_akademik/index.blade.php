@extends('layouts.akademik')

@section('title', 'Set Tahun Akademik')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}" >
@endsection

@section('content')
    <x-title type="akademik" title="Set Tahun Akademik" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            @can('data.setTA.create')
                <a href="javascript:void(0)" class="btn btn-primary" id="btnAdd">
                    <i class="fa fa-fw fa-plus"></i> Tambah
                </a>
            @endcan
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-striped table-sm w-100" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center" rowspan="2">No</th>
                                <th class="text-center" rowspan="2">Kode</th>
                                <th class="text-center" rowspan="2">Tahun</th>
                                <th class="text-start" rowspan="2">Nama Tahun Akademik</th>
                                <th class="text-center" rowspan="2">Semester</th>
                                <th class="text-center" colspan="2">Mulai Perkuliahan</th>
                                <th class="text-center" colspan="2">Jadwal Isi KRS</th>
                                <th class="text-center" colspan="2">Jadwal Input Nilai</th>
                                <th class="text-center" colspan="2">Jadwal Input Aktivitas Mahasiswa</th>
                                <th class="text-center" rowspan="2">Status</th>
                                <th class="text-center" rowspan="2">Semester</th>
                            </tr>
                            <tr>
                                <th class="text-center">Tgl Mulai</th>
                                <th class="text-center">Tgl Selesai</th>
                                <th class="text-center">Tgl Mulai</th>
                                <th class="text-center">Tgl Selesai</th>
                                <th class="text-center">Tgl Mulai</th>
                                <th class="text-center">Tgl Selesai</th>
                                <th class="text-center">Tgl Mulai</th>
                                <th class="text-center">Tgl Selesai</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.tahun_akademik._edit')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let urlDataTable = '{{ route('akademik.tahunAkademik.index') }}';
    let urlStore = '{{ route('akademik.tahunAkademik.store') }}';
</script>
<script>
    let dataTable;
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 10,
            processing: true,
            serverSide: true,
            ordering: false,
            order: [[1, 'desc']],
            ajax: {
                url: `${urlDataTable}`,
                data: function (d) {
                    d.search = jQuery("#search").val();
                },
                complete: function (e) { }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null, orderable: false, width: 10 },
                { data: "id_semester", className: 'text-center' },
                { data: "tahun", className: 'text-center' },
                { data: "nm_smt", className: 'text-start' },
                { data: "semester", className: 'text-center', 
                    mRender: function (data, type, row) {
                        let html = '';
                        if (row.semester == 1) {
                            html = `<span class="badge bg-info">GANJIL</span>`;
                        } else if (row.semester == 2) {
                            html = `<span class="badge bg-success">GENAP</span>`;
                        } else if (row.semester == 3) {
                            html = `<span class="badge bg-secondary">PENDEK</span>`;
                        }
                        return html;
                    }
                },
                { data: "tgl_mulai", className: 'text-center text-nowrap' },
                { data: "tgl_selesai", className: 'text-center text-nowrap' },
                { data: "tgl_mulai_krs", className: 'text-center text-nowrap' },
                { data: "tgl_selesai_krs", className: 'text-center text-nowrap' },
                { data: "tgl_mulai_nilai", className: 'text-start text-nowrap px-2', 
                    mRender: function (data, type, row) {
                        let html = '';
                        
                        html += `${data}`;

                        if (row.tgl_mulai_nilai_s2 != '') {
                            html += `<br> <strong>S2:</strong> ${row.tgl_mulai_nilai_s2}`;
                        }

                        return html;
                    }
                },
                { data: "tgl_selesai_nilai", className: 'text-start text-nowrap px-2', 
                    mRender: function (data, type, row) {
                        let html = '';
                        
                        html += `${data}`;

                        if (row.tgl_selesai_nilai_s2 != '') {
                            html += `<br> <strong>S2:</strong> ${row.tgl_selesai_nilai_s2}`;
                        }

                        return html;
                    }
                },
                { data: "tgl_mulai_akt_mhs", className: 'text-center text-nowrap' },
                { data: "tgl_selesai_akt_mhs", className: 'text-center text-nowrap' },
                { data: "tahun", className: 'text-center',
                    mRender: function (data, type, row) {
                        let html = '';
                        if (row.aktif == 1) {
                            html = `<span class="badge bg-success">AKTIF</span>`;
                        } else {
                            @can('data.setTA.update')

                                html = `<button class="btn btn-sm btn-outline-info text-nowrap" 
                                    data-confirm_title="Set Tahun Akademik" 
                                    data-confirm_msg="Update Ke Semester ${row.nm_smt} ?" 
                                    onclick="itemAction(this)" data-id="${row.id_semester}">
                                    <i class="fa fa-fw fa-check"></i> Aktifkan    
                                </button>`;

                            @endcan
                        }
                        
                        return html;
                    }
                },
                { data: "tahun", className: 'text-center', 
                    mRender: function (data, type, row) {
                        let html = '';

                        @can('data.setTA.update')
                        
                        html = `<button class="btn btn-sm btn-info" data-row="${row.DT_RowId}" onclick="editData(this)">
                            <i class="fa fa-fw fa-edit"></i> Edit
                        </button>`;

                        @endcan

                        return html;
                    }
                }
            ],
            aoColumnDefs: [],
            dom: '<"toolbar"B>r<"table-responsive"t>ip',
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            language: datatable_lang
        });

        jQuery("#btnSearch").click(function() {
            dataTable.ajax.reload();
        });
        jQuery("#search").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTable.ajax.reload();
                e.preventDefault();
            }
        });

        jQuery('#btnAdd').click(function() {
            Swal.fire({
                title: 'Tambah Data',
                text: 'Anda Yakin Menambahkan Data Tahun Akademik ?',
                showCancelButton: 'text',
                confirmButtonText: 'Ya'
            }).then((result) => {
                if (result.value) {
                    Dashmix.layout('header_loader_on');

                    const params = {
                        _token: GICILAB.csrfToken
                    };

                    return fetch(`${urlStore}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(params)
                    })
                    .then(response => response.json())
                    .then(response => {
                        Dashmix.layout('header_loader_off');
                        if (response.meta.status == 'success') {
                            Swal.fire('Berhasil!', response.meta.message, 'success');
                            dataTable.ajax.reload();
                        } else {
                            Swal.fire('Error!', response.meta.message, 'error');
                        }
                    })
                    .catch(err => {
                        Dashmix.layout('header_loader_off');
                        Swal.fire('Error!', 'Trouble Connection.', 'error');
                        console.log(err);
                    });
                }
            });
        });
    });

    function itemAction(e) {
        var data = jQuery(e).data();

        Swal.fire({
            title: data.confirm_title,
            text: data.confirm_msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
        }).then((result) => {
            if (result.value) {
                Dashmix.layout('header_loader_on');

                const params = {
                    _token: GICILAB.csrfToken,
                };

                return fetch(`${urlDataTable}/${data.id}/update-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(params)
                })
                .then(response => response.json())
                .then(response => {
                    Dashmix.layout('header_loader_off');
                    if (response.meta.status == 'success') {
                        Swal.fire('Berhasil!', response.meta.message, 'success');
                        dataTable.ajax.reload();
                    } else {
                        Swal.fire('Error!', response.meta.message, 'error');
                    }
                })
                .catch(err => {
                    Dashmix.layout('header_loader_off');
                    Swal.fire('Error!', 'Trouble Connection.', 'error');
                    console.log(err);
                });
            }
        });
    }
</script>
@endsection