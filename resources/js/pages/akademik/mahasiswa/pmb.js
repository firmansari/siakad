let dataTable;

window.dataTable = dataTable;

jQuery(function() {
    window.dataTable = jQuery("#dataTable").DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: `${urlDataTable}`,
            type: 'POST',
            data: function (d) {
                d._token = GICILAB.csrfToken;
            }
        },
        fnRowCallback: function (nRow, row, iDisplayLength) {
            var oSettings = this.fnSettings();
            jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
        },
        columns: [
            { data: null, orderable: false },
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
});