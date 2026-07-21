// Disclaimer popup - show once per browser session
window.addEventListener("DOMContentLoaded", function () {

  const popup = document.getElementById("disclaimerPopup");
  const agreeBtn = document.getElementById("agreeBtn");

  if (!popup || !agreeBtn) return;

  const agreed = sessionStorage.getItem("disclaimerAccepted");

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
    sessionStorage.setItem("disclaimerAccepted", "true");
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

// Scroll behavior
window.addEventListener("scroll", () => {
  let currentScroll = window.pageYOffset;

  // If at the very top of page, show only first navbar
  if (currentScroll < 50) {
    topNav.classList.remove("hide-top");
    stickyNav.classList.remove("show-sticky");
  }
  // If scrolled down, hide first navbar and show sticky navbar
  else {
    topNav.classList.add("hide-top");
    stickyNav.classList.add("show-sticky");
  }

  // Auto close mobile menu when scrolling
  closeAllMenus();
});

// ---- MOBILE MENU SETUP ----
document.addEventListener("DOMContentLoaded", function () {
  // Setup mobile menus for both navbars
  function setupMenu(toggleId, menuId) {
    const toggle = document.getElementById(toggleId);
    const menu = document.getElementById(menuId);
    if (!toggle || !menu) return;

    // Open/Close when clicking hamburger
    toggle.addEventListener("click", function (e) {
      e.stopPropagation(); // prevent closing immediately
      toggle.classList.toggle("active");
      menu.classList.toggle("open");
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
      link.addEventListener("click", () => {
        toggle.classList.remove("active");
        menu.classList.remove("open");
      });
    });
  }

  setupMenu("menuToggle", "mobileMenu");
  setupMenu("menuTogglesticky", "mobileMenusticky");

  // Close All Menus Function
  window.closeAllMenus = function () {
    document
      .querySelectorAll("#menuToggle, #menuTogglesticky")
      .forEach((t) => t.classList.remove("active"));

    document
      .querySelectorAll("#mobileMenu, #mobileMenusticky")
      .forEach((m) => m.classList.remove("open"));
  };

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
  initSmoothNavLinks();
});

/* Smooth internal navigation: fade out then navigate */
function initSmoothNavLinks() {
  document.querySelectorAll('a[href]').forEach(a => {
    const href = a.getAttribute('href') || '';
    // only intercept local page navigation (same origin, not mailto/tel/#)
    if (href.startsWith('http') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('#') || href.endsWith('.pdf')) return;
    a.addEventListener('click', (e) => {
      e.preventDefault();
      const target = a.href;
      window.location = target; // Normal safe navigation
    });
  });
}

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
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    parallaxEls.forEach(el => {
      const speed = parseFloat(el.dataset.parallaxSpeed || 0.4);
      el.style.backgroundPosition = `center ${-y * speed}px`;
    });
  });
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




// project counts
document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll(".count");
  const statsSection = document.querySelector(".stats-section");
  let animated = false;

  const animateCounters = () => {
    counters.forEach(counter => {
      const target = +counter.getAttribute("data-target");
      let count = 0;

      let increment, delay;

      if (target === 1046) {
        // 🎯 Happy Family — NORMAL SMOOTH
        increment = 3.5;   // small smooth steps
        delay = 3;         // fast but smooth interval
      } else {
        // ⭐ Others — VERY SLOW SMOOTH
        increment = 0.3;  // tiny smooth steps
        delay = 15;        // slower interval
      }

      const updateCount = () => {
        count += increment;

        if (count < target) {
          counter.innerText = Math.floor(count);
          setTimeout(updateCount, delay);
        } else {
          counter.innerText = target + (target >= 1000 ? "+" : "");
        }
      };

      updateCount();
    });
  };

  const observer = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting && !animated) {
      animateCounters();
      animated = true;
    }
  });

  observer.observe(statsSection);
});



// contacts animation for mail sending
document.addEventListener("DOMContentLoaded", function () {

  const contactForm = document.getElementById("contactForm");
  const popupMessage = document.getElementById("popupMessage");

  if (!contactForm) return;

  contactForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const submitBtn = contactForm.querySelector("button[type='submit']");
    if (submitBtn) submitBtn.disabled = true;

    const formData = new FormData(contactForm);

    fetch("contactmail.php", {
      method: "POST",
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        if (data.status === "success") {
          alert("Thank you! Your enquiry has been submitted successfully.");
          contactForm.reset();
        }
        else {
          console.error("Mail error:", data.msg);
          alert("Something went wrong. Please try again or contact us directly.");
        }
      })
      .catch(err => {
        console.error("Network error:", err);
        alert("Network error — please try again later.");
      })
      .finally(() => {
        if (submitBtn) submitBtn.disabled = false;
      });
  });

});

// Drowpdown
document.addEventListener("DOMContentLoaded", () => {
  const dropdown = document.querySelector(".dropdown");
  const dropbtn = dropdown.querySelector(".dropbtn");

  dropbtn.addEventListener("click", (e) => {
    e.preventDefault();
    dropdown.classList.toggle("active");
  });

  // Close dropdown when clicking outside
  document.addEventListener("click", (e) => {
    if (!dropdown.contains(e.target)) {
      dropdown.classList.remove("active");
    }
  });
});

// Map

// about page animation

// footer
// Optional animation: smooth fade-in when footer appears
window.addEventListener("scroll", () => {
  const footer = document.querySelector(".footer");
  const footerPos = footer.getBoundingClientRect().top;
  const screenPos = window.innerHeight;
  if (footerPos < screenPos - 100) footer.classList.add("visible");
});

// NRI Corner script
const tabs = document.querySelectorAll(".tab");
const contents = document.querySelectorAll(".content-box");

tabs.forEach(tab => {
  tab.addEventListener("click", () => {
    tabs.forEach(t => t.classList.remove("active"));
    contents.forEach(c => c.classList.remove("active"));

    tab.classList.add("active");
    document.getElementById(tab.dataset.target).classList.add("active");
  });
});


// loan for NRI script
document.addEventListener("DOMContentLoaded", function () {
  const loanHeaders = document.querySelectorAll(".loan-header");

  loanHeaders.forEach(header => {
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

// enquire mobile intl-tel-input for phone number
const phoneInput = document.querySelector("#mobile");
if (phoneInput) {
  const iti = window.intlTelInput(phoneInput, {
    initialCountry: "in",
    separateDialCode: true,
    nationalMode: false,
    preferredCountries: ["in", "us", "ae", "uk", "ca"],
    utilsScript:
      "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
  });

  phoneInput.addEventListener("blur", function () {
    document.getElementById("full_mobile").value = iti.getNumber();
  });
}


// Home Fest mobile intl-tel-input for Registration
const festPhoneInput = document.querySelector("#fest_mobile");
if (festPhoneInput) {
  const festIti = window.intlTelInput(festPhoneInput, {
    initialCountry: "in",
    separateDialCode: true,
    nationalMode: false,
    preferredCountries: ["in", "us", "ae", "uk", "ca"],
    utilsScript:
      "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
  });

  festPhoneInput.addEventListener("blur", function () {
    document.getElementById("fest_full_mobile").value = festIti.getNumber();
  });
}

// Career page maile sending animation 
document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("careerForm");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault(); // stop normal submit

    const formData = new FormData(form); // supports file upload

    fetch(form.action, {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(result => {
        result = result.trim();

        if (result === "success") {
          alert("Your application has been submitted! We will get back to you soon.");
          form.reset();
        }
        else if (result === "required_missing") {
          alert("Please fill all required fields.");
        }
        else if (result === "invalid_file") {
          alert("Invalid file format. Please upload a valid resume.");
        }
        else {
          alert("Something went wrong. Please try again.");
        }
      })
      .catch(() => {
        alert("Network error. Please try again later.");
      });
  });

});


// NRI Form mail sending animation
document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("nriform");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault(); // 🔴 THIS NOW WORKS

    const formData = new FormData(form);

    fetch(form.action, {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(result => {
        result = result.trim();

        if (result === "success") {
          alert("Thank you! Your enquiry has been submitted successfully.");
          form.reset();
          window.location.reload();
        } else if (result === "required_missing") {
          alert("Please fill all required fields.");
        } else if (result === "invalid_email") {
          alert("Please enter a valid email address.");
        } else {
          alert("Something went wrong. Please try again.");
        }
      })
      .catch(() => {
        alert("Network error. Please try again later.");
      });
  });

});



// home fest Register Form mail sending animation
document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("nri-fest-register");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault(); // stop normal submit

    const formData = new FormData(form);

    fetch(form.action, {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(result => {
        result = result.trim();

        if (result === "success") {
          alert("Thank you! Your registration has been submitted successfully.");
          form.reset();
          window.location.reload();
        } else if (result === "required_missing") {
          alert("Please fill all required fields.");
        } else if (result === "invalid_email") {
          alert("Please enter a valid email address.");
        } else {
          alert("Something went wrong. Please try again.");
        }
      })
      .catch(() => {
        alert("Network error. Please try again later.");
      });
  });

});

// slide-in animation for fixed floating buttons
// adds class after page loads so they transition from right
document.addEventListener('DOMContentLoaded', function () {
  const fb = document.querySelector('.floating-buttons');
  if (fb) {
    setTimeout(() => fb.classList.add('slide-in'), 150);
  }
});



window.addEventListener("load", function () {
  document.querySelector(".floating-buttons").classList.add("show");
});



