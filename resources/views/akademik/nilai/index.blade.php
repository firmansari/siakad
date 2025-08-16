@extends('layouts.akademik')

@section('title', 'Nilai Perkuliahan')

@section('aside')
    @include('akademik.nilai._filter')
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Nilai Perkuliahan" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="{{ route('akademik.nilai.history') }}" class="btn btn-outline-primary">
                <i class="fa fa-fw fa-list"></i> Lihat History Input Nilai Oleh Dosen
            </a>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Kelas..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i> Filter Data</button>
                    {{-- <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button> --}}
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Kode Mata Kuliah</th>
                                <th class="text-center">Nama Mata Kuliah</th>
                                <th class="text-center">Nama Kelas</th>
                                <th class="text-center">Dosen Pengajar</th>
                                <th class="text-center">Peserta Kelas</th>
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
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let dataTable;
    let dataPermission = [];
    jQuery(function() {
        Dashmix.helpersOnLoad('js-flatpickr');
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 35,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.nilai.index') }}",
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
                { data: "dosen", orderable: false, 
                    mRender: function (data, type, row) {
                        var html = ``;
                        data.forEach(function(item) {
                            html += `<span class="badge bg-secondary px-2 me-1 mb-1">${item.nm_sdm}</span>`;
                        });
                        return html;
                    }
                },
                { data: "total_peserta", className: 'text-center', orderable: false },
                { data: null, orderable: false, className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `
                            <a href="/akademik/nilai/${row.id}" class="btn btn-sm btn-outline-info js-tooltip-enabled" data-bs-toggle="tooltip" data-bs-title="Lihat Nilai">
                                <i class="fa fa-search"></i>
                            </a>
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