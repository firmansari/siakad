@extends('layouts.backend')

@section('title', 'Grup Pengguna')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Grup Pengguna" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah Grup Pengguna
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
                <div class="table-responsive pb-2">
                    <table class="table table-hover table-bordered w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 10px;">No</th>
                                <th class="text-center">Nama Grup</th>
                                <th class="text-center text-nowrap" width="80">Jumlah User</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('admin.roles._create')
    @include('admin.roles._edit')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    let dataTable;
    jQuery(function() {
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 60,
            processing: false,
            serverSide: true,
            deferLoading: 0,
            ajax: {
                url: "{{ route('admin.roles.index') }}",
                data: function(d) {
                    d.search = jQuery("#search").val();
                }
            },
            order: [
                [1, 'asc']
            ],
            fnRowCallback: function(nRow, row, iDisplayIndex) {
                var oSettings = this.fnSettings();
                $("td:first", nRow).html(oSettings._iDisplayStart + iDisplayIndex + 1);
                
                if (oSettings.json.permission.edit && !row.is_admin) {
                    var btn = `<button data-toggle="modal" data-placement="top" title="Edit" data-bs-toggle="modal" data-bs-target="#mEdit" data-row="row_${row.id}" 
                        class="btn btn-alt-secondary btn-sm js-tooltip-enabled" title="" data-original-title="Edit">
                        <i class="fa fa-edit mr-2"></i> Edit
                    </button>`;
                    jQuery("td:last .btn-group", nRow).append(btn);
                }
                if (oSettings.json.permission.remove && !row.is_admin) {
                    var btn = `<button type="button" class="btn btn-sm btn-alt-danger js-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Grup Pengguna" 
                        data-id="${row.id}" onclick="groupAction(this)" data-cmd="remove" data-confirmtitle="Hapus Group?" data-confirmmsg="${row.name}">
                        <i class="fa fa-trash"></i>
                    </button>`;
                    jQuery("td:last .btn-group", nRow).append(btn);
                }
                if (oSettings.json.permission.permission) {
                    var btn = `
                    <a href="/admin/pengaturan/roles/${row.id}" class="btn btn-sm btn-alt-primary btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Pengaturan Permission">
                        <i class="fa fa-lock"></i>
                    </a>`;
                    jQuery("td:last", nRow).append(btn);
                }
            },
            columns: [
                {data: "DT_RowIndex",orderable: false,width: 10},
                {data: "name"},
                {data: "total_user",className: 'text-center'},
                {data: null},
            ],
            aoColumnDefs: [
                {
                    aTargets: [1],
                    mRender: function(data, type, row) {
                        return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")",
                                "i"),
                            "<span class=\"text-info font-weight-bold\">$1</span>") : "";
                    }
                },
                {
                    aTargets: [3],
                    orderable: false,
                    className: 'text-end text-nowrap',
                    width: "80",
                    mRender: function(data, type, row) {
                        var html = `<div class="btn-group btn-group-sm mr-1"></div>`;
                        return html;
                    }
                },
                {
                    aTargets: "_all",
                    className: 'text-nowrap',
                    orderable: false,
                    mRender: function(data, type, row) {
                        return data ? data : "-"
                    }
                }
            ],
            drawCallback: function(oSetting) {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                if (oSetting._iDisplayLength > oSetting.fnRecordsDisplay()){$(".dataTables_paginate").hide()}else{$(".dataTables_paginate").show()}
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            dom: '<"toolbar"B>r<"table-responsive"t>ip',
            language: datatable_lang
        });

        dataTable.ajax.reload();

        jQuery("#btnSearch").click(function() {dataTable.ajax.reload();});

        jQuery("#search").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTable.ajax.reload();
                e.preventDefault();
            }
        });
    });

    function groupAction(e) {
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
                        url: `/admin/pengaturan/roles/${data.id}`,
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