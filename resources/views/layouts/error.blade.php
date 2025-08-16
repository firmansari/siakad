<!doctype html>
<html lang="{{ config('app.locale') }}">

<head>
  <meta name="robots" content="noindex, nofollow">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>@yield('title')</title>
  <meta name="description" content="404">
  <meta name="author" content="siakad">
  <link rel="shortcut icon" href="{{ asset('media/favicons/favicon.png') }}">
  @yield('css')
  @vite(['resources/sass/main.scss', 'resources/js/dashmix/app.js'])
  @yield('js')
  @include('partials.script_google_analytics')
</head>

<body>
  <div id="page-container">
    <main id="main-container">
      @yield('content')
    </main>
  </div>
</body>

</html>
