@php
  $menuLinks = [
      ['label' => 'Beranda', 'href' => url('/')],
      ['label' => 'Studio', 'href' => route('studio')],
      ['label' => 'Works', 'href' => '#'],
      ['label' => 'Insight', 'href' => '#'],
      ['label' => 'Expertise', 'href' => '#'],
      ['label' => 'Contact', 'href' => url('/') . '#contact'],
  ];
@endphp

<header class="fixed top-0 left-0 right-0 z-50 flex justify-center px-6 pt-8 md:pt-10" data-menu-root>
  <div class="relative w-100 max-w-[calc(100vw-3rem)]">
    <div data-menu-bar class="relative z-20 flex h-13.5 w-full items-stretch gap-0.5">
      <a href="{{ url('/') }}"
        class="nav-surface backdrop-blur-md flex min-w-0 flex-1 items-center rounded px-4 text-lg font-medium tracking-tight text-black">
        <img src="{{ asset('images/logo-asiaraya.png') }}" alt="logo asia raya" class="h-8 w-auto">
      </a>

      <button type="button" data-menu-toggle
        class="menu-toggle nav-surface flex h-13.5 w-25 shrink-0 items-center justify-center rounded text-black transition-colors hover:bg-[#757575]/20 cursor-pointer"
        aria-label="Open menu" aria-controls="site-menu" aria-expanded="false">
        <span class="menu-toggle__icon" aria-hidden="true">
          <span class="menu-toggle__line menu-toggle__line--top"></span>
          <span class="menu-toggle__line menu-toggle__line--middle"></span>
          <span class="menu-toggle__line menu-toggle__line--bottom"></span>
        </span>
      </button>
    </div>

    <div id="site-menu" data-menu-panel class="menu-panel pointer-events-none absolute inset-x-0 top-14 z-10 opacity-0"
      aria-hidden="true" inert>
      <div class="nav-surface menu-panel__surface overflow-hidden rounded backdrop-blur-2xl">
        <div class="menu-panel__collapse">
          <div class="menu-panel__body relative min-h-0 overflow-hidden">
            <div class="px-4 pb-7 pt-5 md:px-5 md:pb-8 md:pt-6">
              <div class="grid min-h-54 grid-cols-[minmax(0,1fr)_auto] grid-rows-6 gap-x-8 md:min-h-60 md:gap-x-10">
                @foreach ($menuLinks as $index => $link)
                  <a href="{{ $link['href'] }}"
                    class="col-start-1 self-center text-[1.5rem] font-extralight leading-none tracking-tight text-black transition-opacity hover:opacity-30 md:text-[1.625rem]"
                    style="grid-row: {{ $index + 1 }};">
                    {{ $link['label'] }}
                  </a>
                @endforeach

                <p class="col-start-2 row-start-1 self-center tabular-nums text-[13px] font-extralight tracking-wide text-black md:text-sm text-right"
                  data-menu-clock aria-live="off">00:00:00 LN</p>

                <div
                  class="col-start-2 row-start-5 row-end-7 self-end space-y-0.5 text-right text-[13px] font-extralight leading-snug text-black md:text-[14px]">
                  <p>
                    <a href="mailto:contact@arcora.com"
                      class="transition-opacity hover:opacity-70">contact@asiaraya.com</a>
                  </p>
                  <p>
                    <a href="tel:+88999666999" class="transition-opacity hover:opacity-70">+62 812 3456 7890</a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
