@extends('layouts.simple')

@section('title', 'SIMAK GICI')

@section('content')
  <div class="hero bg-body-extra-light">
    <div class="hero-inner">
      <div class="content content-full text-center">
        <img src="{{ asset('media/logo_gici_new_2.png') }}" alt="GICI" class="img-fluid w-25" />
        <h1 class="fw-bold mb-2">
          SIMAK <span class="text-warning">GICI</span> <sup>1.0</sup>
        </h1>
        <h2 class="h4 fw-medium text-muted mb-5">
          Selamat Datang di Sistem Informasi Akademik <br/>
          GICI Business School
        </h2>
        <a class="btn btn-outline-dark px-6 py-3 d-inline-block" href="{{ route('home') }}">
          <i class="fa fa-fw fa-sign-in-alt opacity-50 me-1"></i> Memulai
        </a>
      </div>
    </div>
  </div>
@endsection
