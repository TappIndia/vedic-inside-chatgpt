# Vedic Insight â€“ Multilingual Requirements

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the multilingual requirements for the Vedic Insight website.

The platform will initially support:

1. Hindi
2. English

The architecture must allow additional languages in the future without requiring major structural changes.

Planned future languages may include Marathi, Kannada and other Indian languages.

## 2. Language Strategy

### 2.1 Initial Languages

| Language | Language Code | Initial Status |
|---|---|---|
| English | en | Active |
| Hindi | hi | Active |
| Marathi | mr | Future |
| Kannada | kn | Future |

English and Hindi must be supported from the initial launch.

Future languages must be addable through a structured language configuration system.

### 2.2 Default Language

- English will be the initial default language unless changed by Admin.
- Admin should be able to configure the default website language.
- The default language must be used when no valid language preference is available.

## 3. Language Switching

The website must provide a clearly visible language selector.

Requirements:

- Users can switch between available languages.
- The selector should be accessible from the website navigation.
- The selected language should apply consistently across the website.
- Switching languages should preserve the current page where a translation exists.
- If a translation is unavailable, the system should use the configured fallback language.
- The language selector must work on desktop, tablet and mobile.

## 4. Translation Requirements

All user-facing website content should support translation.

This includes:

- Navigation labels.
- Announcement Bar.
- Hero Slider.
- About section.
- Service titles and descriptions.
- Service categories.
- Pricing information and labels.
- Why Choose Us section.
- How It Works section.
- Testimonials.
- FAQs.
- CTA text.
- Footer content.
- Forms and validation messages.
- Login and registration pages.
- Customer Dashboard.
- Astrologer Dashboard.
- Admin interface where multilingual support is enabled.
- Order and payment messages.
- Email and notification templates.

System-generated identifiers, database keys and internal technical values should not be translated.

## 5. Dynamic Content Translation

Dynamic content must support language-specific values.

Examples:

- Service name.
- Short description.
- Full description.
- Category name.
- Badge text.
- CTA text.
- Pricing labels.
- FAQ questions and answers.
- Homepage content.

The database architecture should support language-specific content without duplicating unrelated service or business records.

Recommended conceptual structure:

```text
services
   |
   |-- service_translations
          |
          |-- language_code
          |-- translated_name
          |-- translated_description
```

Final table names and relationships must follow the approved database architecture.

## 6. Translation Management

Admin should be able to:

- View available website languages.
- Activate or deactivate supported languages.
- Configure the default language.
- Add translations for supported content.
- Edit existing translations.
- Review missing translations.
- Identify untranslated content.
- Publish or unpublish translated content where applicable.

A language should not become publicly available until its required content is ready.

## 7. Translation Fallback Rules

The system must use a consistent fallback strategy.

Recommended priority:

1. Requested language translation.
2. Configured default language translation.
3. Clearly defined fallback text where necessary.

The system must not display empty labels or broken layouts when a translation is missing.

Missing translations should be identifiable in the Admin Panel.

## 8. Language Preference

The platform should remember the user's selected language.

Recommended preference priority:

1. Explicit language selection during the current session.
2. Saved authenticated user preference.
3. Previously stored visitor preference, where permitted.
4. Configured default language.

Language preference must not override an explicit language selection made by the user.

## 9. URL and SEO Requirements

The website should use a search-engine-friendly multilingual URL structure.

Recommended structure:

```text
/en/
/hi/

/en/services/
/hi/services/

/en/about/
/hi/about/
```

Requirements:

- Each language should have a distinct URL.
- Language codes should be consistent.
- Translated pages should have appropriate page titles and meta descriptions.
- Canonical URLs must be configured correctly.
- Appropriate hreflang annotations should connect translated versions.
- Language-specific XML sitemap entries should be supported.
- Translated URLs should use appropriate slugs where practical.
- Changing language should lead to the corresponding translated page when available.

The final URL and routing implementation must follow the approved website architecture.

## 10. Typography and Font Requirements

The website must support Hindi and English typography.

Requirements:

- Hindi text must render correctly using Devanagari-compatible fonts.
- English text must use the approved English typography.
- Font fallbacks must be configured.
- Text must remain readable at all responsive breakpoints.
- Line height and spacing must accommodate Devanagari characters.
- Hindi text must not be clipped or overlap icons and buttons.

The approved typography guidelines should remain the design reference.

## 11. Layout and Responsive Requirements

Different languages may produce different text lengths.

The interface must accommodate:

- Longer navigation labels.
- Longer service titles.
- Multi-line buttons.
- Different paragraph lengths.
- Hindi and English line wrapping.
- Responsive content height changes.

The layout must not depend on fixed text widths that cause clipping.

## 12. Forms and Validation Messages

Forms must support the selected language.

This includes:

- Field labels.
- Placeholders.
- Required-field messages.
- Validation errors.
- Success messages.
- Submission messages.
- Payment status messages.
- Account-related notifications.

Submitted customer information must retain its original content.

Language selection must not automatically translate user-submitted personal information.

## 13. Astrology-Specific Language Requirements

Astrology-related content must be translated carefully.

Requirements:

- Use consistent Hindi and English terminology.
- Preserve the intended meaning of astrological terms.
- Maintain consistency in service descriptions.
- Avoid inaccurate automatic translations of specialized terms.
- Use human-reviewed translations for important service and guidance content.

Names, dates, birth times and numerical values must remain accurate across languages.

## 14. Email and Notification Requirements

The notification system should support language-specific templates.

Examples:

- Registration confirmation.
- Order confirmation.
- Payment confirmation.
- Payment failure.
- Order status updates.
- Astrologer assignment notifications where applicable.
- Service completion notifications.
- Password reset messages.

Where a user's language preference is available, notifications should use that language.

## 15. Technical Requirements

The multilingual system should be compatible with:

- CodeIgniter 4.
- PHP 8.2+.
- MySQL 8+.
- Tailwind CSS v4 CLI.
- Vanilla JavaScript.

Technical requirements:

- Use CodeIgniter localization facilities where appropriate.
- Store language files in a structured directory.
- Use consistent translation keys.
- Avoid hardcoding user-facing text throughout application views.
- Use UTF-8 encoding.
- Use `utf8mb4` for MySQL database and table character sets.
- Ensure proper handling of Hindi and other Unicode text.
- Keep translation logic separate from business logic.
- Support adding new languages through configuration and translation resources.

## 16. Accessibility Requirements

- Language selector must be keyboard accessible.
- Language controls must have meaningful labels.
- The active language should be identifiable.
- Screen readers should receive the correct page language.
- Text contrast and readability must remain consistent across languages.
- Language changes should not cause confusing focus or navigation behavior.

## 17. Future Language Expansion

The architecture must allow additional Indian and international languages.

Potential future languages:

- Marathi.
- Kannada.
- Tamil.
- Telugu.
- Bengali.
- Gujarati.
- Malayalam.
- Punjabi.

Adding a language should primarily require:

- Language configuration.
- Translation resources.
- Translated dynamic content.
- Font support where necessary.
- SEO metadata.
- Translation testing.

Major changes to the core application should not be necessary.

## 18. Acceptance Criteria

The multilingual system will be accepted when:

- English and Hindi are available at launch.
- Users can switch between supported languages.
- Language preference is retained according to the defined rules.
- Static and dynamic content support translations.
- Missing translations follow the fallback strategy.
- Hindi text renders correctly.
- Forms and validation messages support both languages.
- Translated pages have appropriate SEO metadata.
- Responsive layouts work with both languages.
- New languages can be added without major architectural changes.

## 19. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/02_Requirements/Project-Requirements.md`
- `docs/02_Requirements/Functional-Requirements.md`
- `docs/02_Requirements/Non-Functional-Requirements.md`
- `docs/02_Requirements/User-Roles-and-Permissions.md`
- `docs/02_Requirements/Security-Requirements.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/04_Design/Typography.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia