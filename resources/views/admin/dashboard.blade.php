@extends('layouts.backend')

@section('title', 'Dashboard')

@section('content')
    <div class="content">
        <div class="d-md-flex justify-content-md-between align-items-md-center py-3 pt-md-3 pb-md-0 text-center text-md-start">
            <div>
                <h1 class="h3 mb-1">
                    Dashboard
                </h1>
                <p class="fw-medium mb-0 text-muted">
                    {{ welcomeString() }}, {{ auth()->user()->name }}.
                </p>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-4">
                <div class="block block-rounded">
                    <div class="block-content">
                        <p>Under Construction...</p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="block block-rounded">
                    <div class="block-content">
                        <p>Under Construction...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection