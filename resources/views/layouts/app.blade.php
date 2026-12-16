<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
      content="Asia Raya Studio Arsitektur adalah perusahaan arsitektur yang berfokus pada desain dan pembangunan bangunan.">
    <meta name="keywords" content="Asia Raya Studio Arsitektur, Arsitektur, Desain, Pembangunan, Bangunan">
    <meta name="author" content="Asia Raya Studio Arsitektur">
    <title>@yield('title', 'Asia Raya Studio Arsitektur.')</title>
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@100..900&display=swap" rel="stylesheet">
    {{-- Plugins --}}
    <link rel="stylesheet" href="{{ asset('plugins/perfect-scrollbar/perfect-scrollbar.css') }}" />
    @stack('head')
    @yield('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
      (function() {
        try {
          var target = sessionStorage.getItem('site-page-transition');
          if (!target) return;
          var path = location.pathname.replace(/\/+$/, '') || '/';
          var normalized = target.replace(/\/+$/, '') || '/';
          if (path === normalized) {
            document.documentElement.classList.add('is-page-enter-pending');
          }
        } catch (e) {}
      })();
    </script>
  </head>

  <body class="@yield('body_class', 'min-h-screen bg-white text-black antialiased')"
    data-home-path="{{ parse_url(url('/'), PHP_URL_PATH) }}"
    data-studio-path="{{ parse_url(route('studio'), PHP_URL_PATH) }}"
    data-works-path="{{ parse_url(route('works'), PHP_URL_PATH) }}"
    data-insight-path="{{ parse_url(route('insight'), PHP_URL_PATH) }}"
    data-expertise-path="{{ parse_url(route('expertise'), PHP_URL_PATH) }}">

    @include('layouts.partials.navbar')

    <div id="site-page" data-site-page>
      @yield('content')

      @hasSection('footer')
        @yield('footer')
      @else
        @include('layouts.partials.footer')
      @endif
    </div>

    @stack('modals')

  </body>

</html>
