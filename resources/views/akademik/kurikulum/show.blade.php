@extends('layouts.akademik')

@section('title', 'Detail Kurikulum')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Detail">
        <li class="breadcrumb-item"><a href="{{ route('akademik.kurikulum.index') }}">Kurikulum</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">{{ $kurikulum->nm_kurikulum_sp }}</h3>
                <div class="block-options">
                    @if ($kurikulum->is_active)
                    <button class="btn btn-alt-warning" data-status="0" data-titlemsg="Yakin Non Aktifkan ?" onclick="updateStatus(this)">
                        <i class="fa fa-ban"></i> Non Aktifkan
                    </button>
                    @else 
                    <button class="btn btn-alt-success" data-status="1" data-titlemsg="Yakin Aktifkan ?" onclick="updateStatus(this)">
                        <i class="fa fa-check"></i> Aktifkan
                    </button>
                    @endif
                    <button class="btn btn-alt-info" data-bs-toggle="modal" data-bs-target="#mKurikulumEdit" id="btnEdit">
                        <i class="fa fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-alt-danger" data-id="{{ $kurikulum->id_kurikulum_sp }}" onclick="remove(this)">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th width="150" class="text-nowrap">Nama Kurikulum</th><td colspan="5">: {{ $kurikulum->nm_kurikulum_sp }}</td>
                        </tr>
                        <tr>
                            <th>Program Studi</th><td>: {{ $kurikulum->jenjangprodi }}</td>
                            <th>Mulai Berlaku</th><td colspan="3">: {{ $kurikulum->nm_smt }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah SKS</th><td>: {{ (int)$kurikulum->jml_sks_lulus }}</td>
                            <th>Jumlah SKS Wajib</th><td>: {{ (int)$kurikulum->jml_sks_wajib }}</td>
                            <th>Jumlah SKS Pilihan</th><td>: {{ (int)$kurikulum->jml_sks_pilihan }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="block-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" placeholder="Cari Mata Kuliah..." name="search" id="search" value="">
                            <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                        </div>
                    </div>
                </div>
                <button class="btn btn-alt-primary" data-bs-toggle="modal" data-bs-target="#mListMK" id="btnShowMatKul">
                    <i class="fa fa-plus"></i> Tambah Mata Kuliah
                </button>
                <div class="table-responsive pb-3">
                    <table class="table table-sm table-hover table-bordered w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th width="10" class="text-center" rowspan="2">No.</th>
                                <th rowspan="2">Kode Mata Kuliah</th>
                                <th rowspan="2">Nama Mata Kuliah</th>
                                <th colspan="5" class="text-center">SKS</th>
                                <th rowspan="2" class="text-center">Semester</th>
                                <th rowspan="2" class="text-center">Wajib</th>
                                <th rowspan="2" class="text-center"></th>
                            </tr>
                            <tr>
                                <th class="text-center">Mata Kuliah</th>
                                <th class="text-center">Tatap Muka</th>
                                <th class="text-center">Praktikum</th>
                                <th class="text-center">Praktikum Lapangan</th>
                                <th class="text-center">Simulasi</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.kurikulum._list_mk')
    @include('akademik.kurikulum._edit')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    let dataTable;
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 100,
            processing: true,
            serverSide: true,
            ordering: false,
            ajax: {
                url: "{{ route('akademik.kurikulum.data.mataKuliah', $kurikulum->id_kurikulum_sp) }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                },
                complete: function (e) {}
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null },
                { data: "kode_mk" },
                { data: "nm_mk" },
                { data: "sks_mk", className: 'text-center' },
                { data: "sks_tm", className: 'text-center' },
                { data: "sks_prak", className: 'text-center' },
                { data: "sks_prak_lap", className: 'text-center' },
                { data: "sks_sim", className: 'text-center' },
                { data: "smt", className: 'text-center' },
                { data: "a_wajib", className: 'text-center' },
                { data: null }
            ],
            aoColumnDefs: [
                {
                    aTargets: [1, 2],
                    mRender: function(data, type, row) {
                        return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")","i"),"<span class=\"text-warning fw-bold\">$1</span>") : "";
                    }
                },
                {
                    aTargets: [9],
                    mRender: function (data, type, row) {
                        if (data) {
                            return `<i class="fa fa-check"></i>`;
                        } else {
                            return '';
                        }
                    }
                },
                {
                    aTargets: [10],
                    className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `<div class="btn-group">
                            <button class="btn btn-sm btn-alt-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Mata Kuliah" 
                                data-id="${row.id}" data-id_mk="${row.id_mk}" onclick="removeMK(this)">
                                <i class="fa fa-trash"></i>    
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

    var removeMK = function (e) {
        var data = jQuery(e).data();
        
        Swal.fire({
            title: 'Yakin hapus Mata Kuliah ?',
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/akademik/kurikulum/${data.id}/${data.id_mk}`,
                    data: {
                        _method: 'DELETE',
                        _token: GICILAB.csrfToken
                    },
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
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
                            Swal.fire('Error!', err.responseJSON.message, 'error');
                        }
                    }
                });
            }
        });
    }

    var remove = function (e) {
        var data = jQuery(e).data();
        Swal.fire({
            title: 'Yakin hapus kurikulum ?',
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/akademik/kurikulum/${data.id}`,
                    data: {
                        _method: 'DELETE',
                        _token: GICILAB.csrfToken
                    },
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    window.location = `/akademik/kurikulum`;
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
        });
    }

    var updateStatus = function (e) {
        var data = $(e).data();

        console.log(data);

        Swal.fire({
            title: `${data.titlemsg}`,
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'post',
                    url: `/akademik/kurikulum/{{ $kurikulum->id_kurikulum_sp }}/update-status`,
                    data: {
                        _token: GICILAB.csrfToken,
                        is_active: data.status
                    },
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    window.location.reload();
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
        });
    }
</script>
@endsection