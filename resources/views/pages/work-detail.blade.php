@extends('layouts.app')

@section('title', ucwords($project['title']) . ' — Asia Raya Studio Arsitektur')

@section('content')
  <article data-work-detail class="work-detail bg-white text-black is-entering">
    <div class="work-detail__inner section-default">
      <header class="work-detail__head">
        <h1 class="work-detail__title lowercase font-normal text-black">{{ $project['title'] }}</h1>
        <p class="work-detail__subtitle lowercase text-black/55">{{ $project['subtitle'] }}</p>
      </header>

      <figure class="work-detail__hero">
        <img src="{{ $project['hero_image'] }}" alt="" class="work-detail__hero-img" width="1920" height="1080"
          decoding="async" fetchpriority="high">
      </figure>

      <div class="work-detail__spec" aria-label="Detail proyek">
        <div class="work-detail__spec-block">
          <p class="work-detail__spec-label">services</p>
          <ul class="work-detail__spec-list">
            @foreach ($project['services'] as $service)
              <li class="work-detail__spec-value">{{ $service }}</li>
            @endforeach
          </ul>
        </div>

        <div class="work-detail__spec-block">
          <p class="work-detail__spec-label">client</p>
          <p class="work-detail__spec-value">{{ $project['client'] }}</p>
        </div>

        <div class="work-detail__spec-block">
          <p class="work-detail__spec-label">location</p>
          <p class="work-detail__spec-value">{{ $project['location_display'] }}</p>
        </div>

        <div class="work-detail__spec-block">
          <p class="work-detail__spec-label">year</p>
          <p class="work-detail__spec-value">{{ $project['year'] }}</p>
        </div>

        <div class="work-detail__spec-block">
          <p class="work-detail__spec-label">credits</p>
          <p class="work-detail__spec-value">{{ $project['credits'] }}</p>
        </div>

        <div class="work-detail__spec-block work-detail__spec-block--info">
          <p class="work-detail__spec-label">info</p>
          <p class="work-detail__spec-text">{{ $project['info'] }}</p>
        </div>
      </div>

      <section class="work-detail__carousel" data-work-detail-carousel aria-label="Galeri proyek">
        <div class="work-detail__carousel-shell">
          <button type="button" class="work-detail__carousel-nav work-detail__carousel-nav--prev"
            data-work-carousel-prev aria-label="Galeri sebelumnya">
            <x-lucide-icon name="chevron-left" class="h-5 w-5" stroke-width="2" />
          </button>

          <div class="work-detail__carousel-viewport" data-work-carousel-viewport tabindex="-1">
            <div class="work-detail__carousel-track" data-work-carousel-track>
              @foreach ($project['gallery'] as $index => $image)
                <button type="button" class="work-detail__carousel-item work-detail__carousel-item--hover-cursor"
                  data-work-carousel-open data-work-carousel-index="{{ $index }}"
                  data-work-lightbox-src="{{ $image }}" data-work-pad-cursor
                  aria-label="Buka gambar {{ $index + 1 }} dari {{ count($project['gallery']) }}">
                  <img class="work-detail__carousel-img" src="{{ $image }}" alt="" width="800" height="800"
                    loading="lazy" decoding="async" draggable="false">
                  <span class="work-pad__hover-cursor" data-work-pad-hover-cursor aria-hidden="true">
                    <x-lucide-icon name="arrow-up-right" class="h-5 w-5 shrink-0" stroke-width="2" />
                  </span>
                </button>
              @endforeach
            </div>
          </div>

          <button type="button" class="work-detail__carousel-nav work-detail__carousel-nav--next"
            data-work-carousel-next aria-label="Galeri berikutnya">
            <x-lucide-icon name="chevron-right" class="h-5 w-5" stroke-width="2" />
          </button>
        </div>
      </section>

      <nav class="work-detail__pager" aria-label="Navigasi works">
        @if ($prev)
          <a href="{{ route('works.show', $prev['slug']) }}" class="work-detail__pager-link work-detail__pager-link--start lowercase">
            {{ $prev['title'] }}
          </a>
        @else
          <span></span>
        @endif

        <a href="{{ route('works') }}" class="work-detail__pager-link work-detail__pager-link--center lowercase">
          all works
        </a>

        @if ($next)
          <a href="{{ route('works.show', $next['slug']) }}"
            class="work-detail__pager-link work-detail__pager-link--end lowercase">
            {{ $next['title'] }}
          </a>
        @endif
      </nav>

    </div>
  </article>
@endsection
