/* HR panel - career openings manager (hr/index.php). Talks to hr/api.php. */
(function () {
  "use strict";

  const $ = (sel, root = document) => root.querySelector(sel);
  const token = ($('meta[name="csrf-token"]') || {}).content || "";

  // Show / hide password (login page)
  document.querySelectorAll(".pw-toggle").forEach((btn) => {
    const input = document.getElementById(btn.dataset.for);
    if (!input) return;
    btn.addEventListener("click", () => {
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.textContent = show ? "Hide" : "Show";
      btn.setAttribute("aria-pressed", show ? "true" : "false");
      btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
      input.focus();
    });
    btn.setAttribute("aria-label", "Show password");
  });

  const list = $("#jobList");
  if (!list) return;                                   // login page

  const listCols = $("#listCols");
  const emptyMsg = $("#emptyMsg");
  const countEl = $("#jobCount");
  const form = $("#jobForm");
  const formCard = $("#formCard");
  const formTitle = $("#formTitle");
  const saveBtn = $("#saveBtn");
  const cancelBtn = $("#cancelEdit");
  const toastEl = $("#toast");

  let jobs = [];
  try { jobs = JSON.parse($("#initialJobs").textContent) || []; } catch (e) { jobs = []; }
  let busy = false;
  let editingId = "";

  /* ---------------- helpers ---------------- */

  function el(tag, cls, text) {
    const n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined) n.textContent = text;
    return n;
  }

  let toastTimer;
  function toast(msg, isError) {
    if (!msg) return;
    toastEl.textContent = msg;
    toastEl.classList.toggle("toast-error", !!isError);
    toastEl.hidden = false;
    requestAnimationFrame(() => toastEl.classList.add("show"));
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toastEl.classList.remove("show");
      setTimeout(() => { toastEl.hidden = true; }, 250);
    }, isError ? 5000 : 2600);
  }

  function setBusy(on, btn, label) {
    busy = on;
    document.body.classList.toggle("is-busy", on);
    if (btn) {
      if (on) { btn.dataset.label = btn.textContent; btn.textContent = label || "Saving…"; btn.disabled = true; }
      else { btn.textContent = btn.dataset.label || btn.textContent; btn.disabled = false; }
    }
  }

  async function api(action, data) {
    let res = null;
    let body;
    try {
      res = await fetch("api.php", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-Token": token },
        body: JSON.stringify(Object.assign({ action }, data || {}))
      });
      body = await res.json();
    } catch (e) {
      body = { status: "error", msg: "Network problem. Please check your internet connection and try again." };
    }
    if (res && (res.status === 401 || (body && body.code === "csrf"))) {
      toast(body.msg || "Please log in again.", true);
      setTimeout(() => location.reload(), 1600);
    }
    if (body && Array.isArray(body.jobs)) {
      jobs = body.jobs;
      render();
    }
    return body || { status: "error", msg: "Something went wrong." };
  }

  const ids = () => Array.from(list.children).map((li) => li.dataset.id);
  const findJob = (id) => jobs.find((j) => j.id === id);

  /* ---------------- list ---------------- */

  function actionBtn(act, text, label, extraCls, disabled) {
    const b = el("button", "row-btn" + (extraCls ? " " + extraCls : ""), text);
    b.type = "button";
    b.dataset.act = act;
    if (label) { b.setAttribute("aria-label", label); b.title = label; }
    if (disabled) b.disabled = true;
    return b;
  }

  function row(job) {
    const li = el("li", "job-row" + (job.visible ? "" : " is-hidden") + (job.id === editingId ? " is-editing" : ""));
    li.dataset.id = job.id;

    const grip = el("button", "grip", "⠿");
    grip.type = "button";
    grip.setAttribute("aria-label", "Move " + job.title + " (drag, or use the arrow keys)");
    grip.title = "Drag to change the order";

    const title = el("p", "row-title", job.title);

    // location + experience: own columns on laptops, one line under the title on phones / tablets
    const meta = el("div", "row-meta");
    const loc = el("p", "row-cell row-loc");
    loc.append(icon("pin"), el("span", "", job.location));
    const exp = el("p", "row-cell row-exp");
    exp.append(icon("bag"), el("span", "", job.experience));
    meta.append(loc, exp);

    const badge = el("span", "badge " + (job.visible ? "badge-live" : "badge-hidden"), job.visible ? "Live" : "Hidden");

    const actions = el("div", "row-actions");
    actions.append(
      actionBtn("edit", "Edit", "Edit " + job.title),
      actionBtn("toggle", job.visible ? "Hide" : "Show", (job.visible ? "Hide " : "Show ") + job.title + (job.visible ? " from the website" : " on the website")),
      actionBtn("delete", "Delete", "Delete " + job.title, "row-danger")
    );

    li.append(grip, title, meta, badge, actions);
    return li;
  }

  // same icons as the job list on the career page
  const ICONS = {
    pin: '<path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
    bag: '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/>'
  };
  function icon(name) {
    const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg.setAttribute("viewBox", "0 0 24 24");
    svg.setAttribute("aria-hidden", "true");
    svg.innerHTML = ICONS[name];
    return svg;
  }

  function render() {
    list.textContent = "";
    jobs.forEach((job) => list.appendChild(row(job)));
    emptyMsg.hidden = jobs.length > 0;
    if (listCols) listCols.hidden = jobs.length === 0;
    const live = jobs.filter((j) => j.visible).length;
    countEl.textContent = jobs.length ? "(" + live + " live" + (jobs.length - live ? ", " + (jobs.length - live) + " hidden" : "") + ")" : "";
  }

  function flashRow(id) {
    const li = list.querySelector('[data-id="' + id + '"]');
    if (!li) return;
    li.classList.remove("is-flash");
    void li.offsetWidth;                                // restart the animation
    li.classList.add("is-flash");
  }

  /* ---------------- order ---------------- */

  async function saveOrder(newIds, focusId, focusAct) {
    // show the new order at once, then save it
    const byId = new Map(jobs.map((j) => [j.id, j]));
    jobs = newIds.map((id) => byId.get(id));
    render();
    if (focusId) {
      const li = list.querySelector('[data-id="' + focusId + '"]');
      const btn = li && (li.querySelector('[data-act="' + focusAct + '"]:not(:disabled)') || li.querySelector(".grip"));
      if (btn) btn.focus();
    }
    setBusy(true);
    const r = await api("reorder", { ids: newIds });
    setBusy(false);
    if (r.status === "success") toast(r.msg);
    else toast(r.msg, true);
  }

  function move(id, step, focusAct) {
    const order = jobs.map((j) => j.id);
    const i = order.indexOf(id);
    const j = i + step;
    if (i < 0 || j < 0 || j >= order.length) return;
    [order[i], order[j]] = [order[j], order[i]];
    saveOrder(order, id, focusAct);
  }

  /* Drag to reorder (mouse + touch): the row follows the pointer, the others slide out of the way. */
  let drag = null;

  function slide(mutate) {
    const rows = Array.from(list.children).filter((r) => !drag || r !== drag.li);
    const before = new Map(rows.map((r) => [r, r.offsetTop]));
    mutate();
    rows.forEach((r) => {
      const dy = before.get(r) - r.offsetTop;
      if (dy && r.animate) r.animate([{ transform: "translateY(" + dy + "px)" }, { transform: "none" }], { duration: 180, easing: "cubic-bezier(.2,.7,.3,1)" });
    });
  }

  list.addEventListener("pointerdown", (e) => {
    const grip = e.target.closest(".grip");
    if (!grip || busy || e.button !== 0 || jobs.length < 2) return;
    e.preventDefault();
    const li = grip.closest(".job-row");
    list.setPointerCapture(e.pointerId);   // on the list: the row itself moves in the DOM, which would drop the capture
    const listTop = list.getBoundingClientRect().top;
    drag = { li, before: ids(), grab: e.clientY - listTop - li.offsetTop };
    li.classList.add("is-dragging");
    list.classList.add("is-sorting");
  });

  list.addEventListener("pointermove", (e) => {
    if (!drag) return;
    const y = e.clientY - list.getBoundingClientRect().top;    // pointer inside the list
    const others = Array.from(list.children).filter((r) => r !== drag.li);
    let next = null;
    for (const r of others) {
      if (y < r.offsetTop + r.offsetHeight / 2) { next = r; break; }
    }
    if (drag.li.nextElementSibling !== next) slide(() => list.insertBefore(drag.li, next));
    drag.li.style.transform = "translateY(" + (y - drag.grab - drag.li.offsetTop) + "px)";

    // scroll the page when dragging near the top / bottom edge
    if (e.clientY < 70) window.scrollBy(0, -12);
    else if (e.clientY > window.innerHeight - 70) window.scrollBy(0, 12);
  });

  function endDrag() {
    if (!drag) return;
    const { li, before } = drag;
    drag = null;
    li.style.transform = "";
    li.classList.remove("is-dragging");
    list.classList.remove("is-sorting");
    const after = ids();
    if (after.join() !== before.join()) saveOrder(after);
  }
  list.addEventListener("pointerup", endDrag);
  list.addEventListener("pointercancel", endDrag);
  list.addEventListener("lostpointercapture", endDrag);

  // keyboard: arrow keys on the drag handle
  list.addEventListener("keydown", (e) => {
    const grip = e.target.closest(".grip");
    if (!grip || busy || (e.key !== "ArrowUp" && e.key !== "ArrowDown")) return;
    e.preventDefault();
    move(grip.closest(".job-row").dataset.id, e.key === "ArrowUp" ? -1 : 1, "grip");
  });

  /* ---------------- row buttons ---------------- */

  list.addEventListener("click", async (e) => {
    const btn = e.target.closest("[data-act]");
    if (!btn || busy) return;
    const id = btn.closest(".job-row").dataset.id;
    const job = findJob(id);
    if (!job) return;

    switch (btn.dataset.act) {
      case "edit": startEdit(job); break;
      case "toggle": {
        setBusy(true);
        const r = await api("toggle", { id, visible: !job.visible });
        setBusy(false);
        toast(r.msg, r.status !== "success");
        flashRow(id);
        const again = list.querySelector('[data-id="' + id + '"] [data-act="toggle"]');
        if (again) again.focus();
        break;
      }
      case "delete": {
        if (!window.confirm('Delete "' + job.title + '"?\n\nIt will be removed from the career page. This cannot be undone.\n(To remove it only for now, use Hide instead.)')) return;
        setBusy(true);
        const r = await api("delete", { id });
        setBusy(false);
        toast(r.msg, r.status !== "success");
        if (r.status === "success" && editingId === id) resetForm();
        break;
      }
    }
  });

  /* ---------------- add / edit form ---------------- */

  function resetForm() {
    form.reset();
    form.elements.id.value = "";
    editingId = "";
    formTitle.textContent = "Add an opening";
    saveBtn.textContent = "Add opening";
    cancelBtn.hidden = true;
    formCard.classList.remove("is-editing");
    list.querySelectorAll(".is-editing").forEach((n) => n.classList.remove("is-editing"));
  }

  function startEdit(job) {
    editingId = job.id;
    form.elements.id.value = job.id;
    form.elements.title.value = job.title;
    form.elements.location.value = job.location;
    form.elements.experience.value = job.experience;
    form.elements.visible.checked = !!job.visible;
    formTitle.textContent = "Edit opening";
    saveBtn.textContent = "Save changes";
    cancelBtn.hidden = false;
    formCard.classList.add("is-editing");
    list.querySelectorAll(".job-row").forEach((n) => n.classList.toggle("is-editing", n.dataset.id === job.id));
    if (formCard.getBoundingClientRect().top < 0) formCard.scrollIntoView({ behavior: "smooth", block: "start" });
    form.elements.title.focus({ preventScroll: true });
  }

  cancelBtn.addEventListener("click", resetForm);

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (busy) return;
    ["title", "location", "experience"].forEach((k) => { form.elements[k].value = form.elements[k].value.trim(); });
    if (!form.reportValidity()) return;

    const wasNew = !editingId;
    const data = {
      id: editingId,
      title: form.elements.title.value,
      location: form.elements.location.value,
      experience: form.elements.experience.value,
      visible: form.elements.visible.checked
    };
    setBusy(true, saveBtn, wasNew ? "Adding…" : "Saving…");
    const r = await api("save", data);
    setBusy(false, saveBtn);
    if (r.status !== "success") { toast(r.msg, true); return; }

    const id = wasNew ? (jobs[0] && jobs[0].id) : data.id;
    resetForm();
    toast(r.msg);
    flashRow(id);
    if (wasNew) form.elements.title.focus();
  });

  /* ---------------- change password ---------------- */

  const pwDialog = $("#pwDialog");
  const pwForm = $("#pwForm");
  const pwError = $("#pwError");

  $("#openPassword").addEventListener("click", () => {
    pwForm.reset();
    pwError.hidden = true;
    if (pwDialog.showModal) pwDialog.showModal(); else pwDialog.setAttribute("open", "");
    pwForm.elements.current.focus();
  });
  pwDialog.querySelector("[data-close]").addEventListener("click", () => pwDialog.close());
  pwDialog.addEventListener("click", (e) => { if (e.target === pwDialog) pwDialog.close(); });

  pwForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    pwError.hidden = true;
    if (!pwForm.reportValidity()) return;
    if (pwForm.elements.new.value !== pwForm.elements.confirm.value) {
      pwError.textContent = "The new passwords do not match.";
      pwError.hidden = false;
      return;
    }
    const btn = pwForm.querySelector('button[type="submit"]');
    setBusy(true, btn, "Saving…");
    const r = await api("password", {
      current: pwForm.elements.current.value,
      new: pwForm.elements.new.value,
      confirm: pwForm.elements.confirm.value
    });
    setBusy(false, btn);
    if (r.status !== "success") {
      pwError.textContent = r.msg;
      pwError.hidden = false;
      return;
    }
    pwDialog.close();
    toast(r.msg);
  });

  render();
})();
