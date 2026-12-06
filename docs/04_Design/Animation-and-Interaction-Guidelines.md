# VedicInsight â€“ Animation and Interaction Guidelines

**Document Version:** 1.0  
**Project:** Vedic Insight  
**Brand:** VedicInsight  
**Status:** Initial specification

## 1. Purpose

Define standards for animations, transitions, hover effects, scrolling effects, and interactive visual feedback across the VedicInsight website.

Animations should make the interface feel polished and responsive without distracting visitors or affecting performance.

## 2. Animation Principles

- Use subtle and purposeful motion.
- Maintain a premium visual identity.
- Keep animations consistent across sections.
- Avoid excessive movement and visual distractions.
- Ensure animations work on desktop, tablet, and mobile.
- Respect accessibility preferences.
- Keep animations independent of the active color theme.

## 3. Approved Animation Types

The following animation types may be used where appropriate:

| Animation | Intended Usage |
|---|---|
| Fade | Content appearing smoothly |
| Slide | Sections and elements entering view |
| Scale | Subtle emphasis on cards or icons |
| Lift | Card hover elevation |
| Float | Decorative celestial elements |
| Rotate | Selected decorative SVG elements |
| Pulse | Subtle emphasis for selected indicators |
| Glow | Soft gold or theme-accent highlights |
| Accordion | Expanding and collapsing content |
| Carousel | Slider and testimonial movement |

Avoid using all animation types in every section.

## 4. Timing and Transitions

Suggested starting durations:

| Interaction | Duration |
|---|---:|
| Button hover | 150â€“250ms |
| Icon hover | 200â€“300ms |
| Card hover | 250â€“400ms |
| Fade | 300â€“500ms |
| Section reveal | 400â€“700ms |
| Decorative floating | 3â€“8 seconds |

Use smooth and natural easing functions.

Avoid long animations that delay access to important content.

## 5. Hover Effects

Possible hover effects:

- Slight card elevation.
- Border color enhancement.
- Soft shadow or glow.
- Icon background transition.
- Small arrow movement.
- Subtle image zoom.

Hover effects must not be the only way to reveal important information.

Provide equivalent focus feedback for keyboard users.

## 6. Scroll-Based Animations

Where appropriate, use subtle reveal effects as sections enter the viewport.

Requirements:

- Avoid delaying access to important content.
- Ensure content remains visible if JavaScript fails.
- Avoid excessive animations during scrolling.
- Do not repeatedly animate content unnecessarily.
- Consider mobile performance.

## 7. SVG and Decorative Animations

SVG elements may use:

- Rotation.
- Gentle floating.
- Stroke transitions.
- Opacity changes.
- Subtle scale effects.

Decorative animations must not interfere with meaningful content or interactive controls.

## 8. Centralized Configuration

Where reusable animations are needed, define approved animation styles and timing centrally.

Individual sections may select from approved animation options without creating inconsistent behavior.

For configurable service cards, animation settings may include:

- Animation type.
- Duration.
- Delay.
- Direction.
- Repeat behavior.
- Hover animation.
- Icon animation.

Follow the service card configuration rules in `Service-Card-Design-Guidelines.md`.

Do not allow arbitrary JavaScript execution through Admin Panel animation settings.

## 9. Accessibility and Reduced Motion

Respect the user's operating-system motion preference:

```css
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
    }
}
```

Also:

- Do not use flashing effects.
- Avoid motion that may cause discomfort.
- Keep essential content available without animation.
- Ensure focus states remain visible.

## 10. Performance Rules

- Prefer CSS transitions and animations for simple effects.
- Use Vanilla JavaScript only when interaction requires it.
- Avoid unnecessary animation libraries.
- Avoid animating expensive layout properties.
- Prefer transform and opacity for common effects.
- Avoid excessive simultaneous animations.
- Test on lower-powered mobile devices.

## 11. Theme Compatibility

Animations must work with all approved themes.

- Use theme variables for glow and accent colors.
- Do not hardcode theme-dependent colors.
- Theme changes should not restart or break unrelated animations.
- Preserve the same motion behavior across themes.

## 12. Testing Checklist

Verify:

- Buttons and links provide clear feedback.
- Cards animate smoothly.
- SVG animations remain visually consistent.
- Scroll reveals do not hide content.
- Mobile performance remains acceptable.
- Keyboard focus is visible.
- Reduced-motion preferences are respected.
- All approved color themes work correctly.

## 13. Final Decision

VedicInsight will use subtle, purposeful, performance-conscious animations.

**Core principle: Motion should enhance the experience, never obstruct the content or the user's control.**

---

**Related Documents:**
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Component-Design-Guidelines.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/04_Design/Service-Card-Design-Guidelines.md`