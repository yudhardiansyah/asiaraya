@extends('layouts.app')

@section('title', 'Works — Asia Raya Studio Arsitektur')

@section('content')
  @php
    $worksProjectsForTab = static function (string $slug) use ($worksCatalogProjects): array {
        if ($slug === 'all') {
            return $worksCatalogProjects;
        }

        return array_values(
            array_filter($worksCatalogProjects, fn (array $project): bool => $project['category'] === $slug),
        );
    };
  @endphp

  {{-- Section Hero (fixed; konten di bawah menutupi) --}}
  <section id="hero" data-hero class="works-hero fixed inset-0 z-0 flex h-dvh w-full flex-col bg-white text-black">
    <div
      class="works-hero__inner mx-auto flex h-full w-full max-w-[100rem] flex-col px-6 pb-8 pt-22 md:px-10 md:pb-10 md:pt-27">
      <figure class="works-hero__figure">
        <img src="{{ asset('images/about.avif') }}" alt="" class="works-hero__img" width="960" height="600"
          decoding="async" fetchpriority="high">
      </figure>

      <h1 class="works-hero__copy lowercase font-normal text-black">
        di asia raya, setiap proyek bermula dari sebuah cerita —
        <span class="text-black/45">dialog antara tempat, tujuan, dan manusia. kami melihat arsitektur sebagai
          ekspresi yang dibentuk oleh geometri, material, dan cahaya, menciptakan ruang yang terhubung,
          menginspirasi, dan bertahan.</span>
      </h1>

      <p class="works-hero__hint mt-auto">
        <a href="#work" class="transition-opacity hover:opacity-60">scroll for all projects</a>
      </p>
    </div>
  </section>
  {{-- End Section Hero --}}

  {{-- Semua section di bawah hero: satu layer scroll, hero tertutup --}}
  <div class="page-scroll relative z-10 mt-[100dvh] bg-[#F5F5F5] border-t border-black/10">
    {{-- Section Works catalog --}}
    <section id="work" data-works-catalog class="works-catalog relative flex min-h-dvh flex-col bg-white text-black">
      <div class="section-default works-catalog__inner relative flex min-h-0 flex-1 flex-col">
        <header class="works-catalog__header">
          <h2 class="works-catalog__title lowercase font-normal text-black">our works</h2>
          <p class="works-catalog__intro lowercase font-normal text-black">
            <span class="text-black/45">...dibentuk oleh konteksnya, digerakkan oleh kreativitas, dan dikerjakan
              asia raya agar bertahan melampaui waktu.</span>
          </p>
        </header>

        <div class="works-catalog__tabs" role="tablist" aria-label="Filter karya">
          @foreach ($worksCatalogTabs as $index => $tab)
            <button type="button" role="tab" data-works-tab="{{ $tab['slug'] }}"
              class="works-catalog__tab {{ $index === 0 ? 'is-active' : '' }}"
              aria-selected="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="works-panel-{{ $tab['slug'] }}"
              id="works-tab-{{ $tab['slug'] }}">
              {{ $tab['label'] }}
            </button>
          @endforeach
        </div>

        <div class="works-catalog__panels" data-works-panels>
          @foreach ($worksCatalogTabs as $index => $tab)
            @php
              $panelProjects = $worksProjectsForTab($tab['slug']);
            @endphp
            <div id="works-panel-{{ $tab['slug'] }}" role="tabpanel" data-works-panel="{{ $tab['slug'] }}"
              class="works-catalog__panel {{ $index === 0 ? 'is-active is-entering' : '' }}"
              aria-labelledby="works-tab-{{ $tab['slug'] }}" @unless ($index === 0) hidden @endunless>
              <div class="work-pad works-catalog__grid gap-0.5" role="list">
                @forelse ($panelProjects as $item)
                  <article class="work-pad__tile" role="listitem">
                    <a class="work-pad__link" href="{{ route('works.show', $item['slug']) }}"
                      aria-label="{{ $item['title'] }}">
                      <img class="work-pad__img" src="{{ $item['image'] }}" alt="" width="600" height="730"
                        loading="lazy" decoding="async" draggable="false">
                      <span class="work-pad__caption">{{ strtoupper($item['title']) }}</span>
                    </a>
                  </article>
                @empty
                  <p class="works-catalog__empty col-span-full lowercase text-black/50">belum ada karya untuk kategori
                    ini.
                  </p>
                @endforelse
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    {{-- End Section Works catalog --}}
  </div>
@endsection