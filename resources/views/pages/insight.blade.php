@extends('layouts.app')

@section('title', 'Insight — Asia Raya Studio Arsitektur')

@section('content')
  <div class="insight-page bg-white text-black">
    <section class="insight-hero section-default">
      <p class="insight-hero__label text-xs sm:text-sm uppercase tracking-widest text-black/60">insight</p>

      <p class="insight-hero__intro lowercase font-normal text-black">
        menelusuri desain, keterampilan, dan kolaborasi melalui empati dan ketelitian —
        <span class="text-black/45">refleksi asia raya tentang ruang yang kami bentuk dan cerita yang membentuk kami.</span>
      </p>

      <div class="insight-featured">
        <figure class="insight-featured__item insight-featured__item--primary">
          <img src="{{ $featuredImages['primary'] }}" alt="" class="insight-featured__img" width="960" height="1200"
            decoding="async" fetchpriority="high">
        </figure>
        <figure class="insight-featured__item insight-featured__item--secondary">
          <img src="{{ $featuredImages['secondary'] }}" alt="" class="insight-featured__img" width="960" height="640"
            decoding="async" fetchpriority="high">
        </figure>
      </div>
    </section>

    <section class="insight-grid-section section-default section-default--no-pt">
      <p class="insight-grid-section__label text-xs sm:text-sm uppercase tracking-widest text-black/60">insight</p>

      <div class="insight-grid__wrap">
        <div class="insight-grid" role="list">
        @foreach ($insightPosts as $post)
          <article class="insight-grid__item" role="listitem" data-animate-inview data-animate="slideInUp">
            <div class="insight-grid__meta">
              <p class="insight-grid__date">{{ $post['date'] }}</p>
              <h2 class="insight-grid__title">{{ $post['title'] }}</h2>
            </div>
            <a href="{{ route('insight.show', $post['slug']) }}" class="insight-grid__link insight-grid__link--hover-cursor"
              data-work-pad-cursor aria-label="{{ $post['title'] }}, {{ $post['date'] }}">
              <img src="{{ $post['image'] }}" alt="" class="insight-grid__img" width="600" height="600" loading="lazy"
                decoding="async" draggable="false">
              <span class="work-pad__hover-cursor" data-work-pad-hover-cursor aria-hidden="true">
                <x-lucide-icon name="arrow-up-right" class="h-5 w-5 shrink-0" stroke-width="2" />
              </span>
            </a>
          </article>
        @endforeach
        </div>
      </div>
    </section>
  </div>
@endsection