# Product Requirements Document (PRD)
## G2G Tech Hub â€” Animated Single-Page Website + Blog CMS + Admin Panel

| Item | Detail |
|---|---|
| **Project** | G2G Tech Hub |
| **Official Website URL** | `https://www.g2gtechhub.com/` |
| **Version** | 2.3 â€” Full Consolidated Master PRD |
| **Target Platform** | Laravel 13 (PHP 8.3+, MySQL, Vite) |
| **Frontend & Motion** | Blade, HTML5, CSS3, Vanilla JS (Fetch API), GSAP + ScrollTrigger |
| **Approved Logo** | `storage/app/public/uploads/branding/g2g-wh-logo.png` (public URL: `/storage/uploads/branding/g2g-wh-logo.png`) |
| **Official Upload Path** | `storage/app/public/uploads/` (served via `/storage/uploads/...`) |
| **Execution Mode** | Strict Phase-by-Phase Development (See Section 13 & `AGENTS.md`) |

---

## 1. Project Objective & Scope

Build a modern, high-converting, **animation-rich single-page website** with a dedicated **Blog CMS** and **role-based Admin Panel** for **G2G Tech Hub**, using `https://www.g2gtechhub.com/` as the canonical URL and primary content source.

### In Scope
- Animated single-page homepage (`/`) with smooth section navigation.
- Dedicated Blog listing (`/blog`), category/tag archives, and article detail pages (`/blog/{slug}`).
- Custom role-based Admin CMS (`/admin`) featuring:
  - Dynamic **Heading Tag (`H1â€“H6`)** & **Paragraph** editors across sections and cards.
  - **Admin Hex Color Code Manager** (visual color picker + direct `#RRGGBB` input + live CSS variables) and multi-variant logo uploads.
  - Media library storing files in `storage/app/public/uploads/`, inline SEO with auto-fallbacks, AJAX leads with required phone + auto country code, native Excel (`.xlsx`) exports, CMS-driven SMTP/email templates, GA4 analytics, and SQL database backups.
- Custom branded error pages (`401`, `403`, `404`, `419`, `429`, `500`, `503`).

### Out of Scope
- Public user registration, customer login dashboards, payment gateways, or file attachments on public enquiry forms.

### Mandatory Verified Content Rule
- **Source of Truth:** Use the verified copy published on `https://www.g2gtechhub.com/` (documented in Section 2) as the baseline database seed content.
- **Zero Fabrication:** Do not invent company claims, awards, client counts, testimonials, street addresses, phone numbers, email addresses, or social URLs.
- Preserve the meaning and wording of the live site; leave unverified contact/social fields blank in settings for admin confirmation.

---

## 2. Verified Live Content & Website Architecture (`https://www.g2gtechhub.com/`)

### 2.1 Public Routes
- `GET /` â€” Single-page animated homepage
- `GET /blog` â€” Published blog listing (paginated)
- `GET /blog/category/{slug}` â€” Category archive
- `GET /blog/tag/{slug}` â€” Tag archive
- `GET /blog/{slug}` â€” Blog detail view
- `POST /contact` â€” AJAX contact/enquiry submission endpoint (JSON response)
- `GET /sitemap.xml` â€” Dynamic XML sitemap
- `GET /robots.txt` â€” CMS-configurable robots rules

### 2.2 Homepage Sections & Verified Baseline Copy

1. **Sticky Header / Navigation**
   - Brand Logo: `G2G Tech Hub` (default `storage/app/public/uploads/branding/g2g-wh-logo.png`, or CMS-uploaded logo from `storage/app/public/uploads/branding/`, displayed on a clean light/white header surface)
   - Links: `Home`, `About`, `Services`, `Why us`, `Process`, `FAQs`, `Contact` (plus `Blog` link when blog posts are published)
   - Primary CTA: `Start a conversation â†—`

2. **Hero Section**
   - Eyebrow: `GOREGAON TO GLOBAL - MUMBAI BASED`
   - Default Heading (`H1`, tag editable `H1â€“H6` in CMS): `Your business, grown online by a team that works with you.`
   - Supporting Paragraph (editable in CMS): `From Goregaon to Global, we are a team of digital professionals who help businesses grow through smart digital marketing and effective website solutions. You work directly with the people doing the work.`
   - CTAs: `Start a conversation â†—` | `See what we do`

3. **Capabilities / Service Ticker**
   - Tagline: `INDEPENDENT THINKING. CONNECTED EXECUTION.`
   - Marquee Items: `Digital marketing` â€¢ `Performance marketing` â€¢ `Website design` â€¢ `Website development`

4. **About G2G Tech Hub (`ABOUT G2G DIGITAL SERVICES`)**
   - Default Heading (`H2`, tag editable `H1â€“H6` in CMS): `A team, not a faceless organisation.`
   - Intro Paragraph: `G2G Tech Hub is a team of digital professionals offering digital marketing, website design and website development. We bring together creative thinking, technical skill and marketing strategy to help your business strengthen its online presence and reach its growth goals.`
   - **Our story:** `Our name carries our direction. G2G stands for Goregaon to Global: our roots are in Goregaon, and we believe a business of any size can reach further when its digital presence is built with care. Every project we take on is shaped by that idea.`
   - **How we work:** `We keep things personal and practical. You talk to the people planning, designing and building your project, we explain our choices in plain language, and we focus on what will actually help your business.`
   - **3 Core Pillars:**
     - `COLLABORATION`: `Marketing, design and development sit together in our team, so your project moves as one piece instead of passing between desks.`
     - `PERSONAL ATTENTION`: `Your business gets our focus, and your questions get answered by the people working on your project.`
     - `PRACTICAL SOLUTIONS`: `We recommend what fits your goals and your budget, and we keep the work clear and hands-on.`

5. **Our Services (`OUR SERVICES`)**
   - Default Heading (`H2`, tag editable `H1â€“H6` in CMS): `Everything your business needs to be found, trusted and chosen online.`
   - Intro Paragraph: `Pick one service or bring several together. Our team plans them around your goals so each piece supports the next.`
   - **01 â€” Digital Marketing:** `We help your business reach the right people and turn attention into enquiries.`
     - Items: `Search Engine Optimisation (SEO)`, `Social Media`, `Paid advertising campaigns`, `Content and email marketing`, `Graphic Design`, `Performance tracking and reporting`
   - **02 â€” Website Design:** `We design websites that look right, read clearly and guide visitors toward getting in touch or buying.`
     - Items: `Layouts planned around your customers`, `Mobile-friendly design`, `Clear structure and messaging`, `Visuals that match your brand`, `Wordpress Website Design`
   - **03 â€” Website Development:** `We build fast, reliable websites that are easy to manage and ready to grow with your business.`
     - Items: `Business and portfolio websites`, `Online stores`, `Landing pages`, `Custom features and integrations`, `Speed, security and maintenance`
   - **04 â€” Creative Solutions:** `We support your brand with the creative work that keeps your marketing and website consistent.`
     - Items: `Social media creatives`, `Banners and ad visuals`, `Brand-focused graphics`
   - Section Bottom Prompt: `Not sure which service fits? Tell us about your business and we will suggest a starting point.` -> CTA: `Talk to our team â†—`

6. **Why Work With Us (`WHY WORK WITH US`)**
   - Default Heading (`H2`, tag editable `H1â€“H6` in CMS): `Work directly with the people building your growth.`
   - Paragraphs: `Handing your online presence to a large, impersonal organisation can feel like talking to a ticket queue. With our team, you know who is working on your project and you can reach them.` / `Your business is not one account among hundreds. It is the project our team is working on.` -> CTA: `Work with our team â†—`
   - **6 Differentiators:**
     - `A Dedicated Team`: `Your project gets the focus of a small group that knows your business, not a rotating cast.`
     - `Direct Communication`: `Ask a question and the person who is doing the work answers it.`
     - `Strategy and Craft Together`: `Marketing thinking and technical skill are in the same team, so your website and your campaigns work toward the same goal.`
     - `Practical, Honest Advice`: `We suggest what fits your goals and budget, and we say so when something is not needed.`
     - `Plain Language`: `We explain what we are doing and why, without jargon.`
     - `Built to Grow`: `We plan your website and marketing so you can add to them as your business develops.`

7. **Our Process (`OUR PROCESS`)**
   - Default Heading (`H2`, tag editable `H1â€“H6` in CMS): `A clear path from first conversation to ongoing growth.`
   - Intro Paragraph: `We keep every project simple to follow. You always know what is happening, what comes next and what we need from you.`
   - **5 Steps:**
     - `01 Discover`: `We start by listening. We learn about your business, your customers, your goals and what you already have online.`
     - `02 Plan`: `We turn what we learned into a clear plan: what we will do, in what order, and how we will know it is working.`
     - `03 Design and build`: `Our team creates your website, campaigns and creatives, and shares progress with you along the way so you can give feedback early.`
     - `04 Launch`: `We check the details, go live, and make sure everything works as it should.`
     - `05 Optimise`: `We review how things are performing, learn from the data, and keep improving your website and marketing.`
   - Section Bottom Prompt: `Ready to begin with step one?` -> CTA: `Book a discovery conversation â†—`

8. **FAQs (`GOOD TO KNOW`)**
   - Default Heading (`H2`, tag editable `H1â€“H6` in CMS): `Questions we hear often.`
   - Subtext: `A few helpful answers before we get started.` | `Still have a question? Talk to us â†—`
   - **Verified Q&As:**
     1. *What does G2G Tech Hub do?* â€” `We are a team of digital professionals offering digital marketing, website design and website development. We also support your brand with creative work such as social media creatives and ad visuals.`
     2. *Who will I be working with?* â€” `You work directly with our team. The people who plan, design and build your project are the people you speak to.`
     3. *Do I need to know about digital marketing or websites before we start?* â€” `No. We explain things in plain language and guide you through each decision.`
     4. *Can I choose just one service?* â€” `Yes. You can start with a website, a marketing campaign or a creative project, and add more when you are ready.`
     5. *How much will it cost, and how long will it take?* â€” `It depends on what your business needs. After we understand your goals, we share a clear plan with the scope, timeline and cost before work begins.`
     6. *Will my website work on phones?* â€” `Yes. We design and build websites to work well on phones, tablets and computers.`
     7. *Will you keep helping after launch?* â€” `Yes. Optimisation is part of how we work, and we can keep supporting your website and marketing as your business grows.`
     8. *How do I get started?* â€” `Send us a short message about your business and what you would like to achieve. We will get back to you to talk through the next steps.`

9. **Blog Preview**
   - Displays the latest 3 published blog posts (featured image, category badge, publish date, title, excerpt, and read-more link). Gracefully hides or shows an editorial placeholder if zero posts are published yet.

10. **Contact Section (`CONTACT G2G TECH HUB`)**
    - Default Heading (`H2`, tag editable `H1â€“H6` in CMS): `Let us talk about your business.`
    - Intro Paragraph: `Tell us what you are working on and where you want to take it. Our team will get back to you personally.`
    - Location label: `Goregaon, Mumbai`
    - Form Fields:
      - `Your name` (**required**)
      - `Email address` (**required**)
      - `Phone number` (**required**) with **auto-detected international country dial code** (`+91`, `+971`, `+1`, `+44`, `+61`, `+65`, `+966`, `+974`, `+968`, `+49`, `+33`, `+27`, etc.) and manual selector override
      - Honeypot field (`Leave this field empty`)
      - `Service you are interested in` (`Not sure yet`, `Digital marketing`, `Performance marketing`, `Website design`, `Website development`, `Creative solutions`)
      - `Tell us about your business` (**required**)
      - Submit Button: `Send my enquiry â†—`
      - Privacy Note: `Your details are only used to respond to your enquiry.`

11. **Footer**
    - Brand: `G2G Tech Hub` â€” `G2G Tech Hub. Goregaon to Global. A team of digital professionals helping businesses grow online.`
    - Explore Links: `About`, `Services`, `Why us`, `Process`, `FAQs`, `Contact` (plus `Blog`)
    - Get in Touch: `Goregaon, Mumbai` (plus verified email/phone/social links once added in CMS)
    - Bottom Bar: `Â© 2026 G2G Tech Hub. All rights reserved.` | `Back to top â†‘` | `GOREGAON â€¢ GLOBAL`

---

## 3. Design, Branding, Hex Color Manager & Animation System (Mandatory)

### 3.1 Animation Stack & Choreography
Animations are a core visual requirement for G2G Tech Hub to deliver a modern, polished digital-agency experience without sacrificing speed or readability.
- **Primary Engine:** **GSAP (GreenSock Animation Platform) + ScrollTrigger** paired with hardware-accelerated **CSS3 transitions/keyframes**.
- **Required Motion Sequences:**
  - **Hero Entrance:** Staggered headline, subtext, and CTA reveal on initial page load with subtle ambient visual motion.
  - **Sticky Header Transition:** Smooth backdrop blur, height compaction, and active-section scroll-spy highlighting.
  - **Infinite Capability Ticker:** Seamless horizontal marquee (`INDEPENDENT THINKING. CONNECTED EXECUTION.` & service tags) that pauses smoothly on hover.
  - **Scroll-Triggered Staggered Reveals:** Smooth `opacity` + `translateY` entrances for About pillars, Service cards (`01â€“04`), and *Why Work With Us* cards.
  - **Interactive Card Micro-Interactions:** Subtle hover elevation, border accent glow (`--g2g-accent` / `--g2g-secondary`), and lightweight desktop pointer tilt.
  - **Process Timeline Progression:** Scroll-linked progress bar/step highlight across steps `01 Discover` through `05 Optimise`.
  - **Smooth FAQ Accordions:** Smooth height/opacity expansion with rotating `+` / `Ã—` indicators.
  - **Smooth Anchor & Back-to-Top Scroll:** Smooth scrolling to section anchors without scroll-jacking.

### 3.2 Animation Performance & Accessibility Guardrails
- Animate only GPU-composited properties (`transform`, `opacity`) to maintain 60fps and `CLS <= 0.1`.
- Simplify or disable heavy parallax/tilt effects on touch/mobile viewports.
- Strictly honour `@media (prefers-reduced-motion: reduce)` by disabling motion and rendering all content immediately.
- **Progressive Enhancement:** Every section, image, link, and form must remain 100% readable and usable if JavaScript fails.

### 3.3 Dynamic Branding, Logos & Admin Hex Color Code Manager
Configure via CMS Settings (`/admin/settings` -> **Branding & Theme**) without editing CSS or Blade files:

- **Logo Variants (Uploaded logos stored in `storage/app/public/uploads/branding/`):**
  - **Primary Header Logo:** Approved existing logo `storage/app/public/uploads/branding/g2g-wh-logo.png` (designed with deep navy typography and gold/blue globeâ€”best displayed on clean white/light header surfaces).
  - **Light Footer Logo:** Optional light/white-text variant for dark footer backgrounds (or light footer surface option).
  - **Admin Sidebar Logo & Admin Login Logo:** Approved existing logo `storage/app/public/uploads/branding/g2g-wh-logo.png` on a light card background.
  - **Email Header Logo:** PNG format for broad email client compatibility.
  - **Favicon:** `512 Ã— 512 px` source image.

- **Admin Hex Color Code Controls:**
  - Provide both a visual **Color Picker** (`<input type="color">`) and a direct **Hex Code text input** (`#RRGGBB` validated) for every color slot.
  - **Default Brand Palette (derived directly from `g2g-wh-logo.png`):**

| Color Slot Key | Label | Default Hex | Role |
|---|---|---:|---|
| `primary_color` | Primary Brand Blue | `#0A4D9B` | Primary buttons, active navigation states, key icons |
| `primary_dark_color` | Deep Navy Dark | `#041E42` | Headings, dark badges, primary button hover |
| `secondary_color` | Electric Globe Blue | `#1E88E5` | Subtle gradients, border highlights, motion accents |
| `accent_color` | Brand Gold | `#FFA000` | Secondary CTAs, ticker accents, active step highlights |
| `accent_hover_color` | Warm Amber Hover | `#E67E00` | Gold button hover & active states |
| `header_bg_color` | Header Background | `#FFFFFF` | Sticky navigation bar background (ensures sharp logo contrast) |
| `header_text_color` | Header Text | `#041E42` | Navigation link text |
| `footer_bg_color` | Footer Background | `#041E42` | Footer surface background |
| `footer_text_color` | Footer Text | `#FFFFFF` | Footer text & links |
| `body_bg_color` | Page Background | `#FFFFFF` | Main page canvas |
| `surface_alt_color` | Alternate Section Surface | `#F4F7FB` | Soft ice-blue alternating section background |
| `heading_color` | Heading Text | `#041E42` | `H1â€“H6` headings |
| `body_text_color` | Body Paragraph Text | `#1E293B` | Readable paragraph copy |

  - **Admin UX & Technical Rules:**
    - Include a real-time button/card preview inside `/admin/settings` and a WCAG contrast warning if low-contrast combinations are chosen.
    - Provide a one-click **Reset to Default Logo Colors** button.
    - Inject saved hex codes dynamically into public Blade layouts via `:root` CSS custom properties (`--g2g-primary`, `--g2g-primary-dark`, `--g2g-secondary`, `--g2g-accent`, `--g2g-accent-hover`, etc.) with automatic cache invalidation on save.

---

## 4. Admin Panel, RBAC Roles & CMS Navigation

Protect `/admin` behind session authentication, rate limiting (`throttle:5,1`), and role policies. No public registration or public forgot-password routes; admin username/password changes require current-password verification and revoke other active sessions.

### 4.1 User Roles
1. **Super Admin:** Full system access, users/roles, global settings, branding/colors, SMTP, SQL backups, and all content modules.
2. **Editor / Content Manager:** Manage homepage sections, heading tags, paragraphs, services, Why Us, process steps, FAQs, blog posts/categories/tags, media library, and inline SEO. No access to SMTP secrets, SQL backups, or user roles.
3. **Enquiry Manager:** View, search, filter, update status, add internal notes, and export enquiries. No access to website content or system settings.

### 4.2 Admin Navigation Structure
- **Overview:** Dashboard (Total/New/In-Progress/Today/Monthly enquiries, service-wise lead counts, recent enquiries, published vs. draft posts, failed email alerts).
- **Content:** Homepage Sections, About Section, Services, Why Us, Process Steps, FAQs, Blog Posts, Blog Categories, Blog Tags, Media Library, Navigation & Footer Menus.
- **Leads:** All Enquiries, Archived Enquiries, Trash (Soft-Deleted), Enquiry Export (`.xlsx` / `.csv`).
- **Communication:** Email Templates, Email Logs (with retry).
- **SEO & Routing:** Global SEO Defaults, 301 Redirect Manager, `robots.txt` Editor.
- **Settings (Super Admin):** General Info, Branding & Theme Colors, Contact & Location, Social Links, SMTP & Recipients, Analytics (GA4), CAPTCHA & Spam Protection.
- **System (Super Admin):** SQL Database Backups, Activity Logs, Users & Roles, My Account, Logout.

---

## 5. Dynamic Heading Tags (`H1â€“H6`), Paragraphs & Form Controls (Mandatory)

Admins must be able to manage both the **text content** and **semantic HTML heading levels** across the website directly from the Admin Panel without editing Blade or HTML templates.

### 5.1 Dynamic Heading Tag & Paragraph Controls
- **Heading Tag Selector (`H1` to `H6`):** Every editable section, sub-block, and service card in the Admin Panel must provide a dropdown (`H1`, `H2`, `H3`, `H4`, `H5`, `H6`) alongside its Heading Text input so the admin can change which HTML heading tag renders on the frontend while keeping consistent visual styling via CSS classes.
  - *SEO Guardrail:* Display a non-blocking warning in the admin panel if more than one `H1` tag is configured on the same page.
- **Editable Paragraphs & Multi-Paragraph Blocks:** Admins can edit all section intro paragraphs, story/working-approach paragraphs, card descriptions, and footer descriptions via dedicated textareas or the WYSIWYG rich-text editor (supporting multi-paragraph `<p>` blocks, bold/italic emphasis, lists, and links).

### 5.2 Standard Field Mapping & Rich Text Editor (WYSIWYG)
- **Field Mapping:** Single-line inputs (eyebrows, headings, button labels, alt text), Heading Tag dropdowns (`H1â€“H6`), Hex Color pickers + text boxes, Textareas (short paragraphs, excerpts, meta descriptions), WYSIWYG Rich Text Editors (formatted paragraphs & blog articles), URL/Email pickers, Date/Time pickers (scheduled publishing), Toggles (publish/noindex), and Repeater fields (FAQs, process steps, service bullet items).
- **Rich Text Editor (Tiptap):** Tiptap is the approved editor, using open-source MIT-licensed `@tiptap/core`, `@tiptap/pm`, `@tiptap/starter-kit`, `@tiptap/extension-table`, and `@tiptap/extension-image`, all at version `3.35.1`. Integrate it with Vanilla JavaScript and Laravel Blade through the existing Vite build. Self-host all editor assets; do not use an external CDN, Tiptap Cloud, or paid Tiptap Pro services or extensions. Load editor assets only on relevant authenticated admin editing pages.
  - Provide a custom toolbar supporting paragraphs (`<p>`), H2-H6 body headings where appropriate, bold, italic, underline, ordered and unordered lists, blockquotes, horizontal rules, internal and external links, tables, undo, redo, and clean paste from Word/Google Docs.
  - Phase 3 permits URL-based image nodes with alt text. Do not implement image uploads, a file picker, or Media Library functionality in Phase 3. Media Library integration belongs to Phase 4.
  - The selected Tiptap packages and version are approved above. Verify the official license, current version, compatibility, and peer dependencies of any additional package or extension before proposing it; any additional dependency requires separate explicit approval. Do not use paid Tiptap Pro or Cloud services.
  - **Server-Side HTML Sanitisation:** Use Symfony Html Sanitizer `7.4.25`, with Composer-resolved `masterminds/html5` `2.12.0`. Define an explicit allowlist of permitted HTML elements and attributes. Permit `http`, `https`, and `mailto` links plus relative links; permit `http` and `https` media URLs plus relative media URLs. Reject other and dangerous URL schemes. Sanitize rich-text HTML server-side before storage and before public rendering; strip scripts, iframes, inline event handlers, and other unsafe markup. Validate link and image URLs. Render stored content safely and never trust editor-generated HTML.

---

## 6. Media Library, Official Storage Path & Image Standards

### 6.1 Official Image Storage Architecture
- **Primary Storage Directory:** All CMS-uploaded images MUST be stored inside **`storage/app/public/uploads/`** using Laravel's `public` filesystem disk (`FILESYSTEM_DISK=public`), exposed publicly via `php artisan storage:link` at `/storage/uploads/...`.
- **Subfolder Organization:**
  - `storage/app/public/uploads/media/YYYY/MM/` â€” Blog thumbnails, hero banners, service visuals, and general content images.
  - `storage/app/public/uploads/branding/` â€” Admin-uploaded Header, Footer, Admin, Login, Email logos, and Favicons.
  - `storage/app/public/uploads/branding/g2g-wh-logo.png` â€” Approved existing logo served through the public storage link.
  - `storage/app/private/backups/` â€” Private SQL database dumps (outside public webroot).
- **Database Path Convention:** Store clean relative paths (e.g., `uploads/media/2026/11/hero-banner.webp`) in the `media` table and render via `asset('storage/' . $media->path)`.

### 6.2 Image Dimension Guide & Validation
Every image upload field must display recommended dimensions, aspect ratio, allowed formats (`JPG, JPEG, PNG, WebP`; `SVG` restricted to trusted logo slots), and max file size (`10 MB` default, configurable).

| Asset Role | Recommended Size | Aspect Ratio |
|---|---:|---:|
| Homepage Hero (Desktop) | 1920 Ã— 1080 px | 16:9 |
| Homepage Hero (Mobile optional) | 1080 Ã— 1350 px | 4:5 |
| Inner / Blog Header Banner | 1920 Ã— 600 px | 16:5 |
| Service / Category Thumbnail | 800 Ã— 600 px | 4:3 |
| Content Image | 1200 Ã— 800 px | 3:2 |
| Blog Featured Thumbnail | 1200 Ã— 675 px | 16:9 |
| Social Sharing (OG / Twitter) | 1200 Ã— 630 px | ~1.91:1 |
| Favicon Source | 512 Ã— 512 px | 1:1 |
| Header / Footer / Admin / Email Logos | SVG preferred (PNG for Email / `g2g-wh-logo.png`) | Original ratio |

- Validate actual MIME type and binary content server-side.
- Generate WebP variants and responsive sizes (`srcset`) while preserving original uploads inside `storage/app/public/uploads/`.
- Warn (non-blocking) if uploaded dimensions differ from recommended sizes.
- Track media usage across sections/posts; prevent deletion of assets in active use until replaced.

---

## 7. Blog CMS

- **Listing (`/blog`):** Published posts only, pagination, category/tag filters, optional search, featured image, title, excerpt, category badge, reading time, publish date, and CTA.
- **Detail (`/blog/{slug}`):** Breadcrumbs, configurable heading (`H1` default), featured/header image, author, publish/updated dates, category & tags, auto-generated Table of Contents (from `H2/H3` headings), sanitized rich-text body, related posts, social share links, and inline contact CTA.
- **Workflow:** `Draft`, `Scheduled` (auto-published via Laravel Scheduler), `Published`, and `Archived` statuses, plus authenticated admin draft preview.

---

## 8. Integrated Inline SEO Management & Structured Data

SEO controls must sit **inline inside every Page Section, Service, Category, and Blog Post editor** (WordPress-style), backed by Global SEO Defaults in Settings.

- **Smart Auto-Fallbacks:** If blank, Meta Title defaults to `Item Title | G2G Tech Hub`, Meta Description defaults to Excerpt/Summary, Canonical defaults to `https://www.g2gtechhub.com/...`, and OG Image defaults to Featured/Header image or Global Social Fallback.
- **Manual Override Lock & Reset:** Manually saved SEO values are never overwritten on subsequent content edits; provide a one-click **Reset to Default** button.
- **Editor Assistance:** Live Google search snippet preview (desktop/mobile), social card preview, character counters, SEO checklist, duplicate title/description warnings, and heading hierarchy check (`H1â€“H6`).
- **Technical SEO & JSON-LD Schema:**
  - Auto-create **301 Redirects** when published slugs change + manual Redirect Manager.
  - Dynamic `/sitemap.xml` (published, canonical, `index` URLs only under `https://www.g2gtechhub.com/`).
  - Editable `/robots.txt` with safe defaults.
  - Valid JSON-LD structured data strictly from visible verified content: `Organization` / `ProfessionalService`, `WebSite`, `WebPage`, `BlogPosting`, `BreadcrumbList`, and `FAQPage`.

---

## 9. AJAX Contact Form, Auto Country Code, CAPTCHA & Lead Management

### 9.1 Public AJAX Form & Required Phone + Auto Country Code
- **Required Fields:** Full Name (`required`), Email Address (`required`), **Country Dial Code + Phone Number (`required`)**, and Business Message (`required`).
- **Automatic Country Code Detection:**
  - Automatically pre-select the visitor's country dial code on page load using browser timezone/locale (`Intl.DateTimeFormat().resolvedOptions().timeZone` / `navigator.language`) and/or lightweight geo-IP hint, with **`+91` (India)** as the default fallback.
  - Keep the country code dropdown interactive so users can manually switch to any supported country code (`+91`, `+971`, `+1`, `+44`, `+61`, `+65`, `+966`, `+974`, `+968`, `+49`, `+33`, `+27`, etc.).
  - Validate both client-side and server-side that the phone number is non-empty and matches valid digit length rules (`7â€“15` digits).
- **AJAX Submission (`POST /contact`):**
  - Submit via `Fetch API` without page reload.
  - Show loading state, disable submit button during processing to prevent duplicate submissions, preserve user inputs and selected country code on validation errors, refresh CAPTCHA tokens automatically, and display a confirmation message with a **Unique Enquiry Reference ID** (e.g., `G2G-2026-0001`).
- **Database-First Reliability:** Save validated enquiries to MySQL *before* queuing email notifications.
- **Attribution Tracking:** Automatically capture `source_page_url`, `utm_source`, `utm_medium`, `utm_campaign`, submission timestamp, and IP/User-Agent metadata.

### 9.2 CAPTCHA & Anti-Spam
- CMS-configurable toggle supporting **Google reCAPTCHA v3** (default, min score `0.5`), **reCAPTCHA v2**, or **Cloudflare Turnstile**.
- Store Site Key and encrypted masked Secret Key; verify tokens server-side.
- Rate limiting, CSRF protection, and honeypot (`website` / blank field) remain active even if CAPTCHA is disabled.

### 9.3 Admin Enquiry Manager & Native Excel (`.xlsx`) Export
- Search by reference, name, email, or phone; filter by service, date range, read/unread state, and status (`New`, `In Progress`, `Contacted`, `Converted`, `Closed`, `Spam`).
- Support internal admin notes, status history logs, bulk status updates, **Soft-Delete (Trash/Restore)**, and password-confirmed permanent deletion.
- **Native `.xlsx` Export (Mandatory):** Export all, filtered, or selected enquiries to a formatted `.xlsx` spreadsheet (and optional `.csv`) with frozen header rows, auto-filters, country code & phone numbers formatted as text to preserve `+` and leading zeros, and formula-injection sanitization.

---

## 10. CMS-Driven SMTP, Multi-Recipient Routing & Email Templates

- **Admin SMTP Settings:** Configure SMTP host, port, encryption (`TLS`/`SSL`), username, encrypted masked password, From Name, From Email, Reply-To, and a **Send Test Email** button in `/admin/settings`.
- **Multiple TO, CC & BCC Recipients:** Super Admins can add, edit, validate, and deduplicate multiple `TO`, `CC`, and `BCC` addresses for internal enquiry notifications (never exposed to visitors).
- **Dual Queued Emails:** Dispatch two independent queued jobs per enquiry:
  1. *Admin Notification Email* (lead details including full country code + phone, source/UTM info, and authenticated `/admin` link).
  2. *Customer Acknowledgement Email* (branded confirmation with reference ID and verified company details).
- **Editable Templates & Email Logs:** Edit subject lines and responsive HTML/plain-text bodies using safe placeholders (`[Customer Name]`, `[Phone]`, `[Reference]`, `[Service]`, `[Message]`, `[Company Name]`) without allowing PHP/Blade execution. Log every send attempt (`Queued`, `Sent`, `Failed`) in **Email Logs** with manual **Retry**.

---

## 11. Google Analytics 4, SQL Backups & Error Pages

- **GA4 Analytics:** Configure Measurement ID (`G-XXXXXXXXXX`) and toggle in CMS Settings. Track `generate_lead` (once per successful AJAX enquiry), CTA clicks, and contact clicks. **Zero-PII Rule:** Never pass names, emails, phones, or message text to GA4.
- **SQL Database Backup Module (`/admin/backups`):** Super Admins can generate on-demand `.sql` or compressed `.sql.gz` dumps stored in private storage (`storage/app/private/backups/`) outside `public/`, view backup history/size, and download or delete backups after **current-password verification**. (No live restore button in CMS.)
- **Custom Branded Error Pages:** Branded views for `401`, `403`, `404`, `419`, `429`, `500`, and `503` returning clean JSON on AJAX requests and degrading gracefully without DB access.

---

## 12. Database Schema Overview

Core MySQL tables (InnoDB, foreign keys, indexes, UTC timestamps):
- `users`, `roles`, `permissions`, `role_user`
- `homepage_sections` (includes `eyebrow`, `heading`, `heading_tag` [`h1`â€“`h6`], `subheading`, `body_paragraphs` / `rich_content`, `cta_label`, `cta_url`, `sort_order`, `is_active`)
- `services` (includes `title`, `heading_tag` [`h2`â€“`h6`], `description`, `bullet_items`, `sort_order`, `is_active`)
- `why_us_items`, `process_steps`, `faqs` (each supporting editable heading tags `h2`â€“`h6` and paragraph/rich-text content)
- `posts`, `categories`, `tags`, `post_tag`
- `media` (stores relative path under `uploads/...`), `media_usages`
- `enquiries` (with required `country_code` + `phone`), `enquiry_notes`, `enquiry_status_histories`
- `email_templates`, `email_recipients`, `email_logs`
- `seo_metadata` (polymorphic), `redirects`
- `menus`, `menu_items`, `site_settings` (stores branding logos & hex color codes under `group = 'branding'`)
- `database_backups`, `activity_logs`, `jobs`, `failed_jobs`

---

## 13. Phased Development Roadmap (Execute Sequentially)

1. **Phase 1 â€” Foundation & RBAC:** Configure `.env` (`g2g_techhub` MySQL), run `php artisan storage:link` and create `storage/app/public/uploads/`, build core migrations (`users`, `roles`, `role_user`, `site_settings`, `activity_logs`), seed default brand hex color codes (`#0A4D9B`, `#041E42`, `#1E88E5`, `#FFA000`, `#E67E00`, etc.) and use the approved logo `storage/app/public/uploads/branding/g2g-wh-logo.png`, configure role middleware, login/logout (no public registration), and base `/admin` layout.
2. **Phase 2 â€” Static HTML & GSAP Animation Prototype:** Build responsive static HTML/CSS/JS templates using exact Section 2 copy, **brand palette from `g2g-wh-logo.png`**, **required phone + auto country code JS**, and **GSAP + ScrollTrigger** animations; verify across mobile (`320pxâ€“430px`), tablet, and desktop before Blade integration.
3. **Phase 3 â€” Blade Integration & Core CMS:** Convert approved animated prototype to Blade with dynamic `:root` CSS color variables, seed verified `https://www.g2gtechhub.com/` content, and build CRUD editors (with **Heading Tag `H1â€“H6` selectors**, paragraph editors, and WYSIWYG + HTML sanitiser) for Homepage Sections, Services, Why Us, Process, FAQs, and Menus.
4. **Phase 4 â€” Media Library (`storage/app/public/uploads/`), Logos & Hex Color Manager:** Build image upload manager storing files in `storage/app/public/uploads/` (dimension guide, MIME validation, WebP generation, usage tracking), multi-variant logo manager, and the **Admin Hex Color Code Manager** (dual color picker + `#RRGGBB` input, live preview, contrast warning, and Reset to Defaults).
5. **Phase 5 â€” Blog CMS & Inline SEO:** Build Blog CRUD, categories/tags, scheduled publishing, inline SEO controls (auto-fallbacks + manual override locks), live snippet previews, JSON-LD schema, `/sitemap.xml`, and 301 redirects.
6. **Phase 6 â€” AJAX Leads, `.xlsx` Export & SMTP Engine:** Build AJAX contact form (with required phone & auto country code), CAPTCHA verification, UTM tracking, Enquiry Manager (Trash/Restore + native `.xlsx` export), CMS SMTP, multi-recipient `TO/CC/BCC`, editable email templates, and Email Logs.
7. **Phase 7 â€” GA4, SQL Backups & Error Pages:** Integrate zero-PII GA4 tracking, password-protected SQL backup module (`storage/app/private/backups/`), and custom branded error pages (`401â€“503`).
8. **Phase 8 â€” Final QA & Production Launch:** Section-by-section comparison with `https://www.g2gtechhub.com/`, security/accessibility/Core Web Vitals audit, and production deployment.

