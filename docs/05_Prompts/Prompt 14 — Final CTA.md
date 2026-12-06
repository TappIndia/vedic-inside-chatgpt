# PROMPT 14 — FINAL CTA SECTION

Build only the Final CTA section for the VedicInsight homepage.

**Target file:** `app/Views/website/sections/final-cta.php`

## 1. Purpose

Create a visually striking closing call-to-action section that encourages visitors to take the next step and explore VedicInsight's astrology guidance.

Follow the uploaded VedicInsight website mockup for visual direction. This section should feel like a premium closing highlight before the footer.

## 2. Content

Use the following approved content:

**Eyebrow:** YOUR JOURNEY TOWARDS CLARITY

**Main heading:** Take the First Step Towards Deeper Understanding

**Supporting text:** Explore how Vedic astrology can offer thoughtful perspectives on life's important questions and help you understand your path with greater clarity.

**Primary CTA:** Explore Our Services

**Secondary CTA:** Book a Consultation

Do not add unsupported claims, guarantees, urgency, discounts, or promises of specific outcomes.

## 3. Visual Design

Create a premium, distinctive CTA banner with:

- Deep midnight navy and royal-blue background.
- Rich antique-gold and champagne-gold accents.
- A subtle golden radial glow behind the central content.
- Elegant ornamental Vedic-inspired borders or decorative separators.
- A refined celestial or mandala-inspired decorative element, preferably using an existing project asset if available.
- Strong visual hierarchy, generous spacing and balanced proportions.
- Gold gradient treatment for the primary CTA.
- A restrained outlined or transparent treatment for the secondary CTA.

The section should feel like a deliberate visual highlight, not another ordinary content block.

Use the mockup as the primary design reference, but create the actual section using HTML and CSS.

## 4. Layout and Responsiveness

- Keep the main content centrally aligned.
- Ensure the heading remains readable and well-balanced on desktop, tablet and mobile.
- Place both CTA buttons side by side on wider screens.
- Stack the buttons neatly on smaller screens.
- Prevent decorative elements from causing horizontal overflow.
- Maintain appropriate spacing between this section and the footer.

## 5. Implementation Rules

- Use PHP view markup and Tailwind CSS classes.
- Put all section-specific custom CSS inside this PHP file's own `<style>` block.
- Scope custom CSS to a unique section wrapper so it cannot affect other sections.
- Do not create a separate CSS file.
- Do not add unnecessary JavaScript. If no interaction beyond navigation is needed, omit the `<script>` block.
- Use existing project assets where available. Do not invent asset paths.
- Use existing routes if they are already implemented. Otherwise, use clear temporary anchors such as `#services` and the existing consultation destination if available.

## 6. Scope Restrictions

- Create or modify only `app/Views/website/sections/final-cta.php`.
- Do not modify the homepage assembler, main layout, other sections, global CSS, or global JavaScript.
- Do not begin advanced animations or image-generation work planned for the later roadmap stage.
- Do not change the approved website architecture.

## 7. Completion Check

After implementation, report:
1. The file created or updated.
2. The visual structure and styling implemented.
3. The CTA destinations used.
4. Confirmation that the section is responsive and its custom CSS is locally scoped.

Build only this section.