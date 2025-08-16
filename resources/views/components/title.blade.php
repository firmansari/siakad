<div class="bg-body-light">
    <div class="content content-full py-2">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ $title }}</h1>
            <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    @if ($type == 'admin')
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}"><i class="fa fa-home me-2"></i>Dashboard</a>
                    </li>
                    @endif
                    @if ($type == 'akademik')
                    <li class="breadcrumb-item"><a href="{{ route('akademik.index') }}"><i class="fa fa-home me-2"></i>Dashboard</a></li>
                    @endif
                    @if ($type == 'student')
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}"><i class="fa fa-home me-2"></i>Dashboard</a>
                    </li>
                    @endif
                    {{ $slot }}
                    <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
