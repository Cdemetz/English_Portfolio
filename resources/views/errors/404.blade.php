{{-- Shown by Laravel when an address does not exist --}}
<x-layout title="Page not found – Clement Demetz" description="This page does not exist.">
  <section class="page-intro">
    <p class="eyebrow"><span aria-hidden="true"></span>Error 404</p>
    <h1>Page <span>not found.</span></h1>
    <p class="lead">This page does not exist or has moved.</p>
  </section>

  <section class="section">
    <a class="button button-primary" href="{{ route('home', absolute: false) }}">Back to the home page <span aria-hidden="true">→</span></a>
  </section>
</x-layout>
