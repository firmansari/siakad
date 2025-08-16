jQuery(function() {
    Dashmix.helpersOnLoad('js-flatpickr');

    jQuery(".tgl").flatpickr({
        dateFormat: 'd-m-Y'
    });
    
    jQuery("#frmUpdate").ajaxForm({
        beforeSubmit: function (arr, $form, options) {},
        beforeSend: function () {
            Dashmix.block('state_loading', '#block-update');
        },
        dataType: 'json',
        success: function (e) {
            if (e.meta.status == 'success') {
                Swal.fire('Berhasil!', e.meta.message, 'success')
                    .then(function() {
                        window.location.reload()
                    });
            } else {
                Swal.fire('Error!', e.meta.message, 'error');
            }
        },
        complete: function() {
            Dashmix.block('state_normal', '#block-update');
        },
        error: function (err) {
            if (err.status == 422) {
                console.log(err.responseJSON);
                let msg = '';
                jQuery.each(err.responseJSON.errors, function (error) {
                    msg += `${error[0]} <br/>`;
                });
                if (msg == '') {
                    Swal.fire('Error!', 'Trouble Connection', 'error');
                } else {
                    Swal.fire('Error', msg, 'error');
                }
            } else {
                Swal.fire('Error!', err.responseJSON.message, 'error');
            }
            Dashmix.block('state_normal', '#block-update');
        }
    });
});