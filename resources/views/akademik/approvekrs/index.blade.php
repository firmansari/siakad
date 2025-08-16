@extends('layouts.akademik')

@section('title', 'Approval KRS')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('aside')
    @include('akademik.approvekrs._filter')
@endsection

@section('content')
    <x-title type="akademik" title="Approval KRS" />
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i> Filter Data</button>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" width="10">No</th>
                                <th class="text-left">NIM</th>
                                <th class="text-left">Nama Mahasiswa</th>
                                <th class="text-left">Prodi</th>
                                <th class="text-left text-center">Angkatan</th>
                                <th class="text-left">Lokasi</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Tanggal Submit</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('akademik.approvekrs._approve')
    @include('akademik.approvekrs._reject')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    let urlIndex = `{{ route('akademik.approvekrs.index') }}`;
</script>
<script>
    let dataTable;
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.approvekrs.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                    d.prodi = jQuery('input[name=filter_prodi]:checked').val();
                    d.angkatan = jQuery('input[name=filter_angkatan]:checked').val();
                    d.status = jQuery('input[name=filter_status]:checked').val();
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            ordering: false,
            columns: [
                { data: null },
                { data: "nim" },
                { data: "nm_mhs" },
                { data: "jenjangprodi" },
                { data: "thn_angkatan", className: 'text-center' },
                { data: "lokasi" },
                { data: "status_text" , className: 'text-center' },
                { data: "created_at", className: 'text-center' },
                { data: null, width: 100, className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var btnApprove = '';
                        var btnReject = '';

                        if (row.status == 1) {
                            btnApprove = `<button class="btn btn-sm btn-success" data-row="${row.DT_RowId}" onclick="showApprove(this)">
                                <i class="fa fa-fw fa-check"></i> Setujui    
                            </button>`;
                            btnReject = `<button class="btn btn-sm btn-danger" onclick="showReject(this)">
                                <i class="fa fa-fw fa-times"></i> Tolak    
                            </button>`;
                        }
                        var html = `
                            <a href="/akademik/approvekrs/${row.id}/detail" class="btn btn-sm btn-info">
                                <i class="fa fa-fw fa-search"></i> Detail
                            </a>
                            ${btnApprove}
                            ${btnReject}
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

        jQuery('input[name=filter_prodi]').change(function(){
            dataTable.ajax.reload();
        });

        jQuery('input[name=filter_status]').change(function(){
            dataTable.ajax.reload();
        });

        jQuery('input[name=filter_angkatan]').change(function(){
            dataTable.ajax.reload();
        });
    });
</script>
@endsection