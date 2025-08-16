<x-app-modal id="mAdd" title="Tambah Aktivitas Mahasiswa" modalSize="modal-lg">
    <form id="frmAdd" action="{{ route('akademik.aktivitas.mhs.store') }}" method="POST">
        <input type="hidden" name="_token" id="_token" value="">
        <input type="hidden" name="_method" id="_method" value="POST">
        <div class="block-content">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="id_sms" class="form-label">Program Studi <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_sms" id="id_sms">
                            <option value="">Pilih Program Studi</option>
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->id_sms }}">{{ $prodi->jenjang }} {{ $prodi->nm_lemb }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="id_smt" class="form-label d-block">Semester</label>
                        <span>{{ $semesterAktif->nm_smt }}</span>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label for="id_jns_akt_mhs" class="form-label">Jenis Aktivitas <span class="text-danger">*</span></label>
                <select class="form-select" name="id_jns_akt_mhs" id="id_jns_akt_mhs">
                    <option value="">Pilih Jenis Aktivitas Mahasiswa</option>
                    {{-- @foreach ($jenis as $item)
                        <option value="{{ $item->id_jns_akt_mhs }}">{{ $item->nm_jns_akt_mhs }}</option>
                    @endforeach --}}
                    @foreach ($jenisGroup as $key => $items)
                        @php
                            $label = $key == 1 ? 'Untuk Kampus Merdeka' : 'Bukan Untuk Kampus Merdeka';
                        @endphp
                        <optgroup label="{{ $label }}">
                            @foreach ($items as $item)
                                <option value="{{ $item->id_jns_akt_mhs }}">{{ $item->nm_jns_akt_mhs }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="judul_akt_mhs" class="form-label">Judul <span class="text-danger">*</span></label>
                <textarea class="form-control" name="judul_akt_mhs" id="judul_akt_mhs" rows="3"></textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="lokasi_kegiatan" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" name="lokasi_kegiatan" id="lokasi_kegiatan">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="sk_tugas" class="form-label">SK Tugas</label>
                        <input type="text" class="form-control" name="sk_tugas" id="sk_tugas">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="tgl_sk_tugas" class="form-label">Tanggal SK Tugas</label>
                        <input type="text" class="form-control" name="tgl_sk_tugas" id="tgl_sk_tugas">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="a_komunal" class="form-label">Jenis Anggota</label>
                        <div class="space-x-2">
                            <div class="form-check form-check-inline">
                              <input class="form-check-input" type="radio" id="a_komunal_1" name="a_komunal" value="1">
                              <label class="form-check-label" for="a_komunal_1">Personal</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input" type="radio" id="a_komunal_2" name="a_komunal" value="2">
                              <label class="form-check-label" for="a_komunal_2">Kelompok</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-4">
                <label for="ket_akt" class="form-label">Keterangan</label>
                <textarea class="form-control" name="ket_akt" id="ket_akt" rows="2"></textarea>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-alt-primary">Submit</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
    <script>
        jQuery(function() {
            jQuery("#mAdd").on('hidden.bs.modal', function (e) {
                jQuery(e.currentTarget).find('input[type="text"]').val('');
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
                                window.location = `/akademik/aktivitas-mhs/${e.data.id_akt_mhs}`;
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