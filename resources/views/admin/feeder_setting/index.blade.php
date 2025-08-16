@extends('layouts.backend')

@section('title', 'Neo Feeder Setting')

@section('content')
    <x-title type="admin" title="Neo Feeder Setting" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mEdit" id="btnEdit">
                <i class="fa fa-fw fa-edit"></i> Edit 
            </a>
        </div>
    </div>
    <div class="content pt-3">
        <div class="block block-rounded" id="block-detail">
            <div class="block-content">
                <div class="mb-4">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control-plaintext" name="username" id="username" value="{{ $setting->username ?? '-' }}" readonly>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control-plaintext" name="password" id="password" value="xxxx" readonly>
                </div>
                <div class="mb-4">
                    <label for="url" class="form-label">URL Live</label>
                    <input type="text" class="form-control-plaintext" name="url" id="url" value="{{ $setting->url_live ?? '-' }}" readonly>
                </div>
                <div class="mb-4">
                    <label for="url_sandbox" class="form-label">URL Sandbox</label>
                    <input type="text" class="form-control-plaintext" name="url_sandbox" id="url_sandbox" value="{{ $setting->url_sandbox ?? '-' }}" readonly>
                </div>
                <div class="mb-4">
                    <label for="mode" class="form-label">Mode</label>
                    <input type="text" class="form-control-plaintext" name="mode" id="mode" value="{{ $setting->mode ?? '-' }}" readonly>
                </div>
            </div>
        </div>
    </div>
    @include('admin.feeder_setting._edit')
@endsection