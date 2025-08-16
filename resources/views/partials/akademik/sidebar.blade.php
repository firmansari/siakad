<nav id="sidebar" aria-label="Main Navigation">
    <div class="bg-header-dark">
        <div class="content-header bg-white-5">
            <a class="fw-semibold text-white tracking-wide" href="/">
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
                    <a class="img-link d-inline-block" href="{{ route('akademik.profile') }}">
                        <img class="img-avatar img-avatar48 img-avatar-thumb" src="{{ asset('media/logo_footer.png') }}?1" alt="" />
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
                @can('data.setkrs.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/set-jadwal-krs') ? ' active' : '' }}" href="{{ route('akademik.jadwalKrs.index') }}">
                        <i class="nav-main-link-icon fa fa-calendar-xmark"></i>
                        <span class="nav-main-link-name">Set Jadwal KRS</span>
                    </a>
                </li>
                @endcan
                @can('data.krsapprove.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/approvekrs') ? ' active' : '' }}" href="{{ route('akademik.approvekrs.index') }}">
                        <i class="nav-main-link-icon fa fa-check"></i>
                        <span class="nav-main-link-name">Approval KRS</span>
                    </a>
                </li>
                @endcan
                @can('data.setTA.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/set-tahun-akademik') ? ' active' : '' }}" href="{{ route('akademik.tahunAkademik.index') }}">
                        <i class="nav-main-link-icon fa fa-calendar-xmark"></i>
                        <span class="nav-main-link-name">Set Tahun Akademik</span>
                    </a>
                </li>
                @endcan
                @can('data.mhs.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswa.index') }}">
                        <i class="nav-main-link-icon fa fa-users"></i>
                        <span class="nav-main-link-name">Mahasiswa</span>
                    </a>
                </li>
                @endcan
                @can('data.usermhs.view')
                    <li class="nav-main-item">
                        <a class="nav-main-link{{ request()->is('akademik/user-mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.userMhs.index') }}">
                            <i class="nav-main-link-icon fa fa-users"></i>
                            <span class="nav-main-link-name">User Mahasiswa</span>
                        </a>
                    </li>
                @endcan
                @can('data.setpenilaian.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/set-jadwal-penilaian') ? ' active' : '' }}" href="{{ route('akademik.jadwalPenilaian.index') }}">
                        <i class="nav-main-link-icon fa fa-calendar-xmark"></i>
                        <span class="nav-main-link-name">Set Jadwal Penilaian</span>
                    </a>
                </li>
                @endcan
                @can('data.kurikulum.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/kurikulum') ? ' active' : '' }}" href="{{ route('akademik.kurikulum.index') }}">
                        <i class="nav-main-link-icon fa fa-list-alt"></i>
                        <span class="nav-main-link-name">Kurikulum</span>
                    </a>
                </li>
                @endcan
                @can('data.reg.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/registrasi') ? ' active' : '' }}" href="{{ route('akademik.registrasi.index') }}">
                        <i class="nav-main-link-icon fa fa-list-alt"></i>
                        <span class="nav-main-link-name">Registrasi Akademik</span>
                    </a>
                </li>
                @endcan
                @can('data.kompnilai.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/komponen-nilai') ? ' active' : '' }}" href="{{ route('akademik.komp_nilai.index') }}">
                        <i class="nav-main-link-icon fa fa-clipboard-list"></i>
                        <span class="nav-main-link-name">Komponen Penilaian</span>
                    </a>
                </li>
                @endcan
                @can('data.kalender.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/kalender-akademik') ? ' active' : '' }}" href="{{ route('akademik.kalender.index') }}">
                        <i class="nav-main-link-icon fa fa-calendar"></i>
                        <span class="nav-main-link-name">Kalender Akademik</span>
                    </a>
                </li>
                @endcan
                @can('data.skalanilai.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/skala-nilai') ? ' active' : '' }}" href="{{ route('akademik.skalaNilai.index') }}">
                        <i class="nav-main-link-icon fa fa-list-alt"></i>
                        <span class="nav-main-link-name">Skala Nilai</span>
                    </a>
                </li>
                @endcan
                @can('data.setaktmhs.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/set-jadwal-aktivitas-mhs') ? ' active' : '' }}" href="{{ route('akademik.jadwalAktivitasMhs.index') }}">
                        <i class="nav-main-link-icon fa fa-calendar-xmark"></i>
                        <span class="nav-main-link-name">Set Jadwal Aktivitas Mahasiswa</span>
                    </a>
                </li>
                @endcan
                @can('data.kelaskuliah.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/kelas-kuliah') ? ' active' : '' }}" href="{{ route('akademik.kelasKuliah.index') }}">
                        <i class="nav-main-link-icon fa fa-clone"></i>
                        <span class="nav-main-link-name">Kelas Perkuliahan</span>
                    </a>
                </li>
                @endcan
                @can('data.dosenpa.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/dosen-pa') ? ' active' : '' }}" href="{{ route('akademik.dosenpa.index') }}">
                        <i class="nav-main-link-icon fa fa-users-line"></i>
                        <span class="nav-main-link-name">Dosen PA</span>
                    </a>
                </li>
                @endcan
                @can('data.jadwal_kuliah.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/jadwal-kuliah') ? ' active' : '' }}" href="{{ route('akademik.jadwalKuliah.index') }}">
                        <i class="nav-main-link-icon fa fa-calendar-days"></i>
                        <span class="nav-main-link-name">Jadwal Kuliah</span>
                    </a>
                </li>
                @endcan
                @can('data.matkul_syarat.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/matakuliah-bersyarat') ? ' active' : '' }}" href="{{ route('akademik.matkulSyarat.index') }}">
                        <i class="nav-main-link-icon fa fa-book"></i>
                        <span class="nav-main-link-name">Mata Kuliah Bersyarat</span>
                    </a>
                </li>
                @endcan
                @can('data.nilai.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/nilai') ? ' active' : '' }}" href="{{ route('akademik.nilai.index') }}">
                        <i class="nav-main-link-icon fa fa-square-check"></i>
                        <span class="nav-main-link-name">Input Nilai</span>
                    </a>
                </li>
                @endcan
                @can('data.transkrip.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/transkrip') ? ' active' : '' }}" href="{{ route('akademik.transkrip.index') }}">
                        <i class="nav-main-link-icon fa fa-bullhorn"></i>
                        <span class="nav-main-link-name">Transkrip Nilai</span>
                    </a>
                </li>
                @endcan
                @can('data.mhslulus.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/mahasiswa-lulus') ? ' active' : '' }}" href="{{ route('akademik.mahasiswaLulus.index') }}">
                        <i class="nav-main-link-icon fa fa-user-minus"></i>
                        <span class="nav-main-link-name">Mahasiswa Lulus / Drop Out</span>
                    </a>
                </li>
                @endcan
                @can('data.aktivitasmhs.view')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/aktivitas-mhs') ? ' active' : '' }}" href="{{ route('akademik.aktivitas.mhs.index') }}">
                        <i class="nav-main-link-icon fa fa-list"></i>
                        <span class="nav-main-link-name">Aktivitas Mahasiswa</span>
                    </a>
                </li>
                @endcan
                @can('data.mhs.delete')
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/hapus-mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.mahasiswahapus.index') }}">
                        <i class="nav-main-link-icon fa fa-users-slash"></i>
                        <span class="nav-main-link-name">Hapus Data Mahasiswa</span>
                    </a>
                </li>
                @endcan
                <li class="nav-main-item">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#">
                        <i class="nav-main-link-icon fa fa-file-export"></i>
                        <span class="nav-main-link-name">Export Data</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/export-data/mahasiswa') ? ' active' : '' }}" href="{{ route('akademik.exportData.mhs') }}">
                                <i class="nav-main-link-icon fa fa-users"></i>
                                <span class="nav-main-link-name">Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('akademik/export-data/krs') ? ' active' : '' }}" href="{{ route('akademik.exportData.krs') }}">
                                <i class="nav-main-link-icon fa fa-list"></i>
                                <span class="nav-main-link-name">Mahasiswa KRS</span>
                            </a>
                        </li>
                    </ul>
                </li>
                
                {{--
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/akt-kuliah-mhs') ? ' active' : '' }}" href="{{ route('akademik.index') }}">
                        <i class="nav-main-link-icon fa fa-table-list"></i>
                        <span class="nav-main-link-name">Aktivitas Kuliah Mahasiswa</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/absensi') ? ' active' : '' }}" href="{{ route('akademik.index') }}">
                        <i class="nav-main-link-icon fa fa-clipboard-check"></i>
                        <span class="nav-main-link-name">Absensi</span>
                    </a>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/mahasiswa-lulus') ? ' active' : '' }}" href="{{ route('akademik.index') }}">
                        <i class="nav-main-link-icon fa fa-user-minus"></i>
                        <span class="nav-main-link-name">Mahasiswa Lulus / Drop Out</span>
                    </a>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('akademik/mahasiswa/ubah-lokasi') ? ' active' : '' }}" href="{{ route('akademik.index') }}">
                        <i class="nav-main-link-icon fa fa-map-pin"></i>
                        <span class="nav-main-link-name">Update Lokasi Mahasiswa</span>
                    </a>
                </li>
                --}}
            </ul>
        </div>
    </div>
</nav>
