<div class="table-responsive">
    <table class="table table-sm table-striped table-hover w-100" id="dataTableKrs">
        <thead class="bg-light">
            <tr>
                <th class="text-center">No</th>
                <th>Kelas</th>
                <th>Mata Kuliah</th>
                <th class="text-center">SKS</th>
                <th>Dosen Pengampu</th>
                <th>Jadwal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="7" class="py-4 text-center">
                    Data belum tersedia.
                </td>
            </tr>
        </tbody>
    </table>
</div>

@push('js_after')
<script>
    let dataTableKrs;
    let urlData = '{{ route('krs.data.myKrs') }}';

    jQuery(function() {
        dataTableKrs = jQuery("#dataTableKrs").DataTable({
            processing: true,
            paging: false,
            ajax: {
                url: `${urlData}`,
                type: 'post', 
                data: function (d) {
                    d._token = GICILAB.csrfToken;
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            ordering: false,
            columns: [
                { data: null, className: 'text-center' },
                { data: "nm_kls" },
                { data: "nm_mk", 
                    mRender: function(data, type, row) {
                        var html = `${data} <br />
                        <span class="badge bg-secondary">${row.kode_mk}</span>`;
                        return html;
                    }
                },
                { data: "sks", className: 'text-center' },
                { data: null,  
                    mRender: function (data, type, row) {
                        var html = ``;
                        if (row.dosen.length > 0) {
                            row.dosen.forEach(function(dosen) {
                                html += `${dosen.nama} <br/>`;
                            });
                        }
                        return html;
                    }
                },
                { data: null,
                    mRender: function (data, type, row) {
                        var html = ``;
                        if (row.jadwal.length > 0) {
                            row.jadwal.forEach(function(jadwal) {
                                html += `${jadwal.hari}, ${jadwal.jam_mulai} s/d ${jadwal.jam_akhir} <br/>`;
                            });
                        }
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
    });
</script>
@endpush