<nav id="sidebar" aria-label="Main Navigation">
    <div class="bg-header-dark">
        <div class="content-header bg-white-5">
            <a class="fw-semibold text-white tracking-wide" href="{{ route('admin.dashboard') }}">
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
        <div class="content-side content-side-full">
            <ul class="nav-main">
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('admin') ? ' active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="nav-main-link-icon fa fa-home"></i>
                        <span class="nav-main-link-name">Dashboard</span>
                    </a>
                </li>
                @canany(['data.prodi.view', 'data.matkul.view', 'data.kurikulum.view', 'data.kompnilai.view', 'data.skalanilai.view'])
                <li class="nav-main-item{{ request()->is('admin/data-master/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                        aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-table"></i>
                        <span class="nav-main-link-name">Data Master</span>
                    </a>
                    <ul class="nav-main-submenu">
                        @can('data.prodi.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/data-master/program-studi') ? ' active' : '' }}" href="{{ route('admin.programStudi.index') }}">
                                <span class="nav-main-link-name">Program Studi</span>
                            </a>
                        </li>
                        @endcan
                        @can('data.matkul.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/data-master/mata-kuliah') ? ' active' : '' }}" href="{{ route('admin.mataKuliah.index') }}">
                                <span class="nav-main-link-name">Mata Kuliah</span>
                            </a>
                        </li>
                        @endcan
                        @can('data.kurikulum.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/data-master/kurikulum') ? ' active' : '' }}" href="{{ route('admin.kurikulum.index') }}">
                                <span class="nav-main-link-name">Kurikulum</span>
                            </a>
                        </li>
                        @endcan
                        @can('data.kompnilai.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/data-master/komponen-nilai') ? ' active' : '' }}" href="{{ route('admin.komponenNilai.index') }}">
                                <span class="nav-main-link-name">Komponen Penilaian</span>
                            </a>
                        </li>
                        @endcan
                        @can('data.skalanilai.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/data-master/skala-nilai') ? ' active' : '' }}" href="{{ route('admin.skalaNilai.index') }}">
                                <span class="nav-main-link-name">Skala Nilai</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcanany
                <li class="nav-main-item{{ request()->is('admin/mahasiswa/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                        aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-users"></i>
                        <span class="nav-main-link-name">Mahasiswa</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/mahasiswa/mahasiswa') ? ' active' : '' }}" href="{{ route('admin.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Data Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/mahasiswa/registrasi-akademik') ? ' active' : '' }}" href="{{ route('admin.regAkademik.index') }}">
                                <span class="nav-main-link-name">Registrasi Akademik</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('admin/dosen/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                        aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-user-tie"></i>
                        <span class="nav-main-link-name">Dosen</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/dosen/dosen') ? ' active' : '' }}" href="{{ route('admin.dosen.index') }}">
                                <span class="nav-main-link-name">Data Dosen</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/dosen/penugasan') ? ' active' : '' }}" href="{{ route('admin.dosenpa.index') }}">
                                <span class="nav-main-link-name">Penugasan Dosen</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('admin/akademik/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                        aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-book"></i>
                        <span class="nav-main-link-name">Akademik</span>
                    </a>
                    <ul class="nav-main-submenu">
                        @can('data.kelaskuliah.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/akademik/kelas-kuliah') ? ' active' : '' }}" href="{{ route('admin.kelasKuliah.index') }}">
                                <span class="nav-main-link-name">Kelas Perkuliahan</span>
                            </a>
                        </li>
                        @endcan
                        @can('data.nilai.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/akademik/nilai-perkuliahan') ? ' active' : '' }}" href="{{ route('admin.nilaiPerkuliahan.index') }}">
                                <span class="nav-main-link-name">Nilai Perkuliahan</span>
                            </a>
                        </li>
                        @endcan
                        @can('data.transkrip.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/akademik/transkrip-nilai') ? ' active' : '' }}" href="{{ route('admin.transkrip.index') }}">
                                <span class="nav-main-link-name">Transkrip Nilai</span>
                            </a>
                        </li>
                        @endcan
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/akademik/tahun') ? ' active' : '' }}" href="{{ route('admin.tahunAkademik.index') }}">
                                <span class="nav-main-link-name">Set Tahun Akademik</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('admin/pengaturan/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                        aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-cogs"></i>
                        <span class="nav-main-link-name">Pengaturan</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/pengaturan/jabatan') ? ' active' : '' }}" href="{{ route('admin.jabatan.index') }}">
                                <span class="nav-main-link-name">Referensi Jabatan</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/pengaturan/ruangan') ? ' active' : '' }}" href="{{ route('admin.ruangan.index') }}">
                                <span class="nav-main-link-name">Ruangan</span>
                            </a>
                        </li>
                        {{-- <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/pengaturan/modul') ? ' active' : '' }}" href="{{ route('admin.modul.index') }}">
                                <span class="nav-main-link-name">Manajemen Modul</span>
                            </a>
                        </li> --}}
                        @can('data.grup.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/pengaturan/roles/*') ? ' active' : '' }}" href="{{ route('admin.roles.index') }}">
                                <span class="nav-main-link-name">Grup Pengguna</span>
                            </a>
                        </li>
                        @endcan
                        @can('data.user.view')
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/pengaturan/user-admin') ? ' active' : '' }}" href="{{ route('admin.user.index') }}">
                                <span class="nav-main-link-name">User Admin</span>
                            </a>
                        </li>
                        @endcan
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/pengaturan/user-mahasiswa') ? ' active' : '' }}" href="{{ route('admin.usermhs.index') }}">
                                <span class="nav-main-link-name">User Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/pengaturan/user-dosen') ? ' active' : '' }}" href="{{ route('admin.user.indexDosen') }}">
                                <span class="nav-main-link-name">User Dosen</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/pengaturan/feeder-setting') ? ' active' : '' }}" href="{{ route('admin.feedersetting.index') }}">
                                <span class="nav-main-link-name">Feeder Setting</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item{{ request()->is('admin/feeder/*') ? ' open' : '' }}">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                        aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-code-commit"></i>
                        <span class="nav-main-link-name">Feeder Import</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/mahasiswa') ? ' active' : '' }}" href="{{ route('feeder.mahasiswa.index') }}">
                                <span class="nav-main-link-name">Mahasiswa Baru</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/kelas-kuliah') ? ' active' : '' }}" href="{{ route('feeder.kelasKuliah.index') }}">
                                <span class="nav-main-link-name">Kelas Perkuliahan</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/krs') ? ' active' : '' }}" href="{{ route('feeder.krs.index') }}">
                                <span class="nav-main-link-name">KRS</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/dosen-ajar') ? ' active' : '' }}" href="{{ route('feeder.dosenAjar.index') }}">
                                <span class="nav-main-link-name">Dosen Ajar</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/nilai') ? ' active' : '' }}" href="{{ route('feeder.nilai.index') }}">
                                <span class="nav-main-link-name">Nilai Per Semester</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/nilai-transfer') ? ' active' : '' }}" href="{{ route('feeder.nilaiTransfer.index') }}">
                                <span class="nav-main-link-name">Nilai Transfer</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/aktivitas-mahasiswa') ? ' active' : '' }}" href="{{ route('feeder.aktivitasMhs.index') }}">
                                <span class="nav-main-link-name">Aktivitas Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/peserta-aktivitas') ? ' active' : '' }}" href="{{ route('feeder.pesertaAktivitas.index') }}">
                                <span class="nav-main-link-name">Peserta Aktivitas</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/pembimbing-penguji') ? ' active' : '' }}" href="{{ route('feeder.pembimbingPenguji.index') }}">
                                <span class="nav-main-link-name">Dosen Pembimbing Penguji</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/log-import') ? ' active' : '' }}" href="{{ route('feeder.log-import.index') }}">
                                <span class="nav-main-link-name">Log Import</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link{{ request()->is('admin/feeder/data-master') ? ' active' : '' }}" href="{{ route('feeder.dataMaster.index') }}">
                                <span class="nav-main-link-name">Data Master</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('admin/client') ? ' active' : '' }}" href="{{ route('admin.client.index') }}">
                        <i class="nav-main-link-icon fa fa-users"></i>
                        <span class="nav-main-link-name">Client User</span>
                    </a>
                </li>
            </ul>
        </div>

    </div>
    <div class="position-relative">
        <img src="{{ asset('media/logo_footer.png') }}" alt="GICI" class="position-absolute bottom-0 start-0 img-fluid pb-3" />
    </div>
</nav>
