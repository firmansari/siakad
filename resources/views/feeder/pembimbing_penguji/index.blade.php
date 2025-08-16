@extends('layouts.backend')
@section('title', 'Dosen Pembimbing & Penguji')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Feeder - Dosen Pembimbing & Penguji" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-success" id="btnAmbilDataPembimbing">
                <i class="fa fa-fw fa-download"></i> Ambil Data Pembimbing
            </a>
            <a href="javascript:void(0)" class="btn btn-primary" id="btnAmbilDataPenguji">
                <i class="fa fa-fw fa-download"></i> Ambil Data Penguji
            </a>
            <a href="javascript:void(0)" class="btn btn-info" id="btnKirimKeFeeder">
                <i class="fa fa-fw fa-sync"></i> Kirim Ke Feeder
            </a>
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                </div>
                <div class="row mb-2 g-2">
                    <div class="col-md-2">
                        <select class="form-select" id="filter-status">
                            <option value="-1">Semua Status</option>
                            <option value="1">Belum Diproses</option>
                            <option value="2">Sukses</option>
                            <option value="3">Error</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="filter-tipe">
                            <option value="">Pembimbing & Penguji</option>
                            <option value="1">Pembimbing</option>
                            <option value="2">Penguji</option>
                        </select>
                    </div>
                </div>
                <div class="table-responsive pb-2">
                    <table class="table table-hover table-bordered w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 10px;">No</th>
                                <th class="text-center">Semester</th>
                                <th class="text-center">ID Aktivitas</th>
                                <th class="text-center">NIDN</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Jenis Peran</th>
                                <th class="text-center">Prodi</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">#</th>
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
    <script src="{{ asset('js/plugins/phpjs/php.js') }}"></script>
    <script>
        let dataTable;
        jQuery(function() {
            dataTable = jQuery("#dataTable").DataTable({
                iDisplayLength: 15,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('feeder.pembimbingPenguji.index') }}",
                    data: function (d) {
                        d.search = jQuery("#search").val();
                        d.status = jQuery("#filter-status").val();
                        d.jenis = jQuery("#filter-tipe").val();
                    }
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                order: [[4, 'asc']],
                columns: [
                    { data: null, orderable: false },
                    { data: "semester" },
                    { data: "id_aktivitas" },
                    { data: "nidn_dosen" },
                    { data: "nama_dosen" },
                    { data: "jenis", className: 'text-center', 
                        mRender: function (data, type, row) {
                            if (row.jenis == 1) {
                                return 'Pembimbing';
                            } else if (row.jenis == 2 ) {
                                return 'Penguji';
                            } else {
                                return '';
                            }
                        }
                    },
                    { data: "jenjang", className: 'text-center', orderable: false,
                        mRender: function (data, type, row) {
                            return `${row.jenjang} ${row.nama_jurusan}`;
                        }
                    },
                    { data: "status_error", className: 'text-center', orderable: false,
                        mRender: function (data, type, row) {
                            var html = ``;
                            if (row.status_error == 1) {
                                html = `<span class="badge px-2 py-1 bg-success js-tooltip-enabled" data-bs-toggle="tooltip" data-bs-title="Sukses"><i class="fa fa-info-circle"></i></span>`;
                            } else if (row.status_error == 0) {
                                html = `<span class="badge px-2 py-1 bg-warning js-tooltip-enabled" data-bs-toggle="tooltip" data-bs-title="Belum Diproses"><i class="fa fa-info-circle"></i></span>`;
                            } else {
                                html = `<span class="badge px-2 py-1 bg-danger js-tooltip-enabled" data-bs-toggle="tooltip" data-bs-title="${row.keterangan}"><i class="fa fa-info-circle"></i></span>`;
                            }

                            return html;
                        }
                    },
                    { data: null, orderable: false, className: 'text-end text-nowrap',
                        mRender: function (data, type, row) {
                            var html = ``;
                            if (row.status_error != 1) {
                                html = `
                                    <button type="button" class="btn btn-sm btn-danger" data-id="${row.id}" onclick="removeItem(${row.id})">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning text-white" id="btn_sync_${row.id}" data-id="${row.id}" data-jenis="${row.jenis}" onclick="syncItem(this)">
                                        Kirim Data Ke Feeder
                                    </button>
                                `;
                            }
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

            jQuery("#filter-status,#filter-tipe").change(function() {
                dataTable.ajax.reload();
            });

            jQuery("#btnAmbilDataPembimbing").click(function() {
                var btnSubmit = Ladda.create(document.querySelector('#btnAmbilDataPembimbing'));

                Swal.fire({
                    title: 'Anda yakin melakukan proses ambil data pembimbing aktivitas mahasiswa ?',
                    icon: 'warning',
                    showCancelButton: true,
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: "{{ route('feeder.pembimbingPenguji.ambilData.pembimbing') }}",
                            beforeSend: function() {
                                btnSubmit.start();
                            },
                            data: {
                                _token: GICILAB.csrfToken,
                                offset: 500,
                            },
                            type: "post",
                            dataType: "json",
                            success: function(res) {
                                console.log(res);
                                if (res.meta.status == 'success') {
                                    Swal.fire({
                                        title: 'Berhasil',
                                        text: res.meta.message,
                                        icon: 'success'
                                    }).then(function() {
                                        dataTable.ajax.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: res.meta.message,
                                        icon: 'error'
                                    });
                                }
                            },
                            complete: function(e) {
                                btnSubmit.stop();
                            },
                            error: function(err) {
                                btnSubmit.stop();
                                console.log(err);
                                if (err.status == 422) {
                                    let msg = '';
                                    jQuery.each(err.responseJSON.errors, function(i,
                                        error) {
                                        msg += `${error[0]} <br/>`;
                                    });

                                    if (msg == '') {
                                        Swal.fire('Error!', 'Trouble Connection.',
                                            'error');
                                    } else {
                                        Swal.fire('Error!', msg, 'error');
                                    }
                                } else {
                                    Swal.fire('Error!', err.responseJSON.message,
                                        'error');
                                }
                            }
                        });
                    }
                });
            });

            jQuery("#btnAmbilDataPenguji").click(function() {
                var btnSubmit = Ladda.create(document.querySelector('#btnAmbilDataPenguji'));

                Swal.fire({
                    title: 'Anda yakin melakukan proses ambil data penguji aktivitas mahasiswa ?',
                    icon: 'warning',
                    showCancelButton: true,
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: "{{ route('feeder.pembimbingPenguji.ambilData.penguji') }}",
                            beforeSend: function() {
                                btnSubmit.start();
                            },
                            data: {
                                _token: GICILAB.csrfToken,
                                offset: 500,
                            },
                            type: "post",
                            dataType: "json",
                            success: function(res) {
                                console.log(res);
                                if (res.meta.status == 'success') {
                                    Swal.fire({
                                        title: 'Berhasil',
                                        text: res.meta.message,
                                        icon: 'success'
                                    }).then(function() {
                                        dataTable.ajax.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: res.meta.message,
                                        icon: 'error'
                                    });
                                }
                            },
                            complete: function(e) {
                                btnSubmit.stop();
                            },
                            error: function(err) {
                                btnSubmit.stop();
                                console.log(err);
                                if (err.status == 422) {
                                    let msg = '';
                                    jQuery.each(err.responseJSON.errors, function(i,
                                        error) {
                                        msg += `${error[0]} <br/>`;
                                    });

                                    if (msg == '') {
                                        Swal.fire('Error!', 'Trouble Connection.',
                                            'error');
                                    } else {
                                        Swal.fire('Error!', msg, 'error');
                                    }
                                } else {
                                    Swal.fire('Error!', err.responseJSON.message,
                                        'error');
                                }
                            }
                        });
                    }
                });
            });

            jQuery("#btnKirimKeFeeder").click(function() {
                var btnSubmit = Ladda.create(document.querySelector('#btnKirimKeFeeder'));

                Swal.fire({
                    title: 'Anda yakin melakukan sinkron data pembimbing/penguji aktivitas mahasiswa ke feeder ?',
                    icon: 'warning',
                    showCancelButton: true,
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: `{{ route('feeder.pembimbingPenguji.kirimFeeder') }}`,
                            beforeSend: function() {
                                btnSubmit.start();
                            },
                            data: {
                                _token: GICILAB.csrfToken,
                            },
                            type: "post",
                            dataType: "json",
                            success: function(res) {
                                console.log(res);
                                if (res.meta.status == 'success') {
                                    Swal.fire({
                                        title: 'Berhasil',
                                        text: res.meta.message,
                                        icon: 'success'
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: res.meta.message,
                                        icon: 'error'
                                    });
                                }
                            },
                            complete: function(e) {
                                btnSubmit.stop();
                            },
                            error: function(err) {
                                btnSubmit.stop();
                                console.log(err);
                                if (err.status == 422) {
                                    let msg = '';
                                    jQuery.each(err.responseJSON.errors, function(i,
                                        error) {
                                        msg += `${error[0]} <br/>`;
                                    });

                                    if (msg == '') {
                                        Swal.fire('Error!', 'Trouble Connection.',
                                            'error');
                                    } else {
                                        Swal.fire('Error!', msg, 'error');
                                    }
                                } else {
                                    Swal.fire('Error!', err.responseJSON.message,
                                        'error');
                                }
                            }
                        });
                    }
                });
            });
        });

        window.syncItem = function(e) {
            var data = $(e).data();

            var btn = Ladda.create(document.querySelector('#btn_sync_' + data.id));
            $.ajax({
                url: `/admin/feeder/pembimbing-penguji/${data.id}/sync-item`,
                beforeSend: function() {
                    btn.start();
                },
                data: {
                    _token: GICILAB.csrfToken,
                    id: data.id,
                    jenis: data.jenis,
                },
                type: 'post',
                dataType: 'json',
                success: function(res) {
                    if (res.meta.status == 'success') {
                        Swal.fire({
                            title: 'Berhasil',
                            text: res.meta.message,
                            icon: 'success'
                        }).then(function() {
                            dataTable.ajax.reload(null, false);
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: res.meta.message,
                            icon: 'error'
                        });
                    }
                },
                complete: function(e) {
                    btn.stop();
                },
                error: function(err) {
                    btn.stop();
                    console.log(err);
                    if (err.status == 422) {
                        let msg = '';
                        jQuery.each(err.responseJSON.errors, function(i, error) {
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

        function removeItem(id) {
            Swal.fire({
                title: 'Yakin hapus data ini ?',
                icon: 'warning',
                showCancelButton: true,
                allowOutsideClick: false
            }).then((result) => {
                if (result.value) {
                    jQuery.ajax({
                        type: 'POST',
                        url: `/admin/feeder/pembimbing-penguji/${id}`,
                        data: {
                        _method: 'DELETE',
                        _token: GICILAB.csrfToken,
                    },
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    dataTable.ajax.reload(null, false);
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
