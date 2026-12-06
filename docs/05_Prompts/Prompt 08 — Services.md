# SECTION DEVELOPMENT PROMPT — SERVICES

Develop the Services section for the VedicInsight homepage.

## 1. File to Create

Create or update only:

`app/Views/website/sections/services.php`

Do not modify any other file.

## 2. Design Reference

Use the uploaded VedicInsight website mockup as the primary visual reference.

The section should have a luxurious Vedic appearance with:
- Deep navy and royal-blue surfaces.
- Rich antique-gold decorative details.
- Distinctive service cards.
- Elegant Vedic icons and mandala artwork.
- Premium borders, layered backgrounds and refined visual effects.

Do not simply create nine identical cards with different background colours. Give each card its own visual identity and composition while maintaining consistent overall geometry.

## 3. Section Heading

Include:

Eyebrow: `OUR ASTROLOGY SERVICES`

Main heading: `Discover Guidance for Every Chapter of Life`

Supporting text:
Introduce the range of astrological services offered by VedicInsight, helping visitors explore different aspects of life through Vedic astrology.

Use refined typography and an elegant decorative gold separator.

## 4. Nine Approved Services

Create exactly nine service cards using these approved names and meanings.

### Card 1 — Birth Chart Analysis
Help visitors explore their birth chart and understand important astrological influences.

### Card 2 — Kundli Matching
Astrological compatibility insights for marriage and relationships.

### Card 3 — Career & Business Guidance
Explore career direction, professional opportunities and business-related astrological insights.

### Card 4 — Marriage & Relationship Guidance
Understand relationship patterns, compatibility and important relationship questions.

### Card 5 — Financial Astrology
Explore astrological perspectives relating to financial matters and prosperity.

### Card 6 — Horoscope & Predictions
Personalised horoscope insights and astrological interpretations.

### Card 7 — Secret Partner Insights
Understand your partner's nature, personality and relationship tendencies through astrological insights, discreetly and confidentially.

### Card 8 — Rival & Opposition Insights
Explore astrological perspectives on rivalry, opposition and challenging interpersonal situations.

### Card 9 — Shatru Shanti & Raksha Guidance
Traditional Vedic guidance relating to protection, peace and dealing with adversarial situations.

Preserve the approved service names. Do not rename or merge services.

## 5. Individual Card Design

Give all nine cards distinctive visual treatments.

Experiment with different combinations of:
- Midnight navy.
- Royal blue.
- Deep indigo.
- Burgundy.
- Teal.
- Plum.
- Antique gold.
- Champagne gold.
- Carefully selected dark complementary colours.

Each card may have its own:
- Background treatment.
- Gold border treatment.
- Decorative corner details.
- Icon container.
- Heading treatment.
- Mandala or Vedic artwork.
- CTA appearance.

However, maintain consistent:
- Overall card dimensions.
- Outer and inner border conventions.
- Corner radius.
- Content alignment.
- Icon container dimensions.
- Heading and description spacing.
- CTA dimensions and placement.

**Important:** Card 4 (Marriage & Relationship Guidance) must have a colourful dark palette. Do not make it a plain white or ivory card.

## 6. Icons and Vedic Artwork

Use clear, attractive and meaningful icons.

Preferred sources:
- Existing project SVG assets.
- An icon library already installed in the project.
- Carefully designed inline SVG icons.

Do not use emoji as the primary card icons.

Give each service a suitable icon that visually communicates its meaning.

### Mandala decorations

Use different Vedic mandala or ornamental SVG artwork for individual cards where suitable assets already exist.

Requirements:
- Position mandalas in the bottom-right background area.
- Keep them behind the card content.
- Use subtle antique-gold colouring.
- Maintain controlled size and opacity.
- Do not allow artwork to interfere with text or buttons.
- Use `pointer-events: none` for decorative elements.
- Preserve a consistent decorative treatment across all cards.

If final artwork is not yet available, use existing assets or clean placeholders. Do not begin the advanced animation work planned for Step 12.

## 7. Card Interaction and CTA

Every card should have a clearly visible, decorative CTA.

Suggested label: `Explore Service`

Requirements:
- Use a refined gold button or text-button treatment.
- Include a suitable hover state.
- Make the entire interaction clear to visitors.
- Use `href="#"` as a temporary placeholder for service destinations that do not yet exist.
- Do not invent routes.

## 8. Grid and Responsive Behaviour

**Desktop**
- Display three cards per row.
- Maintain consistent card heights and spacing.
- Keep all nine cards visually balanced.

**Tablet**
- Use two cards per row where appropriate.

**Mobile**
- Use a single-column layout or another layout that preserves readability.
- Keep icons, text and CTAs properly aligned.
- Avoid excessive card height.
- Prevent horizontal overflow.

## 9. Section Background and Decoration

Create a visually rich section background.

Possible treatments:
- Deep midnight-to-royal-blue gradient.
- Subtle radial gold highlights.
- Fine ornamental borders.
- Decorative Vedic geometry.
- Elegant section separators.

Use restraint. The cards themselves should remain the primary visual focus.

## 10. Technical Requirements

- Use CodeIgniter 4-compatible PHP view syntax.
- Use Tailwind CSS utility classes wherever practical.
- Put all services-specific custom CSS inside this file's own `<style>` block.
- Scope custom CSS using unique services selectors.
- Do not create a separate CSS file.
- Put small services-specific JavaScript inside this file's own `<script>` block only if genuinely needed.
- Do not use jQuery or external JavaScript libraries.
- Escape dynamic PHP output appropriately.
- Ensure the section works when included directly by `home.php`.

## 11. Content Integrity

- Preserve all nine approved service names.
- Do not invent astrologer credentials.
- Do not claim guaranteed results.
- Do not make unsupported claims about astrological accuracy.
- Avoid threatening or fear-based descriptions.
- Keep all service descriptions concise and respectful.

## 12. Quality Checks

Verify:
1. Exactly nine cards are present.
2. All approved names and meanings are preserved.
3. Each card has a distinctive visual identity.
4. Card geometry and content alignment remain consistent.
5. Card 4 uses a colourful dark palette.
6. Icons are clear and visually consistent.
7. Mandalas remain behind content.
8. Buttons are aligned and visually decorative.
9. Desktop, tablet and mobile layouts work.
10. No horizontal overflow occurs.
11. No styles leak into other sections.

## 13. Final Report

Briefly report:
- File created or updated.
- All nine services implemented.
- Card design variations introduced.
- Icons and mandala artwork used.
- Placeholder links used.
- Responsive behaviour verified.
- Confirmation that no unrelated files were modified.

**Important:** Build only the Services section. Do not modify any previous section or proceed to Pricing until separately instructed.