@extends('layouts.akademik')

@section('title', 'Profile Saya')

@section('content')
    <x-title type="akademik" title="Profile Saya" />
    <div class="content">
        <div class="row">
            <div class="col-md-3">
                <div class="block block-rounded">
                    <div class="block-content py-3 d-flex justify-content-center">
                        <img src="{{ auth()->user()->avatar_url }}" alt="" class="img-avatar img-avatar128 mx-auto d-block" />
                    </div>
                </div>
                
            </div>
            <div class="col-md-9">
                <div class="block block-rounded">
                    <div class="block-content">
                        <div class="mb-4">
                            <label class="form-label d-block">Nama</label>
                            <span class="fw-bold">{{ auth()->user()->name }}</span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label d-block">Username</label>
                            <span class="fw-bold">{{ auth()->user()->username }}</span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label d-block">Email</label>
                            <span class="fw-bold">{{ auth()->user()->email }}</span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label d-block">Lokasi Kampus</label>
                            <span class="fw-bold">{{ auth()->user()->lokasi_cabang->lokasi }}</span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label d-block">Prodi</label>
                            @forelse (auth()->user()->prodis as $prodi)
                                <span class="fw-bold d-block">{{ $prodi->jenjang }} {{ $prodi->nm_lemb }}</span>
                            @empty 
                                <span class="fw-bold">-</span>
                            @endforelse
                        </div>
                        <div class="mb-4">
                            <label class="form-label d-block">Grup Pengguna</label>
                            @forelse (auth()->user()->roles as $role)
                                <span class="fw-bold d-block">{{ $role->name }}</span>
                            @empty
                                <span class="fw-bold">-</span>
                            @endforelse
                        </div>
                    </div>
                    <div class="block-content block-content-full bg-body">
                        <button type="button" class="btn btn-alt-primary" data-bs-toggle="modal" data-bs-target="#mChangeProfile">
                            <i class="fa fa-edit"></i> Edit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>   
    @include('akademik._change_profile') 
@endsection