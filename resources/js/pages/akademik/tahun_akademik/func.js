function itemAction(e) {
    var data = jQuery(e).data();

    Swal.fire({
        title: data.confirm_title,
        text: data.confirm_msg,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya',
    }).then((result) => {
        if (result.value) {
            Dashmix.layout('header_loader_on');

            const params = {
                _token: GICILAB.csrfToken,
            };

            return fetch(`${urlDataTable}/${data.id}/update`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(params)
            })
            .then(response => response.json())
            .then(response => {
                Dashmix.layout('header_loader_off');
                if (response.meta.status == 'success') {
                    Swal.fire('Berhasil!', response.meta.message, 'success');
                    dataTable.ajax.reload();
                } else {
                    Swal.fire('Error!', response.meta.message, 'error');
                }
            })
            .catch(err => {
                Dashmix.layout('header_loader_off');
                Swal.fire('Error!', 'Trouble Connection.', 'error');
                console.log(err);
            });
        }
    });
}

export { itemAction }