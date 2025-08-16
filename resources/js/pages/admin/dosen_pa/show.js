let dataTable;
let dataTableMhsProdi;
let dataPermission;

window.dataTable = dataTable;
window.dataPermission = dataPermission;

jQuery(function() {
    window.dataTable = jQuery("#dataTable").DataTable({
        iDisplayLength: 35,
        processing: true,
        ajax: {
            url: `${urlData}`,
            data: function (d) {
                d.search = jQuery("#search").val();
            },
            complete: function (e) {
                window.dataPermission = e.responseJSON.permission;
                if (e.responseJSON.permission.add) {
                    jQuery("#btnAdd").removeClass('d-none');
                }
            }
        },
        fnRowCallback: function (nRow, row, iDisplayLength) {
            var oSettings = this.fnSettings();
            jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);

            if (oSettings.json.permission.remove) {
                var btn = `
                    <button type="button" class="btn btn-sm btn-alt-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus"
                        data-row="${row.DT_RowId}" onclick="removeMhs(this)">
                        <i class="fa fa-trash me-2"></i> Hapus
                    </button>
                `;

                jQuery("td:last", nRow).prepend(btn);
            }
        },
        order: [[2, 'asc']],
        columns: [
            { data: null, orderable: false, width: 10 },
            { data: "nim" },
            { data: "nm_mhs" },
            { data: "thn_angkatan", className: 'text-center' },
            { data: null, orderable: false }
        ],
        aoColumnDefs: [
            {
                aTargets: [4],
                className: 'text-end',
                mRender: function (data, type, row) {
                    var html = ``;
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

    window.dataTableMhsProdi = jQuery("#dataTableMhsProdi").DataTable({
        iDisplayLength: 10,
        processing: true,
        serverSide: true,
        ajax: {
            url: `${urlDataMhsProdi}`,
            data: function (d) {
                d.search = jQuery("#filter_mhs").val();
                d.angkatan = jQuery("#filter-angkatan").val();
                d.prodi = `${idSms}`;
            },
            complete: function (e) {
            }
        },
        fnRowCallback: function (nRow, row, iDisplayLength) {
            var oSettings = this.fnSettings();
            jQuery("td:eq(1)", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
        },
        order: [[2, 'asc']],
        columns: [
            { data: null, orderable: false, width: 10 },
            { data: null, orderable: false, width: 10 },
            { data: "nim" },
            { data: "nm_mhs" },
            { data: "thn_angkatan", orderable: false, className: 'text-center' },
            { data: null, orderable: false }
        ],
        aoColumnDefs: [
            {
                aTargets: [0],
                mRender: function (data, type, row) {
                    var html = `<button class="btn btn-sm btn-outline-primary js-tooltip-enabled" data-bs-toggle="tooltip" title="Tambahkan Mahasiswa"
                     data-row="${row.DT_RowId}" onclick="tambahMhs(this)">
                        <i class="fa fa-check"></i> Tambahkan
                    </button>`;
                    return html;
                }
            },
            {
                aTargets: [5],
                mRender: function (data, type, row) {
                    var html = ``;
                    if (row.dosen_pa) {
                        html = `${row.dosen_pa.nm_sdm}`;
                    }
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

    jQuery("#filter-angkatan").change(function() {
        window.dataTableMhsProdi.ajax.reload();
    });

    jQuery("#btnSearch").click(function() {
        window.dataTable.ajax.reload();
    });
    jQuery("#search").on('keypress', function(e) {
        var code = e.keyCode || w.which;
        if (code === 13) {
            window.dataTable.ajax.reload();
            e.preventDefault();
        }
    });
});

function tambahMhs(e) {
    var tr = ("#" + jQuery(e).data().row);
    var data = window.dataTableMhsProdi.row(tr).data();

    jQuery.ajax({
        type: 'POST',
        url: `${urlStoreMhs}`,
        data: {
            _token: GICILAB.csrfToken,
            id_pd: data.id,
            id_sdm: `${idSdm}`
        },
        dataType: 'json',
        success: function (res) {
            if (res.meta.status == 'success') {
                Swal.fire('Berhasil!', res.meta.message, 'success')
                .then(function() {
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

function removeMhs(e) {
    var tr = ("#" + jQuery(e).data().row);
    var data = window.dataTable.row(tr).data();

    jQuery.ajax({
        type: 'POST',
        url: `${urlDeleteMhs}`,
        data: {
            _token: GICILAB.csrfToken,
            _method: 'DELETE',
            id_pd: data.id,
            id_sdm: `${idSdm}`
        },
        dataType: 'json',
        success: function (res) {
            if (res.meta.status == 'success') {
                Swal.fire('Berhasil!', res.meta.message, 'success')
                .then(function() {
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

window.tambahMhs = tambahMhs;
window.removeMhs = removeMhs;