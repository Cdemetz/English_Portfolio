{{-- Card of a project (Home page) --}}
@props(['project'])
@php
    $maxTags = 3; // technologies shown on the card, then "…"
    $hiddenTags = array_slice($project['technologies'], $maxTags);
@endphp
<article class="project-card">
  <div class="project-media">
    <img src="/assets/img/projects/{{ $project['cover'] }}" alt="{{ $project['images'][0]['alt'] }}" loading="lazy">
  </div>

  <div class="project-meta">
    <span class="project-date">{{ $project['date'] }}</span>
    <span class="project-time">{{ $project['time'] }}</span>
  </div>

  <div class="project-copy">
    <h3 class="project-title">{{ $project['title'] }}</h3>
    <p class="project-description">{{ $project['description'] }}</p>

    <ul class="project-tags">
      @foreach (array_slice($project['technologies'], 0, $maxTags) as $technology)
        <li class="project-tag">{{ $technology }}</li>
      @endforeach
      @if ($hiddenTags)
        {{-- title: the full list appears on hover --}}
        <li class="project-tag project-tag-more" title="{{ implode(', ', $hiddenTags) }}">
          <span aria-hidden="true">…</span><span class="visually-hidden">and {{ count($hiddenTags) }} more</span>
        </li>
      @endif
    </ul>

    <span class="project-type">{{ $project['type'] }}</span>
    <span class="project-group">{{ $project['group'] }}</span>
    {{-- #project-1 opens the pop-up of the project on the Work page --}}
    <a class="project-link" href="{{ route('work', absolute: false) }}#project-{{ $project['id'] }}"
      aria-label="View details of {{ $project['title'] }}">View details<span class="project-link-arrow" aria-hidden="true">→</span></a>
  </div>
</article>
