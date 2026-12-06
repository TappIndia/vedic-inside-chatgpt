# Vedic Insight – CSS Development Guidelines

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Development Guideline  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document defines CSS and styling standards for the Vedic Insight website.

The objective is to maintain consistent styling, responsive layouts, reusable design patterns, and centralized theme management.

## 2. CSS Technology

| Item | Standard |
|---|---|
| CSS Framework | Tailwind CSS v4 |
| Build Method | Tailwind CSS CLI |
| Custom Styling | Standard CSS |
| Theme Management | CSS Custom Properties |
| JavaScript Dependency | None required for basic styling |

Do not use Tailwind CSS through CDN in the production architecture.

## 3. Core Styling Principles

- Follow the approved design guidelines and mockups.
- Prefer reusable styling patterns.
- Avoid unnecessary CSS duplication.
- Keep selectors simple and maintainable.
- Use semantic class names for custom components.
- Avoid excessive use of `!important`.
- Do not introduce another CSS framework without approval.
- Ensure that styles do not unintentionally affect unrelated sections.

## 4. Centralized Theme Architecture

The entire website must support centralized theme switching.

Use CSS custom properties and a root `data-theme` attribute.

Example:

```css
:root {
    --color-midnight-navy: #0B1220;
    --color-royal-blue: #14233B;
    --color-antique-gold: #C5A15B;
    --color-champagne-gold: #E5CC91;
    --color-warm-ivory: #F7F3EA;
    --color-muted-beige: #B9B2A5;
}

:root[data-theme="default"] {
    --color-background: var(--color-midnight-navy);
    --color-surface: var(--color-royal-blue);
    --color-primary: var(--color-antique-gold);
    --color-text: var(--color-warm-ivory);
}
```

Components should use semantic variables rather than hardcoded theme colors.

Example:

```css
body {
    background-color: var(--color-background);
    color: var(--color-text);
}

.button-primary {
    background-color: var(--color-primary);
}
```

The active theme should be manageable through the central website appearance settings.

## 5. Brand Color Palette

| Color | Hex | Intended Use |
|---|---|---|
| Midnight Navy | `#0B1220` | Main dark backgrounds |
| Royal Blue | `#14233B` | Secondary surfaces |
| Antique Gold | `#C5A15B` | Primary accents |
| Champagne Gold | `#E5CC91` | Highlights and premium accents |
| Warm Ivory | `#F7F3EA` | Light text and backgrounds |
| Muted Beige | `#B9B2A5` | Secondary text |

Use approved semantic theme variables wherever possible.

## 6. Tailwind CSS Standards

- Use Tailwind utility classes for common layout and styling.
- Use responsive variants for breakpoint-specific behavior.
- Use custom CSS for complex components and theme behavior.
- Keep the Tailwind source and generated output in the approved build structure.
- Avoid creating unnecessary custom utilities.
- Use consistent spacing and sizing patterns.

## 7. Responsive Design

Follow a mobile-first approach.

Expected service card grid:

| Device | Columns |
|---|---:|
| Mobile | 1 |
| Tablet | 2 |
| Desktop | 3 |

Use responsive utilities and test actual layouts at relevant viewport sizes.

Do not assume that desktop layouts will automatically work on mobile.

## 8. Component and Section Styling

- Keep shared component styles consistent.
- Use reusable design patterns where appropriate.
- Avoid leaking styles between sections.
- Follow the approved 13-section homepage order.
- Preserve each section's intended visual identity.
- Keep section-specific CSS inside its designated PHP section view when required by the project architecture.
- Keep global styles and shared theme rules in the designated global CSS files.

Do not create separate CSS files for individual homepage sections unless the project owner approves a change.

## 9. Typography

Use the approved typography system:

- Cormorant Garamond for headings.
- Inter for body text.

Use consistent font weights, line heights, and responsive sizing.

## 10. Animation and Transitions

- Prefer CSS transitions for simple hover effects.
- Avoid excessive or distracting motion.
- Respect `prefers-reduced-motion`.
- Keep animation durations consistent.
- Avoid expensive animation of layout properties when possible.
- Ensure interactive elements remain usable without animation.

## 11. CSS Organization

The approved global CSS locations include:

```text
resources/
└── css/
    ├── website.css
    └── theme.css
```

Section-specific CSS should remain within the corresponding section view according to the approved architecture.

Keep the global theme system separate from individual section presentation.

## 12. Accessibility

- Maintain sufficient text and background contrast.
- Do not communicate important information through color alone.
- Provide visible keyboard focus states.
- Avoid text that becomes unreadable at smaller sizes.
- Support reduced-motion preferences.
- Ensure interactive controls have clear visual states.

## 13. Performance

- Remove unused CSS where practical.
- Use the Tailwind build process for production assets.
- Avoid unnecessary large background images.
- Prefer optimized image formats.
- Avoid excessive selector complexity.
- Minimize repeated overrides.

## 14. CSS Review Checklist

- [ ] Follows the approved design system.
- [ ] Uses centralized theme variables.
- [ ] Works with the active theme.
- [ ] Uses Tailwind CSS v4 conventions.
- [ ] Supports mobile, tablet, and desktop.
- [ ] Avoids unintended style leakage.
- [ ] Includes accessible focus states.
- [ ] Respects reduced-motion preferences.
- [ ] Avoids unnecessary CSS duplication.
- [ ] Has been checked in the browser.

## 15. Related Documents

- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/11_Development/Coding-Standards.md`

---

**End of Document**