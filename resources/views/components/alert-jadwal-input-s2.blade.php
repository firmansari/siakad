@inject('jadwal', 'App\Services\NilaiService')
@php
    $item = $jadwal->jadwalInput();
    $isJadwalInput = $jadwal->isJadwalInputS2();
@endphp

@if ($isJadwalInput)
<div class="alert alert-info" role="alert">
    <p class="mb-0 text-center fs-4 fw-semibold">
        PERIODE PENGINPUTAN NILAI MULAI DARI <u>{{ $item->tgl_mulai_nilai_s2->translatedFormat('d M Y') }}</u> SAMPAI <u>{{ $item->tgl_selesai_nilai_s2->translatedFormat('d M Y') }}</u>
    </p>
</div>
@else 
<div class="alert alert-danger" role="alert">
    <p class="mb-0 text-center fs-4 fw-semibold">
        JADWAL PENGINPUTAN NILAI SUDAH DITUTUP PADA TANGGAL <u>{{ $item->tgl_selesai_nilai_s2->translatedFormat('d M Y') }}</u>
    </p>
</div>
@endif