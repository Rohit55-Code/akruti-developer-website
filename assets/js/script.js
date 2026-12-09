// IntersectionObserver fix: a section taller than the screen never reaches the threshold,
// so also show it once it covers half the screen (landscape phones). Keep this at the top.
(function () {
  var Native = window.IntersectionObserver;
  if (!Native || Native.patched || typeof WeakSet !== "function") return;
  function FitObserver(callback, options) {
    var self = this;
    var opts = options || {};
    var list = [].concat(opts.threshold == null ? 0 : opts.threshold);
    var need = Math.max.apply(null, list.concat(0));
    var shown = new WeakSet();
    var inner = new Native(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) shown.add(e.target); else shown.delete(e.target); });
      callback.call(self, entries, self);
    }, opts);
    var fill = null;
    if (need > 0) {
      var steps = [];
      for (var i = 0; i <= 20; i++) steps.push(i / 20);
      fill = new Native(function (entries) {
        var late = entries.filter(function (e) {
          if (!e.isIntersecting || shown.has(e.target)) return false;
          var vh = (e.rootBounds && e.rootBounds.height) || window.innerHeight;
          return e.boundingClientRect.height * need > vh * 0.9 && e.intersectionRect.height >= vh * 0.5;
        });
        if (!late.length) return;
        callback.call(self, late.map(function (e) {
          shown.add(e.target);
          return { target: e.target, isIntersecting: true, intersectionRatio: Math.max(e.intersectionRatio, need),
            intersectionRect: e.intersectionRect, boundingClientRect: e.boundingClientRect, rootBounds: e.rootBounds, time: e.time };
        }), self);
      }, { root: opts.root || null, rootMargin: opts.rootMargin || "0px", threshold: steps });
    }
    this.root = inner.root; this.rootMargin = inner.rootMargin; this.thresholds = inner.thresholds;
    this.observe = function (t) { inner.observe(t); if (fill) fill.observe(t); };
    this.unobserve = function (t) { inner.unobserve(t); if (fill) fill.unobserve(t); shown.delete(t); };
    this.disconnect = function () { inner.disconnect(); if (fill) fill.disconnect(); };
    this.takeRecords = function () { return inner.takeRecords(); };
  }
  FitObserver.patched = true;
  window.IntersectionObserver = FitObserver;
})();

// Disclaimer popup - show once per browser session, on whichever page the visitor lands first.
// The text lives here only (edit it here); it is added to every page that has the site header.
const DISCLAIMER_HTML = `
  <div class="disclaimer-popup" id="disclaimerPopup" role="dialog" aria-modal="true" aria-labelledby="disclaimerTitle">
    <div class="disclaimer-content">
      <h2 id="disclaimerTitle"><strong>Disclaimer</strong></h2>
      <p>
        The information provided on this website is for general informational purposes only
        and is not intended to serve as professional engineering, architectural, or legal advice.
        While we strive to ensure the accuracy and reliability of the content, drawings, project details,
        specifications, and images displayed, Akruti makes no representations or warranties of any kind,
        express or implied, about completeness, accuracy, suitability, or availability.
      </p>
      <p>
        Any reliance you place on such information is strictly at your own risk.
        Under no circumstances shall the company be liable for any loss or damage arising from the use of this website.
      </p>
      <p>
        Links to external websites, if provided, are for convenience only.
        We do not endorse or take responsibility for the content or reliability of any linked sites.
      </p>
      <p>
        The images are only indicative of Property furniture arrangement, furniture and accessories
        will not be provided by the developer.
        All plans are subject to accommodate the changes as per sanction authority.
        The images / plans / drawings may vary/differ due to construction contingencies and site conditions.
      </p>
      <p>
        By using this website, you agree to this Disclaimer and all applicable terms and conditions.
      </p>
      <div class="diclam-btn">
        <button type="button" id="agreeBtn">Yes, I agree</button>
      </div>
    </div>
  </div>`;

window.addEventListener("DOMContentLoaded", function () {

  // Pages without the site header (the index.html splash) don't get the disclaimer.
  if (!document.getElementById("disclaimerPopup") && document.querySelector("header.navbar")) {
    document.body.insertAdjacentHTML("afterbegin", DISCLAIMER_HTML);
  }

  const popup = document.getElementById("disclaimerPopup");
  const agreeBtn = document.getElementById("agreeBtn");

  if (!popup || !agreeBtn) return;

  let agreed = null;
  try { agreed = sessionStorage.getItem("disclaimerAccepted"); } catch (e) { /* storage blocked */ }

  const lockWebsite = () => {
    popup.classList.add("active");
    document.body.classList.add("disclaimer-active");
  };

  const unlockWebsite = () => {
    popup.classList.remove("active");
    document.body.classList.remove("disclaimer-active");

    // Force reflow to restart animations cleanly
    void document.body.offsetWidth;
  };

  if (!agreed) {
    lockWebsite();
  }

  agreeBtn.addEventListener("click", function () {
    try { sessionStorage.setItem("disclaimerAccepted", "true"); } catch (e) { /* storage blocked */ }
    unlockWebsite();
  });

});


// Contact Form Validation
function validateForm() {
  const name = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const message = document.getElementById('message').value.trim();

  if (!name || !email || !message) {
    alert("Please fill in all fields.");
    return false;
  }

  alert("Thank you for reaching out! We'll get back to you soon.");
  return true;
}

//navbar
//navbar scroll
const topNav = document.querySelector(".navbar");
const stickyNav = document.querySelector(".sticky-navbar");

// Scroll behavior (pages without the header, like the splash, are skipped)
if (topNav && stickyNav) {
  let navTicking = false;
  window.addEventListener("scroll", () => {
    if (navTicking) return;
    navTicking = true;
    requestAnimationFrame(() => {
      navTicking = false;
      const scrolledDown = window.pageYOffset >= 50;
      // at the top: only the first navbar; scrolled down: only the sticky navbar
      topNav.classList.toggle("hide-top", scrolledDown);
      stickyNav.classList.toggle("show-sticky", scrolledDown);
    });

    // Auto close mobile menu when the page scrolls
    if (typeof window.closeAllMenus === "function") window.closeAllMenus();
  }, { passive: true });
}

/* Make a non-button element (div) work like a button for keyboard users: Tab to it, Enter/Space to click. */
function makeKeyboardClickable(el, label) {
  if (!el || el.tagName === "BUTTON" || el.tagName === "A") return;
  el.setAttribute("role", "button");
  if (!el.hasAttribute("tabindex")) el.setAttribute("tabindex", "0");
  if (label && !el.hasAttribute("aria-label")) el.setAttribute("aria-label", label);
  el.addEventListener("keydown", (e) => {
    if (e.key === "Enter" || e.key === " ") {
      e.preventDefault();
      el.click();
    }
  });
}

// ---- MOBILE MENU SETUP ----
document.addEventListener("DOMContentLoaded", function () {
  // Setup mobile menus for both navbars
  function setupMenu(toggleId, menuId) {
    const toggle = document.getElementById(toggleId);
    const menu = document.getElementById(menuId);
    if (!toggle || !menu) return;

    // Keyboard + screen reader support for the hamburger (it is a <div>)
    makeKeyboardClickable(toggle, "Open menu");
    toggle.setAttribute("aria-controls", menuId);
    toggle.setAttribute("aria-expanded", "false");

    // Open/Close when clicking hamburger
    toggle.addEventListener("click", function (e) {
      e.stopPropagation(); // prevent closing immediately
      toggle.classList.toggle("active");
      const open = menu.classList.toggle("open");
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      document.body.classList.toggle("menu-open", open);
      if (open) {
        const first = menu.querySelector("a");
        if (first && e.detail === 0) first.focus();   // opened with the keyboard: move focus into the menu
      }
    });

    // Dropdown inside menu
    menu.querySelectorAll(".dropdown-toggle").forEach((btn) => {
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        const parent = btn.parentElement;

        menu.querySelectorAll(".dropdown.open").forEach((o) => {
          if (o !== parent) o.classList.remove("open");
        });

        parent.classList.toggle("open");
      });
    });

    // Close when clicking any menu link
    menu.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => window.closeAllMenus());
    });
  }

  // Close All Menus Function
  window.closeAllMenus = function () {
    document
      .querySelectorAll("#menuToggle, #menuTogglesticky")
      .forEach((t) => {
        t.classList.remove("active");
        t.setAttribute("aria-expanded", "false");
        t.setAttribute("aria-label", "Open menu");
      });

    document
      .querySelectorAll("#mobileMenu, #mobileMenusticky")
      .forEach((m) => m.classList.remove("open"));

    document.body.classList.remove("menu-open");
  };

  setupMenu("menuToggle", "mobileMenu");
  setupMenu("menuTogglesticky", "mobileMenusticky");

  // Escape closes an open menu
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && document.querySelector(".mobile-menu.open")) window.closeAllMenus();
  });

  // Close menu when clicking outside
  document.addEventListener("click", function (e) {
    const menus = ["mobileMenu", "mobileMenusticky"];
    const toggles = ["menuToggle", "menuTogglesticky"];

    let clickedInside = false;

    menus.forEach((id) => {
      const el = document.getElementById(id);
      if (el && el.contains(e.target)) clickedInside = true;
    });

    toggles.forEach((id) => {
      const el = document.getElementById(id);
      if (el && el.contains(e.target)) clickedInside = true;
    });

    if (!clickedInside) closeAllMenus();
  });
});


// Animating of project section


/* -------------------------
   Page transition (fade)
   ------------------------- */
document.addEventListener('DOMContentLoaded', () => {
  // mark page as loaded for fade-in
  document.body.classList.add('loaded');

  // add loaded class to .page-fade elements
  document.querySelectorAll('.page-fade').forEach(el => el.classList.add('loaded'));

  initRevealObserver();
  initParallax();
  initGalleryDraggable();
  initMagneticCursor();
  // (removed initSmoothNavLinks: it blocked Ctrl/Cmd-click and middle-click "open in new tab")
});

/* -------------------------
   Reveal on scroll (frame-motion style)
   ------------------------- */
function initRevealObserver() {
  const revealEls = document.querySelectorAll('.reveal');
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        // optional: unobserve to avoid retrigger
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  revealEls.forEach(el => obs.observe(el));
}

/* -------------------------
   Parallax simple
   ------------------------- */
function initParallax() {
  const parallaxEls = document.querySelectorAll('[data-parallax-speed]');
  if (!parallaxEls.length) return;                 // no listener on pages without parallax
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => {                  // at most once per frame
      ticking = false;
      const y = window.scrollY;
      parallaxEls.forEach(el => {
        const speed = parseFloat(el.dataset.parallaxSpeed || 0.4);
        el.style.backgroundPosition = `center ${-y * speed}px`;
      });
    });
  }, { passive: true });
}

/* -------------------------
   Horizontal draggable gallery
   ------------------------- */
function initGalleryDraggable() {
  const galleries = document.querySelectorAll('[data-drag="true"]');
  galleries.forEach(gallery => {
    let isDown = false;
    let startX;
    let scrollLeft;

    gallery.addEventListener('mousedown', (e) => {
      isDown = true;
      gallery.classList.add('active');
      startX = e.pageX - gallery.offsetLeft;
      scrollLeft = gallery.scrollLeft;
      gallery.style.cursor = 'grabbing';
    });
    gallery.addEventListener('mouseleave', () => { isDown = false; gallery.style.cursor = 'grab'; });
    gallery.addEventListener('mouseup', () => { isDown = false; gallery.style.cursor = 'grab'; });
    gallery.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - gallery.offsetLeft;
      const walk = (x - startX) * 1.6; // scroll-fast
      gallery.scrollLeft = scrollLeft - walk;
    });

    // touch support
    let startTouchX = 0, startTouchScroll = 0;
    gallery.addEventListener('touchstart', (e) => {
      startTouchX = e.touches[0].pageX; startTouchScroll = gallery.scrollLeft;
    });
    gallery.addEventListener('touchmove', (e) => {
      const x = e.touches[0].pageX;
      const walk = (x - startTouchX) * 1.2;
      gallery.scrollLeft = startTouchScroll - walk;
    });

    // prev / next buttons (siblings)
    const prev = gallery.parentElement.querySelector('.gallery-btn.prev');
    const next = gallery.parentElement.querySelector('.gallery-btn.next');
    if (prev) prev.addEventListener('click', () => { gallery.scrollBy({ left: -gallery.clientWidth * 0.7, behavior: 'smooth' }); });
    if (next) next.addEventListener('click', () => { gallery.scrollBy({ left: gallery.clientWidth * 0.7, behavior: 'smooth' }); });
  });
}

/* -------------------------
   Magnetic cursor effect
   ------------------------- */
function initMagneticCursor() {
  const cursor = document.getElementById('magneticCursor');
  if (!cursor) return;

  let mouseX = 0, mouseY = 0, posX = 0, posY = 0;
  const ease = 0.18;

  // update cursor pos
  document.addEventListener('mousemove', (e) => {
    mouseX = e.clientX; mouseY = e.clientY;
    cursor.style.opacity = 1;
  });

  function animate() {
    posX += (mouseX - posX) * ease;
    posY += (mouseY - posY) * ease;
    cursor.style.transform = `translate(${posX}px, ${posY}px) translate(-50%,-50%)`;
    requestAnimationFrame(animate);
  }
  animate();

  // enlarge cursor on hover of interactive elements
  const interactive = 'a, .btn-primary, .btn-ghost, .gallery-item, .magnetic';
  document.querySelectorAll(interactive).forEach(el => {
    el.addEventListener('mouseenter', () => {
      cursor.style.transform += ' scale(1.9)';
      cursor.style.width = '42px'; cursor.style.height = '42px';
      cursor.style.opacity = 0.95;
    });
    el.addEventListener('mouseleave', () => {
      cursor.style.width = '22px'; cursor.style.height = '22px';
      // small delay to allow easing back to normal
      setTimeout(() => { cursor.style.transform = cursor.style.transform.replace(' scale(1.9)', ''); }, 120);
    });
  });

  // magnetic elements: slightly pull elements toward cursor on hover
  const magnets = document.querySelectorAll('.magnetic');
  magnets.forEach(item => {
    item.addEventListener('mousemove', (e) => {
      const rect = item.getBoundingClientRect();
      const force = parseFloat(item.dataset.force || 0.04);
      const relX = (e.clientX - rect.left) / rect.width - 0.5;
      const relY = (e.clientY - rect.top) / rect.height - 0.5;
      const tx = -relX * rect.width * force;
      const ty = -relY * rect.height * force;
      item.style.transform = `translate(${tx}px, ${ty}px)`;
    });
    item.addEventListener('mouseleave', () => { item.style.transform = 'translate(0,0)'; });
  });
}




// fixed width for counters so the text next to them does not move
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".count[data-target]").forEach(el => {
    const finalText = String(el.getAttribute("data-target")) + (el.dataset.suffix || (+el.getAttribute("data-target") >= 1000 && el.closest(".stats-section") ? "+" : ""));
    el.style.minWidth = "calc(" + finalText.length + "ch + " + (finalText.length * 0.08).toFixed(2) + "em)";
  });
});

// project counts (only the numbers inside .stats-section; the home "Who we are" counts have their own script)
document.addEventListener("DOMContentLoaded", () => {
  const statsSection = document.querySelector(".stats-section");
  if (!statsSection) return;                       // pages without the stats block
  const counters = statsSection.querySelectorAll(".count");
  let animated = false;

  // Every number counts up over the same time (default 1.2 s; override per number with data-duration="ms")
  const animateCounters = () => {
    counters.forEach(counter => {
      const target = +counter.getAttribute("data-target") || 0;
      const duration = +counter.getAttribute("data-duration") || 1200;
      const suffix = counter.dataset.suffix != null ? counter.dataset.suffix : (target >= 1000 ? "+" : "");
      const start = performance.now();

      const step = (now) => {
        const progress = Math.min(1, (now - start) / duration);
        counter.innerText = progress < 1 ? Math.floor(target * progress) : target + suffix;
        if (progress < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    });
  };

  // no count animation when reduced motion is on
  if (!("IntersectionObserver" in window) || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  counters.forEach(c => { c.textContent = "0"; });
  const observer = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting && !animated) {
      animateCounters();
      animated = true;
      observer.disconnect();
    }
  });

  observer.observe(statsSection);
});



/* =====================================================================
   FORMS — one shared AJAX submit for every form on the site
   - locks the button while sending (no double submits)
   - checks file type / size before uploading (data-max-file-mb, data-max-total-mb, accept)
   - shows the server's message (all PHP handlers answer JSON: {status, code, msg})
   ===================================================================== */

const FORM_FALLBACK_ERROR = "Something went wrong. Please try again or call us on +91 8007-44-9944.";

function checkFileInputs(form) {
  const inputs = form.querySelectorAll('input[type="file"]');
  for (const input of inputs) {
    const files = Array.from(input.files || []);
    if (!files.length) continue;

    const allowed = (input.getAttribute("accept") || "")
      .split(",").map(s => s.trim().toLowerCase()).filter(s => s.startsWith("."));
    const maxFile = parseFloat(input.dataset.maxFileMb || "0") * 1024 * 1024;
    const maxTotal = parseFloat(input.dataset.maxTotalMb || "0") * 1024 * 1024;
    let total = 0;

    for (const f of files) {
      const ext = "." + (f.name.split(".").pop() || "").toLowerCase();
      if (allowed.length && !allowed.includes(ext)) {
        alert(`"${f.name}" is not allowed. Allowed file types: ${allowed.join(", ").toUpperCase()}.`);
        return false;
      }
      if (maxFile && f.size > maxFile) {
        alert(`"${f.name}" is larger than ${input.dataset.maxFileMb} MB. Please choose a smaller file.`);
        return false;
      }
      total += f.size;
    }
    if (maxTotal && total > maxTotal) {
      alert(`All files together must be ${input.dataset.maxTotalMb} MB or smaller.`);
      return false;
    }
  }
  return true;
}

function wireAjaxForm(form, opts = {}) {
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    if (form.dataset.sending === "1") return;               // already sending: ignore extra clicks
    if (!checkFileInputs(form)) return;
    if (opts.beforeSubmit && opts.beforeSubmit(form) === false) return;

    const btn = form.querySelector('button[type="submit"], button:not([type])');
    const label = btn ? btn.textContent : "";
    form.dataset.sending = "1";
    if (btn) { btn.disabled = true; btn.textContent = "Sending…"; }

    fetch(form.getAttribute("action"), {
      method: "POST",
      body: new FormData(form),
      headers: { "Accept": "application/json" },
      credentials: "same-origin"
    })
      .then(res => res.json().catch(() => ({ status: "error", msg: "" })))
      .then(data => {
        if (data.status === "success") {
          form.reset();
          if (opts.onSuccess) opts.onSuccess(data, form);
          alert(data.msg || "Thank you! Your details have been submitted successfully.");
        } else {
          alert(data.msg || FORM_FALLBACK_ERROR);
        }
      })
      .catch(() => alert("Network error — please check your connection and try again."))
      .finally(() => {
        delete form.dataset.sending;
        if (btn) { btn.disabled = false; btn.textContent = label; }
      });
  });
}

/* NRI forms: intl-tel-input. The hidden full_mobile gets the number WITH the country code. */
function setupIntlPhone(inputId, hiddenId) {
  const input = document.getElementById(inputId);
  const hidden = document.getElementById(hiddenId);
  if (!input || !window.intlTelInput) return null;

  const iti = window.intlTelInput(input, {
    initialCountry: "in",
    separateDialCode: true,
    nationalMode: false,
    preferredCountries: ["in", "us", "ae", "gb", "ca"],
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
  });

  const fullNumber = () => {
    const viaUtils = iti.getNumber();                        // needs utils.js
    if (viaUtils) return viaUtils;
    const digits = input.value.replace(/[^\d]/g, "");
    const dial = (iti.getSelectedCountryData() || {}).dialCode;
    return digits && dial ? `+${dial}${digits.replace(/^0+/, "")}` : input.value.trim();
  };
  const sync = () => { if (hidden) hidden.value = fullNumber(); };

  input.addEventListener("input", sync);
  input.addEventListener("blur", sync);
  input.addEventListener("countrychange", sync);

  // padding for the flag box (measure again, it is 0 when the form is in a hidden tab)
  const flagBox = input.parentNode && input.parentNode.querySelector(".iti__flag-container");
  const fixPadding = () => { if (flagBox && flagBox.offsetWidth) input.style.paddingLeft = (flagBox.offsetWidth + 8) + "px"; };
  if (flagBox && "ResizeObserver" in window) new ResizeObserver(fixPadding).observe(flagBox);
  input.addEventListener("countrychange", fixPadding);
  fixPadding();

  return {
    // called right before submit: fill the hidden field and validate the number
    prepare() {
      sync();
      const valid = iti.isValidNumber();                     // null when utils.js isn't loaded
      if (valid === false) {
        alert("Please enter a valid mobile number for the selected country.");
        input.focus();
        return false;
      }
      return true;
    }
  };
}

/* Brochure popup on abt.html / antaaya.html / antaaya-villas.html */
function initBrochurePopup() {
  const popup = document.getElementById("brochurePopup");
  const openBtn = document.getElementById("openPopupBrochure");
  const form = document.getElementById("popupForm");
  if (!popup || !openBtn || !form) return;

  const closeBtn = document.getElementById("popupClose");
  let lastFocus = null;
  const isOpen = () => popup.style.display === "flex";
  const focusables = () => Array.from(popup.querySelectorAll(
    'button, input:not([type="hidden"]):not(.hp-field), select, textarea'));

  const open = (e) => {
    if (e) e.preventDefault();
    lastFocus = document.activeElement;
    popup.style.display = "flex";
    const first = focusables().find(el => el !== closeBtn);
    if (first) first.focus();
  };
  const close = () => {
    popup.style.display = "none";
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  };

  openBtn.addEventListener("click", open);
  document.querySelectorAll("[data-open-brochure]").forEach(b => b.addEventListener("click", open));
  openBtn.addEventListener("keydown", (e) => { if (e.key === " ") open(e); });
  if (closeBtn) closeBtn.addEventListener("click", close);
  popup.addEventListener("click", (e) => { if (e.target === popup) close(); });

  document.addEventListener("keydown", (e) => {
    if (!isOpen()) return;
    if (e.key === "Escape") { close(); return; }
    if (e.key === "Tab") {                                   // keep Tab inside the popup
      const items = focusables();
      const first = items[0], last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  // forms/brochure-download.php sends visitors here (…#openPopupBrochure) when they open a brochure link without the form
  if (location.hash === "#openPopupBrochure" || location.hash === "#brochure") open();

  wireAjaxForm(form, {
    onSuccess(data) {
      close();
      if (data.download) window.location.href = data.download;   // forms/brochure-download.php serves the PDF
    }
  });
}

document.addEventListener("DOMContentLoaded", function () {
  // Contact page
  wireAjaxForm(document.getElementById("contactForm"), {
    onSuccess() {
      const cat = document.getElementById("category");
      if (cat) cat.dispatchEvent(new Event("change"));        // reset the dependent Project list
    }
  });

  // Career, Channel Partner, Redevelopment (file uploads)
  wireAjaxForm(document.getElementById("careerForm"));
  wireAjaxForm(document.getElementById("partnerForm"));
  wireAjaxForm(document.getElementById("redevelopmentform"));

  // NRI Corner: Enquire Now + Home Fest (phone numbers with country code)
  const enquiryPhone = setupIntlPhone("mobile", "full_mobile");
  const festPhone = setupIntlPhone("fest_mobile", "fest_full_mobile");
  wireAjaxForm(document.getElementById("nriform"), {
    beforeSubmit: () => (enquiryPhone ? enquiryPhone.prepare() : true)
  });
  wireAjaxForm(document.getElementById("nri-fest-register"), {
    beforeSubmit: () => (festPhone ? festPhone.prepare() : true)
  });

  // Brochure popups
  initBrochurePopup();
});

// (removed the ".dropdown .dropbtn" block: no page has a .dropbtn, so it crashed on every page)

// NRI Corner tabs
const tabs = document.querySelectorAll(".tab");
const contents = document.querySelectorAll(".content-box");

tabs.forEach(tab => {
  makeKeyboardClickable(tab);
  tab.addEventListener("click", () => {
    const target = document.getElementById(tab.dataset.target);
    if (!target) return;
    tabs.forEach(t => { t.classList.remove("active"); t.setAttribute("aria-selected", "false"); });
    contents.forEach(c => c.classList.remove("active"));

    tab.classList.add("active");
    tab.setAttribute("aria-selected", "true");
    target.classList.add("active");
  });
});


// loan for NRI script
document.addEventListener("DOMContentLoaded", function () {
  const loanHeaders = document.querySelectorAll(".loan-header");

  loanHeaders.forEach(header => {
    makeKeyboardClickable(header);
    header.addEventListener("click", () => {
      const item = header.parentElement;
      const isActive = item.classList.contains("active");

      // close all
      document.querySelectorAll(".loan-item").forEach(i => i.classList.remove("active"));

      // open clicked if it was not active
      if (!isActive) {
        item.classList.add("active");
      }
    });
  });
});

// faq NRI script
document.addEventListener("DOMContentLoaded", function () {
  const faqHeaders = document.querySelectorAll(".faq-header");

  faqHeaders.forEach(header => {
    makeKeyboardClickable(header);
    header.addEventListener("click", () => {
      const item = header.parentElement;
      const isActive = item.classList.contains("active");

      // close all
      document.querySelectorAll(".faq-item").forEach(i => i.classList.remove("active"));

      // open clicked if it was not active
      if (!isActive) {
        item.classList.add("active");
      }
    });
  });
});

// (NRI phone inputs, Career / NRI / Home Fest submit handlers: see FORMS section above)

// Floating buttons (call / whatsapp)
document.addEventListener("DOMContentLoaded", function () {
  const floatBox = document.getElementById("floatingButtons");
  if (!floatBox) return;
  const btn = floatBox.querySelector(".float-toggle");
  const menu = document.getElementById("floatMenu");
  const setOpen = (open) => {
    floatBox.classList.toggle("open", open);
    btn.setAttribute("aria-expanded", String(open));
    btn.setAttribute("aria-label", open ? "Close contact options" : "Contact options");
    menu.hidden = !open;
  };
  btn.addEventListener("click", (e) => { e.stopPropagation(); setOpen(!floatBox.classList.contains("open")); });
  document.addEventListener("click", (e) => { if (!floatBox.contains(e.target)) setOpen(false); });
  document.addEventListener("keydown", (e) => { if (e.key === "Escape" && floatBox.classList.contains("open")) { setOpen(false); btn.focus(); } });

  // hide near the footer
  const footer = document.querySelector(".footer");
  if (footer && "IntersectionObserver" in window) {
    new IntersectionObserver((entries) => {
      const atFooter = entries[0].isIntersecting;
      floatBox.classList.toggle("hide", atFooter);
      if (atFooter) setOpen(false);
    }, { rootMargin: "0px 0px -120px 0px" }).observe(footer);
  }
});

// hide floating buttons while typing in a form (mobile)
document.addEventListener("focusin", (e) => {
  if (e.target.matches && e.target.matches("input, select, textarea")) document.body.classList.add("typing");
});
document.addEventListener("focusout", () => document.body.classList.remove("typing"));

/* Project gallery lightbox (antaaya.html). Turn it on for a page by adding data-lightbox="on" to #gallery;
   ABT and Antaaya Villas keep it off while those projects are "Launching Soon". */
document.addEventListener("DOMContentLoaded", function () {
  const gallery = document.getElementById("gallery");
  const lightbox = document.getElementById("lightbox");
  const lightboxImg = document.getElementById("lightboxImg");
  if (!gallery || !lightbox || !lightboxImg || gallery.dataset.lightbox !== "on") return;

  const cards = Array.from(gallery.querySelectorAll(".card")).filter(c => c.querySelector("img"));
  if (!cards.length) return;
  let current = 0;

  const show = (i) => {
    current = (i + cards.length) % cards.length;
    const img = cards[current].querySelector("img");
    lightboxImg.src = img.currentSrc || img.src;
    lightboxImg.alt = img.alt || "Project photo";
  };
  const open = (i) => { show(i); lightbox.classList.add("open"); };
  const close = () => lightbox.classList.remove("open");

  cards.forEach((card, i) => {
    makeKeyboardClickable(card, "Open photo");
    card.addEventListener("click", () => open(i));
  });
  const btn = (id) => document.getElementById(id);
  if (btn("closeBtn")) btn("closeBtn").addEventListener("click", close);
  if (btn("prevBtn")) btn("prevBtn").addEventListener("click", () => show(current - 1));
  if (btn("nextBtn")) btn("nextBtn").addEventListener("click", () => show(current + 1));
  lightbox.addEventListener("click", (e) => { if (e.target === lightbox) close(); });
  document.addEventListener("keydown", (e) => {
    if (!lightbox.classList.contains("open")) return;
    if (e.key === "Escape") close();
    if (e.key === "ArrowLeft") show(current - 1);
    if (e.key === "ArrowRight") show(current + 1);
  });
});





// heading line follows the heading text-align (center / left)
(function () {
  const sync = () => document.querySelectorAll(".section-heading").forEach(t => {
    const a = getComputedStyle(t).textAlign;
    t.classList.toggle("centered", a === "center" || a === "-webkit-center");
  });
  document.addEventListener("DOMContentLoaded", sync);
  let timer;
  window.addEventListener("resize", () => { clearTimeout(timer); timer = setTimeout(sync, 150); }, { passive: true });
})();

// career: job list, "Apply Now" (selects the job + smooth scroll to the form) -> assets/js/career.js
