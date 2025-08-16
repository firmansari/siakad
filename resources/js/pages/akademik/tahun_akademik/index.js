import { itemAction } from "./func";

let dataTable;

window.itemAction = itemAction;
window.dataTable = dataTable;

jQuery(function() {
    window.dataTable = jQuery("#dataTable").DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        ajax: {
            url: `${urlDataTable}`,
            data: function (d) {
                d.search = '';
            },
            complete: function (e) { }
        },
        fnRowCallback: function (nRow, row, iDisplayLength) {
            var oSettings = this.fnSettings();
            jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
        },
        order: [[1, 'asc']],
        columns: [
            { data: null, orderable: false, width: 10 },
            { data: "id_semester", className: 'text-center' },
            { data: "tahun", className: 'text-center' },
            { data: "nm_smt", className: 'text-start' },
            { data: "semester", className: 'text-center', 
                mRender: function (data, type, row) {
                    let html = '';
                    if (row.semester == 1) {
                        html = `<span class="badge bg-info">GANJIL</span>`;
                    } else if (row.semester == 2) {
                        html = `<span class="badge bg-success">GENAP</span>`;
                    } else if (row.semester == 3) {
                        html = `<span class="badge bg-secondary">PENDEK</span>`;
                    }
                    return html;
                }
            },
            { data: "tgl_mulai", className: 'text-center' },
            { data: "tgl_selesai", className: 'text-center' },
            { data: "tgl_mulai_krs", className: 'text-center' },
            { data: "tgl_selesai_krs", className: 'text-center' },
            { data: "tgl_mulai_nilai", className: 'text-center' },
            { data: "tgl_selesai_nilai", className: 'text-center' },
            { data: "tahun", className: 'text-center',
                mRender: function (data, type, row) {
                    let html = '';
                    if (row.aktif == 1) {
                        html = `<span class="badge bg-success">AKTIF</span>`;
                    }
                    
                    return html;
                }
            },
            { data: "tahun", className: 'text-center', 
                mRender: function (data, type, row) {
                    let html = '';

                    html = `<button class="btn btn-sm btn-info">
                        <i class="fa fa-fw fa-edit"></i> Edit
                    </button>`;

                    // var cssGanjil = (row.tahun == row.tahun_aktif && row.semester == 1) ? `primary` : `outline-secondary`;
                    // var disableGanjil = (row.tahun == row.tahun_aktif && row.semester == 1) ? `disabled` : ``;
                    // var cssGenap = (row.tahun == row.tahun_aktif && row.semester == 2) ? `primary` : `outline-secondary`;
                    // var disableGenap = (row.tahun == row.tahun_aktif && row.semester == 2) ? `disabled` : ``;

                    // var html = `
                    //     <button class="btn js-bs-tooltip-enabled btn-${cssGanjil}" ${disableGanjil} data-bs-toggle="tooltip" title="Update Ke Semester ${row.tahun} Ganjil"
                    //         data-confirm_title="Set Tahun Akademik" 
                    //         data-confirm_msg="Update Ke Semester ${row.tahun} Ganjil ?" 
                    //         onclick="itemAction(this)" data-id="${row.tahun}1">GANJIL</button>
                    //     <button class="btn js-bs-tooltip-enabled btn-${cssGenap}" ${disableGenap} data-bs-toggle="tooltip" title="Update Ke Semester ${row.tahun} Genap"
                    //         data-confirm_title="Set Tahun Akademik" 
                    //         data-confirm_msg="Update Ke Semester ${row.tahun} Genap ?" 
                    //         onclick="itemAction(this)" data-id="${row.tahun}2">GENAP</button>
                    // `;
                    return html;
                }
            }
        ],
        aoColumnDefs: [],
        dom: '<"toolbar"B>r<"table-responsive"t>ip',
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

    jQuery('#btnAdd').click(function() {
        Swal.fire({
            title: 'Tambah Data',
            text: 'Anda Yakin Menambahkan Data Tahun Akademik ?',
            showCancelButton: 'text',
            confirmButtonText: 'Ya'
        }).then((result) => {
            if (result.value) {
                Dashmix.layout('header_loader_on');

                const params = {
                    _token: GICILAB.csrfToken
                };

                return fetch(`${urlStore}`, {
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
                        window.dataTable.ajax.reload();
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
    });
});

