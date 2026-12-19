{{-- Home page --}}
<x-layout title="Clement Demetz – Computer Science Student & Developer" description="Portfolio of Clement Demetz, computer science student and developer.">
  <section class="hero">
    <p class="eyebrow"><span aria-hidden="true"></span>Computer science student</p>
    <h1>Building thoughtful <span class="strong-hero">digital products.</span></h1>
    <p class="intro">I’m Clement, a developer and aspiring Product Owner turning complex problems into clear, useful
      experiences.</p>
    <div class="hero-actions">
      <a class="button button-primary" href="{{ route('work', absolute: false) }}">See my work <span aria-hidden="true">→</span></a>
      <!-- CV: first displayed in the browser (new tab), then downloadable -->
      <a class="button button-secondary" href="{{ config('site.cv') }}" target="_blank"
        rel="noopener">View my CV <span aria-hidden="true">↗</span></a>
    </div>
    <div class="scroll-hint" aria-hidden="true">
      <p class="scroll-hint-text">Scroll to explore</p>
      <span class="scroll-hint-line"></span>
    </div>
  </section>

  {{-- Project cards: a row that scrolls sideways (finger, trackpad, keyboard).
       main.js makes the two arrows work. --}}
  <section class="projects-preview">
    <div class="projects-preview-content">
      <div>
        <p class="eyebrow"><span aria-hidden="true"></span>Selected work</p>
        <h2 class="section-title">Projects with <span>purpose.</span></h2>
      </div>
      <div class="projects-preview-actions">
        <a class="text-link" href="{{ route('work', absolute: false) }}">View all projects <span aria-hidden="true">→</span></a>
        <div class="cards-arrows">
          <button class="cards-arrow cards-previous" type="button" aria-label="Previous projects">
            <span aria-hidden="true">←</span>
          </button>
          <button class="cards-arrow cards-next" type="button" aria-label="Next projects">
            <span aria-hidden="true">→</span>
          </button>
        </div>
      </div>
    </div>
    <div class="projects-preview-grid">
        @foreach (config('projects.list') as $project)
          <x-project-card :project="$project" />
        @endforeach

        {{-- Last item of the row: link to all the projects --}}
        <a class="projects-view-all" href="{{ route('work', absolute: false) }}">
          <span class="projects-view-all-icon" aria-hidden="true">→</span>
          <span class="projects-view-all-text">View all my projects</span>
        </a>
      </div>
  </section>

  <!-- Every technology and tool I use (from my CV and my projects) -->
  <section class="section skills-preview reveal">
    <p class="eyebrow"><span aria-hidden="true"></span>What I work with</p>
    <h2 class="section-title">Tools for turning ideas into <span>reality.</span></h2>

    <div class="skill-groups">
      <div class="skill-group">
        <h3 class="skill-group-title">Development</h3>
        <ul class="skill-cloud">
          <li class="is-featured">C# / .NET</li>
          <li class="is-featured">JavaScript</li>
          <li>HTML</li>
          <li>CSS</li>
          <li>PHP</li>
          <li>Laravel</li>
          <li>WPF</li>
          <li>Python</li>
          <li>C++</li>
        </ul>
      </div>
      <div class="skill-group">
        <h3 class="skill-group-title">Data</h3>
        <ul class="skill-cloud">
          <li class="is-featured">PostgreSQL</li>
          <li>SQL</li>
          <li>Power BI</li>
          <li>GDPR</li>
        </ul>
      </div>
      <div class="skill-group">
        <h3 class="skill-group-title">Design &amp; modeling</h3>
        <ul class="skill-cloud">
          <li class="is-featured">UML</li>
          <li>Merise</li>
          <li>Figma</li>
          <li>PowerAMC</li>
          <li>Visual Paradigm</li>
          <li>Canva</li>
        </ul>
      </div>
      <div class="skill-group">
        <h3 class="skill-group-title">Tools &amp; environments</h3>
        <ul class="skill-cloud">
          <li>MS Project</li>
          <li>Miro</li>
          <li>Visual Studio Code</li>
          <li>WordPress</li>
          <li>VirtualBox</li>
          <li>SSH</li>
          <li>Windows</li>
          <li>Linux</li>
        </ul>
      </div>
    </div>

    <a class="text-link" href="{{ route('about', absolute: false) }}">More about my skills <span aria-hidden="true">→</span></a>
  </section>
</x-layout>
