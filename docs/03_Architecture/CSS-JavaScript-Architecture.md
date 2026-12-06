# CSS and JavaScript Architecture

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Proposed â€” Pending Implementation Verification  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the CSS and JavaScript architecture for the Vedic Insight website.

The objectives are to:

- Establish a consistent CSS structure using Tailwind CSS v4 CLI.
- Keep website-wide styling centralized.
- Support one-click theme switching across the entire website.
- Use Vanilla JavaScript without unnecessary dependencies.
- Keep section-specific CSS and JavaScript inside their respective PHP view files.
- Maintain responsive design, accessibility, performance, and security.

## 2. Technology Standards

| Area | Technology |
|---|---|
| Backend | CodeIgniter 4 |
| Styling | Tailwind CSS v4 |
| CSS Build | Tailwind CSS CLI |
| JavaScript | Vanilla JavaScript |
| View Engine | CodeIgniter PHP Views |
| Development Environment | WAMP |
| Browser Support | Modern desktop and mobile browsers |

Tailwind CSS must be installed and built locally through the CLI.

Do not use the Tailwind CDN for the production website.

## 3. CSS Architecture

### 3.1 Main CSS Files

The primary CSS source files are:

```text
resources/
â””â”€â”€ css/
    â”œâ”€â”€ website.css
    â””â”€â”€ theme.css
```

**website.css**

Responsibilities:

- Tailwind CSS import and configuration.
- Global website styles.
- Shared utility classes and component styles.
- Global typography and layout defaults.
- Common accessibility and interaction styles.

**theme.css**

Responsibilities:

- CSS custom properties.
- Theme color definitions.
- Theme-specific visual tokens.
- Shared design variables.
- Default theme configuration.

The exact import and build arrangement must follow the installed Tailwind CSS v4 setup.

### 3.2 Global CSS Rules

Global styles must be maintained in the designated global CSS files.

Examples include:

- Body and page defaults.
- Shared typography.
- Common buttons.
- Form controls.
- Navigation-wide styles.
- Shared containers.
- Global spacing and layout utilities.
- Theme variables.
- Reusable design tokens.

Avoid duplicating global styles inside individual section views.

### 3.3 Section-Specific CSS

**Important project rule:** Section-specific CSS must remain inside its respective PHP section view.

Example:

```text
app/
â””â”€â”€ Views/
    â””â”€â”€ website/
        â””â”€â”€ sections/
            â”œâ”€â”€ announcement_bar.php
            â”œâ”€â”€ navigation.php
            â”œâ”€â”€ hero_slider.php
            â”œâ”€â”€ services.php
            â””â”€â”€ footer.php
```

A section may contain its own scoped `<style>` block when necessary.

Example:

```php
<style>
    .services-section {
        /* Section-specific styles */
    }

    .services-section .service-card {
        /* Service card styles */
    }
</style>
```

Rules:

1. Keep section styles scoped to that section.
2. Use a unique section wrapper class or ID.
3. Do not create separate CSS files for individual homepage sections.
4. Do not place unrelated global styles inside section views.
5. Avoid repeating styles already available globally or through Tailwind utilities.
6. Keep section styles maintainable and reasonably small.

### 3.4 Page-Specific CSS

Styles required only by a particular page should remain with that page's PHP view.

Do not move page-specific styling into a global file unless it becomes genuinely reusable.

### 3.5 Tailwind CSS Class Detection

Tailwind CSS must be able to detect class names used in PHP views.

Development rules:

- Ensure relevant PHP view directories are included in Tailwind source detection.
- Use complete class names in source files.
- Avoid dynamically constructing Tailwind class names.
- For dynamic visual values, prefer CSS variables or predefined classes.
- Verify generated CSS after adding new PHP views or components.

## 4. Centralized Theme Management

### 4.1 Core Requirement

The complete website must support changing its visual theme through a single centralized setting.

The theme should be switchable using either:

- A central theme dropdown in the Admin Panel.
- A single root HTML attribute or class.

Changing the active theme must update all website sections consistently.

### 4.2 Theme Configuration Flow

```text
Admin Panel
    |
    v
Website Settings
    |
    v
Appearance / Active Theme
    |
    v
Database Theme Setting
    |
    v
Root HTML data-theme Attribute
    |
    v
CSS Custom Properties
    |
    v
Complete Website Theme
```

### 4.3 Root Theme Attribute

Use a root-level attribute to identify the active theme.

Example:

```html
<html lang="en" data-theme="default">
```

A different theme can be activated by changing only the attribute value.

Example:

```html
<html lang="en" data-theme="premium">
```

### 4.4 CSS Custom Properties

All theme-dependent colors and visual tokens must use CSS variables.

Example:

```css
:root,
[data-theme="default"] {
    --color-primary: #0B1220;
    --color-secondary: #14233B;
    --color-accent: #C5A15B;
    --color-highlight: #E5CC91;
    --color-background: #F7F3EA;
    --color-text-muted: #B9B2A5;
}

[data-theme="premium"] {
    --color-primary: #101827;
    --color-secondary: #1B2940;
    --color-accent: #D4AF62;
    --color-highlight: #F0D9A5;
    --color-background: #FAF5E9;
    --color-text-muted: #C3BBAA;
}
```

Usage:

```css
body {
    background-color: var(--color-background);
}

.primary-button {
    background-color: var(--color-accent);
    color: var(--color-primary);
}
```

These values are illustrative. The approved theme tokens must remain consistent with `Color-Palette.md`.

### 4.5 Theme Management Rules

1. Theme selection must be centralized.
2. All sections must use shared theme variables for theme-dependent styling.
3. Avoid hardcoding theme colors repeatedly in individual sections.
4. Theme identifiers must come from predefined, approved options.
5. Store the active theme identifier in website settings.
6. Render the selected theme on the root HTML element.
7. Ensure the selected theme applies to all pages and layouts.
8. New sections must follow the same theme system.
9. Theme changes must not require editing individual section files.
10. Validate text contrast and accessibility for every theme.

### 4.6 Future Theme Presets

The architecture should allow additional presets, such as:

- Default
- Premium Gold
- Modern
- Minimal
- Dark
- Light

These are possible future presets, not a commitment to launch all of them.

## 5. JavaScript Architecture

### 5.1 Main JavaScript Location

Global and shared JavaScript files should remain in:

```text
resources/
â””â”€â”€ js/
    â””â”€â”€ website/
```

This directory is intended for website-wide functionality and genuinely reusable scripts.

Examples:

- Shared navigation behavior.
- Global mobile menu behavior, if shared across pages.
- Common accessibility utilities.
- Shared form utilities.
- Reusable website-wide functionality.

The exact file inventory should be finalized during implementation.

### 5.2 Section-Specific JavaScript

**Important project rule:** Section-specific JavaScript must remain inside its respective PHP section view.

Example:

```php
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const section = document.querySelector('.hero-slider');

        if (!section) {
            return;
        }

        // Hero slider functionality
    });
</script>
```

Rules:

1. Keep section-specific scripts inside their corresponding PHP view.
2. Do not create separate JavaScript files for individual homepage sections.
3. Initialize scripts only when the relevant section exists.
4. Avoid duplicate event listeners.
5. Avoid unnecessary global variables.
6. Keep scripts small and focused.
7. Use shared JavaScript only when functionality is genuinely reusable.

### 5.3 Page-Specific JavaScript

JavaScript required only by a particular page should remain with that page's PHP view.

Do not move page-specific functionality into global JavaScript files without a clear reuse requirement.

### 5.4 JavaScript Standards

Use Vanilla JavaScript.

Prefer:

- `const` and `let`.
- Modern JavaScript syntax supported by target browsers.
- `addEventListener()`.
- `querySelector()` and `querySelectorAll()`.
- Small, reusable functions.
- Safe DOM manipulation.
- Clear initialization and cleanup logic where required.

Avoid:

- Unnecessary JavaScript libraries.
- Inline HTML event attributes such as `onclick`.
- Repeated event listener registration.
- Uncontrolled global variables.
- Unsafe HTML insertion.
- Duplicated functionality.

## 6. PHP View Integration

CSS and JavaScript must be organized according to the responsibility of each view.

| Code Type | Location |
|---|---|
| Global CSS | `resources/css/website.css` |
| Theme variables | `resources/css/theme.css` |
| Global/shared JavaScript | `resources/js/website/` |
| Section-specific CSS | Corresponding section PHP view |
| Section-specific JavaScript | Corresponding section PHP view |
| Page-specific CSS | Corresponding page PHP view |
| Page-specific JavaScript | Corresponding page PHP view |

The shared layout should load global CSS and JavaScript consistently.

Individual sections should not independently load the same global assets.

## 7. Dynamic Content and Configuration

Where PHP data controls visual presentation:

- Prefer predefined CSS classes.
- Use CSS custom properties for approved dynamic values.
- Use `data-*` attributes for section configuration.
- Encode PHP-generated values safely.
- Validate configuration values before rendering.
- Avoid generating arbitrary CSS or JavaScript from database content.

For complex configuration data, use safely encoded JSON rather than manually concatenating JavaScript strings.

## 8. Responsive Styling

All CSS and JavaScript must support:

- Desktop.
- Tablet.
- Mobile.

Responsive behavior must follow `Responsive-Design-Guidelines.md`.

Use Tailwind responsive utilities where appropriate.

Section-specific responsive rules must remain inside their corresponding section view when custom CSS is necessary.

## 9. Animation and Interaction

Animations and interactive behavior must follow `Animation-and-Interaction-Guidelines.md`.

Requirements:

- Prefer CSS transitions for simple visual effects.
- Use JavaScript only when interaction requires it.
- Avoid excessive animation.
- Respect `prefers-reduced-motion`.
- Prevent animations from interfering with usability.
- Ensure interactive controls work with keyboard navigation.

## 10. Performance Optimization

### CSS

- Build production CSS through Tailwind CLI.
- Minify production output.
- Avoid unnecessary duplicate rules.
- Remove unused CSS through correct source detection.
- Avoid oversized inline style blocks.
- Load global styles consistently.

### JavaScript

- Load scripts only where needed.
- Avoid unnecessary third-party dependencies.
- Prevent duplicate initialization.
- Keep scripts lightweight.
- Use deferred loading for external scripts where appropriate.
- Avoid blocking page rendering unnecessarily.

### Assets

- Optimize images before production use.
- Use suitable image formats.
- Load below-the-fold images lazily where appropriate.
- Provide image dimensions to reduce layout shifts.
- Avoid loading unused assets.

## 11. Security Requirements

1. Never execute arbitrary JavaScript supplied through the Admin Panel.
2. Do not allow unrestricted CSS injection through database settings.
3. Use predefined theme identifiers and approved design options.
4. Validate all dynamic configuration values.
5. Escape PHP-generated output appropriately.
6. Avoid unsafe DOM operations such as inserting untrusted content through `innerHTML`.
7. Follow CodeIgniter security and output-escaping practices.

## 12. Development and Production Build

Tailwind CSS v4 CLI must support two workflows:

**Development**

- Watch source files for changes.
- Rebuild CSS when relevant files change.
- Verify PHP view source detection.
- Test responsive styles and theme switching.

**Production**

- Generate optimized CSS.
- Minify output.
- Verify that all required classes are included.
- Load only the required production assets.

The actual CLI commands, package scripts, and generated output paths must be documented after inspecting the project's existing `package.json` and build configuration.

Do not assume that a new build system or directory structure is required if the project already has one.

## 13. Architecture Rules Summary

| Rule | Requirement |
|---|---|
| CSS framework | Tailwind CSS v4 |
| CSS build | Local Tailwind CLI |
| JavaScript | Vanilla JavaScript |
| Global CSS | Centralized |
| Theme variables | Centralized |
| Theme switching | One root attribute/class |
| Section CSS | Inside respective PHP view |
| Section JavaScript | Inside respective PHP view |
| Page-specific code | Inside respective page view |
| Arbitrary admin JavaScript | Not allowed |
| Production CSS | Optimized and minified |
| Responsive support | Desktop, tablet, mobile |

## 14. Related Documentation

- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/03_Architecture/Folder-Structure.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Typography.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/04_Design/Animation-and-Interaction-Guidelines.md`
- `docs/04_Design/Component-Design-Guidelines.md`

## 15. Pending Verification

Before implementation is finalized, verify:

- Existing Tailwind CSS v4 installation.
- Current `package.json` scripts.
- Actual CSS input and output paths.
- PHP view source detection.
- Global JavaScript loading strategy.
- Existing theme implementation, if any.
- Production build and minification process.

---

**Document Status:** Proposed Architecture  
**Version:** 1.0