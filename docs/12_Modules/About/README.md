# Vedic Insight – About Module

**Project:** Vedic Insight  
**Module:** About VedicInsight  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The About section introduces Vedic Insight to visitors. It explains the brand's purpose, approach to Vedic astrology, values, and commitment to providing meaningful astrology guidance.

It should build trust and help visitors understand the platform before exploring its services.

## 2. Position

**Homepage order:** Section 5 of 13

**Location:** Directly after Trust Indicators and before Astrology Services.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/05-about-vedicinsight.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Use the supplied mockups as visual references. Preserve the original mockup files.

## 4. Content Requirements

The section may contain:

- Section heading.
- Brand introduction.
- Short description of VedicInsight.
- Explanation of the platform's approach to astrology.
- Supporting image or illustration.
- Key brand values.
- CTA linking to the appropriate About page or another approved destination.

### Brand Positioning

VedicInsight aims to make traditional Vedic astrology guidance accessible through a clear, approachable, and user-friendly online platform.

The brand tagline is:

**Discover • Understand • Transform**

Content should communicate guidance and understanding without promising guaranteed outcomes.

## 5. Design Requirements

- Follow the approved brand identity.
- Use the approved navy, royal blue, antique gold, champagne gold, and ivory palette.
- Use Cormorant Garamond for headings and Inter for body text.
- Maintain a balanced text-and-image composition.
- Use appropriate imagery that supports the brand's identity.
- Keep the section visually consistent with adjacent homepage sections.
- Use subtle decorative elements only where appropriate.

## 6. Functional Requirements

- Display the approved About content.
- Support configurable heading and description.
- Support an optional image or illustration.
- Support configurable CTA text and destination.
- Allow administrators to update content.
- Support Hindi and English content.
- Allow the section to be enabled or disabled through website configuration.

## 7. Responsive Requirements

### Desktop

- Follow the composition shown in the approved mockup.
- Maintain a balanced relationship between text and image.
- Keep CTA visible and accessible.

### Tablet

- Adjust column proportions and spacing.
- Prevent image and text overlap.

### Mobile

- Stack content vertically.
- Keep the heading and description readable.
- Resize images appropriately.
- Ensure the CTA is easy to tap.

## 8. Accessibility

- Use a semantic `<section>` element.
- Use a logical heading hierarchy.
- Provide meaningful alternative text for informative images.
- Use empty alternative text for purely decorative images.
- Maintain sufficient text contrast.
- Ensure CTA links have descriptive labels.
- Support keyboard navigation.

## 9. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/about.php`

Section-specific CSS and JavaScript should remain inside this view according to the approved architecture.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

Avoid unnecessary JavaScript for primarily informational content.

## 10. Content Management

The future administration system should support:

- Section heading.
- Introduction text.
- Supporting content.
- Image selection.
- Image alternative text.
- CTA label and destination.
- Hindi and English translations.
- Section visibility.
- Content update status.

All content should be reviewed before publication.

## 11. SEO Requirements

- Use a meaningful heading.
- Write natural, descriptive content.
- Avoid keyword stuffing.
- Use descriptive image alternative text.
- Link to the approved About page when available.
- Keep homepage content concise and avoid duplicating the full About page.

## 12. Testing Checklist

- [ ] Heading and description display correctly.
- [ ] Brand message is accurate.
- [ ] Image loads correctly.
- [ ] Image alternative text is appropriate.
- [ ] CTA destination is correct.
- [ ] Hindi and English content display correctly.
- [ ] Desktop layout is correct.
- [ ] Tablet layout is correct.
- [ ] Mobile layout is correct.
- [ ] Theme switching works correctly.
- [ ] Accessibility requirements are satisfied.
- [ ] No console or server errors occur.

## 13. Related Documents

- `docs/12_Modules/README.md`
- `docs/03_Architecture/Homepage-Layout-and-Section-Order.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/04_Design/Images-and-Icon-Guidelines.md`

---

**End of Document**