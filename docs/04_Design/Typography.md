# VedicInsight – Typography and Fonts

**Document Version:** 1.0  
**Project:** Vedic Insight  
**Brand:** VedicInsight  
**Status:** Initial specification

## 1. Purpose

Define a consistent typography system for the VedicInsight website, including font families, weights, sizes, line heights, spacing, and responsive behavior.

Typography must remain consistent across all website sections and approved color themes.

## 2. Approved Font Families

| Usage | Font Family | Fallback |
|---|---|---|
| Headings | Cormorant Garamond | Georgia, serif |
| Body text | Inter | system-ui, sans-serif |

### Heading font: Cormorant Garamond

Use for:
- Main page headings
- Section headings
- Service card titles
- Pricing plan titles
- Important highlights
- Decorative headings

Recommended weights: 500, 600, 700.

### Body font: Inter

Use for:
- Paragraphs
- Navigation
- Buttons
- Forms
- Labels
- Descriptions
- General website content

Recommended weights: 400, 500, 600, 700.

## 3. Typography Scale

The following values are initial design guidelines. Individual sections may use appropriate sizes while maintaining visual consistency.

| Element | Desktop | Mobile |
|---|---:|---:|
| Hero heading | 56–72px | 36–44px |
| Main section heading | 42–52px | 32–38px |
| Subsection heading | 28–36px | 24–30px |
| Card heading | 24–30px | 21–26px |
| Body text | 16–18px | 15–16px |
| Small text | 13–14px | 12–13px |
| Button text | 14–16px | 14–16px |

## 4. Font Weights

| Weight | Value | Usage |
|---|---:|---|
| Regular | 400 | Body text |
| Medium | 500 | Navigation and labels |
| Semibold | 600 | Headings and buttons |
| Bold | 700 | Important headings and emphasis |

Avoid excessive bold text, especially in decorative headings.

## 5. Line Height

| Element | Recommended Line Height |
|---|---|
| Hero headings | 1.05–1.2 |
| Section headings | 1.15–1.3 |
| Card headings | 1.2–1.35 |
| Body paragraphs | 1.6–1.8 |
| Buttons | 1.2–1.4 |

## 6. Letter Spacing

- Headings: normal or slightly tight spacing.
- Body text: normal spacing.
- Uppercase labels: slightly increased spacing.
- Buttons: normal or slightly increased spacing.

Maintain readability and avoid excessive letter spacing.

## 7. Responsive Typography

Typography must adapt to screen size.

- Desktop: larger headings and comfortable paragraph widths.
- Tablet: moderate heading sizes and balanced line lengths.
- Mobile: compact headings with readable body text.
- Prevent horizontal overflow and awkward heading breaks.
- Avoid unnecessarily small text.

Use responsive Tailwind utilities where appropriate.

## 8. Hindi and Multilingual Support

The website initially supports English and Hindi, with additional languages planned.

Requirements:

- Use appropriate Unicode-compatible fonts and fallbacks.
- Verify Hindi rendering for headings, paragraphs, buttons, forms, and navigation.
- Do not assume Cormorant Garamond or Inter provides complete Devanagari glyph coverage.
- Select and test a suitable Devanagari font when implementing Hindi typography.
- Ensure line height and spacing work correctly for Devanagari characters.
- Future Marathi and Kannada support must be considered.

## 9. Consistency Rules

1. Use Cormorant Garamond for English display headings.
2. Use Inter for English body text.
3. Do not introduce additional font families without approval.
4. Maintain consistent typography across all sections.
5. Keep typography independent of the active color theme.
6. Use appropriate responsive sizes.
7. Optimize font loading and avoid unnecessary font weights.
8. Test all supported languages on desktop and mobile.

## 10. Implementation Notes

The project uses CodeIgniter 4 and Tailwind CSS v4 CLI.

Typography should be integrated into the centralized website CSS and Tailwind v4 theme configuration.

Avoid loading fonts separately in individual section files.

## 11. Final Decision

The initial English typography system will use:

- **Headings:** Cormorant Garamond
- **Body:** Inter

Hindi and future language typography will be tested and supplemented with suitable language-specific fonts.

Typography must remain consistent when switching website color themes.

---

**Related Documents:**
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Brand-Identity.md`
- `docs/04_Design/Color-Palette.md`