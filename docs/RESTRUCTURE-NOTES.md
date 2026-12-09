# File structure update (31 Oct 2026)

The site was reorganised into folders and every path in the code was updated to match. Nothing was deleted: files that no code uses were moved to `_unused/` (same sub-paths as before) for you to review.

Checked on a local Apache copy with this .htaccess: all 17 pages load with no missing files (same image count as before), all 9 forms submit, brochure unlock + download works, old brochure links still work, `includes/` and `brochures/` give 403.

## New structure

```
/                       pages stay here (URLs like /about, /contact do not change)
├── *.html              index, home, about, project, abt, antaaya, antaaya-villas, our-services, redevelopment,
│                       nri-corner, channel-partner, career, contact, privacy-policy, terms, public-advisory, 404
├── .htaccess  robots.txt  sitemap.xml
├── assets/
│   ├── css/            style.css, responsive.css
│   ├── js/             script.js
│   └── images/
│       ├── brand/      Akruti logos + favicon
│       ├── icons/      google, instagram, linkedin, phone, whatsapp
│       ├── common/     shared: footer world map, IGBC images
│       ├── backgrounds/ page hero/banner backgrounds
│       ├── social/     og:image (share preview) images
│       ├── about/      About page heading image + signatures
│       ├── home/       home-only images
│       ├── nri/        NRI Corner images
│       ├── services/   service photos, value-added/, logos/
│       └── projects/   project photos, abt/, antaaya/, antaaya-villas/, logos/
├── forms/              PHP form handlers (form action="forms/...")
├── includes/           shared PHP (form-helpers.php, brochures.php) - deny-all .htaccess
├── brochures/          brochure PDFs - deny-all .htaccess, sent only by forms/brochure-download.php
├── .github/ .vscode/   dev only (blocked by .htaccess)
└── _unused/            local review folder - do NOT upload
```

## Uploading to GoDaddy

1. In `public_html`, delete the old site files: the old `image/` folder, all images/SVG/PDF files in the root, `style.css`, `responsive.css`, `script.js` and the old PHP files (`contactmail.php`, `careermail.php`, `partner-mail.php`, `nri-form.php`, `nri-home-register-mail.php`, `redevelopment-mail.php`, `sendmail.php`, `brochure.php`, `brochures.php`, `form-helpers.php`). Leave `.well-known` and anything GoDaddy created.
2. Upload everything except `_unused/`, `.github/`, `.vscode/` and the `.md` files. Turn on "show hidden files" so the three `.htaccess` files go up (root, `includes/`, `brochures/`).
3. Submit each form once on the live site and download one brochure.

Old brochure links such as `/ABT%20Launching%20Soon.pdf` still work (they go through `forms/brochure-download.php`). The `.htaccess` also now hides `_unused/` and `*.md` if they are uploaded by mistake.

## Things to know

- **Share previews:** og:image URLs changed. WhatsApp/Facebook may keep showing the old cached preview for a while; re-scrape a page in the Facebook Sharing Debugger if needed.
- **Old image URLs** (e.g. `/image/Project/ABT.jpg`) will 404 after the old files are deleted. Only matters if someone linked an image directly.
- **Brochure download name** is now `abt-brochure.pdf`, `antaaya-brochure.pdf`, `antaaya-villas-brochure.pdf` (fixes the "Comming" typo).
- **project.html, Mansion:** the card titled "Mansion 2" shows `mansion.jpg` and the card titled "Mansion" shows `mansion-2.jpg` (same as before). Check whether the photos are swapped.
- **Commented-out CSS** in 404, privacy-policy, terms and public-advisory still mentions `contact-temp-bg.jpeg` (now in `_unused/`). It is a comment, so nothing breaks.

## Unused files (16 files, 11 MB) - now in `_unused/`

| File (original path) | Size | Why it is unused |
| --- | --- | --- |
| `about-bg3.png` | 1.7 MB | PNG copy of about-bg3.jpg (the .jpg is used) |
| `ABT Office care.svg` | 3 KB | bigger copy of the ABT Office Care logo; the page uses the "Small size" one |
| `cloud.png` | 0.2 MB | older version of cloud2.png (cloud2 is used) |
| `fit-out 2.png` | 2.1 MB | PNG copy of fit-out 2.jpg (the .jpg is used) |
| `image/Balasaheb karanjule Signature.svg` | 14 KB | dark signature; About page uses the white version |
| `image/facebook-svgrepo-com.svg` | 0 KB | no Facebook link in the footer |
| `image/IGBC Img Canva.png` | 0.9 MB | PNG copy of IGBC Img Canva.jpg (the .jpg is used) |
| `image/nri-home-fest.png` | 0.4 MB | PNG copy of nri-home-fest.jpg |
| `image/Prajwal Sir signature.svg` | 11 KB | About page uses "prajwal-sir white-sigh.png" |
| `image/prajwal-sir-signature-white.svg` | 9 KB | About page uses "prajwal-sir white-sigh.png" |
| `image/Whatsapp Icon.svg` | 0 KB | not referenced (whatsapp-svgrepo-com.svg is used) |
| `image/World_map_(blue_dots).svg` | 0.9 MB | not referenced (footer uses world-map-dots.png) |
| `intro-bg-black.png` | 0.4 MB | PNG copy of intro-bg-black.jpg |
| `intro-page.png` | 0.2 MB | not referenced |
| `mobile-hero-bg.png` | 3.5 MB | PNG copy of mobile-hero-bg.jpg |
| `nri-corner-bg.png` | 0.8 MB | PNG copy of nri-corner-bg.jpg |

Also not website code (kept in place): `.github/copilot-instructions.md` (updated to the new structure) and `.vscode/`.

## Old path -> new path

| Old | New |
| --- | --- |
| `style.css` | `assets/css/style.css` |
| `responsive.css` | `assets/css/responsive.css` |
| `script.js` | `assets/js/script.js` |
| `contactmail.php` | `forms/contact.php` |
| `careermail.php` | `forms/career.php` |
| `partner-mail.php` | `forms/channel-partner.php` |
| `nri-form.php` | `forms/nri-enquiry.php` |
| `nri-home-register-mail.php` | `forms/nri-home-fest.php` |
| `redevelopment-mail.php` | `forms/redevelopment.php` |
| `sendmail.php` | `forms/brochure-request.php` |
| `brochure.php` | `forms/brochure-download.php` |
| `form-helpers.php` | `includes/form-helpers.php` |
| `brochures.php` | `includes/brochures.php` |
| `ABT Launching Soon.pdf` | `brochures/abt-brochure.pdf` |
| `Antaaya Comming Soon.pdf` | `brochures/antaaya-brochure.pdf` |
| `AVL Launching Soon.pdf` | `brochures/antaaya-villas-brochure.pdf` |
| `image/akruti-final-logo.png` | `assets/images/brand/favicon.png` |
| `image/Final Logo AKRUTI.svg` | `assets/images/brand/akruti-logo.svg` |
| `image/Akruti White Background Logo.svg` | `assets/images/brand/akruti-logo-white.svg` |
| `image/Akruti Black Logo (Fetured Project).svg` | `assets/images/brand/akruti-logo-featured.svg` |
| `image/Logo.svg` | `assets/images/brand/akruti-logo-mark.svg` |
| `image/google-svgrepo-com.svg` | `assets/images/icons/google.svg` |
| `image/instagram-167-svgrepo-com.svg` | `assets/images/icons/instagram.svg` |
| `image/linkedin-rounded-svgrepo-com.svg` | `assets/images/icons/linkedin.svg` |
| `image/phone-call-svgrepo-com (1).svg` | `assets/images/icons/phone.svg` |
| `image/whatsapp-svgrepo-com.svg` | `assets/images/icons/whatsapp.svg` |
| `image/world-map-dots.png` | `assets/images/common/world-map-dots.png` |
| `image/igbc logo.png` | `assets/images/common/igbc-logo.png` |
| `image/IGBC Img Canva.jpg` | `assets/images/common/igbc-member.jpg` |
| `image/Building img index about.jpg` | `assets/images/social/og-default.jpg` |
| `Our-services-bg.jpeg` | `assets/images/social/og-our-services.jpeg` |
| `intro-bg-black.jpg` | `assets/images/backgrounds/intro-bg.jpg` |
| `temfrontbg.jpg` | `assets/images/backgrounds/hero-bg.jpg` |
| `mobile-hero-bg.jpg` | `assets/images/backgrounds/hero-bg-mobile.jpg` |
| `cloud2.png` | `assets/images/backgrounds/clouds.png` |
| `projects-background-color.jpeg` | `assets/images/backgrounds/projects-bg.jpeg` |
| `about-bg3.jpg` | `assets/images/backgrounds/about-bg.jpg` |
| `career1.jpg` | `assets/images/backgrounds/career-bg.jpg` |
| `hand-shake-partner.jpeg` | `assets/images/backgrounds/channel-partner-bg.jpeg` |
| `contact-bg.jpeg` | `assets/images/backgrounds/contact-bg.jpeg` |
| `nri-corner-bg.jpg` | `assets/images/backgrounds/nri-corner-bg.jpg` |
| `our-services2.jpeg` | `assets/images/backgrounds/our-services-bg.jpeg` |
| `redevelopment-bg.jpg` | `assets/images/backgrounds/redevelopment-bg.jpg` |
| `image/Large Size Akruti-About.png` | `assets/images/about/akruti-a-large.png` |
| `image/balasaheb-sir-signature-white.svg` | `assets/images/about/signature-balasaheb-white.svg` |
| `image/prajwal-sir white-sigh.png` | `assets/images/about/signature-prajwal-white.png` |
| `image/Simple_Environment.jpeg` | `assets/images/home/green-environment.jpeg` |
| `image/Project/ABT.jpg` | `assets/images/projects/abt/abt-cover.jpg` |
| `image/Project/ABT/ABT 2.jpg` | `assets/images/projects/abt/abt-2.jpg` |
| `image/Project/ABT/ABT Balcony.jpg` | `assets/images/projects/abt/abt-balcony.jpg` |
| `image/Project/ABT/ABT Room.jpeg` | `assets/images/projects/abt/abt-room.jpeg` |
| `image/Project/ABT/ABT Tarres lobby.jpg` | `assets/images/projects/abt/abt-terrace-lobby.jpg` |
| `image/Project/Antaaya 1.jpeg` | `assets/images/projects/antaaya/antaaya-1.jpeg` |
| `image/Project/Antaaya 2.jpeg` | `assets/images/projects/antaaya/antaaya-2.jpeg` |
| `image/Project/Antaaya 3.jpeg` | `assets/images/projects/antaaya/antaaya-3.jpeg` |
| `image/Project/Antaaya/Antaaya Gym.jpg` | `assets/images/projects/antaaya/antaaya-gym.jpg` |
| `image/Project/Antaaya/Anttaya in 1.jpg` | `assets/images/projects/antaaya/antaaya-interior.jpg` |
| `image/Antaaya orignal img.jpg` | `assets/images/projects/antaaya/antaaya-original.jpg` |
| `image/Project/Antaaya Villas.jpg` | `assets/images/projects/antaaya-villas/antaaya-villas-cover.jpg` |
| `image/Project/Antaaya-Villas/Antaaya Villas Garden.jpg` | `assets/images/projects/antaaya-villas/antaaya-villas-garden.jpg` |
| `image/Project/Antaaya-Villas/Antaaya Villas Garden 2.jpg` | `assets/images/projects/antaaya-villas/antaaya-villas-garden-2.jpg` |
| `image/Project/Antaaya-Villas/Antaaya Villas Main Road.jpg` | `assets/images/projects/antaaya-villas/antaaya-villas-main-road.jpg` |
| `image/Project/Antaaya-Villas/Antaaya Villas Pool and seating.jpg` | `assets/images/projects/antaaya-villas/antaaya-villas-pool-seating.jpg` |
| `image/Project/aditya angan.jpg` | `assets/images/projects/aditya-angan.jpg` |
| `image/Project/akshay complex.jpg` | `assets/images/projects/akshay-complex.jpg` |
| `image/Project/Akshay nagar.jpeg` | `assets/images/projects/akshay-nagar.jpeg` |
| `image/Project/Akshay park.jpg` | `assets/images/projects/akshay-park.jpg` |
| `image/Project/Amardeep.jpg` | `assets/images/projects/amardeep-vrundavan.jpg` |
| `image/Project/Avenues.jpg` | `assets/images/projects/avenues.jpg` |
| `image/Project/Gracia.jpg` | `assets/images/projects/gracia.jpg` |
| `image/Project/harde hospital.JPG` | `assets/images/projects/harde-hospital.jpg` |
| `image/Project/imperia.jpg` | `assets/images/projects/imperia.jpg` |
| `image/Project/Kalpavruksha.jpg` | `assets/images/projects/kalpavruksha.jpg` |
| `image/Project/kastruri.jpg` | `assets/images/projects/kasturi.jpg` |
| `image/Project/Mansion.jpg` | `assets/images/projects/mansion.jpg` |
| `image/Project/Mansion 2.jpg` | `assets/images/projects/mansion-2.jpg` |
| `image/Project/omkar hospital.jpg` | `assets/images/projects/omkar-hospital.jpg` |
| `image/Project/Panaroma.jpg` | `assets/images/projects/panorama.jpg` |
| `image/Project/residency.jpg` | `assets/images/projects/residency.jpg` |
| `image/Project/samruddhi.jpg` | `assets/images/projects/samruddhi.jpg` |
| `image/Project/sanskruti.jpg` | `assets/images/projects/sanskruti.jpg` |
| `image/Project/Saundarya.jpg` | `assets/images/projects/saundarya.jpg` |
| `image/Project/Seirra.jpg` | `assets/images/projects/seirra.jpg` |
| `image/Project/Serenity.jpg` | `assets/images/projects/serenity.jpg` |
| `image/Project/saurab construction.jpg` | `assets/images/projects/sourabh-residency.jpg` |
| `image/Project/sundar mohan park.jpg` | `assets/images/projects/sundar-mohan-park.jpg` |
| `image/Project/Suyog Paradise.jpg` | `assets/images/projects/suyog-paradise.jpg` |
| `image/ABT SVG.svg` | `assets/images/projects/logos/abt-logo.svg` |
| `image/ABT SVG white.svg` | `assets/images/projects/logos/abt-logo-white.svg` |
| `image/Antaaya SVG (fetured project).svg` | `assets/images/projects/logos/antaaya-logo.svg` |
| `image/Antaaya SVG white.svg` | `assets/images/projects/logos/antaaya-logo-white.svg` |
| `image/AVL SVG.svg` | `assets/images/projects/logos/antaaya-villas-logo.svg` |
| `image/AVL White SVG .svg` | `assets/images/projects/logos/antaaya-villas-logo-white.svg` |
| `image/Gracia Logo.svg` | `assets/images/projects/logos/gracia-logo.svg` |
| `image/Imperia Logo SVG.svg` | `assets/images/projects/logos/imperia-logo.svg` |
| `image/orama-logo.png` | `assets/images/projects/logos/panorama-logo.png` |
| `image/Samruddhi Logo.svg` | `assets/images/projects/logos/samruddhi-logo.svg` |
| `image/Saundarya Logo.svg` | `assets/images/projects/logos/saundarya-logo.svg` |
| `image/Development man.jpg` | `assets/images/services/development-management.jpg` |
| `image/Facility Management.jpg` | `assets/images/services/facility-management.jpg` |
| `fit-out 2.jpg` | `assets/images/services/fit-out-management.jpg` |
| `image/Value Added Services/ABT Office Care.jpg` | `assets/images/services/value-added/abt-office-care.jpg` |
| `image/Value Added Services/Akruti Cusotmer Care.jpg` | `assets/images/services/value-added/akruti-customer-care.jpg` |
| `image/Value Added Services/Akruti Home Care.jpg` | `assets/images/services/value-added/akruti-home-care.jpg` |
| `image/Value Added Services/Akruti Lease assist.jpg` | `assets/images/services/value-added/akruti-lease-assist.jpg` |
| `image/Value Added Services/Antaaya Design.jpg` | `assets/images/services/value-added/antaaya-design.jpg` |
| `ABT Office Care Small size.svg` | `assets/images/services/logos/abt-office-care-logo.svg` |
| `Akruti Cusotmer Care Log Small size.svg` | `assets/images/services/logos/akruti-customer-care-logo.svg` |
| `Akruti Home Care Logo Small size.svg` | `assets/images/services/logos/akruti-home-care-logo.svg` |
| `Akruti Lease assist Logo Small size.svg` | `assets/images/services/logos/akruti-lease-assist-logo.svg` |
| `Antaaya Design Small size.svg` | `assets/images/services/logos/antaaya-design-logo.svg` |
| `image/abt-office-care-white-logo.svg` | `assets/images/services/logos/abt-office-care-logo-white.svg` |
| `image/akruti-cusotmer-care-white-logo.svg` | `assets/images/services/logos/akruti-customer-care-logo-white.svg` |
| `image/akruti-home-care-white-logo.svg` | `assets/images/services/logos/akruti-home-care-logo-white.svg` |
| `image/akruti-lease-assist-white-logo.svg` | `assets/images/services/logos/akruti-lease-assist-logo-white.svg` |
| `image/antaaya-design-white-logo.svg` | `assets/images/services/logos/antaaya-design-logo-white.svg` |
| `image/nri-enquiry.jpg` | `assets/images/nri/nri-enquiry.jpg` |
| `image/nri-faq2.jpg` | `assets/images/nri/nri-faq.jpg` |
| `image/nri-home-fest.jpg` | `assets/images/nri/nri-home-fest.jpg` |
| `image/nri-india-map3.jpg` | `assets/images/nri/nri-india-map.jpg` |
| `image/nri-info.jpeg` | `assets/images/nri/nri-info.jpeg` |
| `image/nri-loan.JPG` | `assets/images/nri/nri-loan.jpg` |
| `image/nri-why-attend.png` | `assets/images/nri/nri-why-attend.png` |

Unchanged: all `.html` pages, `.htaccess` (paths updated), `robots.txt`, `sitemap.xml`.
