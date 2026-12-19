{{-- Content of the pop-up of a project (Work page) --}}
@props(['project'])
@php
    $images = $project['images'];

    // Story on the left, key facts on the right: heading => text or list.
    $story = [
        'Context' => $project['context'],
        'Objectives' => $project['objectives'],
        'My role' => $project['my_role'],
        'What I did' => $project['tasks'],
        'Challenge' => $project['challenge'],
        'What I learned' => $project['learned'],
    ];
    $facts = [
        'Key features' => $project['key_features'],
        'Organization' => $project['organization'],
        'Result' => $project['result'],
    ];
@endphp

{{-- Images side by side in a "track"; main.js slides it and updates the bar --}}
<section class="carousel" aria-label="Images of {{ $project['title'] }}">
  <div class="carousel-viewport">
    <div class="carousel-track">
      @foreach ($images as $image)
        <div class="carousel-slide" data-caption="{{ $image['caption'] }}">
          <img src="/assets/img/projects/{{ $image['src'] }}" alt="{{ $image['alt'] }}">
        </div>
      @endforeach
    </div>

    @if (count($images) > 1)
      <button class="carousel-arrow carousel-arrow-previous" type="button" aria-label="Previous image"><span aria-hidden="true">←</span></button>
      <button class="carousel-arrow carousel-arrow-next" type="button" aria-label="Next image"><span aria-hidden="true">→</span></button>
      <div class="carousel-dots">
        @foreach ($images as $image)
          <button class="carousel-dot" type="button" aria-label="Show image {{ $loop->iteration }} of {{ $loop->count }}"></button>
        @endforeach
      </div>
    @endif
  </div>

  <div class="carousel-bar">
    <p class="carousel-caption" aria-live="polite"></p>
    <span class="carousel-counter"></span>
    <a class="carousel-full-size" target="_blank" rel="noopener">Full size <span aria-hidden="true">↗</span><span class="visually-hidden">(opens the image in a new tab)</span></a>
  </div>
</section>

<div class="dialog-intro">
  <p class="dialog-eyebrow">{{ $project['type'] }} · {{ $project['group'] }}</p>
  <h2 class="dialog-title" id="dialog-title">{{ $project['title'] }}</h2>
  <p class="dialog-dates">{{ $project['date'] }} · {{ $project['time'] }}</p>
  <p class="dialog-description">{{ $project['description'] }}</p>
  <ul class="project-tags">
    @foreach ($project['technologies'] as $technology)
      <li class="project-tag">{{ $technology }}</li>
    @endforeach
  </ul>
</div>

<div class="dialog-columns">
  @foreach (['dialog-main' => $story, 'dialog-aside' => $facts] as $class => $blocks)
    <div class="{{ $class }}">
      @foreach (array_filter($blocks) as $heading => $content)
        <div class="dialog-block">
          <h3 class="dialog-heading">{{ $heading }}</h3>
          @if (is_array($content))
            <ul class="dialog-list">
              @foreach ($content as $item)
                <li>{{ $item }}</li>
              @endforeach
            </ul>
          @else
            <p class="dialog-text">{{ $content }}</p>
          @endif
        </div>
      @endforeach
    </div>
  @endforeach
</div>

{{-- Bar of buttons stuck to the bottom of the pop-up. The first link is the main button. --}}
@if ($project['links'])
  <div class="dialog-actions">
    @foreach ($project['links'] as $link)
      <a @class(['dialog-button', 'dialog-button-primary' => $loop->first]) href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['label'] }}<span class="dialog-button-icon" aria-hidden="true">↗</span><span class="visually-hidden">(opens in a new tab)</span></a>
    @endforeach
  </div>
@endif
