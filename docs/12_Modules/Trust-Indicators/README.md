# Vedic Insight – Trust Indicators Module

**Project:** Vedic Insight  
**Module:** Trust Indicators  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Trust Indicators section builds visitor confidence by presenting genuine information about Vedic Insight, its services, and its customer experience.

It appears immediately after the Hero Slider.

## 2. Position

**Homepage order:** Section 4 of 13

## 3. Design Reference

Refer to:

- `docs/04_Design/mockup/04-trust-indicators.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Use the mockup as a visual reference while following the approved brand and design guidelines.

## 4. Content Requirements

Trust indicators may include:

- Years of experience.
- Number of consultations completed.
- Number of customers served.
- Number of astrology services offered.
- Customer satisfaction information.
- Other verified business credentials.

Only display figures and claims that have been verified and approved.

Do not use invented statistics, fake testimonials, unsupported certifications, or misleading guarantees.

## 5. Design Requirements

- Follow the VedicInsight brand identity.
- Use approved brand colors and typography.
- Keep indicators visually balanced.
- Use simple icons where appropriate.
- Make important numbers easy to read.
- Maintain consistent spacing.
- Avoid excessive decoration.

## 6. Functional Requirements

- Display configured trust indicators.
- Allow administrators to update labels and values.
- Support active/inactive status.
- Support configurable display order.
- Allow indicators to be hidden when no verified information is available.
- Ensure values are displayed accurately.

If animated number counters are used, they must not misrepresent the actual values.

## 7. Responsive Requirements

### Desktop

- Display indicators in a balanced horizontal layout.
- Maintain consistent spacing and alignment.

### Tablet

- Adjust the number of columns when necessary.
- Prevent text and numbers from overlapping.

### Mobile

- Stack indicators or use a compact grid.
- Keep labels readable.
- Avoid horizontal scrolling.

## 8. Accessibility

- Use meaningful text labels.
- Do not communicate information through icons or colors alone.
- Provide accessible names for decorative or informative icons as appropriate.
- Maintain sufficient contrast.
- Respect reduced-motion preferences if counters are animated.

## 9. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/trust-indicators.php`

Keep section-specific CSS and JavaScript inside this view according to the approved architecture.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

Avoid unnecessary JavaScript if the section only displays static values.

## 10. Administration Configuration

The future administration system may provide:

- Indicator title.
- Indicator value.
- Description or supporting label.
- Icon selection.
- Display order.
- Active/inactive status.
- Optional animation setting.

All displayed claims must be reviewed before publication.

## 11. Performance Requirements

- Keep the section lightweight.
- Prefer optimized SVG icons.
- Avoid unnecessary animation libraries.
- Prevent layout shifts.
- Avoid loading large images when simple icons are sufficient.

## 12. Testing Checklist

- [ ] All displayed values are verified.
- [ ] Labels and descriptions are correct.
- [ ] Icons display correctly.
- [ ] Indicator order is correct.
- [ ] Active/inactive settings work.
- [ ] Desktop layout is correct.
- [ ] Tablet layout is correct.
- [ ] Mobile layout is correct.
- [ ] Text is readable and accessible.
- [ ] Theme switching works correctly.
- [ ] No console or server errors occur.

## 13. Related Documents

- `docs/12_Modules/README.md`
- `docs/03_Architecture/Homepage-Layout-and-Section-Order.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/04_Design/Animation-and-Interaction-Guidelines.md`

---

**End of Document**