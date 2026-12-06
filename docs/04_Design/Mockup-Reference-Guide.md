# VedicInsight â€“ Mockup Reference Guide

**Document Version:** 1.0  
**Project:** Vedic Insight  
**Brand:** VedicInsight  
**Status:** Initial specification

## 1. Purpose

This document identifies the supplied website mockups and defines how developers should use them as visual references.

The mockups provide the visual direction for the VedicInsight homepage and its individual sections.

They should guide implementation while preserving the approved website architecture, responsive behavior, and centralized theme system.

## 2. Mockup Location

All original mockup images must be preserved in:

`docs/04_Design/mockup/`

Do not overwrite or delete the original mockup files.

## 3. Supplied Mockup Files

The project currently includes the following full-page and individual-section references:

| No. | Mockup File | Website Section |
|---:|---|---|
| 1 | `VedicInsight Astrology Website Mockup.png` | Complete homepage |
| 2 | `01-announcement-bar.png` | Announcement Bar |
| 3 | `02-header-navigation.png` | Header & Navigation |
| 4 | `03-hero-slider.png` | Hero Slider |
| 5 | `04-trust-indicators.png` | Trust Indicators |
| 6 | `05-about-vedicinsight.png` | About VedicInsight |
| 7 | `06-astrology-services.png` | Astrology Services |
| 8 | `07-pricing-plans.png` | Pricing Plans |
| 9 | `08-why-choose-vedicinsight.png` | Why Choose VedicInsight |
| 10 | `09-how-it-works.png` | How It Works |
| 11 | `10-client-testimonials.png` | Client Testimonials |
| 12 | `11-faq.png` | Frequently Asked Questions |
| 13 | `12-final-call-to-action.png` | Final CTA |
| 14 | `13-footer.png` | Footer |

Additional visual assets:

- `logo-header.png`
- `logo-footer.png`
- `logo-text.png`
- `zodiac icon sprite sheet.webp`

## 4. Approved Homepage Section Order

The homepage should follow this order:

1. Announcement Bar
2. Header & Navigation
3. Hero Slider
4. Trust Indicators
5. About VedicInsight
6. Astrology Services
7. Pricing Plans
8. Why Choose VedicInsight
9. How It Works
10. Client Testimonials
11. FAQ
12. Final Call-to-Action
13. Footer

The full-page mockup should be used to understand the overall visual flow. Individual mockups should be used when implementing their respective sections.

## 5. Mockup Implementation Rules

1. Use the relevant individual mockup as the primary visual reference for its section.
2. Use the full-page mockup to maintain overall consistency.
3. Preserve the approved section order.
4. Do not arbitrarily redesign a section during implementation.
5. Adapt layouts for desktop, tablet, and mobile.
6. Use the centralized typography and color systems.
7. Keep shared components consistent across sections.
8. Do not copy mockup dimensions blindly when responsive behavior requires adjustments.
9. Do not introduce new sections without approval.
10. Record approved deviations from the mockups in the project decision log.

## 6. Services Mockup â€“ Important Clarification

The supplied Services mockup visually presents six cards.

However, the initial website requirement is to display nine active services.

The implementation must use the approved nine-service catalog and not restrict the website to six cards simply because the mockup shows six.

Initial layout:

| Screen | Columns |
|---|---:|
| Desktop | 3 |
| Tablet | 2 |
| Mobile | 1 |

The service card appearance and configurable behavior are defined separately in:

`docs/04_Design/Service-Card-Design-Guidelines.md`

## 7. Theme Compatibility

The mockups provide the initial visual direction, but the website must support the centralized theme system.

Requirements:

- Do not hardcode the mockup's colors throughout individual sections.
- Use centralized CSS theme variables.
- Ensure all sections support approved theme presets.
- Preserve contrast and readability when switching themes.
- Do not let theme changes break layout, typography, or decorative elements.

Refer to:

`docs/04_Design/Color-Palette.md`

## 8. Responsive Adaptation

The mockups should not be treated as desktop-only implementation instructions.

Every section must be adapted for:

- Desktop.
- Tablet.
- Mobile.

Check:

- Content alignment.
- Image cropping.
- Text wrapping.
- Navigation behavior.
- Card arrangement.
- Button placement.
- Section spacing.
- Decorative elements.

Responsive changes should preserve the design's overall identity.

## 9. Mockup Asset Preservation

Original mockups and logo assets are reference materials.

- Preserve original filenames.
- Keep original files unchanged.
- Store optimized production assets separately.
- Do not use screenshots as substitutes for actual HTML/CSS components.
- Do not assume supplied images have transparent backgrounds.
- Prepare additional logo variants separately when needed.

## 10. Design Approval and Change Management

If implementation requires a meaningful visual change:

1. Identify the relevant mockup.
2. Explain why the change is needed.
3. Record the proposed change.
4. Obtain approval where the change affects the approved design.
5. Update the relevant design documentation.

Minor responsive adjustments and technical optimizations do not require changing the original mockup.

## 11. Final Decision

The supplied mockups are the primary visual references for the initial VedicInsight website.

The complete homepage mockup establishes the overall design direction, while individual section mockups guide implementation.

**Core principle: Follow the approved mockups, preserve the brand identity, and adapt intelligently for responsive screens and the centralized theme system.**

---

**Related Documents:**
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Typography.md`
- `docs/04_Design/Images-and-Icon-Guidelines.md`
- `docs/04_Design/Service-Card-Design-Guidelines.md`