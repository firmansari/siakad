@php
    $totalNotif = auth()->user()->unreadNotifications->count();
@endphp
<header id="page-header">
    <div class="content-header">
        <div class="space-x-1 d-flex flex-row align-items-center">
            <button type="button" class="btn btn-alt-secondary" data-toggle="layout"
                data-action="sidebar_toggle">
                <i class="fa fa-fw fa-bars"></i>
            </button>
            <span class="fw-semibold ps-3 d-none d-md-block">{{ now()->translatedFormat('d F Y') }}</span>
        </div>

        <div class="space-x-1 d-flex flex-row align-items-center">
            @auth
            <span class="d-none d-md-block">Semester : [<span class="fw-bold px-1" id="span_semester_aktif"><i class="fas fa-spinner fa-pulse"></i></span>]</span>

            <!-- Notifications Dropdown -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn btn-alt-secondary {{ $totalNotif > 0 ? 'text-danger' : '' }}" id="page-header-notifications-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @if ($totalNotif > 0)
                    <i class="fa fa-fw fa-bell"></i> <span class="badge bg-danger rounded-pill">{{ $totalNotif }}</span>
                    @else 
                    <i class="fa fa-fw fa-bell"></i>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                    aria-labelledby="page-header-notifications-dropdown">
                    <div class="bg-primary-dark rounded-top fw-semibold text-white text-center p-3">
                        Notifications
                    </div>
                    <ul class="nav-items my-2 scroll-notif" style="max-height: 300px;">
                        @if($totalNotif > 0)
                            @foreach (auth()->user()->unreadNotifications as $notification)
                            @if ($notification->type == 'App\Notifications\SubmitNilaiNotification')
                            <li>
                                <a class="d-flex text-dark py-2" href="{{ route('akademik.notifications.show', $notification->id) }}">
                                    <div class="flex-shrink-0 mx-3">
                                        <i class="fa fa-fw fa-circle-info text-info"></i>
                                    </div>
                                    <div class="flex-grow-1 fs-sm pe-2">
                                        <div>Nilai dengan mata kuliah <span class="fw-semibold">{{ $notification->data['nm_mk'] }} ({{ $notification->data['kode_mk'] }})</span> telah diunggah oleh dosen <span class="fw-semibold">{{ $notification->data['dosen'] }}</span> pada tanggal <span class="fw-semibold">{{ $notification->data['submit_date'] }}</span>.</div>
                                        <div class="text-muted">{{ $notification->created_at->diffForHumans() }}</div>
                                    </div>
                                </a>
                            </li>
                            @endif
                            @endforeach
                        @else
                        <li>
                            <a class="d-flex text-dark py-2 justify-content-center" href="javascript:void(0)">
                                <div class="fs-sm pe-2">
                                    <div class="fw-semibold">Belum ada notifikasi.</div>
                                </div>
                            </a>
                        </li>
                        @endif
                        {{-- <li>
                            <a class="d-flex text-dark py-2" href="javascript:void(0)">
                                <div class="flex-shrink-0 mx-3">
                                    <i class="fa fa-fw fa-check-circle text-success"></i>
                                </div>
                                <div class="flex-grow-1 fs-sm pe-2">
                                    <div class="fw-semibold">App was updated to v5.6!</div>
                                    <div class="text-muted">3 min ago</div>
                                </div>
                            </a>
                        </li> --}}
                    </ul>
                    <div class="p-2 border-top">
                        <a class="btn btn-alt-primary w-100 text-center" href="javascript:void(0)">
                            <i class="fa fa-fw fa-eye opacity-50 me-1"></i> Lihat Notifikasi
                        </a>
                    </div>
                </div>
            </div>
            <!-- END Notifications Dropdown -->

            <!-- User Dropdown -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn btn-alt-secondary" id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-user d-sm-none"></i>
                    <span class="d-none d-sm-inline-block">{{ auth()->user()->name }}</span>
                    <i class="fa fa-fw fa-angle-down opacity-50 ms-1 d-none d-sm-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="page-header-user-dropdown">
                    <div class="p-2">
                        <a class="dropdown-item" href="{{ route('akademik.profile') }}">
                            <i class="far fa-fw fa-user me-1"></i> Profile
                        </a>
                        <a class="dropdown-item" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#mChangePass">
                            <i class="far fa-fw fa-edit me-1"></i> Ubah Password
                        </a>
                        <div role="separator" class="dropdown-divider"></div>
                        @can('data.usermhs.view')
                        <a class="dropdown-item" href="{{ route('akademik.userMhs.index') }}">
                            <i class="fa fa-fw fa-users me-1"></i> User Mahasiswa
                        </a>
                        @endcan
                        <div role="separator" class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('changelog') }}">
                            <i class="fa fa-fw fa-list-ul mr-1"></i> Change Log
                        </a>
                        <a class="dropdown-item" href="{{ route('akademik.panduan') }}">
                            <i class="far fa-fw fa-question-circle mr-1 text-info"></i> Panduan
                        </a>
                        <div role="separator" class="dropdown-divider"></div>
                        <a class="dropdown-item" href="javascript:void(0)" onclick="event.preventDefault();document.getElementById('frm-logout').submit();">
                            <i class="far fa-fw fa-arrow-alt-circle-left me-1"></i> Keluar
                        </a>
                    </div>
                </div>
            </div>
            <!-- END User Dropdown -->
            @endauth
        </div>
    </div>

    <div id="page-header-loader" class="overlay-header bg-header-dark">
        <div class="bg-white-10">
            <div class="content-header">
                <div class="w-100 text-center">
                    <i class="fa fa-fw fa-refresh fa-spin text-white"></i>
                </div>
            </div>
        </div>
    </div>
</header>
<form id="frm-logout" action="{{ route('logout') }}" method="POST" style="display: none;">
    {{ csrf_field() }}
</form>