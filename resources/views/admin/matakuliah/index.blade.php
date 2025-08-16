@extends('layouts.backend')

@section('title', 'Mata Kuliah')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('aside')
    @include('admin.matakuliah._filter')
@endsection

@section('content')
    <x-title type="admin" type="admin" title="Mata Kuliah" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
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
                    <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i>Filter Data</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                </div>
                <div id="divFilter"></div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Kode MK</th>
                                <th class="text-center">Nama MK</th>
                                <th class="text-center">SKS</th>
                                <th class="text-center">Program Studi</th>
                                <th class="text-center">Jenis MK</th>
                                <th class="text-center">Kelompok MK</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('admin.matakuliah._create')
    @include('admin.matakuliah._info')
    @include('admin.matakuliah._edit')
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
            Dashmix.helpersOnLoad('js-flatpickr');
            
            dataTable = jQuery("#dataTable").DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.mataKuliah.index') }}",
                    data: function (d) {
                        d.search = jQuery("#search").val();
                        d.prodi = jQuery('input[name=filter_prodi]:checked').val();
                        d.jenis = jQuery('input[name=filter_jenis]:checked').val();
                        d.kelompok = jQuery('input[name=filter_kelompok]:checked').val();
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

                },
                ordering: false,
                columns: [
                    { data: null },
                    { data: "kode_mk" },
                    { data: "nm_mk", className: 'text-nowrap' },
                    { data: "sks_mk", className: "text-center" },
                    { data: "nama_prodi" },
                    { data: "jenis_mk", className: 'text-nowrap' },
                    { data: "kelompok_mk" },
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
                        aTargets: [7],
                        className: 'text-end text-nowrap',
                        mRender: function (data, type, row) {
                            var html = `<button type="button" class="btn btn-sm btn-alt-secondary js-bs-tooltip-enabled" data-bs-toggle="tooltip" 
                                title="Lihat Mata Kuliah" data-row="${row.DT_RowId}" onclick="showInfo(this)">
                                <i class="fa fa-search"></i>
                            </button>`;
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

            jQuery("#btnDownload").on('click', function() {
                shareToFileXlsGeneral(dataTable, "Mata Kuliah")
            });
            jQuery("#btnPdf").on('click', function() {
                shareToFilePdfGeneral(dataTable, "Mata Kuliah")
            });
            jQuery('#btnTable').on("click", function(e) {
                GenerateModalShowhideColumn(dataTable);
            });

            jQuery("#mInfo").on('hidden.bs.modal', function (e) {
                if (showFormEdit) {
                    jQuery("#mEdit").modal('show', jQuery('#mInfo .btnUbah'));
                }
            });
        });

        var showInfo = function(ev) {
            var tr = ("#" + jQuery(ev).data().row);
            var data = dataTable.row(tr).data();
            if (data != null) {
                jQuery('.cap_kode_mk').html(data.kode_mk);
                jQuery('.cap_nm_mk').html(data.nm_mk);
                jQuery('.cap_prodi').html(data.nama_prodi);
                jQuery('.cap_jenis_mk').html(data.jenis_mk);
                jQuery('.cap_kelompok_mk').html(data.kelompok_mk);
                jQuery('.cap_sks_mk').html(data.sks_mk);
                jQuery('.cap_sks_tm').html(data.sks_tm);
                jQuery('.cap_sks_prak').html(data.sks_prak);
                jQuery('.cap_sks_prak_lap').html(data.sks_prak_lap);
                jQuery('.cap_sks_sim').html(data.sks_sim);
                jQuery('.cap_metode_kuliah').html(data.metode_pelaksanaan_kuliah);
                jQuery('.cap_a_sap').html(`${data.a_sap ? '<i class="fa fa-check"></i>' : '<i class="fa fa-ban"></i>'}`);
                jQuery('.cap_a_silabus').html(`${data.a_silabus ? '<i class="fa fa-check"></i>' : '<i class="fa fa-ban"></i>'}`);
                jQuery('.cap_a_bahan_ajar').html(`${data.a_bahan_ajar ? '<i class="fa fa-check"></i>' : '<i class="fa fa-ban"></i>'}`);
                jQuery('.cap_acara_prak').html(`${data.acara_prak ? '<i class="fa fa-check"></i>' : '<i class="fa fa-ban"></i>'}`);
                jQuery('.cap_a_diktat').html(`${data.a_diktat ? '<i class="fa fa-check"></i>' : '<i class="fa fa-ban"></i>'}`);
                jQuery('.cap_tgl_mulai_efektif').html(data.tgl_mulai_efektif);
                jQuery('.cap_tgl_akhir_efektif').html(data.tgl_akhir_efektif);

                showFormEdit = false;

                jQuery("#mInfo .btnRemove").data({
                    row: jQuery(ev).data().row,
                    cmd: 'remove',
                    btntext: 'Hapus',
                    title: 'Hapus Data ?',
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

                if (dataPermission.remove) {
                    currentTarget.find('.btnRemove').removeClass('d-none');
                } else {
                    currentTarget.find('.btnRemove').addClass('d-none');
                }

                jQuery("#mInfo").modal('show', ev);
            }
        }

        var matkulEdit = function (e) {
            showFormEdit = true;
            jQuery("#mInfo").modal('hide');
        }

        var matkulAction = function (ev) {
            var data = jQuery(ev).data();
            var tr = ("#" + data.row);
            var data_table = dataTable.row(tr).data();

            if (data.cmd == 'edit') {
                showFormEdit = true;
                jQuery("#mInfo").modal('hide');
            } else {
                confirmmsg = `${data_table.kode_mk} (${data_table.nm_mk})`;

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
                            url: `/admin/data-master/mata-kuliah/${data_table.id}/update-command`,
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