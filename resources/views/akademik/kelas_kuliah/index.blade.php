@extends('layouts.akademik')

@section('title', 'Kelas Perkuliahan')

@section('aside')
    @include('akademik.kelas_kuliah._filter')
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Kelas Perkuliahan" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            @can('data.kelaskuliah.create')
            <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah Kelas
            </a>
            @endcan
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Kelas..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i> Filter Data</button>
                    <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                    {{-- <button type="button" id="btnPdf" class="btn btn-secondary"><i class="fa fa-print"></i></button>
                    <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button> --}}
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama Kelas</th>
                                <th class="text-start">Mata Kuliah</th>
                                <th class="text-center">Dosen Pengajar</th>
                                <th class="text-center">Peserta Kelas</th>
                                <th class="text-center">Lingkup</th>
                                <th class="text-center">Mode Kuliah</th>
                                <th class="text-center">Lokasi</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.kelas_kuliah._create')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let dataTable;
    jQuery(function() {
        Dashmix.helpersOnLoad('js-flatpickr');
        dataTable = jQuery("#dataTable").DataTable({
            iDisplayLength: 30,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.kelasKuliah.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                    d.semester = jQuery('input[name=filter_semester]:checked').val()
                    d.prodi = jQuery('input[name=filter_prodi]:checked').val()
                },
                complete: function (e) {
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[1, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "nm_kls" },
                { data: "nm_mk", orderable: false, 
                    mRender: function (data, type, row) {
                        var html = `${data} <br/>
                        <span class="small">${row.kode_mk}</span>`;
                        return html;
                    }
                },
                { data: "dosen", orderable: false, 
                    mRender: function (data, type, row) {
                        var html = ``;
                        data.forEach(function(item) {
                            html += `<span class="badge bg-secondary px-2 me-1 mb-1">${item.nm_sdm}</span>`;
                        });
                        return html;
                    }
                },
                { data: "total_peserta", className: 'text-center', orderable: false },
                { data: "lingkup_text", className: 'text-center', orderable: false },
                { data: "mode_text", className: 'text-center', orderable: false },
                { data: "lokasi", className: 'text-center', orderable: false },
                { data: null, className: 'text-end text-nowrap', orderable: false,
                    mRender: function (data, type, row) {
                        var btnDelete = '';

                        @can('data.kelaskuliah.delete')
                        btnDelete = `<button class="btn btn-sm btn-outline-danger btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Kelas Perkuliahan" data-row="${row.DT_RowId}" 
                            data-id="${row.id}" data-nm_kls="${row.nm_kls}" data-nm_mk="${row.nm_mk}" onclick="hapus(this)">
                            <i class="fa fa-trash"></i>
                        </button>`;
                        @endcan

                        var html = `
                        <a href="/akademik/kelas-kuliah/${row.id}" class="btn btn-sm btn-outline-info btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Lihat Kelas Perkuliahan" data-row="${row.DT_RowId}" onclick="tableDetail(this)">
                            <i class="fa fa-search"></i>
                        </a>
                        ${btnDelete}`;
                        return html;
                    }
                }
            ],
            aoColumnDefs: [
                {
                    aTargets: [1],
                    mRender: function (data, type, row) {
                        return (data) ? data.replace(new RegExp("(" + $('#search').val() + ")","i"),"<span class=\"text-warning fw-bold\">$1</span>") : "";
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

        jQuery('input[name=filter_prodi]').change(function(){
            dataTable.ajax.reload();
        });
        jQuery('input[name=filter_semester]').change(function(){
            dataTable.ajax.reload();
        });
    });

    var hapus = (e) => {
        let data = jQuery(e).data();
        console.log(data);

        Swal.fire({
            html: `Yakin hapus kelas <u>${data.nm_kls}</u>, Mata Kuliah <u>${data.nm_mk}</u> ?`,
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/akademik/kelas-kuliah/${data.id}`,
                    data: {
                        _method: 'DELETE',
                        _token: GICILAB.csrfToken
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
                            Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                        }
                    }
                });
            }
        })
    }
</script>
@endsection