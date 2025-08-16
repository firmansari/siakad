@extends('layouts.akademik')

@section('title', 'Detail Nilai')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Detail Nilai">
        <li class="breadcrumb-item"><a href="{{ route('akademik.nilai.index') }}">Nilai</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">#</h3>
                <div class="block-options">
                    @can('data.nilai.update')
                    <a href="{{ route('akademik.nilai.editAll', $item->id_kls) }}" class="btn-block-option text-info">
                        <i class="fa fa-edit"></i> Edit Semua Nilai
                    </a>
                    <button class="btn-block-option text-success" data-bs-toggle="modal" data-bs-target="#mExcel">
                        <i class="far fa-file-excel"></i> Upload Excel
                    </button>
                    @endcan
                    <a href="{{ route('akademik.nilai.downloadExcelNilai', $item->id_kls) }}" class="btn-block-option text-success">
                        <i class="far fa-file-excel"></i> Download
                    </a>
                </div>
            </div>
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-borderless w-100">
                        <tr><th width="125" class="text-nowrap">Mata Pelajaran</th><td class="text-nowrap">: {{ $item->matkul->nm_mk }} - ({{ $item->matkul->kode_mk }})</td><th width="125" class="text-nowrap">Program Studi</th><td class="text-nowrap">: {{ $prodi->jenjang->nm_jenj_didik }} {{ $prodi->nm_lemb }}</td></tr>
                        <tr><th class="text-nowrap">Kelas</th><td class="text-nowrap">: {{ $item->nm_kls }}</td><th class="text-nowrap">Semester</th><td class="text-nowrap">: {{ $item->semester->nm_smt }}</td></tr>
                        <tr>
                            <th class="text-nowrap">Dosen Pengajar</th>
                            <td colspan="3">
                                <ul class="list-unstyled ps-2">
                                    @foreach ($dosens as $row)
                                        <li>{{ $row['nm_sdm'] }}</li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>
                    </table>
                </div>
                @if ($prodi->kode_prodi == '61101')
                <x-alert-jadwal-input-s2 />
                @else 
                <x-alert-jadwal-input />
                @endif
                <h3 class="content-heading mb-2">Mahasiswa</h3>
                <div id="processingIndicator" class="text-muted">
                    <span class="text-muted fs-sm">
                        <i class="fa fa-spinner fa-spin me-2"></i> Loading Data...
                    </span>
                </div>
                <div class="table-responsive pb-3">
                    <table class="table table-sm table-hover w-100" id="dataTableMhs">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" width="10" rowspan="2">No</th>
                                <th class="text-center" rowspan="2">NIM</th>
                                <th class="text-center" rowspan="2">Nama Mahasiswa</th>
                                <th class="text-center" rowspan="2">Jurusan</th>
                                <th class="text-center" rowspan="2">Angkatan</th>
                                <th class="text-center bg-success-light" colspan="2">Nilai</th>
                                <th class="text-center bg-info-light" colspan="2">Nilai Capaian Pembelajaran</th>
                                <th class="text-center" rowspan="2"></th>
                            </tr>
                            <tr>
                                <th class="text-center bg-success-light">Angka</th>
                                <th class="text-center bg-success-light">Huruf</th>
                                <th class="text-center bg-info-light">Rata-Rata</th>
                                <th class="text-center bg-info-light">Kriteria</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.nilai._info')
    @can('data.nilai.update')
    @include('akademik.nilai._edit')
    @include('akademik.nilai._excel')
    @endcan
@endsection

@section('js')
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    let dataTableMhs;
    jQuery(function() {

        dataTableMhs = jQuery("#dataTableMhs").DataTable({
            iDisplayLength: 50,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.kelasKuliah.data.mhs', $item->id_kls) }}",
                data: function (d) {
                    d.search = jQuery("#search-mhs").val();
                },
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                if (oSettings.json.permission.edit_nilai) {
                    var btn = `
                        <button class="btn btn-sm btn-outline-info js-tooltip-enabled" data-bs-toggle="tooltip" 
                            data-bs-title="Edit Nilai ${row.nm_mhs}" onclick="editNilai(this)" data-row="${row.DT_RowId}">
                            <i class="fa fa-pencil"></i>
                        </button>
                    `;

                    jQuery("td:last", nRow).prepend(btn);
                }
            },
            order: [[2, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "nim", width: 80, className: 'text-nowrap' },
                { data: "nm_mhs" },
                { data: "prodi", orderable: false, className: 'text-center' },
                { data: "thn_angkatan", orderable: false, className: 'text-center' },
                { data: "nilai_angka", className: 'text-center', orderable: false },
                { data: "nilai_huruf", className: 'text-center', orderable: false },
                { data: "nilai_cp_rata", className: 'text-center', orderable: false },
                { data: "nilai_cp_kriteria", className: 'text-center', orderable: false },
                { data: null, orderable: false, className: 'text-end text-nowrap', 
                    mRender: function (data, type, row) {
                        var html = `
                            <button class="btn btn-sm btn-outline-info js-tooltip-enabled" data-bs-toggle="tooltip" 
                                data-bs-title="Lihat Detail Nilai" onclick="infoDetail(this)" data-row="${row.DT_RowId}">
                                <i class="fa fa-search"></i>
                            </button>
                        `;
                        return html;
                    }
                }
            ],
            createdRow: function (row, data, dataIndex) {
                if (data.nilai_huruf === 'E' || data.nilai_huruf === 'T') {
                    jQuery(row).addClass('bg-danger-light');
                }
            },
            dom: '<"table-responsive"t><"d-md-flex justify-content-between py-1"<"mr-auto font-size-sm"i>p>',
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            language: datatable_lang
        });

        dataTableMhs.on('processing.dt', function(e, settings, processing) {
            $('#processingIndicator').css('display', processing ? 'block' : 'none');
        });
    });
</script>
@endsection