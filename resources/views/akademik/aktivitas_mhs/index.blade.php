@extends('layouts.akademik')
@section('title', 'Aktivitas Mahasiswa')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Aktivitas Mahasiswa" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            @can('data.aktivitasmhs.create')
            <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah
            </a>
            <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#mUpload" id="btnExcel">
                <i class="fa fa-fw fa-file-excel"></i> Upload Excel
            </a>
            @endcan
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <select class="form-select" name="filter_prodi" id="filter_prodi">
                            <option value="">Semua Prodi</option>
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->id_sms }}">{{ $prodi->jenjang }} {{ $prodi->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="filter_semester" id="filter_semester">
                            <option value="">Pilih Semester</option>
                            @foreach ($semesters as $row)
                                <option value="{{ $row->id_semester }}" {{ $semesterAktif->id_semester == $row->id_semester ? 'selected' : '' }}>{{ $row->nm_smt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="filter_jenis" id="filter_jenis">
                            <option value="">Semua Jenis Aktivitas Mahasiswa</option>
                            @foreach ($jenis as $item)
                                <option value="{{ $item->id_jns_akt_mhs }}">{{ $item->nm_jns_akt_mhs }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Program Studi</th>
                                <th class="text-start">Semester</th>
                                <th class="text-center">Jenis</th>
                                <th class="text-center">Judul</th>
                                <th class="text-center">Tanggal SK</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.aktivitas_mhs._create')
    @include('akademik.aktivitas_mhs._upload')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let dataTable;
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 300,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.aktivitas.mhs.index') }}",
                data: function (d) {
                    d.search = $("#search").val();
                    d.semester = $("#filter_semester").val();
                    d.prodi = $("#filter_prodi").val();
                    d.jenis = $("#filter_jenis").val();
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                $("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[4, 'asc']],
            columns: [
                { data: null, orderable: false, width: 10 },
                { data: "prodi", orderable: false, className: 'text-nowrap', width: 100 },
                { data: "id_smt", className: 'text-nowrap', width: 100, orderable: false,
                    mRender: function (data, type, row) {
                        return `${row.nm_smt}`;
                    }
                },
                { data: "nm_jns_akt_mhs", orderable: false },
                { data: "judul_akt_mhs" },
                { data: "tgl_sk_tugas", className: 'text-nowrap', orderable: false, width: 50 },
                { data: null, orderable: false, width: 80, className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `<div class="btn-group">
                            <a href="/akademik/aktivitas-mhs/${row.id}" class="btn btn-sm btn-alt-secondary js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Lihat Detail Aktivitas Mahasiswa">
                                <i class="fa fa-search"></i>
                            </a>
                        </div>`;
                        return html;
                    }
                }
            ],
            aoColumnDefs: [
                {
                    aTargets: [1],
                    mRender: function (data, type, row) {
                        return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")","i"),"<span class=\"text-primary fw-bold\">$1</span>") : "";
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
            jQuery('#filter_semester,#filter_jenis,#filter_prodi').change(function(){
                dataTable.ajax.reload();
            });
    });
</script>
@endsection