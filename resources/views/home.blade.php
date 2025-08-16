@extends('layouts.default')
@section('title', 'Dashboard')

@section('css')
  <link rel="stylesheet" href="{{ asset('js/plugins/slick-carousel/slick.css') }}">
  <link rel="stylesheet" href="{{ asset('js/plugins/slick-carousel/slick-theme.css') }}">
@endsection

@section('content')
<div class="content">
    <div class="d-md-flex justify-content-md-between align-items-md-center py-3 pt-md-3 pb-md-0 text-center text-md-start">
        <div>
            <h1 class="h3 mb-1">
                Dashboard
            </h1>
            <p class="fw-medium mb-0 text-muted">
                Selamat Datang, {{ auth()->user()->name }}.
            </p>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-md-4">
            <h2 class="content-heading mb-2">Jadwal Kuliah</h2>
            <div class="block block-rounded block-bordered">
                <div class="block-content">
                    <div class="js-slider" data-dots="true" data-arrows="false" data-autoplay="true" id="dataJadwal">
                        
                    </div>
                </div>
            </div>
            <h2 class="content-heading pt-0 mb-2">Kalender Akademik</h2>
            <div class="block block-rounded">
                <div class="block-content">
                    <table class="table table-borderless table-striped table-hover" id="tblKalender">
                        <tbody>
                        </tbody>
                    </table>
                    <a href="{{ route('kalender.index') }}" class="btn btn-outline-secondary mb-3" id="linkKalenderAkademik">
                        Lihat Kalender Akademik Lainnya
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            @include('mhs._menu_dashboard')
            <h2 class="content-heading mb-2">Informasi / Pengumuman</h2>
            <div class="row items-push">
                @for ($i = 1; $i < 2; $i++)
                <div class="col-lg-12">
                  <a class="block block-rounded block-link-pop h-100 mb-0" href="javascript:void(0)">
                    <div class="block-content">
                        <p>Data belum tersedia.</p>
                        
                    </div>
                  </a>
                </div>
                @endfor
            </div>
        </div>
        
    </div>
</div>
@endsection

@section('js')
<script src="{{ asset('js/plugins/slick-carousel/slick.min.js') }}"></script>
<script>
  const urlBase = '{{ route('landing') }}';
</script>
@vite(['resources/js/pages/mahasiswa/home.js'])
@endsection