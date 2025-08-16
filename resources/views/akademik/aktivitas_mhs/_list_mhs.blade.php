<x-app-modal id="mListMhs" title="Mahasiswa" modalSize="modal-xl">
    <div class="block-content">
        <div class="input-group mb-2">
            <input type="text" class="form-control" placeholder="Cari nama mahasiswa atau nim..." name="search" id="searchMhs" value="">
            <button type="button" id="btnSearchMhs" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
        </div>
        <div class="row">
            <div class="col-md-4">
                <select class="form-select" name="filter-angkatan" id="filter-angkatan">
                    <option value="">Pilih Angkatan</option>
                    @foreach ($angkatan as $row)
                        <option value="{{ $row->thn_angkatan }}">{{ $row->thn_angkatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="filter-prodi" id="filter-prodi">
                    <option value="">Pilih Prodi</option>
                    @foreach ($prodis as $row)
                        <option value="{{ $row->id_sms }}">{{ $row->jenjang }} {{ $row->nm_lemb }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="filter-lokasi" id="filter-lokasi">
                    <option value="">Semua Lokasi</option>
                    @foreach ($listLokasi as $row)
                    <option value="{{ $row->kode }}">{{ $row->lokasi }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="table-responsive pb-3">
            <table class="table table-hover table-bordered w-100" id="dataTableListMhs">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center" style="width: 10px;">No</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">NIM</th>
                        <th class="text-center">Prodi</th>
                        <th class="text-center">Angkatan</th>
                        <th class="text-center">Peran Peserta</th>
                        <th class="text-center"></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div class="block-content block-content-full text-end bg-body">
        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
    </div>
</x-app-modal>

@push('js_after')
<script>
    let dataTableListMhs;
    jQuery(function() {
        dataTableListMhs = jQuery("#dataTableListMhs").DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.userMhs.data.mhsAktif') }}",
                data: function (d) {
                    d.search = jQuery("#searchMhs").val();
                    d.angkatan = jQuery("#filter-angkatan").val();
                    d.prodi = jQuery("#filter-prodi").val();
                    d.lokasi = jQuery("#filter-lokasi").val();
                },
                complete: function (e) {

                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[1, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "nim", className: 'fw-semibold' },
                { data: "nm_mhs", className: 'text-nowrap' },
                { data: "jenjangprodi", className: 'text-nowrap', orderable: false },
                { data: "thn_angkatan", className: 'text-center', orderable: false },
                { data: null, orderable: false, className: 'text-center',
                    mRender: function (data, type, row) {
                        var html = `<select class="form-control" id="jns_peran_mhs_${row.nim}">
                            <option value="">Pilih Peran Peserta</option>
                            <option value="1">Ketua</option>
                            <option value="2">Anggota</option>
                            <option value="3">Personal</option>
                        </select>`;
                        return html;
                    }
                },
                { data: null, orderable: false, className: 'text-end',
                    mRender: function (data, type, row) {
                        var html = `<div class="btn-group">
                            <button type="button" class="btn btn-sm btn-alt-info js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Pilih Mahasiswa"
                                data-row="${row.DT_RowId}" onclick="tambahPeserta(this)">
                                <i class="fa fa-check-alt"></i> Tambahkan
                            </button>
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

        jQuery("#btnSearchMhs").click(function() {
            dataTableListMhs.ajax.reload();
        });
        jQuery("#searchMhs").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTableListMhs.ajax.reload();
                e.preventDefault();
            }
        });
        jQuery("#filter-angkatan, #filter-prodi, #filter-lokasi").change(function(){
            dataTableListMhs.ajax.reload();
        });
    });

    var tambahPeserta = function (ev) {
        var tr = ("#" + jQuery(ev).data().row);
        var data = dataTableListMhs.row(tr).data();
        var idAktmhs = '{{ $item->id_akt_mhs }}';
        var jns_peran_mhs = jQuery(`#jns_peran_mhs_${data.nim}`).val();

        jQuery.ajax({
            type: 'post',
            url: `/akademik/aktivitas-mhs/${idAktmhs}/store-peserta`,
            data: {
                _token: GICILAB.csrfToken,
                id_akt_mhs: idAktmhs,
                id_pd: data.id,
                jns_peran_mhs: jns_peran_mhs
            },
            dataType: 'json',
            success: function (res) {
                if (res.meta.status == 'success') {
                    Swal.fire('Berhasil', res.meta.message, 'success')
                        .then(function() {
                            dataTableListMhs.ajax.reload();
                        });
                } else {
                    Swal.fire('Error', res.meta.message, 'error');
                }
            },
            error: function (err) {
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
                } else {
                    Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                }
            }
        });
    }
</script>
@endpush