<div class="modal" id="mHistoryEdit" tabindex="-2" role="dialog" aria-labelledby="mHistoryEdit" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="block block-rounded block-themed block-transparent mb-0">
          <div class="block-header bg-primary-dark">
            <h3 class="block-title">Edit History Pendidikan</h3>
            <div class="block-options">
              <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                <i class="fa fa-fw fa-times"></i>
              </button>
            </div>
          </div>
          <form id="frmHistoryEdit" action="" method="POST">
            <input type="hidden" name="_token" id="_tokenEditHistory" value="">
            <input type="hidden" name="_method" id="_methodEditHistory" value="PUT">
            <div class="block-content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="" class="form-label">Jenis Pendaftaran <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_jns_daftar" id="edit_id_jenis_daftar">
                                <option value="">Pilih Jenis Pendaftaran</option>
                                @foreach ($dataJenisPendaftaran as $row)
                                    <option value="{{ $row->id_jns_daftar }}">{{ $row->nm_jns_daftar }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="" class="form-label">Jalur Pendaftaran <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_jalur_masuk" id="edit_id_jalur_daftar">
                                <option value="">Pilih Jalur Pendaftaran</option>
                                @foreach ($dataJalurMasuk as $row)
                                    <option value="{{ $row->id_jalur_masuk }}">{{ $row->nm_jalur_masuk }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="" class="form-label d-block">Periode Pendaftaran</label>
                    <span class="cap_periode">-</span>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="edit_tgl_masuk_sp" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control js-flatpickr" name="tgl_masuk_sp" id="edit_tgl_masuk_sp">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="edit_id_pembiayaan" class="form-label">Pembiayaan Awal <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_pembiayaan" id="edit_id_pembiayaan">
                                <option value=""></option>
                                @foreach ($dataPembiayaan as $row)
                                    <option value="{{ $row->id_pembiayaan }}">{{ $row->nm_pembiayaan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">Perguruan Tinggi</label>
                            <span>Sekolah Tinggi Ilmu Ekonomi Paripurna</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">Fakultas / Program Studi</label>
                            <select class="form-select" name="id_sms" id="edit_id_sms">
                                @foreach ($dataProdi as $row)
                                    <option value="{{ $row->id_sms }}">{{ $row->jenjang->nm_jenj_didik }} {{ $row->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div id="div_pindahan" style="display: none;">
                    <div class="mb-4">
                        <label for="" class="form-label">Jumlah SKS Diakui</label>
                        <input type="number" class="form-control" name="sks_diakui" id="edit_sks_diakui">
                    </div>
                    <div class="mb-4">
                        <label for="" class="form-label">Asal Perguruan Tinggi</label>
                        <select class="form-select" name="id_sp_asal" id="edit_id_sp_asal">
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="" class="form-label">Asal Program Studi</label>
                        <select class="form-select" name="id_sms_asal" id="edit_id_sms_asal">
                        </select>
                        <span class="small">Catatan: Mandatory hanya untuk perguruan tinggi dalam negeri</span>
                    </div>
                </div>
            </div>
            <div class="block-content block-content-full text-end bg-body">
                <button type="submit" class="btn btn-sm btn-alt-primary">Update</button>
                <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {

        jQuery("#mHistoryEdit").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
            let currentTarget = e.currentTarget;
            let tr = ("#" + jQuery(e.relatedTarget).data().row);
            let data = dataTableHistory.row(tr).data();

            jQuery("#_tokenEditHistory").val(GICILAB.csrfToken);
            jQuery("input[name='_method']", currentTarget).val('PUT');
        });

        jQuery('#edit_id_jenis_daftar').change(function() {
            var val = jQuery(this).val();
            if (val != 1) {
                jQuery('#div_pindahan').show();
            } else {
                jQuery('#div_pindahan').hide();
            }
        });

        jQuery("#edit_id_sp_asal").select2({
            dropdownParent: jQuery("#mHistoryEdit"),
            width: '100%',
            allowClear: true,
            placeholder: 'Pilih Asal Perguruan Tinggi',
            minimumInputLength: 3,
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataSatuanPendidikan') }}",
                method: 'post',
                dataType: 'json',
                delay: 250,
                processResults: function(data){
                    return {
                        results: jQuery.map(data, function(item) {
                            return {
                                text: `${item.nm_lemb}`,
                                id: item.id_sp,
                                html: `<div class="media py-2">
                                    <div class="media-body">
                                        <div class="fw-bold">${item.nm_lemb}</div>
                                        <div class="fs-5">Kode NPSN : ${item.npsn}</div>
                                        <div class="fs-6">${item.jln}</div>
                                    </div>
                                </div>`
                            }
                        })
                    }
                },
                data: function (params) {
                    return {
                        search: params.term,
                        _token: GICILAB.csrfToken
                    }
                }
            },
            templateResult: formatSelectProdi,
            escapeMarkup: function (m) {
                return m;
            }
        });

        function formatSelectProdi(data) {
            return data.html;
        }

        jQuery("#edit_id_sms_asal").select2({
            dropdownParent: jQuery("#mHistoryEdit"),
            allowClear: true,
            width: '100%',
            placeholder: 'Pilih Asal Prodi',
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataProdi')}}",
                dataType: 'json',
                method: 'post',
                delay: 250,
                processResults: function(data){
                    return {
                        results: jQuery.map(data, function(item) {
                            return {
                                text: item.nm_lemb,
                                id: item.id_sms
                            }
                        })
                    }
                },
                data: function (params) {
                    return {
                        id_sp : jQuery("#edit_id_sp_asal").val(),
                        _token: GICILAB.csrfToken,
                        search: params.term
                    }
                }
            }
        });

        var btnUpdateHistory = Ladda.create(document.querySelector('#frmHistoryEdit button[type="submit"]'));
        jQuery('#frmHistoryEdit').ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnUpdateHistory.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTableHistory.ajax.reload();
                            jQuery('#mHistoryEdit').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnUpdateHistory.stop();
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

    var editHistory = function(e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableHistory.row(tr).data();
        currentTarget = jQuery("#mHistoryEdit");
        jQuery("#frmHistoryEdit").attr('action', `/akademik/mahasiswa/${data.id_reg_pd}/update-history-pendidikan`);
        jQuery("#_tokenEditHistory").val(GICILAB.csrfToken);
        jQuery("#_methodEditHistory").val('PUT');

        jQuery('#edit_id_jenis_daftar').val(data.id_jns_daftar);
        jQuery('#edit_id_jalur_daftar').val(data.id_jalur_masuk);
        jQuery('#edit_tgl_masuk_sp').val(data.tgl_masuk_sp);
        jQuery('#edit_id_pembiayaan').val(data.id_pembiayaan);
        jQuery('#edit_sks_diakui').val(data.sks_diakui);
        jQuery('#edit_id_sms').val(data.id_sms);
        currentTarget.find('.cap_periode').html(data.nm_smt);

        jQuery("#mHistoryEdit").modal('show', e);
    }
</script>
@endpush