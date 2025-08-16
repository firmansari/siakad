<div class="modal" id="mListDosen" tabindex="-1" role="dialog" aria-labelledby="mListDosen" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Data Dosen</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <div class="table-responsive pb-3">
                        <table class="table table-hover table-bordered table-sm w-100" id="dataPenugasan">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center" width="10">No</th>
                                    <th class="text-center">NIDN</th>
                                    <th class="text-center">Nama Dosen</th>
                                    <th class="text-center">SKS</th>
                                    <th class="text-center">Jml Rencana Tatap Muka</th>
                                    <th class="text-center">Jml Realisasi Tatap Muka</th>
                                    <th class="text-center">Jenis Evaluasi</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    let dataPenugasan;
    jQuery(function() {
        dataPenugasan = jQuery("#dataPenugasan").DataTable({
            processing: true,
            ajax: {
                url: "{{ route('akademik.kelasKuliah.data.penugasan') }}"
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[2, 'asc']],
            columns: [
                { data: null, orderable: false, width: 10 },
                { data: "nidn" },
                { data: "nm_sdm", className: 'text-nowrap' },
                { data: null, orderable: false, width: 60,
                    mRender: function (data, type, row) {
                        var html = `<input type="number" style="width: 80px;" class="form-control" minlength="0" name="sks_subs_tot" id="sks_subs_tot_${row.id}" value="{{ $item->sks_mk }}">`;
                        return html;
                    }
                },
                { data: null, orderable: false, 
                    mRender: function (data, type, row) {
                        var html = `<input type="number" class="form-control" name="jml_tm_renc" id="jml_tm_renc_${row.id}" min="0" >`;
                        return html;
                    }
                },
                { data: null, orderable: false, 
                    mRender: function (data, type, row) {
                        var html = `<input type="number" class="form-control" name="jml_tm_real" id="jml_tm_real_${row.id}" min="0" >`;
                        return html;
                    }
                },
                { data: null, orderable: false, className: 'text-nowrap text-center', 
                    mRender: function (data, type, row) {
                        var html = `Evaluasi Akademik`;
                        return html;
                    }
                },
                { data: null, orderable: false, className: 'text-nowrap text-end',
                    mRender: function (data, type, row) {
                        var html = `<button class="btn btn-sm btn-outline-primary btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Pilih ${row.nm_sdm}" data-row="${row.DT_RowId}" onclick="pilihDosen(this)">
                            <i class="fa fa-check"></i> Pilih
                        </button>`;
                        return html;
                    }
                }
            ],
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            language: datatable_lang
        });
    });

    var pilihDosen = (e) => {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataPenugasan.row(tr).data();

        var sks = jQuery(`#sks_subs_tot_${data.id}`).val();
        var jml = jQuery(`#jml_tm_renc_${data.id}`).val();
        var jmlReal = jQuery(`#jml_tm_real_${data.id}`).val();

        if (sks == '' || jml == '') {
            Swal.fire('Error!', 'SKS dan Jumlah Rencana Tatap Muka harus diisi', 'error');
        } else {
            jQuery.ajax({
                url: "{{ route('akademik.kelasKuliah.store.pengajaran', $item->id_kls) }}",
                type: 'post',
                data: {
                    _token: GICILAB.csrfToken,
                    id_reg_ptk: data.id,
                    sks_subst_tot: sks,
                    jml_tm_renc: jml,
                    jml_tm_real: jmlReal
                },
                dataType: 'json',
                success: function (res) {
                    if (res.meta.status == 'success') {
                        Swal.fire('Berhasil', res.meta.message, 'success')
                            .then(function() {
                                dataTableDosen.ajax.reload();
                                jQuery("#mListDosen").modal('hide');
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
    }
</script>
@endpush