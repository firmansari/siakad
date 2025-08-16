@extends('layouts.error')

@section('title', '404 Not Found')

@section('content')
    <div class="bg-image" style="">
        <div class="row g-0 justify-content-end">
            <div class="col-md-7 bg-body-extra-light d-flex justify-content-center align-items-center">
                <img src="{{ asset('media/404-error-page.gif') }}" alt="Error 404" width="800" height="343" />
            </div>
            <div class="hero-static col-md-5 d-flex flex-column bg-body-extra-light">
                <div class="flex-grow-0 p-5">
                    <a class="link-fx fw-bold fs-2" href="#">
                        <span class="text-dark">Siakad</span><span class="text-primary">GICI</span>
                    </a>
                    <p class="text-uppercase fw-bold fs-sm text-muted mb-0">
                        Sistem Informasi Akademik GICI
                    </p>
                </div>

                <div class="flex-grow-1 d-flex align-items-center p-5 bg-body-light">
                    <div class="w-100">
                        <p class="text-danger fs-4 fw-bold text-uppercase mb-2">
                            404 Error
                        </p>
                        <h1 class="fw-bold mb-2">
                            Page Not Found
                        </h1>
                        <p class="fs-4 fw-medium text-muted mb-5">
                            We are sorry but the page you are looking for was not found.
                        </p>
                        <a class="btn btn-lg btn-alt-danger" href="javascript:void(0);" onclick="window.history.go(-1); return false;">
                            <i class="fa fa-arrow-left opacity-50 me-1"></i> Back to previous page
                        </a>
                    </div>
                </div>

                <ul class="list-inline flex-gow-1 p-5 fs-sm fw-medium mb-0">
                    <li class="list-inline-item">
                        <a class="text-muted" href="javascript:void(0)">
                            Support
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a class="text-muted" href="javascript:void(0)">
                            Contact
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
