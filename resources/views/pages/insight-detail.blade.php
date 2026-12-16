@extends('layouts.app')

@section('title', ucwords($post['headline']) . ' — Asia Raya Studio Arsitektur')

@section('content')
  <article data-insight-detail class="insight-detail bg-white text-black is-entering">
    <div class="insight-detail__inner section-default">
      <header class="insight-detail__head">
        <h1 class="insight-detail__title lowercase font-normal text-black">{{ $post['headline'] }}</h1>
        <p class="insight-detail__subtitle text-black/55">{{ $post['subtitle'] }}</p>
      </header>

      <figure class="insight-detail__hero">
        <img src="{{ $post['hero_image'] }}" alt="" class="insight-detail__hero-img" width="1920" height="1080"
          decoding="async" fetchpriority="high">
      </figure>

      <div class="insight-detail__article">
        <p class="insight-detail__intro lowercase text-black/70">{{ $post['intro'] }}</p>

        @foreach ($post['sections'] as $section)
          <section class="insight-detail__section">
            <h2 class="insight-detail__section-title lowercase font-normal text-black">{{ $section['heading'] }}</h2>
            <p class="insight-detail__section-body lowercase text-black/70">{{ $section['body'] }}</p>
          </section>
        @endforeach
      </div>

      <footer class="insight-detail__meta">
        <p class="insight-detail__meta-left lowercase">{{ $post['meta_left'] }}</p>
        <p class="insight-detail__meta-right lowercase">{{ $post['meta_right'] }}</p>
      </footer>

      <nav class="insight-detail__pager" aria-label="Navigasi insight">
        @if ($prev)
          <a href="{{ route('insight.show', $prev['slug']) }}" class="insight-detail__pager-link lowercase">
            ← {{ $prev['title'] }}
          </a>
        @else
          <span></span>
        @endif
        <a href="{{ route('insight') }}" class="insight-detail__pager-link insight-detail__pager-link--center lowercase">
          all insight
        </a>
        @if ($next)
          <a href="{{ route('insight.show', $next['slug']) }}"
            class="insight-detail__pager-link insight-detail__pager-link--end lowercase">
            {{ $next['title'] }} →
          </a>
        @else
          <span></span>
        @endif
      </nav>
    </div>
  </article>
@endsection