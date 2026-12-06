# VEDICINSIGHT — PROMPT 02
# COMPLETE WEBSITE ARCHITECTURE & MAIN LAYOUT

Use the VedicInsight Global Frontend Design & Development Prompt together with this prompt.

The supplied VedicInsight Astrology Website Mockup is the primary visual reference for the overall homepage composition, visual hierarchy, colours, typography, section transitions and premium Vedic atmosphere.

The purpose of this task is to establish or verify the complete homepage architecture inside the existing CodeIgniter 4 application.

Do not build or redesign all individual sections in this task. Individual sections will be designed separately using dedicated section prompts.

---

## 1. FIRST: INSPECT THE EXISTING PROJECT

Before changing anything, inspect the existing project.

Technology:
- CodeIgniter 4.
- PHP 8.2+.
- MySQL 8+.
- HTML5.
- Tailwind CSS v4 CLI.
- Vanilla JavaScript.

Existing project conventions:

- Website views: `app/Views/website/`
- Main layout: `app/Views/website/layouts/main.php`
- Homepage: `app/Views/website/pages/home.php`
- Homepage sections: `app/Views/website/sections/`
- Website CSS source: `resources/css/website.css`
- Theme CSS: `resources/css/theme.css`
- Website JavaScript: `resources/js/website/`
- Compiled assets: `public/assets/website/`

Inspect the current:
- Homepage controller and route.
- Main layout.
- Homepage view.
- Existing section files.
- Tailwind configuration and build scripts.
- CSS and JavaScript asset loading.
- Existing image and font paths.

IMPORTANT:

The existing application is already established. Do not recreate CodeIgniter, reinstall dependencies, replace configuration or rebuild the project foundation.

Preserve existing functionality and all unrelated files.

If the existing architecture already satisfies these requirements, reuse it instead of unnecessarily rewriting it.

---

## 2. REQUIRED VIEW STRUCTURE

Use the existing website view architecture.

The intended structure is:

```text
app/
└── Views/
    └── website/
        │
        ├── layouts/
        │   └── main.php
        │
        ├── pages/
        │   └── home.php
        │
        └── sections/
            ├── announcement.php
            ├── navigation.php
            ├── hero.php
            ├── trust.php
            ├── about.php
            ├── services.php
            ├── pricing.php
            ├── why-choose-us.php
            ├── how-it-works.php
            ├── testimonials.php
            ├── faq.php
            └── final-cta.php
            └── footer.php
```

This is the intended organization. Preserve existing filenames and conventions if equivalent files already exist.

Every homepage section must be an independent PHP view file.

---

## 3. RESPONSIBILITIES OF EACH FILE

### A. Main layout — `layouts/main.php`

This is the shared website shell.

It should contain:

- HTML document declaration.
- HTML head.
- Character encoding.
- Viewport configuration.
- SEO title and description handling.
- Font resource loading, using existing project configuration.
- Compiled Tailwind CSS references.
- Global website JavaScript references.
- Opening body element.
- Homepage content insertion point.
- Shared scripts where appropriate.
- Closing body and HTML elements.

The layout must support future website pages, not just the homepage.

Do not hardcode homepage-specific section markup inside the main layout.

Do not duplicate section content in the layout.

### B. Homepage — `pages/home.php`

This file is responsible for assembling the homepage.

It should include the independent section view files in the exact approved order.

Use standard CodeIgniter view rendering conventions, such as:

```php
<?= view('website/sections/announcement') ?>
```

Use the project's established rendering and data-passing conventions.

The homepage must not contain the complete HTML markup of every section.

Its primary responsibility is section integration and ordering.

### C. Individual section files

Every section file must be independently maintainable.

Each section owns:
- Its HTML markup.
- Its section-specific custom CSS inside its own `<style>` block.
- Its small section-specific JavaScript inside its own `<script>` block, when required.

Do not create separate CSS files for individual sections.

Do not put section-specific custom CSS into the global stylesheet.

Do not create unnecessary shared dependencies between sections.

---

## 4. APPROVED HOMEPAGE SECTION ORDER

Follow this exact order:

1. Announcement Bar
2. Navigation
3. Hero Slider
4. Trust Indicators
5. About VedicInsight
6. Services
7. Pricing
8. Why Choose VedicInsight
9. How It Works
10. Testimonials
11. FAQ
12. Final CTA
13. Footer

Each section must appear exactly once.

Do not add new homepage sections without approval.

Do not combine multiple sections into one PHP view.

Do not place the announcement bar, navigation or footer inside another section.

---

## 5. GLOBAL PAGE COMPOSITION

The complete homepage must follow the visual direction of the supplied mockup.

The intended composition is:

- Compact announcement bar at the top.
- Premium navigation directly beneath it.
- Large, visually striking celestial hero.
- Compact trust indicator strip.
- About section with Vedic artwork and brand introduction.
- Distinctive astrology service cards.
- Premium consultation pricing cards.
- Brand differentiators.
- Consultation process.
- Genuine customer testimonials, when available.
- Accessible FAQ section.
- Visually prominent final consultation CTA.
- Complete footer.

The homepage should feel like one continuous premium experience.

Use intentional background transitions between sections.

Alternate midnight navy, royal blue and selective warm ivory surfaces according to the approved Option B direction.

Gold borders, fine ornamental separators and Vedic decorative motifs should create visual continuity.

Avoid making every section look identical.

---

## 6. SECTION CONTAINER AND SPACING CONVENTIONS

Establish consistent layout conventions without forcing every section into an identical composition.

Use:
- Consistent maximum content widths.
- Responsive horizontal padding.
- Balanced vertical section spacing.
- Appropriate heading and description widths.
- Consistent alignment conventions.
- Responsive grid behaviour.

Individual section prompts may specify different internal layouts and compositions.

The section-specific CSS must remain inside the relevant section PHP file.

Do not create a new global component framework just for this task.

---

## 7. SHARED ELEMENTS

Shared design patterns may be reused where appropriate.

Examples:
- Gold gradient buttons.
- Secondary outlined buttons.
- Section heading treatments.
- Small ornamental separators.
- Consistent typography conventions.
- Icon presentation patterns.

However:

- Do not force every section to use the same card layout.
- Do not make every button visually identical if its purpose requires a different hierarchy.
- Do not create unnecessary dependencies between section files.
- Keep section-specific CSS locally scoped.

Reuse existing global utilities and design tokens wherever appropriate.

---

## 8. TAILWIND AND CSS ARCHITECTURE

Preserve the existing Tailwind CSS v4 build pipeline.

Do not introduce another build system.

Keep the existing compiled asset paths.

Important CSS rules:

1. Global foundational styles remain in the existing global/theme stylesheets.
2. Section-specific custom CSS belongs inside the corresponding PHP section file.
3. Tailwind utility classes may be used directly in section markup.
4. Do not create separate section CSS files.
5. Do not modify global CSS merely to style an individual section.
6. Ensure Tailwind scans the existing website view files and relevant JavaScript source.
7. Do not remove existing design tokens or break the existing theme.

Do not add duplicate CSS or JavaScript libraries.

---

## 9. JAVASCRIPT ARCHITECTURE

Use vanilla JavaScript.

Global functionality belongs in the existing global website JavaScript architecture.

Examples:
- Shared navigation behaviour.
- Site-wide utilities.
- Shared accessibility helpers.

Small section-specific functionality belongs inside the relevant PHP section's `<script>` block.

Examples:
- Hero slider controls.
- FAQ expand/collapse.
- Section-specific interactive elements.

Do not implement all future section interactions in this task.

Ensure that section scripts are scoped, do not pollute the global namespace and do not introduce unnecessary dependencies.

---

## 10. MULTILINGUAL READINESS

The website will support seven languages:

- English (en) — Default.
- Hindi (hi).
- Marathi (mr).
- Kannada (kn).
- Tamil (ta).
- Telugu (te).
- Malayalam (ml).

The architecture must remain compatible with CodeIgniter localization conventions.

Use the existing localization configuration if available.

Do not introduce an alternative translation system.

Ensure that layout and section architecture can accommodate translated content without structural changes.

---

## 11. IMAGE AND ASSET ORGANIZATION

Preserve the existing centralized asset structure.

The intended categories are:

```text
public/assets/images/
├── logo/
├── hero/
├── astrologer/
├── services/
├── icons/
├── backgrounds/
├── testimonials/
└── placeholders/
```

Inspect the actual project before creating folders.

Do not duplicate existing images or move assets unnecessarily.

Use existing assets where available.

Do not use the full website mockup image as the actual homepage background or page content.

It is a design reference only.

---

## 12. CONTENT AND BUSINESS RULES

The homepage must not contain invented business claims.

In particular, the supplied mockup contains sample experience figures, consultation counts, satisfaction indicators and customer testimonials.

Do not reproduce those as genuine VedicInsight information without approval.

Use only approved business content.

The nine approved services are:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Secret Partner Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

Preserve these names and meanings.

Use the approved pricing and content sources when the pricing section is implemented. Do not invent additional packages or discounts.

---

## 13. RESPONSIVE ARCHITECTURE

The main layout must support desktop, laptop, tablet and mobile.

Ensure:
- No horizontal page overflow.
- Proper responsive content widths.
- Navigation can accommodate mobile behaviour.
- Sections can adapt independently.
- The footer can reorganize into mobile columns.
- Images and decorative elements do not obstruct content.
- The layout supports different text lengths across languages.

Do not implement detailed section-specific responsive designs in this task. Those will be handled by individual section prompts.

---

## 14. SCOPE RESTRICTIONS

This task is exclusively for website architecture and homepage integration.

Do not:
- Redesign individual sections.
- Replace existing section content unnecessarily.
- Generate new images.
- Implement payment functionality.
- Implement booking workflows.
- Create database tables.
- Modify the admin panel.
- Introduce new homepage sections.
- Modify unrelated controllers or backend functionality.
- Rebuild the existing Tailwind environment.

Do not move ahead to other roadmap stages.

---

## 15. VALIDATION AND COMPLETION REPORT

After inspecting and implementing any necessary architecture changes:

Verify, where possible:

1. The homepage route resolves to the correct controller and view.
2. The main layout loads correctly.
3. The homepage view includes all 13 sections in the approved order.
4. Each section is referenced exactly once.
5. No section markup is duplicated in the main layout.
6. Existing CSS and JavaScript assets are referenced correctly.
7. Tailwind source scanning includes the website views.
8. The architecture remains compatible with future independent section development.
9. Existing admin functionality and unrelated application functionality remain untouched.

Do not claim visual or runtime verification unless actually performed.

Provide a completion report containing:

- Existing architecture inspected.
- Files created or modified.
- Existing files preserved.
- Any problems identified.
- Validation results.
- Any remaining tasks.

Stop after completing this architecture task.

Do not begin detailed section design until the user provides the corresponding section prompt.

---

## FINAL ARCHITECTURE PRINCIPLE

The main layout provides the shared website shell.

The homepage assembles the sections.

Each section is an independent PHP view containing its own HTML, custom CSS and small section-specific JavaScript.

**One shared layout. One homepage assembler. Thirteen independently maintainable sections.**

Follow the VedicInsight Global Frontend Design & Development Prompt throughout.