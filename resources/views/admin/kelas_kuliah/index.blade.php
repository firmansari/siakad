@extends('layouts.backend')

@section('title', 'Kelas Perkuliahan')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('aside')
    @include('admin.kelas_kuliah._filter')
@endsection

@section('content')
    <x-title type="admin" title="Kelas Perkuliahan" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            @can('data.kelaskuliah.create')
            <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah Kelas
            </a>
            @endcan
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Kelas..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i> Filter Data</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                </div>
                <div id="divFilter"></div>
                <div class="alert alert-primary p-2 mb-1" role="alert">
                    <p class="mb-0">Keterangan :</p>
                    <ul class="list-unstyled">
                        <li>
                            - Fitur ini digunakan untuk menyimpan jadwal perkuliahan yang dibuka, dosen pengajar, serta peserta kelas / KRS mahasiswa setiap periode
                        </li>
                        <li>
                            - Sebelum memasukkan dosen mengajar, pastikan dosen tersebut sudah tercatat penugasannya pada tahun ajaran yang berlaku
                        </li>
                        <li>
                            - Silahkan gunakan <strong>Filter Data</strong> untuk menampilkan data.
                        </li>
                    </ul>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-striped table-sm w-100" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Kode Mata Kuliah</th>
                                <th class="text-center">Nama Mata Kuliah</th>
                                <th class="text-center">Nama Kelas</th>
                                <th class="text-center">SKS</th>
                                <th class="text-center">Dosen Pengajar</th>
                                <th class="text-center">Peserta Kelas</th>
                                <th class="text-center">Lingkup</th>
                                <th class="text-center">Mode Kuliah</th>
                                <th class="text-center">Lokasi</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @can('data.kelaskuliah.create')
    @include('admin.kelas_kuliah._create')
    @endcan
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let dataTable;
    jQuery(function() {
        Dashmix.helpersOnLoad('js-flatpickr');
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 10,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.kelasKuliah.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                    d.semester = jQuery('input[name=filter_semester]:checked').val()
                    d.prodi = jQuery('input[name=filter_prodi]:checked').val()
                },
                complete: function (e) {

                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[3, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "kode_mk", orderable: false },
                { data: "nm_mk", orderable: false },
                { data: "nm_kls" },
                { data: "sks_mk", className: 'text-center', orderable: false },
                { data: "dosen", 
                    mRender: function (data, type, row) {
                        var html = ``;
                        data.forEach(function(item) {
                            html += `<span class="badge bg-secondary px-2 me-1 mb-1">${item.nm_sdm}</span>`;
                        });
                        return html;
                    }
                },
                { data: "total_peserta", className: 'text-center', orderable: false },
                { data: "lingkup_text", className: 'text-center', orderable: false },
                { data: "mode_text", className: 'text-center', orderable: false },
                { data: "lokasi", className: 'text-center', orderable: false },
                { data: null, className: 'text-end text-nowrap', orderable: false,
                    mRender: function (data, type, row) {
                        var html = `
                            <a href="/admin/akademik/kelas-kuliah/${row.id}" class="btn btn-sm btn-outline-info btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Edit Kelas Perkuliahan" data-row="${row.DT_RowId}" onclick="tableDetail(this)">
                                <i class="fa fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Kelas Perkuliahan" data-row="${row.DT_RowId}" onclick="tableDetail(this)">
                                <i class="fa fa-trash"></i>
                            </button>`;
                        return html;
                    }
                }
            ],
            aoColumnDefs: [
                {
                    aTargets: [1],
                    mRender: function (data, type, row) {
                        return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")","i"),"<span class=\"text-warning fw-bold\">$1</span>") : "";
                    }
                },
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

        jQuery("#btnDownload").on('click', function() {
            shareToFileXlsGeneral(dataTable, "Data Kelas Perkuliahan")
        });
        jQuery("#btnPdf").on('click', function() {
            shareToFilePdfGeneral(dataTable, "Data Kelas Perkuliahan")
        });
        jQuery('#btnTable').on("click", function(e) {
            GenerateModalShowhideColumn(dataTable);
        });

        jQuery('input[name=filter_prodi]').change(function(){
            dataTable.ajax.reload();
        });
        jQuery('input[name=filter_semester]').change(function(){
            dataTable.ajax.reload();
        });
    });
</script>
@endsection