{{-- Work page --}}
@php
    $projects = config('projects.list');

    // Categories of a project: those with at least one of its technologies
    $categoriesOf = fn ($project) => collect(config('projects.categories'))
        ->filter(fn ($technologies) => array_intersect($technologies, $project['technologies']))
        ->keys();

    // The filter only offers the categories that have at least one project
    $categories = collect(config('projects.categories'))->keys()
        ->intersect(collect($projects)->flatMap($categoriesOf));
@endphp

<x-layout title="Work – Clement Demetz" description="Projects and work by Clement Demetz.">
  <section class="page-intro">
    <p class="eyebrow"><span aria-hidden="true"></span>Portfolio</p>
    <h1>Selected <span>work.</span></h1>
    <p class="lead">A selection of my university, team and personal projects, from web development to
      case studies.</p>
    <span class="page-number" aria-hidden="true">/ 04</span>
  </section>

  {{-- Technology filter: the chosen category sits in the center, the matching
       projects orbit around it (main.js shows, hides and places the tiles) --}}
  <section class="orbit-section" aria-labelledby="orbit-heading">
    <h2 id="orbit-heading" class="visually-hidden">Projects by technology</h2>

    <div class="orbit">
      <div class="orbit-ring" aria-hidden="true"></div>

      <div class="orbit-center">
        <label class="orbit-label" for="tech-filter">Technology</label>
        <select class="orbit-select" id="tech-filter">
          <option value="all">All</option>
            @foreach ($categories as $category)
              <option value="{{ $category }}">{{ $category }}</option>
            @endforeach
        </select>
        <p class="orbit-count" aria-live="polite">{{ count($projects) }} projects</p>
      </div>

      <ul class="orbit-projects">
          @foreach ($projects as $project)
            {{-- --angle: place on the circle, evenly spread, starting at the top --}}
            <li class="orbit-item" data-categories="{{ $categoriesOf($project)->toJson() }}"
              style="--angle: {{ (360 / count($projects)) * $loop->index - 90 }}deg">
              <a class="orbit-tile" href="#project-{{ $project['id'] }}">
                <div class="orbit-tile-media">
                  <img src="/assets/img/projects/{{ $project['cover'] }}" alt="">
                </div>
                <span class="orbit-tile-date">{{ $project['date'] }}</span>
                <span class="orbit-tile-title">{{ $project['title'] }}</span>
                <span class="orbit-tile-type">{{ $project['type'] }}</span>
                <span class="orbit-tile-more">View details <span class="orbit-tile-arrow" aria-hidden="true">→</span></span>
              </a>
            </li>
          @endforeach
        </ul>
    </div>
  </section>

  {{-- Details of each project: <template> is invisible and its images are not
       downloaded. main.js copies the clicked one into the pop-up below. --}}
  @foreach ($projects as $project)
    <template id="project-details-{{ $project['id'] }}">
      <x-project-details :project="$project" />
    </template>
  @endforeach

  <!-- Project pop-up: filled by main.js with the clicked project -->
  <dialog class="project-dialog" aria-labelledby="dialog-title">
    <button class="dialog-close" type="button" aria-label="Close the project details">
      <span aria-hidden="true">×</span>
    </button>
    <div class="dialog-body"></div>
  </dialog>
</x-layout>
