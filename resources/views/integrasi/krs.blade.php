@extends('layouts.akademik')

@section('title', 'KRS ke GICI Doc')

@section('content')
    <div class="content pt-3">
        <div class="row">
            <div class="col-md-3">
                <div class="block block-rounded">
                    <div class="block-content">
                        <div class="mb-4">
                            <label class="form-label d-block">NIM</label>
                            <span>{{ $mhs->nim }}</span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label d-block">Nama Mahasiswa</label>
                            <span>{{ $mhs->nm_mhs }}</span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label d-block">Periode</label>
                            <span>{{ $semester->nm_smt }}</span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Tanggal</label>
                            <input type="text" class="form-control" name="tanggal_cetak" id="tanggal_cetak" placeholder="yyyy-mm-dd" >
                        </div>
                        <div class="mb-4">
                            <button type="button" class="btn btn-primary w-100" id="btnGenerateKrs">
                                Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="block block-rounded">
                    <div class="block-content">
                        <iframe id="previewFile" src="" style="min-height: 650px; width: 100%;"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    jQuery(function() {
        Dashmix.layout('sidebar_toggle');

        jQuery("#btnGenerateKrs").click(function() {
            var isDataValid = isValid();

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-info ms-2",
                    cancelButton: "btn btn-danger me-2"
                },
                buttonsStyling: false
            });

            if (isDataValid) {
                generateFile();
            } else {
                swalWithBootstrapButtons.fire({
                    title: 'Peringatan!',
                    text: "Dokumen KRS saat ini sudah ada di aplikasi GICI Doc. Jika Anda melanjutkan, dokumen lama akan dihapus dan digantikan dengan yang baru. Pastikan Anda yakin sebelum melanjutkan.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Tidak',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        generateFile();
                    } else if (result.dismiss == Swal.DismissReason.cancel) {
                        swalWithBootstrapButtons.fire({
                            title: "Dibatalkan",
                            text: "File Anda aman :)",
                            icon: "error"
                        });
                    }
                });
            }
        });

        function generateFile() {
            var tgl = jQuery("#tanggal_cetak").val();
            jQuery.ajax({
                type: 'POST',
                url: `/akademik/integrasi/{{ $mhs->id_pd }}/generate-file-krs?periode={{ $semester->id_semester }}&tanggal_cetak=${tgl}`,
                data: {
                    _token: GICILAB.csrfToken,
                },
                success: function (res) {
                    if (res.meta.status == 'success') {
                        Swal.fire('Berhasil!', 'Data berhasil di sync ke aplikasi GICI Doc', 'success')
                            .then(function() {
                                if (res.data.url) {
                                    jQuery("#previewFile").attr('src', res.data.url);
                                }
                            });
                    } else {
                        Swal.fire('Error!', res.meta.message, 'error');
                    }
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
        }

        function isValid() {
            var result = false;
            jQuery.ajax({
                type: 'GET',
                url: `/akademik/integrasi/{{ $mhs->id_pd }}/check-data?type=krs&periode={{ $semester->id_semester }}`,
                data: {
                    _token: GICILAB.csrfToken,
                },
                success: function (res) {
                    if (res.meta.status == 'success') {
                        result = res.data.is_valid;
                    }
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

            return result;
        }
    });
</script>
@endsection