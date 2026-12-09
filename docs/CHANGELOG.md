# Akruti website — design update (2 Nov 2026)

This build applies the approved design audit (C1–L5, D0–D18) with the changes
requested for H4, H6, M1 and L4, plus a detailed mobile pass.

---

## Update 30 — HR manages career openings, smooth "Apply Now" (27 Nov 2026)

**New files:** `hr/` (index.php, api.php, hr.js, hr.css, .htaccess) · `includes/hr-auth.php` · `includes/hr-config.php` ·
`includes/jobs-store.php` · `forms/jobs.php` · `assets/js/career.js` · `data/.htaccess`
**Files changed:** `career.html` · `assets/css/pages/career.css` · `assets/js/script.js` (old career block removed) ·
`.htaccess` (blocks `/data/`) · `robots.txt` (allows `/forms/jobs.php` so Google can see the openings)

- **HR panel at `/hr/`** with username + password. HR can add, edit, hide/show, delete and reorder openings
  (drag the ⠿ handle or use the arrows). No database: the list is saved in `data/jobs.json`.
  Login details: `includes/hr-config.php` (password stored as a hash). HR can change the password in the panel.
- Security: session cookie only for `/hr/` (HttpOnly, Secure, SameSite=Strict), new session id at login, logout after
  30 min idle / 8 h, CSRF token on every action, 5 wrong logins = 15-minute lock, password change logs out other devices,
  `noindex` + strict Content-Security-Policy, `data/` and `includes/` closed to the browser.
- **Career page** reads the list from `forms/jobs.php` (only "Show on website" openings, in HR's order) and fills the cards
  and the Position drop-down. Loading placeholders while it loads; a message (and "General application") when there
  are no openings or the list can't load.
- **Apply Now** picks the job in the form and glides to it (eased, ~0.5–1.2 s, stops if the visitor scrolls),
  lands just under the sticky header, briefly highlights Position and puts the cursor in "Your name" (desktop only).
  Reduced-motion visitors get an instant jump.
- **Upload note:** never overwrite or delete `data/` on the server after the first upload (HR's list and password live there).
  Until HR saves once, the 7 openings that were in the old HTML are shown.
- Forgot the HR password: delete `data/hr-password.json` on the server; the starting password works again.

---

## Update 29 — phone field check fixed (6 Nov 2026)

**Files changed in this round:** `abt.html` · `antaaya.html` · `antaaya-villas.html` · `career.html` · `contact.html` ·
`channel-partner.html` · `redevelopment.html` (phone `<input>` only). No CSS/JS change, so the `?v=` tag stays the same.

- **Phone format check works again.** Chrome, Edge and Firefox rejected `pattern="\+?[0-9\s\-()]{7,20}"` as an invalid
  expression and skipped the check. It is now `pattern="\+?[0-9\s\-\(\)]{7,20}"` (same rule, brackets escaped).
- **Redevelopment phone accepts a country code.** Was `[0-9\s\-]{10,15}` with `maxlength="15"` (no `+`); now the same rule as
  the other forms, `maxlength="20"`. The `+91` label stays as the default; overseas members can type `+44 …` etc.
- PHP handlers unchanged (they already accepted these numbers).

---

## Update 28 — phone menu like desktop, smaller hero buttons on phones

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261105e` only) · `assets/css/design-system.css`
(phone menu block, sections 2 and 11).

- Phone menu: now the same drop-down as on laptops and desktops: white link boxes under the menu button, current page in blue,
  same order, 15px text (it was a full-screen black menu with 20px links and Call/WhatsApp buttons; calling and WhatsApp
  stay in the floating contact button). It closes when you tap a link, tap outside it or scroll, as on desktop.
  On a phone held sideways the links sit in two columns so all nine fit.
- A closed menu now shows nothing: a thin white strip of the first link used to show under the header on phones and tablets.
- Phone hero buttons are smaller: 38px tall with 14px text (were 44px / 15–16px).
  Home: "View Our Projects" and "Contact Us" side by side. Project pages: "Explore Now" and "Download Brochure"
  side by side when they fit (they were two full-width buttons).
- Tablets, laptops and desktops: no change.

---

## Update 27 — footer lists closer, one list on phones

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261105d` only) · `assets/css/design-system.css` (section 10 at the end).

- Footer, Quick links and Our projects: the lines are closer together.
  Laptops and desktops: 28px per line (it was 34px; 44px on 1024–1279px laptops).
  Phones and tablets: 32px per line (it was 44px), also for Email and Phone under Find us.
- Phones: Quick links is one list with one link per line (it was two columns side by side).

---

## Update 26 — fits every screen (phones, tablets, every laptop size)

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261105b` only) · `assets/css/design-system.css`
(new section "Update 26" at the end) · `assets/js/script.js` (small fix at the top).

Checked all 17 pages on 22 screen sizes: phones 320–430px (upright and sideways), tablets 768–1180px
(upright and sideways), laptops 1280×720, 1280×800, 1366×768 and desktops 1440×900, 1536×864, 1600×900, 1920×1080, 2560×1440.

**Desktop (1440px and wider): not changed.** It is the reference design. Every element on all pages was compared with the
previous build at 1440, 1536, 1600, 1920 and 2560px: same position, size and font.

**Laptops (1024–1439px)**
- Same design as desktop, fitted to the screen (checked at 1024×768, 1180×820, 1280×720, 1280×800 and 1366×768).
- Redevelopment: the black "Let's Redevelop Together" band was 80% of the screen height, so on 1280×720 the form ran out
  of it. It now fits its form.

**Tablets** (the desktop/laptop layout wherever it fits)
- About: the first section is two columns (logo and years | text), as on laptops. It was one column with an empty area beside the logo.
- Career: open positions use the laptop list (header row + one row per job) instead of a card grid with one card left alone.
- Project pages (Antaaya, ABT, Antaaya Villas): the facts panel sits beside the overview text, as on laptops.
- Home About: the photo is as tall as the text beside it. It followed the screen height, so it was a 690px-tall strip on an iPad Pro.
- NRI Corner: all five tabs fit in one row. The last tab was cut off at the right edge.

**Phones**
- NRI Corner: the tab chips wrap onto a second line, so no tab is cut off at the edge.
- Home, Our Services cards: no empty gap above "Read more".
- Disclaimer popup: uses up to 80% of the screen height (it was 60%), so more text shows before scrolling.

**Phones held sideways (landscape)**
- Project pages: the hero card slid up under the logo and menu button. The hero now grows with the card.
- Our Services: the whole Value Added Services list never appeared (it waited until 15% of a 2,800px-tall section was on
  a 375px-tall screen, which can never happen). Fixed in `script.js` for every page: a section that is too tall for its
  fade-in rule now appears once it fills half the screen.
- Menu: the phone menu shows its nine links in two columns, so all links and the Call/WhatsApp buttons fit; the tablet drop-down
  menu (on wider sideways phones) also uses two columns, so Career, Channel Partner, NRI Corner and Contact are no longer cut off.
- Page headers are a 240px band instead of a full screen of picture; home hero heading on two lines; disclaimer uses the full height.
- Home About: a gap between photo and text (they touched).

**Measured (17 pages × 22 screen sizes):** text hidden under the header 9 → 0 · content running out of its section 1 → 0 ·
sections that never appear 1 → 0 · pages wider than the screen 0 · text cut off or overlapping 0 · text under 12px 0 · stretched images 0.

**Not changed on purpose:** the long text lines on the Redevelopment, NRI legal, Career/Channel Partner intros and About
second section on laptops and desktops (these are the original designs you asked to keep).

---

## Update 25 — smaller home hero, no click outlines

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261105a` only) · `assets/css/design-system.css`.

- **Home hero heading:** 44px on laptops and desktops (it was 56px), about 31px on tablets and 26px on phones (it was 28px).
  On laptops and desktops it now reads on two even lines: "Elevating the Standards / of Modern Construction".
- **Home hero buttons:** smaller and simpler. They are 42px tall on laptops and desktops and 44px on phones and tablets (they were 48px),
  with 15px text, a 1px border (it was 2px) and less side padding. "Contact Us" is a plain white outline with lighter text and fills white on hover.
  On phones both buttons now fit side by side.
- **Focus outlines:** `outline: none !important` is applied to every element on the whole site, so no black or blue box appears around buttons,
  links, tabs or form fields when they are clicked or tapped. The grey flash that phones show on tap is turned off too.
  Form fields still show their blue underline when active.

---

## Update 24 — mobile and tablet check (all pages)

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261104d` only) · `assets/css/design-system.css` ·
`assets/css/style.css` · `assets/css/responsive.css` · `assets/css/pages/home.css` · `assets/css/pages/our-services.css`
(old phone side margins and padding on the page sections removed).

Every page was checked at 320, 360, 375, 390, 414, 768 and 820px wide. Laptop and desktop layouts are unchanged.

**Text size on phones (under 768px)**
- Body text is 15px (it was 16px), with line height 1.6. Small text and form labels are 13px.
- Section headings are 22px on a typical phone (they were 26px). Page titles in the hero are about 28px (they were 32px).
- Card titles (services, jobs) are 17px and project card titles 18px (they were 18–19px). The project title in the glass card on the project pages is a steady 20px on phones.
- Big numbers and the large logo on About are smaller (44px numbers, 200px logo). FAQ questions and the redevelopment process steps are 15–16px.
- Form fields stay 16px, so iPhones do not zoom in when a field is tapped.

**Issues found and fixed**
1. **Side space was uneven on phones.** Sections sat 10px, 21px, 28px or 39px from the screen edge depending on the page. All framed sections now use
   the same side space: 16px on phones, 24px on tablets (home About, Our Services cards, About page, contact, project galleries, Value Added list).
2. **Home, Environmental Care (phones):** the photo ran past the right edge of the screen and the text was indented more than the photo. Photo and text
   now line up at 16px. On tablets the photo no longer has an extra 30px on the left.
3. **Home, Featured Projects:** "VIEW ALL PROJECTS" was centred under a left-aligned title. It now lines up with the title on phones and tablets.
4. **Home, Value Added slider (tablets):** the right arrow sat on top of the text. The arrows now sit in the side space, clear of the photo and text.
   On phones the card is 16px from the edges, like the rest of the page (it was 26px).
5. **Home, About (tablets):** the text column was squeezed to about 240px with a large gap on the right. Photo and text now share the width evenly,
   with 32px between them.
6. **Our Services, Value Added list:** on phones the photo and text started at different points (31px and 26px). Both now start at 16px.
   On tablets the photo was narrower than the text and centred under it. Each service now shows photo and text side by side, alternating, like Explore Services.
7. **Contact (phones and tablets):** the "Get in Touch With Us" heading was pressed against the hero (10px gap on phones). It now has the normal section space (48px on phones, 64px on tablets).
8. **About (tablets):** the "Contact Us" link was centred under left-aligned text. It now lines up with the text.
9. **Career info links (phones and tablets):** the email and phone links are now at least 44px tall, so they are easier to tap.

**Checked with no problems found:** no page scrolls sideways at any width, no text under 12px, no form field that makes iPhones zoom,
no overlapping elements. The NRI tab row scrolls sideways on purpose. The only low-contrast text is the decorative "404" number.

---

## Update 23 — NRI FAQs spacing

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261104c`; `nri-corner.html` also loses a few stray line breaks) ·
`assets/css/design-system.css` · `assets/css/style.css` · `assets/css/responsive.css` (old margins on these blocks removed).

- **NRI FAQs tab:** each group title ("NRI / PIO / OCI Definition…", "Documents required…", "Tax on income…") now sits right above its questions, 16px away (it was about 100px).
  Groups are separated by one even gap: 64px on laptops and desktops, 48px on phones (it was about 100px).
- **NRI FAQs and Enquire Now:** the blue contact box is 24px under the intro text (it was about 100px, from extra line breaks and padding).
  The empty line inside the top of the box is gone.
- **All NRI tabs:** there is less space between the tab row and the panel title (64px on desktop, 32px on phones; it was about 112px).

---

## Update 22 — Our Services page: photo + text rows

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261104b`; `our-services.html` also has new markup for Explore Services) ·
`assets/css/design-system.css`.

- **Explore Services** on the Our Services page now has its own look, different from the home page cards. There is one row per service,
  with the photo and the text side by side, alternating: photo left, then photo right, then photo left. This is the original layout in a compact size.
  - **Laptops and desktops:** the photo is 480px wide (3:2, rounded corners, soft shadow), next to a 560px text column with a 24px title and 16px text,
    centred in the page with 64px between photo and text and between rows.
  - **Tablets:** the same side-by-side rows, smaller.
  - **Phones:** each service stacks, photo first, then the title and text.
- The rows fade in one after another when the section comes into view (not for visitors who prefer less motion).
- The home page "Our Services" cards are unchanged. Their card styles now sit in `design-system.css`.

---

## Update 21 — closer numbers strip, smaller floating button

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103za` only) · `assets/css/design-system.css`.

- **Numbers strip above the footer (every page):** the four numbers now sit in the same 1196px column as the page content, so they are closer together.
  On a 1920px screen they span 362–1558px instead of 120–1800px. There is also a little less space above the strip on laptops and desktops (32px instead of 48px).
- **Floating contact button (every page):** the round button is 48px (was 56px), with a 22px icon.
  - The two pills are smaller: 40px tall with 13px text on laptops and desktops, and 44px tall with 14px text on phones and tablets (still easy to tap).
  - Their icons are smaller too.
- **Header safety fix:** the header bar (logo left, menu button right) no longer depends on Bootstrap's `.navbar` rule.
  If the Bootstrap CDN ever fails to load, the menu button stays on the right instead of dropping under the logo.

---

## Update 20 — home About and Who we are, steady counters

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103y`) · `assets/css/design-system.css` · `assets/css/style.css` ·
`assets/css/responsive.css` · `assets/css/pages/home.css` (old Who-we-are spacing limited to phones/tablets) · `assets/js/script.js`.

- **Home About (laptops and desktops):** same width, more height. The photo is taller (about 640px on large screens, 460–490px on laptops; it was 507px),
  there is 96px of space above and below the block (was 80px), and the white text card has more room inside.
- **Home Who we are (laptops and desktops):** the section uses the same two columns as the Environmental Care block below it.
  The heading sits exactly over the photo column (its text never runs past the photo's edges), and the 26+ / 20+ numbers are centred over the text column.
  Before, the heading and numbers were pushed to the two far edges with about 500px of empty space between them. (Version tag `?v=20261103z`.)
- **Numbers no longer move while counting**, on every page. Each counting number keeps the width of its final value and uses equal-width digits,
  so the "+" signs and labels stay in place while the count runs. This covers the Who we are numbers and the stats strip above the footer.

---

## Update 19 — home Value Added Services: logo and button on the right

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103x` only) · `assets/css/design-system.css`.

- On the home page slider, from tablet size up, the service logo and the "Know More" button now sit on the right edge of the text column, as in the original.
  The description runs the full column width and is justified on laptops and desktops, so its right edge lines up with the logo and the button.
- "Know More" is smaller: 14px text, 38px tall on laptops and desktops (44px on tablets, so it is still easy to tap).
- Phones keep the stacked, left-aligned layout.

---

## Update 18 — project hero card: original design, better glass

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103w` only) · `assets/css/design-system.css`.

The card at the bottom of the Antaaya, ABT and Antaaya Villas hero is back to its original design, with a clearer glass effect:
- **Same as the original:** 48px logos (40px on phones) and no status chip in the card. The title is black, 28px and extra bold, and the details line is dark.
  "Enquire Now" / "Explore Now" is bold black, and "Download Brochure" has a light outline.
- **Glass:** a light white tint that blurs and slightly brightens the photo behind it, a thin bright edge with a highlight along the top,
  16px corners and a soft shadow. Browsers without blur support show a more solid white card.
- **Buttons:** the two buttons now have a faint glass fill and edge, so they read as buttons. They brighten on hover.

---

## Update 17 — project pages: compact overview and gallery

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103u` only) · `assets/css/design-system.css`.

On Antaaya, ABT and Antaaya Villas, on laptops and desktops:
- The Project Overview now sits in one centred column, 1196px wide, the same width as the card rows. It was nearly full width, with about 600px of empty space between the text and the facts panel.
  The text is on the left and the facts panel (380px, one card wide) is right next to it, with a 64px gap.
- The gallery uses the same 1196px column: four photos in one row on screens 1280px and wider (about 278 × 209px each), and two per row on smaller laptops.
  The "Photos coming soon" panel on ABT and Antaaya Villas uses the same width. Phones and tablets are unchanged.

---

## Update 16 — Contact page rearranged

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103t` only) · `assets/css/design-system.css` · `assets/css/style.css` ·
`assets/css/responsive.css` (old small-text rules removed).

- **Laptops and desktops:** "Get in Touch With Us" and everything under it now sit in one centred column up to 1196px wide, the same width
  as the Career and Channel Partner pages (it ran almost edge to edge). The form is on the left. The Akruti logo, Office Address and General Inquiries
  are on the right in a soft grey panel with rounded corners. The Google map sits below both, across the full column, 360px tall.
- The address and enquiry text is 16px at every screen size (it was 13px on laptops and 12–14px on tablets and phones).
- Phones and tablets keep the stacked layout: form, then the address, then the map.
- Fixed a stray `}` in `design-system.css` left by Update 15. It had switched off one rule, so the home "Pune's Popular Lifestyle Choices" title
  was centred instead of left-aligned. All CSS files now parse cleanly.

---

## Update 15 — NRI Corner back to the original design

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103s` only) · `assets/css/design-system.css`.

Laptops and desktops (1024px and wider):
- **Layout:** the section is 1450px wide and centred again, with the original 80px inner space in each tab panel. The intro and photo sit side by side
  in the middle, and the lists below use the same width.
- **Tabs:** a left-aligned row as in the original, with labels up to 20px. The active tab is black and bold, the others grey. The blue underline was removed, and the thin line under the row stays.
- **Titles:** panel titles 40px (Legal Information, Loan for NRIs, NRI FAQs, Enquire Now). FAQ group titles 30px, regular weight.
  "Know More About Our Projects" 40px.
- **Home Fest:** "Register for Exclusive Access", "NRI Property Fest 2026" and "A Showcase of India's Most Sought-After Developments From" are 32px,
  each with a short blue line on both sides. "Why attend?" is a wide two-column block with a large title and plain blue icons, as in the original picture.
  It stays real text, so it is readable on phones.
- **Forms:** the consent checkbox and the button are centred, and the button label is in capitals (SUBMIT, REGISTER NOW). Fields, names and handlers are unchanged.
- **Spacing:** there is more space between the tabs and the panel, and between the intro and the lists (112px and 96px). This is a little less than the original's 190px and 170px gaps.

Phones and tablets keep the swipeable chip tabs and the narrow layout. They also get the centred form buttons and the side lines on the Home Fest titles.

---

## Update 14 — Redevelopment page back to the original design

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103r` only) · `assets/css/design-system.css`.

- **Width:** "Redevelop with Akruti", "Standard Documents" and "Process" are wide blocks again (up to 1400px, centred) as in the original.
  The text is justified on screens 1280px and wider, as before.
- **Standard Documents:** two columns with round white bullets (9 + 8 documents), as in the original (it had been one list with small blue squares).
- **Process:** a bulleted list with UPPERCASE step titles (Meetings & presentations, Final plan & sanctions, Shifting of residents & demolition,
  Project completion & handover) and the text under each, as in the original (it had been numbered blue circles).
- **Let's Redevelop Together form:** a centred 1000px block on black, as in the original. The form fields and `forms/redevelopment.php` are unchanged.
- Heading size and weight follow the rest of the site (no underline bar). Phones keep the narrow, left-aligned layout, with the same bullets and uppercase titles.

---

## Update 13 — no subheading in page heroes

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103q`) — the subheading line was removed from
`about.html`, `our-services.html`, `redevelopment.html`, `career.html`, `channel-partner.html`, `nri-corner.html` and `contact.html`.

- The hero banners on About, Our Services, Redevelopment, Career, Channel Partner, NRI Corner and Contact now show only the page title.
  The title stays centred in the banner and the banner height is unchanged.

---

## Update 12 — white stats strip

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103p` only) · `assets/css/design-system.css`.

- The numbers strip above the footer (1046+ Happy families, 18, 10, 21) now has a white background like the other sections, instead of light grey.
- On Career, Channel Partner and Contact, where the strip follows a white section, the extra space above the numbers was removed,
  so the gap stays even (about 70–80px).

---

## Update 11 — floating contact button, project card logo bar

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103o`) · `assets/css/design-system.css`.

- **Floating contact button (all pages):** the same design as before, improved.
  - **Button:** a 56px blue circle with a deeper shadow and a small lift on hover. The chat icon turns smoothly into a close icon.
  - **Pills:** the two pills ("WhatsApp us" and "Call +91 8007-44-9944") are now the same width, slightly larger (52px tall, 38px icons) and slide in one after the other.
    On hover they lift slightly and the label turns green (WhatsApp) or blue (Call).
  - **Behaviour:** unchanged. It closes on a second tap, a tap outside or Esc, hides over the footer and while typing in a form on phones.
- **Project cards (home featured, ongoing):** the blurred glass behind the logos is kept. Its top edge now fades in over 20px,
  so the thin dark line across the photo above the logos no longer shows.

---

## Update 10 — Career page redesign

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103i`; `career.html` and `channel-partner.html` also have new markup) ·
`assets/css/design-system.css` · `assets/js/script.js`.

- **Intro:** "We are Hiring", its subheading and the text run the full width of the column (1196px). The subheading
  "Building trust, delivering excellence." is larger: 22px on laptops and desktops, 19px on phones and tablets (was 16–18px).
- **One centred column:** on laptops and desktops the Career page no longer runs edge to edge. The intro, the open positions and the
  form sit in one centred column up to 1196px wide, the same width as the card rows and the Channel Partner page.
- **Open positions, laptops and desktops (1024px+):** a list instead of the wide table, with a light blue header row in the brand's tint (Position · Location · Experience, in dark blue)
  and one row per job: the role, the location (pin icon), the experience (briefcase icon) and **Apply Now** on the right.
  The list has no outer border: the header is a rounded light blue bar, and the rows are separated by thin lines.
  On hover a row turns light blue, gets a blue bar on its left edge and a blue title, and its button fills in blue. Rows fade in one after another.
- **Open positions, tablets and phones:** cards, 2 per row on tablets and 1 on phones (the button is full width on phones). Each card shows the same details.
  (Version tag now `?v=20261103m`.)
  **Apply Now** still scrolls to the form and picks that position in the "Position" list.
  The S. No. column was dropped (to add a job, copy one `<li class="job-card">` block in `career.html` and add the role to the Position list).
- **Form and contact details:** the "Send Us Mail" form sits beside a soft grey "Get in Touch" panel with the address, email and phone.
  The form fields, their names and `forms/career.php` are unchanged.

---

## Update 9 — no underline bar on headings

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103h` only) · `assets/css/design-system.css`.

- The short blue bar under headings is removed everywhere: section titles on every page, card and service titles, form titles,
  legal page titles, and the "ABOUT US" label on the About page. Heading sizes, weights, colours and alignment are unchanged.
- The two short side lines beside "A Showcase of India's Most Sought-After Developments From" (NRI Corner, Home Fest tab, desktop only) are not underlines and were kept.

---

## Update 8 — "Sold out" chip on hover / tap

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103g`; `project.html` also has a small script) · `assets/css/design-system.css`.

- **Projects page, Completed Projects:** the red "Sold out" chip is hidden until the visitor shows interest in a card.
  - **Mouse:** it fades in when the pointer is over the card and hides when the pointer leaves.
  - **Phones and tablets (touch):** tapping a card shows its chip. Tapping the same card again, another card, or anywhere else hides it, so only one chip shows at a time.
  - **Keyboard:** it also shows while focus is inside a card. Screen readers still read "Sold out" on every card.
- The ongoing project chips ("Launched", "Launching soon") are unchanged.

---

## Update 7 — Channel Partner form below the intro

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103d` only) · `assets/css/design-system.css`.

- On laptops and desktops the Channel Partner page shows the intro ("Partner With Akruti" and its text) first, then the form below it,
  in one centred column up to 1196px wide, the same width as the card rows (it was intro and form side by side across the full width).
  The form is narrower than the intro: up to 880px wide on the same left edge, two fields per row (about 425px each), address box 96px tall,
  button unchanged. Phones and tablets were already stacked and are unchanged. Asset version tag is now `?v=20261103f`.

---

## Update 6 — About page back to the original design

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103c`; `about.html` also has new markup) ·
`assets/css/design-system.css` · `assets/css/style.css` · `assets/css/responsive.css` · `assets/css/pages/home.css` (old rules that clashed with these elements removed).

- **First section, as in the original:** "ABOUT US" with a short blue bar, the large Akruti logo, then the logo mark, a thin divider and the
  **21+ Years in the industry** counter (it counts up, and the mark flips in, as before). The text and the underlined **Contact Us →** link are on the right.
  The text is justified on wide screens (1280px and up) like the original, and left-aligned on smaller screens.
  The two columns sit in a centred block up to 1320px wide, as the original 1200px layout did. The "26+ projects" and "18L+ sq ft" fact rows were removed, since the text already says both.
  Sizes are kept close to the original: logo 300px, mark 110px, counter 70px (phones: 240px / 80px / 52px).
- **Second section, as in the original:** the text block is back to the original width (about 1190px on large screens) and justified. The logo is 250px again,
  and each founder's title fits on one line. Phones keep the narrow, left-aligned layout.
- The original long lines (about 150 characters per line on large screens) are kept because that is the original design.

---

## Update 5 — three cards a row, compact Services page

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103b`; `project.html` pagination back to 6) ·
`assets/css/design-system.css` · `assets/css/style.css` · `assets/css/responsive.css` · `assets/css/pages/our-services.css`.

- **Projects page:** three cards per row on every screen size again (no four-across), 6 completed projects per page (two rows of 3).
  The filters line up with the three-card row.
- **Our Services page, Explore Services:** on laptops and desktops the three services are one row of cards, in the same size
  and look as the home "Our Services" cards. Each card has a 380px photo in a 3:2 shape, then the title and its bar, then the text.
  Tablets and phones keep the stacked layout. On phones the service titles are now centred like their text.
- **Our Services page, Value Added Services:** photos are at most 480px wide (was 720px), next to a 560px text column. Each row is centred.

---

## Update 4 — compact cards

**Files changed in this round:** all 17 `.html` pages (version tag `?v=20261103`; `project.html` also has the pagination change) ·
`assets/css/design-system.css`.

Card designs are unchanged; only their size and spacing changed, and only on laptops and desktops (1024px and wider).
- **One card size on every page:** each card is at most **380px wide**, with an even **28px gap**, and each row of cards is centred.
  This covers the home featured projects, the home Our Services cards, the Projects page's ongoing and completed cards,
  and the project gallery photos.
- **Card shapes:** ongoing/featured cards 4:3 (380 × 285px). Completed cards have a 3:2 photo with a slightly tighter text area
  (380 × 411px). Our Services cards have a 3:2 photo.
- **Projects page:** three cards per row (see Update 5).
- **Alignment:** the Projects filters and the home "Featured projects" title and "View all projects" link now start and end on the same edges as the cards.
  The blue bar under "Pune's Popular Lifestyle Choices" now sits at the left, under the start of the title.

---

## Update 3 — image sizes, service logos

**Files changed in this round:** all 17 `.html` pages · `assets/css/design-system.css` · `assets/css/style.css` ·
`assets/css/responsive.css` · `assets/css/pages/our-services.css` · the 10 logos in `assets/images/services/logos/`.
Asset links now end in `?v=20261102c`.

1. **Images a size smaller on laptops and desktops** (page width and side space unchanged):
   - Home About photo: 760 × 507px max (was about 1060 × 756), shown with its card as one centred block.
   - Environmental Care photo and Our Services photo/text rows: photo max 720px wide in a 3:2 shape, centred with the text.
   - Value Added Services (Our Services page): photos max 720px, all the same 3:2 shape (the tall Lease Assist photo no longer runs 1200px high).
   - Home slider: a centred carousel up to 1320px wide, so the photo is about 565 × 353px (was 800 × 500).
   - Project cards, home service cards and completed project cards: 16:10 shape instead of 4:3 (about 340px tall instead of 408px).
   - Antaaya gallery: four photos in one row on desktops instead of 2 × 2.
   - NRI Corner panel photos: max 640px wide, lined up with the text and lists below them.
   - Footer world map: max 380px wide.
2. **Value Added Services logos.** The logo files had large empty margins, so they showed tiny.
   Each SVG is now cropped to the logo itself, and the logos show at 64px high on desktop
   (48px on phones) on the home slider and the Our Services page.

---

## Update 2 — desktop width, navbar, footer

**Files changed in this round:** all 17 `.html` pages · `assets/css/design-system.css` · `assets/css/style.css` ·
`assets/css/responsive.css` · `assets/css/pages/home.css` · `assets/css/pages/our-services.css` ·
8 photos in `assets/images/services/` and `assets/images/services/value-added/` (re-exported larger for the wider layout).
Asset links now end in `?v=20261102b` so browsers load the new CSS.

1. **Less side space on desktop.** One page frame for every section: content up to 1680px wide, with
   40px side space on laptops (1024–1439px) and 56px on desktops (1440px+). On a 1920px screen the side
   space is now 120px (was 360px). Header, sections, stats strip and footer all line up on the same edges.
   - Home, About, Projects, Services, NRI Corner, Career, Channel Partner, Contact and the project gallery sections were widened.
   - Our Services rows and About now split the frame into two equal columns (Channel Partner: see Update 7).
   - Long text keeps a readable line length (about 60–70 characters). The Redevelopment intro, legal pages and 404 stay a centred reading column.
   - Section layouts on phones and tablets are unchanged.
2. **Navbar.** From tablets up: 72px tall instead of 95px, logo 150px instead of 200px (phones unchanged at 70px / 120px).
   The logo and menu button sit on the page frame. The open menu keeps its size and now hangs right under the button.
3. **Footer.** The line under the logo is removed. Top row: logo on the left, Follow us buttons on the right.
   Below it: the world map with all link columns beside it (Find us, Quick links, Our projects), then the copyright bar.
   Laptops (1024–1279px) put Quick links under Find us and Projects so nothing wraps.
4. **World map on phones.** The map now shows on every screen size (above the link columns on phones and tablets).

---

## 1. How to upload

Upload the whole folder to the site root, replacing the old files.

| What | Files |
|---|---|
| **New** | `assets/css/design-system.css` · `assets/css/pages/` (16 files, one per page) · `CHANGES.md` (this file, optional) |
| **Changed** | all 17 `.html` pages (incl. `index.html`) · `assets/css/style.css` · `assets/css/responsive.css` · `assets/js/script.js` · 27 photos resized in `assets/images/projects/` and `assets/images/services/` |
| **Not touched** | `.htaccess`, `forms/*.php`, `includes/`, `brochures/`, `robots.txt`, `sitemap.xml`, `_unused/` |

- Every CSS/JS link carries `?v=20261102`, so visitors get the new files without clearing their cache.
- Form actions and field names are exactly the same as before, so the PHP handlers and emails keep working unchanged.
- Each page's old inline `<style>` block now lives in `assets/css/pages/<page>.css` (`index.html` keeps its small splash style inline).

---

## 2. Your change requests

### H4 — section titles
- One title style (`.ak-title`) on every page: same size scale (26–36px), weight 700, colour `#111` (white on dark sections), with the short blue bar under it.
- **Alignment kept as it was** on every page: titles that were centred are still centred, left ones are still left. I checked each against its section — none conflicted with the theme. The blue bar now follows the title's alignment (it used to sit left under centred titles on phones).
- Placement: one consistent gap around titles (bar 14px under the title, 32px before the content) so headings sit at the top of their section instead of floating.

### H6 — forms
- All six forms (Contact, Redevelopment, Career, Channel Partner, NRI Enquiry, NRI Home Fest) plus the brochure popup now use the **Redevelopment form pattern**: label above the field with a blue `*`, underlined fields, same field height, same select arrow, same file-upload button, same full-width Submit button.
- **Background is not copied** — each form sits on its own page's background (dark on Redevelopment, white elsewhere); text and line colours switch automatically for dark or light.
- Fixed in the same pass: `+91` drawn over the number (C6), consent text cut off (H12), 8px Submit label (C5), 16px fields so iPhones no longer zoom in.

### M1 — menu
- **Laptop/desktop/tablet:** the hamburger and the open menu keep the **same size and place** as before. Only readability was fixed, so the open menu is readable on every page (white legal pages included).
- **Phones only:** the menu opens full screen with large 56px-tall links, Contact moved to the end of the list, Call and WhatsApp buttons at the bottom, and the page behind no longer scrolls.

### L4 — 404 page: **kept**, and improved
Reasons to keep it:
1. `.htaccess` sends both **404 and 403 errors to `/404.html`**. Without the file, GoDaddy shows its own plain server error page — no logo, no menu, no way back.
2. The restructure moved and renamed many files (images, old page names). Old Google results, shared links and bookmarks that point to those addresses land on this page.
3. Blocked folders (`includes/`, `brochures/`, `_unused/`, hidden files) also answer with this page, so visitors never see a raw "Forbidden" screen.
4. It is marked `noindex`, so it never appears in Google results.

What changed on it: large outlined "404", a short message, Home and Projects buttons, a contact line, and the normal header and footer.

### Mobile pass
Checked every page at 320, 360, 375, 390, 414, 768, 820 and 1024px. Beyond the audit items:
- No page is wider than the screen at any width, and nothing moves sideways while sections animate in.
- One 16px side gutter on phones (24px tablet, 40px desktop) for every section, so text no longer touches the screen edge.
- Text never below 12px; body 16px; nothing justified on phones.
- Buttons, menu and footer links, tabs and form fields are at least 44px tall to tap (links inside paragraphs stay text-sized).
- One floating contact button (Call / WhatsApp) replaces the two fixed buttons that covered text, and it hides over the footer.
- Footer links sit in two columns on phones instead of one long column.
- NRI Corner: the tabs become a swipeable row of chips that starts on the gutter; the "Why attend?" block of the Home Fest tab was a picture of text (about 5px on a phone) and is now real text with icons.
- Redevelopment: intro, document list and process steps share one reading column at every width.

---

## 3. Audit items

| ID | Fix |
|---|---|
| C1 | Menu button always on screen — page width locked to the screen; reveal animations move vertically only. |
| C2 | Projects grid fits 1/2/3 columns automatically (no break between 769–1023px). |
| C3 | IGBC badge moved into a new "Project facts" panel beside the overview text. |
| C4 | Home hero headline scales 32–56px. |
| C5 | Legacy `.btn` rule scoped so the Contact Submit label is 16px everywhere. |
| C6 | Phone fields: padding follows the real width of the country code. |
| H1 | No justified paragraphs on phones; left-aligned with a comfortable line height. |
| H2 | Smallest text is 12px (labels); body is 16px. |
| H3 | One padding per section: 48px phone · 64px tablet · 80px desktop; fixed min-heights removed. |
| H4 | See section 2. |
| H5 | Hero photos get a soft dark overlay; logo and titles stay readable. |
| H6 | See section 2. |
| H7 | Tap targets 44px minimum (pagination, tabs, footer links, menu, filters). |
| H8 | One floating contact button. |
| H9 | Project page hero buttons in the new button style; ABT and Antaaya Villas galleries show a tidy "Photos coming soon" panel. |
| H10 | Tablet grids auto-fit, so no single card left alone on the last row. |
| H11 | New footer: brand + contact + quick links + projects, bottom bar with Privacy and Terms. |
| H12 | Custom consent checkbox, full text visible. |
| H13 | Stats use Montserrat (the font that loads). |
| M1 | See section 2. |
| M2 | Project filters have visible labels and equal widths. |
| M3 | Project cards: same image ratio, title, description and location rows. |
| M4 | Reading width limited to about 70 characters. |
| M5 | Colours adjusted to pass contrast (status chips, muted text, links on dark). |
| M6 | One `h1` per page; headings in order. |
| M7 | Copy and punctuation fixes that showed in the layout. |
| M8 | Redevelopment: one two-column document list, numbered process steps. |
| M9 | Career: clear heading, job table with Apply buttons that pre-select the role in the form. |
| M10 | About: facts column (founded, projects, area) and years calculated automatically. |
| M11 | Card photos resized to the size they are shown (images 9.8 MB → 3.8 MB for those 27 files); no stretched images. |
| M12 | No sideways jiggle while sections animate in. |
| L1 | NRI tabs line up with the page; active tab underlined in blue; chips on phones. |
| L2 | "Ctrl + scroll" map hint hidden on touch screens. |
| L3 | Inner page headers share one height and title size, with a short subtitle. |
| L4 | See section 2. |
| L5 | Disclaimer popup: left-aligned text, fade at the bottom, button always visible. |

**D18 (CSS clean-up):** design tokens and shared components live in `design-system.css`; old rules that fought them were removed. `!important` went from about 2,920 to about 1,450, and selectors for classes no page uses any more were dropped.

---

## 4. Measured before → after (16 pages × 12 screen widths)

| Check | Before | After |
|---|---|---|
| Pages wider than the screen on load | 17 | 0 |
| Menu button off-screen on load | 12 | 0 |
| Text under 12px | 505 | 0 |
| Tap targets under 40px (touch widths) | 2,826 | 280 (mostly inline text links in paragraphs) |
| Text below readable contrast | 50 | 9 (decorative outline of the 404 number) |
| Form fields that make iPhone zoom | 216 | 0 |
| Justified paragraphs on phones | 310 | 0 |
| Text in a font that never loads | 67 | 0 |
| Stretched images | 108 | 0 |
| Oversized image files | 166 | 0 |

---

## 5. Needs your input

- **Soft photos:** these are smaller than the space they fill on large screens; please send higher-resolution originals if you have them: `projects/antaaya/antaaya-gym.jpg`, `antaaya-interior.jpg`, `antaaya-original.jpg`, `home/green-environment.jpeg`, and the ABT gallery photos.
- **Numbers:** the Projects page header says **27 Happy communities**, while other pages say **26+ projects**. Please confirm which is right.
- **New copy to review:** the 404 message is new — edit freely. (The one-line subtitles under the inner page headers were removed in Update 13.)
- **Files no longer used** (left in place, safe to delete later): `assets/images/nri/nri-why-attend.png` (now real text) and the Antaaya Villas gallery images (gallery shows "Photos coming soon").
- **Not testable here:** Google Maps embeds and form emails could not be loaded in the test browser. Please check both on the live site, and do one pass on a real iPhone (Safari) and Android phone.
