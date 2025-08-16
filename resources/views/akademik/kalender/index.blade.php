@extends('layouts.akademik')
@section('title', 'Kalender Akademik')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
<x-title type="akademik" title="Kalender Akademik" />
<div class="bg-body-extra-light">
    <div class="content content-full py-3">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
            <i class="fa fa-fw fa-plus"></i> Tambah Kegiatan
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
            <div class="table-responsive mt-2 mb-3">
                <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="8">No</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Mulai</th>
                            <th class="text-center">Akhir</th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@include('akademik.kalender._create')
@include('akademik.kalender._edit')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let dataTable;
    let dataPermission = [];
    jQuery(function() {
        Dashmix.helpersOnLoad('js-flatpickr');

        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 50,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.kalender.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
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
                    var btn = `<button data-toggle="modal" data-placement="top" title="Edit" data-bs-toggle="modal" data-bs-target="#mEdit" data-row="row_${row.id}" 
                        class="btn btn-alt-secondary btn-sm js-tooltip-enabled" title="" data-original-title="Edit">
                        <i class="fa fa-edit mr-2"></i> Edit
                    </button>`;
                    jQuery("td:last .btn-group", nRow).append(btn);
                }
                if (oSettings.json.permission.remove) {
                    var btn = `<button type="button" class="btn btn-sm btn-alt-danger js-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Kalender Akademik" 
                        data-id="${row.id}" onclick="itemAction(this)" data-cmd="remove" data-confirmtitle="Hapus Kalender Akademik?" data-confirmmsg="${row.keterangan}">
                        <i class="fa fa-trash"></i>
                    </button>`;
                    jQuery("td:last .btn-group", nRow).append(btn);
                }
            },
            order: [[3, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "thn_ajar" },
                { data: "keterangan" },
                { data: "mulai" },
                { data: "selesai" },
                { data: null },
            ],
            aoColumnDefs: [
                {
                    aTargets: [5],
                    orderable: false,
                    width: 80,
                    className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `<div class="btn-group btn-group-sm mr-1"></div>`;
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

        jQuery("#btnSearch").click(function() {dataTable.ajax.reload();});

        jQuery("#search").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTable.ajax.reload();
                e.preventDefault();
            }
        });
    });

    function itemAction(e) {
        let data = jQuery(e).data();

        if (data.cmd == 'remove') {
            Swal.fire({
                title: `${data.confirmtitle}`,
                text: `${data.confirmmsg}`,
                icon: 'warning',
                confirmButtonText: 'Ya, Hapus',
                showCancelButton: true
            }).then((result) => {
                if (result.value) {
                    jQuery.ajax({
                        url: `/akademik/kalender-akademik/${data.id}`,
                        type: 'post',
                        data: {
                            _token: GICILAB.csrfToken,
                            _method: 'delete',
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
    }
</script>
@endsection