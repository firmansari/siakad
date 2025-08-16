@extends('layouts.akademik')

@section('title', 'Kaprodi')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Kaprodi" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mAddKaprodi" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah Data
            </a>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Program Studi</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Mulai</th>
                                <th class="text-center">Selesai</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.kaprodi._create')
    @include('akademik.kaprodi._edit')
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        let dataTable;
        jQuery(function() {
            dataTable = jQuery("#dataTable").DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('akademik.kaprodi.index') }}",
                    data: function (d) {
                        d.search = jQuery("#search").val();
                    }
                },
                fnRowCallback: function (nRow, row, iDisplayLength) {
                    var oSettings = this.fnSettings();
                    jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
                },
                ordering: false,
                columns: [
                    { data: null, width: 10 },
                    { data: "prodi_id", 
                        mRender: function (data, type, row) {
                            var html = `${row.prodi.jenjang} ${row.prodi.nm_lemb}`;

                            return html;
                        }
                    },
                    { data: "nama" },
                    { data: "semester_mulai", className: 'text-center' },
                    { data: "semester_selesai", className: 'text-center' },
                    { data: null, className: 'text-end text-nowrap', width: 80,
                        mRender: function (data, type, row) {
                            var html = ''

                            var btnEdit = `<button type="button" class="btn btn-sm btn-alt-primary js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Edit Kaprodi"
                                data-row="${row.DT_RowId}" onclick="itemAction(this)">
                                    <i class="fa fa-pencil-alt"></i>
                                </button>`;

                            html = `<div class="btn-group">
                                ${btnEdit}
                                </div>`;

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
        });

        var itemAction = function (e) {
            var tr = ("#" + jQuery(e).data().row);
            var data = dataTable.row(tr).data();
            var currentTarget = jQuery("#mEditKaprodi");
            currentTarget.data("row", jQuery(e).data().row);

            var urlAction = `/akademik/kaprodi/${data.id}`;
            jQuery("#frmEdit").attr('action', urlAction);
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("#_methodEdit").val('PUT');

            jQuery("#prodi_id_edit").val(data.prodi_id).trigger('change');
            jQuery("#nama_edit").val(data.nama);
            jQuery("#semester_mulai_edit").val(data.semester_mulai);
            jQuery("#semester_selesai_edit").val(data.semester_selesai);

            currentTarget.modal('show', e);
        }
    </script>
@endsection