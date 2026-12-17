@extends('layouts.app')

@section('title', 'Studio - Asia Raya Arsitektur Studio')

@section('content')
  @php
    $teamsDir = public_path('images/teams');
    $teamImages = collect(glob($teamsDir . '/*') ?: [])
        ->filter(fn(string $path) => is_file($path))
        ->sort(SORT_NATURAL)
        ->map(fn(string $path) => asset('images/teams/' . basename($path)))
        ->values()
        ->all();

    $teamPadFallback = asset('images/about.avif');

    $teamMembers = [
        ['name' => 'anggota tim 1', 'role' => 'principal architect'],
        ['name' => 'anggota tim 2', 'role' => 'senior architect'],
        ['name' => 'anggota tim 3', 'role' => 'project architect'],
        ['name' => 'anggota tim 4', 'role' => 'interior designer'],
        ['name' => 'anggota tim 5', 'role' => 'designer'],
        ['name' => 'anggota tim 6', 'role' => 'designer'],
        ['name' => 'anggota tim 7', 'role' => 'drafter'],
        ['name' => 'anggota tim 8', 'role' => 'drafter'],
    ];

    $teamPadRows = collect($teamImages)
        ->map(function (string $image, int $index) use ($teamMembers) {
            $member = $teamMembers[$index] ?? [
                'name' => 'anggota tim ' . ($index + 1),
                'role' => 'staff',
            ];

            return [
                'name' => $member['name'],
                'role' => $member['role'],
                'image' => $image,
            ];
        })
        ->chunk(3)
        ->map(fn($chunk) => $chunk->values()->all())
        ->all();

    if ($teamPadRows === []) {
        $teamPadRows = [
            [
                [
                    'name' => 'anggota tim',
                    'role' => 'staff',
                    'image' => $teamPadFallback,
                ],
            ],
        ];
    }

    $impactStats = [
        ['label' => 'Client', 'count' => 19, 'suffix' => '+'],
        ['label' => 'Project', 'count' => 40, 'suffix' => '+'],
        ['label' => 'Success Ratio', 'count' => 100, 'suffix' => '%'],
    ];
  @endphp
  {{-- Section About --}}
  <section id="about" data-about class="about-interactive relative flex min-h-dvh flex-col bg-white">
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

  {{-- Section Impact --}}
  <section id="impact" data-impact class="impact-section relative flex min-h-dvh flex-col bg-white text-black">
    <div class="section-default relative flex min-h-0 flex-1 flex-col">
      <div class="impact-section__header">
        <p class="impact-section__label text-xs sm:text-sm uppercase tracking-widest text-black/60">
          Impact
        </p>

        <div class="impact-section__headline-stage">
          <h2 class="impact-section__headline lowercase font-normal text-black" data-animate-inview
            data-animate="slideInUp">
            kami adalah <br> <span class="impact-section__headline-emphasis">kreator</span> dengan nilai.
          </h2>
        </div>
      </div>
      <div class="clients-stats impact-section__stats" data-clients-count data-animate-inview data-animate="slideInUp">
        @foreach ($impactStats as $stat)
          <div class="clients-stat">
            <p class="clients-stat__label">{{ $stat['label'] }}</p>
            <p class="clients-stat__value" data-count data-count-to="{{ $stat['count'] }}"
              data-count-suffix="{{ $stat['suffix'] }}">0{{ $stat['suffix'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  {{-- End Section Impact --}}

  {{-- Section Teams --}}
  <section id="teams" data-teams
    class="teams-interactive expertise-interactive relative flex min-h-dvh flex-col bg-white">
    <div class="section-default section-default--no-pt relative flex min-h-0 flex-1 flex-col">
      <header class="expertise-header">
        <h2 class="expertise-header__label text-xs sm:text-sm uppercase tracking-widest text-black/60">
          Teams
        </h2>
        <div class="expertise-intro lowercase font-normal text-black">
          <p class="work-copy lowercase font-normal text-black">
            <span class="text-black/50">orang-orang di balik setiap ruang yang kami rancang,</span> tim asia raya
            menggabungkan keahlian, empati, dan dedikasi untuk mewujudkan arsitektur yang bermakna.
          </p>
        </div>
      </header>

      <div class="expertise-pad-rows">
        @foreach ($teamPadRows as $teamPadItems)
          <div class="work-pad work-pad--expertise gap-0.5" role="list" data-animate-inview data-animate="slideInUp">
            @foreach ($teamPadItems as $item)
              <article class="expertise-pad__tile" role="listitem">
                <a class="work-pad__link" href="#teams" aria-label="{{ $item['name'] }}, {{ $item['role'] }}">
                  <img class="work-pad__img" src="{{ $item['image'] }}" alt="" width="600" height="730"
                    loading="lazy" decoding="async" draggable="false">
                </a>
                <div class="teams-pad__meta">
                  <p class="teams-pad__name">{{ strtoupper($item['name']) }}</p>
                  <p class="teams-pad__role">{{ strtolower($item['role']) }}</p>
                </div>
              </article>
            @endforeach
          </div>
        @endforeach
      </div>
    </div>
  </section>
  {{-- End Section Teams --}}
@endsection
