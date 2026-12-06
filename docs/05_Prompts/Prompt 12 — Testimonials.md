# SECTION DEVELOPMENT PROMPT — TESTIMONIALS

Develop the Testimonials section for the VedicInsight homepage.

## 1. File to Create

Create or update only:

`app/Views/website/sections/testimonials.php`

Do not modify any other file.

## 2. Design Reference

Use the uploaded VedicInsight website mockup as the primary visual reference.

The mockup features elegant testimonial cards with a premium dark background, gold accents and refined typography.

Create a visually attractive section using:
- Midnight navy or royal-blue background.
- Antique-gold and champagne-gold accents.
- Elegant card borders and subtle ornamental details.
- Comfortable spacing and readable typography.
- A refined editorial appearance.

## 3. Section Heading

Eyebrow: `VOICES OF EXPERIENCE`

Main heading: `Experiences That Matter`

Supporting text:

`Every consultation is an opportunity for reflection, understanding and meaningful guidance.`

## 4. Testimonial Content — Important

Before displaying any testimonial, check whether genuine, approved and permissioned customer testimonials are available in the existing project source.

**If approved testimonials exist:**
- Display only the verified testimonials.
- Preserve the approved wording.
- Use customer names only where permission has been granted.
- Use customer photographs only where permission has been granted.
- Do not invent ratings or review dates.

**If no approved testimonials exist:**
- Do not create fictional reviews.
- Do not invent customer names, initials, portraits or star ratings.
- Do not use fabricated quotations.
- Display a polished, clearly identifiable placeholder such as:

`Customer testimonials will be featured here once approved.`

Alternatively, use an approved non-testimonial content treatment that communicates the importance of thoughtful customer experiences without pretending to show reviews.

Do not leave fake sample testimonials in the production view.

## 5. Card Design

If genuine testimonials are available, create visually coordinated cards featuring:
- A quotation mark or subtle testimonial symbol.
- Approved testimonial text.
- Approved customer attribution, where permitted.
- Refined gold detailing.
- Consistent card spacing and typography.

Avoid oversized quotation marks that compete with the content.

If testimonials are pending, design the placeholder to look intentional and premium rather than like a broken or unfinished component.

## 6. Layout

**Desktop**
- Use a balanced multi-card layout when enough approved testimonials exist.
- Keep card heights and spacing visually consistent.

**Tablet**
- Adjust the number of columns to fit the available width.

**Mobile**
- Stack cards vertically.
- Do not introduce horizontal scrolling.
- Keep text comfortable to read.

Do not implement a carousel merely to imitate the mockup if there are too few approved testimonials.

## 7. Technical Requirements

- Use CodeIgniter 4-compatible PHP view syntax.
- Use Tailwind CSS utility classes wherever practical.
- Put all section-specific custom CSS inside this file's own `<style>` block.
- Scope CSS using unique section selectors.
- Do not create a separate CSS file.
- Add a small `<script>` only if genuinely necessary.
- Escape dynamic PHP output appropriately.
- Ensure the section works when included directly by `home.php`.

## 8. Content Integrity

- Genuine, permissioned testimonials only.
- No fictional customer names, portraits or reviews.
- No invented star ratings or customer statistics.
- Do not imply endorsement without permission.
- Keep pending content clearly identified.

## 9. Quality Checks

Verify:
1. No unapproved testimonial is displayed.
2. Customer attribution and images are permissioned.
3. The pending state looks intentional if no testimonials exist.
4. Typography and card styling match the Luxury Vedic design.
5. Desktop, tablet and mobile layouts work.
6. No horizontal overflow occurs.
7. Styles do not unintentionally affect other sections.

## 10. Final Report

Briefly report:
- File created or updated.
- Whether approved testimonials were found.
- Whether genuine testimonials or the pending state was displayed.
- Responsive behaviour.
- Confirmation that no unrelated files were modified.

**Important:** Build only the Testimonials section. Do not modify previous sections or proceed to FAQ until separately instructed.