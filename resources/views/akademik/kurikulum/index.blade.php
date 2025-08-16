@extends('layouts.akademik')

@section('title', 'Kurikulum')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('aside')
    @include('akademik.kurikulum._filter')
@endsection

@section('content')
    <x-title type="akademik" title="Kurikulum" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            @can('data.kurikulum.create')
            <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Buat Kurikulum Baru
            </a>
            @endcan
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i> Filter Data</button>
                    {{-- <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button> --}}
                </div>
                <div id="divFilter">
                </div>
                <input type="hidden" id="filter-prodi" />
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th rowspan="2" class="text-center">No</th>
                                <th rowspan="2">Nama Kurikulum</th>
                                <th rowspan="2">Program Studi</th>
                                <th rowspan="2">Mulai Berlaku</th>
                                <th colspan="3" class="text-center">Aturan SKS</th>
                                <th colspan="2" class="text-center">SKS Mata Kuliah</th>
                                <th rowspan="2" class="text-center">Status</th>
                                <th rowspan="2"></th>
                            </tr>
                            <tr>
                                <th class="text-center">Lulus</th>
                                <th class="text-center">Wajib</th>
                                <th class="text-center">Pilihan</th>
                                <th class="text-center">Wajib</th>
                                <th class="text-center">Pilihan</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.kurikulum._create')
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        let dataTable;
        let dataPermission = [];
        let dataFilter = [];
        jQuery(function() {
            dataTable = jQuery("#dataTable").DataTable({
                iDisplayLength: 30,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('akademik.kurikulum.index') }}",
                    data: function (d) {
                        d.search = jQuery("#search").val();
                        d.prodi = jQuery('input[name=filter_prodi]:checked').val();
                    },
                    complete: function (e) {
                        dataPermission = e.responseJSON.permission;
                        console.log(dataPermission);
                    }
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                ordering: false,
                columns: [
                    { data: null },
                    { data: "nm_kurikulum_sp" },
                    { data: "jenjangprodi" },
                    { data: "nm_smt" },
                    { data: "jml_sks_lulus", class: 'text-center' },
                    { data: "jml_sks_wajib", class: 'text-center' },
                    { data: "jml_sks_pilihan", class: 'text-center' },
                    { data: "sks_matkul_wajib", class: 'text-center' },
                    { data: "sks_matkul_pilihan", class: 'text-center' },
                    { data: "is_active", className: 'text-center', 
                        mRender: function (data, type, row) {
                            var html = `${row.is_active_text}`;
                            return html;
                        }
                    },
                    { data: null, className: 'text-end text-nowrap', 
                        mRender: function (data, type, row) {
                            var btnEdit = '';
                            var btnDelete = '';

                            @can('data.kurikulum.update')
                            btnEdit = `<button type="button" class="btn btn-sm btn-alt-primary js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Edit Kurikulum">
                                    <i class="fa fa-pencil-alt"></i>
                                </button>`;
                            @endcan

                            @can('data.kurikulum.delete')
                            btnDelete = `<button type="button" class="btn btn-sm btn-alt-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Kurikulum">
                                    <i class="fa fa-trash"></i>
                                </button>`;
                            @endcan

                            var html = `<div class="btn-group">
                                <a href="/akademik/kurikulum/${row.id}" class="btn btn-sm btn-alt-secondary js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Lihat Detail Kurikulum">
                                    <i class="fa fa-search"></i>
                                </a>
                                ${btnEdit}
                                ${btnDelete}
                            </div>`;
                            return html;
                        }
                    }
                ],
                aoColumnDefs: [
                    {
                        aTargets: [1],
                        mRender: function(data, type, row) {
                            return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")","i"),"<span class=\"text-warning fw-bold\">$1</span>") : "";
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
            jQuery('input[name=filter_prodi]').change(function(){
                dataTable.ajax.reload();
            });
        });
    </script>
@endsection