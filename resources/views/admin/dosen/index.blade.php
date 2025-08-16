@extends('layouts.backend')

@section('title', 'Data Dosen')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('aside')
    @include('admin.dosen._filter')
@endsection

@section('content')
    <x-title type="admin" title="Data Dosen" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah
            </a>
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i> Filter Data</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                </div>
                <div id="divFilter"></div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-striped table-sm w-100" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">NIDN</th>
                                <th class="text-center">NUPTK</th>
                                <th class="text-center">NIP</th>
                                <th class="text-center">Jenis Kelamin</th>
                                <th class="text-center">Agama</th>
                                <th class="text-center">Tanggal Lahir</th>
                                <th class="text-center">Status</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('admin.dosen._create')
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
    <script>
        let urlIndex = '{{ route('admin.dosen.index') }}';
    </script>
    <script>
        let dataTable;
        jQuery(function() {
            dataTable = jQuery("#dataTable").DataTable({
                iDisplayLength: 10,
                processing: true,
                serverSide: true,
                ajax: {
                    url: `${urlIndex}`,
                    data: function (d) {
                        d.search = jQuery("#search").val();
                        d.status_dosen = jQuery("#filter-status").val();
                        d.jk = jQuery("#filter-jk").val();
                        d.agama = jQuery("#filter-agama").val();
                    },
                    complete: function (e) {}
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                order: [[1, 'asc']],
                columns: [
                    { data: null, orderable: false },
                    { data: "nm_sdm" },
                    { data: "nidn" },
                    { data: "nuptk" },
                    { data: "nip", orderable: false },
                    { data: "jk", className: 'text-center', orderable: false },
                    { data: "nama_agama", orderable: false },
                    { data: "tgl_lahir" },
                    { data: "status", className: 'text-center', orderable: false },
                    { data: null }
                ],
                aoColumnDefs: [
                    {
                        aTargets: [1,2],
                        mRender: function (data, type, row) {
                            return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")","i"),"<span class=\"text-warning fw-bold\">$1</span>") : "";
                        }
                    },
                    {
                        aTargets: [9],
                        orderable: false,
                        className: 'text-end text-nowrap',
                        mRender: function (data, type, row) {
                            var html = `<div class="btn-group">
                                <a href="${urlIndex}/${row.id}" class="btn btn-sm btn-alt-info js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Lihat Dosen">
                                    <i class="fa fa-search"></i>
                                </a>
                            </div>`;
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
        });
    </script>
@endsection