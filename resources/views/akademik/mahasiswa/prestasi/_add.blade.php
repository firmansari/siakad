<div class="modal" id="mPrestasiAdd" tabindex="-3" role="dialog" aria-labelledby="mPrestasiAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah Prestasi</h3>
                    <div class="block-options">
                    <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-fw fa-times"></i>
                    </button>
                    </div>
                </div>
                <form id="frmPrestasiAdd" action="{{ route('akademik.mahasiswa.storePrestasi', $mahasiswa->id_pd) }}" method="POST">
                    <input type="hidden" name="_token" id="_tokenPrestasi" value="">
                    <input type="hidden" name="_method" id="_methodPrestasi" value="POST">
                    <div class="block-content">
                        <div class="mb-4">
                            <label for="id_jns_prestasi" class="form-label">Jenis Prestasi <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_jns_prestasi" id="id_jns_prestasi">
                                <option value="">Pilih Jenis Prestasi</option>
                                @foreach ($dataJenisPrestasi as $row)
                                    <option value="{{ $row->id_jns_prestasi }}">{{ $row->nm_jns_prestasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="id_tkt_prestasi" class="form-label">Tingkat Prestasi <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_tkt_prestasi" id="id_tkt_prestasi">
                                <option value="">Pilih Tingkat Prestasi</option>
                                @foreach ($dataTingkatPrestasi as $row)
                                    <option value="{{ $row->id_tkt_prestasi }}">{{ $row->nm_tkt_prestasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="nm_prestasi" class="form-label">Nama Prestasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nm_prestasi" id="nm_prestasi">
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-4">
                                    <label for="thn_prestasi" class="form-label">Tahun Prestasi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="thn_prestasi" id="thn_prestasi">
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="penyelenggara" class="form-label">Penyelenggara <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="penyelenggara" id="penyelenggara">
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-4">
                                    <label for="peringkat" class="form-label">Peringkat <span class="text-danger">*</span></label>
                                    <input type="number" min="1" class="form-control" name="peringkat" id="peringkat">
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="" class="form-label">File Bukti</label>
                            <input type="file" class="form-control" name="file" id="file">
                            <span class="small">pdf/png/jpeg (max 4mb)</span>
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
        jQuery("#mPrestasiAdd").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery("#_tokenPrestasi").val(GICILAB.csrfToken);
        });

        var btnAddPrestasi = Ladda.create(document.querySelector('#frmPrestasiAdd button[type="submit"]'));
        jQuery('#frmPrestasiAdd').ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnAddPrestasi.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTablePrestasi.ajax.reload();
                            jQuery('#mPrestasiAdd').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnAddPrestasi.stop();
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