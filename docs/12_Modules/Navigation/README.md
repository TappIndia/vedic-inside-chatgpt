# Vedic Insight – Navigation Module

**Project:** Vedic Insight  
**Module:** Header Navigation  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Navigation module provides the primary navigation system for the Vedic Insight website.

It helps visitors access important website pages, explore astrology services, find account options, and reach important actions.

## 2. Position

**Homepage order:** Section 2 of 13

**Location:** Directly below the Announcement Bar.

## 3. Design Reference

Refer to:

- `docs/04_Design/mockup/02-header-navigation.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`
- `docs/04_Design/mockup/logo-header.png`
- `docs/04_Design/mockup/logo-text.png`

Preserve the original logo artwork. The supplied PNG logo assets currently have opaque backgrounds; do not assume they are transparent.

## 4. Navigation Content

The navigation may include:

- Brand logo.
- Home.
- About.
- Services.
- Pricing.
- How It Works.
- Contact.
- Language selector.
- Customer account or login.
- Primary CTA.

Final labels, destinations, and visibility should follow the approved website page and route documentation.

## 5. Functional Requirements

The navigation should support:

- Clickable brand logo linking to the homepage.
- Working navigation links.
- Services dropdown or submenu where appropriate.
- Responsive mobile navigation.
- Mobile menu open and close controls.
- Language selection.
- Customer login or account access.
- Configurable CTA text and destination.
- Active navigation item indication.
- Keyboard navigation and accessible focus states.

Do not display links to pages that have not been approved or implemented.

## 6. Design Requirements

- Follow the VedicInsight brand identity.
- Use approved navy, gold, and ivory colors.
- Maintain clear visual separation from the announcement bar and hero section.
- Use approved typography.
- Keep navigation spacing consistent.
- Ensure logo and navigation text remain visually balanced.
- Use subtle hover and focus effects.

## 7. Responsive Requirements

### Desktop

- Display the logo and primary navigation horizontally.
- Keep important navigation links visible.
- Place the primary CTA clearly.
- Avoid wrapping that disrupts the header.

### Tablet

- Adjust spacing and navigation density.
- Use a compact layout when necessary.

### Mobile

- Display a compact header.
- Provide a menu toggle.
- Show navigation links in an accessible mobile menu.
- Prevent background scrolling when appropriate.
- Ensure menu controls are easy to tap.

## 8. Accessibility

- Use semantic `<nav>` markup.
- Provide accessible names for icon-only controls.
- Support keyboard navigation.
- Maintain visible focus indicators.
- Use `aria-expanded` and appropriate menu attributes.
- Ensure dropdowns work without mouse hover.
- Maintain sufficient color contrast.

## 9. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/navigation.php`

Section-specific CSS and JavaScript should remain inside the section view when required by the approved architecture.

Shared theme variables and global functionality should remain in their designated global files.

Use the centralized theme system based on CSS variables and the root `data-theme` attribute.

## 10. Testing Checklist

- [ ] Logo links to the homepage.
- [ ] Navigation links point to correct routes.
- [ ] Services submenu works if enabled.
- [ ] Mobile menu opens and closes.
- [ ] Language selector works when languages are configured.
- [ ] Login or account link works.
- [ ] CTA destination is correct.
- [ ] Keyboard navigation works.
- [ ] Active link state is correct.
- [ ] Layout works on desktop, tablet, and mobile.
- [ ] Theme switching updates navigation styling.
- [ ] No console or server errors occur.

## 11. Related Documents

- `docs/12_Modules/README.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`

---

**End of Document**