# Vedic Insight – Service Card Design Guidelines

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Design Specification  
**Applies To:** All Service Cards

---

# 1. Design Objective

Create premium, modern, elegant and visually engaging Service Cards for the Vedic Insight website.

The design should communicate:

- Trust and professionalism.
- Vedic astrology identity.
- Premium spiritual experience.
- Clear service information.
- Easy navigation and action.

All cards should follow a consistent design structure while supporting individual customization.

# 2. Recommended Card Structure

Each Service Card should contain these elements:

1. Card Background.
2. Service Image or Illustration.
3. Service Logo / Icon.
4. Optional Badge.
5. Service Title.
6. Short Description.
7. Call-to-Action Button.
8. Optional Decorative Elements.

## Recommended Layout

- Image or illustration in the upper portion.
- Optional badge near the top corner.
- Logo or icon positioned near the image or title.
- Service title below the visual.
- Short description below the title.
- CTA button at the bottom.

The layout should maintain consistent alignment and spacing across cards.

# 3. Visual Design Direction

Recommended overall style:

**Premium Vedic Modern**

Design characteristics:

- Deep navy and dark purple backgrounds.
- Gold and warm ivory accents.
- Subtle gradients.
- Elegant typography.
- Refined borders.
- Soft shadows.
- Subtle spiritual and celestial decorative elements.

Avoid excessive ornaments, clutter and overly bright colors.

# 4. Card Dimensions and Layout

The card component must support configurable dimensions.

| Property | Recommended Default |
|---|---|
| Desktop Cards Per Row | 3 |
| Tablet Cards Per Row | 2 |
| Mobile Cards Per Row | 1 |
| Border Radius | 20px |
| Internal Padding | 24px |
| Card Gap | 24px |
| Image Aspect Ratio | 16:9 |
| Card Height | Auto / Equal Height |
| Button Width | Full Width or Auto |

These values are starting recommendations, not fixed restrictions.

# 5. Typography

Recommended typography direction:

- Headings: Elegant serif or premium display font.
- Descriptions: Clean sans-serif font.
- Buttons: Medium-weight sans-serif.
- Service titles: Clear and readable.
- Descriptions: Short, easy-to-understand language.

Typography must support both Hindi and English.

# 6. Color Direction

Recommended initial color palette:

| Purpose | Color |
|---|---|
| Primary Background | Deep Navy `#101426` |
| Secondary Background | Dark Purple `#24183D` |
| Gold Accent | `#D4AF66` |
| Light Gold | `#E8D5A5` |
| Primary Text | `#F8F4EA` |
| Secondary Text | `#C9C3D2` |
| Card Border | `#66533D` |
| Button Background | `#C49A4A` |

The color palette should be centrally configurable.

Individual service cards may override these colors.

# 7. Image and Logo Guidelines

Each card should support:

- Featured image.
- Service-specific logo or SVG icon.
- Configurable image dimensions.
- Configurable image alignment.
- Image border radius.
- Image hover effects.
- Optional image overlay.

Image and logo should complement each other rather than compete for attention.

Use consistent image quality and visual style across all nine services.

# 8. CTA Button Design

Every card should support a configurable CTA button.

Recommended default:

- Gold background.
- Dark text.
- Rounded corners.
- Medium font weight.
- Clear action-oriented label.
- Subtle hover transition.

Example button labels:

- Explore Service
- Know More
- Get Guidance
- Book Consultation

The button label and destination must be configurable independently for every service.

# 9. Hover and Animation Guidelines

Recommended default interactions:

- Slight card elevation on hover.
- Subtle border color transition.
- Image zoom effect.
- Button color transition.
- Smooth shadow transition.

Animation must remain subtle and professional.

The system should support reduced-motion accessibility preferences.

# 10. Individual Service Visual Identity

The following are suggested visual directions. They are not restrictions on future customization.

| Service | Suggested Visual Direction |
|---|---|
| Birth Chart Analysis | Kundli chart, zodiac symbols |
| Kundli Matching | Two Kundli charts, connecting elements |
| Career & Business Guidance | Growth, professional and success imagery |
| Marriage & Relationship Guidance | Elegant relationship symbolism |
| Financial Astrology | Wealth, prosperity and celestial elements |
| Horoscope & Predictions | Zodiac wheel and planetary elements |
| Partner Secret Insights | Subtle relationship and insight symbolism |
| Rival & Opposition Insights | Protective and strategic symbolism |
| Shatru Shanti & Raksha Guidance | Protective spiritual symbolism |

Avoid misleading imagery or promises of guaranteed outcomes.

# 11. Responsive Design

## Desktop

- Three cards per row by default.
- Equal visual alignment.
- Consistent image dimensions.
- Consistent card spacing.

## Tablet

- Two cards per row by default.
- Adjusted typography and padding.
- Images retain suitable proportions.

## Mobile

- One card per row by default.
- Full available width.
- Readable title and description.
- Touch-friendly CTA button.
- No horizontal overflow.

# 12. Design Variants

The component should support these reusable variants:

1. Premium Gold.
2. Classic Vedic.
3. Modern Minimal.
4. Dark Celestial.
5. Glassmorphism.

Each variant should be customizable through the Admin Panel.

# 13. Design Consistency Rules

- All cards must use the same basic content hierarchy.
- Card titles must have consistent visual prominence.
- Descriptions should have controlled line lengths.
- CTA buttons should be consistently positioned.
- Images should follow a common visual quality standard.
- Card spacing should remain consistent.
- Responsive layouts must be tested.
- Customization must not break accessibility.

# 14. Design Approval Checklist

- [ ] Overall premium visual direction approved.
- [ ] Color palette approved.
- [ ] Typography direction approved.
- [ ] Card layout approved.
- [ ] Image and logo positioning approved.
- [ ] Button design approved.
- [ ] Hover effects approved.
- [ ] Animation direction approved.
- [ ] Desktop layout approved.
- [ ] Tablet layout approved.
- [ ] Mobile layout approved.
- [ ] Hindi and English typography checked.
- [ ] All nine service cards visually reviewed.

# 15. Related Documentation

- `docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`
- `docs/01_Business/Services.md`
- `docs/03_Architecture/`
- `docs/12_Modules/`

---

**Project:** Vedic Insight  
**Document:** Service-Card-Design-Guidelines.md  
**Version:** 1.0