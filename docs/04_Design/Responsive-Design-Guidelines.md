# VedicInsight â€“ Responsive Design Guidelines

**Document Version:** 1.0  
**Project:** Vedic Insight  
**Brand:** VedicInsight  
**Status:** Initial specification

## 1. Purpose

Define responsive design standards for the VedicInsight website.

Every page, section, component, image, and interactive element must adapt properly to desktop, tablet, and mobile screens.

The website must provide a consistent experience without horizontal overflow, broken layouts, or unreadable content.

## 2. Responsive Design Principles

- Mobile-first development.
- Consistent visual identity across screen sizes.
- Flexible layouts and containers.
- Readable typography.
- Touch-friendly interactive elements.
- Optimized image presentation.
- Consistent spacing and alignment.
- Compatibility with all approved color themes.

## 3. Target Screen Sizes

Use the following as initial design reference ranges, not fixed device restrictions.

| Device | Reference Width |
|---|---:|
| Small Mobile | 320â€“374px |
| Mobile | 375â€“767px |
| Tablet | 768â€“1023px |
| Laptop | 1024â€“1279px |
| Desktop | 1280â€“1535px |
| Large Desktop | 1536px and above |

Use Tailwind CSS v4 responsive utilities and appropriate custom breakpoints when necessary.

## 4. Layout Guidelines

### Desktop
- Use spacious layouts.
- Maintain balanced content widths.
- Use multi-column grids where appropriate.
- Preserve the visual hierarchy of the mockups.

### Tablet
- Reduce unnecessary spacing.
- Adjust grid columns.
- Ensure navigation remains usable.
- Prevent content from becoming cramped.

### Mobile
- Use single-column layouts where appropriate.
- Stack content vertically.
- Keep buttons and controls touch-friendly.
- Avoid excessively large headings.
- Ensure images fit the available width.
- Prevent horizontal scrolling.

## 5. Service Cards

The initial service section must use:

| Device | Cards per Row |
|---|---:|
| Desktop | 3 |
| Tablet | 2 |
| Mobile | 1 |

Cards must maintain consistent spacing, readable descriptions, and usable CTAs.

Refer to `Service-Card-Design-Guidelines.md`.

## 6. Navigation

- Desktop navigation should display the approved main navigation.
- Tablet navigation should adapt without overlapping content.
- Mobile navigation should use an appropriate compact menu.
- Menu controls must be keyboard accessible.
- Dropdowns must work with touch and keyboard interaction.
- Navigation must remain usable across all themes.

## 7. Typography

- Use responsive heading sizes.
- Maintain comfortable paragraph line lengths.
- Prevent text clipping and overflow.
- Verify Hindi and English rendering separately.
- Preserve the approved font hierarchy.

Refer to `Typography.md`.

## 8. Images and Icons

- Use responsive image sizing.
- Preserve image aspect ratios where appropriate.
- Use suitable cropping and positioning.
- Avoid oversized decorative graphics on small screens.
- Keep icons recognizable at smaller sizes.
- Prevent image loading from causing layout shifts.

Refer to `Images-and-Icon-Guidelines.md`.

## 9. Forms and Interactive Elements

- Form fields should use available screen width.
- Labels and validation messages must remain readable.
- Buttons should be easy to tap.
- Modals and dialogs must fit smaller screens.
- Accordions and dropdowns must work with touch.
- Avoid hover-only interactions.

## 10. Responsive Spacing

Use consistent spacing tokens and responsive utilities.

Reduce excessive section padding on smaller screens while preserving sufficient breathing room.

Do not independently invent spacing values for every section when shared design tokens can be reused.

## 11. Theme Compatibility

All responsive layouts must support the centralized theme system.

Changing the root `data-theme` attribute must not break:

- Navigation.
- Cards.
- Buttons.
- Forms.
- Icons.
- Images.
- Responsive layouts.

Theme colors and responsive layout rules must remain separate concerns.

## 12. Performance

- Optimize images for different screen sizes.
- Avoid unnecessary JavaScript.
- Minimize layout shifts.
- Load below-the-fold images lazily where appropriate.
- Avoid excessive animation on mobile.
- Respect reduced-motion preferences.

## 13. Testing Checklist

Test the website at representative widths:

- 320px
- 375px
- 425px
- 768px
- 1024px
- 1280px
- 1440px
- 1920px

Verify:

- No horizontal overflow.
- No overlapping elements.
- Correct grid behavior.
- Readable text.
- Proper image cropping.
- Functional navigation.
- Usable forms and buttons.
- Consistent theme appearance.
- Correct Hindi and English rendering.

## 14. Final Decision

VedicInsight will follow a mobile-first responsive design approach using Tailwind CSS v4.

All sections must be tested on mobile, tablet, and desktop before approval.

**Core principle: One website, one consistent design identity, and a smooth experience on every screen size.**

---

**Related Documents:**
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Typography.md`
- `docs/04_Design/Images-and-Icon-Guidelines.md`
- `docs/04_Design/Component-Design-Guidelines.md`
- `docs/04_Design/Mockup-Reference-Guide.md`
- `docs/04_Design/Service-Card-Design-Guidelines.md`