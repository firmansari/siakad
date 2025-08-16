@extends('layouts.auth')

@section('title', 'Login')

@section('css')
    <style>
        .gradient-text {
            background: linear-gradient(to right, #8B1786, #7351c0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
        }
    </style>
@endsection
@section('js')
    {{-- {!! ReCaptcha::htmlScriptTagJsApi() !!} --}}
@endsection

@section('content')
    <div class="bg-image" style="background-image: url('{{ asset('media/background_school.png') }}');background-repeat: repeat;background-size: auto;">
        <div class="row g-0 bg-black-25">
            <div class="hero-static col-md-4 d-flex align-items-center bg-body-extra-light">
                <div class="p-3 w-100">

                    
                    <div class="row g-0 justify-content-center">
                        <div class="col-sm-7 col-xl-10">
                            <div class="mb-3 text-center">
                                <img src="{{ asset('media/logo_stie_paripurna.png') }}" alt="SIAKAD App" class="img-fluid" />
                                <p class="fw-bold fs-sm text-muted">Silahkan login terlebih dahulu</p>
                            </div>
                        </div>
                        <div class="col-sm-7 col-xl-10">
                            <form class="js-validation-signin" action="{{ route('login') }}" method="POST">
                                @csrf
                                <div class="py-3">
                                    <div class="mb-4">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text"
                                            class="form-control form-control-lg form-control-alt @error('username') is-invalid @enderror"
                                            id="username" name="username" placeholder="Username">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <label for="password" class="form-label">Password</label>
                                        <div class="input-group">
                                            <input type="password"
                                                class="form-control form-control-lg form-control-alt @error('password') is-invalid @enderror"
                                                id="password" name="password" placeholder="Password">
                                            <button type="button" class="btn btn-alt-secondary" id="togglePassword">
                                                <i class="fa fa-eye" id="toggleIcon"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    {{-- <div class="mb-4">
                                        {!! htmlFormSnippet() !!}
                                    </div> --}}
                                </div>
                                <div class="mb-4">
                                    <button type="submit" class="btn w-100 btn-lg btn-primary">
                                        <i class="fa fa-fw fa-sign-in-alt opacity-50 me-1"></i> Sign In
                                    </button>
                                </div>
                            </form>
                        </div>
                        <span class="text-center text-muted fs-sm">Versi {{ appVersion() }}</span>
                    </div>
                </div>
            </div>

            <div class="hero-static col-md-8 d-none d-md-flex align-items-space-between justify-content-md-left text-md-left">
                <div class="p-5 d-flex flex-column justify-content-between">
                    <div class="pt-5">
                        <p class="display-4 fw-bold text-primary mb-0 gradient-text">
                            SIAKAD
                        </p>
                        <p class="display-4 fw-bold text-primary mb-5 gradient-text">
                            Sistem Informasi Akademik
                        </p>
                    </div>
                    <div class="pt-10">
                        <p class="fw-semibold text-white-75 mb-7 fs-sm">
                            Copyright &copy; <span data-toggle="year-copy"></span>
                            <span class="px-2">&#8226;</span>
                            <span class="">Versi {{ appVersion() }}</span>
                        </p>
                    </div>
                </div>
            </div>

            
        </div>
    </div>

@endsection

@push('js_after')
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const toggleIcon = document.querySelector('#toggleIcon');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            toggleIcon.classList.toggle('fa-eye-slash');
        });
    </script>
@endpush
