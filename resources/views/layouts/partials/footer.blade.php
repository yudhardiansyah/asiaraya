@php
  $footerLinks = [
      ['label' => 'Email', 'href' => 'mailto:contact@asiaraya.com'],
      ['label' => 'Instagram', 'href' => '#', 'external' => true],
      ['label' => 'Threads', 'href' => '#', 'external' => true],
      ['label' => 'X (Twitter)', 'href' => '#', 'external' => true],
  ];
@endphp

<footer>
  <div id="contact" data-contact class="contact-interactive relative flex min-h-dvh flex-col bg-white">
    <div class="section-default contact-section">
      <div class="contact-layout" data-animate-inview data-animate="slideInUp">
        <div class="contact-copy">
          <div class="contact-copy__intro">
            <h2 class="contact-copy__headline lowercase font-normal text-black">
              <span class="text-black/50">asia raya terbuka terhadap ide-ide baru, kolaborasi kreatif, dan</span>
              peluang untuk bersama-sama menciptakan ruang yang bermakna.
            </h2>
            <p class="contact-copy__sub text-black/55">
              Jika Anda sedang merencanakan proyek baru maupun sekadar ingin menjalin komunikasi, kami akan dengan
              senang
              hati mendengar dari Anda
            </p>
          </div>

          <div class="contact-alt">
            <div class="contact-alt__item">
              <p class="contact-alt__label">Ingin menghubungi kami?</p>
              <a class="contact-alt__value" href="tel:+6281234567890">+62 812 3456 7890</a>
            </div>
            <div class="contact-alt__item">
              <p class="contact-alt__label">Lebih suka cara lama?</p>
              <a class="contact-alt__value" href="mailto:contact@asiaraya.com">contact@asiaraya.com</a>
            </div>
          </div>
        </div>
        <form class="contact-form" action="#" method="post">
          @csrf
          <div class="contact-field">
            <label class="contact-field__label" for="contact-name">Nama Anda <span aria-hidden="true">*</span></label>
            <input class="contact-field__control" id="contact-name" type="text" name="name"
              placeholder="Masukkan Nama Anda" autocomplete="name" required>
          </div>
          <div class="contact-field">
            <label class="contact-field__label" for="contact-email">Email Anda <span aria-hidden="true">*</span></label>
            <input class="contact-field__control" id="contact-email" type="email" name="email"
              placeholder="Masukkan Email Anda" autocomplete="email" inputmode="email" required>
          </div>
          <div class="contact-field">
            <label class="contact-field__label" for="contact-message">Pesan <span aria-hidden="true">*</span></label>
            <textarea class="contact-field__control contact-field__control--area" id="contact-message" name="message" rows="5"
              placeholder="Masukkan Pesan Anda" required></textarea>
          </div>
          <button class="contact-submit" type="submit">Kirim Pesan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="site-footer" data-footer>
    <div class="site-footer__inner">
      <div class="site-footer__top">
        <nav class="site-footer__nav" aria-label="Social and contact">
          <ul class="site-footer__links">
            @foreach ($footerLinks as $link)
              <li>
                <a class="site-footer__link" href="{{ $link['href'] }}"
                  @if (!empty($link['external'])) target="_blank" rel="noopener noreferrer" @endif>
                  {{ strtoupper($link['label']) }}
                </a>
              </li>
            @endforeach
          </ul>
        </nav>

        <div class="site-footer__legal">
          <p>&copy; {{ date('Y') }} ASIA RAYA ARSITEKTUR STUDIO</p>
          <p>ALL RIGHTS RESERVED</p>
        </div>
      </div>
    </div>

    <div class="site-footer__brand-wrap">
      <p class="site-footer__brand" data-footer-brand>asia raya studio arsitektur</p>
    </div>
  </div>
</footer>
