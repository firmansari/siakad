<x-app-modal id="mEdit" title="Edit Aktivitas Mahasiswa" modalSize="modal-lg">
    <form id="frmEdit" action="" method="post">
        <input type="hidden" name="_token" id="_tokenEdit" value="">
        <input type="hidden" name="_method" id="_methodEdit" value="POST">
        <div class="block-content">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="id_sms_edit" class="form-label">Program Studi <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_sms" id="id_sms_edit">
                            <option value="">Pilih Program Studi</option>
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->id_sms }}" @selected($prodi->id_sms == $item->id_sms)>{{ $prodi->jenjang }} {{ $prodi->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="id_smt_edit" class="form-label d-block">Semester</label>
                        <span>{{ $item->semester->nm_smt }}</span>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label for="id_jns_akt_mhs_edit" class="form-label">Jenis Aktivitas <span class="text-danger">*</span></label>
                <select class="form-select" name="id_jns_akt_mhs" id="id_jns_akt_mhs_edit">
                    <option value="">Pilih Jenis Aktivitas Mahasiswa</option>
                    @foreach ($jenis as $row)
                        <option value="{{ $row->id_jns_akt_mhs }}" @selected($row->id_jns_akt_mhs == $item->id_jns_akt_mhs)>{{ $row->nm_jns_akt_mhs }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="judul_akt_mhs_edit" class="form-label">Judul <span class="text-danger">*</span></label>
                <textarea class="form-control" name="judul_akt_mhs" id="judul_akt_mhs_edit" rows="3">{{ $item->judul_akt_mhs }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="lokasi_kegiatan_edit" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" name="lokasi_kegiatan" id="lokasi_kegiatan_edit" value="{{ $item->lokasi_kegiatan }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="sk_tugas_edit" class="form-label">SK Tugas</label>
                        <input type="text" class="form-control" name="sk_tugas" id="sk_tugas_edit" value="{{ $item->sk_tugas }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_sk_tugas_edit" class="form-label">Tanggal SK Tugas</label>
                        <input type="text" class="form-control js-flatpickr" name="tgl_sk_tugas" id="tgl_sk_tugas_edit" value="{{ $item->tgl_sk_tugas }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="a_komunal_1_edit" class="form-label">Jenis Anggota</label>
                        <div class="space-x-2">
                            <div class="form-check form-check-inline">
                              <input class="form-check-input" type="radio" id="a_komunal_1_edit" name="a_komunal" value="1" @checked($item->a_komunal == 1)>
                              <label class="form-check-label" for="a_komunal_1_edit">Personal</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input" type="radio" id="a_komunal_2_edit" name="a_komunal" value="2" @checked($item->a_komunal == 2)>
                              <label class="form-check-label" for="a_komunal_2_edit">Kelompok</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-4">
                <label for="ket_akt_edit" class="form-label">Keterangan</label>
                <textarea class="form-control" name="ket_akt" id="ket_akt_edit" rows="2">{{ $item->ket_akt }}</textarea>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-alt-primary">Update</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script>
    jQuery(function() {

        jQuery("#mEdit").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input[text],select').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).one('focus', function(e) {
                jQuery(this).blur();
            });
            var tr = ("#" + jQuery(e.relatedTarget).data().row);
            var urlAction = `/akademik/aktivitas-mhs/{{ $item->id_akt_mhs }}`;
            jQuery("#frmEdit").attr('action', urlAction);
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("#_methodEdit").val('PUT');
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
                            window.location = `/akademik/aktivitas-mhs/${e.data.id_akt_mhs}`;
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