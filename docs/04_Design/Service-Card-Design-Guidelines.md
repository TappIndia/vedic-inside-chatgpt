# Vedic Insight – Service Card Design Guidelines

**Project:** Vedic Insight  
**Document Version:** 2.0  
**Status:** Design Specification – Pending Visual Approval  
**Primary Reference:** `docs/04_Design/mockup/06-astrology-services.png`  
**Development Reference:** `docs/05_Prompts/Prompt 08 — Services.md`

---

# 1. Design Objective

Define the visual design, layout, content hierarchy and responsive behaviour of the nine Service Cards displayed in the VedicInsight homepage Services section.

The design must follow the supplied Services mockup and Prompt 08.

The visual direction is:

**Premium Vedic – Dark Celestial and Antique Gold**

The cards must look luxurious, distinctive and consistent with the VedicInsight brand.

# 2. Reference Mockup

Primary reference:

`docs/04_Design/mockup/06-astrology-services.png`

The mockup contains six cards arranged in two rows and three columns.

For the actual website implementation, extend the same visual design language to exactly nine cards.

The original mockup must remain unchanged.

## 2.1 Elements to Preserve

- Deep midnight-blue section background.
- Subtle celestial texture.
- Centered section heading.
- Decorative gold heading separator.
- Dark textured card surfaces.
- Thin antique-gold card borders.
- Rounded card corners.
- Centered gold service icons.
- Centered service titles.
- Centered short descriptions.
- Subtle ornamental background details.
- Elegant gold lighting near the bottom of the section.

## 2.2 Required Extensions

The implementation must additionally include:

- Nine service cards instead of six.
- Individual visual identity for every card.
- A decorative CTA for every card.
- Subtle mandala artwork in the bottom-right background area.
- Responsive tablet and mobile layouts.

# 3. Section Heading

Follow the exact content specified in Prompt 08.

**Eyebrow:**

OUR ASTROLOGY SERVICES

**Main Heading:**

Discover Guidance for Every Chapter of Life

**Supporting Text:**

Introduce the range of astrological services offered by VedicInsight, helping visitors explore different aspects of life through Vedic astrology.

Design requirements:

- Center alignment.
- Elegant gold heading treatment.
- Refined typography.
- Decorative gold separator.
- Balanced spacing between heading and cards.

# 4. Service Card Structure

Each card must contain:

1. Service Icon.
2. Service Title.
3. Short Description.
4. CTA Button.

Optional decorative elements:

- Ornamental corner details.
- Subtle Vedic mandala artwork.
- Background texture.
- Decorative gold highlights.

## 4.1 Layout Hierarchy

Recommended arrangement:

```text
┌──────────────────────────────────┐
│                                  │
│             ICON                 │
│                                  │
│         SERVICE TITLE            │
│                                  │
│       Short Description          │
│                                  │
│        EXPLORE SERVICE           │
│                                  │
│                    Mandala       │
└──────────────────────────────────┘
```

The mandala must remain a background decoration and must not interfere with card content.

# 5. Card Dimensions and Geometry

All nine cards must maintain consistent outer geometry.

| Property | Design Direction |
|---|---|
| Desktop Columns | 3 |
| Tablet Columns | 2 |
| Mobile Columns | 1 |
| Card Height | Consistent / Equal Height |
| Card Width | Equal within each row |
| Corner Radius | Rounded |
| Border | Thin Antique Gold |
| Content Alignment | Center |
| Icon Alignment | Center |
| CTA Position | Bottom |
| Card Spacing | Consistent |

Exact pixel dimensions will be finalized during implementation and visual testing against the mockup.

# 6. Brand Colors and Typography

Use the global brand palette from Prompt 01.

| Purpose | Color |
|---|---|
| Midnight Navy | #0B1220 |
| Royal Blue | #14233B |
| Antique Gold | #C5A15B |
| Champagne Gold | #E5CC91 |
| Warm Ivory | #F7F3EA |
| Muted Beige | #B9B2A5 |

Typography:

| Element | Font |
|---|---|
| Section Heading | Cormorant Garamond |
| Card Titles | Cormorant Garamond |
| Descriptions | Inter |
| CTA | Inter |

Do not introduce additional fonts or conflicting global colors.

# 7. Individual Card Visual Identity

Each service must have its own visual treatment while maintaining consistent geometry.

## Card 1 – Birth Chart Analysis

**Visual Direction:** Kundli and Vedic birth chart.

Suggested treatment:
- Midnight navy background.
- Antique-gold Kundli icon.
- Fine geometric chart details.
- Subtle celestial decoration.

## Card 2 – Kundli Matching

**Visual Direction:** Marriage compatibility and matching.

Suggested treatment:
- Deep royal-blue background.
- Gold matching or paired-ring icon.
- Subtle connecting geometric patterns.

## Card 3 – Career & Business Guidance

**Visual Direction:** Professional growth and business.

Suggested treatment:
- Deep indigo background.
- Gold briefcase or professional-growth icon.
- Elegant geometric accents.

## Card 4 – Marriage & Relationship Guidance

**Visual Direction:** Relationships, harmony and emotional connection.

Suggested treatment:
- Colourful dark burgundy, plum or purple palette.
- Gold heart or relationship icon.
- Rich but restrained decorative highlights.

**Important:** Do not use a plain white or ivory card.

## Card 5 – Financial Astrology

**Visual Direction:** Financial insight and prosperity.

Suggested treatment:
- Deep teal or dark emerald background.
- Gold prosperity or coin-inspired icon.
- Subtle ornamental details.

## Card 6 – Horoscope & Predictions

**Visual Direction:** Zodiac and planetary influences.

Suggested treatment:
- Dark celestial purple or indigo background.
- Gold zodiac or star icon.
- Subtle planetary geometry.

## Card 7 – Partner Secret Insights

**Visual Direction:** Relationship personality and discreet guidance.

Suggested treatment:
- Dark plum background.
- Gold insight or relationship-themed icon.
- Subtle abstract ornamental details.

## Card 8 – Rival & Opposition Insights

**Visual Direction:** Challenging interpersonal situations.

Suggested treatment:
- Dark charcoal-blue or burgundy background.
- Gold strategic or protective icon.
- Restrained geometric details.

## Card 9 – Shatru Shanti & Raksha Guidance

**Visual Direction:** Traditional Vedic protection and peace.

Suggested treatment:
- Deep navy or dark maroon background.
- Gold protective or spiritual icon.
- Subtle mandala-inspired artwork.

# 8. Icon Guidelines

Use meaningful and recognizable icons.

Preferred sources:

1. Existing project SVG assets.
2. Existing installed icon library.
3. Carefully designed inline SVG icons.

Requirements:

- No emoji as primary card icons.
- Consistent icon container dimensions.
- Gold or champagne-gold appearance.
- Suitable visual weight.
- Proper alignment.
- Accessible icon treatment.

Do not add an external icon library if an appropriate library already exists.

# 9. Mandala and Decorative Artwork

Use Vedic mandala or ornamental SVG artwork where suitable assets are available.

Requirements:

- Position artwork in the bottom-right background area.
- Keep artwork behind the content.
- Use subtle antique-gold colouring.
- Control size and opacity.
- Use `pointer-events: none`.
- Prevent interference with titles, descriptions and buttons.

If final artwork is unavailable, use existing assets or clean decorative placeholders.

Do not start the advanced animation work planned in Prompt 12.

# 10. CTA Button Design

Every card must include a visible CTA.

Default label:

**Explore Service**

Design direction:

- Antique-gold or champagne-gold treatment.
- Dark readable text where appropriate.
- Consistent button dimensions.
- Consistent bottom alignment.
- Refined hover state.
- Clear interactive appearance.

Use `href="#"` temporarily where a service destination does not yet exist.

Do not invent website routes.

# 11. Card Background and Border Treatments

Individual cards may use different dark background colours:

- Midnight Navy.
- Royal Blue.
- Deep Indigo.
- Burgundy.
- Teal.
- Plum.
- Other suitable dark complementary colours.

Border direction:

- Thin antique-gold border.
- Consistent corner radius.
- Optional decorative corner details.
- Subtle hover border enhancement.

Do not use random bright colours or visually unrelated card styles.

# 12. Hover and Interaction Design

Recommended subtle interactions:

- Slight card elevation.
- Border colour enhancement.
- Subtle icon treatment.
- Refined CTA hover effect.
- Smooth transition.

Avoid excessive motion, flashing effects and distracting animations.

Advanced animation implementation belongs to the separately planned animation phase.

Respect reduced-motion accessibility preferences.

# 13. Section Background

The overall Services section must use:

- Deep midnight-to-royal-blue background.
- Subtle celestial texture.
- Restrained radial gold highlights.
- Fine ornamental details.
- Elegant section separators.
- A controlled gold lighting effect near the lower area.

The cards must remain the primary visual focus.

# 14. Responsive Design

## Desktop

- Three columns.
- Three rows.
- Nine cards total.
- Equal card heights.
- Consistent spacing.

## Tablet

- Two columns.
- Responsive card dimensions.
- Balanced spacing.
- Readable typography.

## Mobile

- Single-column layout.
- Full available card width.
- Proper icon and text alignment.
- Touch-friendly CTA.
- No horizontal overflow.
- Controlled card height.

# 15. Content Requirements

Use the approved service names and descriptions from Prompt 08.

All descriptions must remain concise, respectful and easy to understand.

Do not:

- Claim guaranteed results.
- Invent astrologer credentials.
- Make unsupported accuracy claims.
- Use threatening or fear-based language.
- Make claims of secretly discovering private information about another person.

# 16. Technical Design Boundaries

This document defines visual design only.

Implementation rules are governed by Prompt 01, Prompt 02 and Prompt 08.

Important requirements:

- Services-specific CSS stays inside `services.php`.
- Use a unique Services section selector.
- Use Tailwind utilities wherever practical.
- Use inline SVG or existing project assets.
- Keep any small Services-specific JavaScript inside the section view when genuinely necessary.
- Do not modify unrelated section files.
- Do not introduce a separate Services CSS file.

The configurable Admin Service Card system is specified separately in:

`docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`

# 17. Quality Checklist

- [ ] Section heading follows Prompt 08.
- [ ] Exactly nine cards are displayed.
- [ ] All nine approved service names are preserved.
- [ ] Every card has a distinctive visual identity.
- [ ] Card geometry remains consistent.
- [ ] Dark celestial section background is maintained.
- [ ] Antique-gold borders are used.
- [ ] Meaningful icons are used.
- [ ] Mandala artwork remains behind card content.
- [ ] Card 4 uses a colourful dark palette.
- [ ] Every card has a CTA.
- [ ] CTA buttons are consistently positioned.
- [ ] Desktop layout uses three columns.
- [ ] Tablet layout uses two columns.
- [ ] Mobile layout uses one column.
- [ ] No horizontal overflow occurs.
- [ ] Hindi and English typography remains supported.
- [ ] Reduced-motion accessibility is respected.
- [ ] No styles leak into other sections.

# 18. Naming Clarification

The earlier approved service catalog uses:

**Partner Secret Insights**

Prompt 08 currently uses:

**Secret Partner Insights**

This naming difference must be resolved by the project owner before implementation. The original Prompt 08 must not be silently modified.

# 19. Related Documentation

- `docs/README.md`
- `docs/Documentation-Master-Plan.md`
- `docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Typography.md`
- `docs/05_Prompts/Prompt 01 — Global Frontend Design & Development Rules.md`
- `docs/05_Prompts/Prompt 08 — Services.md`

---

**Project:** Vedic Insight  
**Document:** Service-Card-Design-Guidelines.md  
**Version:** 2.0  
**Status:** Pending Visual Approval