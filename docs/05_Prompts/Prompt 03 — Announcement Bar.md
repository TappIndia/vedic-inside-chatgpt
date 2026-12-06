# SECTION DEVELOPMENT PROMPT — ANNOUNCEMENT BAR

Develop the **Announcement Bar** section for the VedicInsight website.

## 1. File to Create

Create or update only:

`app/Views/website/sections/announcement.php`

Do not modify the main layout, homepage assembler, navigation, or any other section.

## 2. Design Reference

Use the uploaded VedicInsight website mockup as the primary visual reference.

Create a slim, elegant announcement strip positioned at the very top of the website, above the navigation bar.

The design should feel premium and luxurious, consistent with the VedicInsight dark navy and antique-gold visual identity.

## 3. Visual Design Requirements

- Use a compact horizontal layout with a refined midnight-navy or deep-blue background.
- Add a subtle antique-gold bottom border or separator.
- Include a small, elegant gold announcement icon.
- Display the announcement message in readable, refined typography.
- Use champagne-gold or warm ivory for the text.
- Add a subtle decorative gold accent if it improves the composition.
- Keep the bar visually lightweight so it does not compete with the hero section.
- Avoid excessive glow, large gradients, bulky borders, or unnecessary decoration.

## 4. Content Requirements

The announcement message must be easy to change later.

Do not invent discounts, promotional offers, consultation availability, guarantees, or business claims.

Use a neutral editable announcement message as a temporary placeholder if actual announcement copy has not been supplied.

If an announcement link is included, make its destination configurable. Do not invent a destination URL.

## 5. Responsive Behaviour

- Desktop: Keep the message and optional link neatly aligned in one horizontal row.
- Mobile: Allow the message to wrap gracefully or use a compact layout.
- Prevent horizontal overflow.
- Maintain comfortable text size and spacing on small screens.

## 6. Technical Requirements

- Use PHP view syntax compatible with the existing CodeIgniter 4 project.
- Use Tailwind CSS utility classes wherever practical.
- Put all section-specific custom CSS inside this file's own `<style>` block.
- Scope custom CSS to this section using a unique class or ID.
- Do not create a separate CSS file.
- Do not add unnecessary JavaScript. If none is required, do not include a `<script>` block.
- Escape dynamic PHP output appropriately.
- Ensure the section works when included directly by `home.php`.

## 7. Quality Checks

Before completing:

1. Check desktop and mobile layouts.
2. Confirm the bar appears above the navigation.
3. Confirm text remains readable against the background.
4. Confirm there is no horizontal overflow.
5. Confirm styles do not unintentionally affect other sections.
6. Confirm no other project files were modified.

## 8. Final Report

Briefly report:
- File created or updated.
- Design and responsive behaviour implemented.
- Any temporary placeholder content used.
- Confirmation that no unrelated files were modified.

**Important:** Build only the Announcement Bar section. Do not proceed to the Navigation section until separately instructed.