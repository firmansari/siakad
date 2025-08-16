let dataTable;
let dataPermission;

window.dataTable = dataTable;
window.dataPermission = dataPermission;

jQuery(function() {
    window.dataTable = jQuery("#dataTable").DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: `${urlDataTable}`,
            type: 'POST',
            data: function (d) {
                d._token = GICILAB.csrfToken;
                d.search = jQuery("#search").val();
                d.lokasi = jQuery('input[name=filter_lokasi]:checked').val();
                d.prodi = jQuery('input[name=filter_prodi]:checked').val();
                d.angkatan = jQuery('input[name=filter_angkatan]:checked').val();
                d.jk = jQuery('input[name=filter_jk]:checked').val();
                d.agama = jQuery('input[name=filter_agama]:checked').val();
                d.status = jQuery('input[name=filter_status]:checked').val();
            },
            complete: function (e) {
                window.dataPermission = e.responseJSON.permission;
                if (e.responseJSON.permission.add) {
                    jQuery("#btnAdd").removeClass('d-none');
                    jQuery("#btnImportExcel").removeClass('d-none');
                    jQuery("#btnImportPMB").removeClass('d-none');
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
            { data: "nm_mhs", className: 'text-nowrap fw-semibold' },
            { data: "nim", className: '' },
            { data: "id_kelamin", orderable: false, className: 'text-center' },
            { data: "agama", className: 'text-nowrap', orderable: false },
            { data: "tgl_lahir", className: 'text-nowrap', orderable: false },
            { data: "jenjangprodi", orderable: false },
            { data: "sttaktif", orderable: false },
            { data: "thn_angkatan", className: 'text-center' },
            { data: "lokasi", className: 'text-center', orderable: false },
            { data: null, orderable: false }
        ],
        aoColumnDefs: [
            {
                aTargets: [1, 2],
                mRender: function(data, type, row) {
                    return data;
                }
            },
            {
                aTargets: [10],
                className: 'text-end text-nowrap',
                mRender: function (data, type, row) {
                    var html = `<div class="btn-group">
                        <a href="${urlIndex}/${row.nim}" class="btn btn-sm btn-alt-info js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Lihat Mahasiswa">
                            <i class="fa fa-search"></i>
                        </a>
                    </div>`;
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
    jQuery("#btnDownload").on('click', function() {
        shareToFileXlsGeneral(window.dataTable, "Data Mahasiswa")
    });
    jQuery("#btnPdf").on('click', function() {
        shareToFilePdfGeneral(window.dataTable, "Data Mahasiswa")
    });
    jQuery('#btnTable').on("click", function(e) {
        window.GenerateModalShowhideColumn(window.dataTable);
    });
    jQuery('input[name=filter_lokasi]').change(function(){
        window.dataTable.ajax.reload();
    });
    jQuery('input[name=filter_prodi]').change(function(){
        window.dataTable.ajax.reload();
    });
    jQuery('input[name=filter_status]').change(function(){
        window.dataTable.ajax.reload();
    });
    jQuery('input[name=filter_angkatan]').change(function(){
        window.dataTable.ajax.reload();
    });
    jQuery('input[name=filter_jk]').change(function(){
        window.dataTable.ajax.reload();
    });
    jQuery('input[name=filter_agama]').change(function(){
        window.dataTable.ajax.reload();
    });
});