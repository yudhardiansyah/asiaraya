@extends('layouts.app')

@section('title', 'Expertise — Asia Raya Studio Arsitektur')

@section('content')
  {{-- Section Hero (fixed; konten di bawah menutupi) --}}
  <section id="hero" data-hero
    class="works-hero works-hero--expertise fixed inset-0 z-0 flex h-dvh w-full flex-col bg-white text-black">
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
  <div class="expertise-page page-scroll relative z-10 mt-[100dvh] border-t border-black/10">
    <section class="section-default expertise-page__block expertise-page__block--services"
      aria-labelledby="expertise-services-label">
      <h2 id="expertise-services-label"
        class="expertise-page__services-eyebrow text-xs sm:text-sm uppercase tracking-widest text-black/60">
        layanan
      </h2>

      <div class="expertise-page__services-stage">
        <div class="expertise-page__services" data-animate-inview data-animate="slideInUp">
          @foreach ($services as $service)
            <article class="expertise-page__service" data-expertise-hover>
              <h3 class="expertise-page__service-title lowercase font-light text-black">{{ $service['title'] }}</h3>
              <p class="expertise-page__service-body lowercase text-black/45">{{ $service['body'] }}</p>
              <div class="expertise-page__hover-preview" data-expertise-hover-preview aria-hidden="true">
                <img class="expertise-page__hover-preview-img" src="{{ $service['image'] }}" alt="" width="480"
                  height="600" loading="lazy" decoding="async">
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="section-default expertise-page__block expertise-page__block--sectors"
      aria-labelledby="expertise-sectors-label">
      <div class="expertise-page__split">
        <h2 id="expertise-sectors-label"
          class="expertise-page__split-label text-xs sm:text-sm uppercase tracking-widest text-black/60">
          sektor
        </h2>

        <ul class="expertise-page__sectors" data-animate-inview data-animate="slideInUp">
          @foreach ($sectors as $sector)
            <li class="expertise-page__sector lowercase font-light text-black" data-expertise-hover>
              {{ $sector['title'] }}
              <div class="expertise-page__hover-preview" data-expertise-hover-preview aria-hidden="true">
                <img class="expertise-page__hover-preview-img" src="{{ $sector['image'] }}" alt="" width="480"
                  height="600" loading="lazy" decoding="async">
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  </div>
@endsection
