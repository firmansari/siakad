@extends('layouts.backend')

@section('title', 'Daftar Mahasiswa Baru')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Feeder - Mahasiswa Baru" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary" id="btnAmbilData">
                <i class="fa fa-fw fa-download"></i> Ambil Data
            </a>
            <a href="javascript:void(0)" class="btn btn-info" id="btnKirimKeFeeder">
                <i class="fa fa-fw fa-upload"></i> Kirim Data Ke Feeder
            </a>
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded h-100" id="blockAmbilData" style="display: none;">
            <div class="block-content">
                <p>Data sedang diproses, mohon untuk menunggu... <i class="fa fa-circle-notch fa-spin"></i></p>
                <div class="d-flex justify-content-between pb-2 fw-bold">
                    <span id="spanProgress">0</span>
                    <span id="spanTotalData">100</span>
                </div>
                <div class="progress push" id="divProgress">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                        <span class="fs-sm fw-semibold">0%</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <select class="form-select" id="filter-status">
                            <option value="-1">Semua Status</option>
                            <option value="1">Belum Diproses</option>
                            <option value="2">Sukses</option>
                            <option value="3">Error</option>
                        </select>
                    </div>
                </div>
                <div class="table-responsive pb-2">
                    <table class="table table-hover table-bordered w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 10px;">No</th>
                                <th class="text-center">NIM</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">JK</th>
                                <th class="text-center">Lahir</th>
                                <th class="text-center">Nama Ibu Kandung</th>
                                <th class="text-center">Biaya Masuk Kampus</th>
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
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('feeder.mahasiswa.index') }}",
                        data: function (d) {
                        d.search = jQuery("#search").val();
                        d.status = jQuery("#filter-status").val();
                    },
                    complete: function (e) {

                    }
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                order: [[2, 'asc']],
                columns: [
                    { data: null, orderable: false },
                    { data: "nipd" },
                    { data: "nm_pd" },
                    { data: "jk", orderable: false },
                    { data: "tmpt_lahir", orderable: false,
                        mRender: function (data, type, row) {
                            return `${row.tmpt_lahir}, ${row.tgl_lahir}`;
                        }
                    },
                    { data: "nm_ibu_kandung" },
                    { data: "biaya_masuk_kuliah", className: 'text-end', orderable: false, 
                        mRender: function (data, type, row) {
                            return `${number_format(row.biaya_masuk_kuliah, 0, '.', ',')}`;
                        }
                    },
                    { data: "jenjang", orderable: false, className: 'text-nowrap',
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
                    { data: null, orderable: false, className: 'text-nowrap text-end',
                        mRender: function (data, type, row) {
                            var html = ``;
                            if (row.status_error != 1) {
                                html = `
                                    <button type="button" class="btn btn-sm btn-danger" data-id="${row.id}" onclick="removeItem(${row.id})">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-info" id="btn_sync_${row.id}"
                                        data-id="${row.id}" onclick="syncItem(this)">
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

            jQuery("#filter-status").change(function() {
                dataTable.ajax.reload();
            });

            jQuery("#btnAmbilData").click(function() {
                var btnSubmit = Ladda.create(document.querySelector('#btnAmbilData'));

                $.ajax({
                    url: "{{ route('feeder.mahasiswa.ambilData') }}",
                    beforeSend: function () {
                        btnSubmit.start();
                    },
                    data: {
                        _token: GICILAB.csrfToken,
                    },
                    type: "post",
                    dataType: "json",
                    success: function (res) {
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
                    complete: function (e) {
                        btnSubmit.stop();
                    },
                    error: function (err) {
                        btnSubmit.stop();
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
            });

            jQuery('#btnKirimKeFeeder').click(function() {

                var btnSubmit = Ladda.create(document.querySelector('#btnKirimKeFeeder'));

                Swal.fire({
                    title: 'Anda yakin melakukan sinkron data mahasiswa ke feeder ?',
                    icon: 'warning',
                    showCancelButton: true,
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: `{{ route('feeder.mahasiswa.kirimFeeder') }}`,
                            beforeSend: function () {
                                btnSubmit.start();
                            },
                            data: {
                                _token: GICILAB.csrfToken,
                            },
                            type: "post",
                            dataType: "json",
                            success: function (res) {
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
                            complete: function (e) {
                                btnSubmit.stop();
                            },
                            error: function (err) {
                                btnSubmit.stop();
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
            });
        });

        window.syncItem = function (e) {
            var data = $(e).data();

            var btn = Ladda.create(document.querySelector('#btn_sync_' + data.id));
            $.ajax({
                url: `/admin/feeder/mahasiswa/${data.id}/sync-item`,
                beforeSend: function () {
                    btn.start();
                },
                data: {
                    _token: GICILAB.csrfToken,
                    id: data.id
                },
                type: 'post',
                dataType: 'json',
                success: function (res) {
                    if (res.meta.status == 'success'){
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
                complete: function (e) {
                    btn.stop();
                },
                error: function (err) {
                    btn.stop();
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
                        url: `/admin/feeder/mahasiswa/${id}`,
                        data: {
                        _method: 'DELETE',
                        _token: GICILAB.csrfToken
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
                    })
                }
            })
        }

        function showProgress(id, progress, total = 100) {
            if (progress < 10) {
                progress = 20;
            }

            html = `<div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" 
                style="width: ${progress}%;" 
                aria-valuenow="${progress}" 
                aria-valuemin="0" 
                aria-valuemax="${total}">
                <span class="fs-sm fw-semibold">${progress}%</span>
            </div>`;
            $(`#${id}`).html(html);
            $("#spanProgress").html(progress);
            $("#spanTotalData").html(total);
        }

        function millisToMinutesAndSeconds(s) {
            var ms = s % 1000;
            s = (s - ms) / 1000;
            var secs = s % 60;
            s = (s - secs) / 60;
            var mins = s % 60;
            var hrs = (s - mins) / 60;

            return (hrs < 1 ? '' : hrs + ' Jam : ') + (mins < 1 ? '' : mins + ' Menit : ') + secs + ' detik';
        }


    </script>
@endsection