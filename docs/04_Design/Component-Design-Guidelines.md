# VedicInsight â€“ UI Components Guidelines

**Document Version:** 1.0  
**Project:** Vedic Insight  
**Brand:** VedicInsight  
**Status:** Initial specification

## 1. Purpose

Define consistent design and behavior standards for reusable website interface components.

Components must maintain a consistent appearance across all pages, sections, devices, and approved color themes.

## 2. Design Principles

All components should follow these principles:

- Premium and professional appearance.
- Clear visual hierarchy.
- Consistent spacing and alignment.
- Accessible interaction.
- Responsive behavior.
- Compatibility with the centralized theme system.
- Reusability wherever practical.

## 3. Buttons

### Primary Button
Used for the most important action in a section.

Examples:
- Book Consultation
- Get Started
- Explore Services

### Secondary Button
Used for supporting actions.

Examples:
- Learn More
- View Details
- Read More

### Text Button
Used for less prominent navigation or actions.

### Button requirements

- Consistent height, padding, typography, and corner radius.
- Clear hover, active, focus, and disabled states.
- Adequate contrast in every approved theme.
- Touch-friendly size on mobile.
- Clear action-oriented labels.

## 4. Cards

Cards may be used for services, pricing plans, features, testimonials, and other content.

Requirements:

- Consistent border and radius conventions.
- Appropriate background and text contrast.
- Balanced internal spacing.
- Clear content hierarchy.
- Responsive dimensions.
- Theme-aware colors and borders.
- Consistent hover and focus behavior.

Service cards must follow the dedicated document:

`docs/04_Design/Service-Card-Design-Guidelines.md`

## 5. Forms and Inputs

All forms should have:

- Visible labels.
- Clear placeholders where useful.
- Appropriate input types.
- Validation messages.
- Error and success states.
- Keyboard accessibility.
- Mobile-friendly spacing.
- Consistent focus indicators.

Do not use placeholder text as a replacement for a proper field label.

## 6. Navigation Elements

Navigation components include:

- Main navigation links.
- Dropdown menus.
- Mobile navigation.
- Breadcrumbs.
- Footer links.

Requirements:

- Clear active and hover states.
- Keyboard-accessible navigation.
- Appropriate focus indicators.
- Consistent spacing.
- Responsive mobile behavior.
- Sufficient contrast in every theme.

## 7. Badges and Labels

Badges may communicate:

- Featured.
- Popular.
- New.
- Recommended.
- Plan status.

Use badges selectively. Avoid unnecessary decorative labels.

## 8. Accordions and FAQs

Accordion components should:

- Clearly indicate expanded and collapsed states.
- Support keyboard interaction.
- Use accessible button controls.
- Avoid confusing animations.
- Preserve readable content spacing.

## 9. Modals and Dialogs

Modals may be used for:

- Confirmation.
- Important notices.
- Login or registration.
- Short forms.
- Additional information.

Requirements:

- Clear title and close control.
- Keyboard accessibility.
- Appropriate focus management.
- Mobile-friendly sizing.
- Clear confirmation and cancellation actions.

## 10. Interactive States

Every interactive component must define appropriate states:

| State | Requirement |
|---|---|
| Default | Normal appearance |
| Hover | Visual feedback for pointer interaction |
| Focus | Visible keyboard focus |
| Active | Feedback during interaction |
| Disabled | Clearly unavailable |
| Loading | Indication that an action is processing |
| Error | Clear indication of a problem |
| Success | Clear confirmation of completion |

## 11. Theme Compatibility

All reusable components must use centralized theme variables or theme-aware utility classes.

Requirements:

- Avoid hardcoded theme-dependent colors.
- Use shared color tokens.
- Maintain contrast across dark and light themes.
- Ensure borders, shadows, icons, and focus indicators adapt correctly.
- Do not change component layout merely because the color theme changes.

The active theme is controlled through the centralized `data-theme` attribute described in:

`docs/04_Design/Color-Palette.md`

## 12. Responsive Behavior

Components must work on desktop, tablet, and mobile.

Check:

- Button wrapping and alignment.
- Card stacking.
- Form field widths.
- Navigation usability.
- Modal dimensions.
- Touch target sizes.
- Text overflow.

## 13. Accessibility

- Use semantic HTML elements.
- Provide visible focus indicators.
- Support keyboard navigation.
- Use appropriate labels and accessible names.
- Maintain sufficient color contrast.
- Communicate errors in text, not color alone.
- Respect reduced-motion preferences.

## 14. Development Guidelines

- Build reusable components where practical.
- Avoid duplicating shared component styles.
- Keep section-specific CSS and JavaScript in their designated section view files, following the project's established architecture.
- Keep global and shared styles in the designated global CSS locations.
- Use Tailwind CSS v4 CLI and Vanilla JavaScript.
- Do not introduce unnecessary frontend frameworks.

## 15. Final Decision

VedicInsight will follow a consistent, accessible, responsive, and theme-aware UI component system.

**Core principle: Every reusable component should look consistent, behave predictably, and work across all approved themes and screen sizes.**

---

**Related Documents:**
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Typography.md`
- `docs/04_Design/Images-and-Icon-Guidelines.md`
- `docs/04_Design/Service-Card-Design-Guidelines.md`
- `docs/04_Design/Mockup-Reference-Guide.md`