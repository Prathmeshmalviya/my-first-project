# G2G Tech Hub – Complete Laravel Development Prompts

**Project:** G2G Tech Hub  
**Framework:** Laravel 13  
**Environment:** Windows + WAMP  
**Project Path:** `C:\wamp64\www\my-first-project`  
**Development Method:** VS Code + Codex  
**Development Phases:** 8

---

# Important Instructions – Apply to Every Phase

Before starting any phase, Codex must:

1. Read the complete `AGENTS.md`.
2. Read the complete `PRD-G2G-Tech-Hub.md`.
3. Follow Laravel Boost guidelines and Laravel 13 conventions.
4. Inspect the existing project structure and implementation.
5. Follow the exact approved brand identity, content and requirements.
6. Preserve existing working functionality.
7. Avoid unnecessary dependencies.
8. Use secure, maintainable and modular code.
9. Never invent business information, contact details, testimonials, client counts or social media URLs.
10. Do not start the next phase without explicit user approval.

## Global Safety Rules

- Never use `migrate:fresh`, `migrate:refresh` or `db:wipe`.
- Never delete existing user data or database records without explicit approval.
- Never overwrite existing files without inspecting their contents.
- Never expose `.env` credentials, API keys, SMTP passwords or secrets.
- Never install packages without checking existing dependencies and obtaining approval where required.
- Never silently skip failed tasks.
- Do not change unrelated project files.
- Do not start work outside the approved phase.
- Run appropriate tests and report actual results.
- Stop after each phase and wait for approval.

---

# PHASE 1 – Foundation & RBAC

**Objective:** Establish the secure Laravel foundation, administrator authentication, role-based access control, site settings, activity logging and storage configuration.

## Codex Prompt

You have approval to complete Phase 1 ONLY.

First inspect the existing implementation. Some Phase 1 code and tests may already exist. Do not recreate existing functionality unnecessarily.

### 1. Database

- Configure the project for MySQL.
- Use database name `g2g_techhub`.
- Read database credentials from the local `.env` file.
- Never display credentials.
- Verify the MySQL connection before running migrations.
- Review every pending migration for data-loss risks.
- Preserve existing SQLite database and its data.
- Run only normal, non-destructive migrations after safety checks.
- Never use destructive migration commands.

If MySQL credentials are missing, ask the user to configure them locally and pause database-dependent operations.

### 2. Role-Based Access Control

Implement these roles:

- `super_admin`
- `editor`
- `enquiry_manager`

Requirements:

- Role model.
- User-role relationship.
- Role assignment.
- Server-side role middleware.
- Protected admin routes.
- Authorization checks.
- Prevent unauthorized direct URL access.

Role boundaries:

**Super Admin**
- Full administrative access.

**Editor**
- Content, blog and media-related access as defined by the PRD.
- No access to sensitive SMTP secrets, backups or role management.

**Enquiry Manager**
- Enquiry management, status, notes and export access only.

### 3. Admin Authentication

Implement:

- Admin login.
- Logout.
- Authentication middleware.
- Session regeneration after login.
- Session invalidation after logout.
- CSRF protection.
- Login rate limiting.
- Secure password hashing.
- No public registration.
- No public password-reset workflow.

### 4. Initial Super Admin Provisioning

Create a secure Artisan command to provision the first Super Admin.

- Prompt for name and email.
- Ask for password securely.
- Hash password.
- Assign Super Admin role.
- Prevent accidental duplicate provisioning.
- Never hardcode credentials.

### 5. Site Settings

Create the site settings structure.

Seed approved default branding values idempotently.

Use the approved colors:

- Primary: `#0A4D9B`
- Primary Dark: `#041E42`
- Secondary: `#1E88E5`
- Accent: `#FFA000`
- Accent Hover: `#E67E00`
- Header Background: `#FFFFFF`
- Header Text: `#041E42`
- Footer Background: `#041E42`
- Footer Text: `#FFFFFF`
- Body Background: `#FFFFFF`
- Alternate Surface: `#F4F7FB`
- Heading: `#041E42`
- Body Text: `#1E293B`

Preserve administrator-modified settings during repeated seeding.

Do not build the Branding Manager UI.

### 6. Activity Logging

Record:

- User ID.
- Action.
- Description.
- IP address.
- User agent.
- Timestamp.

Protect activity logs from unauthorized access.

### 7. Storage

- Configure public storage.
- Prepare upload directories.
- Prepare fallback logo handling.
- Validate file storage paths.
- Preserve existing files.
- Do not build Media Library UI.

### 8. Admin Dashboard

Build the initial authenticated dashboard.

Include:

- Admin sidebar.
- Header.
- User profile/logout.
- Dashboard content.
- Responsive layout.
- Approved G2G branding.

### 9. Testing

Verify:

- Authentication.
- Logout.
- Role boundaries.
- Protected routes.
- Site settings.
- Activity logging.
- Storage configuration.
- Database migrations.
- Super Admin provisioning.

Run Laravel Pint and relevant PHPUnit tests.

### Phase 1 Completion Report

Report:

1. Created files.
2. Modified files.
3. Migrations and execution status.
4. Database connection.
5. Roles and middleware.
6. Authentication.
7. Activity logging.
8. Storage.
9. Test results.
10. Remaining issues.

Do not start Phase 2. Wait for approval.

---

# PHASE 2 – Static HTML & GSAP Prototype

**Objective:** Create the complete responsive G2G Tech Hub single-page website prototype with approved content, layout and animations.

## Codex Prompt

You have approval to implement Phase 2 ONLY.

Read AGENTS.md and PRD-G2G-Tech-Hub.md completely.

Inspect Phase 1 implementation before starting.

### 1. Homepage Structure

Build the complete single-page homepage with these sections:

1. Header and navigation.
2. Hero section.
3. Capabilities ticker.
4. About section.
5. Our story.
6. How we work.
7. Services.
8. Why work with us.
9. Our process.
10. FAQs.
11. Latest blog preview placeholder.
12. Contact section.
13. Footer.

Follow the exact approved copy from the PRD.

Do not invent content.

### 2. Header

Create:

- Responsive navigation.
- Logo/wordmark.
- Desktop menu.
- Mobile menu.
- Sticky header.
- Smooth section navigation.
- Blog navigation where applicable.

### 3. Hero Section

Use the approved content:

Eyebrow:

"GOREGAON TO GLOBAL - MUMBAI BASED"

H1:

"Your business, grown online by a team that works with you."

Use the exact supporting text from the PRD.

Do not rewrite approved copy.

### 4. Services

Create four service sections:

- Digital Marketing.
- Website Design.
- Website Development.
- Creative Solutions.

Use the approved service descriptions and bullet points.

### 5. Why Work With Us

Display all six approved differentiators from the PRD.

### 6. Process

Implement the five approved process steps.

Use a visually engaging timeline or step layout.

### 7. FAQs

Implement all eight verified FAQs.

Create accessible accordion interactions.

### 8. Latest Blog Preview

Create a visual placeholder for the latest three blog posts.

Do not implement Blog CMS or create fake published posts.

### 9. Contact Section

Create the visual contact form prototype.

Include:

- Name.
- Email.
- Phone.
- Country dial code.
- Service selector.
- Business message.
- Submit button.

The actual backend submission is Phase 6.

Do not create fake successful submissions.

### 10. GSAP Animations

Use GSAP and ScrollTrigger.

Implement:

- Hero entrance animation.
- Sticky header transitions.
- Capabilities ticker.
- Staggered card reveals.
- Section reveal animations.
- Process timeline animation.
- FAQ interactions.
- Smooth scrolling.

Use GPU-friendly animated properties.

Avoid excessive animation.

### 11. Responsive Design

Support:

- Desktop.
- Laptop.
- Tablet.
- Mobile.

Test common screen widths.

### 12. Accessibility

- Semantic HTML.
- Proper heading hierarchy.
- Keyboard navigation.
- Visible focus states.
- Accessible accordions.
- Image alt text.
- Reduced-motion support.
- No-JavaScript readable fallback.

### 13. Performance

- Avoid layout shifts.
- Optimize images.
- Lazy-load non-critical images.
- Avoid unnecessary JavaScript.
- Prevent horizontal overflow.

### Phase 2 Completion Report

Report:

1. Homepage sections completed.
2. Files created/modified.
3. Animation implementation.
4. Responsive verification.
5. Accessibility checks.
6. Performance observations.
7. Tests/build results.

Do not integrate the homepage with CMS.

Do not start Phase 3. Wait for approval.

---

# PHASE 3 – Blade Integration & Core CMS

**Objective:** Convert the approved static homepage into reusable Laravel Blade components and build the basic content management system.

## Codex Prompt

You have approval to implement Phase 3 ONLY.

Inspect the approved Phase 2 prototype and Phase 1 admin foundation.

Preserve the approved frontend appearance and animations.

### 1. Blade Architecture

Create reusable Blade layouts and components.

Separate:

- Header.
- Navigation.
- Hero.
- About.
- Services.
- Why us.
- Process.
- FAQs.
- Contact presentation.
- Footer.

Use maintainable component architecture.

### 2. Homepage CMS

Implement database-backed homepage content management.

Administrators should be able to manage approved homepage content.

Support:

- Section visibility.
- Section ordering.
- Heading content.
- Paragraph content.
- Button labels.
- Button links.
- Section descriptions.
- Repeated content blocks where required.

Do not hardcode editable content in templates.

### 3. Dynamic Heading Levels

Allow administrators to select appropriate heading levels:

- H1.
- H2.
- H3.
- H4.
- H5.
- H6.

Warn about multiple H1 headings.

Maintain semantic heading hierarchy.

### 4. Rich Text Editor

Use the approved Tiptap editor with Vanilla JavaScript, Laravel Blade and the existing Vite build. Self-host editor assets; do not use an external CDN, Tiptap Cloud, or paid Tiptap Pro services or extensions. Load editor code only on relevant authenticated admin editing pages.

Use the approved open-source MIT-licensed `@tiptap/core`, `@tiptap/pm`, `@tiptap/starter-kit`, `@tiptap/extension-table`, and `@tiptap/extension-image` packages at version `3.35.1`. Self-host them through the existing Vite build. Do not use Tiptap Pro or Cloud services. Verify official licenses, versions, compatibility, and peer dependencies before proposing any additional package or extension; any additional dependency requires separate explicit approval. Do not add unnecessary dependencies.

Provide a custom toolbar supporting:

- Paragraphs.
- H2-H6 body headings where appropriate.
- Bold, italic, and underline.
- Ordered and unordered lists.
- Blockquotes and horizontal rules.
- Internal and external links.
- Tables.
- Undo and redo.
- Clean paste from Word or Google Docs.
- URL-based image nodes with alt text. Do not add image uploads, a file picker, or Media Library functionality in Phase 3; Media Library integration belongs to Phase 4.

Use Symfony Html Sanitizer `7.4.25`, with Composer-resolved `masterminds/html5` `2.12.0`. Sanitize rich-text HTML server-side before storage and before public rendering, using an explicit allowlist of permitted HTML elements and attributes. Permit `http`, `https`, and `mailto` links plus relative links; permit `http` and `https` media URLs plus relative media URLs. Reject other and dangerous URL schemes. Strip scripts, iframes, inline event handlers, and other unsafe markup. Validate URLs, render stored content safely, and never trust editor-generated HTML.

### 5. Admin Content Management

Create interfaces for:

- Viewing homepage sections.
- Editing section content.
- Enabling/disabling sections.
- Reordering sections.
- Saving changes.
- Previewing changes.

Respect RBAC.

### 6. Frontend Integration

Connect Blade templates to CMS content.

Preserve:

- Approved text.
- Responsive layout.
- GSAP animations.
- Reduced-motion behavior.
- SEO structure.
- Accessibility.

If content is missing, show safe defaults.

### 7. Testing

Verify:

- CMS create/update.
- Section ordering.
- Visibility controls.
- Rich-text sanitization.
- Role access.
- Frontend rendering.
- Mobile layout.
- Existing animation behavior.

### Phase 3 Completion Report

Report all completed modules, files, database changes, test results and known issues.

Do not start Phase 4. Wait for approval.

---

# PHASE 4 – Media Library & Branding Manager

**Objective:** Build a secure media library and administrator-controlled visual branding manager.

## Codex Prompt

You have approval to implement Phase 4 ONLY.

Inspect existing storage, settings, CMS and RBAC implementation.

### 1. Media Library

Build a secure media management system.

Features:

- Upload images.
- Browse media.
- Search media.
- Filter by type.
- Preview media.
- Edit alt text.
- Edit titles.
- Delete unused media.
- Track media usage.

### 2. Upload Security

Implement:

- MIME validation.
- File extension validation.
- File signature/binary validation.
- Configurable upload size.
- Default maximum 10 MB.
- Secure filenames.
- Safe storage paths.
- Prevent executable uploads.
- Reject disguised PHP files.
- Never trust client-supplied MIME types.

Store public media under:

`uploads/media/YYYY/MM/`

### 3. Image Processing

Where supported, implement:

- WebP conversion.
- Thumbnail generation.
- Responsive image variants.
- Image dimension validation.
- Optimized output.

Inspect existing PHP image-processing capabilities before adding dependencies.

### 4. Media Usage Tracking

Track where uploaded media is used.

Prevent accidental deletion of media referenced by published content.

Provide usage information before deletion.

### 5. Branding Manager

Build an admin interface to manage:

- Logo.
- Favicon.
- Header colors.
- Footer colors.
- Primary colors.
- Accent colors.
- Body background.
- Heading colors.
- Body text colors.

### 6. Branding Controls

Implement:

- HEX color validation.
- Live preview.
- Save.
- Reset to defaults.
- Contrast warnings.
- CSS custom properties.
- Safe output escaping.

Use existing approved default branding.

### 7. Permissions

- Super Admin: full media and branding management.
- Editor: media access according to PRD.
- Enquiry Manager: no media or branding access.

### 8. Testing

Verify upload validation, MIME checks, file access, media usage tracking, deletion protection, branding persistence, preview and authorization.

### Phase 4 Completion Report

Report all files, storage changes, database changes, security checks and tests.

Do not start Phase 5. Wait for approval.

---

# PHASE 5 – Blog CMS & Inline SEO

**Objective:** Build a complete blog publishing system with categories, tags, publishing workflow and SEO controls.

## Codex Prompt

You have approval to implement Phase 5 ONLY.

Inspect existing CMS, media library, authentication and RBAC.

### 1. Blog Frontend Routes

Implement:

- `/blog`
- `/blog/category/{slug}`
- `/blog/tag/{slug}`
- `/blog/{slug}`

Use proper route constraints and prevent slug conflicts.

### 2. Blog Management

Implement:

- Create post.
- Edit post.
- Delete post.
- Preview post.
- Draft.
- Scheduled.
- Published.
- Archived.

### 3. Blog Content Fields

Support:

- Title.
- Slug.
- Featured image.
- Excerpt.
- Main content.
- Author.
- Categories.
- Tags.
- Publication date.
- Status.

### 4. Rich Text

Use the existing approved rich-text editor.

Implement safe server-side sanitization.

Support:

- Headings.
- Paragraphs.
- Lists.
- Links.
- Images.
- Tables.
- Blockquotes.

### 5. Categories and Tags

Implement:

- Create.
- Edit.
- Delete.
- Slug generation.
- Search.
- Assignment to posts.

Prevent deleting categories or tags that are still in use without safe reassignment.

### 6. Publishing Workflow

Implement:

- Draft.
- Scheduled.
- Published.
- Archived.

Scheduled posts should automatically become published at the correct time.

Use Laravel scheduling safely.

### 7. Inline SEO

Implement:

- SEO title.
- Meta description.
- Focus keyword.
- Canonical URL.
- Robots directives.
- Open Graph title.
- Open Graph description.
- Open Graph image.
- Social sharing metadata.

### 8. SEO Fallbacks

Use safe fallback rules:

- SEO title falls back to post title.
- Meta description falls back to excerpt.
- Social image falls back to featured image.
- Canonical URL falls back to the post URL.

Allow administrators to override or reset values.

### 9. SEO Preview

Build search snippet preview.

Show title and description length indicators.

### 10. Redirects

Implement safe URL redirects.

Prevent redirect loops.

Validate redirect destinations.

### 11. Sitemap and Robots

Implement:

- XML sitemap.
- Published blog URLs.
- Category URLs where appropriate.
- Canonical handling.
- Robots.txt management.
- Exclusion of private/admin routes.

### 12. Structured Data

Implement appropriate JSON-LD:

- Article.
- BlogPosting.
- BreadcrumbList.
- Organization where verified information is available.

Never invent organization details.

### 13. Testing

Verify blog workflows, scheduled publishing, slug uniqueness, categories, tags, SEO fallbacks, redirects, sitemap, robots and authorization.

### Phase 5 Completion Report

Report routes, database changes, frontend templates, SEO features and test results.

Do not start Phase 6. Wait for approval.

---

# PHASE 6 – AJAX Leads, XLSX Export & SMTP

**Objective:** Implement the production-ready contact form, enquiry management, secure XLSX export and email notifications.

## Codex Prompt

You have approval to implement Phase 6 ONLY.

Inspect existing contact presentation, database, admin roles and mail configuration.

### 1. Public Contact Form

Implement the contact form backend.

Required fields:

- Name.
- Email.
- Phone.
- Business message.

Also support:

- Country dial code.
- Service selection.
- UTM parameters.
- Source tracking.

### 2. Validation

Validate:

- Name.
- Email.
- Phone number.
- Message.
- Service selection.

Phone number should contain 7–15 digits after appropriate normalization.

### 3. Country Dial Code

Implement automatic country dial-code selection using locale/timezone where appropriate.

Use `+91` as fallback.

Allow manual selection.

Do not assume geolocation is always available.

### 4. Spam Protection

Implement:

- Honeypot.
- CSRF protection.
- Rate limiting.
- Google reCAPTCHA v3 by default.
- Support for reCAPTCHA v2 or Cloudflare Turnstile as alternatives.

Store credentials securely in environment configuration.

Never expose secret keys in frontend JavaScript.

### 5. AJAX Submission

Use Fetch API.

Provide:

- Loading state.
- Validation errors.
- Success message.
- Error message.
- Reference ID.

Never display a success message before the enquiry is saved successfully.

### 6. Enquiry Database

Save enquiry data before queueing email notifications.

Track:

- Name.
- Email.
- Phone.
- Message.
- Service.
- UTM information.
- Source.
- IP address.
- User agent.
- Status.
- Created timestamp.

Apply privacy-conscious data handling.

### 7. Enquiry Management

Create an admin interface with:

- Search.
- Filters.
- Status updates.
- Notes.
- Activity history.
- Soft delete.
- Restore.

### 8. Role Access

Super Admin:

- Full enquiry access.

Enquiry Manager:

- Enquiry viewing.
- Status management.
- Notes.
- Export.

Editor:

- No enquiry access unless explicitly authorized by the PRD.

### 9. XLSX Export

Implement native XLSX export using an approved existing capability or a dependency only after checking and obtaining approval.

Include:

- Filtered exports.
- Correct column headings.
- Date formatting.
- Formula-injection sanitization.

Protect against spreadsheet formula execution from user-submitted content.

### 10. SMTP Settings

Build secure SMTP settings management.

Support:

- SMTP host.
- Port.
- Encryption.
- Username.
- Password.
- Sender name.
- Sender email.
- Multiple TO recipients.
- CC.
- BCC.

Encrypt stored sensitive credentials.

Never expose SMTP passwords in the UI or logs.

### 11. Email Notifications

Implement two notification flows:

- Admin enquiry notification.
- Customer confirmation email.

Use queued emails.

Create editable email templates.

### 12. Email Logs

Track:

- Queued.
- Sent.
- Failed.
- Retry attempts.
- Error information without exposing secrets.

### 13. Testing

Test contact submission, validation, spam controls, enquiry storage, authorization, XLSX injection protection, email queueing and error handling.

### Phase 6 Completion Report

Report form behavior, database changes, security checks, exports, mail configuration and tests.

Do not start Phase 7. Wait for approval.

---

# PHASE 7 – GA4, Backups & Error Pages

**Objective:** Implement privacy-conscious analytics, private database backups and branded error pages.

## Codex Prompt

You have approval to implement Phase 7 ONLY.

Inspect existing application settings, database, admin authentication and deployment configuration.

### 1. Google Analytics 4

Implement GA4 integration.

Requirements:

- Configurable GA4 Measurement ID.
- Admin settings.
- Frontend integration.
- Environment-safe configuration.
- No personal information in analytics events.

Never send:

- Names.
- Email addresses.
- Phone numbers.
- Contact messages.
- Passwords.
- Other personally identifiable information.

### 2. Analytics Controls

Allow administrators to:

- Enable/disable GA4.
- Configure Measurement ID.
- Verify configuration.

Ensure analytics scripts are not loaded when disabled.

### 3. Database Backups

Implement secure SQL database backup functionality.

Requirements:

- Private storage.
- Backup creation.
- Backup listing.
- Backup download by authorized administrators.
- Backup deletion.
- Backup history.
- Failure logging.

Store backups under:

`storage/app/private/backups/`

Never store database backups in the public directory.

### 4. Backup Security

- Super Admin only.
- Validate backup file paths.
- Prevent path traversal.
- Do not expose database credentials.
- Do not expose backup files publicly.
- Use secure download authorization.
- Handle backup failures safely.

### 5. Backup Configuration

Where required, support:

- Manual backups.
- Scheduled backups.
- Retention settings.
- Backup status.
- Logging.

Use the appropriate database-specific backup approach.

Do not assume shell utilities are installed.

### 6. Branded Error Pages

Implement branded pages for:

- 401.
- 403.
- 404.
- 419.
- 429.
- 500.
- 503.

Use the approved G2G branding.

Keep error pages responsive and accessible.

Do not expose stack traces or sensitive server information in production.

### 7. Testing

Verify GA4 configuration, zero-PII behavior, private backup storage, authorization, backup handling and all error page layouts.

### Phase 7 Completion Report

Report analytics configuration, backup implementation, storage security, error pages and test results.

Do not start Phase 8. Wait for approval.

---

# PHASE 8 – Final QA & Production Launch

**Objective:** Perform complete functional, security, SEO, accessibility, responsive and production-readiness testing.

## Codex Prompt

You have approval to implement Phase 8 ONLY.

Read AGENTS.md and PRD-G2G-Tech-Hub.md again.

Inspect the complete implementation of Phases 1–7.

Do not introduce new features unrelated to final QA.

### 1. Functional Testing

Verify:

- Homepage.
- Navigation.
- Admin authentication.
- RBAC.
- Dashboard.
- CMS.
- Branding.
- Media library.
- Blog publishing.
- SEO controls.
- Contact form.
- Enquiry management.
- XLSX export.
- SMTP.
- GA4.
- Backups.
- Error pages.

### 2. Database Testing

Verify:

- Migration status.
- Foreign keys.
- Relationships.
- Indexes.
- Unique constraints.
- Data integrity.
- Seeders.
- Query behavior.

Do not run destructive migrations.

### 3. Security Audit

Review:

- Authentication.
- Authorization.
- CSRF.
- XSS.
- SQL injection.
- File upload validation.
- MIME validation.
- Path traversal.
- Rate limiting.
- Session security.
- Secret exposure.
- Admin route protection.
- Spreadsheet formula injection.
- Backup access.

Fix confirmed issues within the approved scope.

### 4. SEO Audit

Verify:

- H1 hierarchy.
- Page titles.
- Meta descriptions.
- Canonical URLs.
- Open Graph.
- Structured data.
- Sitemap.
- Robots.txt.
- Redirects.
- Published blog indexing.

### 5. Responsive Testing

Test:

- Desktop.
- Laptop.
- Tablet.
- Mobile.

Check:

- Horizontal overflow.
- Navigation.
- Forms.
- Tables.
- Images.
- Typography.
- Layout spacing.

### 6. Accessibility

Verify:

- Semantic HTML.
- Keyboard navigation.
- Focus indicators.
- Form labels.
- Accessible accordions.
- Image alt text.
- Contrast.
- Reduced motion.

### 7. Animation Testing

Verify:

- GSAP.
- ScrollTrigger.
- Sticky header.
- Scroll reveals.
- Mobile animation behavior.
- Reduced-motion support.
- No-JavaScript fallback.

### 8. Performance

Inspect:

- Image optimization.
- Lazy loading.
- Asset loading.
- CSS and JavaScript.
- Layout shifts.
- Database query efficiency.
- Caching.
- Production asset build.

### 9. Laravel Quality Checks

Run appropriate commands:

- Laravel Pint.
- PHPUnit.
- Laravel route checks.
- Migration status.
- Config checks.
- Production Vite build.

Do not expose secrets.

### 10. Production Readiness

Review:

- `.env` configuration.
- APP_DEBUG.
- APP_ENV.
- HTTPS assumptions.
- Database connection.
- Filesystem configuration.
- Storage links.
- Queue configuration.
- Scheduler requirements.
- SMTP configuration.
- Backup availability.
- Logging.
- Error handling.

Do not deploy to production without explicit approval.

Do not modify production data.

### 11. Final Report

Provide:

1. Full project completion summary.
2. All eight phases and status.
3. Files created and modified.
4. Database and migration status.
5. Test results.
6. Security audit results.
7. SEO results.
8. Responsive and accessibility results.
9. Performance observations.
10. Remaining issues.
11. Production deployment checklist.

Do not claim production readiness if any critical requirement remains unverified.

Stop and wait for final user approval before deployment.

---

# Phase Approval Workflow

Use the following sequence:

| Phase | Name | Approval required |
|---|---|---|
| 1 | Foundation & RBAC | Yes |
| 2 | Static HTML & GSAP Prototype | Yes |
| 3 | Blade Integration & Core CMS | Yes |
| 4 | Media Library & Branding Manager | Yes |
| 5 | Blog CMS & Inline SEO | Yes |
| 6 | AJAX Leads, XLSX Export & SMTP | Yes |
| 7 | GA4, Backups & Error Pages | Yes |
| 8 | Final QA & Production Launch | Yes |

## Mandatory Rule

After completing any phase:

1. Stop implementation.
2. Provide a detailed completion report.
3. Mention failed tests and pending tasks.
4. Confirm that the next phase has not started.
5. Wait for explicit user approval.

Never automatically move to the next phase.

---

# Project Completion Goal

Deliver a secure, responsive, animated, SEO-friendly G2G Tech Hub single-page website with:

- Dynamic homepage CMS.
- Role-based admin panel.
- Media and branding management.
- Complete blog CMS.
- Inline SEO management.
- Contact enquiry system.
- Secure XLSX export.
- SMTP email notifications.
- GA4 integration.
- Private database backups.
- Branded error pages.
- Production-ready Laravel architecture.

**Final principle: Build one phase at a time. Verify it. Get approval. Then continue.**