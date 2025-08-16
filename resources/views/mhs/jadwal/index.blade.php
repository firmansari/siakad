@extends('layouts.default')
@section('title', 'Jadwal Kuliah')

@section('content')
    <x-title type="student" title="Jadwal Kuliah" />
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless">
                        <tr><th class="text-nowrap" width="100">Program Studi</th><td>: {{ $mahasiswa->jenjangprodi }}</td></tr>
                        <tr><th class="text-nowrap">Semester</th><td>: {{ $semester->nm_smt }}</td></tr>
                    </table>
                </div>
                <div class="row">
                    @forelse ($data as $row)
                    <div class="col-md-6 col-xl-3">
                        <a class="block block-rounded bg-gd-dusk" href="javascript:void(0)">
                          <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                            <div class="me-3">
                              <p class="fw-semibold text-white mb-0">{{ nama_hari($row->hari) }}</p>
                              <p class="fs-sm text-white-75 mb-0">
                                Jam Ke : {{ $row->jamke }}
                              </p>
                              <p class="text-white mb-0">
                                {{ $row->nm_mk }} - ({{ $row->kode_mk }})
                              </p>
                            </div>
                          </div>
                        </a>
                    </div>
                    @empty 
                    <div class="col-md-6 col-xl-3">
                        <p class="py-3">
                          Jadwal Belum Tersedia.
                        </p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection