<div class="modal" id="mAdd" tabindex="-1" role="dialog" aria-labelledby="mAdd" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah Mata Kuliah</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmAdd" action="{{ route('admin.mataKuliah.store') }}" method="POST">
                    <input type="hidden" name="_token" id="_token" value="">
                    <input type="hidden" name="_method" id="_method" value="POST">
                    <div class="block-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="kode_mk" class="form-label">Kode Mata Kuliah <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="kode_mk" id="kode_mk" required max="20">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="nm_mk" class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nm_mk" id="nm_mk" required max="200">
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="id_sms" class="form-label">Program Studi Pengampu <span class="text-danger">*</span></label>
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
                                    <label for="jns_mk" class="form-label">Jenis Mata Kuliah <span class="text-danger">*</span></label>
                                    <select class="form-select" name="jns_mk" id="jns_mk" required>
                                        <option value="">Pilih Jenis Mata Kuliah</option>
                                        @foreach ($jenis_mk as $row)
                                            <option value="{{ $row->kode }}">{{ $row->keterangan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="kel_mk" class="form-label">Kelompok Mata Kuliah <span class="text-danger">*</span></label>
                                    <select class="form-select" name="kel_mk" id="kel_mk" required>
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
                                    <input type="number" class="form-control" name="sks_mk" id="sks_mk" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_tm" class="form-label">SKS Tatap Muka <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="sks_tm" id="sks_tm" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_prak" class="form-label">SKS Praktikum</label>
                                    <input type="number" class="form-control" name="sks_prak" id="sks_prak" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_prak_lap" class="form-label">SKS Praktek Lapangan</label>
                                    <input type="number" class="form-control" name="sks_prak_lap" id="sks_prak_lap" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="sks_sim" class="form-label">SKS Simulasi</label>
                                    <input type="number" class="form-control" name="sks_sim" id="sks_sim" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="metode_pelaksanaan_kuliah" class="form-label">Metode Kuliah</label>
                                    <input type="text" class="form-control" name="metode_pelaksanaan_kuliah" id="metode_pelaksanaan_kuliah" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="a_sap" class="form-label text-nowrap">Ada SAP</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="a_sap" name="a_sap">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="a_silabus" class="form-label text-nowrap">Ada Silabus</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="a_silabus" name="a_silabus">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="a_bahan_ajar class="form-label text-nowrap">Ada Bahan Ajar</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="a_bahan_ajar" name="a_bahan_ajar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="acara_prak" class="form-label text-nowrap">Ada Acara Praktek</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="acara_prak" name="acara_prak">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label for="a_diktat" class="form-label text-nowrap">Ada Diktat</label>
                                    <div class="space-y-2">
                                        <div class="form-check form-switch">
                                          <input class="form-check-input" type="checkbox" value="1" id="a_diktat" name="a_diktat">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_mulai_efektif" class="form-label">Tanggal Mulai Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_mulai_efektif" id="tgl_mulai_efektif" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_akhir_efektif" class="form-label">Tanggal Selesai Efektif</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_akhir_efektif" id="tgl_akhir_efektif" >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-alt-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">

    jQuery(function() {

        jQuery("#mAdd").on('hidden.bs.modal', function() {
            
        }).on('shown.bs.modal', function() {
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