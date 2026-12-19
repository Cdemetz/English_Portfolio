{{-- Header and menu, the same on every page. The links come from config/site.php --}}
<header>
  <nav class="site-nav">
    <a class="logo" href="{{ route('home', absolute: false) }}" aria-label="Clement Demetz – Home"></a>
    <ul class="nav-links" id="nav-links">
      @foreach (config('site.pages') as $name => $page)
        <li><a href="{{ route($name, absolute: false) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $page['label'] }}</a></li>
      @endforeach
    </ul>
    <a class="nav-contact" href="{{ route('contact', absolute: false) }}">Let's talk <span aria-hidden="true">→</span></a>
    <button class="menu-button" type="button" aria-expanded="false" aria-controls="nav-links" aria-label="Open the menu">
      <span class="menu-icon" aria-hidden="true"></span>
    </button>
  </nav>
</header>
