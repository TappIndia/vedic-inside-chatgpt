# SECTION DEVELOPMENT PROMPT — HERO SLIDER

Develop the Hero Slider section for the VedicInsight homepage.

## 1. File to Create

Create or update only:

`app/Views/website/sections/hero.php`

Do not modify any other file.

## 2. Design Reference

Use the uploaded VedicInsight website mockup as the primary visual reference, along with the previously approved hero design decisions.

The hero must create a strong first impression: luxurious, spiritual, modern, elegant and unmistakably Vedic.

It should sit directly below the Navigation Bar.

## 3. Hero Layout

Create a premium two-column composition.

**Left side — Content**
- Small introductory label or decorative eyebrow.
- Large, elegant headline using Cormorant Garamond.
- Supporting paragraph using Inter.
- Primary gold CTA button.
- Optional secondary text link or button.
- Clear visual hierarchy and comfortable spacing.

**Right side — Celestial artwork**
- Use the approved circular celestial mandala concept.
- Position the circular composition around the centre of the right side of the hero.
- Keep the mandala compact enough to fit comfortably within the hero.
- Include zodiac symbols and celestial decorative elements where existing project assets are available.
- Use crisp antique-gold artwork.
- Keep decorative elements behind the content and prevent overlap with text or buttons.

Do not recreate or replace approved SVG artwork unnecessarily.

## 4. Three Hero Slides

Implement three distinct slides.

Each slide must have:
- A compelling headline.
- Supporting copy.
- A primary CTA.
- A suitable visual composition.

Use these themes as the starting direction:

**Slide 1 — Discover Your Destiny**
Introduce VedicInsight and the value of understanding one's life through Vedic astrology.

**Slide 2 — Clarity for Life's Important Decisions**
Communicate guidance around relationships, career, finances and personal direction.

**Slide 3 — Understand the Deeper Patterns**
Communicate self-understanding, personal insight and a deeper perspective through Vedic astrology.

Write polished, concise copy. Avoid guaranteed predictions, exaggerated claims or promises of specific outcomes.

Keep all slide content easy to edit later. Use translation-ready structure where practical.

## 5. Visual Styling

- Follow the approved Luxury Vedic visual direction.
- Use midnight navy and royal blue as the dominant background colours.
- Use antique gold and champagne gold for headings, accents and buttons.
- Use refined gradients and restrained golden highlights.
- Create depth through subtle borders, layered surfaces and decorative details.
- Keep the hero visually rich without making it cluttered.
- Maintain sufficient contrast and readability.

The hero should feel like a premium designed experience, not a generic website banner.

## 6. Slider Behaviour

- Implement all three slides.
- Provide working previous and next controls.
- Provide clear slide indicators.
- Preserve the previously approved continuous automatic carousel behaviour.
- Do not pause automatic movement on mouse hover.
- Use smooth, controlled transitions.
- Prevent layout shifts when slides change.
- Ensure controls remain usable on mobile.
- Provide accessible labels and keyboard support.
- Respect `prefers-reduced-motion`.

Do not add excessive transition effects.

## 7. Artwork, Images and Animation Scope

Important: The master roadmap requires Step 11 — Visual Design Refinement to be approved before Step 12 — Images and Animations begins.

Therefore, for this implementation:

- Use existing approved artwork and assets where available.
- If final slide images are not yet available, create well-designed artwork placeholders that can later be replaced.
- Do not generate or source the final three hero images yet.
- Do not begin the planned golden-particle, parallax, scroll-reveal or elaborate celestial animation work.
- Keep the artwork area structured so final assets can be integrated later without redesigning the hero.

Preserve the approved mandala composition and positioning, but do not introduce new animation effects that belong to Step 12.

## 8. Responsive Behaviour

**Desktop**
- Maintain the two-column composition.
- Keep the text on the left and artwork on the right.
- Ensure the mandala fits within the hero without clipping.

**Tablet**
- Adjust column proportions and spacing.
- Scale the artwork appropriately.

**Mobile**
- Stack the content and artwork elegantly.
- Keep the headline and CTA prominent.
- Reduce artwork size appropriately.
- Prevent decorative elements from causing horizontal overflow.
- Ensure the slider controls and indicators are easy to tap.

## 9. Technical Requirements

- Use CodeIgniter 4-compatible PHP view syntax.
- Use Tailwind CSS utility classes wherever practical.
- Put all hero-specific custom CSS inside this file's own `<style>` block.
- Scope custom CSS using unique hero selectors.
- Put small hero-slider JavaScript inside this file's own `<script>` block.
- Do not create separate CSS or JS files.
- Use vanilla JavaScript only.
- Avoid unnecessary dependencies.
- Escape dynamic PHP output appropriately.
- Ensure the section works when included directly by `home.php`.

## 10. Quality Checks

Verify:
1. All three slides display correctly.
2. Automatic carousel movement works continuously.
3. Previous, next and indicator controls work.
4. The carousel does not pause on hover.
5. The mandala is correctly positioned and does not overlap content.
6. Desktop, tablet and mobile layouts work.
7. Reduced-motion preferences are respected.
8. No horizontal overflow or layout shifts occur.
9. No styles leak into other sections.

## 11. Final Report

Briefly report:
- File created or updated.
- Three slide themes and content implemented.
- Slider behaviour and controls implemented.
- Artwork assets used or placeholders created.
- Responsive behaviour verified.
- Confirmation that no unrelated files were modified.

**Important:** Build only the Hero Slider section. Do not modify the Announcement Bar or Navigation Bar, and do not proceed to the Trust Indicators section until separately instructed.