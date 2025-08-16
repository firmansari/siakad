let dataTable;
let dataPermission;

window.dataTable = dataTable;
window.dataPermission = dataPermission;

jQuery(function() {
    window.dataTable = jQuery("#dataTable").DataTable({
        iDisplayLength: 100,
        processing: true,
        serverSide: true,
        ajax: {
            url: `${urlIndex}`,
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
        },
        order: [[1, 'asc']],
        columns: [
            { data: null, orderable: false },
            { data: "nm_sdm" },
            { data: "jenjangprodi", orderable: false, className: 'text-center' },
            { data: "total_mahasiswa", orderable: false, className: 'text-center'  },
            { data: null, orderable: false }
        ],
        aoColumnDefs: [
            {
                aTargets: [4],
                className: 'text-end',
                mRender: function (data, type, row) {
                    var html = `
                    <a href="/admin/dosen/penugasan/${row.id}" class="btn btn-sm btn-outline-info btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Lihat Detail" data-row="${row.DT_RowId}" onclick="tableDetail(this)">
                        <i class="fa fa-search"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-danger btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Dosen PA" data-row="${row.DT_RowId}">
                        <i class="fa fa-trash"></i>
                    </button>
                    `;
                    return html;
                }
            }
        ],
        dom: '<"table-responsive"t><"d-md-flex justify-content-between py-1"<"mr-auto font-size-sm"i>p>',
        drawCallback: function() {
            $('.dataTables_paginate > .pagination').addClass('pagination-sm');
            $('[data-bs-toggle="tooltip"]').tooltip({
                container: 'body'
            });
        },
        language: datatable_lang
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