@extends('layouts.auth')

@section('title', 'Registrasi Ulang KRS')

@section('css')
<link rel="stylesheet" href="{{ asset('js/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('js/plugins/ladda/ladda.min.css') }}">
@endsection

@section('content')
    <div class="content d-flex flex-col justify-content-center align-items-center min-vh-100">
        <div class="row w-100 justify-content-center">
            <div class="col-md-6">
                <div class="block block-rounded" id="block-data">
                    <div class="block-content text-center">
                        <img src="{{ asset('media/logo_footer.png') }}" alt="GICI" class="img-fluid" />
                    </div>
                    <div class="block-header block-header-default">
                        <h1 class="block-title text-center">FORMULIR REGISTRASI ULANG KRS</h1>
                    </div>
                    <div class="block-content">
                        <div class="mb-4">
                            <label for="searchNim" class="form-label">NIM</label>
                            <input type="text" class="form-control form-control-lg" placeholder="Masukkan NIM" name="searchNim" id="searchNim">
                            <p class="p-2 text-secondary">Pastikan Anda sudah melakuan pembayaran her registrasi di bagian keuangan.</p>
                        </div>
                        <div class="mb-4">
                            <button type="button" class="btn btn-primary" id="btnSearchNim">
                                Lanjutkan <i class="fa fa-fw fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    <form id="frm" action="{{ route('register-ulang-store') }}" method="post">
                        @csrf
                        <div class="block-content" id="block-pribadi" style="display: none;">
                            <h2 class="content-heading">Data Pribadi</h2>
                            <div class="mb-4">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" name="name" id="name" required>
                            </div>
                            <div class="mb-4">
                                <label for="gender" class="form-label">Jenis Kelamin</label>
                                <select class="form-select form-select-lg" name="gender" id="gender">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="place_dob" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="place_dob" id="place_dob" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-4">
                                        <label for="dob" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="dob" id="dob" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" name="nim" id="nim" required readonly>
                            </div>
                            <div class="mb-4">
                                <label for="phone" class="form-label">No. HP / Telp <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" name="phone" id="phone" required>
                            </div>
                            <div class="mb-4">
                                <label for="phone2" class="form-label">No. HP Alternatif / Keluarga</label>
                                <input type="text" class="form-control form-control-lg" name="phone2" id="phone2">
                            </div>
                            <div class="mb-4">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-lg" name="email" id="email" required>
                            </div>
                            <div class="mb-4">
                                <label for="address" class="form-label">Alamat Rumah Lengkap <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-lg" name="address" id="address" rows="4" required></textarea>
                            </div>
                            <div class="mb-4">
                                <label for="office_name" class="form-label">Nama Kantor / Perusahaan</label>
                                <input type="text" class="form-control form-control-lg" name="office_name" id="office_name">
                            </div>
                            <div class="mb-4">
                                <label for="office_address" class="form-label">Alamat Kantor / Perusahaan</label>
                                <textarea class="form-control form-control-lg" name="office_address" id="office_address" rows="4"></textarea>
                            </div>
                            <div class="mb-4">
                                <label for="prodi_code" class="form-label">Program Studi <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg" name="prodi_code" id="prodi_code">
                                    <option value="">Pilih Program Studi</option>
                                    <option value="61201">S1 Manajemen</option>
                                    <option value="62201">S1 Akuntansi</option>
                                    {{-- <option value="61101">S2 Manajemen</option> --}}
                                    {{-- <option value="61404">D3 Pemasaran</option> --}}
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="waktu_kuliah" class="form-label">Waktu Perkuliahan <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg" name="waktu_kuliah" id="waktu_kuliah">
                                    <option value="">Pilih Waktu Perkuliahan</option>
                                    <option value="Pagi">Pagi</option>
                                    <option value="Malam">Malam</option>
                                    <option value="Shift/Campuran">Shift/Campuran</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg" name="semester" id="semester">
                                    <option value="">Pilih Semester</option>
                                    @for ($i = 1; $i < 9; $i++)
                                    <option value="{{ $i }}">Semester {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="block-content" id="block-matkul" style="display: none;">
                            <h2 class="content-heading">Mata Kuliah Yang Ditempuh</h2>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-active">
                                        <tr>
                                            <th style="width: 10px;">No.</th>
                                            <th>Kode</th>
                                            <th>Mata Kuliah</th>
                                            <th class="text-center">SKS</th>
                                        </tr>
                                    </thead>
                                    <tbody id="matkul-tbody">
    
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Total SKS : </th>
                                            <th class="text-center" id="total_sks"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="block-content block-content-full text-center bg-body-light" id="block-btn-submit" style="display: none;">
                            <button type="submit" class="btn btn-lg btn-primary py-2 px-4">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js_after')
<script>
    let matkuls = [];
    jQuery(function() {
        var btnSearchNim = Ladda.create(document.querySelector('#btnSearchNim'));

        jQuery("#btnSearchNim").click(function() {
            let search = jQuery('#searchNim').val();

            if (search == '') {
                Swal.fire('Error!', 'NIM harus diisi', 'error');
            } else {
                jQuery.ajax({
                    type: 'POST',
                    url: `/register-ulang-krs/cek-pembayaran`,
                    data: {
                        _token: GICILAB.csrfToken,
                        nim: jQuery('#searchNim').val(),
                        category: 'her-regis'
                    },
                    beforeSend: function () {
                        btnSearchNim.start();
                    },
                    success: function (res) {
                        console.log(res);
                        if (res.meta.status == 'success') {
                            jQuery('#block-pribadi').show();
                            jQuery('#block-matkul').show();
                            jQuery('#block-btn-submit').show();
    
                            let data = res.data;
    
                            jQuery('#name').val(data.name);
                            jQuery('#gender').val(data.gender);
                            jQuery('#place_dob').val(data.place_dob);
                            jQuery('#dob').val(data.dob);
                            jQuery('#nim').val(data.nim);
                            jQuery('#phone').val(data.phone);
                            jQuery('#email').val(data.email);
                            jQuery('#prodi_code').val(data.prodi_kode);

                            matkuls = data.matkuls;

                            jQuery('#semester').val(data.semester).trigger('change');
                        } else {
                            Swal.fire('Error!', res.meta.message, 'error');
                        }
                    },
                    complete: function () {
                        btnSearchNim.stop();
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
                            Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                        }
                    }
                });
            }

        });

        jQuery("#semester").change(function() {
            const semester = jQuery('#semester').val();
            console.log(semester);
            const filterMatkuls = matkuls.filter(m => m.semester == semester);

            console.log(filterMatkuls);

            jQuery('#matkul-tbody').empty();
            let totalSks = 0;
            filterMatkuls.forEach((item, index) => {
                const row = `<tr>
                    <td>${index + 1}</td>
                    <td>${item.kode_mk}</td>
                    <td>${item.nama_mk}</td>
                    <td class="text-center">
                        ${item.sks}
                        <input type="hidden" name="matkuls[]" value="${item.id}" />
                    </td>
                </tr>`;
                jQuery('#matkul-tbody').append(row);
                totalSks += item.sks;
            });

            jQuery('#total_sks').html(totalSks);
        });

        var btnSubmit = Ladda.create(document.querySelector('#frm button[type="submit"]'));
        jQuery("#frm").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnSubmit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            window.location = `/register-ulang-krs/success`;
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnSubmit.stop();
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
                    Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                }
            }
        });
    });
</script>
@endpush