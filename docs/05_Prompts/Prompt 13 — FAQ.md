# SECTION DEVELOPMENT PROMPT — FAQ

Develop the Frequently Asked Questions (FAQ) section for the VedicInsight homepage.

## 1. File to Create

Create or update only:

`app/Views/website/sections/faq.php`

Do not modify any other file.

## 2. Design Reference

Use the uploaded VedicInsight website mockup as the primary visual reference.

Create an elegant FAQ section with:
- Midnight navy or royal-blue background.
- Antique-gold and champagne-gold accents.
- Refined accordion borders and separators.
- Elegant question typography.
- Clear expand/collapse indicators.
- Subtle Vedic-inspired decorative details.

The section should feel premium, uncluttered and easy to navigate.

## 3. Section Heading

Eyebrow: `NEED CLARITY?`

Main heading: `Frequently Asked Questions`

Supporting text:

`Find answers to common questions about VedicInsight and our astrology consultation services.`

## 4. FAQ Content — Source Verification Required

First inspect the existing project source for genuine, approved FAQ questions and answers.

Use existing approved content where available. Preserve its meaning and wording.

Do not invent answers about:
- Consultation duration or delivery timelines.
- Booking and payment procedures.
- Refunds or cancellations.
- Astrologer qualifications or experience.
- Accuracy or guaranteed predictions.
- Customer privacy policies beyond what is actually established.
- Report formats or consultation methods.
- Service inclusions not yet approved.

If approved FAQ content is unavailable:
- Do not present invented answers as official VedicInsight policies.
- Create a clearly identifiable pending-content structure in the PHP view.
- Use editable question-and-answer placeholders marked for approval.
- Keep unapproved placeholder content out of the customer-facing published FAQ.

## 5. Accordion Design

Create a refined accordion interface.

Each FAQ item should include:
- A clearly readable question.
- A gold plus/minus or chevron indicator.
- A smooth, restrained expand/collapse interaction.
- A readable answer area.
- Fine gold separators or borders.

Use a clean layout with sufficient spacing between questions.

Avoid excessive glow, heavy shadows or distracting animation.

## 6. Interaction and Accessibility

Implement accessible accordion behaviour.

Requirements:
- Use real buttons for question controls.
- Support keyboard interaction.
- Use `aria-expanded` and `aria-controls` correctly.
- Give every answer panel a unique ID.
- Ensure visible focus states.
- Ensure screen readers can identify expanded and collapsed states.
- Allow users to expand and collapse questions easily.

You may allow multiple questions to remain open unless an existing project convention requires only one open at a time.

Use vanilla JavaScript only if required.

## 7. Responsive Behaviour

**Desktop**
- Use a balanced central content width.
- Keep questions and answers comfortably readable.

**Tablet**
- Adjust width and spacing appropriately.

**Mobile**
- Use a single-column accordion.
- Ensure question buttons have comfortable tap targets.
- Prevent text or icons from overflowing.
- Avoid horizontal scrolling.

## 8. Technical Requirements

- Use CodeIgniter 4-compatible PHP view syntax.
- Use Tailwind CSS utility classes wherever practical.
- Put all FAQ-specific custom CSS inside this file's own `<style>` block.
- Scope CSS using unique FAQ selectors.
- Put small FAQ-specific JavaScript inside this file's own `<script>` block.
- Do not create separate CSS or JavaScript files for this section.
- Escape dynamic PHP output appropriately.
- Ensure the section works when included directly by `home.php`.

## 9. Content Integrity

- Use genuine questions and approved answers only.
- Do not invent business policies or service promises.
- Clearly distinguish pending content from approved content.
- Do not make unsupported guarantees about astrology or consultation outcomes.

## 10. Quality Checks

Verify:
1. All displayed questions and answers are approved.
2. Pending placeholders are not exposed as published FAQ content.
3. Accordion controls open and close correctly.
4. Keyboard navigation works.
5. ARIA attributes and panel relationships are correct.
6. Focus states are visible.
7. Desktop, tablet and mobile layouts work.
8. No horizontal overflow occurs.
9. Styles and JavaScript do not unintentionally affect other sections.

## 11. Final Report

Briefly report:
- File created or updated.
- Whether approved FAQ content was found.
- Number of approved FAQ items implemented, if available.
- Whether any content remains pending approval.
- Accordion interaction and accessibility checks.
- Responsive behaviour.
- Confirmation that no unrelated files were modified.

**Important:** Build only the FAQ section. Do not modify previous sections or proceed to Final CTA until separately instructed.