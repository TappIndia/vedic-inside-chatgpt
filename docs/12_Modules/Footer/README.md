# Vedic Insight – Footer Module

**Project:** Vedic Insight  
**Module:** Website Footer  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Footer is the final section of the Vedic Insight website. It provides visitors with important navigation links, brand information, contact details, legal links, and social media access.

It should help visitors find essential information and navigate to other parts of the website.

## 2. Position

**Homepage order:** Section 13 of 13

**Location:** At the bottom of the homepage and other website pages that use the main website layout.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/13-footer.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`
- `docs/04_Design/mockup/logo-footer.png`
- `docs/04_Design/mockup/logo-text.png`

Preserve the original logo artwork. The supplied PNG assets have opaque backgrounds; do not assume they are transparent.

## 4. Content Requirements

The Footer may contain the following groups:

### Brand Information

- Footer logo.
- Short brand description.
- Brand tagline: `Discover • Understand • Transform`.

### Quick Links

Links to approved website pages, such as:

- Home.
- About.
- Services.
- Pricing.
- Contact.

### Services

Links to selected active astrology services.

### Contact Information

- Approved business email.
- Approved phone number.
- Approved business address, if applicable.
- Customer support information.

Do not invent contact details.

### Legal Links

- Privacy Policy.
- Terms and Conditions.
- Refund and Cancellation Policy.
- Disclaimer.

Display legal links only when the corresponding pages are available.

### Social Media

Links to official VedicInsight social media profiles, when configured.

### Copyright

Display the approved copyright notice and current year.

## 5. Functional Requirements

- Display configured footer content.
- Support navigation links.
- Support configurable link groups.
- Support active service links.
- Support official social media links.
- Support Hindi and English content.
- Support configurable contact details.
- Support legal page links.
- Allow administrators to update footer content.
- Ensure links point to valid destinations.

## 6. Design Requirements

- Follow the VedicInsight brand identity.
- Use approved navy, royal blue, antique gold, champagne gold, and ivory colors.
- Use Cormorant Garamond for headings and Inter for body text.
- Maintain clear visual separation between footer groups.
- Use readable link styling.
- Provide visible hover and focus states.
- Keep the footer visually balanced.
- Avoid excessive decorative elements.

## 7. Responsive Requirements

### Desktop

- Use the multi-column layout shown in the approved mockup.
- Maintain consistent spacing.
- Keep the brand information and link groups balanced.

### Tablet

- Reduce the number of columns when necessary.
- Maintain readable links and descriptions.

### Mobile

- Stack footer groups vertically.
- Use compact spacing without crowding.
- Ensure links are easy to tap.
- Allow long text and email addresses to wrap.
- Prevent horizontal overflow.

## 8. Accessibility

- Use semantic `<footer>` markup.
- Group links under meaningful headings.
- Use descriptive link text.
- Provide accessible names for social media icons.
- Maintain sufficient contrast.
- Support keyboard navigation.
- Provide visible focus indicators.
- Use meaningful alternative text for informative logos.

## 9. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/footer.php`

The Footer should be reusable through the main website layout.

Section-specific CSS and JavaScript should remain inside this view according to the approved architecture.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

Avoid unnecessary JavaScript for static footer content.

## 10. Content Management

The future administration system should support:

- Footer logo selection.
- Brand description.
- Footer tagline.
- Link group headings.
- Link labels and destinations.
- Selected service links.
- Contact information.
- Social media URLs.
- Legal page links.
- Copyright text.
- Hindi and English content.
- Group ordering and visibility.

Validate external URLs before publishing.

## 11. SEO and External Link Requirements

- Use descriptive link labels.
- Use valid internal routes.
- Use official social media URLs only.
- Apply appropriate security attributes to external links opened in new tabs.
- Avoid unnecessary duplicate links.
- Ensure legal pages are accessible.

## 12. Performance Requirements

- Optimize logo assets.
- Use lightweight icons.
- Avoid unnecessary scripts.
- Prevent layout shifts.
- Keep the footer lightweight.

## 13. Testing Checklist

- [ ] Footer logo displays correctly.
- [ ] Brand description and tagline are correct.
- [ ] Quick links work.
- [ ] Service links point to correct destinations.
- [ ] Contact details are accurate.
- [ ] Legal links work.
- [ ] Social media links use official URLs.
- [ ] Copyright year is current.
- [ ] Hindi and English content work.
- [ ] Desktop layout is correct.
- [ ] Tablet layout is correct.
- [ ] Mobile layout is correct.
- [ ] Theme switching works correctly.
- [ ] Accessibility requirements are satisfied.
- [ ] No console or server errors occur.

## 14. Related Documents

- `docs/12_Modules/README.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/04_Design/Images-and-Icon-Guidelines.md`

---

**End of Document**