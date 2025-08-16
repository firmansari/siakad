<div class="modal" id="mApprove" role="dialog" aria-labelledby="mApprove" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Approval KRS Mahasiswa</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmApprove" action="" method="POST">
                    <input type="hidden" name="_token" id="_tokenEdit" value="">
                    <input type="hidden" name="_method" value="PUT">
                    <div class="block-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="" class="form-label d-block">NIM</label>
                                    <span class="cap_nim">-</span>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="form-label d-block">Nama Mahasiswa</label>
                                    <span class="cap_nm_mhs">-</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="" class="form-label d-block">Program Studi</label>
                                    <span class="cap_jenjangprodi">-</span>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="form-label d-block">IPS (Indek Prestasi Semester) Sebelumnya</label>
                                    <span class="cap_ipk_terakhir"><i class="fas fa-circle-notch fa-spin"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content py-0 px-0">
                        <table class="table table-sm table-hover w-100" id="tableKrs">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Kelas</th>
                                    <th>Mata Kuliah</th>
                                    <th class="text-center">SKS</th>
                                    <th>Dosen Pengampu</th>
                                    <th>Jadwal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="7" class="py-4 text-center">
                                        Data belum tersedia.
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end fs-bold">Total SKS</th>
                                    <th class="text-center" id="totalSks">0</th>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="submit" class="btn btn-alt-primary">Setujui KRS Ini</button>
                        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {

        jQuery("#mApprove").on('hidden.bs.modal', function (e) {

        }).on('shown.bs.modal', function (e) {
            jQuery(e.relatedTarget).one('focus', function(e) {jQuery(this).blur()});
            let currentTarget = e.currentTarget;
            let tr = ("#" + jQuery(e.relatedTarget).data().row);
            let data = dataTable.row(tr).data();
            jQuery("#frmApprove").attr('action',`{{ route('akademik.approvekrs.index') }}/${data.id}/approve`);
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("input[name='_method']", currentTarget).val('PUT');
        });

        btnSubmitApprove = Ladda.create(document.querySelector('#mApprove button[type="submit"]'))
        jQuery("#frmApprove").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnSubmitApprove.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTable.ajax.reload();
                            jQuery('#mApprove').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnSubmitApprove.stop();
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
        })
    });
    
    function showApprove(e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTable.row(tr).data();

        var currentTarget = jQuery("#mApprove");
        currentTarget.data("row", jQuery(e).data().row);
        currentTarget.find('.cap_nim').html(data.nim);
        currentTarget.find('.cap_nm_mhs').html(data.nm_mhs);
        currentTarget.find('.cap_jenjangprodi').html(data.jenjangprodi);
        
        jQuery.get(`/akademik/approvekrs/${data.id_pd}/krs?semester=${data.id_smt}`, function (data) {
            jQuery("#tableKrs > tbody").empty();
            var totalSks = 0;
            data.data.forEach(function(item, index) {
                console.log(item);

                var dosen = ``;
                if (item.dosen.length > 0) {
                    item.dosen.forEach(function(rowDosen) {
                        dosen += `${rowDosen.nama} <br/>`;
                    });
                }
                var jadwal = ``;
                if (item.jadwal.length > 0) {
                    item.jadwal.forEach(function(rowJadwal) {
                        jadwal += `${rowJadwal.hari}, <br/> ${rowJadwal.jam_mulai} s/d ${rowJadwal.jam_akhir}`;
                    });
                }

                var tr = `<tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${item.nm_kls}</td>
                    <td>
                        <span class="d-block">${item.nm_mk}</span>
                        <span class="small">${item.kode_mk}</span>
                    </td>
                    <td class="text-center">${item.sks}</td>
                    <td>${dosen}</td>
                    <td>${jadwal}</td>
                </tr>`;
                totalSks += item.sks;
                jQuery("#tableKrs > tbody").append(tr);
            });

            jQuery("#totalSks").html(`${totalSks}`);
        });

        // currentTarget.find('.cap_ipk_terakhir').html('3,57');
        jQuery.get(`/akademik/approvekrs/${data.id_pd}/last-ipk`, function (data) {
            if (data.meta.status === 'success') {
                jQuery(".cap_ipk_terakhir").html(data.data.ipk);
            }
        });

        jQuery("#mApprove").modal('show', e);
    }
</script>
@endpush