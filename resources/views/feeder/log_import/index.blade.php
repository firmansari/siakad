@extends('layouts.backend')

@section('title', 'Log Import')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Feeder - Log Import" />
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                </div>
                <div class="table-responsive pb-2">
                    <table class="table table-hover table-bordered w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 10px;">No</th>
                                <th class="text-center">Act</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Deskripsi</th>
                                <th class="text-center">Waktu</th>
                                <th class="text-center">Response Data</th>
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
            iDisplayLength: 30,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('feeder.log-import.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[4, 'desc']],
            columns: [
                { data: null, orderable: false },
                { data: "act", },
                { data: "status", },
                { data: "description", },
                { data: "created_at", },
                { data: "response_data", orderable: false }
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
    });
</script>
@endsection