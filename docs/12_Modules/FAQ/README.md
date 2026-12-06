# Vedic Insight – FAQ Module

**Project:** Vedic Insight  
**Module:** Frequently Asked Questions  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The FAQ section answers common questions about Vedic Insight, its astrology services, booking process, payments, consultations, and customer support.

It helps visitors find essential information without needing to contact support for every question.

## 2. Position

**Homepage order:** Section 11 of 13

**Location:** Directly after Testimonials and before Final CTA.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/11-faq.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Follow the approved brand identity and design guidelines.

## 4. Content Requirements

FAQ content may cover:

- General information about Vedic Insight.
- Vedic astrology services.
- Birth chart analysis.
- Kundli matching.
- Career and business guidance.
- Marriage and relationship guidance.
- Financial astrology.
- Horoscope and predictions.
- Booking and consultation process.
- Required customer information.
- Payment methods.
- Service delivery.
- Cancellation and refund policies.
- Privacy and data protection.
- Customer support.

Only publish answers that reflect actual business policies and implemented functionality.

## 5. Functional Requirements

- Display multiple questions and answers.
- Support expandable and collapsible answers.
- Allow visitors to open and close individual questions.
- Support configurable FAQ ordering.
- Support categories where needed.
- Support Hindi and English content.
- Allow administrators to add, edit, activate, and deactivate FAQs.
- Support an optional link to a relevant page.
- Keep answers readable on all screen sizes.

The default accordion behaviour should allow visitors to expand an answer without navigating away from the page.

## 6. Accordion Behaviour

- Display questions clearly.
- Indicate expanded and collapsed states.
- Use a clear expand/collapse icon.
- Allow keyboard interaction.
- Update `aria-expanded` correctly.
- Avoid excessive opening and closing animations.
- Do not hide essential information from search engines unnecessarily.

Whether multiple answers can remain open simultaneously should be configurable or follow the approved interaction design.

## 7. Design Requirements

- Follow the VedicInsight brand identity.
- Use approved navy, royal blue, antique gold, champagne gold, and ivory colors.
- Use Cormorant Garamond for headings and Inter for body text.
- Maintain clear separation between FAQ items.
- Use consistent borders, spacing, and icons.
- Keep answer text comfortable to read.
- Use subtle interaction effects.

## 8. Responsive Requirements

### Desktop

- Follow the layout shown in the approved mockup.
- Maintain comfortable spacing.
- Keep questions and answers readable.

### Tablet

- Adjust width and spacing.
- Avoid unnecessary horizontal gaps.

### Mobile

- Use a full-width or appropriately constrained accordion.
- Provide comfortable tap targets.
- Prevent text overflow.
- Keep expanded answers readable.
- Avoid horizontal scrolling.

## 9. Accessibility

- Use semantic section and heading structure.
- Implement accordion controls with accessible buttons.
- Use `aria-expanded` and `aria-controls`.
- Support keyboard interaction.
- Maintain visible focus indicators.
- Maintain sufficient text contrast.
- Ensure expanded state is communicated beyond color alone.

## 10. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/faq.php`

Section-specific CSS and JavaScript should remain inside this view according to the approved architecture.

Use Vanilla JavaScript for accordion interactions.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

## 11. Content Management

The future administration system should support:

- Question.
- Answer.
- Category.
- Language.
- Display order.
- Active/inactive status.
- Optional related page link.
- Content review status.

FAQ content should be reviewed whenever business policies or website functionality change.

## 12. SEO Requirements

- Use descriptive questions and answers.
- Write natural, useful content.
- Use appropriate heading hierarchy.
- Avoid duplicate or misleading answers.
- Keep FAQ content available in the rendered page.
- Consider structured FAQ data only when it complies with current search engine guidelines.

## 13. Testing Checklist

- [ ] All approved questions display correctly.
- [ ] Answers contain accurate information.
- [ ] Accordion opens and closes.
- [ ] Expanded state updates correctly.
- [ ] Keyboard interaction works.
- [ ] Hindi and English content work.
- [ ] FAQ ordering is correct.
- [ ] Active/inactive settings work.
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