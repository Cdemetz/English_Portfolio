{{-- Interests page --}}
<x-layout title="Interests – Clement Demetz" description="Interests and hobbies of Clement Demetz.">
  <section class="interests-hero">
    <img class="interests-hero-image" src="/assets/img/interest/massif-montagneux.webp"
      srcset="/assets/img/interest/massif-montagneux-1200.webp 1200w, /assets/img/interest/massif-montagneux.webp 2000w"
      sizes="(max-width: 720px) 150vw, 100vw" width="2000" height="1333"
      alt="Snowy peaks glowing pink at sunrise above a dark valley" fetchpriority="high">
    <div class="interests-hero-text">
      <p class="eyebrow"><span aria-hidden="true"></span>Beyond the screen</p>
      <h1>Powered by <span>the outdoors.</span></h1>
      <p class="lead">The mountains are where I reset, push my limits and find a different kind of focus.</p>
    </div>
  </section>

  <section class="section">
    <div class="interest-lead reveal">
      <span class="interest-number" aria-hidden="true">01</span>
      <div>
        <p class="eyebrow"><span aria-hidden="true"></span>Mountain life</p>
        <h2 class="section-title">Movement, freedom and <span>fresh perspective.</span></h2>
        <p class="lead">Whether I am behind a camera, on a bike or skiing a fresh line, the Alps keep me curious and
          grounded.</p>
      </div>
    </div>

  </section>

  <!-- Photo carousel. Without JavaScript it is a simple strip of photos that
       scrolls sideways; main.js adds the arrows, the counter and the 3D effect. -->
  <section class="section gallery" aria-labelledby="gallery-title">
    <div class="gallery-header reveal">
      <div>
        <p class="eyebrow"><span aria-hidden="true"></span>Photo &amp; video</p>
        <h2 class="section-title" id="gallery-title">Frames from the mountains <span>and the ocean.</span></h2>
      </div>
      <p class="gallery-counter" aria-hidden="true">
        <span class="gallery-current">01</span><span class="gallery-total">/{{ count(config('gallery')) }}</span>
      </p>
    </div>

    <div class="coverflow" role="region" aria-roledescription="carousel" aria-label="Photo gallery">
      <ul class="coverflow-track" tabindex="0" aria-label="Photos, use the arrow keys to browse">
        @foreach (config('gallery') as $photo)
          <li class="coverflow-slide">
            <figure>
              <img src="/assets/img/interest/gallery/{{ $photo['file'] }}-800.webp"
                srcset="/assets/img/interest/gallery/{{ $photo['file'] }}-600.webp 600w, /assets/img/interest/gallery/{{ $photo['file'] }}-800.webp 800w"
                sizes="(min-width: 768px) min(34vw, 380px), min(72vw, 300px)" width="800" height="1067"
                alt="{{ $photo['alt'] }}" loading="lazy" decoding="sync">
              <figcaption>{{ $photo['caption'] }}</figcaption>
            </figure>
          </li>
        @endforeach
      </ul>

      <!-- Arrows and progress bar: hidden until main.js is ready -->
      <button class="coverflow-arrow coverflow-previous" type="button" aria-label="Previous photo" hidden>
        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="m15 18-6-6 6-6" />
        </svg>
      </button>
      <button class="coverflow-arrow coverflow-next" type="button" aria-label="Next photo" hidden>
        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="m9 18 6-6-6-6" />
        </svg>
      </button>
      <div class="coverflow-progress" aria-hidden="true"><span></span></div>
      <p class="visually-hidden coverflow-status" aria-live="polite"></p>
    </div>
  </section>

  <section class="section other-interests">
    <div class="reveal">
      <p class="eyebrow"><span aria-hidden="true"></span>Also into</p>
      <h2 class="section-title">Energy in, <span>ideas out.</span></h2>
    </div>

    <ol class="numbered-list" start="2">
      <li class="numbered-item reveal">
        <h3>Photo &amp; video</h3>
        <p>Self-taught mountain photography and filming. For two years, I have been making ski-season films for my
          friends: shooting, editing, choosing the soundtrack and color grading.</p>
      </li>
      <li class="numbered-item reveal">
        <h3>Downhill mountain biking &amp; freeride skiing</h3>
        <p>In Portes du Soleil: speed, line choice and total focus.</p>
      </li>
      <li class="numbered-item reveal">
        <h3>Hyrox &amp; strength training</h3>
        <p>I enjoy pushing my limits and training regularly.</p>
      </li>
      <li class="numbered-item reveal">
        <h3>Reading &amp; self-learning</h3>
        <p>Books on entrepreneurship and personal finance (e.g. <cite>Rich Dad Poor Dad</cite> by R. Kiyosaki), and
          self-training in AI tools since 2025.</p>
      </li>
    </ol>
  </section>
</x-layout>
