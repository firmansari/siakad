@extends('layouts.backend')

@section('title', 'User Mahasiswa')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="User Mahasiswa" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Aktifkan Mahasiswa
            </a>
            <a href="javascript:void(0)" class="btn btn-outline-primary d-none" data-bs-toggle="modal" data-bs-target="#mAddPerAngkatan" id="btnAdd2">
                <i class="fa fa-fw fa-plus"></i> Aktifkan Mahasiswa Per Angkatan
            </a>
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                </div>
                <div class="table-responsive pb-2">
                    <table class="table table-hover table-bordered w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 10px;">No</th>
                                <th class="text-center">Username</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Tanggal Lahir</th>
                                <th class="text-center">Lokasi Kampus</th>
                                <th class="text-center">Status</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('admin.user.mhs._create')
    @include('admin.user.mhs._create_bulk')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    let dataTable;
    let dataPermission = [];
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 30,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.usermhs.data') }}",
                type: 'post',
                data: function (d) {
                    d._token = GICILAB.csrfToken;
                    d.search = jQuery("#search").val();
                },
                complete: function (e) {
                    dataPermission = e.responseJSON.permission;
                    if (e.responseJSON.permission.add) {
                        jQuery("#btnAdd").removeClass('d-none');
                        jQuery("#btnAdd2").removeClass('d-none');
                    }
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                if (oSettings.json.permission.reset && row.priv_admin != 'Y') {
                    var btn = `
                        <button type="button" class="btn btn-sm btn-alt-primary js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Reset Password"
                            data-title="Reset Password" data-btntext="Reset" data-cmd="reset" data-row="${row.DT_RowId}" onclick="userAction(this)">
                            <i class="fa fa-lock me-2"></i> Reset Password
                        </button>
                    `;

                    jQuery("td:last", nRow).prepend(btn);
                }
            },
            order: [[1, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "username" },
                { data: "name" },
                { data: "email" },
                { data: "dob", className: 'text-nowrap', orderable: false },
                { data: "lokasi_text", className: 'text-center', orderable: false },
                { data: "status", className: 'text-center', orderable: false },
                { data: null, width: 10, className: 'text-end text-nowrap', orderable: false,  
                    mRender: function (data, type, row) {
                        var html = `
                            <button type="button" class="btn btn-sm btn-alt-secondary js-bs-tooltip-enabled" 
                                data-bs-toggle="tooltip" 
                                title="Lihat User" data-row="${row.DT_RowId}" onclick="showInfoDetail(this)">
                                <i class="fa fa-search"></i>
                            </button>
                        `;
                        return html;
                    }
                }
            ],
            aoColumnDefs: [
                {
                    aTargets: [1, 2, 3],
                    mRender: function(data, type, row) {
                        return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")","i"),"<span class=\"text-warning font-weight-bold\">$1</span>") : "";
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
    });

    var userAction = function (ev) {
        var data = jQuery(ev).data();
        var tr = ("#" + data.row);
        var data_table = dataTable.row(tr).data();

        console.log(data);

        if (data.cmd == 'edit') {

        } else {
            confirmmsg = `Yakin Reset Password ${data_table.name} (${data_table.username}) ?`;

            Swal.fire({
                title: data.title,
                text: confirmmsg,
                showCancelButton: true, 
                confirmButtonText: data.btntext,
                preConfirm: (e) => {
                    var btnConfirm = Ladda.create(document.querySelector('button.swal2-confirm'));
                    btnConfirm.start();
                    return jQuery.ajax({
                        type: 'post',
                        url: `/admin/pengaturan/user-admin/${data_table.id}/update-command`,
                        data: {
                            _token: GICILAB.csrfToken,
                            type: data.cmd
                        },
                        dataType: 'json',
                        success: function (res) {
                            btnConfirm.stop();
                            return res;
                        },
                        error: function (ev, t, n) {
                            btnConfirm.stop();
                            Swal.fire('Error!', 'Trouble Connection', 'error');
                        }
                    })
                },
                allowOutsideClick: () => false
            }).then((result) => {
                if (result.value) {
                    res = result.value;
                    if (res.meta.status == 'success') {
                        Swal.fire('Berhasil', res.meta.message, 'success');
                        if (data.onmodal) {
                            jQuery(data.onmodal).modal('hide');
                        }
                        dataTable.ajax.reload(null, false);
                    } else {
                        Swal.fire('Error!', res.status.message)
                    }
                }
            });
        }
    }
</script>
@endsection