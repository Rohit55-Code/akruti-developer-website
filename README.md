# Akruti Developer — Company Website

Full corporate website for **Akruti Developer**, a real estate development company — built and maintained end-to-end. This was my first professional web project and the starting point of my full stack development work.

🔗 **Live site:** [akrutideveloper.com](https://www.akrutideveloper.com/)

## About this project

A multi-section, multi-page corporate site covering the company's projects, services, career openings, NRI investor information, channel partner program, and redevelopment offerings — along with working contact/enquiry forms wired to real email delivery.

## Pages

| Page | Purpose |
|---|---|
| `home.html` / `index.html` | Landing / entry page |
| `about.html` | Company overview |
| `project.html` | Project showcase |
| `our-services.html` | Services offered |
| `abt.html`, `antaaya.html`, `antaaya-villas.html` | Individual featured project pages |
| `redevelopment.html` | Redevelopment services |
| `channel-partner.html` | Channel partner program |
| `career.html` | Careers / job openings |
| `nri-corner.html` | NRI investor information |
| `public-advisory.html` | Public advisory notices |
| `contact.html` | Contact / enquiry form |
| `terms.html` | Terms and conditions |

## Features

- 15-page responsive corporate site
- Multiple working contact/enquiry forms (general contact, career applications, channel partner, redevelopment, NRI registration), each emailing submissions directly to the relevant company inbox
- Brochure download popup with its own email-capture flow
- Animated statistic counters and interactive UI sections
- Custom `.htaccess` rules for clean URLs / routing
- Fully responsive across desktop, tablet, and mobile

## Tech stack

- HTML5, CSS3 (`style.css`, `responsive.css`)
- Vanilla JavaScript (`script.js`)
- PHP (native `mail()`, no external dependencies) for form handling:
  - `sendmail.php` — brochure download popup
  - `contactmail.php` — main contact form
  - `careermail.php` — career applications
  - `partner-mail.php` — channel partner enquiries
  - `redevelopment-mail.php` — redevelopment enquiries
  - `nri-form.php` / `nri-home-register-mail.php` — NRI corner forms

## Project structure

```
akruti-developer-website/
├── index.html / home.html          # Landing pages
├── about.html                       # About Akruti Developer
├── project.html                     # Project showcase
├── our-services.html
├── abt.html / antaaya.html / antaaya-villas.html   # Featured project pages
├── redevelopment.html
├── channel-partner.html
├── career.html
├── nri-corner.html
├── public-advisory.html
├── contact.html
├── terms.html
├── *.php                            # Form handlers (native PHP mail())
├── style.css / responsive.css
├── script.js
├── .htaccess
└── image/                           # Logos, project photos, icons, signatures
```

## Screenshots

_Add screenshots or a short GIF walkthrough here — the homepage hero, project showcase, and a mobile view are good ones to include._

## Notes

This was my first professional web project, taken on as a Full Stack Web Developer at Akruti Developer Ltd. — it marks the starting point of the client work I've done since, including the Antaaya Villas configurator and RealProperty projects.
