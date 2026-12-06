# VedicInsight â€“ Images and Icon Guidelines

**Document Version:** 1.0  
**Project:** Vedic Insight  
**Brand:** VedicInsight  
**Status:** Initial specification

## 1. Purpose

Define consistent standards for images, illustrations, icons, SVG graphics, and other visual assets used throughout the VedicInsight website.

All visual assets should support the brand's Vedic astrology identity and work with the centralized theme system.

## 2. Brand Visual Direction

The visual identity should communicate:

- Vedic astrology and traditional knowledge.
- Trust, clarity, and professionalism.
- Spirituality without excessive visual decoration.
- Premium quality through restrained gold accents.
- A balance between traditional Indian symbolism and modern web design.

Preferred visual elements include zodiac symbols, celestial patterns, mandalas, astrological charts, stars, planets, and subtle traditional motifs.

Avoid cluttered layouts, low-quality stock imagery, and excessive decorative effects.

## 3. Existing Brand Assets

The following assets were supplied with the project:

| Asset | Intended Usage |
|---|---|
| `logo-header.png` | Header symbol |
| `logo-footer.png` | Footer logo lockup |
| `logo-text.png` | Brand wordmark |
| `zodiac icon sprite sheet.webp` | Zodiac-related icons |

Original files should be preserved. Do not overwrite or modify the original artwork.

Important: The supplied PNG files currently have opaque backgrounds. Do not assume they have transparent backgrounds. Prepare optimized transparent or theme-compatible versions separately when required.

## 4. Image Guidelines

### 4.1 Image selection

Images should be:

- Relevant to the section's purpose.
- High quality and appropriately cropped.
- Consistent with the premium visual identity.
- Optimized for website performance.
- Suitable for both desktop and mobile screens.

### 4.2 Preferred visual subjects

- Zodiac signs and constellations.
- Vedic astrology charts and symbols.
- Planets and celestial objects.
- Traditional Indian spiritual elements.
- Consultation-related imagery.
- Subtle mandala and geometric patterns.

### 4.3 Image treatment

Use appropriate treatments such as:

- Dark overlays for text readability.
- Subtle gold borders.
- Controlled gradients.
- Consistent corner radii.
- Carefully selected image positioning.

Avoid strong filters that distort the original image.

## 5. Icon Guidelines

Icons should have a consistent visual style throughout the website.

Preferred style:

- Clean line icons.
- Consistent stroke width.
- Balanced proportions.
- Gold or theme-accent coloring.
- Simple shapes that remain recognizable at small sizes.

Use SVG icons wherever practical.

### Icon implementation rules

1. Prefer inline SVG or approved SVG assets.
2. Use consistent dimensions and stroke widths.
3. Use `currentColor` where an icon should inherit its color from CSS.
4. Use descriptive accessible labels when an icon conveys meaning.
5. Mark purely decorative icons as hidden from assistive technology.
6. Avoid mixing unrelated icon styles.
7. Do not use emoji as substitutes for production interface icons.

## 6. Zodiac Icon System

The supplied zodiac sprite sheet should be reviewed and prepared for production use.

Requirements:

- Identify all zodiac symbols.
- Verify that each symbol is recognizable.
- Maintain consistent visual dimensions.
- Provide accessible names for meaningful symbols.
- Use theme-aware colors where possible.
- Optimize the final assets for performance.

Do not assume the sprite sheet is ready for direct production use until its format, dimensions, and individual symbols have been checked.

## 7. SVG Guidelines

SVG should be the preferred format for scalable decorative graphics and interface icons.

Requirements:

- Use clean, optimized SVG markup.
- Avoid unnecessary metadata and oversized embedded content.
- Use `currentColor` for theme-aware strokes and fills where appropriate.
- Preserve aspect ratio.
- Provide accessibility attributes when required.
- Avoid executing untrusted or user-supplied SVG content.

Decorative SVG elements should not interfere with keyboard navigation or screen readers.

## 8. Theme Compatibility

All reusable visual assets should be compatible with the centralized theme system.

Where possible, use CSS variables for:

- Icon color.
- Decorative border color.
- Background color.
- SVG stroke and fill.
- Overlay and accent colors.

Changing the root `data-theme` attribute should update theme-aware icons and decorative elements automatically.

Images that contain fixed colors may need separate light and dark variants where necessary.

## 9. Asset Organization

Recommended organization for website assets:

```text
public/
â””â”€â”€ assets/
    â””â”€â”€ website/
        â”œâ”€â”€ images/
        â”‚   â”œâ”€â”€ logo/
        â”‚   â”œâ”€â”€ hero/
        â”‚   â”œâ”€â”€ services/
        â”‚   â”œâ”€â”€ backgrounds/
        â”‚   â””â”€â”€ testimonials/
        â”œâ”€â”€ icons/
        â”‚   â”œâ”€â”€ zodiac/
        â”‚   â”œâ”€â”€ services/
        â”‚   â””â”€â”€ interface/
        â””â”€â”€ illustrations/
```

This is the proposed production asset structure. Existing original mockups and source assets should remain preserved in:

`docs/04_Design/mockup/`

## 10. Image Optimization

- Prefer WebP or AVIF for suitable photographic images.
- Use SVG for scalable icons and illustrations.
- Use appropriately sized images instead of unnecessarily large originals.
- Provide meaningful alternative text for informative images.
- Use empty alternative text for purely decorative images.
- Apply lazy loading to below-the-fold images where appropriate.
- Avoid layout shifts by specifying image dimensions or aspect ratios.
- Keep image quality balanced with loading performance.

## 11. Licensing and Usage

Before using external images, icons, illustrations, or fonts:

- Verify the usage license.
- Confirm whether commercial use is allowed.
- Check attribution requirements.
- Keep a record of the asset source and license.
- Do not use copyrighted artwork without permission.

## 12. Responsive Requirements

Visual assets must work on:

- Desktop.
- Tablet.
- Mobile.

Ensure that images crop appropriately, icons remain readable, and decorative elements do not obstruct content on smaller screens.

## 13. Final Decision

VedicInsight will use a consistent, premium visual asset system based on:

- Traditional Vedic and celestial visual elements.
- Clean SVG icons.
- Optimized images.
- Theme-aware decorative graphics.
- Responsive image presentation.
- Accessible and properly licensed assets.

**Core principle: Every image and icon should strengthen the brand identity without compromising readability, accessibility, or performance.**

---

**Related Documents:**
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Typography.md`
- `docs/04_Design/Service-Card-Design-Guidelines.md`