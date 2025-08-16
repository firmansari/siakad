@extends('layouts.backend')

@section('title', 'User Admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="User Admin" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah User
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
                                <th class="text-center">Roles</th>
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
    @include('admin.user._create')
    @include('admin.user._info')
    @include('admin.user._edit')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let dataTable;
    let dataPermission = [];
    var showFormEdit = false;
    jQuery(function() {
        Dashmix.helpers('bs-tooltip');
        Dashmix.helpersOnLoad('js-flatpickr');

        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 30,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.user.data') }}",
                type: 'post',
                data: function (d) {
                    d._token = GICILAB.csrfToken;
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
                if (oSettings.json.permission.reset && row.priv_admin != 'Y') {
                    var btn = `
                        <button type="button" class="btn btn-sm btn-alt-primary js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Reset Password"
                            data-btntext="Reset" data-cmd="reset" data-row="${row.DT_RowId}" onclick="userAction(this)">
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
                { data: "dob", orderable: false },
                { data: "roles" },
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
                },
                {
                    aTargets: [5],
                    orderable: false,
                    mRender: function (data, type, row) {
                        let item ='';
                        data.forEach(function(role) {
                            item += (item ? '<br/>' : '') + `${role}`;
                        });
                        return item;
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

        jQuery("#btnSearch").click(function() {dataTable.ajax.reload();});

        jQuery("#search").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTable.ajax.reload();
                e.preventDefault();
            }
        });

        jQuery("#btnDownload").on('click', function() {
            shareToFileXlsGeneral(dataTable, "Data User Admin")
        });
        jQuery("#btnPdf").on('click', function() {
            shareToFilePdfGeneral(dataTable, "Data User Admin")
        });
        jQuery('#btnTable').on("click", function(e) {
            GenerateModalShowhideColumn(dataTable);
        });


        jQuery("#mInfo").on('hidden.bs.modal', function (e) {
            if (showFormEdit) {
                jQuery("#mEdit").modal('show', jQuery('#mInfo .btnUbah'));
            }
        })
    });

    var showInfoDetail = function (ev) {
        var tr = ("#" + jQuery(ev).data().row);
        var data = dataTable.row(tr).data();

        if (data != null) {
            jQuery('.cap_name').html(data.name);
            jQuery('.cap_email').html(data.email);
            jQuery('.cap_username').html(data.username);
            jQuery('.cap_status').html(data.status);
            jQuery('.cap_lokasi').html(data.lokasi_text);
            jQuery('.cap_dob').html(data.dob);
            jQuery('.cap_created_at').html(data.created_at);
            jQuery('.cap_updated_at').html(data.updated_at);

            var itemRole = '';
            data.roles.forEach(function(role) {
                itemRole += `<div class="badge bg-primary me-1 mt-1 py-2 px-2">${role}</div>`;
            });
            jQuery('.cap_roles').html(itemRole);

            var itemProdi = '';
            data.prodis.forEach(function (prodi) {
                itemProdi += `<span class="text-black fs-5 modal_label d-block">${prodi.jenjang} ${prodi.nm_lemb}</span>`
            });
            jQuery('.cap_prodis').html(itemProdi);

            showFormEdit = false;

            jQuery("#mInfo .btnRemove").data({
                row: jQuery(ev).data().row,
                cmd: 'remove',
                btntext: 'Hapus',
                title: 'Hapus User ?',
                onmodal: '#mInfo'
            });

            jQuery("#mInfo .btnBlock").data({
                row: jQuery(ev).data().row,
                cmd: (data.is_active == 0 ? 'unblock' : 'block'),
                btntext: (data.is_active == 0 ? 'Unblock' : 'Block'),
                title: (data.is_active == 0 ? 'Aktifkan' : 'Non Aktifkan'),
                onmodal: '#mInfo'
            });

            jQuery("#mInfo .btnUbah").data({
                row: jQuery(ev).data().row,
                cmd: 'edit'
            });

            var currentTarget = jQuery("#mInfo");

            if (dataPermission.edit) {
                currentTarget.find('.btnUbah').removeClass('d-none');
            } else {
                currentTarget.find('.btnUbah').addClass('d-none');
            }

            if (dataPermission.remove && data.priv_admin != 'Y') {
                currentTarget.find('.btnRemove').removeClass('d-none');
            } else {
                currentTarget.find('.btnRemove').addClass('d-none');
            }

            if (dataPermission.block && data.priv_admin != 'Y') {
                currentTarget.find('.btnBlock').removeClass('d-none');
            } else {
                currentTarget.find('.btnBlock').addClass('d-none');
            }

            jQuery("#mInfo").modal('show', ev);
        }
    }

    var userEdit = function (e) {
        showFormEdit = true;
        jQuery("#mInfo").modal('hide');
    }

    var userAction = function (ev) {
        var data = jQuery(ev).data();
        var tr = ("#" + data.row);
        var data_table = dataTable.row(tr).data();

        if (data.cmd == 'edit') {
            showFormEdit = true;
            jQuery("#mInfo").modal('hide');
        } else {
            confirmmsg = `${data_table.name} (${data_table.username})`;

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
            })
        }
    }
</script>
@endsection