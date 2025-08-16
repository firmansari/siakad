<div class="modal" id="mAdd" tabindex="-1" role="dialog" aria-labelledby="mAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0" id="block-add">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah Penugasan Dosen</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmAdd" action="{{ route('admin.dosenpa.store') }}" method="POST">
                    @csrf
                    <div class="block-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="id_thn_ajaran" class="form-label">Tahun Ajaran</label>
                                    <input type="text" class="form-control form-control-alt" id="id_thn_ajaran" name="id_thn_ajaran" placeholder="Masukkan Tahun Ajaran" value="{{ date('Y') }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="no_srt_tgs" class="form-label">No SK</label>
                            <input type="text" class="form-control" id="no_srt_tgs" name="no_srt_tgs" placeholder="Masukkan No SK" >
                        </div>
                        <div class="mb-4">
                            <label for="id_sdm" class="form-label">Pilih Dosen</label>
                            <select class="form-select" id="id_sdm" name="id_sdm">
                                <option value="">Pilih Dosen</option>
                                @foreach ($dosens as $dosen)
                                    <option value="{{ $dosen->id_sdm }}">{{ $dosen->nidn }} - {{ $dosen->nm_sdm }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="tgl_srt_tgs" class="form-label">Tanggal Surat Tugas</label>
                            <input type="text" class="js-flatpickr form-control" id="tgl_srt_tgs" name="tgl_srt_tgs" placeholder="Y-m-d" data-date-format="Y-m-d">
                        </div>
                        <div class="mb-4">
                            <label for="tmt_srt_tgs" class="form-label">TMT Surat Tugas</label>
                            <input type="text" class="form-control" id="tmt_srt_tgs" name="tmt_srt_tgs" placeholder="Masukkan TMT Surat Tugas" >
                        </div>
                        <div class="mb-4">
                            <label for="id_sms" class="form-label">Pilih Prodi</label>
                            <select class="form-select" name="id_sms" id="id_sms">
                                <option value="">Pilih Prodi</option>
                                @foreach ($prodis as $row)
                                    <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <div class="space-x-2">
                                <div class="form-check form-switch form-check-inline">
                                  <input class="form-check-input" type="checkbox" value="1" id="a_sp_homebase" name="a_sp_homebase">
                                  <label class="form-check-label" for="a_sp_homebase">Home Base</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-sm btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script>
    jQuery(function() {
        var btnAdd = Ladda.create(document.querySelector('#frmAdd button[type="submit"]'));
        jQuery('#frmAdd').ajaxForm({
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
                            jQuery('#mHistoryAdd').modal('hide');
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