# Vedic Insight – Announcement Bar Module

**Project:** Vedic Insight  
**Module:** Announcement Bar  
**Document Version:** 1.0  
**Status:** Module Specification  
**Last Updated:** 06 December 2026

---

## 1. Purpose

The Announcement Bar is the first section of the Vedic Insight homepage.

It displays important announcements, promotional messages, service updates, or temporary notices at the top of the website.

## 2. Position

**Homepage order:** Section 1 of 13

**Location:** Above the main navigation.

## 3. Design Reference

Refer to:

- `docs/04_Design/mockup/01-announcement-bar.png`
- `docs/04_Design/mockup/VedicInsight Astrology Website Mockup.png`

Follow the original mockup and approved brand guidelines.

## 4. Content Requirements

The announcement bar may display:

- Important website announcements.
- Promotional messages.
- Limited-time offers.
- Service availability updates.
- Important customer notices.

The message should be concise and easy to understand.

## 5. Functional Requirements

The module should support:

- Configurable announcement text.
- Optional clickable announcement link.
- Optional CTA text.
- Active and inactive status.
- Display ordering if multiple announcements are supported.
- Optional start and end dates.
- Optional dismiss button.
- Responsive content display.

All announcement content should be manageable through the approved website settings or admin configuration.

## 6. Design Requirements

- Follow the VedicInsight brand identity.
- Use the approved navy, gold, and ivory color system.
- Maintain clear text contrast.
- Keep the bar visually compact.
- Use consistent spacing and typography.
- Ensure that the announcement does not interfere with navigation.

## 7. Responsive Requirements

- Desktop: Display the message and optional link in a single horizontal layout where space permits.
- Tablet: Maintain readable spacing and prevent content overflow.
- Mobile: Allow text wrapping or a compact layout.
- Ensure dismiss controls remain easy to tap.
- Avoid horizontal scrolling.

## 8. Accessibility

- Use readable text sizes.
- Maintain sufficient contrast.
- Make links and dismiss controls keyboard accessible.
- Provide an accessible label for the dismiss button.
- Do not use animation that distracts from the announcement.

## 9. Technical Implementation

The section should be implemented as a dedicated CodeIgniter 4 PHP view.

Suggested view location:

`app/Views/website/sections/announcement-bar.php`

Section-specific CSS and JavaScript should remain inside this section view when required by the approved architecture.

Use global theme variables for colors and typography.

Do not create separate section CSS or JavaScript files without approval.

## 10. Testing Checklist

- [ ] Announcement displays above navigation.
- [ ] Announcement text is configurable.
- [ ] Optional link works correctly.
- [ ] Active and inactive states work.
- [ ] Optional date-based visibility works.
- [ ] Dismiss functionality works if enabled.
- [ ] Mobile layout does not overflow.
- [ ] Keyboard accessibility is supported.
- [ ] Theme switching updates the announcement appearance.
- [ ] No console or server errors occur.

## 11. Related Documents

- `docs/12_Modules/README.md`
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/03_Architecture/View-File-Architecture.md`

---

**End of Document**