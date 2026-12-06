# VedicInsight – Color Palette & Theme System

**Document Version:** 1.0  
**Project:** Vedic Insight  
**Brand:** VedicInsight  
**Folder:** `docs/04_Design/`  
**Status:** Initial specification

---

## 1. Purpose

This document defines the website's color palette and centralized theme-switching system.

The website must support changing its complete visual color theme from one central setting without manually editing individual pages, sections, cards, or components.

The theme system should support:

- Multiple predefined color themes.
- One-click theme switching from the Admin Panel.
- Centralized CSS variables.
- A single HTML theme attribute or class to activate a theme.
- Consistent colors across all website sections.
- Future custom themes.

## 2. Primary Brand Color Palette

The following palette is the initial VedicInsight brand palette.

| Color | Hex Code | Purpose |
|---|---|---|
| Midnight Navy | `#0B1220` | Main website background |
| Royal Blue | `#14233B` | Secondary backgrounds |
| Antique Gold | `#C5A15B` | Primary accent, borders and icons |
| Champagne Gold | `#E5CC91` | Headings and highlights |
| Warm Ivory | `#F7F3EA` | Primary light text |
| Muted Beige | `#B9B2A5` | Secondary text |

**Default theme:** Midnight Navy & Gold.

## 3. Typography

| Usage | Font |
|---|---|
| Headings | Cormorant Garamond |
| Body text | Inter |

Typography should remain consistent when changing color themes. A theme change must not unexpectedly change the website's font family, font sizes, or layout.

## 4. Centralized Theme System

### 4.1 Core requirement

All website colors must be controlled through centralized CSS custom properties.

Individual sections must not hardcode theme-dependent colors throughout their CSS.

The theme should be activated using one HTML attribute:

`data-theme="midnight-gold"`

Changing the attribute should update the complete website's color scheme.

### 4.2 Example HTML

```html
<html lang="en" data-theme="midnight-gold">
```

Alternative:

```html
<html lang="en" data-theme="emerald-gold">
```

### 4.3 Example CSS architecture

```css
/* Default theme */
:root,
[data-theme="midnight-gold"] {
    --page: #0B1220;
    --surface: #14233B;
    --card: #1B2550;

    --gold: #C5A15B;
    --champagne: #E5CC91;
    --ivory: #F7F3EA;
    --beige: #B9B2A5;

    --border: rgb(197 161 91 / 25%);
}

/* Emerald theme */
[data-theme="emerald-gold"] {
    --page: #042A21;
    --surface: #0B4436;
    --card: #0B5D46;

    --gold: #ECC86E;
    --champagne: #FAECC8;
    --ivory: #FAF6EC;
    --beige: #D0E6DA;

    --border: rgb(236 200 110 / 25%);
}

/* Maroon theme */
[data-theme="maroon-gold"] {
    --page: #1B0B10;
    --surface: #2B111A;
    --card: #3C1722;

    --gold: #E0B65A;
    --champagne: #F7E2BA;
    --ivory: #FAF6EC;
    --beige: #D9C6BE;

    --border: rgb(224 182 90 / 25%);
}

/* Common component colors */
body {
    background: var(--page);
    color: var(--ivory);
    transition: background-color 0.3s ease, color 0.3s ease;
}

.card {
    background: var(--card);
    border-color: var(--border);
}
```

This is an architectural example. Final variables and CSS organization will be implemented in the project's Tailwind CSS v4 CLI setup.

### 4.4 Theme naming convention

Use consistent theme identifiers:

| Theme Name | Theme Attribute |
|---|---|
| Midnight Navy & Gold | `midnight-gold` |
| Navy & Emerald | `navy-emerald` |
| Emerald & Gold | `emerald-gold` |
| Emerald Night | `emerald-night` |
| Royal Indigo & Saffron | `indigo-saffron` |
| Deep Maroon & Gold | `maroon-gold` |
| Forest & Gold | `forest-gold` |
| Ivory & Maroon | `ivory-maroon` |

These are proposed presets. The final palette values should be reviewed before activation.

## 5. One-Click Theme Switching

### 5.1 Admin Panel requirement

Provide a central setting:

**Admin Panel → Website Settings → Appearance → Active Theme**

The administrator should be able to select a theme from a dropdown.

Example:

- Midnight Navy & Gold
- Navy & Emerald
- Emerald & Gold
- Emerald Night
- Royal Indigo & Saffron
- Deep Maroon & Gold
- Forest & Gold
- Ivory & Maroon

When the administrator saves the selection:

1. Store the selected theme identifier in the website settings database.
2. Load the active theme when rendering the website.
3. Apply it through the root HTML `data-theme` attribute.
4. All sections and components should automatically use the new colors.

No individual section editing should be required.

### 5.2 Single-attribute switching

The implementation should make it possible to switch themes by changing only this attribute:

```javascript
document.documentElement.setAttribute(
    'data-theme',
    'emerald-gold'
);
```

This example demonstrates theme previewing. The production website should load its saved active theme from the central settings system.

### 5.3 Theme preview

If practical, provide an appearance preview in the Admin Panel before publishing a theme.

The administrator should be able to preview the available themes and then save the selected one.

## 6. Theme Configuration Architecture

Recommended structure:

```text
Admin Panel
    |
    v
Website Appearance Settings
    |
    v
Database: Website Settings
    |
    v
Active Theme Identifier
    |
    v
Root HTML data-theme attribute
    |
    v
Central Theme CSS Variables
    |
    v
All Website Sections and Components
```

The theme system should use a single source of truth.

Do not create separate theme settings for the Header, Hero, Services, Pricing, Footer, or other sections unless a future requirement explicitly needs section-level color overrides.

## 7. Color Usage Rules

| Element | Color Variable |
|---|---|
| Main page background | `--page` |
| Secondary section background | `--surface` |
| Cards | `--card` |
| Primary accent | `--gold` |
| Main headings | `--champagne` |
| Primary text | `--ivory` |
| Secondary text | `--beige` |
| Borders | `--border` |

All theme-dependent components should use these shared variables or their corresponding Tailwind theme utilities.

## 8. Accessibility and Responsive Requirements

- Maintain readable text/background contrast.
- Do not rely on color alone to communicate important information.
- Preserve visible keyboard focus indicators.
- Support mobile, tablet, and desktop layouts.
- Respect `prefers-reduced-motion`.
- Ensure theme changes do not break buttons, forms, icons, navigation, or other interactive elements.
- Light themes must use appropriate dark text and contrast values.

## 9. Important Development Rules

1. Do not hardcode theme-dependent colors throughout individual section files.
2. Keep theme definitions centralized.
3. Use CSS custom properties for shared color tokens.
4. Use one `data-theme` attribute or one root class to activate a theme.
5. Keep theme identifiers consistent between the database and CSS.
6. Do not allow arbitrary CSS or JavaScript to be entered through the Admin Panel.
7. Use predefined, validated theme presets.
8. All shared website components must support every approved theme.
9. Test all themes on the complete website before publishing.
10. Preserve the website's typography, layout, spacing, and component structure when switching themes.

## 10. Relationship with Tailwind CSS v4

The project uses Tailwind CSS v4 CLI.

The theme system must be integrated with the existing Tailwind v4 configuration and CSS architecture.

The supplied theme-switching example uses the Tailwind CDN v3 approach. Its CSS-variable concept is useful, but the production implementation must follow the project's Tailwind v4 CLI setup.

Do not introduce the Tailwind CDN into the production website.

## 11. Future Enhancements

Possible future features:

- Custom theme creation.
- Custom color selection.
- Theme duplication.
- Theme import/export.
- Theme scheduling.
- Separate preview and published themes.
- Theme version history.
- Per-section theme overrides, if genuinely required.

These features are not required for the initial implementation.

## 12. Final Decision

VedicInsight will use a **centralized, configurable theme system**.

The initial implementation must provide:

- One central active-theme setting.
- A dropdown in the Admin Panel.
- Multiple predefined theme presets.
- CSS custom properties for theme colors.
- One root `data-theme` attribute for activation.
- Automatic application across the entire website.

**Core principle: Change the website theme in one place, and the entire website should update automatically.**

---

**Related Documents:**
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Service-Card-Design-Guidelines.md`
- `docs/01_Business/Project-Details.md`
- `docs/03_Architecture/` (theme implementation architecture, when documented)