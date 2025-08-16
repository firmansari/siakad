<div class="modal" id="mEdit" tabindex="-1" role="dialog" aria-labelledby="mEdit" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Edit Mata Kuliah</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmEdit" action="" method="POST">
                    <input type="hidden" name="_token" id="_tokenEdit" value="">
                    <input type="hidden" name="_method" id="_methodEdit" value="POST">
                    <div class="block-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="kode_mk" class="form-label">Kode Mata Kuliah <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="kode_mk" id="kode_mk_edit" required max="20">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="nm_mk" class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nm_mk" id="nm_mk_edit" required max="200">
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="id_sms" class="form-label">Program Studi Pengampu <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_sms" id="id_sms_edit">
                                <option value="">Pilih Program Studi</option>
                                @foreach ($prodis as $row)
                                    <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="jns_mk" class="form-label">Jenis Mata Kuliah <span class="text-danger">*</span></label>
                                    <select class="form-select" name="jns_mk" id="jns_mk_edit" required>
                                        <option value="">Pilih Jenis Mata Kuliah</option>
                                        @foreach ($jenis_mk as $row)
                                            <option value="{{ $row->kode }}">{{ $row->keterangan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="kel_mk" class="form-label">Kelompok Mata Kuliah</label>
                                    <select class="form-select" name="kel_mk" id="kel_mk_edit">
                                        <option value="">Pilih Kelompok Mata Kuliah</option>
                                        @foreach ($kelompok_mk as $row)
                                            <option value="{{ $row->kode }}">{{ $row->keterangan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_mk" class="form-label">SKS Mata Kuliah <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="sks_mk" id="sks_mk_edit" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_tm" class="form-label">SKS Tatap Muka</label>
                                    <input type="number" class="form-control" name="sks_tm" id="sks_tm_edit">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_prak" class="form-label">SKS Praktikum</label>
                                    <input type="number" class="form-control" name="sks_prak" id="sks_prak_edit" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_prak_lap" class="form-label">SKS Praktek Lapangan</label>
                                    <input type="number" class="form-control" name="sks_prak_lap" id="sks_prak_lap_edit" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_sim" class="form-label">SKS Simulasi</label>
                                    <input type="number" class="form-control" name="sks_sim" id="sks_sim_edit" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="metode_pelaksanaan_kuliah" class="form-label">Metode Kuliah</label>
                                    <input type="text" class="form-control" name="metode_pelaksanaan_kuliah" id="metode_pelaksanaan_kuliah_edit" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="a_sap" class="form-label text-nowrap">Ada SAP</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="a_sap_edit" name="a_sap">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="a_silabus" class="form-label text-nowrap">Ada Silabus</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="a_silabus_edit" name="a_silabus">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="a_bahan_ajar class="form-label text-nowrap">Ada Bahan Ajar</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="a_bahan_ajar_edit" name="a_bahan_ajar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="acara_prak" class="form-label text-nowrap">Ada Acara Praktek</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="acara_prak_edit" name="acara_prak">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="a_diktat" class="form-label text-nowrap">Ada Diktat</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="a_diktat_edit" name="a_diktat">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_mulai_efektif" class="form-label">Tanggal Mulai Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_mulai_efektif" id="tgl_mulai_efektif_edit" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_akhir_efektif" class="form-label">Tanggal Selesai Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_akhir_efektif" id="tgl_akhir_efektif_edit" >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-alt-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">

    jQuery(function() {

        jQuery("#mEdit").on('hidden.bs.modal', function() {
            
        }).on('shown.bs.modal', function(e) {
            var tr = ("#" + jQuery(e.relatedTarget).data().row);
            var data = dataTable.row(tr).data();
            var urlAction = `/admin/data-master/mata-kuliah/${data.id}`;

            console.log(data);

            jQuery("#frmEdit").attr('action', urlAction);
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("#_methodEdit").val('PUT');
            jQuery("#kode_mk_edit").focus();

            jQuery(e.currentTarget).find("input[name='kode_mk']").val(data.kode_mk);
            jQuery(e.currentTarget).find("input[name='nm_mk']").val(data.nm_mk);
            jQuery(e.currentTarget).find("select[name='id_sms']").val(data.id_sms);
            jQuery(e.currentTarget).find("select[name='jns_mk']").val(data.jns_mk);
            jQuery(e.currentTarget).find("select[name='kel_mk']").val(data.kel_mk);
            jQuery(e.currentTarget).find("input[name='sks_mk']").val(data.sks_mk);
            jQuery(e.currentTarget).find("input[name='sks_tm']").val(data.sks_tm);
            jQuery(e.currentTarget).find("input[name='sks_prak']").val(data.sks_prak);
            jQuery(e.currentTarget).find("input[name='sks_prak_lap']").val(data.sks_prak_lap);
            jQuery(e.currentTarget).find("input[name='sks_sim']").val(data.sks_sim);
            jQuery(e.currentTarget).find("input[name='metode_pelaksanaan_kuliah']").val(data.metode_pelaksanaan_kuliah);
            jQuery(e.currentTarget).find("input[name='a_sap']").prop('checked', data.a_sap ? true : false);
            jQuery(e.currentTarget).find("input[name='a_silabus']").prop('checked', data.a_silabus ? true : false);
            jQuery(e.currentTarget).find("input[name='a_bahan_ajar']").prop('checked', data.a_bahan_ajar ? true : false);
            jQuery(e.currentTarget).find("input[name='acara_prak']").prop('checked', data.acara_prak ? true : false);
            jQuery(e.currentTarget).find("input[name='a_diktat']").prop('checked', data.a_diktat ? true : false);
            jQuery(e.currentTarget).find("input[name='tgl_mulai_efektif']").val(data.tgl_mulai_efektif);
            jQuery(e.currentTarget).find("input[name='tgl_akhir_efektif']").val(data.tgl_akhir_efektif);
        });

        var btnEdit = Ladda.create(document.querySelector('#frmEdit button[type="submit"]'));
        jQuery("#frmEdit").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnEdit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTable.ajax.reload();
                            jQuery('#mEdit').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnEdit.stop();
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
    });
</script>
@endpush