# SECTION DEVELOPMENT PROMPT — NAVIGATION BAR

Develop the VedicInsight website's main Navigation Bar.

## 1. File to Create

Create or update only:

`app/Views/website/sections/navigation.php`

Do not modify any other file.

## 2. Design Reference

Use the uploaded VedicInsight website mockup as the primary visual reference.

The navigation should feel premium, elegant and luxurious, with a sophisticated Vedic astrology identity.

It must sit immediately below the Announcement Bar and above the Hero section.

## 3. Desktop Design

Create a polished horizontal navigation layout containing:

### Left — Brand Logo
- Display the VedicInsight logo.
- Use the existing project logo asset if available.
- Preserve its proportions and visual quality.
- Do not recreate or replace an existing approved logo.
- Keep the logo visually prominent but appropriately sized.

### Centre — Navigation Links

Include these navigation items:

- Home
- About Us
- Services
- Pricing
- How It Works
- Contact

Requirements:
- Elegant typography and balanced spacing.
- Subtle gold hover and active states.
- Smooth transitions.
- Avoid oversized or excessively decorative links.
- Use section anchors where the corresponding sections exist.
- Do not invent page routes.

### Right — Language Selector and CTA

Include:
- A compact language selector.
- A prominent gold **Book a Consultation** button.

The language selector should support the project's configured languages:
English, Hindi, Marathi, Kannada, Tamil, Telugu and Malayalam.

Do not implement a fake language-switching mechanism. Connect it to existing project functionality if available; otherwise, keep the selector presentation ready for future integration.

Do not invent a consultation destination. Use an existing route if available, or a temporary `#` destination.

## 4. Visual Styling

- Use a deep midnight-navy or royal-blue background.
- Add a subtle gold bottom border or separator.
- Use antique gold and champagne gold for accents.
- Give the CTA a refined gold gradient or elegant solid-gold treatment.
- Add a tasteful hover effect to the CTA.
- Maintain clear contrast and readability.
- Avoid excessive glow, heavy shadows and bulky decoration.

The navigation should complement the Announcement Bar without looking like one continuous oversized block.

## 5. Sticky Navigation

Implement a sticky navigation bar if appropriate.

Requirements:
- It should remain accessible while scrolling.
- It must not cover section headings or important content.
- Account for the Announcement Bar when determining its sticky position.
- Avoid layout jumps when it becomes sticky.

## 6. Mobile Navigation

Create a polished responsive mobile navigation.

Requirements:
- Show the logo on the left.
- Show a clear hamburger menu button on the right.
- Open a compact dropdown or slide-down navigation panel.
- Include all navigation links.
- Include the language selector and consultation CTA.
- Allow the menu to close after selecting a navigation link.
- Support keyboard interaction and accessible labels.
- Prevent horizontal overflow.

The mobile menu should look intentionally designed, not like a compressed desktop navigation.

## 7. Technical Requirements

- Use CodeIgniter 4-compatible PHP view syntax.
- Use Tailwind CSS utility classes wherever practical.
- Put all navigation-specific custom CSS inside this file's own `<style>` block.
- Scope custom CSS to this section using unique selectors.
- Put small navigation-specific JavaScript inside this file's own `<script>` block.
- Do not create separate CSS or JS files.
- Do not use jQuery or external JavaScript libraries.
- Escape dynamic PHP output appropriately.
- Ensure the section works when included directly by `home.php`.

## 8. Accessibility and Quality Checks

Verify:
1. Desktop navigation alignment and spacing.
2. Mobile menu opening and closing.
3. Keyboard accessibility.
4. Correct active and hover states.
5. Sticky behaviour without overlapping content.
6. Language selector presentation.
7. No horizontal overflow.
8. No unintended CSS effects outside this section.

## 9. Final Report

Briefly report:
- File created or updated.
- Desktop and mobile navigation implemented.
- Sticky behaviour implemented or intentionally omitted.
- Any placeholder links or language functionality.
- Confirmation that no unrelated files were modified.

**Important:** Build only the Navigation Bar section. Do not modify the Announcement Bar or proceed to the Hero section until separately instructed.