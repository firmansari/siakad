let dataTableDosen;
let dataPermissionDosen;

window.dataTableDosen = dataTableDosen;
window.dataPermissionDosen = dataPermissionDosen;

jQuery(function() {
    window.dataTableDosen = jQuery("#dataTableDosen").DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: `${urlDataDosen}`,
            data: function (d) {
                d.search = jQuery("#filter_dosen").val();
            },
            complete: function (e) {
                window.dataPermissionDosen = e.responseJSON.permission;
            }
        },
        fnRowCallback: function (nRow, row, iDisplayLength) {
            var oSettings = this.fnSettings();
            jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
        },
        order: [[1, 'asc']],
        columns: [
            { data: null, orderable: false, width: 10 },
            { data: "nm_sdm" },
            { data: null, orderable: false },
            { data: null, orderable: false }
        ],
        aoColumnDefs: [
            {
                aTargets: [1],
                className: 'text-nowrap',
                mRender: function (data, type, row) {
                    var html = `${row.nidn} - ${row.nm_sdm}`;
                    return html;
                }
            },
            {
                aTargets: [2],
                className: 'text-center',
                mRender: function (data, type, row) {
                    var options = '';
                    dataProdis.forEach(function(item) {
                        options += `<option value="${item.id_sms}">${item.jenjang.nm_jenj_didik} ${item.nm_lemb}</option>`;
                    });
                    var html = `<select class="form-select" id="id_sms_${row.id}">
                        <option value="">-- Pilih --</option>
                        ${options}
                    </select>`;
                    return html;
                }
            },
            {
                aTargets: [3],
                className: 'text-end',
                mRender: function (data, type, row) {
                    var html = `
                    <button class="btn btn-sm btn-alt-primary px-4 btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Daftarkan Dosen" 
                        data-row="${row.DT_RowId}" onclick="handleDaftarkan(this)">
                        <i class="fa fa-arrow-right"></i>
                    </button>
                    `;
                    return html;
                }
            }
        ],
        dom: '<"toolbar"B>r<"table-responsive"t>ip',
        drawCallback: function() {
            $('.dataTables_paginate > .pagination').addClass('pagination-sm');
            $('[data-bs-toggle="tooltip"]').tooltip({
                container: 'body'
            });
        },
        language: datatable_lang
    });

    jQuery("#btnFilterDosen").click(function() {
        window.dataTableDosen.ajax.reload();
    });
    jQuery("#filter_dosen").on('keypress', function(e) {
        var code = e.keyCode || w.which;
        if (code === 13) {
            window.dataTableDosen.ajax.reload();
            e.preventDefault();
        }
    });
});

function handleDaftarkan(e) {
    var tr = ("#" + jQuery(e).data().row);
    var data = window.dataTableDosen.row(tr).data();

    var prodi = jQuery("#id_sms_" + data.id).val();

    if (prodi == '') {
        Swal.fire('Error', 'Silahkan Pilih Program Studi', 'error');
    } else {
        jQuery.ajax({
            type: 'POST',
            url: `${urlStore}`,
            data: {
                _token: GICILAB.csrfToken,
                id_sdm: data.id,
                id_sms: prodi
            },
            dataType: 'json',
            success: function (res) {
                if (res.meta.status == 'success') {
                    Swal.fire('Berhasil!', res.meta.message, 'success')
                    .then(function() {
                        window.dataTableDosen.ajax.reload();
                        window.dataTable.ajax.reload();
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
                } else if (err.status == 400) {
                    Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                } else {
                    Swal.fire('Error!', err.responseJSON.message, 'error');
                }
            }
        });
    }

}

window.handleDaftarkan = handleDaftarkan;