jQuery(function() {
    jQuery("#tgl_lahir").flatpickr({
        dateFormat: 'd-m-Y'
    });

    jQuery("#id_wilayah").select2();
    var btnUpdateBio = Ladda.create(document.querySelector('#frmUpdateBio button[type="submit"]'));
    jQuery("#frmUpdateBio").ajaxForm({
        beforeSubmit: function (arr, $form, options) {},
        beforeSend: function () {
            btnUpdateBio.start();
        },
        dataType: 'json',
        success: function (e) {
            if (e.meta.status == 'success') {
                Swal.fire('Berhasil', e.meta.message, 'success');
                jQuery('.update_at').html(e.data.updated_at);
            } else {
                Swal.fire('Error!', e.meta.message, 'error');
            }
        },
        complete: function () {
            btnUpdateBio.stop();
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