# Asset and Image Architecture

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Proposed â€” Pending Implementation Verification  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines how images, logos, icons, SVG graphics, fonts and other visual assets will be organized and managed in the Vedic Insight website.

The objectives are to:

- Maintain a consistent asset folder structure.
- Preserve original brand assets.
- Organize homepage mockup assets and production assets separately.
- Optimize images for desktop and mobile.
- Support reusable and configurable website assets.
- Allow authorized administrators to manage selected website images.
- Maintain performance, accessibility and security.

## 2. Asset Categories

The website assets are divided into the following categories:

| Category | Examples |
|---|---|
| Brand Assets | Logo, wordmark, brand symbols |
| Homepage Images | Hero slides, About images, section backgrounds |
| Service Images | Service illustrations and featured images |
| Icons | SVG icons, UI icons, zodiac icons |
| Decorative Assets | Mandala, celestial patterns, ornaments |
| Fonts | Heading and body fonts |
| User Content | Customer-uploaded profile images |
| Documents | Downloadable reports and other approved files |

## 3. Proposed Folder Structure

The following structure is the proposed organization for public website assets.

```text
public/
â””â”€â”€ assets/
    â””â”€â”€ website/
        â”œâ”€â”€ images/
        â”‚   â”œâ”€â”€ brand/
        â”‚   â”‚   â”œâ”€â”€ logos/
        â”‚   â”‚   â””â”€â”€ favicon/
        â”‚   â”‚
        â”‚   â”œâ”€â”€ homepage/
        â”‚   â”‚   â”œâ”€â”€ hero/
        â”‚   â”‚   â”œâ”€â”€ about/
        â”‚   â”‚   â”œâ”€â”€ trust-indicators/
        â”‚   â”‚   â”œâ”€â”€ why-choose-us/
        â”‚   â”‚   â”œâ”€â”€ how-it-works/
        â”‚   â”‚   â”œâ”€â”€ testimonials/
        â”‚   â”‚   â””â”€â”€ cta/
        â”‚   â”‚
        â”‚   â”œâ”€â”€ services/
        â”‚   â”‚   â”œâ”€â”€ icons/
        â”‚   â”‚   â””â”€â”€ featured/
        â”‚   â”‚
        â”‚   â”œâ”€â”€ decorative/
        â”‚   â”‚   â”œâ”€â”€ mandala/
        â”‚   â”‚   â”œâ”€â”€ zodiac/
        â”‚   â”‚   â””â”€â”€ patterns/
        â”‚   â”‚
        â”‚   â””â”€â”€ placeholders/
        â”‚
        â”œâ”€â”€ icons/
        â”‚   â”œâ”€â”€ ui/
        â”‚   â”œâ”€â”€ social/
        â”‚   â””â”€â”€ zodiac/
        â”‚
        â”œâ”€â”€ fonts/
        â”‚
        â””â”€â”€ vendor/
```

This is a proposed structure. Before creating folders, compare it with the existing project structure and avoid unnecessary duplication.

## 4. Existing Brand Assets

The project includes these supplied logo assets:

| File | Purpose |
|---|---|
| `logo-header.png` | Symbol-only logo for header use |
| `logo-footer.png` | Full logo lockup with brand name and tagline |
| `logo-text.png` | Brand wordmark |

### 4.1 Logo Usage

- Use the symbol-only logo where space is limited.
- Use the full lockup where the brand identity needs stronger visibility.
- Use the wordmark where the symbol is already displayed separately.
- Maintain original proportions.
- Do not stretch, distort or recreate the supplied artwork without approval.

### 4.2 Original Asset Preservation

The original supplied files must remain unchanged.

Create optimized or converted versions as separate files.

**Important:** The supplied PNG assets currently have opaque backgrounds. Do not assume they have transparent backgrounds simply because some files use RGBA color mode.

If transparent versions are required, prepare them as separate approved assets without replacing the originals.

## 5. Mockup Asset Management

Original mockups are maintained in:

```text
docs/
â””â”€â”€ 04_Design/
    â””â”€â”€ mockup/
```

These files are design references, not production website assets.

The original mockup directory must remain unchanged unless the project owner explicitly approves a revision.

The mockup assets include:

- Complete VedicInsight astrology website mockup.
- Announcement bar.
- Header navigation.
- Hero slider.
- Trust indicators.
- About section.
- Services section.
- Pricing plans.
- Why Choose VedicInsight.
- How It Works.
- Client testimonials.
- FAQ.
- Final CTA.
- Footer.
- Header and footer logo assets.
- Zodiac icon sprite sheet.

Production images should be prepared separately in the public assets directory.

## 6. Image Naming Convention

Use descriptive, lowercase, hyphen-separated filenames.

Examples:

```text
logo-header.png
logo-footer.png
logo-text.png
hero-slide-01.webp
hero-slide-02.webp
about-vedic-insight.webp
service-birth-chart.webp
service-kundli-matching.webp
testimonial-placeholder.webp
mandala-decoration.svg
```

Rules:

1. Use lowercase filenames.
2. Separate words with hyphens.
3. Avoid spaces and special characters.
4. Use meaningful names based on content or purpose.
5. Use numbered suffixes for ordered slides or sequences.
6. Avoid generic names such as `image1.png` or `new-final.png`.
7. Keep original filenames when preserving supplied source assets.

## 7. Image Formats

Choose image formats according to the asset type.

| Format | Recommended Use |
|---|---|
| SVG | Icons, logos and scalable vector graphics |
| WebP | Photographs and website images |
| AVIF | Suitable modern images where browser support and fallback are handled |
| PNG | Images requiring lossless quality or transparency |
| JPEG | Photographs when required for compatibility |
| ICO / PNG | Favicons |

Use modern optimized formats where appropriate without sacrificing visual quality.

## 8. Image Optimization

All production images should be optimized before deployment.

Requirements:

- Resize images to appropriate display dimensions.
- Avoid uploading unnecessarily large source images to public pages.
- Compress images while maintaining acceptable visual quality.
- Use responsive image variants when needed.
- Avoid serving large desktop images to small mobile screens unnecessarily.
- Specify image width and height to reduce layout shifts.
- Use appropriate formats for each asset.

Image optimization should preserve the visual identity and quality of the original design.

## 9. Responsive Images

The website must support desktop, tablet and mobile image presentation.

Where different image sizes are required, use responsive image techniques such as:

- HTML `srcset`.
- HTML `sizes`.
- The `<picture>` element.
- CSS background images for decorative visuals.

Use the correct approach depending on whether an image is meaningful content or decorative styling.

Do not use CSS background images for important content that requires alternative text.

## 10. Image Loading Strategy

### 10.1 Above-the-Fold Images

- Prioritize important hero images.
- Avoid lazy loading the main visible hero image when it is needed for initial rendering.
- Use suitable dimensions and optimized formats.

### 10.2 Below-the-Fold Images

- Use lazy loading where appropriate.
- Avoid loading large images before they are needed.
- Provide dimensions or aspect ratios to prevent layout shifts.

### 10.3 Decorative Images

- Use CSS backgrounds or decorative elements where appropriate.
- Decorative images must not create unnecessary accessibility noise.
- Avoid loading large decorative assets when they provide little visual value.

## 11. Icons and SVG Architecture

SVG is preferred for scalable interface icons and suitable decorative graphics.

Guidelines:

- Use clean and optimized SVG files.
- Preserve consistent icon proportions.
- Use a consistent visual style.
- Avoid unnecessarily complex SVG markup.
- Provide accessible names for meaningful icons.
- Hide purely decorative SVGs from assistive technologies.
- Keep SVG colors compatible with the centralized theme system wherever practical.

### 11.1 Zodiac Icon Sprite Sheet

The supplied zodiac icon sprite sheet should be preserved as an original reference asset.

If individual zodiac icons are required:

1. Extract or recreate individual icons from the supplied source.
2. Preserve their original visual style.
3. Save individual optimized files separately.
4. Verify every extracted icon visually.
5. Do not modify or replace the original sprite sheet.

## 12. Fonts

The approved initial typography is:

| Font | Usage |
|---|---|
| Cormorant Garamond | Headings and selected decorative text |
| Inter | Body text, navigation, buttons and interface content |

Font files, if locally hosted, should be stored in the designated fonts directory.

Requirements:

- Use approved font weights only.
- Avoid loading unnecessary font variations.
- Use appropriate fallback fonts.
- Support Hindi and English text.
- Verify Devanagari glyph coverage before selecting or generating font subsets.
- Optimize font loading and avoid unnecessary layout shifts.

Detailed font rules are maintained in `Typography.md`.

## 13. Admin-Managed Assets

Selected website images should be manageable through the Admin Panel where required.

Potential manageable assets include:

- Hero slider images.
- About section images.
- Service featured images.
- Testimonials profile images.
- Selected promotional banners.
- Other approved homepage visuals.

The Admin Panel should allow authorized administrators to:

- Upload images.
- Replace images.
- Preview images.
- Set alternative text.
- Enable or disable selected images.
- Manage display order where applicable.

Uploaded files must be validated for file type, size and dimensions.

Do not allow unrestricted file uploads or executable files in public asset directories.

User-uploaded content should be stored separately from fixed website assets, using controlled upload directories and appropriate access permissions.

## 14. Theme Compatibility

Assets should work with the centralized theme architecture.

Requirements:

- Use theme-compatible SVG colors where appropriate.
- Support suitable logo variants for different backgrounds.
- Keep theme-independent images separate from theme-specific assets.
- Avoid embedding fixed theme colors unnecessarily in reusable SVG assets.
- Maintain consistent asset appearance across approved themes.

Changing the active theme must not require replacing every website image manually.

## 15. Accessibility Requirements

All meaningful images must have appropriate alternative text.

Examples:

```html
<img
    src="/assets/website/images/brand/logos/logo-header.png"
    alt="VedicInsight logo"
/>
```

Decorative images should use empty alternative text or be implemented as decorative CSS backgrounds where appropriate.

Additional requirements:

- Do not use filenames as alternative text.
- Do not place essential information only inside images.
- Maintain sufficient contrast between images and surrounding text.
- Ensure meaningful icons have accessible names.
- Avoid misleading or redundant alternative text.

## 16. Asset Security

1. Validate uploaded file extensions and actual file content.
2. Restrict permitted image formats.
3. Set maximum upload size and image dimensions.
4. Generate safe server-side filenames.
5. Prevent executable files from being uploaded as images.
6. Apply suitable access permissions.
7. Protect original brand assets from accidental replacement.
8. Do not trust filenames or MIME types supplied by browsers.
9. Follow CodeIgniter upload validation and security practices.

## 17. Performance Requirements

- Optimize all production images.
- Avoid unnecessary duplicate assets.
- Use responsive image loading.
- Lazy-load suitable below-the-fold images.
- Avoid loading unused icon libraries.
- Minimize font variations.
- Use browser caching for static assets.
- Use versioned asset URLs or cache-busting when files change.
- Verify image performance on mobile networks.

## 18. Asset Management Rules Summary

| Area | Rule |
|---|---|
| Original mockups | Keep in `docs/04_Design/mockup/` |
| Production images | Store in public website assets |
| Brand originals | Preserve unchanged |
| Naming | Lowercase and hyphen-separated |
| Photographs | Prefer optimized WebP or suitable AVIF |
| Icons | Prefer SVG |
| Fonts | Use approved font families and weights |
| Responsive images | Use suitable image variants |
| Below-fold images | Lazy-load where appropriate |
| Admin uploads | Validate and restrict |
| Theme compatibility | Follow centralized theme architecture |
| Accessibility | Provide meaningful alternative text |

## 19. Related Documentation

- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/03_Architecture/Folder-Structure.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Typography.md`
- `docs/04_Design/Images-and-Icon-Guidelines.md`
- `docs/04_Design/Mockup-Reference-Guide.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`

---

**Document Status:** Proposed Architecture  
**Version:** 1.0