<div class="modal" id="mMhsLulusEdit" role="dialog" aria-labelledby="mMhsLulusAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Edit Mahasiswa Lulus</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmMhsLulusEdit" action="" method="POST">
                    <input type="hidden" name="_token" id="_tokenEdit" value="">
                    <input type="hidden" name="_method" id="_methodEdit" value="POST">
                    <div class="block-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label d-block">NIM</label>
                                    <span id="span_nim_edit" class="text-grey">-</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label d-block">Nama Mahasiswa</label>
                                    <span id="span_nama_edit" class="text-grey">-</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="id_jns_keluar_edit" class="form-label">Jenis Keluar <span class="text-danger">*</span></label>
                                    <select class="form-select" name="id_jns_keluar" id="id_jns_keluar_edit">
                                        <option value="">Pilih Jenis Keluar</option>
                                        @foreach ($list_status as $itemStatus)
                                            <option value="{{ $itemStatus->id_jns_keluar }}">{{ $itemStatus->ket_keluar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_keluar_edit" class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_keluar" id="tgl_keluar_edit" >
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <label for="periode_keluar_edit" class="form-label">Periode Keluar <span class="text-danger">*</span></label>
                                    <select class="form-select" name="periode_keluar" id="periode_keluar_edit">
                                        <option value="">Pilih Periode Keluar</option>
                                        @foreach ($semesters as $row)
                                            <option value="{{ $row->id_semester }}">{{ $row->nm_smt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="ket_edit" class="form-label">Keterangan</label>
                            <textarea class="form-control" name="ket" id="ket_edit"></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="sk_yudisium_edit" class="form-label">Nomor SK</label>
                            <input type="text" class="form-control" name="sk_yudisium" id="sk_yudisium_edit" >
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="tgl_sk_yudisium_edit" class="form-label">Tanggal SK</label>
                                    <input type="text" class="form-control js-flatpickr" name="tgl_sk_yudisium" id="tgl_sk_yudisium_edit" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="ipk_edit" class="form-label">IPK</label>
                                    <input type="number" step="any" class="form-control" name="ipk" id="ipk_edit" >
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="no_seri_ijazah_edit" class="form-label">No Seri Ijasah</label>
                            <input type="text" class="form-control" name="no_seri_ijazah" id="no_seri_ijazah_edit" >
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="submit" class="btn btn-alt-primary">Update</button>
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

        jQuery("#mMhsLulusEdit").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('input').val('');
            jQuery(e.currentTarget).find('select').trigger('change');
        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
            let currentTarget = e.currentTarget;
            let tr = ("#" + jQuery(e.relatedTarget).data().row);
            let data = window.dataTable.row(tr).data();

            console.log(data);

            jQuery("#frmMhsLulusEdit").attr('action', `/akademik/mahasiswa-lulus/${data.id_reg_pd}`);
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("#_methodEdit").val('PUT');
        });

        var btnEdit = Ladda.create(document.querySelector('#frmMhsLulusEdit button[type="submit"]'));
        jQuery("#frmMhsLulusEdit").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnEdit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            window.dataTable.ajax.reload();
                            jQuery('#mMhsLulusEdit').modal('hide');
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

    var editAction = function (e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = window.dataTable.row(tr).data();

        jQuery("#span_nim_edit").html(data.nim);
        jQuery("#span_nama_edit").html(data.nm_mhs);
        jQuery("#id_jns_keluar_edit").val(data.id_jns_keluar);
        jQuery("#tgl_keluar_edit").val(data.tgl_keluar);
        jQuery("#periode_keluar_edit").val(data.periode_keluar);
        jQuery("#ket_edit").val(data.ket);
        jQuery("#sk_yudisium_edit").val(data.sk_yudisium);
        jQuery("#tgl_sk_yudisium_edit").val(data.tgl_sk_yudisium);
        jQuery("#ipk_edit").val(data.ipk);
        jQuery("#no_seri_ijazah_edit").val(data.no_seri_ijazah);

        currentTarget = jQuery("#mMhsLulusEdit");
        jQuery("#mMhsLulusEdit").modal('show', e);
    }
</script>
@endpush