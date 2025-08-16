@extends('layouts.backend')

@section('title', 'Detail Kelas Kuliah')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Detail Kelas Kuliah">
        <li class="breadcrumb-item"><a href="{{ route('admin.kelasKuliah.index') }}">Kelas Kuliah</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <div class="block-title">Nama Kelas : {{ $item->nm_kls }}</div>
                <div class="block-options">
                    <button type="button" class="btn-block-option" data-bs-toggle="modal" data-bs-target="#mEdit">
                        <i class="fa fa-edit"></i> Edit
                    </button>
                    <button type="button" class="btn-block-option text-danger" data-id="{{ $item->id_kls }}" onclick="hapus(this)">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
            <div class="block-content">
                <div class="row">
                    <div class="col-md-2">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">Semester</label>
                            <span>{{ $item->semester->nm_smt }}</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">Lokasi Kampus</label>
                            <span>{{ nama_lokasi($item->kode_lokasi) }}</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">Program Studi</label>
                            <span>{{ $prodi->jenjang->nm_jenj_didik }} {{ $prodi->nm_lemb }}</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">Lingkup</label>
                            <span>{{ $item->lingkup_text }}</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">Mode Kuliah</label>
                            <span>{{ $item->mode_text }}</span>
                        </div>
                    </div>
                </div>
                <div class="content-heading mb-2">
                    Dosen Pengajar
                    <button class="btn btn-sm btn-alt-primary float-end" data-bs-toggle="modal" data-bs-target="#mListDosen" id="btnAddDosen">
                        <i class="fa fa-user-plus"></i> Tambah Aktifitas Mengajar Dosen / Dosen Pengajar
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTableDosen">
                        <thead class="bg-light">
                            <tr>
                                <th rowspan="2" class="text-center" width="10">No</th>
                                <th rowspan="2" class="text-center">NIDN</th>
                                <th rowspan="2" class="text-center">Nama Dosen</th>
                                <th rowspan="2" class="text-center">SKS</th>
                                <th colspan="2" class="text-center">Pertemuan</th>
                                <th rowspan="2" class="text-center">Jenis Evaluasi</th>
                                <th rowspan="2" class="text-center"></th>
                            </tr>
                            <tr>
                                <th class="text-center">Rencana</th>
                                <th class="text-center">Realisasi</th>
                            </tr>
                        </thead>
                    </table>
                </div>

                <div class="content-heading mb-2">
                    Mahasiswa KRS / Peserta Kelas
                    <button class="btn btn-sm btn-alt-primary float-end" data-bs-toggle="modal" data-bs-target="#mListMhs" id="btnAddMhs">
                        <i class="fa fa-user-plus"></i> Tambah Peserta Kelas
                    </button>
                </div>
                <div class="table-responsive pb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTableMhs">
                        <thead class="bg-light">
                            <tr>
                                <th width="10">No</th>
                                <th class="text-center">NIM</th>
                                <th class="text-center">Nama Mahasiswa</th>
                                <th class="text-center">L/P</th>
                                <th class="text-center">Jurusan</th>
                                <th class="text-center">Angkatan</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('admin.kelas_kuliah._list_dosen')
    @include('admin.kelas_kuliah._edit_penugasan')
    @include('admin.kelas_kuliah._list_mhs')
    @include('admin.kelas_kuliah._edit')
@endsection

@section('js')
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    let dataTableMhs;
    let dataTableDosen;
    jQuery(function() {
        Dashmix.helpersOnLoad('js-flatpickr');
        dataTableMhs = jQuery("#dataTableMhs").DataTable({
            iDisplayLength: 35,
            processing: true,
            ajax: {
                url: "{{ route('admin.kelasKuliah.data.mhs', $item->id_kls) }}",
                data: function (d) {
                    d.search = jQuery("#search-mhs").val();
                },
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[2, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "nim" },
                { data: "nm_mhs" },
                { data: "id_kelamin", orderable: false, className: 'text-center' },
                { data: "prodi", orderable: false, className: 'text-center' },
                { data: "thn_angkatan", orderable: false, className: 'text-center' },
                { data: null, orderable: false, className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `
                        <button class="btn btn-sm btn-outline-danger btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Mahasiswa" data-row="${row.DT_RowId}" onclick="hapusMhs(this)">
                            <i class="fa fa-trash"></i>
                        </button>`;
                        return html;
                    }
                }
            ],
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
        });

        dataTableDosen = jQuery("#dataTableDosen").DataTable({
            processing: true,
            ordering: false,
            ajax: {
                url: "{{ route('admin.kelasKuliah.data.dosen', $item->id_kls) }}",
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null, orderable: false, className: 'text-center' },
                { data: "nidn" },
                { data: "nm_sdm" },
                { data: "sks_subst_tot", className: 'text-center' },
                { data: "jml_tm_renc", className: 'text-center' },
                { data: "jml_tm_real", className: 'text-center' },
                { data: "jenis_evaluasi", className: 'text-center' },
                { data: null, className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `
                        <button class="btn btn-sm btn-outline-info btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Edit Realisasi dan Rencana" data-row="${row.DT_RowId}" onclick="editPenugasan(this)">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Dosen" data-row="${row.DT_RowId}" onclick="hapusDosen(this)">
                            <i class="fa fa-trash"></i>
                        </button>`;
                        return html;
                    }
                }
            ],
            dom: '<"toolbar"B>rs<"table-responsive"t>',
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            language: datatable_lang
        });

        jQuery("#btnSearchMhs").click(function() {
            dataTableMhs.ajax.reload();
        });

        jQuery("#search-mhs").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTableMhs.ajax.reload();
                e.preventDefault();
            }
        });
    });

    var hapus = (e) => {
        var data = jQuery(e).data();

        Swal.fire({
            title: 'Yakin hapus kelas kuliah ?',
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `admin/akademik/kelas-kuliah/${data.id}`,
                    data: {
                        _method: 'DELETE',
                        _token: GICILAB.csrfToken
                    },
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    window.location = `/admin/akademik/kurikulum`;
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
                            Swal.fire('Error!', err.responseJSON.message, 'error');
                        }
                    }
                });
            }
        })
    }

    var hapusDosen = (e) => {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableDosen.row(tr).data();

        Swal.fire({
            title: 'Yakin hapus dosen ?',
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/admin/akademik/kelas-kuliah/${data.id}/pengajaran`,
                    data: {
                        _method: 'DELETE',
                        _token: GICILAB.csrfToken
                    },
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    dataTableDosen.ajax.reload();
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
                            Swal.fire('Error!', err.responseJSON.message, 'error');
                        }
                    }
                });
            }
        })
    }

    var hapusMhs = (e) => {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableMhs.row(tr).data();

        console.log(data);

        Swal.fire({
            title: 'Yakin hapus mahasiswa ?',
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/admin/akademik/kelas-kuliah/{{ $item->id_kls }}/mhs`,
                    data: {
                        _method: 'DELETE',
                        id_reg_pd: data.id_reg_pd,
                        _token: GICILAB.csrfToken
                    },
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    dataTableMhs.ajax.reload();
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
                            Swal.fire('Error!', err.responseJSON.message, 'error');
                        }
                    }
                });
            }
        })
    }
</script>
@endsection