# Vedic Insight – View File Architecture

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Proposed – Pending Architecture Approval

## 1. Purpose

This document defines the organization and responsibilities of CodeIgniter 4 view files in the Vedic Insight application.

The objective is to maintain a modular, reusable and manageable frontend architecture while following the project's approved development rules.

It covers:
- Main website layouts.
- Individual website pages.
- Homepage section views.
- Reusable view components.
- Admin and customer view organization.
- View rendering and data flow.
- CSS and JavaScript placement rules.

## 2. Core Architecture Principles

1. Use CodeIgniter 4's native view system.
2. Keep layouts separate from individual pages.
3. Keep homepage sections in separate section views.
4. Reuse shared layouts and components where appropriate.
5. Avoid duplicating common markup.
6. Keep page-specific code with its respective page.
7. Keep section-specific CSS and JavaScript inside the corresponding section view when required by the approved project rules.
8. Keep global settings and shared functionality in their designated locations.
9. Do not create unnecessary files or folders.
10. Follow the existing application structure and Prompt 02 before changing established paths.

## 3. Main View Directory

The proposed public website view directory is:

```text
app/
└── Views/
    └── website/
        ├── layouts/
        ├── pages/
        ├── sections/
        └── components/
```

Each directory has a distinct responsibility.

| Directory | Responsibility |
|---|---|
| layouts/ | Shared page structures |
| pages/ | Individual website pages |
| sections/ | Homepage and other page sections |
| components/ | Reusable UI elements used in multiple places |

## 4. Layout Architecture

Layouts provide the common structure shared across website pages.

Proposed file:

```text
app/Views/website/layouts/
└── main.php
```

### 4.1 Main Layout

`main.php` should manage the common website structure, including:

- HTML document structure.
- Head metadata.
- Global stylesheet references.
- Shared header and footer integration where applicable.
- Main content output.
- Global JavaScript references.
- Theme identifier on the root website element.
- Common accessibility and responsive requirements.

The main layout should not contain the detailed markup of every homepage section.

### 4.2 Layout Reuse

Individual public pages should use the shared main layout unless an approved architectural requirement justifies another layout.

If a separate layout is needed for a special page, it should be introduced deliberately rather than duplicating the main layout.

## 5. Page View Architecture

Individual pages belong in:

```text
app/Views/website/pages/
```

Initial proposed files:

```text
pages/
├── home.php
├── about.php
├── services.php
├── service-detail.php
├── pricing.php
├── contact.php
├── faq.php
├── privacy-policy.php
├── terms-and-conditions.php
└── refund-policy.php
```

These are proposed page files. Create them when their corresponding routes and requirements are approved.

### 5.1 Homepage View

File:

`app/Views/website/pages/home.php`

Responsibilities:

- Receive prepared homepage data.
- Assemble the approved 13 homepage sections.
- Maintain their approved order.
- Pass appropriate data to section views.
- Avoid containing the full implementation of every section.

Conceptual structure:

```php
<?= $this->extend('website/layouts/main') ?>

<?= $this->section('content') ?>

    <?= $this->include('website/sections/announcement-bar') ?>
    <?= $this->include('website/sections/navigation') ?>
    <?= $this->include('website/sections/hero-slider') ?>
    <?= $this->include('website/sections/trust-indicators') ?>
    <?= $this->include('website/sections/about') ?>
    <?= $this->include('website/sections/services') ?>
    <?= $this->include('website/sections/pricing') ?>
    <?= $this->include('website/sections/why-choose-us') ?>
    <?= $this->include('website/sections/how-it-works') ?>
    <?= $this->include('website/sections/testimonials') ?>
    <?= $this->include('website/sections/faq') ?>
    <?= $this->include('website/sections/final-cta') ?>
    <?= $this->include('website/sections/footer') ?>

<?= $this->endSection() ?>
```

This is an illustrative structure. Actual implementation must account for the existing layout and rendering conventions.

## 6. Homepage Section Views

Homepage section views belong in:

`app/Views/website/sections/`

Proposed structure:

```text
sections/
├── announcement-bar.php
├── navigation.php
├── hero-slider.php
├── trust-indicators.php
├── about.php
├── services.php
├── pricing.php
├── why-choose-us.php
├── how-it-works.php
├── testimonials.php
├── faq.php
├── final-cta.php
└── footer.php
```

Each section view should manage its own presentation and section-specific behavior.

### 6.1 Section Responsibilities

| File | Responsibility |
|---|---|
| announcement-bar.php | Announcement message and controls |
| navigation.php | Brand header and navigation |
| hero-slider.php | Hero slides and CTA |
| trust-indicators.php | Trust information |
| about.php | Brand introduction |
| services.php | Dynamic astrology service cards |
| pricing.php | Pricing plans |
| why-choose-us.php | Brand advantages |
| how-it-works.php | Customer journey |
| testimonials.php | Customer feedback |
| faq.php | Frequently asked questions |
| final-cta.php | Final conversion section |
| footer.php | Footer information and links |

### 6.2 Section Independence

Each section should:

- Have a clearly defined responsibility.
- Use data supplied by the controller or approved configuration mechanism.
- Avoid unnecessary dependencies on unrelated sections.
- Follow global design and theme rules.
- Support responsive layouts.
- Keep its own CSS and JavaScript inside its view when section-specific code is required.
- Avoid duplicating shared functionality.

## 7. Reusable Components

Reusable components belong in:

`app/Views/website/components/`

Potential components:

```text
components/
├── buttons/
├── cards/
├── forms/
├── badges/
├── modals/
└── alerts/
```

Create component files only when reuse is justified.

Examples:
- A common CTA button.
- A reusable badge.
- A shared form field.
- A modal used on multiple pages.
- A reusable card where its structure is genuinely shared.

The service card must follow the dedicated configurable service-card architecture. Do not create a separate hardcoded card implementation for every service.

## 8. CSS and JavaScript Placement Rules

The following rules are mandatory for the frontend architecture.

| Code Type | Location |
|---|---|
| Global website CSS | `resources/css/website.css` |
| Global theme CSS | `resources/css/theme.css` |
| Shared website JavaScript | `resources/js/website/` |
| Section-specific CSS | Corresponding section view |
| Section-specific JavaScript | Corresponding section view |
| Page-specific CSS | Corresponding page view |
| Page-specific JavaScript | Corresponding page view |
| Global website settings | Designated global configuration location |

Do not create separate CSS or JavaScript files for individual homepage sections unless a later approved project decision changes this rule.

Avoid loading the same global stylesheet or script repeatedly from individual section views.

## 9. Data Flow to Views

Views should receive prepared data rather than directly performing complex database operations.

Proposed flow:

```text
Browser Request
      |
      v
CodeIgniter Route
      |
      v
Controller
      |
      v
Business Services / Models
      |
      v
Prepared View Data
      |
      v
Layout
      |
      v
Page View
      |
      v
Section Views
      |
      v
Rendered HTML
```

Responsibilities:

- Controllers coordinate the request.
- Services handle business operations.
- Models manage database access.
- Views display prepared data.
- Layouts provide shared structure.

Views must not contain unnecessary database queries or complex business logic.

## 10. Dynamic Website Content

The architecture should support database-driven content where administrative configuration is required.

Examples:

- Announcement messages.
- Hero slides.
- Trust indicators.
- Service cards.
- Pricing plans.
- Testimonials.
- FAQ entries.
- Footer information.

Section views should receive the relevant content through prepared data.

The visibility of a section or service should be controlled by the approved configuration mechanism, not by manually editing its HTML.

## 11. Centralized Theme Integration

The shared website layout must support the centralized theme system.

Requirements:

1. Obtain the active theme identifier from the approved settings mechanism.
2. Render the theme identifier on the root website element using `data-theme`.
3. Load the global theme variables.
4. Ensure all sections use the shared theme system.
5. Avoid hardcoding theme-specific colors in individual section views.

Conceptual example:

```html
<html lang="en" data-theme="default">
```

The actual theme implementation is defined in `Color-Palette.md` and the relevant global development documentation.

## 12. Admin, Customer and Astrologer Views

The public website view structure should remain separate from authenticated application areas.

Proposed organization:

```text
app/Views/
├── website/
│
├── admin/
│   ├── layouts/
│   ├── pages/
│   └── components/
│
├── customer/
│   ├── layouts/
│   ├── pages/
│   └── components/
│
└── astrologer/
    ├── layouts/
    ├── pages/
    └── components/
```

These are proposed logical boundaries. Their detailed view structures will be defined when the corresponding modules are designed.

## 13. Security and Output Handling

All view output must follow secure rendering practices.

Requirements:

- Escape user-controlled text before displaying it.
- Validate and sanitize data on the server.
- Do not trust frontend validation alone.
- Avoid rendering arbitrary HTML from database content.
- Restrict administrative rich-text and configuration capabilities.
- Use CSRF protection for applicable forms.
- Do not expose sensitive data in page source.
- Ensure private information is displayed only to authorized users.

Use CodeIgniter's escaping helpers and safe rendering conventions appropriately.

## 14. Performance and Maintainability

- Avoid unnecessary nested view includes.
- Avoid loading unused page assets.
- Reuse shared components where appropriate.
- Keep view files readable and focused.
- Optimize images and other static assets.
- Avoid duplicated markup.
- Keep the number of view files proportional to actual application requirements.

## 15. Related Documents

- `System-Architecture.md`
- `Website-Pages-and-Routes.md`
- `Homepage-Layout-and-Section-Order.md`
- `CSS-JavaScript-Architecture.md`
- `Asset-and-Image-Architecture.md`
- `Folder-Structure.md`
- `Design-Guidelines.md`
- `Color-Palette.md`
- `Service-Card-Design-Guidelines.md`

## 16. Acceptance Checklist

- [ ] Main public website layout is defined.
- [ ] Individual page views are separated from layouts.
- [ ] Homepage sections are maintained independently.
- [ ] The approved 13-section order is preserved.
- [ ] Reusable components have clear responsibilities.
- [ ] Section-specific CSS and JavaScript follow the agreed placement rules.
- [ ] Global styles and scripts are centralized.
- [ ] Views receive prepared data.
- [ ] Theme selection is centralized.
- [ ] Public and authenticated view areas are separated.
- [ ] Output escaping and security requirements are followed.
- [ ] No unnecessary files or duplicated markup are introduced.

---

**End of Document**