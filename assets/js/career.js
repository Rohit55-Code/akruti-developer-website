/* Career page (career.html)
   - loads the openings HR manages in the HR panel (/hr/) from forms/jobs.php
   - fills the job list and the "Position" list of the application form, in HR's order
   - "Apply Now": picks that job in the form and glides smoothly down to the form */
(function () {
  "use strict";

  const grid = document.getElementById("jobGrid");
  const tpl = document.getElementById("jobCardTpl");
  const emptyEl = document.getElementById("jobEmpty");
  const head = document.querySelector(".job-head");
  const select = document.getElementById("cr-designation");
  const formBox = document.getElementById("Hiring");
  if (!grid || !tpl) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)");
  const GENERAL = "General application";

  /* ---------------- smooth scroll to the form ---------------- */

  const easeInOutCubic = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
  const stopEvents = ["wheel", "touchstart", "keydown"];
  let frame = 0;

  function stopGlide() {
    if (frame) cancelAnimationFrame(frame);
    frame = 0;
    stopEvents.forEach((ev) => window.removeEventListener(ev, stopGlide));
  }

  // where the form should sit: just below the sticky header
  function formTarget() {
    const sticky = document.querySelector(".sticky-navbar");
    const offset = (sticky ? sticky.offsetHeight : 0) + 24;
    return formBox.getBoundingClientRect().top + window.pageYOffset - offset;
  }

  function glideTo(getTarget, done) {
    stopGlide();
    const startY = window.pageYOffset;
    const target = () => {
      const maxY = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
      return Math.min(Math.max(0, getTarget()), maxY);
    };
    const distance = Math.abs(target() - startY);

    if (reduceMotion.matches || distance < 4) {
      window.scrollTo(0, target());
      if (done) done();
      return;
    }

    // longer trips take a little longer, but never feel slow
    const duration = Math.min(1200, Math.max(500, 380 + distance * 0.35));
    let t0 = 0;
    // the visitor scrolls / taps / presses a key: hand control back right away
    stopEvents.forEach((ev) => window.addEventListener(ev, stopGlide, { passive: true }));

    const step = (now) => {
      if (!t0) t0 = now;
      const p = Math.min(1, (now - t0) / duration);
      // target is read every frame, so the glide still lands right if something above changes size
      window.scrollTo(0, startY + (target() - startY) * easeInOutCubic(p));
      if (p < 1) {
        frame = requestAnimationFrame(step);
      } else {
        stopGlide();
        if (done) done();
      }
    };
    frame = requestAnimationFrame(step);
  }

  // after arriving: soft highlight on the chosen position, cursor in the first empty field (desktop only,
  // so phones don't pop up the keyboard)
  function arrive() {
    const group = select && select.closest(".form-group");
    if (group) {
      group.classList.remove("is-picked");
      void group.offsetWidth;                                  // restart the highlight
      group.classList.add("is-picked");
    }
    if (finePointer.matches) {
      const first = Array.from(formBox.querySelectorAll("input.form-input, textarea.form-input"))
        .find((f) => f.type !== "file" && !f.value);
      if (first) first.focus({ preventScroll: true });
    }
  }

  function pick(role) {
    if (!select || !role) return;
    const opt = Array.from(select.options).find((o) => o.value === role);
    if (!opt) return;
    select.value = opt.value;
    select.dispatchEvent(new Event("change", { bubbles: true }));
  }

  grid.addEventListener("click", (e) => {
    const btn = e.target.closest(".apply-btn");
    if (!btn || !formBox) return;
    if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;   // new tab etc.: browser default
    e.preventDefault();
    pick(btn.dataset.role);
    glideTo(formTarget, arrive);
  });

  /* ---------------- job list ---------------- */

  function fillSelect(titles) {
    if (!select) return;
    while (select.options.length > 1) select.remove(1);      // keep "Choose a position"
    titles.forEach((t) => select.add(new Option(t, t)));
  }

  function animateCards() {
    if (!("IntersectionObserver" in window) || reduceMotion.matches) return;
    const cards = grid.querySelectorAll(".job-card");
    grid.classList.add("animate");
    const io = new IntersectionObserver((entries) => {
      if (!entries[0].isIntersecting) return;
      cards.forEach((card, i) => setTimeout(() => card.classList.add("visible"), i * 90));
      io.disconnect();
    }, { threshold: 0.15 });
    io.observe(grid);
  }

  // if the visitor is already below the list (e.g. opened career#Hiring), keep the form where it is
  function keepFormInPlace(change) {
    const anchored = formBox && grid.getBoundingClientRect().bottom < 80;
    const before = anchored ? formBox.getBoundingClientRect().top : 0;
    change();
    if (anchored) {
      const shift = formBox.getBoundingClientRect().top - before;
      if (Math.abs(shift) > 1) window.scrollBy(0, shift);
    }
  }

  function showJobs(jobs) {
    keepFormInPlace(() => {
      const frag = document.createDocumentFragment();
      jobs.forEach((job) => {
        const card = tpl.content.firstElementChild.cloneNode(true);
        card.querySelector(".job-title").textContent = job.title;
        card.querySelector('[data-field="location"]').textContent = job.location || "";
        card.querySelector('[data-field="experience"]').textContent = job.experience || "";
        const btn = card.querySelector(".apply-btn");
        btn.dataset.role = job.title;
        btn.setAttribute("aria-label", "Apply now for " + job.title);
        frag.appendChild(card);
      });
      grid.textContent = "";
      grid.appendChild(frag);
      grid.removeAttribute("aria-busy");
    });
    fillSelect(jobs.map((j) => j.title));
    animateCards();
  }

  function showMessage(text) {
    keepFormInPlace(() => {
      grid.textContent = "";
      grid.hidden = true;
      grid.removeAttribute("aria-busy");
      if (head) head.hidden = true;
      if (emptyEl) {
        emptyEl.textContent = text;
        emptyEl.hidden = false;
      }
    });
    fillSelect([GENERAL]);
  }

  function load() {
    const ctrl = "AbortController" in window ? new AbortController() : null;
    const timer = ctrl ? setTimeout(() => ctrl.abort(), 10000) : 0;

    fetch("forms/jobs.php", {
      headers: { Accept: "application/json" },
      cache: "no-cache",
      credentials: "same-origin",
      signal: ctrl ? ctrl.signal : undefined
    })
      .then((res) => { if (!res.ok) throw new Error("HTTP " + res.status); return res.json(); })
      .then((data) => {
        if (!data || !Array.isArray(data.jobs)) throw new Error("bad answer");
        const jobs = data.jobs.filter((j) => j && typeof j.title === "string" && j.title);
        if (jobs.length) {
          showJobs(jobs);
        } else {
          showMessage("There are no open positions right now. You can still send us your resume with the form below, and we will contact you when a suitable role opens.");
        }
      })
      .catch(() => {
        showMessage("We couldn't load the open positions just now. Please refresh the page, or send us your resume with the form below.");
      })
      .finally(() => clearTimeout(timer));
  }

  load();
})();
