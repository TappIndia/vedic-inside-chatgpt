# VedicInsight — Section Development Reference

**Reference purpose:** Reusable, source-backed snapshot for future VedicInsight development conversations  
**Prepared:** 2026-12-08  
**Project root reported by owner:** `C:\wamp64\www\project\vedic-inside-chatgpt`  
**Source archives reviewed:** `docs.zip`, `app.zip`, `resources.zip`, `public.zip`

---

## 1. Source snapshot and limitations

This reference is based on the four ZIP archives supplied for this conversation. The archives were extracted and their file inventories and key application files were inspected.

| Archive | Contents reviewed |
|---|---|
| `docs.zip` | Business and requirements documentation, architecture, design guidelines, mockups, Prompts 01–15, setup, project management, decisions, progress records, module READMEs and deployment documentation |
| `app.zip` | CodeIgniter application configuration, controllers, routes, website layout, homepage assembler and section PHP views |
| `resources.zip` | Website CSS source, theme foundation and six theme stylesheets |
| `public.zip` | Public entry point, compiled website CSS, `.htaccess`, favicon and robots file |

**Important scope note:** These are selected folder snapshots, not a complete repository export. Root-level files such as `composer.json`, `package.json`, Tailwind configuration, `.env`, Git metadata and database contents were not present in the supplied archives. Their current state is therefore **not verified**. Do not assume they are absent from the live project.

This reference describes the uploaded snapshot, not a live inspection of the user's WAMP installation or Git working tree.

---

## 2. Mandatory project workflow

These rules apply to every future VedicInsight development conversation:

1. Read the relevant project documentation and prompt before development.
2. Follow Prompt 01 — Global Frontend Design & Development Rules.
3. Follow Prompt 02 — Complete Website Architecture & Layout when the task concerns architecture or overall layout.
4. For homepage section work, follow only the matching section prompt from Prompt 03 through Prompt 15.
5. **One chat = one homepage section.** Never implement or modify a second homepage section in the same conversation.
6. Architecture tasks are separate from section development. They do not authorize implementation of homepage sections.
7. Work **one file at a time**: explain the file's purpose and exact path, give the exact PowerShell command if needed, provide the complete file code, then wait for the owner to create/save/test it and confirm.
8. Do not assume a file was created or tested merely because code was provided.
9. Inspect existing files before proposing changes. Preserve working code, naming conventions and Git history.
10. Use exact Windows PowerShell commands and identify the working directory when relevant.
11. Do not jump ahead, skip steps, or start a future prompt early.
12. Do not modify unrelated files or sections.

### Homepage section boundaries

The 13 approved homepage sections are:

1. Announcement Bar — Prompt 03
2. Navigation — Prompt 04
3. Hero Slider — Prompt 05
4. Trust Indicators — Prompt 06
5. About VedicInsight — Prompt 07
6. Services — Prompt 08
7. Pricing — Prompt 09
8. Why Choose VedicInsight — Prompt 10
9. How It Works — Prompt 11
10. Testimonials — Prompt 12
11. FAQ — Prompt 13
12. Final CTA — Prompt 14
13. Footer — Prompt 15

The current homepage assembler references these section views in this order. Its inclusion of a view does not mean that view's implementation is verified or complete.

---

## 3. Confirmed technology and project decisions

The project documentation identifies the following stack and decisions:

| Area | Project decision |
|---|---|
| Framework | CodeIgniter 4 |
| Backend | PHP 8.2+ |
| Database | MySQL 8+ |
| Frontend CSS | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local environment | WAMP |
| Initial languages | Hindi and English |
| Roles | Admin, Astrologer, Customer |
| Website theme | Centrally configurable theme using CSS variables and a root theme attribute |
| Homepage | Approved 13-section composition |
| Repository recorded in docs | `https://github.com/TappIndia/vedic-inside-chatgpt` |

These are documented project decisions. Actual installed PHP/MySQL versions, package versions, and live environment configuration were not verified from the supplied archives.

---

## 4. Application architecture found in `app.zip`

The supplied application snapshot contains the following relevant structure:

```text
app/
├── Config/
│   ├── Routes.php
│   ├── WebsiteThemes.php
│   └── ... CodeIgniter configuration files
├── Controllers/
│   ├── Home.php
│   ├── BaseController.php
│   ├── Admin/
│   │   └── Dashboard.php
│   └── Website/
│       └── Home.php
├── Language/
│   ├── .gitkeep
│   └── en/
│       └── Validation.php
└── Views/
    ├── website/
    │   ├── layouts/
    │   │   └── main.php
    │   ├── pages/
    │   │   └── home.php
    │   └── sections/
    │       ├── announcement.php
    │       ├── announcement-v1.php
    │       ├── navigation.php
    │       ├── hero.php
    │       ├── trust.php
    │       ├── about.php
    │       ├── services.php
    │       ├── pricing.php
    │       ├── why-choose-us.php
    │       ├── how-it-works.php
    │       ├── testimonials.php
    │       ├── testimonials-v1.php
    │       ├── testimonials-v2.php
    │       ├── faq.php
    │       ├── final-cta.php
    │       └── footer.php
    └── ...
```

### Routes and controller

The supplied `app/Config/Routes.php` defines:

```php
$routes->get('/', 'Website\Home::index');
```

The website homepage controller is `app/Controllers/Website/Home.php`. It sets:

- `pageTitle`
- `metaDescription`
- `activeTheme`, sourced from `config('WebsiteThemes')->defaultTheme`

It then renders `website/pages/home`.

A separate `App\Controllers\Home` controller renders the CodeIgniter `welcome_message` view; the supplied root route points to the `Website\Home` controller instead.

### Main layout

`app/Views/website/layouts/main.php` currently:

- Declares the HTML document and obtains the HTML `lang` value from `service('request')->getLocale()`.
- Sets the root `data-theme` attribute from `$activeTheme` or the configured default.
- Outputs the page title and meta description with escaping.
- Loads Google Fonts (Cormorant Garamond and Inter).
- Loads `assets/website/website.css`.
- Provides `head`, `content` and `scripts` view sections.

### Homepage assembler

`app/Views/website/pages/home.php` extends the main layout and includes all 13 section views in the approved order. It is an assembler, not the place to implement individual section markup.

---

## 5. Theme configuration found

`app/Config/WebsiteThemes.php` defines the default theme as:

```php
public string $defaultTheme = 'midnight-gold';
```

Six theme entries are present:

- `midnight-gold`
- `emerald-gold`
- `royal-indigo`
- `deep-maroon`
- `forest-gold`
- `ivory-maroon`

Each entry includes a display name, description, light/dark mode, stylesheet path and preview colours.

**Verification boundary:** The configuration and stylesheet files are present in the archives. An administrator-facing theme management workflow or database-backed theme selection was not established by these files alone.

---

## 6. CSS and public assets found

### Resource CSS files

The supplied `resources.zip` contains:

```text
resources/
└── css/
    └── website/
        ├── website.css
        ├── theme.css
        └── themes/
            ├── midnight-gold.css
            ├── emerald-gold.css
            ├── royal-indigo.css
            ├── deep-maroon.css
            ├── forest-gold.css
            └── ivory-maroon.css
```

No JavaScript files were present in the supplied `resources.zip` snapshot.

### Public files

The supplied `public.zip` contains:

```text
public/
├── .htaccess
├── index.php
├── robots.txt
├── favicon.ico
└── assets/
    └── website/
        └── website.css
```

The compiled/public stylesheet is present at `public/assets/website/website.css`.

**Path distinction to preserve:** The source archive uses `resources/css/website/website.css` and `resources/css/website/theme.css`. The public compiled asset is `public/assets/website/website.css`. Do not casually rename or relocate these paths. Verify the actual build configuration in the full project before changing asset paths.

---

## 7. Section-view inventory

The supplied `app.zip` contains all 13 section view filenames referenced by the homepage assembler. It also contains older/alternate files:

- `announcement-v1.php`
- `testimonials-v1.php`
- `testimonials-v2.php`

The homepage assembler currently references `announcement.php` and `testimonials.php`, not the `-v1` or `-v2` variants.

Presence in the archive is not proof of visual correctness, successful browser rendering, accessibility, or final approval. The owner should confirm runtime status when a future task depends on it.

---

## 8. Language and multilingual implementation status

The project documentation specifies Hindi and English as the initial website languages. In the supplied application snapshot:

- The main layout uses the current CodeIgniter request locale for the HTML `lang` attribute.
- The `app/Language` directory contains `.gitkeep` and `en/Validation.php`.
- No complete Hindi/English website translation catalogue, language switcher, translation helper, or locale route configuration was verified in the inspected files.

Therefore, multilingual support is a documented requirement, but **complete website-wide multilingual implementation is not verified by this snapshot**. Do not claim that changing the HTML `lang` attribute alone translates website content.

---

## 9. Relevant design and implementation constraints

Follow the original Prompt 01 and the relevant section prompt. Key global constraints include:

- Preserve the approved VedicInsight brand identity and supplied mockups.
- Use the premium Vedic astrology visual direction.
- Maintain responsive layouts and accessible interactions.
- Use the established Tailwind/CSS architecture and design tokens.
- Keep section-specific CSS scoped to its section.
- Use vanilla JavaScript for section interactions; avoid unnecessary dependencies.
- Keep section markup, CSS and small section-specific JavaScript within the corresponding PHP view, as specified by the prompts.
- Do not create a complete HTML document inside a section view.
- Do not style unrelated sections or introduce global selector leakage.
- Respect reduced-motion preferences and accessibility requirements.
- Do not redesign the whole homepage while working on one section.

---

## 10. Source-backed facts versus items requiring live verification

### Established by the supplied archives

- CodeIgniter application source and website view structure are present.
- The root route points to `Website\Home::index`.
- The homepage controller renders `website/pages/home`.
- The homepage assembler includes 13 section views in the documented order.
- The theme configuration defines six themes and defaults to `midnight-gold`.
- Website CSS source and public compiled CSS are present.
- The project documentation and Prompts 01–15 are included in `docs.zip`.

### Not established by the supplied archives

- Whether the current WAMP site runs without errors.
- Whether every homepage section renders correctly in a browser.
- Whether all CSS source files are correctly compiled by the current Tailwind build.
- Current `composer.json`, `package.json`, Tailwind configuration and build scripts.
- Current `.env`, database connection and database schema/data.
- Complete Hindi/English translation coverage and working language switching.
- Whether theme choice is persisted or controlled through an admin interface.
- Current Git branch, uncommitted changes, latest commit or remote status.
- Production deployment readiness.

Do not invent values for these items. Inspect the live project or ask for the relevant output when they become necessary.

---

## 11. Instructions for future conversations

At the start of a new VedicInsight development conversation:

1. Identify whether the request is an architecture task or a specific homepage section task.
2. If it is a section task, identify its exact Prompt 03–15 and work only on that one section.
3. Re-check the matching prompt and relevant module README in `docs.zip`.
4. Inspect the current target file before recommending edits; the archive may be older than the live working tree.
5. State the purpose and exact project-relative path of the next file.
6. Provide one complete file at a time and wait for the owner's test/confirmation.
7. Keep this reference as context, but treat the live project files and approved documentation as the authority when newer.

**Never use this reference as permission to start a different homepage section.**

---

**End of VedicInsight Section Development Reference**
