@extends('layouts.backend')

@section('title', 'Transkrip Nilai')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('aside')
    @include('admin.transkrip._filter')
@endsection

@section('content')
    <x-title type="admin" title="Transkrip Nilai" />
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
                    <p class="mb-0">Silahkan gunakan <strong>Filter Data</strong> untuk menampilkan data.</p>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-striped table-sm w-100" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">NIM</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Jenis Kelamin</th>
                                <th class="text-center">Prodi</th>
                                <th class="text-center">TA Angkatan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Lokasi</th>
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
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 10,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.transkrip.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                    d.prodi = jQuery('input[name=filter_prodi]:checked').val();
                    d.angkatan = jQuery('input[name=filter_angkatan]:checked').val();
                    d.lokasi = jQuery('input[name=filter_lokasi]:checked').val();
                },
                complete: function (e) {

                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[5, 'desc']],
            columns: [
                { data: null, orderable: false },
                { data: "nim" },
                { data: "nm_mhs" },
                { data: "id_kelamin", className: 'text-center' },
                { data: "jenjangprodi", className: 'text-center', orderable: false },
                { data: "thn_angkatan", className: 'text-center' },
                { data: "sttaktif", className: 'text-center', orderable: false },
                { data: "lokasi", className: 'text-center', orderable: false },
                { data: null, orderable: false, className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `<a href="/admin/akademik/transkrip-nilai/${row.id}" class="btn btn-sm btn-outline-info js-tooltip-enabled" data-bs-toggle="tooltip" data-bs-title="Lihat Transkrip Nilai">
                            <i class="fa fa-search"></i>
                        </a>`;
                        return html;
                    }
                }
            ],
            aoColumnDefs: [
                {
                    aTargets: [1, 2],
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

        jQuery('input[name=filter_prodi],input[name=filter_angkatan],input[name=filter_lokasi]').change(function(){
            dataTable.ajax.reload();
        });
    });
</script>
@endsection