# Vedic Insight – Hero Slider Module

**Project:** Vedic Insight  
**Module:** Hero Slider  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Hero Slider is the third section of the Vedic Insight homepage. It creates the first major visual impression and communicates the brand's core message, astrology services, and primary visitor actions.

## 2. Position

**Homepage order:** Section 3 of 13

**Location:** Directly below the Header Navigation.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/03-hero-slider.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Use the supplied mockups as visual references. Do not replace original mockup files.

## 4. Content Requirements

Each slide may contain:

- Main heading.
- Supporting description.
- Background image or visual.
- Optional decorative elements.
- Primary CTA.
- Optional secondary CTA.
- Text alignment and positioning.

All slide content should be configurable rather than permanently hardcoded.

## 5. Slider Functionality

The slider should support:

- Multiple slides.
- Automatic slide rotation.
- Previous and next controls.
- Slide indicators.
- Configurable transition effects.
- Configurable slide duration.
- Pause on hover where appropriate.
- Touch and swipe support on mobile.
- Individual slide activation and deactivation.
- Configurable slide ordering.

Automatic rotation must stop or pause when the visitor requests it, and should respect reduced-motion preferences.

## 6. Design Requirements

- Follow the approved VedicInsight brand identity.
- Use the approved navy, royal blue, antique gold, champagne gold, and ivory palette.
- Use Cormorant Garamond for headings and Inter for body text.
- Maintain strong text-to-background contrast.
- Keep CTA buttons visually prominent.
- Use high-quality, optimized background images.
- Avoid excessive decorative animations.
- Maintain consistent spacing and alignment.

## 7. Responsive Requirements

### Desktop

- Use the full hero layout shown in the approved mockup.
- Maintain the intended image and text balance.
- Keep CTA buttons clearly visible.

### Tablet

- Adjust text size and spacing.
- Ensure content remains readable.
- Prevent important visual elements from being cropped.

### Mobile

- Use a mobile-appropriate image position or alternative image where needed.
- Stack text and buttons when necessary.
- Keep slider controls easy to operate.
- Avoid excessive hero height.
- Ensure headings do not overflow.

## 8. Accessibility

- Use semantic section and heading structure.
- Provide meaningful alternative text for informative images.
- Use accessible labels for previous and next controls.
- Provide accessible slide indicators.
- Support keyboard navigation.
- Respect `prefers-reduced-motion`.
- Ensure text contrast is sufficient.
- Do not rely on automatic movement alone to communicate important information.

## 9. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/hero-slider.php`

Section-specific CSS and JavaScript should remain inside this view according to the approved architecture.

Use Vanilla JavaScript for slider interactions. Do not add an unnecessary slider framework.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

## 10. Configuration Requirements

The future administration system should allow authorized administrators to manage:

- Slide heading and description.
- Slide images.
- CTA text and destinations.
- Slide order.
- Active/inactive status.
- Slide duration.
- Transition style.
- Desktop and mobile image settings.
- Text alignment and positioning.

Validate uploaded images and restrict file types and sizes. Do not permit arbitrary HTML or JavaScript execution through slide content.

## 11. Performance Requirements

- Optimize images before publishing.
- Use appropriate image dimensions.
- Avoid loading unnecessary large assets.
- Prevent layout shifts.
- Load the first visible slide promptly.
- Lazy-load non-visible slide images where appropriate.
- Avoid excessive animation and JavaScript execution.

## 12. Testing Checklist

- [ ] First slide displays correctly.
- [ ] Previous and next controls work.
- [ ] Slide indicators work.
- [ ] Automatic rotation works when enabled.
- [ ] Pause behavior works.
- [ ] Touch and swipe work on mobile.
- [ ] CTA destinations are correct.
- [ ] Responsive layouts work.
- [ ] Images load without layout shifts.
- [ ] Reduced-motion preference is respected.
- [ ] Keyboard and screen-reader access are supported.
- [ ] Theme switching does not break the slider.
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