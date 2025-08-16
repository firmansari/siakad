jQuery(function() {
    jQuery("#id_wilayah").select2();
    Dashmix.helpersOnLoad('js-flatpickr');
    var btnSubmit = Ladda.create(document.querySelector('#frmCreate button[type="submit"]'));
    jQuery("#frmCreate").ajaxForm({
        beforeSubmit: function (arr, $form, options) {},
        beforeSend: function () {
            btnSubmit.start();
        },
        dataType: 'json',
        success: function (e) {
            if (e.meta.status == 'success') {
                Swal.fire('Berhasil', e.meta.message, 'success').then(function() {
                    window.location = `{{ route('akademik.mahasiswa.index') }}/${e.data.nim}`;
                });
            } else {
                Swal.fire('Error!', e.meta.message, 'error');
            }
        },
        complete: function () {
            btnSubmit.stop();
        },
        error: function (err) {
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
                if (typeof err.responseJSON.meta != 'undefined') {
                    var meta = err.responseJSON.meta;
                    Swal.fire('Error!', meta.message, 'error');
                } else {
                    Swal.fire('Error!', err.responseJSON.message, 'error');
                }
            }
        }
    });
});