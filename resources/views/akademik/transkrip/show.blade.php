@extends('layouts.akademik')

@section('title', 'Transkrip Nilai')

@section('content')
    <x-title type="akademik" title="Detail">
        <li class="breadcrumb-item"><a href="{{ route('akademik.transkrip.index') }}">Transkrip Nilai</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Transkrip Akademik</h3>
            </div>
            <div class="block-content">

                <div class="table-responsive">
                    <table class="table table-borderless table-sm w-100">
                        <tr><th class="text-nowrap" width="100">Nama</th><td class="text-nowrap">: {{ $mahasiswa->nm_mhs }}</td><th class="text-nowrap" width="100">Program Studi</th><td class="text-nowrap">: {{ $mahasiswa->prodi }}</td></tr>
                        <tr><th class="text-nowrap">NIM</th><td class="text-nowrap">: {{ $mahasiswa->nim }}</td><th class="text-nowrap">Jenjang</th><td class="text-nowrap">: {{ $mahasiswa->jenjang }}</td></tr>
                        <tr><th class="text-nowrap">Tempat dan Tanggal Lahir</th><td class="text-nowrap">: {{ formatTanggal($mahasiswa->tgl_lahir) }}</td><th class="text-nowrap">Tanggal Yudisium</th><td>: </td></tr>
                        <tr><th class="text-nowrap">Fakultas</th><td>: </td><th class="text-nowrap">Tahun Masuk</th><td class="text-nowrap">: {{ $mahasiswa->thn_masuk }}</td></tr>
                        <tr><th class="text-nowrap">Akreditasi Program Studi</th><td colspan="3">: {{ $prodi->sk_selenggara }}</td></tr>
                    </table>
                </div>
            </div>
            <div class="block-content">
                @foreach ($items as $row)
                    <h3 class="content-heading mb-2">Semester : {{ $row['group_name'] }}</h3>
                    <div class="table-responsive">
                        <table class="table table-sm w-100 table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center" width="8" rowspan="2">No</th>
                                    <th class="text-start" rowspan="2">Kode</th>
                                    <th class="text-start" rowspan="2">Mata Kuliah</th>
                                    <th class="text-center" rowspan="2">Kredit</th>
                                    <th class="text-center" colspan="2">Mutu</th>
                                    <th class="text-center" rowspan="2">K X M</th>
                                    <th rowspan="2"></th>
                                </tr>
                                <tr>
                                    <th class="text-center">Huruf</th>
                                    <th class="text-center">Angka</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $jmlSks = 0;
                                $jmlKm = 0;   
                                @endphp
                                @foreach ($row['items'] as $item)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $item->kode_mk }}</td>
                                    <td>{{ $item->nm_mk }}</td>
                                    <td class="text-center">{{ number_format($item->sks_mk, 0) }}</td>
                                    <td class="text-center">{{ $item->nilai_huruf }}</td>
                                    <td class="text-center">{{ $item->nilai_angka }}</td>
                                    <td class="text-center">{{ $item->sks_mk * $item->nilai_indeks }}</td>
                                    <td class="text-end">
                                        @can('data.nilai.setMengulang')    
                                            @if ($item->is_mengulang == 0)
                                                <button type="button" data-id_kls="{{ $item->id_kls }}" data-id_reg_pd="{{ $item->id_reg_pd }}" data-status="1" class="btn btn-sm btn-outline-danger btnMengulang">Mengulang</button>
                                            @else
                                            <button type="button" data-id_kls="{{ $item->id_kls }}" data-id_reg_pd="{{ $item->id_reg_pd }}" data-status="0" class="btn btn-sm btn-outline-info btnMengulang">Tidak Mengulang</button>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                                @php
                                    $jmlSks += $item->sks_mk;
                                    $jmlKm += ($item->sks_mk * $item->nilai_indeks);
                                @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <span class="fw-bold d-block">SKS sudah ditempuh : {{ $jmlSks }}</span>
                    <span class="fw-bold d-block">Jumlah KM : {{ $jmlKm }}</span>
                    <span class="fw-bold d-block">IPS : {{ $jmlKm > 0 ? number_format($jmlKm/$jmlSks, 2) : 0 }}</span>
                    <a href="{{ route('akademik.transkrip.print', ['id' => $mahasiswa->id_pd, 'semester' => $row['group_id'] ]) }}" target="_blank" class="btn btn-outline-danger mt-3">
                        <i class="fa fa-print"></i> Cetak - Semester {{ $row['group_name'] }}
                    </a>

                    <a href="{{ route('akademik.integrasi.khs', ['id' => $mahasiswa->id_pd, 'periode' => $row['group_id']]) }}" class="btn btn-outline-info mt-3">
                        <i class="fa fa-sync"></i> Simpan Ke GICI Doc
                    </a>
                @endforeach
                <hr />
                <a href="{{ route('akademik.transkrip.print.ipk', $mahasiswa->id_pd) }}" target="_blank" class="btn btn-outline-warning mt-3">
                    <i class="fa fa-print"></i> Cetak IPK Sementara
                </a>
                <br />
                <br />
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    jQuery(function() {
        jQuery('.btnMengulang').click(function() {
            var data = jQuery(this).data();
            var idKls = data.id_kls;
            var idRegPd = data.id_reg_pd;
            var stat = data.status;

            Swal.fire({
                title: 'Perhatian!',
                html: `Apakah Anda yakin melakukan proses ini ?`,
                icon: 'warning',
                showCancelButton: true,
                allowOutsideClick: false,
                confirmButtonText: `Ya, lakukan proses ini`,
            }).then((result) => {
                if (result.value) {
                    jQuery.ajax({
                        type: 'post',
                        url: `/akademik/transkrip/${idRegPd}/set-mengulang`,
                        data: {
                            _token: GICILAB.csrfToken,
                            kelas: idKls,
                            status: stat,
                        },
                        success: function(res) {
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
        });
    });
</script>
@endsection