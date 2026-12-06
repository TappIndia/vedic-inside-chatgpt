# PROMPT 15 — FOOTER SECTION

Build only the Footer section for the VedicInsight homepage.

**Target file:** `app/Views/website/sections/footer.php`

## 1. Purpose

Create a premium, elegant footer that completes the VedicInsight homepage and provides clear navigation, service discovery, brand information and relevant links.

Use the uploaded VedicInsight website mockup as the primary visual reference.

## 2. Content and Structure

Create a responsive multi-column footer with the following areas:

### Column 1 — Brand

- Use the existing VedicInsight logo asset.
- Brand name: VedicInsight.
- Tagline: Discover • Understand • Transform.
- Short philosophy statement:

  "Blending the timeless wisdom of Vedic astrology with a thoughtful, contemporary approach to life's important questions."

### Column 2 — Explore

Include links for:

- Home
- About Us
- Our Services
- Pricing
- How It Works
- Contact Us

Use existing routes where available. Use appropriate temporary anchors for pages that have not yet been implemented.

### Column 3 — Our Services

Include all nine approved services:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Secret Partner Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

Use existing service routes if available. Otherwise, use `#` placeholders.

### Column 4 — Information

Include links for:

- Frequently Asked Questions
- Privacy Policy
- Terms & Conditions
- Refund & Cancellation Policy

Use real existing routes only. Do not create or invent legal policy content or destinations.

## 3. Bottom Footer Bar

Include:

- Copyright symbol and current year generated dynamically using PHP.
- Brand name: VedicInsight.
- A concise rights statement, such as "All rights reserved."

Do not invent a company registration name or legal identity.

## 4. Visual Design

Follow the mockup's premium Luxury Vedic appearance:

- Deep midnight navy or near-black blue background.
- Subtle royal-blue surface variations.
- Antique-gold headings and decorative details.
- Warm ivory or muted beige body text.
- Thin gold separators and refined borders.
- Existing Vedic-inspired decorative artwork, if available.
- Elegant spacing and clearly separated footer columns.
- Refined hover and focus states for links.
- Consistent typography using the approved fonts.

The footer should feel visually rich but remain clean and easy to navigate.

## 5. Social Links and Contact Information

- Include social media links only when genuine URLs are available in the project.
- Do not invent social profiles, email addresses, phone numbers or physical addresses.
- If no verified social URLs exist, omit the social links rather than displaying fake destinations.
- Do not add a nonfunctional newsletter subscription form.

## 6. Responsive Layout

- Four columns on wider desktop screens where space permits.
- Two-column arrangement on tablet.
- Neatly stacked sections on mobile.
- Prevent long service names and links from causing overflow.
- Keep the copyright bar readable on small screens.
- Ensure adequate touch targets and visible keyboard focus.

## 7. Implementation Rules

- Use PHP view markup and Tailwind CSS classes.
- Put all footer-specific custom CSS inside this file's own `<style>` block.
- Scope custom CSS to a unique footer wrapper.
- Do not create a separate CSS file.
- Do not add JavaScript unless genuinely required.
- Use the existing logo and other project assets; do not invent asset paths.
- Use existing routes where available and temporary anchors only where necessary.

## 8. Scope Restrictions

- Create or modify only `app/Views/website/sections/footer.php`.
- Do not modify the homepage assembler, main layout, other sections, global CSS or global JavaScript.
- Do not create legal pages or implement new functionality as part of this task.
- Do not begin advanced animations or image-generation work planned for the later roadmap stage.

## 9. Completion Check

After implementation, report:

1. The file created or updated.
2. The footer columns and content implemented.
3. Which links use existing routes and which remain placeholders.
4. Whether genuine social links were found and included.
5. Confirmation of responsive layout and locally scoped CSS.

Build only this section.