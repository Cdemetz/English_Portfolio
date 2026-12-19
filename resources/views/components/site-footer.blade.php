{{-- Footer, the same on every page --}}
<footer>
  <div class="footer-main">
    <div class="footer-intro">
      <p class="footer-eyebrow">Have a project or opportunity?</p>
      <p class="footer-heading">Let’s build something <span class="strong-character">meaningful.</span></p>
      <a class="footer-button" href="{{ route('contact', absolute: false) }}">Start a conversation <span aria-hidden="true">→</span></a>
    </div>

    <div class="footer-links">
      <p class="footer-title">Explore</p>
      @foreach (config('site.pages') as $name => $page)
        @continue ($name === 'home')
        <a href="{{ route($name, absolute: false) }}">{{ $page['label'] }}</a>
      @endforeach
    </div>

    <div class="footer-connect">
      <p class="footer-title">Connect</p>
      <a href="{{ config('site.github') }}" target="_blank" rel="noopener">GitHub<span class="footer-icon"
          aria-hidden="true">↗</span></a>
      <a href="{{ config('site.linkedin') }}" target="_blank" rel="noopener">LinkedIn<span
          class="footer-icon" aria-hidden="true">↗</span></a>
      <a href="mailto:{{ config('site.email') }}">Email<span class="footer-icon" aria-hidden="true">↗</span></a>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; 2026 Clement Demetz</p>
    <a class="footer-cv" href="{{ config('site.cv') }}" target="_blank" rel="noopener">View my CV
      (PDF)<span class="footer-icon" aria-hidden="true">↓</span></a>
    <p>Annecy, France</p>
  </div>
</footer>
