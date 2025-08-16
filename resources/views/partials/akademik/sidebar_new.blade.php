<nav id="sidebar" aria-label="Main Navigation">
    <div class="bg-header-dark">
        <div class="content-header bg-white-5">
            <a class="fw-semibold text-white tracking-wide" href="/">
                <span class="smini-visible">
                    GICI
                </span>
                <span class="smini-hidden">
                    SIM<span class="fw-bold opacity-75">AK</span> <span class="opacity-75">GICI</span>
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
                    <a class="img-link d-inline-block" href="{{ route('akademik.profile') }}">
                        <img class="img-avatar img-avatar48 img-avatar-thumb" src="{{ auth()->user()->avatar_url }}" alt="" />
                    </a>
                    <div class="ms-3 text-start">
                        <a class="fw-semibold text-dual" href="{{ route('akademik.profile') }}" >{{ auth()->user()->name }}</a>
                        <div class="fs-sm text-dual">Kampus {{ nama_lokasi(auth()->user()->lokasi) }}</div>
                    </div>
                </div>
                <div class="pt-2 fs-sm text-dual">
                    Role :
                    @foreach (auth()->user()->roles as $role)
                        {{ $role->name }}
                    @endforeach
                </div>
            </div>
        </div>
        @endauth
        <div class="content-side content-side-full">
            <ul class="nav-main">
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik') ? ' active' : '' }}" href="{{ route('akademik.index') }}">
                        <i class="nav-main-link-icon fa fa-home"></i>
                        <span class="nav-main-link-name">Dashboard</span>
                    </a>
                </li>
                <li class="nav-main-item{{ request()->is('akademik/mahasiswa/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                        aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-users"></i>
                        <span class="nav-main-link-name">Mahasiswa</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Data Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Data Mahasiswa Hapus</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('akademik/dosen/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-users"></i>
                        <span class="nav-main-link-name">Dosen</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Dosen</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Penugasan Dosen</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('akademik/perkuliahan/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-clipboard-list"></i>
                        <span class="nav-main-link-name">Perkuliahan</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Mata Kuliah</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Kurikulum</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Kelas Perkuliahan</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Nilai Perkuliahan</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Aktivitas Kuliah Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Hitung Aktivitas Perkuliahan Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Aktivitas Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Konversi Aktivitas Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Daftar Mahasiswa Lulus / Dropout</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Perhitungan Transkrip Angkatan</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Cek Transkrip Mahasiswa</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('akademik/dosen/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-briefcase"></i>
                        <span class="nav-main-link-name">Pelengkap</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Skala Nilai</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Pengaturan Periode Perkuliahan</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('akademik/dosen/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-table-list"></i>
                        <span class="nav-main-link-name">Rekaputulasi</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Rekap Pelaporan</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Jumlah Dosen</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Jumlah Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Rekap IPS Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">KRS Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">KHS Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Laporan Status Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Laporan SKS Dosen Mengajar</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('akademik/dosen/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-cog"></i>
                        <span class="nav-main-link-name">Pengaturan</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Skala Nilai</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Pengaturan Periode Perkuliahan</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('akademik/dosen/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-download"></i>
                        <span class="nav-main-link-name">Export Data</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Skala Nilai</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Pengaturan Periode Perkuliahan</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            <img src="{{ asset('media/logo_footer.png') }}" alt="GICI" class="img-fluid pb-3" />
        </div>
    </div>
</nav>
