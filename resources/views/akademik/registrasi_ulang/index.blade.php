@extends('layouts.akademik')

@section('title', 'Data Registrasi Ulang')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Data Registrasi Ulang" />
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <select class="form-select" name="filter-semester" id="filter-semester">
                            <option value="">Semua Semester</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                            <option value="3">Semester 3</option>
                            <option value="4">Semester 4</option>
                            <option value="5">Semester 5</option>
                            <option value="6">Semester 6</option>
                            <option value="7">Semester 7</option>
                            <option value="8">Semester 8</option>
                        </select>
                    </div>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">NIM</th>
                                <th class="text-center">Nama Mahasiswa</th>
                                <th class="text-center">Prodi</th>
                                <th class="text-center">Angkatan</th>
                                <th class="text-center">Periode Registrasi</th>
                                <th class="text-center">Semester</th>
                                <th class="text-center">Tgl Submit</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        let urlIndex = '{{ route('akademik.registrasi-ulang.index') }}';
        let urlDataTable = '{{ route('akademik.registrasi-ulang.data') }}';
    </script>
    <script>
        let dataTable;
        jQuery(function() {
            dataTable = jQuery("#dataTable").DataTable({
                processing: true,
                serverSide: true,
                ordering: false,
                ajax: {
                    url: "{{ route('akademik.registrasi-ulang.index') }}",
                    data: function (d) {
                        d.search = jQuery("#search").val();
                        d.semester = jQuery("#filter-semester").val();
                    }
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                columns: [
                    { data: null, orderable: false },
                    { data: "nim", 
                        mRender: function (data, type, row) {
                            return `<a href="/akademik/registrasi-ulang/${row.id}">${data}</a>`;
                        }
                    },
                    { data: "nm_mhs", className: 'text-nowrap' },
                    { data: "jenjangprodi", className: 'text-center text-nowrap' },
                    { data: "thn_angkatan", className: 'text-center' },
                    { data: "semester_code", className: 'text-center' },
                    { data: "semester", className: 'text-center' },
                    { data: "created_at", className: 'text-center' },
                    { data: null, className: 'text-end text-nowrap',
                        mRender: function (data, type, row) {
                            let html = `<a href="/akademik/registrasi-ulang/${row.id}" class="btn btn-sm btn-alt-info js-bs-tooltip-enabled"
                                data-bs-toggle="tooltip" title="Lihat Detail">
                                <i class="fa fa-search"></i>
                                </a>`;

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
            jQuery("#filter-semester").change(function() {
                dataTable.ajax.reload();
            });

            jQuery("#btnDownload").on('click', function() {
                shareToFileXlsGeneral(dataTable, "Data Registrasi Ulang")
            });
        });
    </script>
@endsection