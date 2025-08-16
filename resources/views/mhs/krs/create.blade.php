@extends('layouts.default')
@section('title', 'Isi KRS')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="student" title="Isi KRS">
        <li class="breadcrumb-item">
            <a href="{{ route('krs.index') }}">KRS</a>
        </li>
    </x-title>
    <div class="row g-0 flex-md-grow-1">
        <div class="col-md-4 col-lg-5 col-xl-3 order-md-1 bg-body-dark">
            <div class="content px-3">
                <div class="d-md-none push">
                  <button type="button" class="btn w-100 btn-alt-primary" data-toggle="class-toggle" data-target="#side-content" data-class="d-none">
                    Lihat Kurikulum
                  </button>
                </div>
  
                <div id="side-content" class="d-none d-md-block push">
                    @if ($kurikulum)
                        <div class="content-heading py-1">Kurikulum : {{ $kurikulum->nm_kurikulum_sp }}</div>
                        <div id="accordion_kurikulum" role="tablist" aria-multiselectable="true">
                            @foreach ($listMatkul as $item)
                            <div class="block block-rounded mb-2">
                                <div class="block-header block-header-default" role="tab" id="accordion_kurikulum_h{{ $item['id'] }}">
                                    <a class="fw-semibold" data-bs-toggle="collapse" data-bs-parent="#accordion_kurikulum" href="#accordion_kurikulum_q{{ $item['id'] }}" aria-expanded="true" aria-controls="accordion_kurikulum_q{{ $item['id'] }}">{{ $item['name'] }}</a>
                                </div>
                                <div id="accordion_kurikulum_q{{ $item['id'] }}" class="collapse" role="tabpanel" aria-labelledby="accordion_kurikulum_h{{ $item['id'] }}" data-bs-parent="#accordion_kurikulum">
                                    <div class="block-content px-1">
                                        <ol>
                                            @foreach ($item['items'] as $row)
                                            <li class="small">{{ $row['kode_mk'] }} - {{ $row['nm_mk'] }}</li>
                                            @endforeach
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-8 col-lg-7 col-xl-9 order-md-0">
            <div class="content content-full">
                <div class="block block-rounded">
                    <div class="block-content">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th class="text-nowrap" width="100">Nama</th><td class="text-nowrap">: {{ $mahasiswa->nm_mhs }}</td>
                                    <th class="text-nowrap" width="100">Program Studi</th><td class="text-nowrap">: {{ $mahasiswa->prodi }}</td>
                                </tr>
                                <tr>
                                    <th class="text-nowrap">NIM</th><td class="text-nowrap">: {{ $mahasiswa->nim }}</td>
                                    <th class="text-nowrap">Jenjang</th><td class="text-nowrap">: {{ $mahasiswa->jenjang }}</td>
                                </tr>
                                <tr>
                                    <th class="text-nowrap">Tempat, Tanggal Lahir</th><td class="text-nowrap">: {{ $mahasiswa->tmp_lahir }}, {{ $mahasiswa->tgl_lahir }}</td>
                                    <th class="text-nowrap">Tahun Masuk</th><td class="text-nowrap">: {{ $mahasiswa->thn_masuk }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Mata Kuliah Tersedia</h3>
                    </div>
                    <form id="frmStoreKrs" action="{{ route('krs.store') }}" method="post">
                        @csrf
                        <div class="block-content">
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" placeholder="Cari Mata Kuliah..." name="search" id="searchMK" value="">
                                <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover w-100" id="dataTableMasterKrs">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="text-center"></th>
                                            <th>No</th>
                                            <th class="">Kelas</th>
                                            <th class="">Mata Kuliah</th>
                                            <th class="text-center">SKS</th>
                                            <th class="">Program Studi</th>
                                            <th class="">Dosen Pengampu</th>
                                            <th class="">Jadwal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="8" class="py-4 text-center">
                                                Mata Kuliah KRS belum tersedia.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="block-content bg-body-light py-2 px-3">
                            <table class="table table-sm table-condensed table-borderless">
                                <tr><th class="text-nowrap text-end" width="100%">Maksimal SKS</th><td class="text-nowrap text-end">: 24 SKS</td></tr>
                                <tr><th class="text-nowrap text-end">Total SKS Dipilih</th><td class="text-nowrap text-end">: <span id="total_sks_dipilih">0</span> SKS</td></tr>
                            </table>
                        </div>
                        <div class="block-content block-content-full bg-body-light">
                            <button type="submit" class="btn btn-alt-primary btn-lg" id="btnSubmit">Submit</button>
                            <a href="{{ route('krs.index') }}" class="btn btn-alt-secondary btn-lg">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script type="text/javascript">
    let totalSKSDipilih = 0;
    const makSKS = 24;
    let dataTableMasterKrs;
    let dataKrsSelected = [];
    let urlData = '{{ route('krs.data') }}';
    jQuery(function() {
        dataTableMasterKrs = jQuery("#dataTableMasterKrs").DataTable({
            processing: true,
            scrollY: '345px',
            scrollCollpase: true,
            scrollX: true,
            paging: false,
            ajax: {
                url: `${urlData}`,
                type: 'post', 
                data: function (d) {
                    d._token = GICILAB.csrfToken;
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:eq(1)", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            ordering: false,
            columns: [
                { data: null, 
                    mRender: function(data, type, row) {
                        var html = `<div class="space-y-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="chkpilih_${ row.id_mk }" name="kls[]"
                                    value="${ row.id_kls }"
                                    data-id="${ row.id_kls}"
                                    data-sks="${ row.sks }"
                                    onchange="itemChecked(this)">    
                            </div>
                        </div>`;
                        return html;
                    }
                },
                { data: null },
                { data: "nm_kls" },
                { data: "nm_mk", 
                    mRender: function(data, type, row) {
                        var html = `${data} <br />
                        <span class="badge bg-secondary">${row.kode_mk}</span>`;
                        return html;
                    }
                },
                { data: "sks", className: 'text-center' },
                { data: "prodi" },
                { data: null,  
                    mRender: function (data, type, row) {
                        var html = ``;
                        if (row.dosen.length > 0) {
                            row.dosen.forEach(function(dosen) {
                                html += `${dosen.nama} <br/>`;
                            });
                        }
                        return html;
                    }
                },
                { data: null,
                    mRender: function (data, type, row) {
                        var html = ``;
                        if (row.jadwal.length > 0) {
                            row.jadwal.forEach(function(jadwal) {
                                html += `${jadwal.hari}, <br/> ${jadwal.jam_mulai} s/d ${jadwal.jam_akhir}`;
                            });
                        }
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

        jQuery("#mMasterKrs").on('hidden.bs.modal', function (e) {

        }).on('shown.bs.modal', function (e) {
            dataTableMasterKrs.search(jQuery("#searchMK").val()).draw();
        });

        dataTableMasterKrs.draw();

        jQuery("#btnSearch").click(function() {
            dataTableMasterKrs.search(jQuery("#searchMK").val()).draw();
        });
        jQuery("#searchMK").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTableMasterKrs.search(this.value).draw();

                e.preventDefault();
            }
        });

        jQuery("#total_sks_dipilih").html(`${totalSKSDipilih}`);


        var btnSubmit = Ladda.create(document.querySelector('#frmStoreKrs button[type="submit"]'));
        jQuery("#frmStoreKrs").ajaxForm({
            beforeSubmit: function (arr, $form, options) {
            },
            beforeSend: function () {
                btnSubmit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success').then(function() {
                        window.location = "{{ route('krs.index') }}";
                    });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnSubmit.stop();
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

        jQuery("#btnSubmit").click(function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Anda yakin submit KRS ini ?',
                text: 'Harap perhatikan mata kuliah yang dipilih.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Submit',
            }).then((result) => {
                if (result.isConfirmed) {
                    jQuery("#frmStoreKrs").submit();
                }
            });
        });
        
    });


    var itemChecked = (e) => {
        var status = 0;

        var data = jQuery(e).data();
        let isItemChecked = jQuery(e).is(':checked');

        console.log(data);

        if (isItemChecked) {

            if (parseInt(totalSKSDipilih) >= parseInt(makSKS)) {
                Swal.fire(`Anda tidak bisa menambah lagi, karena SKS yang Anda pilih sudah mencapai maksimal : ${makSKS} sks`);
                jQuery(e).prop('checked', false);
            } else {
                status = 1;
                
            }
        } else {
            status = 2;
        }

        if (status == 1) {
            const found = dataKrsSelected.some(el => el === data.id);
            if (!found) dataKrsSelected.push(data.id);

            totalSKSDipilih += data.sks;
        } else if (status == 2) {
            dataKrsSelected = dataKrsSelected.filter(function(el) {
                return el != data.id
            });
            totalSKSDipilih -= data.sks;
        }

        jQuery("#total_sks_dipilih").html(`${totalSKSDipilih}`);
    }
</script>
@endsection