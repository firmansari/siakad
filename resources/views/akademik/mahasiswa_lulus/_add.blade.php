<div class="modal" id="mMhsLulusAdd" tabindex="-1" role="dialog" aria-labelledby="mMhsLulusAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah Mahasiswa Lulus</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="fmrMhsLulus" action="{{ route('akademik.mahasiswaLulus.store') }}" method="POST">
                    <input type="hidden" name="_token" id="_token" value="">
                    <input type="hidden" name="_method" id="_method" value="POST">
                    <div class="block-content">
                        {{-- <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="thn_angkatan" class="form-label">Tahun Angkatan</label>
                                    <select class="form-select" name="thn_angkatan" id="thn_angkatan">
                                        <option value="">Semua Tahun Angkatan</option>
                                        @foreach ($angkatan as $row)
                                            <option value="{{ $row->thn_angkatan }}">{{ $row->thn_angkatan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="prodi" class="form-label">Prodi</label>
                                    <select class="form-select" name="prodi" id="prodi">
                                        <option value="">Semua Prodi</option>
                                        @foreach ($prodis as $row)
                                            <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div> --}}
                        <div class="mb-4">
                            <label for="nim" class="form-label">Nama Mahasiswa <span class="text-danger">*</span></label>
                            <select class="form-select" name="nim" id="nim">
                                <option value="">Pilih Mahasiswa</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="id_jns_keluar" class="form-label">Jenis Keluar <span class="text-danger">*</span></label>
                                    <select class="form-select" name="id_jns_keluar" id="id_jns_keluar">
                                        <option value="">Pilih Jenis Keluar</option>
                                        @foreach ($list_status as $itemStatus)
                                            <option value="{{ $itemStatus->id_jns_keluar }}">{{ $itemStatus->ket_keluar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_keluar" class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_keluar" id="tgl_keluar" >
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <label for="periode_keluar" class="form-label">Periode Keluar <span class="text-danger">*</span></label>
                                    <select class="form-select" name="periode_keluar" id="periode_keluar">
                                        <option value="">Pilih Periode Keluar</option>
                                        @foreach ($semesters as $row)
                                            <option value="{{ $row->id_semester }}" {{ $row->aktif == 1 ? 'selected' : '' }}>{{ $row->nm_smt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="ket" class="form-label">Keterangan</label>
                            <textarea class="form-control" name="ket" id="ket"></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="sk_yudisium" class="form-label">Nomor SK</label>
                            <input type="text" class="form-control" name="sk_yudisium" id="sk_yudisium" >
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_sk_yudisium" class="form-label">Tanggal SK</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_sk_yudisium" id="tgl_sk_yudisium" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="ipk" class="form-label">IPK</label>
                                    <input type="number" step="any" class="form-control" name="ipk" id="ipk" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="no_seri_ijazah" class="form-label">No Seri Ijasah</label>
                            <input type="text" class="form-control" name="no_seri_ijazah" id="no_seri_ijazah" >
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
        Dashmix.helpersOnLoad('js-flatpickr');

        jQuery("#mMhsLulusAdd").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery("#_token").val(GICILAB.csrfToken);
        });

        var btnAdd = Ladda.create(document.querySelector('#fmrMhsLulus button[type="submit"]'));
        jQuery("#fmrMhsLulus").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnAdd.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            window.dataTable.ajax.reload();
                            jQuery('#mMhsLulusAdd').modal('hide');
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