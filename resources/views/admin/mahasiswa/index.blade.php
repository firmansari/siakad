@extends('layouts.backend')

@section('title', 'Mahasiswa')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('aside')
    @include('admin.mahasiswa._filter')
@endsection

@section('content')
    <x-title type="admin" title="Data Mahasiswa" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary" data-toggle="modal" data-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah
            </a>
            <a href="javascript:void(0)" class="btn btn-secondary" data-toggle="modal" data-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-upload"></i> Import Dari Excel
            </a>
        </div>
    </div>
    <div class="content pt-3">
        <div class="row">
            <div class="col-md-12">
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
                        <div class="table-responsive mb-3">
                            <table class="table table-hover table-bordered table-striped w-100" id="dataTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 80px;">No</th>
                                        <th class="text-center">Nama</th>
                                        <th class="text-center">NIM</th>
                                        <th class="text-center">Jenis Kelamin</th>
                                        <th class="text-center">Agama</th>
                                        <th class="text-center">Tanggal Lahir</th>
                                        <th class="text-center">Program Studi</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Angkatan</th>
                                        <th class="text-center">Kampus</th>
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
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        let urlIndex = '{{ route('admin.mahasiswa.index') }}';
    </script>
    <script>
        let dataTable;
        jQuery(function() {
            dataTable = jQuery("#dataTable").DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: `${urlIndex}`,
                    data: function (d) {
                        d.search = jQuery("#search").val();
                        d.lokasi = jQuery('input[name=filter_lokasi]:checked').val();
                        d.prodi = jQuery('input[name=filter_prodi]:checked').val();
                        d.angkatan = jQuery('input[name=filter_angkatan]:checked').val();
                        d.jk = jQuery('input[name=filter_jk]:checked').val();
                        d.agama = jQuery('input[name=filter_agama]:checked').val();
                        d.status = jQuery('input[name=filter_status]:checked').val();
                    },
                    complete: function (e) {

                    }
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                order: [[1, 'asc']],
                columns: [
                    { data: null, orderable: false },
                    { data: "nim", className: 'fw-semibold' },
                    { data: "nm_mhs", className: 'text-nowrap' },
                    { data: "id_kelamin", orderable: false },
                    { data: "agama", className: 'text-nowrap', orderable: false },
                    { data: "tgl_lahir", className: 'text-nowrap', orderable: false },
                    { data: "jenjangprodi" },
                    { data: "sttaktif" },
                    { data: "thn_angkatan", className: 'text-center' },
                    { data: "lokasi", className: 'text-center', orderable: false },
                    { data: null, orderable: false }
                ],
                aoColumnDefs: [
                    {
                        aTargets: [1, 2],
                        mRender: function(data, type, row) {
                            return data;
                            // return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")","i"),"<span class=\"text-warning fw-bold\">$1</span>") : "";
                        }
                    },
                    {
                        aTargets: [10],
                        className: 'text-end text-nowrap',
                        mRender: function (data, type, row) {
                            var html = `<div class="btn-group">
                                <a href="${urlIndex}/${row.nim}" class="btn btn-sm btn-alt-info js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Lihat Mahasiswa">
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

            jQuery('input[name=filter_lokasi]').change(function(){
                dataTable.ajax.reload();
            });
            jQuery('input[name=filter_prodi]').change(function(){
                dataTable.ajax.reload();
            });
            jQuery('input[name=filter_status]').change(function(){
                dataTable.ajax.reload();
            });
            jQuery('input[name=filter_angkatan]').change(function(){
                dataTable.ajax.reload();
            });
            jQuery('input[name=filter_jk]').change(function(){
                dataTable.ajax.reload();
            });
            jQuery('input[name=filter_agama]').change(function(){
                dataTable.ajax.reload();
            });
        });
    </script>
@endsection