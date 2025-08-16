@extends('layouts.backend')

@section('title', 'Skala Penilaian')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Skala Penilaian" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah
            </a>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <select class="form-select" name="filter-prodi" id="filter-prodi">
                            <option value="">Pilih Prodi</option>
                            @foreach ($prodis as $row)
                                <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Program Studi</th>
                                <th class="text-center">Nilai Huruf</th>
                                <th class="text-center">Nilai Indeks</th>
                                <th class="text-center">Bobot Minimum</th>
                                <th class="text-center">Bobot Maksimum</th>
                                <th class="text-center">Tanggal Mulai Efektif</th>
                                <th class="text-center">Tanggal Selesai Efektif</th>
                                <th></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('admin.skala_nilai._create')
    @include('admin.skala_nilai._edit')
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
            iDisplayLength: 30,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.skalaNilai.index') }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                    d.prodi = jQuery("#filter-prodi").val();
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

                var btnEdit = ``;
                if (oSettings.json.permission.edit) {
                    btnEdit = `<button type="button" class="btn btn-sm btn-alt-primary js-bs-tooltip-enabled" data-bs-toggle="tooltip" 
                        title="Edit Skala Nilai" data-row="${row.DT_RowId}" onclick="editAction(this)">
                        <i class="fa fa-pencil-alt"></i>
                    </button>`;
                }
                var btnRemove = '';
                if (oSettings.json.permission.remove) {
                    btnRemove = `<button type="button" class="btn btn-sm btn-alt-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" 
                        title="Hapus Skala Nilai" data-id="${row.id}" onclick="remove(this)">
                        <i class="fa fa-trash"></i>
                    </button>`;
                }
                var btns = `<div class="btn-group">${btnEdit}${btnRemove}</div>`;
                jQuery("td:last", nRow).prepend(btns);
            },
            ordering: false,
            columns: [
                { data: null },
                { data: "nama_prodi" },
                { data: "nilai_huruf", className: 'text-center' },
                { data: "nilai_indeks", className: 'text-center' },
                { data: "bobot_nilai_min", className: 'text-center' },
                { data: "bobot_nilai_maks", className: 'text-center' },
                { data: "tgl_mulai_efektif" },
                { data: "tgl_akhir_efektif" },
                { data: null }
            ],
            aoColumnDefs: [
                {
                    aTargets: [8],
                    className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = ``;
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

        jQuery("#filter-prodi").change(function () {
            dataTable.ajax.reload();
        });
    });

    var remove = function(e) {
        var data = jQuery(e).data();

        console.log(data);
        Swal.fire({
            title: 'Anda yakin hapus data ini ?',
            showCancelButton: true,
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/admin/data-master/skala-nilai/${data.id}`,
                    data: {
                        _token: GICILAB.csrfToken,
                        _method: 'DELETE',
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil!', res.meta.message, 'success')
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
                })
            }
        });
    }
</script>
@endsection
