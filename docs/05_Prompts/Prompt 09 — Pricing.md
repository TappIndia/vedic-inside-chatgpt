# SECTION DEVELOPMENT PROMPT — PRICING

Develop the Pricing section for the VedicInsight homepage.

## 1. File to Create

Create or update only:

`app/Views/website/sections/pricing.php`

Do not modify any other file.

## 2. Design Reference

Use the uploaded VedicInsight website mockup as the primary visual reference.

The mockup features three elegant pricing cards, with the middle card receiving greater visual prominence.

Create a luxurious pricing section using:
- Midnight navy and royal blue.
- Antique gold and champagne gold.
- Refined card borders.
- Elegant typography.
- Subtle decorative Vedic details.

Avoid generic pricing-table styling.

## 3. Section Heading

Include:

Eyebrow: `CONSULTATION PLANS`

Main heading: `Choose the Guidance That Suits You`

Supporting text:
Introduce the available consultation options and help visitors understand which level of guidance they may need.

## 4. Approved Pricing Options

Use these previously approved package names and prices:

### Package 1 — Kundali Essentials
**Price: ₹499**

Present this as the entry-level consultation option.

### Package 2 — Complete Life Analysis
**Price: ₹999**

Give this package the central, visually prominent position.

### Package 3 — Premium Personal Guidance
**Price: ₹1,499**

Present this as the premium consultation option.

Do not change these names or prices without approval.

## 5. Package Features

Use only package features that have already been approved or can be verified from the current project source.

Do not invent:
- Consultation duration.
- Number of questions.
- Report length.
- Follow-up sessions.
- Delivery timelines.
- Bonus services.
- Exclusive benefits.
- Refund promises.

If the exact package inclusions are not available, create a clearly editable feature-list placeholder in the PHP view and mark the content for later approval.

Do not display invented features as real customer offers.

## 6. Card Design

Create three visually coordinated cards.

**Kundali Essentials**
- Elegant, understated appearance.
- Dark navy surface.
- Gold accents.

**Complete Life Analysis**
- Central highlighted card.
- Slightly greater visual prominence.
- Rich royal-blue or dark indigo surface.
- Refined gold border and decorative detailing.
- Clear price hierarchy.

**Premium Personal Guidance**
- Premium dark surface.
- Champagne-gold accents.
- Distinctive decorative treatment.

All three cards must maintain consistent:
- Card geometry.
- Corner radius.
- Internal spacing.
- Price alignment.
- Feature-list spacing.
- CTA dimensions.

## 7. Pricing Display

Display prices clearly:

- ₹499
- ₹999
- ₹1,499

Requirements:
- Make the rupee symbol and amounts easy to read.
- Use a refined display treatment.
- Avoid fake crossed-out prices.
- Do not show discounts or percentage savings.
- Do not invent limited-time offers or urgency messages.

## 8. CTA Buttons

Include a clear CTA on each pricing card.

Suggested label: `Choose This Plan`

Requirements:
- Use elegant gold button styling.
- Give the central package a stronger visual CTA.
- Use an existing booking or consultation route if one exists.
- Otherwise use `href="#"` as a temporary placeholder.
- Do not implement payment or booking functionality in this section.

## 9. Responsive Behaviour

**Desktop**
- Three cards in one row.
- Central package visually highlighted.
- Balanced spacing and alignment.

**Tablet**
- Adjust card widths and spacing.
- Preserve the central package hierarchy.

**Mobile**
- Stack cards vertically.
- Keep prices and CTAs easy to identify.
- Avoid horizontal scrolling.
- Ensure the highlighted package remains visually distinguishable without disrupting reading order.

## 10. Technical Requirements

- Use CodeIgniter 4-compatible PHP view syntax.
- Use Tailwind CSS utility classes wherever practical.
- Put all pricing-specific custom CSS inside this file's own `<style>` block.
- Scope CSS using unique pricing selectors.
- Do not create a separate CSS file.
- Do not add JavaScript unless genuinely necessary.
- Escape dynamic PHP output appropriately.
- Ensure the section works when included directly by `home.php`.

## 11. Content Integrity

- Preserve all three approved package names and prices.
- Do not invent features or package inclusions.
- Do not invent discounts or savings.
- Do not make unsupported guarantees.
- Keep placeholder features clearly identifiable for later approval.

## 12. Quality Checks

Verify:
1. Exactly three pricing cards are displayed.
2. Package names and prices are correct.
3. The middle card is visually prominent.
4. Card dimensions and spacing are consistent.
5. Feature information is verified or clearly marked as pending.
6. CTA buttons are aligned.
7. Desktop, tablet and mobile layouts work.
8. No horizontal overflow occurs.
9. Styles do not unintentionally affect other sections.

## 13. Final Report

Briefly report:
- File created or updated.
- Three packages and approved prices implemented.
- Features used or marked pending.
- Central card highlighting implemented.
- CTA destinations or placeholders.
- Responsive behaviour verified.
- Confirmation that no unrelated files were modified.

**Important:** Build only the Pricing section. Do not modify previous sections or proceed to Why Choose VedicInsight until separately instructed.