<x-app-modal id="mAdd" title="Tambah Dosen Baru">
    <form id="frmAdd" action="" method="POST">
        <input type="hidden" name="_token" id="_token" value="">
        <input type="hidden" name="_method" id="_method" value="POST">
        <div class="block-content">
            <div class="mb-4">
                <label for="nidn" class="form-label">NIDN <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nidn" id="nidn" required />
            </div>
            <div class="mb-4">
                <label for="nik" class="form-label">No. KTP <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nik" id="nik" />
            </div>
            <div class="mb-4">
                <label for="nm_sdm" class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nm_sdm" id="nm_sdm" required />
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tmpt_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="tmpt_lahir" id="tmpt_lahir" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="text" class="form-control js-flatpickr" name="tgl_lahir" id="tgl_lahir" />
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label for="nm_ibu_kandung" class="form-label">Nama Ibu Kandung</label>
                <input type="text" class="form-control" name="nm_ibu_kandung" id="nm_ibu_kandung" />
            </div>
            <div class="mb-4">
                <label for="jk" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                <div class="space-x-2">
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" id="jk_1" name="jk" value="L">
                      <label class="form-check-label" for="jk_1">Laki - Laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" id="jk_2" name="jk" value="P">
                      <label class="form-check-label" for="jk_2">Perempuan</label>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label for="id_agama" class="form-label">Agama <span class="text-danger">*</span></label>
                <select class="form-select" name="id_agama" id="id_agama">
                    <option value="">Pilih Agama</option>
                    @foreach ($list_agama as $row)
                        <option value="{{ $row->kode }}">{{ $row->keterangan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="jln" class="form-label">Alamat</label>
                <textarea class="form-control" name="jln" id="jln" rows="2"></textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="rt" class="form-label">RT</label>
                        <input type="text" class="form-control" name="rt" id="rt" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="rw" class="form-label">RW</label>
                        <input type="text" class="form-control" name="rw" id="rw" />
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label for="nm_dsn" class="form-label">Nama Dusun</label>
                <input type="text" class="form-control" name="nm_dsn" id="nm_dsn" />
            </div>
            <div class="mb-4">
                <label for="ds_kel" class="form-label">Desa / Kelurahan</label>
                <input type="text" class="form-control" name="ds_kel" id="ds_kel" />
            </div>
            <div class="mb-4">
                <label for="kode_pos" class="form-label">Kode Pos</label>
                <input type="text" class="form-control" name="kode_pos" id="kode_pos" />
            </div>
            <div class="mb-4">
                <label for="no_tel_rmh" class="form-label">Telepon Rumah</label>
                <input type="text" class="form-control" name="no_tel_rmh" id="no_tel_rmh" />
            </div>
            <div class="mb-4">
                <label for="no_hp" class="form-label">No HP</label>
                <input type="text" class="form-control" name="no_hp" id="no_hp" />
            </div>
            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" name="email" id="email" />
            </div>
            <div class="mb-4">
                <label for="id_stt_kerja" class="form-label">Status Kerja <span class="text-danger">*</span></label>
                <select class="form-select" name="id_stt_kerja" id="id_stt_kerja">
                    <option value="">Pilih Status Kerja</option>
                    @foreach ($list_status_kerja_dosen as $row)
                        <option value="{{ $row->kode }}">{{ $row->keterangan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="id_stat_aktif" class="form-label">Status Aktif <span class="text-danger">*</span></label>
                <select class="form-select" name="id_stat_aktif" id="id_stat_aktif">
                    <option value="">Pilih Status Aktif</option>
                    @foreach ($list_status_pegawai as $row)
                        <option value="{{ $row->id_stat_aktif }}">{{ $row->nm_stat_aktif }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="nip" class="form-label">NIP (PNS)</label>
                <input type="text" class="form-control" name="nip" id="nip" />
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-alt-primary">Submit</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        Dashmix.helpersOnLoad('js-flatpickr');

        jQuery("#mAdd").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery("#_token").val(GICILAB.csrfToken);
        });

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