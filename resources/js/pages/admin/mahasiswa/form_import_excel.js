
jQuery(function() {
    jQuery("#id_kec").select2({
        width: '100%',
        allowClear: true,
        placeholder: 'Pilih Kecamatan',
        ajax: {
            url: `${urlKecamatan}`,
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: jQuery.map(data, function (item) {
                        return {
                            text: `${item.text} - ${item.nama_kab}`,
                            id: item.id
                        }
                    })
                }
            },
            data: function (params) {
                return {
                    search: params.term
                }
            }
        }
    });

    jQuery('#id_kec').change(function() {
        var val = jQuery(this).val();
        jQuery("#id_kec_text").val(val);
    })
});

Dropzone.options.dropzone = {
    autoProcessQueue: false,
    maxFilesize: 12,
    acceptedFiles: ".xlsx",
    addRemoveLinks: true,
    timeout: 50000,
    init: function() {
        var submitButton = document.querySelector("#btnSubmit");
        var myDropzone = this;

        submitButton.addEventListener("click", function() {
            myDropzone.processQueue();
        });
    },
    removedFile: function (file) {
        var name = file.upload.filename;

        var fileRef;
        return (fileRef = file.previewElement) != null ? 
        fileRef.parentNode.removeChild(file.previewElement) : void 0;
    },
    success: function (file, response) {
        if (response.meta.status == 'success') {
            Swal.fire({
                title: 'Berhasil',
                html: `${response.meta.message}`,
                icon: 'success'
            }).then(function() {
                window.location = `${urlReg}`;
                var fileRef;
                return (fileRef = file.previewElement) != null ? 
                fileRef.parentNode.removeChild(file.previewElement) : void 0;
            });
        } else {
            Swal.fire('Error!', response.meta.message, 'error');
        }
    },
    error: function (file, response) {
        console.log(file);
        console.log(response);
        if (response.status == 422) {
            console.log(err.responseJSON);

            let msgError = '';
            jQuery.each(response.responseJSON.errors, function(i, error) {
                msgError += `${error[0]}<br>`;
            });

            if (msgError == '') {
                Swal.fire('Error!', 'Trouble Connection.', 'error');
            } else {
                Swal.fire('Error!', msgError, 'error');
            }
        } else {
            Swal.fire('Error!', response.meta.message, 'error');
        }

        var fileRef;
        return (fileRef = file.previewElement) != null ? 
        fileRef.parentNode.removeChild(file.previewElement) : void 0;
    }
}