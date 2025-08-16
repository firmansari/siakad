<div class="modal" id="mKurikulumEdit" tabindex="-1" role="dialog" aria-labelledby="mKurikulumEdit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Edit Kurikulum</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmKurikulumEdit" action="{{ route('akademik.kurikulum.update', $kurikulum->id_kurikulum_sp) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="block-content">
                        <div class="mb-4">
                            <label for="nm_kurikulum_sp_edit" class="form-label">Nama Kurikulum <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nm_kurikulum_sp" id="nm_kurikulum_sp_edit" value="{{ $kurikulum->nm_kurikulum_sp }}">
                        </div>
                        <div class="mb-4">
                            <label for="id_sms_edit" class="form-label">Program Studi <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_sms" id="id_sms_edit">
                                <option value="">Pilih Prodi</option>
                                @foreach ($prodis as $row)
                                    <option value="{{ $row->id_sms }}" {{ $row->id_sms == $kurikulum->id_sms ? 'selected' : '' }}>{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="id_smt_edit" class="form-label">Mulai Berlaku <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_smt" id="id_smt_edit">
                                <option value="">Pilih Semester</option>
                                @foreach ($semesters as $row)
                                    <option value="{{ $row->id_semester }}" {{ $row->id_semester == $kurikulum->id_smt ? 'selected' : '' }}>{{ $row->nm_smt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="jml_sks_wajib_edit" class="form-label">Jumlah SKS Wajib <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="jml_sks_wajib" id="jml_sks_wajib_edit" min="0" value="{{ (int)$kurikulum->jml_sks_wajib }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="jml_sks_pilihan_edit" class="form-label">Jumlah SKS Pilihan <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="jml_sks_pilihan" id="jml_sks_pilihan_edit" min="0" value="{{ (int)$kurikulum->jml_sks_pilihan }}">
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="totalsks_edit" class="form-label">Jumlah SKS</label>
                            <input type="text" class="form-control-plaintext" disabled id="totalsks_edit" value="{{ $kurikulum->jml_sks_wajib + $kurikulum->jml_sks_pilihan }}">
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

        var btnEdit = Ladda.create(document.querySelector('#frmKurikulumEdit button[type="submit"]'));
        jQuery("#frmKurikulumEdit").ajaxForm({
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
                            jQuery('#mKurikulumEdit').modal('hide');
                            window.location = `/akademik/kurikulum/${e.data.id_kurikulum_sp}`;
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