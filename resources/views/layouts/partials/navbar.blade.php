@php
  $isMenuActive = static function (string $key): bool {
      return match ($key) {
          'home' => request()->routeIs('home'),
          'studio' => request()->routeIs('studio'),
          'works' => request()->routeIs('works', 'works.show'),
          'insight' => request()->routeIs('insight', 'insight.show'),
          'expertise' => request()->routeIs('expertise'),
          default => false,
      };
  };

  $menuLinks = [
      ['label' => 'Home', 'href' => url('/'), 'key' => 'home'],
      ['label' => 'Studio', 'href' => route('studio'), 'key' => 'studio'],
      ['label' => 'Works', 'href' => route('works'), 'key' => 'works'],
      ['label' => 'Insight', 'href' => route('insight'), 'key' => 'insight'],
      ['label' => 'Expertise', 'href' => route('expertise'), 'key' => 'expertise'],
      ['label' => 'Contact', 'href' => url('/') . '#contact', 'key' => 'contact'],
  ];
@endphp

<header class="site-header fixed top-0 left-0 right-0 z-50" data-menu-root data-site-header>
  <div class="mx-auto flex h-14 w-full max-w-[100rem] items-center px-6 md:h-16 md:px-10">
    <a href="{{ url('/') }}" class="flex shrink-0 items-center">
      <img src="{{ asset('images/logo-asiaraya.png') }}" alt="logo asia raya" class="h-8 w-auto">
    </a>

    <nav class="ml-10 hidden items-center gap-6 md:ml-auto md:flex lg:gap-8" aria-label="Navigasi utama">
      @foreach ($menuLinks as $link)
        @php
          $isActive = $isMenuActive($link['key']);
        @endphp
        <a href="{{ $link['href'] }}" @class([
            'site-nav__link font-medium tracking-tight text-black transition-opacity hover:opacity-60',
            'is-active' => $isActive,
        ])
          @if ($isActive) aria-current="page" @endif>
          {{ $link['label'] }}
        </a>
      @endforeach
    </nav>

    <button type="button" data-menu-toggle
      class="menu-toggle ml-auto flex h-10 w-10 shrink-0 items-center justify-center text-black md:hidden"
      aria-label="Open menu" aria-controls="site-menu" aria-expanded="false">
      <span class="menu-toggle__icon" aria-hidden="true">
        <span class="menu-toggle__line menu-toggle__line--top"></span>
        <span class="menu-toggle__line menu-toggle__line--middle"></span>
        <span class="menu-toggle__line menu-toggle__line--bottom"></span>
      </span>
    </button>
  </div>

  <div id="site-menu" data-menu-panel
    class="menu-panel site-header__mobile-panel pointer-events-none absolute inset-x-0 top-14 z-40 border-t border-transparent opacity-0 md:hidden"
    aria-hidden="true" inert>
    <div class="menu-panel__collapse">
      <div class="menu-panel__body relative min-h-0 overflow-hidden">
        <nav class="flex flex-col px-6 py-5" aria-label="Navigasi mobile">
          @foreach ($menuLinks as $link)
            @php
              $isActive = $isMenuActive($link['key']);
            @endphp
            <a href="{{ $link['href'] }}" @class([
                'site-nav__link site-nav__link--mobile border-b border-black/5 py-3 text-lg font-light tracking-tight text-black transition-opacity last:border-b-0 hover:opacity-60',
                'is-active' => $isActive,
            ])
              @if ($isActive) aria-current="page" @endif>
              {{ $link['label'] }}
            </a>
          @endforeach
        </nav>
      </div>
    </div>
  </div>
</header>
