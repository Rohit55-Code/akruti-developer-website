<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="assets/images/brand/akruti-logo-white.svg">
  <img src="assets/images/brand/akruti-logo.svg" alt="Akruti Developer" height="64">
</picture>

# Akruti Developer — Corporate Website

### The full website of a Pune real-estate developer: 17 responsive pages, 9 secure enquiry forms, a gated brochure download and a login-protected HR panel — no framework, no database.

🔗 **[akrutideveloper.com](https://www.akrutideveloper.com/)** &nbsp;·&nbsp; **Version 2** (Dec 2026)

<br/>

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-.htaccess-D22128?style=for-the-badge&logo=apache&logoColor=white)

![Status](https://img.shields.io/badge/status-live%20in%20production-2EA44F?style=flat-square)
![No database](https://img.shields.io/badge/database-none%20(JSON%20file)-555?style=flat-square)
![No build step](https://img.shields.io/badge/build%20step-none-555?style=flat-square)
![Responsive](https://img.shields.io/badge/tested-17%20pages%20×%2022%20screen%20sizes-0A66C2?style=flat-square)

<br/>

| 📄 **17** pages | ✉️ **9** form handlers | 🔐 **HR panel** for job openings | 🛡️ Honeypot + rate limit on every form | 📱 **22** screen sizes checked | 🧾 **30** documented design updates |
|:---:|:---:|:---:|:---:|:---:|:---:|

<br/>

<img src="assets/screenshots/demo.gif" alt="Website walkthrough" width="900"/>

</div>

> [!NOTE]
> **Public, sanitized copy.** The HR panel's real username and password hash are not in this repository (see [`includes/hr-config.example.php`](includes/hr-config.example.php)), and HR's live data (`data/*.json`) is never committed. The HR screenshots use a demo login on a local test copy.

---

## 📑 Table of Contents

- [What's New in Version 2](#-whats-new-in-version-2)
- [Overview](#-overview)
- [Screenshots](#-screenshots)
- [Features](#-features)
- [HR Panel — Career Openings Without a Database](#-hr-panel--career-openings-without-a-database)
- [Architecture](#-architecture)
- [Security](#-security)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-project-structure)
- [Getting Started](#-getting-started)
- [Deployment Notes](#-deployment-notes)
- [Changelog](#-changelog)
- [Author](#-author)

---

## 🚀 What's New in Version 2

Version 1 was a flat folder of HTML pages and separate PHP mail scripts. Version 2 is a full rebuild of the structure, design and back end:

| Area | Version 1 | Version 2 |
|---|---|---|
| **Structure** | All files in one folder | `assets/`, `forms/`, `includes/`, `hr/`, `data/`, `brochures/` — every path updated, nothing broken |
| **Design** | Page-by-page styles | A shared **design system** (`design-system.css`) applied through a 30-step design audit |
| **Forms** | One mail script per form, duplicated code | **One shared helper** for validation, uploads, honeypot, rate limiting and email; 9 small handlers |
| **Careers** | Openings hard-coded in HTML | **HR panel** — HR adds, edits, hides and reorders openings themselves |
| **Brochures** | Direct PDF links | **Gated download**: short form first, then the PDF is served by PHP from a locked folder |
| **URLs** | `about.html` | Clean URLs (`/about`), `www` + HTTPS redirects, old `.html` links 301-redirect |
| **Responsive** | Desktop-first | Checked on **17 pages × 22 screen sizes**, 320 px phones to 2560 px desktops |
| **SEO** | Basic titles | Meta descriptions, canonical URLs, Open Graph / Twitter cards, `sitemap.xml`, `robots.txt` |
| **Extras** | — | Disclaimer popup, floating WhatsApp / Call button, custom 404 page, project filters, "Sold out" hover chips |

---

## 🏢 Overview

Akruti Developer has been building in Pune since 2004 — residential, commercial and redevelopment projects. The website:

1. **Presents the company** — about, services, value-added businesses (interiors, facility management, office care, lease advisory)
2. **Sells its projects** — ongoing and completed projects with filters, project pages with galleries and gated brochures
3. **Collects leads** — contact, NRI enquiry, NRI Home Fest registration, channel partner, redevelopment and brochure forms
4. **Hires people** — a career page whose openings the **HR team manages themselves** from a private panel

All of it runs on ordinary shared hosting: static HTML, CSS and JavaScript with small PHP endpoints, no database and no build step.

---

## 📸 Screenshots

> Desktop shots at 1920 × 1080, phone shots at 390 × 844. Click a section to expand it.

### Home

<table>
  <tr>
    <td width="50%" align="center"><b>Hero</b><br/><img src="assets/screenshots/home.jpg" alt="Home hero"/></td>
    <td width="50%" align="center"><b>Disclaimer — once per visit</b><br/><img src="assets/screenshots/disclaimer.jpg" alt="Disclaimer popup"/></td>
  </tr>
  <tr>
    <td align="center"><b>About</b><br/><img src="assets/screenshots/home-about.jpg" alt="Home about section"/></td>
    <td align="center"><b>Who we are · Environmental care</b><br/><img src="assets/screenshots/home-environmental-care.jpg" alt="Who we are and environmental care"/></td>
  </tr>
  <tr>
    <td align="center"><b>Featured projects</b><br/><img src="assets/screenshots/home-featured-projects.jpg" alt="Featured projects"/></td>
    <td align="center"><b>Value-added services slider</b><br/><img src="assets/screenshots/home-value-added.jpg" alt="Value added services"/></td>
  </tr>
</table>

<details>
<summary><b>🏗️ Projects — listing, project pages, brochure</b></summary>
<br/>
<table>
  <tr>
    <td width="50%" align="center"><b>All projects with filters</b><br/><img src="assets/screenshots/projects.jpg" alt="Projects page"/></td>
    <td width="50%" align="center"><b>Completed projects — "Sold out" on hover</b><br/><img src="assets/screenshots/projects-completed.jpg" alt="Completed projects"/></td>
  </tr>
  <tr>
    <td align="center"><b>Project hero — glass card</b><br/><img src="assets/screenshots/project-antaaya.jpg" alt="Antaaya project hero"/></td>
    <td align="center"><b>Project overview + facts</b><br/><img src="assets/screenshots/project-overview.jpg" alt="Project overview"/></td>
  </tr>
  <tr>
    <td align="center"><b>Gallery</b><br/><img src="assets/screenshots/project-gallery.jpg" alt="Project gallery"/></td>
    <td align="center"><b>Gated brochure download</b><br/><img src="assets/screenshots/brochure-popup.jpg" alt="Brochure form"/></td>
  </tr>
  <tr>
    <td align="center"><b>ABT</b><br/><img src="assets/screenshots/project-abt.jpg" alt="ABT project"/></td>
    <td align="center"><b>Antaaya Villas</b><br/><img src="assets/screenshots/project-antaaya-villas.jpg" alt="Antaaya Villas project"/></td>
  </tr>
</table>
</details>

<details>
<summary><b>🏢 Company pages — About, Services, Redevelopment, NRI Corner, Channel Partner</b></summary>
<br/>
<table>
  <tr>
    <td width="50%" align="center"><b>About</b><br/><img src="assets/screenshots/about.jpg" alt="About page"/></td>
    <td width="50%" align="center"><b>About — company story</b><br/><img src="assets/screenshots/about-2.jpg" alt="About page story"/></td>
  </tr>
  <tr>
    <td align="center"><b>Our Services</b><br/><img src="assets/screenshots/services.jpg" alt="Our services hero"/></td>
    <td align="center"><b>Explore services — alternating rows</b><br/><img src="assets/screenshots/services-explore.jpg" alt="Explore services"/></td>
  </tr>
  <tr>
    <td align="center"><b>Value-added businesses</b><br/><img src="assets/screenshots/services-value-added.jpg" alt="Value added services list"/></td>
    <td align="center"><b>Redevelopment</b><br/><img src="assets/screenshots/redevelopment.jpg" alt="Redevelopment page"/></td>
  </tr>
  <tr>
    <td align="center"><b>Redevelopment form</b><br/><img src="assets/screenshots/redevelopment-form.jpg" alt="Redevelopment form"/></td>
    <td align="center"><b>NRI Corner</b><br/><img src="assets/screenshots/nri.jpg" alt="NRI Corner"/></td>
  </tr>
  <tr>
    <td align="center"><b>NRI FAQs</b><br/><img src="assets/screenshots/nri-faq.jpg" alt="NRI FAQs"/></td>
    <td align="center"><b>NRI Home Fest registration</b><br/><img src="assets/screenshots/nri-home-fest.jpg" alt="NRI Home Fest"/></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><b>Channel Partner form</b><br/><img src="assets/screenshots/channel-partner-form.jpg" alt="Channel partner form" width="60%"/></td>
  </tr>
</table>
</details>

<details>
<summary><b>💼 Careers & Contact</b></summary>
<br/>
<table>
  <tr>
    <td width="50%" align="center"><b>Career</b><br/><img src="assets/screenshots/career.jpg" alt="Career page"/></td>
    <td width="50%" align="center"><b>Open positions — loaded from the HR panel</b><br/><img src="assets/screenshots/career-openings.jpg" alt="Open positions"/></td>
  </tr>
  <tr>
    <td align="center"><b>"Apply Now" glides to the form and picks the job</b><br/><img src="assets/screenshots/career-apply.jpg" alt="Apply now"/></td>
    <td align="center"><b>Contact</b><br/><img src="assets/screenshots/contact-form.jpg" alt="Contact page"/></td>
  </tr>
  <tr>
    <td align="center"><b>Floating WhatsApp / Call button</b><br/><img src="assets/screenshots/floating-contact.jpg" alt="Floating contact button"/></td>
    <td align="center"><b>Custom 404 page</b><br/><img src="assets/screenshots/not-found.jpg" alt="404 page"/></td>
  </tr>
</table>
</details>

### 🔐 HR Panel

<table>
  <tr>
    <td width="50%" align="center"><b>Sign in</b><br/><img src="assets/screenshots/hr-login.jpg" alt="HR login"/></td>
    <td width="50%" align="center"><b>Manage openings</b><br/><img src="assets/screenshots/hr-panel.jpg" alt="HR panel"/></td>
  </tr>
  <tr>
    <td align="center"><b>Opening added — live on the career page</b><br/><img src="assets/screenshots/hr-saved.jpg" alt="Opening added"/></td>
    <td align="center"><b>Change password</b><br/><img src="assets/screenshots/hr-password.jpg" alt="Change password"/></td>
  </tr>
</table>

### 📱 Mobile

<div align="center">
<img src="assets/screenshots/mobile-home.jpg" width="150" alt="Mobile home"/>
<img src="assets/screenshots/mobile-menu.jpg" width="150" alt="Mobile menu"/>
<img src="assets/screenshots/mobile-project.jpg" width="150" alt="Mobile project"/>
<img src="assets/screenshots/mobile-career.jpg" width="150" alt="Mobile career"/>
<img src="assets/screenshots/mobile-nri.jpg" width="150" alt="Mobile NRI"/>
<img src="assets/screenshots/mobile-hr.jpg" width="150" alt="Mobile HR panel"/>
</div>

---

## ✨ Features

<details open>
<summary><b>🏗️ Projects</b></summary>

- **Projects page** with search and filters — status, type, project, city and locality
- Ongoing projects show **Launched / Launching soon** chips; completed projects show a **"Sold out"** chip on hover (mouse), tap (touch) or focus (keyboard), and screen readers always read it
- **Project pages** (Antaaya, ABT, Antaaya Villas): full-screen hero with a frosted-glass info card, overview beside a facts panel, photo gallery
- **Gated brochure:** a short form unlocks the brochure; the PDF is then sent by `forms/brochure-download.php` from a folder the browser cannot open directly, and old `/xyz.pdf` links are rewritten to the same handler

</details>

<details>
<summary><b>✉️ Enquiry Forms</b></summary>

Nine handlers in `forms/`, all built on one shared helper (`includes/form-helpers.php`):

| Form | Handler |
|---|---|
| Contact | `forms/contact.php` |
| Career application (resume upload) | `forms/career.php` |
| Channel partner (RERA certificate upload) | `forms/channel-partner.php` |
| NRI enquiry | `forms/nri-enquiry.php` |
| NRI Home Fest registration | `forms/nri-home-fest.php` |
| Redevelopment (society documents upload) | `forms/redevelopment.php` |
| Brochure request → download | `forms/brochure-request.php` → `forms/brochure-download.php` |
| Public list of openings (JSON) | `forms/jobs.php` |

Every form gets: server-side validation, a **honeypot** field against bots, a **rate limit** (6 submissions per IP per form in 10 minutes), upload type and size checks, and a clean multipart email (plain text + HTML, with attachments).

</details>

<details>
<summary><b>💼 Careers</b></summary>

- Openings load from `forms/jobs.php` — only those HR marked **"Show on website"**, in HR's order — with loading placeholders and a fallback message
- The **Position** drop-down in the form fills itself from the same list, plus "General application"
- **Apply Now** selects the job, then glides to the form with an eased scroll (it stops if the visitor scrolls), lands under the sticky header, highlights Position and focuses "Your name". Visitors who prefer reduced motion get an instant jump.

</details>

<details>
<summary><b>🎨 Design & Responsiveness</b></summary>

- A shared **design system** stylesheet: one content column (1196 px), consistent spacing, typography and buttons on every page
- **Checked on 17 pages × 22 screen sizes** — phones 320–430 px (upright and sideways), tablets 768–1180 px, laptops 1280–1366 px, desktops up to 2560 px. Results: no text hidden under the header, no horizontal scrolling, no text under 12 px, no stretched images
- Phone menu matches the desktop drop-down; form fields are 16 px so iPhones don't zoom in
- Count-up numbers use equal-width digits, so labels don't jump while counting
- Sections fade in on scroll (skipped for reduced-motion visitors)
- Asset version tag (`?v=…`) on every CSS/JS link, so visitors always get the latest files after an update

</details>

<details>
<summary><b>🧭 Site-wide</b></summary>

- **Disclaimer** popup on the first page of each visit (remembered for the session)
- **Floating contact button** — WhatsApp and Call pills; closes on a second tap, outside tap or Esc; hides over the footer and while typing on phones
- **Custom 404 page** that works at any URL depth
- **Clean URLs** (`/about`, `/career`), `www` and HTTPS redirects, old `.html` links 301-redirect to the clean version
- **SEO:** unique meta descriptions, canonical URLs, Open Graph and Twitter cards on every page, `sitemap.xml`, `robots.txt`

</details>

---

## 🔐 HR Panel — Career Openings Without a Database

The site has no database, but HR needed to publish job openings without asking a developer. The answer is a small private panel at **`/hr/`** that saves to a JSON file.

**What HR can do:** add, edit, hide / show, delete and reorder openings (drag the ⠿ handle or use the arrows), and change their own password. Changes appear on the career page immediately.

```mermaid
flowchart LR
    HR["HR team<br/>/hr/ panel"] -- "login + CSRF token" --> API["hr/api.php"]
    API --> STORE["includes/jobs-store.php"]
    STORE -- "atomic write + backup" --> JSON[("data/jobs.json")]
    JSON --> PUBLIC["forms/jobs.php<br/>visible openings only"]
    PUBLIC -- "fetch" --> CAREER["career.html<br/>+ career.js"]
    VISITOR["Visitor"] --> CAREER
```

**How it's protected**

| Measure | Detail |
|---|---|
| Password storage | Only a hash (`password_hash`), never plain text; HR's changed password lives in `data/hr-password.json` |
| Session | Cookie scoped to `/hr/`, `HttpOnly`, `Secure`, `SameSite=Strict`; new session ID at login |
| Timeouts | Logged out after 30 min idle or 8 h total |
| CSRF | Token on every action |
| Brute force | 5 wrong logins → 15-minute lock |
| Password change | Logs out every other device |
| Exposure | `noindex`, strict Content-Security-Policy; `data/` and `includes/` blocked from the browser |
| Data safety | Every save writes atomically (temp file + rename), keeps `jobs.backup.json`, and uses a lock file |

---

## 🧭 Architecture

```mermaid
flowchart TB
    subgraph Browser
        PAGES["17 HTML pages<br/>design-system.css · script.js"]
    end

    subgraph Apache["Apache · .htaccess"]
        RW["Clean URLs · HTTPS · security headers · caching"]
        FORMS["forms/*.php<br/>9 handlers"]
        HELP["includes/form-helpers.php<br/>validate · honeypot · rate limit · mail()"]
        BRO["brochures/<br/>locked PDFs"]
        HRP["hr/<br/>private panel"]
        DATA[("data/<br/>jobs.json")]
    end

    MAIL["Company inboxes"]

    PAGES --> RW
    PAGES -- "form POST" --> FORMS
    FORMS --> HELP --> MAIL
    FORMS -- "brochure-download.php" --> BRO
    HRP --> DATA
    FORMS -- "jobs.php" --> DATA
```

- **Front end:** plain HTML pages at the root, a shared design system plus one small stylesheet per page, and one shared script
- **Back end:** small PHP endpoints only where something must happen on the server — sending mail, serving brochures, storing openings
- **No framework, no database, no build step** — upload the folder and it runs on any PHP host

---

## 🛡️ Security

- **Private folders are closed:** `includes/`, `data/` and `brochures/` return 403/404 in the browser; dot-files and `.md` files too
- **HTTP headers:** `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, `HSTS`; `X-Powered-By` removed
- **Forms:** server-side validation, honeypot, per-IP rate limit, upload type and size checks, validated reply-to
- **HR panel:** see the [protection table above](#-hr-panel--career-openings-without-a-database)
- **This repository:** no credentials — the HR login lives in a gitignored `includes/hr-config.php`

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Front end** | HTML5, CSS3 (design system + per-page styles), vanilla JavaScript |
| **UI base** | Bootstrap 5 (grid/utilities) |
| **Typography** | Montserrat · Playfair Display |
| **Back end** | PHP 7.4+ — native `mail()`, sessions, JSON file storage |
| **Server** | Apache (`.htaccess` rewrites, headers, caching) on shared hosting |
| **SEO** | Meta tags, Open Graph, Twitter cards, sitemap, robots.txt |

---

## 📁 Project Structure

```
akruti-developer-website/
├── index.html, home.html, about.html, project.html, our-services.html,
│   abt.html, antaaya.html, antaaya-villas.html, redevelopment.html,
│   nri-corner.html, channel-partner.html, career.html, contact.html,
│   privacy-policy.html, terms.html, public-advisory.html, 404.html
├── .htaccess  robots.txt  sitemap.xml
│
├── assets/
│   ├── css/            design-system.css · style.css · responsive.css · custom.css
│   │   └── pages/      one small stylesheet per page
│   ├── js/             script.js (site-wide) · career.js (openings + Apply Now)
│   ├── images/         brand · icons · backgrounds · home · about · services · projects · nri · social
│   └── screenshots/    README images
│
├── forms/              9 PHP handlers + jobs.php (public openings JSON)
├── includes/           shared PHP — form-helpers · brochures · hr-auth · jobs-store
│   └── hr-config.example.php   → copy to hr-config.php (gitignored)
├── hr/                 HR panel — index.php · api.php · hr.js · hr.css
├── data/               HR data (jobs.json, password) — created on the server, never committed
├── brochures/          project brochure PDFs — locked, served only by PHP
└── docs/
    ├── CHANGELOG.md            30 documented updates
    └── RESTRUCTURE-NOTES.md    how the V2 folder structure was introduced
```

---

## 🚀 Getting Started

**Requirements:** PHP 7.4+. Apache is needed only for clean URLs and the security rules; PHP's built-in server is enough to try it.

**1. Clone**
```bash
git clone https://github.com/Rohit55-Code/akruti-developer-website.git
cd akruti-developer-website
```

**2. Set up the HR login**
```bash
cp includes/hr-config.example.php includes/hr-config.php
php -r "echo password_hash('YourPassword', PASSWORD_DEFAULT);"
```
Paste the hash into `HR_PASSWORD_HASH` and set `HR_USERNAME` in `includes/hr-config.php`.

**3. Run it**
```bash
php -S localhost:8000
```
Open `http://localhost:8000/home.html` for the site and `http://localhost:8000/hr/` for the HR panel.

> The built-in server ignores `.htaccess`, so use the `.html` addresses locally. Forms need a server with mail configured to actually send email.

---

## 📦 Deployment Notes

- Upload everything **except** `data/` contents after the first deploy — HR's openings and password live there. Never overwrite or delete `data/` on the server.
- `includes/hr-config.php` must exist on the server (it is not in this repository).
- Until HR saves for the first time, the career page shows the default openings built into `jobs-store.php`.
- HR forgot the password? Delete `data/hr-password.json` on the server — the starting password from `hr-config.php` works again.
- After changing CSS or JS, bump the `?v=` version tag in the HTML so visitors get the new files.

---

## 📝 Changelog

Every design and code change is documented — 30 updates covering the design audit, the responsive pass across 22 screen sizes, the form rebuild and the HR panel.

➡️ **[docs/CHANGELOG.md](docs/CHANGELOG.md)** &nbsp;·&nbsp; **[docs/RESTRUCTURE-NOTES.md](docs/RESTRUCTURE-NOTES.md)**

---

## 👨‍💻 Author

<div align="center">

**Rohit Patil**
Full Stack Developer · Akruti Developer Ltd.

[![GitHub](https://img.shields.io/badge/GitHub-Rohit55--Code-181717?style=for-the-badge&logo=github)](https://github.com/Rohit55-Code)

<sub>© Akruti Developer Ltd. Shared for portfolio purposes; credentials and HR data are not included.</sub>

</div>
