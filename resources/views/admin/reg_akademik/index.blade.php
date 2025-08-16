@extends('layouts.backend')

@section('title', 'Registrasi Akademik')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Registrasi Akademik" />
    <div class="content pt-3">
        <div class="row">
            <div class="col-md-12">
                <div class="block block-rounded">
                    <div class="block-content">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                                </div>
                            </div>
                        </div>
                        <form id="frmStore" action="{{ route('akademik.registrasi.store') }}" method="POST">
                            @csrf
                            <div class="row mb-2">
                                <div class="col-md-12">
                                    <div class="d-flex">
                                        <button type="button" class="btn btn-danger" id="btnDelete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <div class="d-flex ms-2">
                                            <div class="input-group">
                                                <input type="text" class="form-control js-flatpickr" placeholder="Tanggal Pendaftaran" name="tgl_masuk_sp" id="tgl_masuk_sp">
                                                <button type="submit" id="btnSave" class="btn btn-primary">
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive pb-2">
                                <table class="table table-hover table-bordered table-striped w-100" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th class="text-center">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="checkAll">
                                                </div>
                                            </th>
                                            <th class="text-center" style="width: 80px;">No</th>
                                            <th class="text-center">NIM</th>
                                            <th class="text-center">Nama Mahasiswa</th>
                                            <th class="text-center">Jenis Pendaftaran</th>
                                            <th class="text-center">Jalur Pendaftaran</th>
                                            <th class="text-center">Program Studi</th>
                                            <th class="text-center">Lokasi</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
    <script>
        let dataTable;
        let dataRemove = [];
        var dataProdi = {{ Js::from($prodis) }}
        var dataJalur = {{ Js::from($jalurMasuk) }}
        jQuery(function() {
            Dashmix.helpersOnLoad('js-flatpickr');
            dataTable = jQuery("#dataTable").DataTable({
                iDisplayLength: 50,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.regAkademik.index') }}",
                    data: function (d) {
                        d.search = jQuery("#search").val();
                    },
                    complete: function (e) {}
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:eq(1)", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                order: [[2, 'asc']],
                columns: [
                    { data: null, orderable: false, width: 10 },
                    { data: null, orderable: false, width: 10 },
                    { data: "nim" },
                    { data: "nm_mhs" },
                    { data: null, orderable: false },
                    { data: null, orderable: false },
                    { data: null, orderable: false },
                    { data: "lokasi", orderable: false }
                ],
                aoColumnDefs: [
                    {
                        aTargets: [0],
                        mRender: function (data, type, row) {
                            var html = `<div class="form-check">
                                <input class="form-check-input check-item" type="checkbox" value="${row.id_pd}" name="id_pd[]" 
                                    data-id="${row.id_pd}"
                                    onchange="itemChecked(this)">
                            </div>
                            `;
                            return html;
                        }
                    },
                    {
                        aTargets: [4],
                        mRender: function (data, type, row) {
                            var html = `<select class="form-select form-select-sm" name="id_jns_daftar[]">
                                <option value="1">Peserta Didik Baru</option>
                            </select>`;
                            return html;
                        }
                    },
                    {
                        aTargets: [5],
                        mRender: function (data, type, row) {
                            var options = '';
                            dataJalur.forEach(function(item){
                                options += `<option value="${item.id_jalur_masuk}">${item.nm_jalur_masuk}</option>`;
                            });
                            var html = `<select class="form-select form-select-sm" name="id_jalur_masuk[]">
                                ${options}
                            </select>`;

                            return html;
                        }
                    },
                    {
                        aTargets: [6],
                        mRender: function (data, type, row) {
                            var options = '';

                            dataProdi.forEach(function(item) {
                                options += `<option value="${item.id_sms}">${item.nama_prodi}</option>`;
                            });

                            var html = `<select class="form-select form-select-sm" name="id_sms[]">
                                <option value="">-- Tentukan Prodi --</option>
                                ${options}
                            </select>`;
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

            var btnSubmit = Ladda.create(document.querySelector('#frmStore button[type="submit"]'));
            jQuery("#frmStore").ajaxForm({
                beforeSubmit: function (arr, $form, options) {},
                beforeSend: function () {
                    btnSubmit.start();
                },
                dataType: 'json',
                success: function (e) {
                    if (e.meta.status == 'success') {
                        Swal.fire('Berhasil!', e.meta.message, 'success');
                        dataTable.ajax.reload();
                    } else {
                        Swal.fire('Error!', e.meta.message, 'error');
                    }
                },
                complete: function (e) {
                    btnSubmit.stop();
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

            jQuery("#btnDelete").click(function() {
                if (dataRemove.length > 0) {
                    Swal.fire({
                        title: 'Anda yakin menghapus data ?',
                        text: '',
                        icon: 'warning',
                        confirmButtonText: 'Ya',
                        showCancelButton: true,
                    })
                    .then((result) => {
                        if (result.value) {
                            const data = {
                                _token: GICILAB.csrfToken,
                                id_pd: dataRemove
                            };

                            fetch("{{ route('admin.regAkademik.delete') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(data),
                            })
                            .then((response) => response.json())
                            .then((data) => {
                                if (data.meta.status == 'success') {
                                    Swal.fire('Success', data.meta.message, 'success');
                                    dataTable.ajax.reload();
                                } else {
                                    Swal.fire('Error!', data.meta.message, 'error');
                                }
                            })
                            .error((err) => {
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
                            });
                        }
                    });
                } else {
                    Swal.fire('Error!', 'Data tidak ada yang dipilih', 'error');
                }
            });

            jQuery("#checkAll").change(function() {
                let isChecked = jQuery(this).is(':checked');
                jQuery('.check-item').prop('checked', isChecked);

                jQuery('.check-item').each(function(){
                    let isItemChecked = jQuery(this).is(':checked');
                    let val = jQuery(this).val();

                    if (isItemChecked) {
                        const found = dataRemove.some(el => el === val);
                        if (!found) dataRemove.push(val);
                    } else {
                        dataRemove = dataRemove.filter(function(el) {
                            return el != val
                        });
                    }
                });
            });
        });

        var itemChecked = (e) => {
            var data = jQuery(e).data();
            let isItemChecked = jQuery(e).is(':checked');

            if (isItemChecked) {
                const found = dataRemove.some(el => el === data.id);
                if (!found) dataRemove.push(data.id);
            } else {
                dataRemove = dataRemove.filter(function(el) {
                    return el != data.id
                });
            }
        }
    </script>
@endsection