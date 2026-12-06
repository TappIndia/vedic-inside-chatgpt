# Vedic Insight – How It Works Module

**Project:** Vedic Insight  
**Module:** How It Works  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The How It Works section explains the process of using Vedic Insight services.

It helps visitors understand the steps involved in selecting a service, providing required information, completing payment where applicable, and receiving astrology guidance.

## 2. Position

**Homepage order:** Section 9 of 13

**Location:** Directly after Why Choose VedicInsight and before Testimonials.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/09-how-it-works.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Follow the approved brand identity and design guidelines.

## 4. Content Requirements

The section may explain the following general process:

1. **Choose a Service** – Explore available astrology services and select the appropriate one.
2. **Submit Required Details** – Provide the information required for the selected service.
3. **Complete Payment** – Pay securely when the selected service requires payment.
4. **Receive Guidance** – Receive the service or consultation through the method communicated by Vedic Insight.

The actual process may vary depending on the service. Do not imply that every service follows an identical workflow.

## 5. Functional Requirements

- Display configurable process steps.
- Support step number, title, description, and icon.
- Allow administrators to change step order.
- Support active/inactive visibility.
- Support Hindi and English content.
- Allow optional links to relevant service or booking pages.
- Keep the section informational unless an interactive feature is approved.

## 6. Design Requirements

- Follow the approved VedicInsight brand identity.
- Use approved navy, royal blue, antique gold, champagne gold, and ivory colors.
- Use Cormorant Garamond for headings and Inter for body text.
- Make the sequence easy to understand.
- Use consistent icons or illustrations.
- Use connecting lines or visual indicators where appropriate.
- Keep descriptions concise.
- Avoid unnecessary animation.

## 7. Responsive Requirements

### Desktop

- Display the steps in a horizontal sequence if supported by the mockup.
- Maintain clear visual connections between steps.
- Keep text aligned and readable.

### Tablet

- Adjust spacing and layout.
- Use fewer columns if necessary.

### Mobile

- Stack steps vertically when appropriate.
- Keep step numbers and icons visible.
- Maintain clear sequence indicators.
- Avoid horizontal overflow.

## 8. Accessibility

- Use semantic section and heading structure.
- Ensure step order is understandable without visual connectors.
- Provide meaningful text labels.
- Treat decorative icons as decorative.
- Maintain sufficient contrast.
- Support keyboard navigation for links.
- Respect reduced-motion preferences.

## 9. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/how-it-works.php`

Section-specific CSS and JavaScript should remain inside this view according to the approved architecture.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

Avoid unnecessary JavaScript for static process steps.

## 10. Content Management

The future administration system should support:

- Section heading.
- Step title.
- Step description.
- Step number or display order.
- Icon selection.
- Optional link label and destination.
- Hindi and English translations.
- Active/inactive status.

## 11. Accuracy Requirements

- Clearly distinguish between online and offline service delivery if both are offered.
- Do not promise a fixed delivery time unless it is approved and operationally supported.
- Explain any service-specific information requirements.
- Ensure payment descriptions match the actual checkout process.
- Keep the process consistent with the implemented booking and fulfillment workflow.

## 12. Testing Checklist

- [ ] All process steps display correctly.
- [ ] Step order is correct.
- [ ] Descriptions match the actual workflow.
- [ ] Icons display correctly.
- [ ] Optional links work.
- [ ] Hindi and English content work.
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