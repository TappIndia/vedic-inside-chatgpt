# Vedic Insight – Pricing Module

**Project:** Vedic Insight  
**Module:** Pricing Plans  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Pricing section presents available pricing plans and helps visitors understand the cost and benefits of Vedic Insight services.

Pricing information must be transparent, configurable, and easy to compare.

## 2. Position

**Homepage order:** Section 7 of 13

**Location:** Directly after Astrology Services and before Why Choose VedicInsight.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/07-pricing-plans.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Follow the approved brand identity and design guidelines.

## 4. Content Requirements

Each pricing plan may include:

- Plan name.
- Price.
- Currency.
- Billing type or validity.
- Short description.
- Included services.
- Benefits and limitations.
- Featured or recommended label.
- CTA text.
- CTA destination.
- Terms and conditions.

Do not invent final prices, plan names, or benefits. These must be approved before publication.

## 5. Functional Requirements

- Display configured pricing plans.
- Support active/inactive plans.
- Support configurable display order.
- Highlight a featured plan when configured.
- Display plan details clearly.
- Link each CTA to the correct service, booking, or checkout flow.
- Support Hindi and English content.
- Allow administrators to update pricing information.
- Hide unpublished plans.

## 6. Pricing Configuration

The future administration system should support:

- Plan name and description.
- Price and currency.
- Validity or billing period.
- Included services.
- Optional benefits.
- Display order.
- Featured status.
- Active/inactive status.
- CTA label and destination.
- Terms and conditions.

Prices must be stored and displayed accurately. Any applicable taxes, additional fees, and refund conditions must be clearly disclosed.

## 7. Design Requirements

- Follow the approved VedicInsight brand identity.
- Use approved navy, royal blue, antique gold, champagne gold, and ivory colors.
- Use Cormorant Garamond for headings and Inter for body text.
- Make prices visually clear.
- Maintain consistent card spacing and alignment.
- Highlight featured plans without making other plans difficult to compare.
- Use clear CTA buttons.
- Avoid misleading discounts or urgency messages.

## 8. Responsive Requirements

### Desktop

- Display pricing cards in a balanced row.
- Keep plan features aligned for easy comparison.
- Maintain consistent card dimensions where practical.

### Tablet

- Adjust the number of columns.
- Maintain readable plan details.

### Mobile

- Stack pricing cards vertically.
- Keep prices and CTA buttons visible.
- Avoid horizontal scrolling.
- Ensure terms remain readable.

## 9. Accessibility

- Use semantic headings and lists.
- Present prices as readable text.
- Do not rely on color alone to identify featured plans.
- Ensure buttons and links have descriptive labels.
- Maintain sufficient contrast.
- Support keyboard navigation.
- Provide visible focus indicators.

## 10. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/pricing.php`

Section-specific CSS and JavaScript should remain inside this view according to the approved architecture.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

Avoid unnecessary JavaScript for displaying pricing information.

## 11. Payment and Checkout Considerations

The Pricing section may link to a future online payment flow.

Payment processing must be handled by the approved payment integration, not by frontend display code.

Before checkout, clearly show:

- Selected service or plan.
- Amount payable.
- Currency.
- Applicable taxes and fees.
- Validity or service conditions.
- Refund and cancellation terms.

Never expose payment secrets or gateway credentials in frontend code.

## 12. SEO Requirements

- Use descriptive plan headings.
- Keep plan descriptions clear and unique.
- Avoid misleading promotional claims.
- Ensure pricing content is crawlable where appropriate.
- Keep displayed prices consistent with the checkout amount.

## 13. Testing Checklist

- [ ] Only active plans are displayed.
- [ ] Plan names and descriptions are correct.
- [ ] Prices and currencies are accurate.
- [ ] Validity and benefits are clear.
- [ ] Featured plan styling works.
- [ ] CTA destinations are correct.
- [ ] Hindi and English content work.
- [ ] Desktop layout is correct.
- [ ] Tablet layout is correct.
- [ ] Mobile layout is correct.
- [ ] Theme switching works correctly.
- [ ] Checkout displays the correct amount.
- [ ] No console or server errors occur.

## 14. Related Documents

- `docs/12_Modules/README.md`
- `docs/01_Business/Pricing-Strategy.md`
- `docs/01_Business/Revenue-Model.md`
- `docs/02_Requirements/Functional-Requirements.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`

---

**End of Document**