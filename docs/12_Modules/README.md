# Vedic Insight – Homepage Modules Documentation

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Module Documentation Index  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This folder contains section-wise documentation for the Vedic Insight website.

Each homepage section has its own directory so that its design, functionality, implementation details, and integration requirements can be documented independently.

## 2. Homepage Section Order

The homepage contains the following 13 sections in the approved order:

| Order | Section | Folder |
|---:|---|---|
| 1 | Announcement Bar | `Announcement-Bar/` |
| 2 | Navigation | `Navigation/` |
| 3 | Hero Slider | `Hero-Slider/` |
| 4 | Trust Indicators | `Trust-Indicators/` |
| 5 | About VedicInsight | `About/` |
| 6 | Astrology Services | `Services/` |
| 7 | Pricing Plans | `Pricing/` |
| 8 | Why Choose VedicInsight | `Why-Choose-Us/` |
| 9 | How It Works | `How-It-Works/` |
| 10 | Client Testimonials | `Testimonials/` |
| 11 | FAQ | `FAQ/` |
| 12 | Final Call to Action | `Final-CTA/` |
| 13 | Footer | `Footer/` |

## 3. Module Folder Structure

```text
docs/
└── 12_Modules/
    ├── README.md
    ├── Announcement-Bar/
    ├── Navigation/
    ├── Hero-Slider/
    ├── Trust-Indicators/
    ├── About/
    ├── Services/
    ├── Pricing/
    ├── Why-Choose-Us/
    ├── How-It-Works/
    ├── Testimonials/
    ├── FAQ/
    ├── Final-CTA/
    └── Footer/
```

## 4. Module Documentation Standards

Each module's documentation should cover relevant topics such as:

1. Module purpose.
2. Design and mockup references.
3. Content requirements.
4. Layout and responsive behavior.
5. Interactive functionality.
6. CSS and JavaScript requirements.
7. Asset requirements.
8. Accessibility.
9. Integration with the homepage.
10. Testing checklist.

Only create documents that provide useful module-specific information. Do not create empty files simply to fill the directory.

## 5. Development Architecture Rules

- Each homepage section must remain independently identifiable.
- Follow the approved CodeIgniter 4 view architecture.
- Section-specific CSS and JavaScript must remain inside the corresponding PHP section view when required by the project architecture.
- Shared functionality belongs in the designated global files.
- Do not create separate CSS or JavaScript files for individual sections without approval.
- Use the centralized theme system based on CSS variables and the root `data-theme` attribute.
- Follow the approved responsive design guidelines.
- Preserve the original mockup images.

## 6. Service Section Special Requirement

The Services module must support the configurable service card system.

The initial launch includes nine active services. Other catalog entries should remain inactive until approved.

Cards must support configurable content, styling, visibility, ordering, responsive layout, and predefined animation options.

Refer to:

- `docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`
- `docs/04_Design/Service-Card-Design-Guidelines.md`

## 7. Mockup References

Original mockup images are maintained in:

`docs/04_Design/mockup/`

Module documentation should reference the relevant original mockup rather than creating an unapproved replacement.

## 8. Related Documentation

- `docs/Documentation-Master-Plan.md`
- `docs/03_Architecture/Homepage-Layout-and-Section-Order.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/04_Design/Design-Guidelines.md`
- `docs/11_Development/Coding-Standards.md`

---

**End of Document**