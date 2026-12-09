## Copilot Instructions for AkrutiWeb - Rohit

Purpose: give AI coding agents immediate, actionable context to be productive in this repository.

- **Project type:** Static marketing website built with vanilla HTML/CSS/JS and small PHP mail endpoints. No frontend build system or package manager.
- **Deploy target:** Any PHP-capable web host (or local `php -S localhost:8000` for quick testing).

Big picture
- Frontend: HTML pages at project root (e.g., `index.html`, `nri-corner.html`, `about.html`) + `assets/css/style.css` and `assets/css/responsive.css` for styling.
- Behavior: `assets/js/script.js` implements the interactive UI (menus, tabs, accordions). Inspect it before changing UI behavior.
- Server-side: form handlers live in `forms/`: `contact.php`, `career.php`, `channel-partner.php`, `nri-enquiry.php`, `nri-home-fest.php`, `redevelopment.php`, `brochure-request.php` (brochure popup) and `brochure-download.php` (serves the PDF).
- Shared PHP lives in `includes/` (`form-helpers.php`, `brochures.php`); it has a deny-all `.htaccess` and is only loaded with `require`.
- Brochure PDFs live in `brochures/` (deny-all `.htaccess`); only `forms/brochure-download.php` sends them.
- Career openings are managed by HR at `/hr/` (login, `includes/hr-auth.php` + `includes/hr-config.php`) and stored in `data/jobs.json`
  (no database; `data/` is deny-all and must not be overwritten on deploy). `forms/jobs.php` gives the public list; `assets/js/career.js` renders it.
- Assets: images under `assets/images/`: `brand/`, `icons/`, `common/`, `backgrounds/`, `social/` (og:image), `about/`, `home/`, `nri/`, `services/` (+ `logos/`, `value-added/`), `projects/` (+ `abt/`, `antaaya/`, `antaaya-villas/`, `logos/`).
- `_unused/` (local only, never upload) holds files no code references, kept for review.

Key files to inspect for most tasks
- `nri-corner.html` — complex page with multiple tabbed sections, two form flows (enquire + home-fest) that post to PHP endpoints. Example: forms post to `forms/nri-enquiry.php` and `forms/nri-home-fest.php`.
- `assets/js/script.js` — controls menu toggle, tabs, accordion expand/collapse and probably phone input wiring; change it carefully and test in-browser.
- `assets/css/style.css` and `assets/css/responsive.css` — global styling; responsive behavior is implemented here.
- `forms/*.php` files — mail/submit endpoints; they are server-side connectors and must be validated when changing form fields or names.

Project-specific conventions & gotchas
- No build step. Edits to HTML/CSS/JS are reflected immediately in a browser. Use a local PHP server to test form submissions.
- Paths: in HTML pages they are relative to the site root (`assets/images/...`, `forms/contact.php`); in CSS `url()` they are relative to the CSS file (`../images/backgrounds/...`). `404.html` keeps `<base href="/">` so its relative paths still work when Apache serves it at a deep missing URL.
- File names: lowercase-kebab-case, no spaces (the server is case-sensitive).
- Forms expect specific `name` attributes and hidden inputs (e.g., `full_mobile`) — changing names requires updating the corresponding PHP handler.
- There are duplicate `id` values in some pages (for example, `full_mobile` appears more than once). Avoid relying on global `getElementById` calls without ensuring uniqueness.
- External libraries are loaded via CDN (Bootstrap 5.0.0-alpha1, intl-tel-input). Check network and integrity attributes when replacing or upgrading CDNs.
- Inline scripts/styles exist in some pages (small header style block in `nri-corner.html`). Prefer small, targeted edits to avoid breaking visual layout.

Integration points
- Email endpoints: all contact forms post to PHP mail handlers. Validate email addresses and required fields client-side and server-side.
- Phone input: `intl-tel-input` is included; ensure the page-level wiring populates the hidden `full_mobile` before submit.
- Third-party: social links in footer reference external profiles; these are static links.

Developer workflow
- Quick preview: open `index.html` (or target HTML) in browser to preview static changes.
- Test form handlers locally: run `php -S localhost:8000` from repository root and submit forms to verify PHP mail endpoints (or test on a PHP host).
- Debugging UI: use browser DevTools. For JS issues, check `assets/js/script.js` and the console for errors.

When editing
- If you rename a form field, update the corresponding PHP file in `forms/` that reads `$_POST['...']`.
- Keep IDs unique across the page; prefer suffixes (e.g., `full_mobile_enq`, `full_mobile_fest`).
- If upgrading libraries (Bootstrap, intl-tel-input), test responsive behavior and phone input formatting across pages.

Examples
- To fix the enquire form phone submission: inspect `nri-corner.html` form (name `mobile`, hidden `full_mobile`) and `forms/nri-enquiry.php` to confirm which POST key is used. Ensure `assets/js/script.js` populates the correct hidden field before submit.
- To change menu behavior: edit `assets/js/script.js` (menu-toggle logic) and test both header and sticky-header (`menuToggle` and `menuTogglesticky`).

Minimal assumptions for PRs
- Keep changes small and focused. Document why UI/behavior changes are needed in PR description and reference pages affected (e.g., `nri-corner.html`).
- Run a quick manual test for the page(s) touched and include screenshots or repro steps if the change affects layout or form submissions.

If anything here is unclear or you want the guidance expanded (examples of `*.php` request handling, or a checklist for form-to-PHP changes), tell me which area to expand.
