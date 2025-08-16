<nav id="sidebar" aria-label="Main Navigation">
    <div class="bg-header-dark">
        <div class="content-header bg-white-5">
            <a class="fw-semibold text-white tracking-wide" href="{{ route('admin.dashboard') }}">
                <span class="smini-visible">
                    SIAKAD App
                </span>
                <span class="smini-hidden">
                    SIAKAD App
                </span>
            </a>

            <div>
                <button type="button" class="btn btn-sm btn-alt-secondary" data-toggle="class-toggle"
                    data-target="#sidebar-style-toggler" data-class="fa-toggle-off fa-toggle-on"
                    onclick="Dashmix.layout('sidebar_style_toggle');Dashmix.layout('header_style_toggle');">
                    <i class="fa fa-toggle-off" id="sidebar-style-toggler"></i>
                </button>

                <button type="button" class="btn btn-sm btn-alt-secondary" data-toggle="class-toggle"
                    data-target="#dark-mode-toggler" data-class="far fa"
                    onclick="Dashmix.layout('dark_mode_toggle');">
                    <i class="far fa-moon" id="dark-mode-toggler"></i>
                </button>

                <button type="button" class="btn btn-sm btn-alt-secondary d-lg-none" data-toggle="layout"
                    data-action="sidebar_close">
                    <i class="fa fa-times-circle"></i>
                </button>
            </div>
        </div>
    </div>
    <div class="js-sidebar-scroll">
        @auth
        <div class="smini-hide">
            <div class="content-side content-side-full text-center bg-black-10 d-flex align-items-start flex-column">
                <div class="d-flex align-items-center">
                    <a class="img-link d-inline-block" href="{{ route('profile') }}">
                        <img class="img-avatar img-avatar48 img-avatar-thumb" src="{{ asset('media/logo_footer.png') }}?1" alt="" />
                    </a>
                    <div class="ms-3 text-start">
                        <a class="fw-semibold text-dual" href="{{ route('profile') }}">{{ auth()->user()->name }}</a>
                    </div>
                </div>
            </div>
        </div>
        @endauth
        <div class="content-side content-side-full">
            <ul class="nav-main">
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('home') ? ' active' : '' }}" href="{{ route('home') }}">
                        <i class="nav-main-link-icon fa fa-home"></i>
                        <span class="nav-main-link-name">Dashboard</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('krs/enroll') ? ' active' : '' }}" href="{{ route('krs.index') }}">
                        <i class="nav-main-link-icon fa fa-list"></i>
                        <span class="nav-main-link-name">Lihat KRS</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('krs/show') ? ' active' : '' }}" href="{{ route('krs.show') }}">
                        <i class="nav-main-link-icon fa fa-print"></i>
                        <span class="nav-main-link-name">Cetak KRS</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('khs') ? ' active' : '' }}" href="{{ route('khs.index') }}">
                        <i class="nav-main-link-icon fa fa-list"></i>
                        <span class="nav-main-link-name">Lihat KHS</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('transkrip') ? ' active' : '' }}" href="{{ route('transkrip.index') }}">
                        <i class="nav-main-link-icon fa fa-file-contract"></i>
                        <span class="nav-main-link-name">Transkrip Sementara</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('jadwal-kuliah') ? ' active' : '' }}" href="{{ route('jadwalkuliah.index') }}">
                        <i class="nav-main-link-icon fa fa-calendar"></i>
                        <span class="nav-main-link-name">Jadwal Kuliah</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('kehadiran') ? ' active' : '' }}" href="{{ route('kehadiran.index') }}">
                        <i class="nav-main-link-icon fa fa-check"></i>
                        <span class="nav-main-link-name">Kehadiran</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('kalender-akademik') ? ' active' : '' }}" href="{{ route('kalender.index') }}">
                        <i class="nav-main-link-icon fa fa-calendar-alt"></i>
                        <span class="nav-main-link-name">Kalender Akademik</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('prestasi') ? ' active' : '' }}" href="{{ route('prestasi.index') }}">
                        <i class="nav-main-link-icon fa fa-trophy"></i>
                        <span class="nav-main-link-name">Prestasi</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('mbkm') ? ' active' : '' }}" href="{{ route('mbkm.index') }}">
                        <i class="nav-main-link-icon fa fa-edit"></i>
                        <span class="nav-main-link-name">MBKM</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('lst') ? ' active' : '' }}" href="{{ route('lst.index') }}">
                        <i class="nav-main-link-icon fa fa-edit"></i>
                        <span class="nav-main-link-name">LST</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('profile-saya') ? ' active' : '' }}" href="{{ route('profile') }}">
                        <i class="nav-main-link-icon fa fa-user"></i>
                        <span class="nav-main-link-name">Profile Saya</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>