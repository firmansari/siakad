jQuery(function() {
    var btnUpdateSekolah = Ladda.create(document.querySelector('#frmUpdateSekolah button[type="submit"]'));
    jQuery("#frmUpdateSekolah").ajaxForm({
        beforeSubmit: function (arr, $form, options) {},
        beforeSend: function () {
            btnUpdateSekolah.start();
        },
        dataType: 'json',
        success: function (e) {
            if (e.meta.status == 'success') {
                Swal.fire('Berhasil', e.meta.message, 'success');
            } else {
                Swal.fire('Error!', e.meta.message, 'error');
            }
        },
        complete: function () {
            btnUpdateSekolah.stop();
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