@extends('layouts.akademik')
@section('title', 'Hapus Data Mahasiswa')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Hapus Data Mahasiswa" />
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="mb-4">
                            <label for="nim" class="form-label">Mahasiswa</label>
                            <select class="form-select" name="nim" id="nim">
                                <option value="">Pilih Mahasiswa</option>
                            </select>
                            <div class="alert alert-danger mt-3" role="alert">
                                Pastikan data yang dihapus sudah benar, karena data yang sudah dihapus tidak bisa dikembalikan
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="removeMhs()">
                            Proses
                        </button>
                    </div>
                    <div class="col-md-8 mb-3">
                        <h4 class="content-heading pt-0 mb-2">Daftar mahasiswa yang dihapus</h4>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Angkatan</th>
                                        <th>Prodi</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ $item->nim }}</td>
                                            <td>{{ $item->nm_mhs }}</td>
                                            <td>{{ $item->thn_angkatan }}</td>
                                            <td>{{ $item->jenjang }} {{ $item->nm_lemb }}</td>
                                            <td>{{ nama_lokasi($item->kode_lokasi) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    jQuery(function() {
        jQuery("#dataTable").DataTable({});

        jQuery("#nim").select2({
            width: '100%',
            allowClear: true,
            minimumInputLength: 3,
            placeholder: 'Cari Mahasiswa',
            ajax: {
                url: "{{ route('akademik.mahasiswahapus.search') }}",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: jQuery.map(data, function (item) {
                            return {
                                text: `${item.nim} - ${item.nm_mhs}`,
                                id: item.nim,
                                html: `<div class="media py-2">
                                    <div class="media-body">
                                        <div class="fw-600">${item.nim} - ${item.nm_mhs}</div>
                                    </div>
                                </div>`
                            }
                        })
                    }
                },
                data: function (params) {
                    return {
                        search: params.term,
                    }
                }
            },
            templateResult: function (data) {
                return data.html;
            },
            escapeMarkup: function(m) {
                return m;
            }
        });

        jQuery("#nim").change(function() {
            var nim = jQuery(this).val();
            console.log(nim);
        });
    });

    var removeMhs = function () {
        var nim = jQuery("#nim").val();

        Swal.fire({
            title: 'Yakin menghapus data mahasiswa ini ?',
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'post',
                    url: `/akademik/hapus-mahasiswa`,
                    data: {
                        _method: 'POST',
                        _token: GICILAB.csrfToken,
                        nim: nim
                    },
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    window.location.reload();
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
                        } else {
                            Swal.fire('Error!', err.responseJSON.message, 'error');
                        }
                    }
                });
            }
        })
    }
</script>
@endsection