{{-- Contact page --}}
<x-layout title="Contact – Clement Demetz" description="How to get in touch with Clement Demetz.">
  <section class="page-intro">
    <p class="eyebrow"><span aria-hidden="true"></span>Contact</p>
    <h1>Let’s start a <span>conversation.</span></h1>
    <p class="lead">I am looking for an internship in an international environment, and I am always happy to meet
      people with ideas.</p>
    <span class="page-number" aria-hidden="true">/ 06</span>
  </section>

  <section class="section contact-grid">
    <div class="contact-aside reveal">
      <p class="eyebrow"><span aria-hidden="true"></span>Get in touch</p>
      <h2 class="section-title">Have an opportunity <span>in mind?</span></h2>
      <p>Tell me about your team, your product or the problem you are working on. I will get back to you as soon as I
        can.</p>
      <a class="text-link" href="mailto:{{ config('site.email') }}">{{ config('site.email') }} <span aria-hidden="true">→</span></a>

      <div class="social-row">
        <a class="social-link" href="{{ config('site.github') }}" target="_blank" rel="noopener">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path
              d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3.28-.36 6.72-1.61 6.72-7.25A5.65 5.65 0 0 0 19.22 3.3 5.3 5.3 0 0 0 19.08.4S17.9 0 15 1.9a13.4 13.4 0 0 0-7 0C5.1 0 3.92.4 3.92.4a5.3 5.3 0 0 0-.14 2.9 5.65 5.65 0 0 0-1.5 3.95c0 5.63 3.44 6.88 6.72 7.25A4.8 4.8 0 0 0 8 18v4" />
          </svg>
          GitHub
        </a>
        <a class="social-link" href="{{ config('site.linkedin') }}" target="_blank"
          rel="noopener">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z" />
            <path d="M2 9h4v12H2z" />
            <path d="M4 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4z" />
          </svg>
          LinkedIn
        </a>
      </div>
    </div>

    <div class="contact-form-wrap reveal">
      <!-- Message shown after sending (filled by main.js) -->
      <div class="form-status" role="status" aria-live="polite" hidden></div>

      <!-- The form is sent to Web3Forms, a free service that forwards the message to my mailbox
           (no mail server or password to manage on the website) -->
      <form class="panel contact-form" action="https://api.web3forms.com/submit" method="post">
        <!-- Public key that tells Web3Forms which mailbox receives the messages -->
        <input type="hidden" name="access_key" value="2e703c78-513d-4d8f-a82d-68e0e6fd01b9">
        <input type="hidden" name="subject" value="New message from the portfolio">
        <input type="hidden" name="from_name" value="Portfolio contact form">
        <div class="field-row">
          <div class="field">
            <label for="contact-name">Your name</label>
            <input id="contact-name" name="name" type="text" required maxlength="100" autocomplete="name"
              placeholder="Jane Smith">
          </div>
          <div class="field">
            <label for="contact-email">Email address</label>
            <input id="contact-email" name="email" type="email" required maxlength="254" autocomplete="email"
              placeholder="jane@company.com">
          </div>
        </div>

        <div class="field">
          <label for="contact-message">Your message</label>
          <textarea id="contact-message" name="message" rows="6" required minlength="10" maxlength="3000"
            placeholder="Tell me a little about your project or opportunity..."></textarea>
        </div>

        <!-- Anti-spam trap: hidden from people, but robots tick it. Web3Forms rejects the message if it is ticked -->
        <div class="form-trap" aria-hidden="true">
          <label for="contact-botcheck">Leave this box unticked</label>
          <input id="contact-botcheck" name="botcheck" type="checkbox" tabindex="-1">
        </div>

        <div class="field-checkbox">
          <input id="contact-consent" name="consent" type="checkbox" value="yes" required>
          <label for="contact-consent">I agree that my name, email address and message are sent to me by email
            through the Web3Forms service and are used only to answer me.</label>
        </div>

        <button class="button button-primary" type="submit">Send message <span aria-hidden="true">→</span></button>
      </form>
    </div>
  </section>

  <section class="section">
    <div class="reveal">
      <p class="eyebrow"><span aria-hidden="true"></span>References</p>
      <h2 class="section-title">People who can <span>vouch for me.</span></h2>
    </div>

    <ul class="card-grid card-grid-2">
      <li class="panel reference-card reveal">
        <span class="reference-avatar" aria-hidden="true">VC</span>
        <div>
          <h3>Vincent Couturier</h3>
          <p>Lecturer and researcher, Université Savoie Mont Blanc</p>
          <p class="reference-place">IUT Annecy, France</p>
        </div>
        <a class="icon-link" href="mailto:vincent.couturier@univ-smb.fr" aria-label="Email Vincent Couturier">
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="m3 7 9 6 9-6" />
          </svg>
        </a>
      </li>
      <li class="panel reference-card reveal">
        <span class="reference-avatar" aria-hidden="true">LD</span>
        <div>
          <h3>Luc Damas</h3>
          <p>Associate Professor, Université Savoie Mont Blanc</p>
          <p class="reference-place">IUT Annecy, France</p>
        </div>
        <a class="icon-link" href="mailto:luc.damas@univ-smb.fr" aria-label="Email Luc Damas">
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="m3 7 9 6 9-6" />
          </svg>
        </a>
      </li>
    </ul>
  </section>
</x-layout>
