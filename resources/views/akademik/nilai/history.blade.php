@extends('layouts.akademik')

@section('title', 'History Nilai Oleh Dosen')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
<x-title type="akademik" title="History Nilai">
    <li class="breadcrumb-item"><a href="{{ route('akademik.nilai.index') }}">Nilai</a></li>
</x-title>
<div class="content">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">History Input Nilai Oleh Dosen</h3>
        </div>
        <div class="block-content">
            <div class="input-group mb-2">
                <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
            </div>
            <div class="table-responsive mb-3">
                <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center"></th>
                            <th class="text-center">No</th>
                            <th class="text-start">Mata Kuliah</th>
                            <th class="text-start">Nama Kelas</th>
                            <th class="text-start">Dosen</th>
                            <th class="text-center">Tanggal Submit</th>
                            <th class="text-center">Kampus</th>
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
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 35,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.nilai.history') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                },
                complete: function (e) {

                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:nth(1)", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            ordering: false,
            columns: [
                { data: null, orderable: false, width: 10, className: 'text-nowrap',
                    mRender: function (data, type, row) {
                        var html = '';
                        html = `<a href="/akademik/nilai/${row.id_kls}" class="btn btn-sm btn-outline-info js-tooltip-enabled" data-bs-toggle="tooltip" data-bs-title="Lihat Nilai">
                                <i class="fa fa-search"></i>
                            </a>`;
                        return html;
                    }
                },
                { data: null, orderable: false },
                { data: "nm_mk", orderable: false, 
                    mRender: function (data, type, row) {
                        return `${row.nm_mk} - ${row.kode_mk}`;
                    }
                },
                { data: "nm_kls" },
                { data: "dosen_name", orderable: false},
                { data: "submit_date", className: 'text-center', orderable: false },
                { data: "kode_lokasi", className: 'text-center', orderable: false }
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