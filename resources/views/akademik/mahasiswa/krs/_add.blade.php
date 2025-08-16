<div class="modal" id="mKrsAdd" tabindex="-3" role="dialog" aria-labelledby="mKrsAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah KRS</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmStoreKrs" action="{{ route('akademik.mahasiswa.storeKrs', [$mahasiswa->id_pd]) }}" method="post">
                    @csrf
                    <div class="block-content">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" placeholder="Cari Mata Kuliah..." name="search" id="searchMK" value="">
                            <button type="button" id="btnSearchKrs" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <select class="form-select" id="filter-prodi-krs">
                                    <option value="">Pilih Prodi</option>
                                    @foreach ($dataProdi as $row)
                                        <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" id="filter-lokasi-krs">
                                    <option value="">Pilih Lokasi Kampus</option>
                                    @foreach ($dataLokasi as $row)
                                        <option value="{{ $row->kode }}">{{ $row->lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover table-bordered table-striped w-100" id="dataTablePilihKrs">
                                <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th class="text-center" style="width: 10px;">No</th>
                                        <th class="text-center">Kelas</th>
                                        <th class="text-center">Mata Kuliah</th>
                                        <th class="text-center">SKS</th>
                                        <th class="text-center">Program Studi</th>
                                        <th class="text-center">Dosen Pengempu</th>
                                        <th class="text-center">Jadwal</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <div class="block-content bg-body-light py-2 px-3">
                        <table class="table table-sm table-condensed table-borderless">
                            <tr><th class="text-nowrap text-end" width="100%">Maksimal SKS</th><td class="text-nowrap text-end">: 24 SKS</td></tr>
                            <tr><th class="text-nowrap text-end">Total SKS Dipilih</th><td class="text-nowrap text-end">: <span id="total_sks_dipilih">0</span> SKS</td></tr>
                        </table>
                        <input type="hidden" name="kelas" id="kelas" value="" />
                    </div>
                    <div class="block-content block-content-full bg-body text-end">
                        <button type="submit" class="btn btn-alt-primary btn-lg">Submit</button>
                        <button type="button" class="btn btn-alt-secondary btn-lg" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script>
    let dataTablePilihKrs;
    let totalSKSDipilih = 0;
    const makSKS = 24;
    let dataKrsSelected = [];
    
    jQuery(function() {

        jQuery("#mKrsAdd").on('hidden.bs.modal', function (e) {

        }).on('shown.bs.modal', function (e) {
            dataTablePilihKrs.search(jQuery("#searchMK").val()).draw();
        });

        dataTablePilihKrs = jQuery("#dataTablePilihKrs").DataTable({
            processing: true,
            serverSide: true,
            scrollY: '345px',
            scrollCollpase: true,
            scrollX: true,
            paging: false,
            ordering: false,
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataKelas', $mahasiswa->id_pd) }}",
                data: function (d) {
                    d.search = jQuery("#searchMK").val();
                    d.id_sms = jQuery("#filter-prodi-krs").val();
                    d.lokasi = jQuery("#filter-lokasi-krs").val();
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:eq(1)", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null, orderable: false, 
                    mRender: function (data, type, row) {
                        const foundKey = dataKrsSelected.some(el => el === row.id_kls);
                        var checked = foundKey ? 'checked' : '';
                        var html = `<div class="space-y-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="chkpilih_${ row.id_mk }" name="kls[]"
                                    value="${ row.id_kls }"
                                    data-id="${ row.id_kls}"
                                    data-sks="${ row.sks }"
                                    onchange="itemChecked(this)" ${checked}>    
                            </div>
                        </div>`;
                        return html;
                    }
                },
                { data: null, orderable: false },
                { data: "nm_kls", orderable: false, className: 'text-center' },
                { data: "nm_mk", orderable: false, 
                    mRender: function (data, type, row) {
                        var html = `${data} <br/> 
                        <span class="badge bg-secondary">${row.kode_mk}</span>`;
                        return html;
                    }
                },
                { data: "sks", orderable: false, className: 'text-center' },
                { data: "prodi", orderable: false },
                { data: null, orderable: false, 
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
                { data: null, orderable: false, 
                    mRender: function (data, type, row) {
                        var html = ``;
                        if (row.jadwal.length > 0) {
                            row.jadwal.forEach(function(jadwal) {
                                html += `${jadwal.hari}, <br/> <span class="fs-6">${jadwal.jam_mulai} s/d ${jadwal.jam_akhir}</span>`;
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

        jQuery("#btnSearch").click(function() {
            dataTablePilihKrs.ajax.reload();
            //dataTablePilihKrs.search(jQuery("#searchMK").val()).draw();
        });

        jQuery("#searchMK").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                //dataTablePilihKrs.search(this.value).draw();
                dataTablePilihKrs.ajax.reload();

                e.preventDefault();
            }
        });

        jQuery('#filter-prodi-krs,#filter-lokasi-krs').change(function(){
            dataTablePilihKrs.ajax.reload();
        });

        var btnSubmit = Ladda.create(document.querySelector('#frmStoreKrs button[type="submit"]'));
        jQuery("#frmStoreKrs").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnSubmit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            jQuery("#mKrsAdd").modal('hide');
                            dataTableKrs.ajax.reload();
                        });
                    //window.location.reload();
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
                    Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                }
            } 
        });
    });

    var itemChecked = (e) => {
        var status = 0;

        var data = jQuery(e).data();
        let isItemChecked = jQuery(e).is(':checked');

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

        jQuery("#kelas").val(dataKrsSelected.join(','));
    }
</script>    
@endpush