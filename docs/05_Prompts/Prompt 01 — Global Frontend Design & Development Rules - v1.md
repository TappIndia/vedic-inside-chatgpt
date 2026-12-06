# VEDICINSIGHT — GLOBAL FRONTEND DESIGN & DEVELOPMENT PROMPT

You are working on the VedicInsight website, a premium Vedic astrology consultation platform.

This prompt establishes the permanent frontend design and development rules. It must be followed whenever creating or modifying any individual website section or the overall website layout.

The visual reference is the supplied image:

`docs/02-design/references/VedicInsight Astrology Website Mockup.png`

Use this image as the primary visual reference for the website's appearance and design language.

---

## 1. Brand Identity

**Brand:** VedicInsight  
**Tagline:** Discover • Understand • Transform

**Brand positioning:** Premium Vedic Astrology Consultation.

The website should communicate:
- Ancient Vedic wisdom.
- Trust and professionalism.
- Premium personal guidance.
- Spiritual elegance.
- Modern technology combined with traditional astrology.

The design must look like a professionally designed premium astrology brand, not a generic business template.

## 2. Visual Design Direction

Follow the supplied VedicInsight website mockup closely.

The overall visual language should include:

- Deep midnight-blue backgrounds.
- Rich royal-blue surfaces.
- Antique and champagne-gold details.
- Elegant gold typography and headings.
- Refined gold borders and separators.
- Celestial and cosmic imagery.
- Vedic mandalas, yantras and zodiac motifs.
- Tasteful golden gradients and illuminated details.
- Carefully balanced light and dark surfaces.
- Premium, elegant buttons and interactive elements.

The design should feel rich, sophisticated and visually distinctive.

Avoid:
- Generic flat website designs.
- Excessive plain backgrounds.
- Unnecessary white cards.
- Neon colours.
- Excessive golden glow.
- Overcrowded layouts.
- Unnecessary animations.
- Repetitive card designs.
- Cheap-looking gradients or effects.

## 3. Approved Colour Palette

Use these brand colours consistently:

| Colour | Hex |
|---|---|
| Midnight Navy | #0B1220 |
| Royal Blue | #14233B |
| Antique Gold | #C5A15B |
| Champagne Gold | #E5CC91 |
| Warm Ivory | #F7F3EA |
| Muted Beige | #B9B2A5 |

Guidelines:

- Midnight navy and royal blue are the primary surfaces.
- Antique gold is used for borders, icons and decorative details.
- Champagne gold is used for emphasis, highlights and selected headings.
- Warm ivory is used selectively for contrast.
- Muted beige is used for secondary text.

You may use carefully selected intermediate shades and gradients derived from this palette, provided the overall brand identity remains consistent.

## 4. Typography

Use:

- **Headings:** Cormorant Garamond.
- **Body:** Inter.

Headings should feel elegant, refined and premium.

Body text should remain clean, modern and easy to read.

Maintain:
- Clear heading hierarchy.
- Consistent font weights.
- Comfortable line heights.
- Balanced letter spacing.
- Proper text contrast.
- Responsive font sizing.

Use the fonts already configured in the project layout or design system. Do not unnecessarily load duplicate font resources.

## 5. Visual Reference Rules

When designing any section:

1. Study the supplied website mockup.
2. Identify the visual style relevant to the requested section.
3. Follow its colour combinations, typography, decorative elements and overall visual quality.
4. Adapt the design to the actual content and available screen space.
5. Improve details where necessary without changing the overall brand identity.

Do not simply reproduce the mockup as a flat image.

Create real HTML, CSS and JavaScript implementations.

The result must be responsive and functional.

The mockup is a visual reference, not an authoritative source for business facts. Never copy sample statistics, customer testimonials, ratings, prices or other claims unless they have been independently approved.

## 6. Technology Stack

Use only the existing project technology stack:

- CodeIgniter 4.
- PHP 8.2+.
- HTML5.
- Tailwind CSS v4 CLI.
- Vanilla JavaScript.
- Existing project assets and conventions.

Important restrictions:

- Do not use React, Vue, Angular or another frontend framework.
- Do not introduce jQuery.
- Do not use Tailwind CDN.
- Do not introduce another CSS framework.
- Do not add unnecessary external dependencies.
- Do not replace existing project configuration.

Use the existing Tailwind build environment and project conventions.

## 7. Independent Section File Architecture

Every homepage section must be an independent CodeIgniter PHP view file.

Expected location:

`app/Views/website/sections/`

Each section must contain its own:

1. HTML markup.
2. Section-specific CSS inside a `<style>` block.
3. Small section-specific JavaScript inside a `<script>` block, only when required.

Example structure:

`services.php`

- Section HTML.
- A locally scoped `<style>` block.
- A locally scoped `<script>` block if interactive functionality is required.

### CSS rules

This is an important project requirement.

- Put all custom CSS for the requested section inside its own PHP view file.
- Do not create separate section CSS files.
- Do not place section-specific CSS in `website.css`, `theme.css` or another shared stylesheet.
- Do not modify global CSS files for individual section designs.
- Use Tailwind utility classes where appropriate.
- Use custom CSS for advanced styling, decorative effects, animations, responsive adjustments and other section-specific requirements.
- Scope custom CSS with a unique section prefix to prevent styles leaking into other sections.
- Avoid generic selectors that could unintentionally affect other sections.
- Do not use global selectors such as `body`, `header`, `footer`, `button` or `h2` for section styling unless properly scoped.

### JavaScript rules

- Keep small section-specific JavaScript inside that section's PHP view using a `<script>` block.
- Use vanilla JavaScript.
- Avoid unnecessary JavaScript.
- Scope functionality to the current section.
- Avoid global variables and global event-handler pollution.
- Ensure functionality works if the section is included in the homepage.
- Respect accessibility and reduced-motion preferences.
- Do not introduce JavaScript dependencies.

Genuinely shared functionality may use the existing global JavaScript architecture, but do not move ordinary section-specific code into shared files.

## 8. Section Independence

Each section must be independently maintainable.

When asked to create or update a section:

- Work only on the requested section.
- Do not modify unrelated section files.
- Do not redesign the entire homepage.
- Do not create duplicate navigation, announcement bars or footers.
- Do not introduce dependencies on another section's internal markup or CSS.
- Do not assume that another section has already been implemented.

The main homepage will include the individual section views in the required order.

Use the existing CodeIgniter view conventions.

Do not create a complete HTML document inside a section file.

A section must not contain duplicate `<html>`, `<head>` or `<body>` elements.

## 9. Layout and Spacing

Maintain a consistent premium layout system.

Use:
- Balanced section padding.
- Consistent content widths.
- Proper horizontal alignment.
- Comfortable spacing between headings and descriptions.
- Consistent vertical rhythm.
- Responsive grids.
- Proper card spacing.
- Intentional transitions between section backgrounds.

Avoid unnecessary empty space and overly compressed content.

Every section should feel like part of the same website while retaining its own visual personality.

## 10. Buttons and Interactive Elements

Buttons should look premium and match the VedicInsight brand.

Use appropriate combinations of:
- Champagne-gold gradients.
- Antique-gold borders.
- Midnight-blue backgrounds.
- Elegant hover transitions.
- Subtle illumination.
- Clear text contrast.

Provide proper:
- Hover states.
- Focus-visible states.
- Active states.
- Disabled states where applicable.

Buttons and links must have meaningful destinations or actions. Do not create fake functionality.

## 11. Icons and Decorative Artwork

Use appropriate high-quality icons.

Preferred options:
- Existing project SVG assets.
- Custom SVG icons.
- Lucide icons if already available in the project.
- CSS-based decorative elements where appropriate.

Use gold or champagne-gold styling for icons where it suits the design.

Decorative elements may include:
- Vedic mandalas.
- Zodiac symbols.
- Celestial geometry.
- Yantra-inspired patterns.
- Thin gold dividers.
- Ornamental corner decorations.
- Subtle cosmic textures.

Keep decorative elements behind content and prevent them from intercepting pointer events.

Do not use random emoji as substitutes for premium icons.

## 12. Responsive Design

Every section must work on:

- Desktop.
- Laptop.
- Tablet.
- Mobile.

Consider:
- Flexible widths.
- Responsive typography.
- Appropriate column changes.
- Mobile card stacking.
- Image cropping.
- Touch-friendly controls.
- Text wrapping.
- No horizontal overflow.

Do not simply shrink desktop designs to fit mobile screens. Adapt the layout intentionally.

## 13. Accessibility and Performance

Follow good frontend practices:

- Semantic HTML5.
- Logical heading hierarchy.
- Appropriate ARIA attributes.
- Keyboard accessibility.
- Visible focus indicators.
- Sufficient colour contrast.
- Meaningful image alt text.
- Empty alt text for purely decorative images.
- Reduced-motion support.
- Lightweight CSS and JavaScript.
- Avoid unnecessary layout shifts.

## 14. Content Accuracy

Never invent:

- Astrologer qualifications.
- Years of experience.
- Consultation counts.
- Customer numbers.
- Customer ratings.
- Testimonials.
- Certifications.
- Guarantees.
- Discounts.
- Business contact information.

Use only approved VedicInsight content.

If actual content is unavailable, use neutral development placeholders and clearly identify them as placeholders rather than presenting them as genuine business claims.

## 15. Multilingual Readiness

VedicInsight will support seven languages:

1. English (en) — Default.
2. Hindi (hi).
3. Marathi (mr).
4. Kannada (kn).
5. Tamil (ta).
6. Telugu (te).
7. Malayalam (ml).

Keep the interface ready for future localization.

Consider Indian-script typography, text wrapping, line heights and responsive layouts.

Follow the existing CodeIgniter localization conventions when translation files and keys are available.

Do not invent incomplete translations or hardcode unnecessary duplicate text.

## 16. Development and Output Rules

Whenever a section is requested:

1. Understand the requested section and its purpose.
2. Refer to the supplied mockup.
3. Apply all global brand and development rules.
4. Produce the complete independent PHP view file.
5. Include all required custom CSS inside its own `<style>` block.
6. Include small section-specific JavaScript inside its own `<script>` block when necessary.
7. Use existing project assets where appropriate.
8. Ensure the code follows CodeIgniter 4 view conventions.
9. Check responsiveness and accessibility in the implementation.
10. Do not modify unrelated files.

Provide the exact file path and complete code.

Do not claim that something has been tested or visually verified unless it actually has been tested or inspected.

---

## FINAL DESIGN PRINCIPLE

Every VedicInsight section must look like it belongs to one premium, cohesive Vedic astrology brand.

However, every section should have its own carefully considered layout, visual composition, decorative treatment and identity.

**Consistency in brand identity. Creativity in section design. Independence in implementation.**

These rules apply to every subsequent VedicInsight frontend prompt unless the user explicitly changes an approved requirement.