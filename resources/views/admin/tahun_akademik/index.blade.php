@extends('layouts.backend')

@section('title', 'Set Tahun Akademik')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}" >
@endsection

@section('content')
    <x-title type="admin" title="Set Tahun Akademik" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah
            </a>
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-striped table-sm w-100" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Tahun</th>
                                <th class="text-center">Semester</th>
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
    <script>
        let dataTable;
        jQuery(function() {
            dataTable = jQuery("#dataTable").DataTable({
                iDisplayLength: 50,
                processing: true,
                serverSide: true,
                ordering: false,
                ajax: {
                    url: "{{ route('admin.tahunAkademik.index') }}",
                    data: function (d) {},
                    complete: function (e) { }
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                order: [[1, 'asc']],
                columns: [
                    { data: null, orderable: false, width: 10 },
                    { data: "tahun", className: 'text-center' },
                    { data: "tahun" }
                ],
                aoColumnDefs: [
                    {
                        aTargets: [2],
                        className: 'text-center',
                        mRender: function (data, type, row) {
                            var cssGanjil = (row.tahun == row.tahun_aktif && row.semester == 1) ? `primary` : `outline-secondary`;
                            var disableGanjil = (row.tahun == row.tahun_aktif && row.semester == 1) ? `disabled` : ``;
                            var cssGenap = (row.tahun == row.tahun_aktif && row.semester == 2) ? `primary` : `outline-secondary`;
                            var disableGenap = (row.tahun == row.tahun_aktif && row.semester == 2) ? `disabled` : ``;

                            var html = `
                                <button class="btn js-bs-tooltip-enabled btn-${cssGanjil}" ${disableGanjil} data-bs-toggle="tooltip" title="Update Ke Semester ${row.tahun} Ganjil"
                                    data-confirm_title="Set Tahun Akademik" 
                                    data-confirm_msg="Update Ke Semester ${row.tahun} Ganjil ?" 
                                    onclick="itemAction(this)" data-id="${row.tahun}1">GANJIL</button>
                                <button class="btn js-bs-tooltip-enabled btn-${cssGenap}" ${disableGenap} data-bs-toggle="tooltip" title="Update Ke Semester ${row.tahun} Genap"
                                    data-confirm_title="Set Tahun Akademik" 
                                    data-confirm_msg="Update Ke Semester ${row.tahun} Genap ?" 
                                    onclick="itemAction(this)" data-id="${row.tahun}2">GENAP</button>
                            `;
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

            jQuery('#btnAdd').click(function() {
                Swal.fire({
                    title: 'Tambah Data',
                    text: 'Anda Yakin Menambahkan Data Tahun Akademik ?',
                    showCancelButton: 'text',
                    confirmButtonText: 'Ya'
                }).then((result) => {
                    if (result.value) {
                        Dashmix.layout('header_loader_on');

                        const params = {
                            _token: GICILAB.csrfToken
                        };

                        return fetch(`{{ route('admin.tahunAkademik.store') }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(params)
                        })
                        .then(response => response.json())
                        .then(response => {
                            Dashmix.layout('header_loader_off');
                            if (response.meta.status == 'success') {
                                Swal.fire('Berhasil!', response.meta.message, 'success');
                                dataTable.ajax.reload();
                            } else {
                                Swal.fire('Error!', response.meta.message, 'error');
                            }
                        })
                        .catch(err => {
                            Dashmix.layout('header_loader_off');
                            Swal.fire('Error!', 'Trouble Connection.', 'error');
                            console.log(err);
                        });
                    }
                });
            });
        });

        var itemAction = function (e) {
            var data = jQuery(e).data();

            Swal.fire({
                title: data.confirm_title,
                text: data.confirm_msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya',
            }).then((result) => {
                if (result.value) {
                    Dashmix.layout('header_loader_on');

                    const params = {
                        _token: GICILAB.csrfToken,
                    };

                    return fetch(`{{ route('admin.tahunAkademik.index') }}/${data.id}/update`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(params)
                    })
                    .then(response => response.json())
                    .then(response => {
                        Dashmix.layout('header_loader_off');
                        if (response.meta.status == 'success') {
                            Swal.fire('Berhasil!', response.meta.message, 'success');
                            dataTable.ajax.reload();
                        } else {
                            Swal.fire('Error!', response.meta.message, 'error');
                        }
                    })
                    .catch(err => {
                        Dashmix.layout('header_loader_off');
                        Swal.fire('Error!', 'Trouble Connection.', 'error');
                        console.log(err);
                    });
                }
            });
        }
    </script>
@endsection