<x-app-modal id="mEdit" title="Edit Nilai" modalSize="modal-lg">
    <form id="frmEdit" action="" method="POST">
        <input type="hidden" name="_token" id="_tokenEdit" value="">
        <input type="hidden" name="_method" id="_methodEdit" value="POST">
        <input type="hidden" name="id_reg_pd" id="id_reg_pd" />
        <input type="hidden" name="id_sms" id="id_sms" value="{{ $item->id_sms }}" />
        <input type="hidden" name="id_smt" id="id_smt" value="{{ $item->id_smt }}" />
        <input type="hidden" name="id_mk" id="id_mk" value="{{ $item->id_mk }}" />
        <div class="block-content">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label d-block">NIM</label>
                        <span class="cap_nim">-</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label d-block">Nama Mahasiswa</label>
                        <span class="cap_nama">-</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label d-block">Jurusan</label>
                        <span class="cap_prodi">-</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="" class="form-label d-block">Angkatan</label>
                        <span class="cap_angkatan">-</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <h3 class="content-heading">Nilai</h3>
                    <div id="divKomponen">
                    </div>
                </div>
                <div class="col-md-6 border-start">
                    <h3 class="content-heading">Capaian Pembelajaran</h3>
                    <div id="divCP">
                        <div class="mb-4">
                            <label for="nilai_cp_1" class="form-label">Sikap</label>
                            <input type="number" class="form-control form-control-lg" value="" min="0.1" max="5" step="0.1" name="nilai_cp_1" id="nilai_cp_1" />
                        </div>
                        <div class="mb-4">
                            <label for="nilai_cp_2" class="form-label">Pengetahuan</label>
                            <input type="number" class="form-control form-control-lg" value="" min="0.1" max="5" step="0.1" name="nilai_cp_2" id="nilai_cp_2" />
                        </div>
                        <div class="mb-4">
                            <label for="nilai_cp_3" class="form-label">Keterampilan Umum</label>
                            <input type="number" class="form-control form-control-lg" value="" min="0.1" max="5" step="0.1" name="nilai_cp_3" id="nilai_cp_3" />
                        </div>
                        <div class="mb-4">
                            <label for="nilai_cp_4" class="form-label">Keterampilan Khusus</label>
                            <input type="number" class="form-control form-control-lg" value="" min="0.1" max="5" step="0.1" name="nilai_cp_4" id="nilai_cp_4" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <p class="fw-bold mb-1 fs-6">Kriteria Penilaian Capaian Pembelajaran :</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless">
                            <tr><td>0,00 - 0,99</td><td>: Sangat Kurang</td></tr>
                            <tr><td>1,00 - 1,99</td><td>: Kurang</td></tr>
                            <tr><td>2,00 - 2,99</td><td>: Cukup</td></tr>
                            <tr><td>3,00 - 3,99</td><td>: Baik</td></tr>
                            <tr><td>4,00 - 5,00</td><td>: Sangat Baik</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-alt-primary">Update</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
    <script type="text/javascript">
        var dataBobotEdit = {{ Js::from($bobot) }}
        jQuery(function() {
            jQuery("#mEdit").on('hidden.bs.modal', function (e) {
                jQuery(e.currentTarget).find("input").val('');
            }).on('shown.bs.modal', function (e) {
                jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
                let currentTarget = e.currentTarget;
                let tr = ("#" + jQuery(e.relatedTarget).data().row);
                let data = dataTableMhs.row(tr).data();
                var urlAction = `/akademik/nilai/${data.id_kls}`;
                jQuery("#frmEdit").attr('action', urlAction);
                jQuery("#_tokenEdit").val(GICILAB.csrfToken);
                jQuery("#_methodEdit").val('PUT');
                jQuery("#id_reg_pd").val(data.id_reg_pd);
                jQuery("#id_sms").val('{{ $item->id_sms }}');
                jQuery("#id_smt").val('{{ $item->id_smt }}');
                jQuery("#id_mk").val('{{ $item->id_mk }}');
                jQuery("#nilai_cp_1").val(data.nilai_cp_1);
                jQuery("#nilai_cp_2").val(data.nilai_cp_2);
                jQuery("#nilai_cp_3").val(data.nilai_cp_3);
                jQuery("#nilai_cp_4").val(data.nilai_cp_4);

                jQuery("#divKomponen").empty();

                if (data.nilai_detail.length > 0) {
                    data.nilai_detail.forEach(function(item) {
                        const bobotName = dataBobotEdit.filter(bobot => bobot.kode == item.komponen).map(bobot => bobot.unsur);
                        if (item.bobot > 0) {
                            var textInput = `<div class="mb-4">
                                <label for="" class="form-label d-flex justify-content-between"><span>${bobotName}</span> <span class="text-muted">(${item.bobot}%)</span></label>
                                <input type="number" class="form-control form-control-lg" name="nilai[]" max="100" min="0" value="${item.nilai}" />
                                <input type="hidden" name="komponen[]" value="${item.komponen}" />
                                <input type="hidden" name="bobot[]" value="${item.bobot}" />
                            </div>`;
                            jQuery("#divKomponen").append(textInput);
                        }
                    });
                } else {
                    dataBobotEdit.forEach(function (item) {
                        if (item.bobot > 0) {
                            var textInput = `<div class="mb-4">
                                <label for="" class="form-label d-flex justify-content-between"><span>${item.unsur}</span> <span class="text-muted">(${item.bobot}%)</span></label>
                                <input type="number" class="form-control form-control-lg" name="nilai[]" max="100" min="0" />
                                <input type="hidden" name="komponen[]" value="${item.kode}" />
                                <input type="hidden" name="bobot[]" value="${item.bobot}" />
                            </div>`;
                            jQuery("#divKomponen").append(textInput);
                        }
                    });
                }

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
                                dataTableMhs.ajax.reload();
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
                    btnEdit.stop();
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

        var editNilai = function (e) {
            var tr = ("#" + jQuery(e).data().row);
            var data = dataTableMhs.row(tr).data();
            currentTarget = jQuery("#mEdit");
            currentTarget.find('.cap_nim').html(data.nim);
            currentTarget.find('.cap_nama').html(data.nm_mhs);
            currentTarget.find('.cap_prodi').html(data.prodi);
            currentTarget.find('.cap_angkatan').html(data.thn_angkatan);

            jQuery("#mEdit").modal('show', e);
        } 
    </script>
@endpush