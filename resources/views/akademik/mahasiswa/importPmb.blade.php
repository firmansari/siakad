@extends('layouts.akademik')

@section('title', 'Import Mahasiswa Baru dari PMB')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Import Mahasiswa Baru dari PMB">
        <li class="breadcrumb-item"><a href="{{ route('akademik.mahasiswa.index') }}">Mahasiswa</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="mb-4">

                </div>
            </div>
            <div class="block-content">
                <form id="frmStore" action="{{ route('akademik.mahasiswa.storeImportPmb') }}" method="POST">
                    @csrf
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <div class="d-flex">
                                <div class="d-flex ms-2">
                                    <div class="input-group">
                                        <input type="text" class="form-control js-flatpickr" placeholder="Tanggal Pendaftaran" name="tgl_masuk_sp" id="tgl_masuk_sp">
                                        <button type="submit" id="btnSave" class="btn btn-primary">
                                            <i class="fa fa-save"></i> Import Data
                                        </button>
                                        <a href="javascript:void(0)" class="btn btn-outline-primary" onclick="refreshData()">
                                            <i class="fa fa-fw fa-refresh"></i> Refresh Data
                                        </a>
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
                                        <input class="form-check-input" type="checkbox" id="checkAll">
                                    </th>
                                    <th class="text-center" style="width: 80px;">No</th>
                                    <th class="text-center">NIM</th>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Program Studi</th>
                                    <th class="text-center text-nowrap">Jenis Kelamin</th>
                                    <th class="text-center text-nowrap">Tempat Lahir</th>
                                    <th class="text-center text-nowrap">Tanggal Lahir</th>
                                    <th class="text-center">Agama</th>
                                    <th class="text-center">NISN</th>
                                    <th class="text-center">NIK</th>
                                    <th class="text-center">Kewarganegaraan</th>
                                    <th class="text-center text-nowrap">No HP</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center text-nowrap">Anak Ke</th>
                                    <th class="text-center text-nowrap">Jumlah Sodara</th>
                                    <th class="text-center text-nowrap">Status Nikah</th>
                                    <th class="text-center text-nowrap">Biaya Studi</th>
                                    <th class="text-center">Jalan</th>
                                    <th class="text-center">RT</th>
                                    <th class="text-center">RW</th>
                                    <th class="text-center text-nowrap">Desa / Kelurahan</th>
                                    <th class="text-center">Kodepos</th>
                                    <th class="text-center text-nowrap">Kecamatan ID</th>
                                    <th class="text-center text-nowrap">Status Tempat Tinggal</th>
                                    <th class="text-center text-nowrap">Biaya Kuliah Masuk</th>
                                    <th class="text-center text-nowrap">Nama Ayah</th>
                                    <th class="text-center text-nowrap">Pendidikan Ayah</th>
                                    <th class="text-center text-nowrap">Pekerjaan Ayah</th>
                                    <th class="text-center text-nowrap">Nama Ibu</th>
                                    <th class="text-center text-nowrap">Pendidikan Ibu</th>
                                    <th class="text-center text-nowrap">Pekerjaan Ibu</th>
                                    <th class="text-center text-nowrap">Asal Sekolah</th>
                                    <th class="text-center text-nowrap">Alamat Sekolah</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    let urlIndex = '{{ route('akademik.mahasiswa.index') }}';
    let urlDataTable = '{{ route('akademik.mahasiswa.data.pmb') }}';
    // @vite(['resources/js/pages/akademik/mahasiswa/pmb.js'])
</script>
<script>
    let dataTable;
    let dataRemove = [];

    jQuery(function() {
        Dashmix.helpersOnLoad('js-flatpickr');
        
        datatable_lang.emptyTable = `<p class="py-4 text-start fw-bold text-danger">Data belum tersedia.</p>`;

        dataTable = jQuery("#dataTable").DataTable({
            processing: true,
            ordering: false,
            ajax: {
                url: `${urlDataTable}`,
                type: 'POST',
                data: function (d) {
                    d._token = GICILAB.csrfToken;
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:eq(1)", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null, className: 'text-center',
                    mRender: function (data, type, row) {
                        var html = '';
                        if (row.is_import == 0) {
                            html = `<div class="form-check">
                                <input class="form-check-input check-item" type="checkbox" value="${row.nim}" name="nim[]" 
                                    data-id="${row.nim}"
                                    onchange="itemChecked(this)">
                            </div>`;
                        }
                        return html;
                    }
                },
                { data: null, orderable: false },
                { data: "nim" },
                { data: "nama", className: "text-nowrap" },
                { data: "prodi_nama", className: "text-nowrap" },
                { data: "jk" },
                { data: "tempat_lahir" },
                { data: "tanggal_lahir", className: "text-nowrap" },
                { data: "agama_id" },
                { data: "nisn" },
                { data: "no_ktp" },
                { data: "kewarganegaraan" },
                { data: "no_hp" },
                { data: "email" },
                { data: "anak_ke" },
                { data: "jml_sodara" },
                { data: "status_nikah" },
                { data: "id_biaya_studi" },
                { data: "jalan", className: 'text-nowrap' },
                { data: "rt" },
                { data: "rw" },
                { data: "dusun" },
                { data: "kodepos" },
                { data: "kec_name", className: 'text-nowrap', 
                    mRender: function (data, type, row) {
                        return `${data} <br/><span class="small">${row.kec_id}</span>`;
                    }
                },
                { data: "status_tempat_tinggal" },
                { data: "biaya_kuliah_masuk" },
                { data: "nama_ayah" },
                { data: "pendidikan_ayah_id" },
                { data: "pekerjaan_ayah_id" },
                { data: "nama_ibu_kandung" },
                { data: "pendidikan_ibu_id" },
                { data: "pekerjaan_ibu_id" },
                { data: "asal_sekolah" },
                { data: "alamat_sekolah" },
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
                console.log(err.responseJSON);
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

        jQuery("#btnRefresh").click(function() {
            dataTable.ajax.reload();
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

    function refreshData() {
        dataTable.ajax.reload();
    }
</script>
@endsection