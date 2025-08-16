@extends('layouts.akademik')

@section('title', 'Transkrip Nilai')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Transkrip Nilai" />
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Nama atau NIM..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                </div>
                <div class="row g-2">
                    <div class="col-md-4">
                        <select class="form-select" name="filter_angkatan" id="filter_angkatan">
                            <option value="">Pilih Angkatan</option>
                            @foreach ($angkatan as $row)
                                <option value="{{ $row->thn_angkatan }}">{{ $row->thn_angkatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="filter_prodi" id="filter_prodi">
                            <option value="">Pilih Program Studi</option>
                            @foreach ($prodis as $row)
                                <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="filter_lokasi" id="filter_lokasi">
                            <option value="">Pilih Lokasi Kampus</option>
                            @foreach ($list_lokasi as $row)
                                <option value="{{ $row->kode }}">{{ $row->kode }} - {{ $row->lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="table-responsive mt-2 mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" width="8">No</th>
                                <th class="text-center">NIM</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">L/P</th>
                                <th class="text-center">Prodi</th>
                                <th class="text-center">Tahun Angkatan</th>
                                <th class="text-center">Status</th>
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
        let dataTable;
        jQuery(function () {
            dataTable = jQuery("#dataTable").DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('akademik.transkrip.index') }}",
                    data: function (d) {
                        d.search = jQuery("#search").val();
                        d.lokasi = jQuery("#filter_lokasi").val();
                        d.prodi = jQuery("#filter_prodi").val();
                        d.angkatan = jQuery("#filter_angkatan").val();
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
                    { data: "id_kelamin", orderable: false, className: 'text-center' },
                    { data: "jenjangprodi" },
                    { data: "thn_angkatan", className: 'text-center' },
                    { data: "sttaktif", className: 'text-center' },
                    { data: null, orderable: false }
                ],
                aoColumnDefs: [
                    {
                        aTargets: [7],
                        width: 10,
                        className: 'text-end text-nowrap',
                        mRender: function (data, type, row) {
                            var html = `<a href="/akademik/transkrip/${row.id}" class="btn btn-sm btn-outline-info js-tooltip-enabled" data-bs-toggle="tooltip" data-bs-title="Lihat Transkrip Nilai">
                                <i class="fa fa-search"></i>
                            </a>`;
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
            jQuery('#filter_lokasi').change(function(){
                dataTable.ajax.reload();
            });
            jQuery('#filter_prodi').change(function(){
                dataTable.ajax.reload();
            });
            jQuery('#filter_angkatan').change(function(){
                dataTable.ajax.reload();
            });
        });
    </script>
@endsection