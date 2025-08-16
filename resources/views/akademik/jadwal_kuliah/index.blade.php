@extends('layouts.akademik')
@section('title', 'Jadwal Kuliah')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Jadwal Kuliah" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0);" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Buat Jadwal Kuliah
            </a>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                </div>
                <div class="row g-2">
                    <div class="col-md-3">
                        <select class="form-select" name="filter_semester" id="filter_semester">
                            <option value="">Pilih Semester</option>
                            @foreach ($semesters as $row)
                                <option value="{{ $row->id_semester }}" {{ $row->id_semester == $semester_aktif->id_semester ? 'selected' : '' }}>{{ $row->nm_smt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="filter_prodi" id="filter_prodi">
                            <option value="">Pilih Program Studi</option>
                            @foreach ($prodis as $row)
                                <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="table-responsive mt-2 mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" width="8">No</th>
                                <th class="text-center">Jadwal</th>
                                <th class="text-center">Prodi</th>
                                <th class="text-center">Mata Kuliah</th>
                                <th class="text-center">SKS</th>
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
    @include('akademik.jadwal_kuliah._create')
    @include('akademik.jadwal_kuliah._info')
    @include('akademik.jadwal_kuliah._edit')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let dataTable;
    let dataPermission = [];
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.jadwalKuliah.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                    d.semester = jQuery("#filter_semester").val();
                    d.prodi = jQuery("#filter_prodi").val();
                },
                complete: function (e) {
                    dataPermission = e.responseJSON.permission;
                    if (e.responseJSON.permission.add) {
                        jQuery("#btnAdd").removeClass('d-none');
                    }
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);

                if (oSettings.json.permission.edit) {
                    var btn = `<button data-toggle="modal" data-bs-toggle="tooltip" data-bs-title="Edit Jadwal" data-row="row_${row.id}" 
                        class="btn btn-alt-info btn-sm js-tooltip-enabled" onclick="editAction(this)">
                        <i class="fa fa-edit mr-2"></i>
                    </button>`;
                    jQuery("td:last .btn-group", nRow).append(btn);
                }
                if (oSettings.json.permission.remove) {
                    var btn = `<button data-toggle="modal" data-bs-toggle="tooltip" data-bs-title="Hapus Jadwal" data-row="row_${row.id}" 
                        class="btn btn-alt-danger btn-sm js-tooltip-enabled" data-cmd="remove" onclick="itemAction(this)">
                        <i class="fa fa-trash mr-2"></i>
                    </button>`;
                    jQuery("td:last .btn-group", nRow).append(btn);
                }
            },
            columns: [
                { data: null, orderable: false },
                { data: "hari", 
                    mRender: function (data, type, row) {
                        var html = `${row.nama_hari}, Jam Ke : ${row.jamke} <br />
                        Ruang : <b>${row.ruangan}</b> <br/>
                        Mulai ${row.mulai} s/d ${row.akhir}`;
                        return html;
                    }
                },
                { data: "prodi", orderable: false },
                { data: "matkul.nm_mk" },
                { data: "sks_mk", className: 'text-center', orderable: false },
                { data: "nm_kls", className: 'text-center' },
                { data: null },
                { data: "total_peserta", className: 'text-center', orderable: false },
                { data: null }
            ],
            aoColumnDefs: [
                {
                    aTargets: [6],
                    orderable: false,
                    mRender: function (data, type, row) {
                        var html = ``;
                        row.dosen.forEach(item => {
                            html += `<span class="badge bg-secondary">${item.nm_sdm}</span>`;
                        });
                        return html;
                    }
                },
                {
                    aTargets: [8],
                    orderable: false,
                    width: 80,
                    className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `<div class="btn-group btn-group-sm mr-1">
                            <button class="btn btn-sm btn-alt-secondary js-tooltip-enabled" data-bs-toggle="tooltip" 
                                data-bs-title="Lihat Detail Jadwal" onclick="infoDetail(this)" data-row="${row.DT_RowId}">
                                <i class="fa fa-search"></i>
                            </button>    
                        </div>`;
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

        jQuery("#filter_semester, #filter_prodi").change(function() {
            dataTable.ajax.reload();
        });
    });
</script>
@endsection