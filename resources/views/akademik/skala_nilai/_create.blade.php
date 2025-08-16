<div class="modal" id="mAdd" tabindex="-1" role="dialog" aria-labelledby="mAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah Skala Penilaian</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmAdd" action="{{ route('akademik.skalaNilai.store') }}" method="POST">
                    <input type="hidden" name="_token" id="_token" value="">
                    <input type="hidden" name="_method" id="_method" value="POST">
                    <div class="block-content">
                        <div class="mb-4">
                            <label for="id_sms" class="form-label">Program Studi</label>
                            <select class="form-select" name="id_sms" id="id_sms">
                                <option value="">Pilih Program Studi</option>
                                @foreach ($prodis as $row)
                                    <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="nilai_huruf" class="form-label">Nilai Huruf</label>
                                    <input type="text" class="form-control" name="nilai_huruf" id="nilai_huruf">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="nilai_indeks" class="form-label">Nilai Indeks</label>
                                    <input type="text" class="form-control" name="nilai_indeks" id="nilai_indeks">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="bobot_nilai_min" class="form-label">Bobot Nilai Minimum</label>
                                    <input type="text" class="form-control" name="bobot_nilai_min" id="bobot_nilai_min">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="bobot_nilai_maks" class="form-label">Bobot Nilai Maksimum</label>
                                    <input type="text" class="form-control" name="bobot_nilai_maks" id="bobot_nilai_maks">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_mulai_efektif" class="form-label">Tanggal Mulai Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_mulai_efektif" id="tgl_mulai_efektif">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_akhir_efektif" class="form-label">Tanggal Selesai Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_akhir_efektif" id="tgl_akhir_efektif">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="submit" class="btn btn-alt-primary">Submit</button>
                        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        jQuery("#mAdd").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery("#_token").val(GICILAB.csrfToken);
        });

        var btnAdd = Ladda.create(document.querySelector('#frmAdd button[type="submit"]'));
        jQuery("#frmAdd").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnAdd.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTable.ajax.reload();
                            jQuery('#mAdd').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnAdd.stop();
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