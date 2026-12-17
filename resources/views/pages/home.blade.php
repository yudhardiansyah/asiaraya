@extends('layouts.app')

@section('title', 'Asia Raya Studio Arsitektur — arsitektur yang memahami, manusia dan tempatnya.')

@section('content')
  @php
    use App\Support\WorksCatalog;
    use Illuminate\Support\Str;

    $worksSlugByTitle = collect(WorksCatalog::projects())->mapWithKeys(
        fn(array $project): array => [$project['title'] => $project['slug']],
    );

    $heroHoverDir = public_path('images/hero-hover');
    $heroTrailImages = collect(glob($heroHoverDir . '/*') ?: [])
        ->filter(fn(string $path) => is_file($path))
        ->sort()
        ->map(fn(string $path) => asset('images/hero-hover/' . basename($path)))
        ->values()
        ->all();

    $workPadFallback = asset('images/about.avif');

    $buildWorkPadRow = static function (array $titles, int $imageOffset) use (
        $heroTrailImages,
        $workPadFallback,
        $worksSlugByTitle,
    ): array {
        return collect($titles)
            ->map(
                fn(string $title, int $index) => [
                    'title' => $title,
                    'slug' => $worksSlugByTitle[$title] ?? Str::slug($title),
                    'image' => $heroTrailImages[$imageOffset + $index] ?? $workPadFallback,
                ],
            )
            ->all();
    };

    $workPadRows = [
        $buildWorkPadRow(['residensi kalimantan', 'ruang komersial', 'bangunan budaya', 'interior hunian'], 0),
        $buildWorkPadRow(['rumah sakit regional', 'gedung perkantoran', 'hotel boutique', 'fasilitas publik'], 4),
    ];

    $expertisePadRows = [
        $buildWorkPadRow(['arsitektur', 'konstruksi', 'desain interior'], 0),
        $buildWorkPadRow(['fasilitas kesehatan', 'desain komersial', 'perencanaan masterplan'], 3),
    ];

    $processSteps = [
        [
            'number' => '01',
            'title' => 'kepekaan terhadap tempat',
            'body' =>
                'Setiap desain tumbuh dari lingkungannya — dibentuk oleh konteks, budaya, dan cerita tenang dari tempatnya.',
        ],
        [
            'number' => '02',
            'title' => 'kemurnian bentuk',
            'body' =>
                'Kami menghadirkan keseimbangan melalui kesederhanaan — menciptakan ruang yang terasa alami, tak lekang oleh waktu, dan penuh keanggunan.',
        ],
        [
            'number' => '03',
            'title' => 'kejujuran material',
            'body' =>
                'Arsitektur kami merayakan keindahan alami setiap material — membiarkan tekstur, warna, dan karakter yang terbentuk seiring waktu berbicara dengan sendirinya.',
        ],
        [
            'number' => '04',
            'title' => 'dirancang untuk kehidupan',
            'body' =>
                'Kami merancang ruang yang merespons manusia — intuitif, nyaman, dan mendalam dalam pengalamannya.',
        ],
    ];

    $sectorItems = $buildWorkPadRow(['kantor', 'hospitality', 'hunian', 'pendidikan', 'ritel'], 0);

    $clientStats = [
        ['label' => 'Client', 'count' => 19, 'suffix' => '+'],
        ['label' => 'Project', 'count' => 40, 'suffix' => '+'],
        ['label' => 'Success Ratio', 'count' => 100, 'suffix' => '%'],
    ];

    $clientHighlights = [
        'Solis Development Group',
        'Elevon Residences',
        'Lumina Urban Build',
        'Havenstone Properties',
        'Vertex Living Group',
    ];
  @endphp

  {{-- Section Hero (fixed; about scrolls over) --}}
  <section id="hero" data-hero
    class="hero-interactive fixed inset-0 z-0 bg-white flex h-dvh w-full flex-col px-6 md:px-10">
    <div data-hero-trail class="hero-trail pointer-events-none absolute inset-0 z-6 overflow-hidden" aria-hidden="true">
      @foreach ($heroTrailImages as $src)
        <img class="hero-trail__img" src="{{ $src }}" alt="" draggable="false" decoding="async">
      @endforeach
    </div>

    <div class="relative z-10 flex min-h-0 flex-1 flex-col items-center justify-center text-center">
      <div class="relative w-full max-w-6xl">
        <h1
          class="relative z-10 mx-auto w-full max-w-full text-[2.25rem] leading-[0.8] tracking-[-0.08em] text-black sm:text-[3rem] md:text-[4.5rem] lg:text-[6.375rem]">
          <span class="hero-word hero-word--1">arsitektur</span>
          <span class="hero-word hero-word--2">yang memahami,</span><br>
          <span class="hero-word hero-word--3">manusia</span>
          <span class="hero-word hero-word--4">dan tempatnya</span>
        </h1>
      </div>
    </div>

    <div
      class="absolute bottom-6 left-0 right-0 z-10 mx-auto flex w-full max-w-[100rem] flex-col gap-6 px-6 text-sm text-black/70 sm:bottom-8 md:flex-row md:items-end md:justify-between md:gap-8 md:px-10 md:text-[15px]">
      <p class="max-w-md leading-relaxed">
        <span class="hero-word hero-word--5">Asia Raya Studio Arsitektur menciptakan ruang</span>
        <span class="hero-word hero-word--6">dimana cahaya, bentuk, dan emosi bertemu.</span>
      </p>
      <a href="#about" data-scroll-duration="1.65" data-hover-icon-root
        class="hero-scroll-link hero-word hero-word--7 shrink-0 text-lg font-bold text-black/70 transition-opacity hover:opacity-60 md:ml-auto md:text-right">
        <span class="hero-scroll-link__label inline-flex items-center gap-1.5">
          Scroll to Explore
          <span class="hero-scroll-link__icon-slot inline-flex h-8 w-8 shrink-0 items-center justify-center"
            data-hover-icon-bounds aria-hidden="true">
            <span class="hero-scroll-link__icon" data-hover-icon>
              <x-lucide-icon name="arrow-down" class="h-5 w-5 shrink-0" stroke-width="2.5" />
            </span>
          </span>
        </span>
      </a>
    </div>
  </section>
  {{-- End Section Hero --}}

  {{-- Semua section di bawah hero: satu layer scroll, hero tetap tertutup --}}
  <div class="page-scroll relative z-10 mt-[100dvh] bg-[#F5F5F5] border-t border-black/10">
    {{-- Section About --}}
    <section id="about" data-about class="about-interactive relative flex min-h-dvh flex-col">
      <div class="section-default relative flex min-h-0 flex-1 flex-col">
        <div class="space-y-10 sm:space-y-20 lg:space-y-32">
          <h2 class="text-xs sm:text-sm uppercase tracking-widest text-black/60 text-start">
            Tentang Kami
          </h2>
          <h3 class="about-copy lowercase font-normal text-black">
            kami adalah asia raya studio arsitektur berbasis di kota pontianak, kalimantan barat. <span
              class="text-black/50">"Terus Berkarya Dan
              Menginspirasi Tanpa Batas". kalimat Tersebut Merupakan Harapan Dan Filosofi Yang Ingin Ditanamkan Pada
              Saat
              Medirikan Asia Raya,</span>
          </h3>
        </div>
        <figure class="about-media">
          <div class="about-media__mask" data-animate-inview data-animate="slideInUp">
            <img src="{{ asset('images/about.avif') }}" alt="Asia Raya studio architecture" class="about-media__img"
              width="1920" height="823" decoding="async" loading="lazy">
          </div>
        </figure>
      </div>
    </section>
    {{-- End Section About --}}

    {{-- Section Work --}}
    <section id="work" data-work class="work-interactive relative flex min-h-dvh flex-col">
      <div class="section-default relative flex min-h-0 flex-1 flex-col">
        <header class="section-default--work work-header">
          <h2 class="work-header__label text-xs sm:text-sm uppercase tracking-widest text-black/60">
            Works
          </h2>
          <p class="work-copy lowercase font-normal text-black">
            studio asia raya adalah biro arsitektur yang telah
            mengembangkan berbagai proyek di indonesia, dengan pengalaman utama dalam bidang perancangan rumah sakit dan
            fasilitas pelayanan kesehatan <span class="text-black/50">— selain sektor kesehatan, pengalaman kami juga
              mencakup berbagai tipologi
              proyek, termasuk komersial, korporasi, hospitality, hunian, fasilitas publik, renovasi dan interior.</span>
          </p>
        </header>

        <div class="work-pad-rows">
          @foreach ($workPadRows as $workPadItems)
            <div class="work-pad gap-0.5" role="list" data-animate-inview data-animate="slideInUp">
              @foreach ($workPadItems as $item)
                <article class="work-pad__tile" role="listitem">
                  <a class="work-pad__link work-pad__link--hover-cursor" href="{{ route('works.show', $item['slug']) }}"
                    data-work-pad-cursor aria-label="{{ $item['title'] }}">
                    <img class="work-pad__img" src="{{ $item['image'] }}" alt="" width="600" height="730"
                      loading="lazy" decoding="async" draggable="false">
                    <span class="work-pad__hover-cursor" data-work-pad-hover-cursor aria-hidden="true">
                      <x-lucide-icon name="arrow-up-right" class="h-5 w-5 shrink-0" stroke-width="2" />
                    </span>
                    <span class="work-pad__caption">{{ strtoupper($item['title']) }}</span>
                  </a>
                </article>
              @endforeach
            </div>
          @endforeach
        </div>

        <div class="work-cta" data-animate-inview data-animate="slideInUp">
          <a class="work-cta__link" href="#">See all works</a>
        </div>
      </div>
    </section>
    {{-- End Section Work --}}

    {{-- Section Expertise --}}
    <section id="expertise" data-expertise class="expertise-interactive relative flex min-h-dvh flex-col">
      <div class="section-default section-default--no-pt relative flex min-h-0 flex-1 flex-col">
        <header class="expertise-header">
          <h2 class="expertise-header__label text-xs sm:text-sm uppercase tracking-widest text-black/60">
            Keahlian
          </h2>
          <div class="expertise-intro lowercase font-normal text-black">
            <p class="work-copy lowercase font-normal text-black">
              <span class="text-black/50">berlandaskan identitas tempat dan tujuan yang bermakna,</span> kami menghadirkan
              ruang inovatif dan berkelanjutan
              yang berpusat pada pengalaman manusia.
            </p>
          </div>
        </header>

        <div class="expertise-pad-rows">
          @foreach ($expertisePadRows as $expertisePadItems)
            <div class="work-pad work-pad--expertise gap-0.5" role="list" data-animate-inview data-animate="slideInUp">
              @foreach ($expertisePadItems as $item)
                <article class="expertise-pad__tile" role="listitem">
                  <a class="work-pad__link" href="#expertise" aria-label="{{ $item['title'] }}">
                    <img class="work-pad__img" src="{{ $item['image'] }}" alt="" width="600" height="730"
                      loading="lazy" decoding="async" draggable="false">
                  </a>
                  <p class="expertise-pad__label">{{ strtoupper($item['title']) }}</p>
                </article>
              @endforeach
            </div>
          @endforeach
        </div>
      </div>
    </section>
    {{-- End Section Expertise --}}

    {{-- Section Process --}}
    <section id="process" data-process class="process-interactive relative flex min-h-dvh flex-col">
      <div class="section-default relative flex min-h-0 flex-1 flex-col">
        <h2 class="process-label text-xs sm:text-sm uppercase tracking-widest text-black/60">
          Process
        </h2>

        <ol class="process-grid" data-process-stagger data-animate-inview data-animate="slideInUp">
          @foreach ($processSteps as $index => $step)
            <li class="process-step process-step--{{ $index + 1 }}">
              <span class="process-step__number">{{ $step['number'] }}</span>
              <h3 class="process-step__title">{{ $step['title'] }}</h3>
              <p class="process-step__body">{{ $step['body'] }}</p>
            </li>
          @endforeach
        </ol>
      </div>
    </section>
    {{-- End Section Process --}}

    {{-- Section Sectors --}}
    <section id="sectors" data-sectors class="sectors-interactive relative flex min-h-dvh flex-col">
      <div class="section-default relative flex min-h-0 flex-1 flex-col">
        <header class="sectors-header">
          <h2 class="sectors-header__label text-xs sm:text-sm uppercase tracking-widest text-black/60">
            Sectors
          </h2>
          <p class="sectors-intro lowercase font-normal text-black">
            di berbagai sektor, kami menerjemahkan visi menjadi karya arsitektur<span class="text-black/50"> —
              menciptakan ruang yang menginspirasi,
              menghadirkan keterlibatan, dan bertahan melampaui waktu.</span>
          </p>
        </header>

        <div class="sectors-pad" role="list" data-animate-inview data-animate="slideInUp">
          @foreach ($sectorItems as $index => $item)
            <article class="sectors-pad__item sectors-pad__item--{{ $index + 1 }}" role="listitem">
              <p class="sectors-pad__label">{{ strtoupper($item['title']) }}</p>
              <a class="sectors-pad__link work-pad__link" href="#sectors" aria-label="{{ $item['title'] }}">
                <img class="work-pad__img" src="{{ $item['image'] }}" alt="" width="600" height="730"
                  loading="lazy" decoding="async" draggable="false">
              </a>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section id="clients" data-clients class="clients-interactive relative flex min-h-dvh flex-col">
      <div class="section-default relative flex min-h-0 flex-1 flex-col">
        <header class="clients-header">
          <h2 class="clients-header__label text-xs sm:text-sm uppercase tracking-widest text-black/60">
            Clients
          </h2>
          <p class="clients-intro lowercase font-normal text-black">
            melalui kolaborasi yang erat, asia raya merancang dengan empati dan ketelitian <span class="text-black/50">—
              menciptakan ruang yang mencerminkan kisah dan karakter unik setiap klien.</span>
          </p>
        </header>

        <div class="clients-stats" data-clients-count data-animate-inview data-animate="slideInUp">
          @foreach ($clientStats as $stat)
            <div class="clients-stat">
              <p class="clients-stat__label">{{ $stat['label'] }}</p>
              <p class="clients-stat__value" data-count data-count-to="{{ $stat['count'] }}"
                data-count-suffix="{{ $stat['suffix'] }}">0{{ $stat['suffix'] }}</p>
            </div>
          @endforeach
        </div>

        <figure class="clients-banner">
          <div class="clients-banner__mask" data-animate-inview data-animate="slideInUp">
            <img src="{{ asset('images/about.avif') }}" alt="Interior Asia Raya" class="clients-banner__img"
              width="1920" height="823" loading="lazy" decoding="async">
          </div>
        </figure>

        <div class="clients-roster text-center mt-16" data-animate-inview data-animate="slideInUp">
          <ul class="clients-roster__list">
            @foreach ($clientHighlights as $name)
              <li class="clients-roster__item">{{ $name }}</li>
            @endforeach
          </ul>
          <a class="clients-roster__link" href="#clients">Lihat Lebih Lanjut</a>
        </div>
      </div>
    </section>
  </div>
@endsection
