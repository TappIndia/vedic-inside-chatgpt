# Vedic Insight – Services Module

**Project:** Vedic Insight  
**Module:** Astrology Services  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Services section introduces visitors to the astrology services offered by Vedic Insight.

It helps visitors understand available services and navigate to the relevant service details or booking process.

The section must use a dynamic, configurable service-card system rather than hardcoded cards.

## 2. Position

**Homepage order:** Section 6 of 13

**Location:** Directly after About VedicInsight and before Pricing.

## 3. Design References

Refer to:

- `docs/04_Design/mockup/06-astrology-services.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`
- `docs/04_Design/Service-Card-Design-Guidelines.md`

The mockup initially shows six cards. The approved initial launch requirement is **nine active services**, arranged in three columns on desktop, two on tablet, and one on mobile.

## 4. Initial Active Services

The homepage should initially display these nine services:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Partner Secret Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

Other services may remain in the master service catalog as inactive and should not appear on the initial homepage.

## 5. Service Card Content

Each service card should support configurable fields:

- Service name.
- Short description.
- Full description.
- Icon or SVG.
- Featured image, if applicable.
- Category.
- Badge or label.
- CTA text.
- CTA destination.
- Display order.
- Active/inactive status.
- Homepage visibility.

Do not hardcode service names or descriptions in the reusable card component.

## 6. Card Design Requirements

Follow the approved Service Card Design Guidelines.

The intended visual direction includes:

- Dark navy and celestial-inspired surfaces.
- Antique gold borders and accents.
- Centered icon, heading, and description.
- Subtle decorative mandala details where appropriate.
- Clear CTA.
- Individual card styling within the shared design system.

The Marriage & Relationship Guidance card may use its approved complementary color treatment.

## 7. Configurable Card Design

The future administration system should support:

### Appearance

- Background color or gradient.
- Border color, width, and radius.
- Heading, body, and icon colors.
- Shadow.
- Padding and spacing.
- Image and logo size.
- Image and logo position.
- Button appearance.

### Animation

- Hover effects.
- Zoom, rotation, floating, fade, slide, or scale presets.
- Animation duration and delay.
- Direction and repeat settings.
- Transition settings.

Use predefined, safe animation options. Do not permit arbitrary JavaScript or executable HTML from administrators.

### Responsive Controls

- Desktop, tablet, and mobile layout settings.
- Cards per row.
- Card dimensions.
- Image position.
- Responsive padding and spacing.

## 8. Global Defaults and Individual Overrides

The card system must support:

- Global default design settings.
- Individual card overrides.
- Reusable design presets.
- Preview before publishing.
- Consistent rendering across pages.

Suggested presets include Classic, Premium Gold, Modern, Minimal, and Glassmorphism.

The final available presets should follow approved design decisions.

## 9. Visibility and Ordering

Each service should support:

- Active/inactive status.
- Homepage visibility.
- Category-page visibility.
- Featured status.
- Configurable display order.
- Future scheduled visibility, if implemented.
- Archive instead of permanent deletion.

Support drag-and-drop ordering in the future administration interface if practical.

## 10. Functional Requirements

- Load active services dynamically.
- Display only services configured for the homepage.
- Render cards using one reusable component.
- Link each card to its correct service detail or approved CTA destination.
- Support service categories.
- Support Hindi and English content.
- Allow administrators to manage services.
- Support future services without changing the frontend component.
- Reuse the card component on other approved pages.

## 11. Ethical Content Requirements

Service descriptions must be responsible and transparent.

In particular:

- Partner Secret Insights must not promise unauthorized access to another person's private information.
- Rival & Opposition Insights must not claim supernatural certainty about another person's private thoughts or actions.
- Present these services as guidance based on information supplied by the customer and the chosen astrology approach.
- Avoid fear-based marketing, guaranteed results, or misleading claims.

## 12. Responsive Requirements

### Desktop

- Three cards per row.
- Consistent card dimensions and spacing.
- Balanced visual alignment.

### Tablet

- Two cards per row.
- Appropriate card spacing.
- Readable descriptions and CTA buttons.

### Mobile

- One card per row.
- Full-width or appropriately constrained cards.
- Comfortable touch targets.
- No horizontal overflow.

## 13. Accessibility

- Use semantic section and heading structure.
- Provide meaningful accessible names for icons and links.
- Use appropriate SVG accessibility attributes.
- Ensure keyboard navigation.
- Maintain visible focus indicators.
- Maintain sufficient contrast.
- Respect reduced-motion preferences.

## 14. Technical Implementation

Suggested CodeIgniter 4 view:

`app/Views/website/sections/services.php`

The reusable service-card rendering logic should follow the approved architecture. Section-specific CSS and JavaScript should remain inside the section view.

Use the centralized theme system through CSS variables and the root `data-theme` attribute.

Do not create separate CSS or JavaScript files for this section unless the project owner later approves an architecture change.

## 15. Data and SEO Requirements

Service records should support:

- Unique service identifier.
- Name and slug.
- Short and full descriptions.
- Category.
- Icon or image reference.
- CTA label and destination.
- SEO title.
- Meta description.
- Social sharing image.
- Language-specific content.
- Visibility and ordering settings.

Validate uploaded images and restrict permitted file types and sizes.

## 16. Performance Requirements

- Optimize service images and SVG assets.
- Avoid unnecessary animation libraries.
- Lazy-load images where appropriate.
- Keep card rendering efficient.
- Avoid layout shifts.
- Ensure the service section remains usable when images are unavailable.

## 17. Testing Checklist

- [ ] Exactly nine approved services are initially active.
- [ ] Inactive services are not displayed.
- [ ] Services load dynamically.
- [ ] Card content matches configured data.
- [ ] Global defaults work.
- [ ] Individual card overrides work.
- [ ] Design presets work.
- [ ] CTA destinations are correct.
- [ ] Card ordering is correct.
- [ ] Desktop displays three columns.
- [ ] Tablet displays two columns.
- [ ] Mobile displays one column.
- [ ] Hindi and English content work.
- [ ] Animations respect reduced-motion preferences.
- [ ] Accessibility requirements are satisfied.
- [ ] Theme switching updates card styling.
- [ ] No console or server errors occur.

## 18. Related Documents

- `docs/12_Modules/README.md`
- `docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`
- `docs/02_Requirements/Functional-Requirements.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/04_Design/Service-Card-Design-Guidelines.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`

---

**End of Document**