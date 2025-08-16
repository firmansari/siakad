<x-app-modal id="mEdit" title="Edit Tahun Akademik" >
    <form id="frmEdit" action="" method="post">
        <input type="hidden" name="_token" id="_token" value="">
        <input type="hidden" name="_method" id="_method" value="POST">
        <div class="block-content">
            <div class="mb-4">
                <label class="form-label d-block">Tahun Akademik</label>
                <span id="span_nm">-</span>
            </div>
            <h4 class="content-heading mb-2">Mulai Perkuliahan</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="text" class="form-control tgl" name="tgl_mulai" id="tgl_mulai">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="text" class="form-control tgl" name="tgl_selesai" id="tgl_selesai">
                    </div>
                </div>
            </div>
            <h4 class="content-heading mb-2">Jadwal Isi KRS</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_mulai_krs" class="form-label">Tanggal Mulai</label>
                        <input type="text" class="form-control tgl" name="tgl_mulai_krs" id="tgl_mulai_krs">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_selesai_krs" class="form-label">Tanggal Selesai</label>
                        <input type="text" class="form-control tgl" name="tgl_selesai_krs" id="tgl_selesai_krs">
                    </div>
                </div>
            </div>
            <h4 class="content-heading mb-2">Jadwal Input Nilai</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_mulai_nilai" class="form-label">Tanggal Mulai</label>
                        <input type="text" class="form-control tgl" name="tgl_mulai_nilai" id="tgl_mulai_nilai">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_selesai_nilai" class="form-label">Tanggal Selesai</label>
                        <input type="text" class="form-control tgl" name="tgl_selesai_nilai" id="tgl_selesai_nilai">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_mulai_nilai_s2" class="form-label">Tanggal Mulai (S2)</label>
                        <input type="text" class="form-control tgl" name="tgl_mulai_nilai_s2" id="tgl_mulai_nilai_s2">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_selesai_nilai_s2" class="form-label">Tanggal Selesai (S2)</label>
                        <input type="text" class="form-control tgl" name="tgl_selesai_nilai_s2" id="tgl_selesai_nilai_s2">
                    </div>
                </div>
            </div>
            <h4 class="content-heading mb-2">Jadwal Input Aktivitas Mahasiswa</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_mulai_akt_mhs" class="form-label">Tanggal Mulai</label>
                        <input type="text" class="form-control tgl" name="tgl_mulai_akt_mhs" id="tgl_mulai_akt_mhs">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_selesai_akt_mhs" class="form-label">Tanggal Selesai</label>
                        <input type="text" class="form-control tgl" name="tgl_selesai_akt_mhs" id="tgl_selesai_akt_mhs">
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="submit" class="btn btn-alt-primary">Update</button>
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script>
    jQuery(function() {
        jQuery(".tgl").flatpickr({
            dateFormat: 'Y-m-d'
        });

        jQuery("#mEdit").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
            let currentTarget = e.currentTarget;
            let tr = ("#" + jQuery(e.relatedTarget).data().row);
            let data = dataTable.row(tr).data();

            console.log(data);

            jQuery("#_token").val(GICILAB.csrfToken);
            jQuery("#frmEdit").attr('action', `/akademik/set-tahun-akademik/${data.id_semester}/update`);
            jQuery("input[name='_method']", currentTarget).val('POST');

            jQuery("#span_nm").html(`${data.nm_smt} (#${data.id_semester})`);
            jQuery("#tgl_mulai").val(data.tgl_mulai);
            jQuery("#tgl_selesai").val(data.tgl_selesai);
            jQuery("#tgl_mulai_krs").val(data.tgl_mulai_krs);
            jQuery("#tgl_selesai_krs").val(data.tgl_selesai_krs);
            jQuery("#tgl_mulai_nilai").val(data.tgl_mulai_nilai);
            jQuery("#tgl_mulai_nilai_s2").val(data.tgl_mulai_nilai_s2);
            jQuery("#tgl_selesai_nilai").val(data.tgl_selesai_nilai);
            jQuery("#tgl_selesai_nilai_s2").val(data.tgl_selesai_nilai_s2);
            jQuery("#tgl_mulai_akt_mhs").val(data.tgl_mulai_akt_mhs);
            jQuery("#tgl_selesai_akt_mhs").val(data.tgl_selesai_akt_mhs);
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

    let editData = function (ev) {
        var tr = ("#" + jQuery(ev).data().row);
        var data = dataTable.row(tr).data();

        jQuery("#mEdit").modal('show', ev);
    }
</script>
@endpush