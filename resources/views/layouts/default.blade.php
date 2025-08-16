<!doctype html>
<html lang="{{ config('app.locale') }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>@yield('title')</title>
    <meta name="description" content="SIAKAD - Sistem Informasi Akademik">
    <meta name="author" content="firmansari">
    <meta name="robots" content="noindex, nofollow">
    <link rel="shortcut icon" href="{{ asset('media/favicons/favicon.png') }}">
    @yield('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/ladda/ladda.min.css') }}">
    @vite(['resources/sass/main.scss', 'resources/sass/dashmix/themes/xsmooth.scss', 'resources/js/dashmix/app.js'])
    <script>
        window.GICILAB = {!! json_encode(['csrfToken' => csrf_token() ]) !!};
        var datatable_lang = {
            "paginate": {
                "next": '<i class="fa fa-arrow-right"></i>',
                "previous": '<i class="fa fa-arrow-left"></i>'
            },
            "zeroRecords": `<p class="p-4 fw-bold text-danger">Data tidak tersedia</p>`,
            "infoFiltered": "(Total _MAX_ data)",
            "info": `<span class="text-body">Menampilkan _START_ - _END_ dari _TOTAL_ data</span>`,
            "infoEmpty": "",
            "processing": `<span class='fa-stack fa-lg'>\n\
                            <i class='fa fa-spinner fa-spin fa-stack-2x fa-fw'></i>\n\
                       </span>&emsp;Processing ...`,
        }
    </script>
    @include('partials.script_google_analytics')
</head>

<body>
    <div id="page-container" class="sidebar-o enable-page-overlay sidebar-dark side-scroll page-header-fixed">
        <aside id="side-overlay">
            @yield('aside')
        </aside>
        @include('partials.mahasiswa.sidebar')
        @include('partials.mahasiswa.header')

        <main id="main-container">
            @yield('content')
        </main>

        @include('partials.mahasiswa.footer')
        @include('_datatabledownload')
        @include('_showhidecolumn')
        @include('admin._profile')
    </div>
    @include('partials.session_message')
    <script src="{{ asset('js/lib/jquery.min.js') }}"></script>
    <script src="{{ asset('js/lib/jquery.form.min.js') }}"></script>
    <script src="{{ asset('js/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('js/plugins/ladda/spin.min.js') }}"></script>
    <script src="{{ asset('js/plugins/ladda/ladda.min.js') }}"></script>
    <script src="{{ asset('js/plugins/phpjs/php.js') }}?1"></script>
    <script src="{{ asset('js/lib/jquery.terbilang.js') }}"></script>
    @include('partials.script_additional')
    @yield('js')
    @stack('js_after')
</body>

</html>
