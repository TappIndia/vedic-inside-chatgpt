# Vedic Insight – Final CTA Module

**Project:** Vedic Insight  
**Module:** Final Call to Action  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Final CTA section encourages visitors to take the next step after exploring the Vedic Insight homepage.

It should provide a clear invitation to explore services, request guidance, or begin an approved booking process.

## 2. Position

**Homepage order:** Section 12 of 13

**Location:** Directly after FAQ and before Footer.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/12-final-call-to-action.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Follow the approved brand identity and design guidelines.

## 4. Content Requirements

The section may contain:

- Main heading.
- Supporting description.
- Primary CTA.
- Optional secondary CTA.
- Background image, gradient, or decorative visual.
- Optional supporting brand message.

Suggested brand message:

**Discover • Understand • Transform**

The final heading and CTA wording should be approved before publication.

## 5. Functional Requirements

- Display configurable heading and description.
- Support configurable CTA text.
- Support configurable CTA destinations.
- Support one primary and an optional secondary CTA.
- Support Hindi and English content.
- Allow administrators to update content.
- Allow the section to be enabled or disabled through website configuration.

CTA destinations must point to approved and functional website routes.

## 6. Design Requirements

- Follow the VedicInsight brand identity.
- Use approved navy, royal blue, antique gold, champagne gold, and ivory colors.
- Use Cormorant Garamond for headings and Inter for body text.
- Make the primary CTA visually prominent.
- Maintain sufficient contrast.
- Use balanced spacing.
- Keep decorative elements subtle.
- Avoid misleading urgency or guaranteed-result claims.

## 7. Responsive Requirements

### Desktop

- Follow the approved mockup composition.
- Keep heading, description, and CTA visually balanced.
- Ensure CTA buttons are easy to identify.

### Tablet

- Adjust typography and spacing.
- Maintain clear content hierarchy.

### Mobile

- Stack CTA buttons when necessary.
- Use comfortable tap targets.
- Keep heading and description readable.
- Prevent horizontal overflow.

## 8. Accessibility

- Use semantic section and heading structure.
- Use descriptive CTA labels.
- Maintain sufficient contrast.
- Support keyboard navigation.
- Provide visible focus indicators.
- Provide alternative text for informative images.
- Respect reduced-motion preferences.

## 9. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/final-cta.php`

Section-specific CSS and JavaScript should remain inside this view according to the approved architecture.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

Avoid unnecessary JavaScript for static CTA content.

## 10. Content Management

The future administration system should support:

- Section heading.
- Supporting description.
- Primary CTA label and destination.
- Secondary CTA label and destination.
- Background visual settings.
- Hindi and English content.
- Section visibility.

Validate CTA destinations before publishing.

## 11. Performance Requirements

- Optimize background images.
- Avoid large unnecessary visual assets.
- Prevent layout shifts.
- Keep the section lightweight.
- Avoid excessive animation.

## 12. Testing Checklist

- [ ] Heading and description display correctly.
- [ ] Primary CTA text and destination are correct.
- [ ] Secondary CTA works when enabled.
- [ ] Hindi and English content work.
- [ ] Background visual loads correctly.
- [ ] Desktop layout is correct.
- [ ] Tablet layout is correct.
- [ ] Mobile layout is correct.
- [ ] Theme switching works correctly.
- [ ] Accessibility requirements are satisfied.
- [ ] No console or server errors occur.

## 13. Related Documents

- `docs/12_Modules/README.md`
- `docs/03_Architecture/Homepage-Layout-and-Section-Order.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`

---

**End of Document**