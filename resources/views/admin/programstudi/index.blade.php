@extends('layouts.backend')

@section('title', 'Program Studi')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Program Studi" />
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-striped w-100" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 80px;">No</th>
                                <th class="text-center">Kode</th>
                                <th class="text-center">Program Studi</th>
                                <th class="text-center">Tanggal Berdiri</th>
                                <th class="text-center">Semester Mulai</th>
                                <th class="text-center">No SK</th>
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
        let dataPermission = [];
        jQuery(function() {
            dataTable = jQuery("#dataTable").DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.programStudi.index') }}",
                    data: function (d) {
                        d.search = jQuery("#search").val();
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
                    { data: "kode_prodi" },
                    { data: "nm_lemb" },
                    { data: "tgl_berdiri" },
                    { data: "smt_mulai" },
                    { data: "sk_selenggara" },
                    { data: null, className: 'text-end', width: 50 }
                ],
                aoColumnDefs: [
                    {
                        aTargets: [2],
                        mRender: function (data, type, row) {
                            var html = `${row.nm_jenj_didik} ${data}`;
                            return html;
                        }
                    },
                    {
                        aTargets: [6],
                        orderable: false,
                        mRender: function (data, type, row) {
                            var html = `
                            <button class="btn btn-sm btn-secondary btn-rounded js-tooltip-enabled" data-toggle="tooltip" title="" data-original-title="Detail" data-row="${row.DT_RowId}" onclick="tableDetail(this)">
                                <i class="fa fa-search"></i>
                            </button>
                            `;
                            return html;
                        }
                    }
                ],
                dom: '<"table-responsive"t><"d-md-flex justify-content-between py-1"<"mr-auto font-size-sm"i>p>',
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