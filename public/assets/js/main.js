// Tells the CSS that JavaScript works (used by the "reveal" animations:
// without JavaScript, nothing is hidden)
document.documentElement.classList.add("js");

// Show the glass header once the page is scrolled
const header = document.querySelector("header");

const updateHeader = () => {
  header.classList.toggle("scrolled", window.scrollY > 0);
};

window.addEventListener("scroll", updateHeader);
updateHeader(); // also check on page load (e.g. after a refresh mid-page)


// ---------------------------------------------------------------
// MOBILE MENU (small screens): the button opens and closes the links
// ---------------------------------------------------------------
const menuButton = document.querySelector(".menu-button");

const setMenu = (open) => {
  header.classList.toggle("nav-open", open);
  menuButton.setAttribute("aria-expanded", open); // tells screen readers if it is open
  menuButton.setAttribute("aria-label", open ? "Close the menu" : "Open the menu");
};

if (menuButton) {
  menuButton.addEventListener("click", () => {
    setMenu(!header.classList.contains("nav-open"));
  });

  // The Escape key closes the menu and gives the focus back to the button
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && header.classList.contains("nav-open")) {
      setMenu(false);
      menuButton.focus();
    }
  });

  // A tap outside the header closes the menu too
  document.addEventListener("click", (event) => {
    if (!header.contains(event.target)) setMenu(false);
  });
}


// ---------------------------------------------------------------
// PRELOADING: the page is displayed at once, then everything else is
// downloaded in the background, before the visitor needs it.
// ---------------------------------------------------------------
// Page loaded: download the "lazy" images now, so the cards and the
// photos of the carousel are ready before the visitor reaches them
window.addEventListener("load", () => {
  document.querySelectorAll("img[loading='lazy']").forEach((image) => {
    image.loading = "eager";
  });
});


// ---------------------------------------------------------------
// REVEAL ON SCROLL: elements with the class "reveal" fade in when
// they enter the screen. IntersectionObserver warns us when an
// element becomes visible, without checking on every scroll.
// ---------------------------------------------------------------
const revealItems = document.querySelectorAll(".reveal");

if ("IntersectionObserver" in window) {
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("is-visible");
        revealObserver.unobserve(entry.target); // only once
      }
    });
  }, { threshold: 0.12 }); // 12% of the element visible

  revealItems.forEach((item) => revealObserver.observe(item));
} else {
  revealItems.forEach((item) => item.classList.add("is-visible")); // old browsers
}


// ---------------------------------------------------------------
// CONTACT FORM
// The form is sent to Web3Forms in the background (fetch), so the
// visitor stays on the page and sees the result above the form.
// Without JavaScript, the form still works: the browser opens the
// Web3Forms confirmation page instead.
// ---------------------------------------------------------------
const contactForm = document.querySelector(".contact-form");
const formStatus = document.querySelector(".form-status");

const FORM_MESSAGES = {
  sending: { text: "Sending your message...", type: "is-success" },
  sent: { text: "Thank you! Your message has been sent. I will get back to you soon.", type: "is-success" },
  error: { text: "Sorry, the message could not be sent. Please email me directly.", type: "is-error" },
};

function showFormStatus(status) {
  const message = FORM_MESSAGES[status];
  formStatus.textContent = message.text; // textContent: never interpreted as HTML
  formStatus.classList.remove("is-success", "is-error");
  formStatus.classList.add(message.type);
  formStatus.hidden = false;
}

if (contactForm && formStatus) {
  contactForm.addEventListener("submit", async (event) => {
    event.preventDefault(); // stay on the page
    const button = contactForm.querySelector("button[type='submit']");
    button.disabled = true; // no double sending
    showFormStatus("sending");

    try {
      const response = await fetch(contactForm.action, {
        method: "POST",
        headers: { Accept: "application/json" },
        body: new FormData(contactForm),
      });
      const result = await response.json();

      if (result.success) {
        showFormStatus("sent");
        contactForm.reset();
      } else {
        showFormStatus("error");
      }
    } catch {
      showFormStatus("error"); // no internet connection or service down
    }

    button.disabled = false;
  });
}

// ---------------------------------------------------------------
// ARROWS OF THE PROJECT CARDS (home page only)
// The row of cards is a native horizontal scroll (see the CSS): the
// arrows only scroll it by one card, for visitors who use a mouse.
// ---------------------------------------------------------------
const grid = document.querySelector(".projects-preview-grid");

if (grid) {
  const previousCards = document.querySelector(".cards-previous");
  const nextCards = document.querySelector(".cards-next");

  const scrollCards = (direction) => {
    const [first, second] = grid.children;
    const step = second.offsetLeft - first.offsetLeft; // one card + one gap
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    grid.scrollBy({ left: direction * step, behavior: reduceMotion ? "auto" : "smooth" });
  };

  // An arrow is disabled when there is nothing left on its side
  const updateArrows = () => {
    const end = grid.scrollWidth - grid.clientWidth;
    previousCards.disabled = grid.scrollLeft <= 1;
    nextCards.disabled = grid.scrollLeft >= end - 1;
  };

  previousCards.addEventListener("click", () => scrollCards(-1));
  nextCards.addEventListener("click", () => scrollCards(1));
  grid.addEventListener("scroll", updateArrows, { passive: true });
  window.addEventListener("resize", updateArrows);
  updateArrows();
}


// ---------------------------------------------------------------
// WORK PAGE: TECHNOLOGY FILTER IN ORBIT
// The chosen category sits in the center (drop-down list) and the
// matching projects orbit around it. The tiles are written by Laravel
// and the slow rotation is a CSS animation; JS only decides which
// projects are shown and where.
// ---------------------------------------------------------------
const techFilter = document.querySelector("#tech-filter");
const orbitItems = [...document.querySelectorAll(".orbit-item")];
const orbitCount = document.querySelector(".orbit-count");

if (techFilter) {
  // Show the projects of the chosen category, evenly spread on the circle
  const updateOrbit = () => {
    const choice = techFilter.value;
    const visibleItems = orbitItems.filter((item) =>
      choice === "all" || JSON.parse(item.dataset.categories).includes(choice)
    );

    // hide everything, then show and place the matching projects
    orbitItems.forEach((item) => item.classList.add("is-hidden"));

    visibleItems.forEach((item, index) => {
      // e.g. 4 projects → 0°, 90°, 180°, 270° (minus 90° to start at the top)
      const angle = (360 / visibleItems.length) * index - 90;
      item.style.setProperty("--angle", angle + "deg");
      item.classList.remove("is-hidden");
    });

    const total = visibleItems.length;
    orbitCount.textContent = total + (total > 1 ? " projects" : " project");
  };

  techFilter.addEventListener("change", updateOrbit);
  updateOrbit(); // the browser may remember the last choice after a refresh
}


// ---------------------------------------------------------------
// WORK PAGE: PROJECT POP-UP
// Native <dialog> element: showModal() darkens the page, keeps the
// keyboard inside the pop-up and closes it with the Escape key.
// A link to "#project-3" (home cards, orbit tiles) opens project 3.
// ---------------------------------------------------------------
const dialog = document.querySelector(".project-dialog");
const dialogBody = document.querySelector(".dialog-body");
const dialogClose = document.querySelector(".dialog-close");

// Image carousel at the top of the pop-up.
// All the images sit side by side in a "track"; showing image n means
// sliding the track n widths to the left. With one image, no buttons.
const setupCarousel = (carousel) => {
  const track = carousel.querySelector(".carousel-track");
  const slides = [...carousel.querySelectorAll(".carousel-slide")];
  const dots = [...carousel.querySelectorAll(".carousel-dot")];
  const caption = carousel.querySelector(".carousel-caption");
  const counter = carousel.querySelector(".carousel-counter");
  const fullSize = carousel.querySelector(".carousel-full-size");
  let current = 0;

  const showImage = (index) => {
    // loop: after the last image comes the first one, and the other way
    current = (index + slides.length) % slides.length;
    track.style.transform = `translateX(-${current * 100}%)`;

    // hidden images are skipped by screen readers
    slides.forEach((slide, i) => slide.setAttribute("aria-hidden", i !== current));
    dots.forEach((dot, i) => dot.setAttribute("aria-current", i === current));

    caption.textContent = slides[current].dataset.caption;
    counter.textContent = slides.length > 1 ? current + 1 + " / " + slides.length : "";
    fullSize.href = slides[current].querySelector("img").src;
  };

  if (slides.length > 1) {
    carousel.querySelector(".carousel-arrow-previous").addEventListener("click", () => showImage(current - 1));
    carousel.querySelector(".carousel-arrow-next").addEventListener("click", () => showImage(current + 1));
    dots.forEach((dot, index) => dot.addEventListener("click", () => showImage(index)));

    // Left and right arrow keys work while the focus is in the carousel
    carousel.addEventListener("keydown", (event) => {
      if (event.key === "ArrowLeft") showImage(current - 1);
      if (event.key === "ArrowRight") showImage(current + 1);
    });
  }

  showImage(0);
};

// Read "#project-3" in the address bar and open project 3: its details are
// copied from <template id="project-details-3"> into the pop-up
const openFromHash = () => {
  const id = window.location.hash.replace("#project-", "");
  const details = document.getElementById("project-details-" + id);
  if (!details) return;

  dialogBody.replaceChildren(details.content.cloneNode(true)); // also removes the previous project
  setupCarousel(dialogBody.querySelector(".carousel"));
  dialog.showModal();
  dialogBody.scrollTop = 0; // always start at the top of the pop-up
};

if (dialog) {
  dialogClose.addEventListener("click", () => dialog.close());

  // a click on the dark background (outside the white box) closes the pop-up
  dialog.addEventListener("click", (event) => {
    if (event.target === dialog) dialog.close();
  });

  // once closed (button, Escape or background), remove "#project-3" from
  // the address, so clicking the same tile again opens it again
  dialog.addEventListener("close", () => {
    history.replaceState(null, "", window.location.pathname + window.location.search);
  });

  window.addEventListener("hashchange", openFromHash); // click on a tile
  openFromHash(); // arrival from a home page card (/work#project-3)
}


// ---------------------------------------------------------------
// INTERESTS PAGE: PHOTO CAROUSEL (coverflow, infinite loop)
// The strip of photos is a real horizontal scroll (CSS scroll snap):
// swiping works natively on phones. This script:
//  - copies all the photos once before and once after the real ones,
//    so the last photo is already visible on the left of the first one;
//  - when the scroll stops on a copy, jumps without animation to the
//    real photo that looks exactly the same: the loop never ends;
//  - marks the photo in the center (.is-active), updates the counter
//    "06/15" and the progress bar, and adds arrows, keys and clicks.
// ---------------------------------------------------------------
const coverflow = document.querySelector(".coverflow");

if (coverflow) {
  const track = coverflow.querySelector(".coverflow-track");
  const realSlides = [...track.querySelectorAll(".coverflow-slide")];
  const total = realSlides.length;
  const previousButton = coverflow.querySelector(".coverflow-previous");
  const nextButton = coverflow.querySelector(".coverflow-next");
  const progress = coverflow.querySelector(".coverflow-progress");
  const status = coverflow.querySelector(".coverflow-status");
  const counter = document.querySelector(".gallery-current");
  const counterTotal = document.querySelector(".gallery-total");
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // 1. Copies: [copies of 1..15] [real 1..15] [copies of 1..15]
  const makeCopy = (slide) => {
    const copy = slide.cloneNode(true);
    copy.classList.add("is-copy");
    copy.setAttribute("aria-hidden", "true"); // screen readers only read the real photos
    return copy;
  };
  realSlides.forEach((slide) => track.append(makeCopy(slide))); // copies after
  [...realSlides].reverse().forEach((slide) => track.prepend(makeCopy(slide))); // copies before
  const slides = [...track.querySelectorAll(".coverflow-slide")]; // 3 × total

  let activeIndex = -1; // position in "slides" (0 to 3 × total − 1)
  const twoDigits = (number) => String(number).padStart(2, "0"); // 6 → "06"

  // Horizontal position that puts a photo in the center of the strip
  const centerOf = (slide) => slide.offsetLeft + slide.offsetWidth / 2 - track.clientWidth / 2;

  // Measured once (and after a resize), not on every scroll: reading sizes is slow
  let firstCenter = 0; // scroll position of the first photo
  let step = 1;        // distance between two photos
  const measure = () => {
    firstCenter = centerOf(slides[0]);
    step = slides[1].offsetLeft - slides[0].offsetLeft;
  };

  // The photo whose center is the closest to the center of the strip
  const findCenteredSlide = () => {
    const index = Math.round((track.scrollLeft - firstCenter) / step);
    return Math.max(0, Math.min(index, slides.length - 1));
  };

  // Mark the active photo and update everything that depends on it
  const setActive = (index) => {
    if (index === activeIndex) return; // nothing changed
    activeIndex = index;
    const realIndex = index % total; // the same number for a photo and its copies

    slides.forEach((slide, i) => {
      slide.classList.toggle("is-active", i === index);
      slide.classList.toggle("is-before", i < index); // left of the center
      slide.classList.toggle("is-after", i > index); // right of the center
    });

    counter.textContent = twoDigits(realIndex + 1);
    progress.firstElementChild.style.transform = `translateX(${realIndex * 100}%)`;
    const caption = slides[index].querySelector("figcaption").textContent;
    status.textContent = `Photo ${realIndex + 1} of ${total}: ${caption}`;
  };

  // Scroll the strip so that a photo stops in the center. targetIndex remembers
  // where we are going: 3 quick clicks on an arrow move by 3 photos.
  let targetIndex = total;
  const goTo = (index, smooth = true) => {
    targetIndex = Math.max(0, Math.min(index, slides.length - 1));
    track.scrollTo({
      left: centerOf(slides[targetIndex]),
      behavior: smooth && !reduceMotion ? "smooth" : "auto",
    });
  };

  // 2. When the scroll stops on a copy: jump to the real photo, without animation.
  //    The jump is exactly one set of photos wide, so nothing moves on screen.
  const loopBack = () => {
    let jump = 0;
    if (activeIndex < total) jump = total; // on a copy before → real photo
    else if (activeIndex >= total * 2) jump = -total; // on a copy after → real photo
    targetIndex = activeIndex + jump;
    if (jump === 0) return;

    coverflow.classList.add("no-transition"); // the scale effect must not play during the jump
    track.scrollLeft += jump * step;
    setActive(activeIndex + jump);
    void coverflow.offsetWidth; // apply the styles now, before transitions come back
    coverflow.classList.remove("no-transition");
  };

  // While scrolling: find the centered photo. When the scroll stops: loop back.
  // "scrollend" waits until the finger has left the screen; browsers that do
  // not know it use a timer (no scroll for 150 ms = the scroll has stopped).
  const hasScrollEnd = "onscrollend" in window;
  let stopTimer;
  track.addEventListener("scroll", () => {
    setActive(findCenteredSlide());
    if (hasScrollEnd) return;
    clearTimeout(stopTimer);
    stopTimer = setTimeout(loopBack, 150);
  }, { passive: true });
  if (hasScrollEnd) track.addEventListener("scrollend", loopBack);

  previousButton.addEventListener("click", () => goTo(targetIndex - 1));
  nextButton.addEventListener("click", () => goTo(targetIndex + 1));

  // Click on a side photo (real or copy): bring it to the center
  slides.forEach((slide, index) => {
    slide.addEventListener("click", () => {
      if (index !== activeIndex) goTo(index);
    });
  });

  // Keyboard: left and right arrows when the strip has the focus
  track.addEventListener("keydown", (event) => {
    if (event.key === "ArrowRight" || event.key === "ArrowLeft") {
      event.preventDefault(); // otherwise the browser scrolls by a few pixels only
      goTo(targetIndex + (event.key === "ArrowRight" ? 1 : -1));
    }
  });

  // Start: show the controls, then center the first REAL photo (index = total)
  counterTotal.textContent = "/" + twoDigits(total);
  progress.style.setProperty("--total", total);
  previousButton.hidden = false;
  nextButton.hidden = false;
  coverflow.classList.add("is-ready", "no-transition");
  measure();
  track.scrollLeft = centerOf(slides[total]);
  setActive(total);
  void coverflow.offsetWidth;
  coverflow.classList.remove("no-transition");

  // A new screen size changes the widths: center the active photo again
  window.addEventListener("resize", () => {
    measure();
    goTo(activeIndex, false);
  });
}
