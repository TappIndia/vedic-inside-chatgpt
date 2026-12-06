# Vedic Insight – Testimonials Module

**Project:** Vedic Insight  
**Module:** Client Testimonials  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Testimonials section presents genuine customer feedback to help visitors understand the experiences of people who have used Vedic Insight services.

It should build trust through authentic, permission-based feedback.

## 2. Position

**Homepage order:** Section 10 of 13

**Location:** Directly after How It Works and before FAQ.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/10-client-testimonials.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Follow the approved brand identity and design guidelines.

## 4. Content Requirements

Each testimonial may contain:

- Customer display name or approved anonymous label.
- Customer feedback.
- Related service, if approved.
- Customer image or avatar, if permission is available.
- Rating, if collected through a genuine feedback process.
- Publication date, if appropriate.

Only publish authentic feedback with the customer's permission.

Do not create fake customer identities, reviews, ratings, or experiences.

## 5. Functional Requirements

- Display approved testimonials.
- Support multiple testimonials.
- Support configurable display order.
- Support active/inactive status.
- Support Hindi and English content.
- Support optional customer images.
- Support optional service references.
- Provide carousel controls if the approved design uses a slider.
- Allow administrators to review and approve testimonials before publication.

## 6. Design Requirements

- Follow VedicInsight brand identity.
- Use approved navy, royal blue, antique gold, champagne gold, and ivory colors.
- Use Cormorant Garamond for headings and Inter for body text.
- Keep testimonial text readable.
- Use consistent card styling.
- Display customer names clearly.
- Use subtle visual accents.
- Avoid excessive decorative effects.

## 7. Carousel Behaviour

If testimonials are displayed in a carousel:

- Provide previous and next controls.
- Provide accessible slide indicators where appropriate.
- Support touch interaction on mobile.
- Avoid excessively fast automatic rotation.
- Allow visitors to pause or stop automatic movement.
- Respect reduced-motion preferences.
- Ensure testimonials remain accessible without JavaScript.

## 8. Responsive Requirements

### Desktop

- Display multiple testimonial cards as supported by the mockup.
- Maintain consistent spacing and alignment.

### Tablet

- Reduce the number of visible cards where necessary.
- Maintain readable testimonial content.

### Mobile

- Display one card at a time when using a carousel.
- Provide easy-to-use navigation controls.
- Prevent horizontal overflow.
- Keep text and controls readable.

## 9. Accessibility

- Use semantic section and heading structure.
- Provide accessible labels for carousel controls.
- Support keyboard navigation.
- Maintain visible focus indicators.
- Provide appropriate alternative text for customer images.
- Do not rely on star icons alone to communicate ratings.
- Respect reduced-motion preferences.

## 10. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/testimonials.php`

Section-specific CSS and JavaScript should remain inside this view according to the approved architecture.

Use Vanilla JavaScript for any required carousel interactions.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

## 11. Content Management

The future administration system should support:

- Customer display name.
- Testimonial text.
- Related service.
- Optional customer image.
- Optional rating.
- Language.
- Display order.
- Approval status.
- Active/inactive status.

Provide a moderation process before testimonials become publicly visible.

## 12. Privacy and Authenticity

- Obtain permission before publishing identifiable customer information.
- Allow anonymous display where appropriate.
- Do not expose private consultation details.
- Do not publish sensitive personal information.
- Provide a way to remove or update a testimonial when justified.
- Do not edit customer feedback in a way that changes its meaning.

## 13. Testing Checklist

- [ ] Only approved testimonials are displayed.
- [ ] Testimonial text is accurate.
- [ ] Customer names and images have appropriate permission.
- [ ] Ratings are genuine, if displayed.
- [ ] Display order is correct.
- [ ] Carousel controls work, if enabled.
- [ ] Keyboard navigation works.
- [ ] Hindi and English content work.
- [ ] Desktop layout is correct.
- [ ] Tablet layout is correct.
- [ ] Mobile layout is correct.
- [ ] Theme switching works correctly.
- [ ] No console or server errors occur.

## 14. Related Documents

- `docs/12_Modules/README.md`
- `docs/03_Architecture/Homepage-Layout-and-Section-Order.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/04_Design/Animation-and-Interaction-Guidelines.md`

---

**End of Document**