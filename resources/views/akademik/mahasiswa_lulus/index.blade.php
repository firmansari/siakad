@extends('layouts.akademik')
@section('title', 'Daftar Mahasiswa Lulus / Drop Out')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('aside')
    @include('akademik.mahasiswa_lulus._filter')
@endsection

@section('content')
    <x-title type="akademik" title="Daftar Mahasiswa Lulus / Drop Out" />
    <div class="bg-body-extra-light">
        <div class="content content-pull py-3">
            @can('data.mhslulus.create')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mMhsLulusAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah
            </button>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#mUpload">
                <i class="fa fa-fw fa-file-excel"></i> Upload Excel
            </button>
            @endcan
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i> Filter Data</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    {{-- <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button> --}}
                </div>
                <div class="table-responsive pb-2">
                    <table class="table table-hover table-bordered table-striped w-100" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 80px;">No</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">NIM</th>
                                <th class="text-center">Tanggal Keluar</th>
                                <th class="text-center">Nomor SK</th>
                                <th class="text-center">Tanggal SK</th>
                                <th class="text-center">No Seri Ijasah</th>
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
    @include('akademik.mahasiswa_lulus._add')
    @include('akademik.mahasiswa_lulus._info')
    @include('akademik.mahasiswa_lulus._edit')
    @include('akademik.mahasiswa_lulus._upload')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let dataTable;
    jQuery(function() {
        window.dataTable = jQuery("#dataTable").DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.mahasiswaLulus.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                    d.lokasi = jQuery('input[name=filter_lokasi]:checked').val();
                    d.prodi = jQuery('input[name=filter_prodi]:checked').val();
                    d.angkatan = jQuery('input[name=filter_angkatan]:checked').val();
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
                { data: "nm_mhs", className: 'text-nowrap fw-semibold' },
                { data: "nim", className: '' },
                { data: "tgl_keluar", orderable: false, className: 'text-center' },
                { data: "sk_yudisium" },
                { data: "tgl_sk_yudisium", className: 'text-center text-nowrap' },
                { data: "no_seri_ijazah", visible: false, },
                { data: "jenjangprodi", orderable: false },
                { data: "sttaktif", className: 'text-center', orderable: false, visible: false },
                { data: "thn_angkatan", className: 'text-center' },
                { data: "lokasi", className: 'text-center', orderable: false, visible: false, },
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
                    aTargets: [11],
                    className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var btnEdit = '';

                        @can('data.mhslulus.update')
                        btnEdit = `<button type="button" class="btn btn-sm btn-alt-info js-bs-tooltip-enabled" data-bs-toggle="tooltip"
                                title="Edit Data" data-row="${row.DT_RowId}" onclick="editAction(this)">
                                <i class="fa fa-pencil-alt"></i>
                            </button>`;
                        @endcan
                        var html = `<div class="btn-group">
                            <button type="button" class="btn btn-sm btn-alt-info js-bs-tooltip-enabled" data-bs-toggle="tooltip"
                                title="Lihat Detail" data-row="${row.DT_RowId}" onclick="showDetail(this)">
                                <i class="fa fa-search"></i>
                            </button>
                            ${btnEdit}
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
            window.dataTable.ajax.reload();
        });
        jQuery("#search").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                window.dataTable.ajax.reload();
                e.preventDefault();
            }
        });
        jQuery('#btnTable').on("click", function(e) {
            window.GenerateModalShowhideColumn(window.dataTable);
        });
        jQuery('input[name=filter_lokasi],input[name=filter_prodi],input[name=filter_status],input[name=filter_angkatan]').change(function(){
            window.dataTable.ajax.reload();
        });

        jQuery("#nim").select2({
            dropdownParent: '#mMhsLulusAdd',
            width: '100%',
            allowClear: true,
            minimumInputLength: 3,
            placeholder: 'Cari Mahasiswa',
            ajax: {
                url: "{{ route('akademik.mahasiswaLulus.search') }}",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: jQuery.map(data, function (item) {
                            return {
                                text: `${item.nim} - ${item.nm_mhs}`,
                                id: item.nim,
                                html: `<div class="media py-2">
                                    <div class="media-body">
                                        <div class="fw-600">${item.nim} - ${item.nm_mhs}</div>
                                    </div>
                                </div>`
                            }
                        })
                    }
                },
                data: function (params) {
                    return {
                        search: params.term,
                        thn_angkatan: jQuery("#thn_angkatan").val(),
                        prodi: jQuery("#prodi").val(),
                    }
                }
            },
            templateResult: function (data) {
                return data.html;
            },
            escapeMarkup: function(m) {
                return m;
            }
        });
    });

    var showDetail = function (e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = window.dataTable.row(tr).data();

        jQuery("#span_nim").html(data.nim);
        jQuery("#span_nama").html(data.nm_mhs);
        jQuery("#span_status").html(data.sttaktif);
        jQuery("#span_tgl_keluar").html(data.tgl_keluar);
        jQuery("#span_periode_keluar").html(data.periode_keluar_nm);
        jQuery("#span_sk_yudisium").html(data.sk_yudisium);
        jQuery("#span_tgl_sk_yudisium").html(data.tgl_sk_yudisium);
        jQuery("#span_ipk").html(data.ipk);
        jQuery("#span_no_seri_ijasah").html(data.no_seri_ijazah);

        currentTarget = jQuery("#mInfo");
        jQuery("#mInfo").modal('show', e);
    }
</script>
@endsection