@extends('layouts.akademik')

@section('title', 'Edit Nilai')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
<x-title type="akademik" title="Edit Nilai">
    <li class="breadcrumb-item"><a href="{{ route('akademik.nilai.index') }}">Nilai</a></li>
    <li class="breadcrumb-item"><a href="{{ route('akademik.nilai.show', $item->id_kls) }}">Detail</a></li>
</x-title>
<div class="content">
    <div class="block block-rounded">
        <div class="block-content">
            <table class="table table-sm table-hover table-borderless w-100">
                <tr><th width="125" class="text-nowrap">Mata Pelajaran</th><td>: {{ $item->matkul->nm_mk }} - ({{ $item->matkul->kode_mk }})</td><th width="125" class="text-nowrap">Program Studi</th><td>: {{ $prodi->jenjang->nm_jenj_didik }} {{ $prodi->nm_lemb }}</td></tr>
                <tr><th class="text-nowrap">Kelas</th><td>: {{ $item->nm_kls }}</td><th class="text-nowrap">Semester</th><td>: {{ $item->semester->nm_smt }}</td></tr>
                <tr>
                    <th class="text-nowrap">Dosen Pengajar</th>
                    <td colspan="3">
                        
                        <ul class="list-unstyled ps-2">
                            @foreach ($dosens as $row)
                                <li>{{ $row['nm_sdm'] }}</li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            </table>
            <x-alert-jadwal-input />
            <h3 class="content-heading mb-2">Mahasiswa</h3>
            <form id="frmEdit" action="{{ route('akademik.nilai.massUpdate', $item->id_kls) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id_sms" id="id_sms" value="{{ $item->id_sms }}" />
                <input type="hidden" name="id_smt" id="id_smt" value="{{ $item->id_smt }}" />
                <input type="hidden" name="id_mk" id="id_mk" value="{{ $item->id_mk }}" />
                <div class="table-responsive pb-3">
                    @php
                        $totalColspan = 0;
                        foreach ($bobot as $rowBobot) {
                            if ($rowBobot->bobot > 0) {
                                $totalColspan++;
                            }
                        }
                    @endphp
                    <table class="table table-sm table-hover w-100" id="dataTableMhs">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" width="10" rowspan="2">No</th>
                                <th class="text-start" rowspan="2">NIM</th>
                                <th class="text-start" rowspan="2">Nama Mahasiswa</th>
                                <th class="text-center" rowspan="2">Jurusan</th>
                                <th class="text-center" rowspan="2">Angkatan</th>
                                <th class="text-center bg-success-light" colspan="{{ $totalColspan }}">Komponen Nilai</th>
                                <th class="text-center bg-info-light" colspan="4">Capaian Pembelajaran</th>
                            </tr>
                            <tr>
                                @foreach ($bobot as $rowBobot)
                                @if ($rowBobot->bobot > 0)
                                <th class="text-center bg-success-light">{{ $rowBobot->unsur }}</th>
                                @endif
                                @endforeach
                                <th class="text-center bg-info-light">Sikap</th>
                                <th class="text-center bg-info-light">Pengetahuan</th>
                                <th class="text-center bg-info-light">Keterampilan Umum</th>
                                <th class="text-center bg-info-light">Keterampilan Khusus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mhs as $rowMhs)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>
                                        {{ $rowMhs['nim'] }}
                                        <input type="hidden" name="mhs[]" value="{{ $rowMhs['id_reg_pd'] }}" />
                                    </td>
                                    <td>{{ $rowMhs['nm_mhs'] }}</td>
                                    <td>{{ $rowMhs['prodi'] }}</td>
                                    <td class="text-center">{{ $rowMhs['thn_angkatan'] }}</td>
                                    @if ($rowMhs['nilai_detail'])
                                        @foreach ($rowMhs['nilai_detail'] as $rowNilai)
                                            @if($rowNilai->bobot > 0)
                                            <td width="120" class="bg-success-light">
                                                <input type="number" class="form-control" name="nilai[{{ $rowMhs['id_reg_pd'] }}][]" min="0" max="100" value="{{ $rowNilai->nilai }}" />
                                                <input type="hidden" name="komponen[{{ $rowMhs['id_reg_pd'] }}][]" value="{{ $rowNilai->komponen }}" />
                                                <input type="hidden" name="bobot[{{ $rowMhs['id_reg_pd'] }}][]" value="{{ $rowNilai->bobot }}" />
                                            </td>
                                            @endif
                                        @endforeach
                                    @else 
                                        @foreach($bobot as $rowBobot)
                                            @if($rowBobot->bobot > 0)
                                            <td width="120" class="bg-success-light">
                                                <input type="number" class="form-control" name="nilai[{{ $rowMhs['id_reg_pd'] }}][]" min="0" max="100" value="" />
                                                <input type="hidden" name="komponen[{{ $rowMhs['id_reg_pd'] }}][]" value="{{ $rowBobot->kode }}" />
                                                <input type="hidden" name="bobot[{{ $rowMhs['id_reg_pd'] }}][]" value="{{ $rowBobot->bobot }}" />
                                            </td>
                                            @endif
                                        @endforeach
                                    @endif
                                    <td class="bg-info-light">
                                        <input type="number" class="form-control" name="nilai_cp_1[{{ $rowMhs['id_reg_pd'] }}]" min="0.1" max="5" step="0.1" value="{{ $rowMhs['nilai_cp_1'] }}" style="width: 100px" />
                                    </td>
                                    <td class="bg-info-light">
                                        <input type="number" class="form-control" name="nilai_cp_2[{{ $rowMhs['id_reg_pd'] }}]" min="0.1" max="5" step="0.1" value="{{ $rowMhs['nilai_cp_2'] }}" style="width: 100px" />
                                    </td>
                                    <td class="bg-info-light">
                                        <input type="number" class="form-control" name="nilai_cp_3[{{ $rowMhs['id_reg_pd'] }}]" min="0.1" max="5" step="0.1" value="{{ $rowMhs['nilai_cp_3'] }}" style="width: 100px" />
                                    </td>
                                    <td class="bg-info-light">
                                        <input type="number" class="form-control" name="nilai_cp_4[{{ $rowMhs['id_reg_pd'] }}]" min="0.1" max="5" step="0.1" value="{{ $rowMhs['nilai_cp_4'] }}" style="width: 100px" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <button type="submit" class="btn btn-alt-primary float-end me-3">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    jQuery(function() {
        var btnEdit = Ladda.create(document.querySelector('#frmEdit button[type="submit"]'));
        jQuery("#frmEdit").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnEdit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            // window.location.reload();
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnEdit.stop();
            },
            error: function (err) {
                btnEdit.stop();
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
@endsection