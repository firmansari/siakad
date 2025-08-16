@extends('layouts.akademik')

@section('title', 'Komponen Penilaian')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/ion-rangeslider/css/ion.rangeSlider.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Komponen Penilaian" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah
            </a>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <select class="form-select" name="filter-tahun" id="filter-tahun">
                            <option value="">-- Pilih Tahun Ajaran --</option>
                            @foreach ($tahun_ajaran as $row)
                                <option value="{{ $row->id_thn_ajaran }}" {{ $row->a_periode_aktif == 1 ? 'selected' : '' }}>{{ $row->nm_thn_ajaran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="filter-prodi" id="filter-prodi">
                            <option value="">-- Pilih Prodi --</option>
                            @foreach ($prodis as $row)
                                <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th rowspan="2" class="text-center">No</th>
                                <th rowspan="2">Prodi</th>
                                <th rowspan="2">Tahun Angkatan</th>
                                <th colspan="6" class="text-center">Komponen dalam %</th>
                                <th rowspan="2"></th>
                            </tr>
                            <tr>
                                <th class="text-center">Kehadiran</th>
                                <th class="text-center">Tugas / Kuis / Diskusi</th>
                                <th class="text-center">Ujian Tengah Semester (UTS)</th>
                                <th class="text-center">Ujian Akhir Semester (UAS)</th>
                                <th class="text-center">Ujian Pendalaman Materi (UPM)</th>
                                <th class="text-center">Total</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.komp_nilai._create')
    @include('akademik.komp_nilai._edit')
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('js/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
    <script>
        let dataTable;
        let dataPermission = [];
        jQuery(function() {
            Dashmix.helpersOnLoad(['jq-rangeslider']);
            
            dataTable = jQuery("#dataTable").DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('akademik.komp_nilai.index') }}",
                    data: function(d) {
                        d.prodi = jQuery("#filter-prodi").val();
                        d.tahun = jQuery("#filter-tahun").val();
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

                    if (oSettings.json.permission.remove) {
                        var btn = `<button type="button" class="btn btn-sm btn-alt-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" 
                            title="Hapus Komponen Penilaian" 
                            data-id="${row.id_sms}"
                            data-tahun="${row.tahun}" onclick="remove(this)">
                            <i class="fa fa-trash"></i>
                        </button>`;
                        jQuery("td:last", nRow).prepend(btn);
                    }
                    if (oSettings.json.permission.edit) {
                        var btn = `<button type="button" class="btn btn-sm btn-alt-primary me-2 js-bs-tooltip-enabled" data-bs-toggle="tooltip" 
                            title="Edit Komponen Penilaian" data-row="${row.DT_RowId}" onclick="editAction(this)">
                            <i class="fa fa-pencil-alt"></i>
                        </button>`;
                        jQuery("td:last", nRow).prepend(btn);
                    }
                },
                ordering: false,
                columns: [
                    { data: null },
                    { data: 'nama_prodi', className: 'text-nowrap' },
                    { data: 'tahun', className: 'text-center' },
                    { data: 'bobot_A.nilai', className: 'text-center' },
                    { data: 'bobot_B.nilai', className: 'text-center' },
                    { data: 'bobot_C.nilai', className: 'text-center' },
                    { data: 'bobot_D.nilai', className: 'text-center' },
                    { data: 'bobot_E.nilai', className: 'text-center' },
                    { data: 'total_bobot', className: 'text-center' },
                    { data: null }
                ],
                aoColumnDefs: [
                    {
                        aTargets: [9],
                        className: 'text-end text-nowrap',
                        mRender: function (data, type, row) {
                            var html = ``;
                            return html;
                        }
                    }
                ],
                dom: '<"toolbar"B>r<"table-responsive"t>',
                drawCallback: function() {
                    $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                    $('[data-bs-toggle="tooltip"]').tooltip({
                        container: 'body'
                    });
                },
                language: datatable_lang
            });

            jQuery("#filter-tahun").change(function() {
                dataTable.ajax.reload();
            });
            jQuery("#filter-prodi").change(function() {
                dataTable.ajax.reload();
            });
        });

        var remove = function (e) {
            var data = jQuery(e).data();

            Swal.fire({
                title: 'Anda yakin hapus data ini ?',
                showCancelButton: true,
            }).then((result) => {
                if (result.value) {
                    jQuery.ajax({
                        type: 'POST',
                        url: `/akademik/komponen-nilai/${data.id}`,
                        data: {
                            _token: GICILAB.csrfToken,
                            _method: 'DELETE',
                            tahun: data.tahun,
                        },
                        dataType: 'json',
                        success: function (res) {
                            if (res.meta.status == 'success') {
                                Swal.fire('Berhasil!', res.meta.message, 'success')
                                .then(function() {
                                    dataTable.ajax.reload();
                                });
                            } else {
                                Swal.fire('Error!', res.meta.message, 'error');
                            }
                        },
                        error: function (err) {
                            console.log(err);
                            if (err.status == 422) {
                                let msg = '';
                                jQuery.each(err.responseJSON.errors, function (i, error) {
                                    msg += `${error[0]} <br/>`;
                                });

                                if (msg == '') {
                                    Swal.fire('Error!', 'Trouble Connection.', 'error');
                                } else {
                                    Swal.fire('Error!', msg, 'error');
                                }
                            } else {
                                Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                            }
                        }
                    });
                }
            });
        }
    </script>
@endsection