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

      <div class="work-detail__split">
        <figure class="work-detail__split-media">
          <button type="button" class="work-detail__lightbox-trigger" data-work-lightbox
            data-work-lightbox-src="{{ $project['gallery'][1] ?? $project['hero_image'] }}"
            aria-label="Perbesar gambar">
            <img src="{{ $project['gallery'][1] ?? $project['hero_image'] }}" alt="" class="work-detail__split-img"
              width="900" height="1100" loading="lazy" decoding="async">
          </button>
        </figure>
      </div>

      <div class="work-detail__duo">
        <figure class="work-detail__duo-item work-detail__duo-item--narrow">
          <button type="button" class="work-detail__lightbox-trigger" data-work-lightbox
            data-work-lightbox-src="{{ $project['gallery'][2] ?? $project['hero_image'] }}"
            aria-label="Perbesar gambar">
            <img src="{{ $project['gallery'][2] ?? $project['hero_image'] }}" alt="" class="work-detail__duo-img"
              width="720" height="960" loading="lazy" decoding="async">
          </button>
        </figure>
        <figure class="work-detail__duo-item">
          <button type="button" class="work-detail__lightbox-trigger" data-work-lightbox
            data-work-lightbox-src="{{ $project['gallery'][3] ?? $project['hero_image'] }}"
            aria-label="Perbesar gambar">
            <img src="{{ $project['gallery'][3] ?? $project['hero_image'] }}" alt="" class="work-detail__duo-img"
              width="960" height="960" loading="lazy" decoding="async">
          </button>
        </figure>
      </div>

      <figure class="work-detail__feature">
        <button type="button" class="work-detail__lightbox-trigger" data-work-lightbox
          data-work-lightbox-src="{{ $project['gallery'][4] ?? $project['hero_image'] }}" aria-label="Perbesar gambar">
          <img src="{{ $project['gallery'][4] ?? $project['hero_image'] }}" alt="" class="work-detail__feature-img"
            width="1920" height="1080" loading="lazy" decoding="async">
        </button>
      </figure>
    </div>
  </article>
@endsection
