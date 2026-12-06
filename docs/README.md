# Vedic Insight – Project Documentation

**Project Name:** Vedic Insight  
**Brand Name:** VedicInsight  
**Tagline:** Discover • Understand • Transform  
**Project Owner:** TappIndia  
**GitHub:** https://github.com/TappIndia/vedic-inside-chatgpt  
**Local Development URL:** http://localhost/project/vedic-insight-chatgpt/public/  
**Website Domain:** Not decided  
**Documentation Version:** 2.0

---

# 1. Project Overview

Vedic Insight is a premium Vedic Astrology Consultation platform designed to provide astrology-related services and personalized guidance.

The website will combine traditional Vedic astrology concepts with a modern, elegant and professional digital experience.

**Brand Positioning:** Premium Vedic Astrology Consultation.

The website should communicate:

- Ancient Vedic wisdom.
- Trust and professionalism.
- Premium personal guidance.
- Spiritual elegance.
- Modern technology combined with traditional astrology.

# 2. Project Identity

| Property | Details |
|---|---|
| Project Name | Vedic Insight |
| Brand Name | VedicInsight |
| Project Owner | TappIndia |
| GitHub Organization | TappIndia |
| Repository | vedic-inside-chatgpt |
| Primary Purpose | Astrology Services |
| Tagline | Discover • Understand • Transform |
| Primary Languages | Hindi and English |
| Future Languages | Marathi, Kannada and others |
| User Roles | Admin, Astrologer, Customer |
| Website Domain | Pending |

# 3. Technology Stack

The project uses the following technology direction:

| Technology | Version / Details |
|---|---|
| Backend Framework | CodeIgniter 4 |
| PHP | 8.2+ |
| Database | MySQL 8+ |
| Frontend | HTML5 |
| CSS Framework | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local Server | WAMP |
| Version Control | Git / GitHub |

Use the existing project installation and configuration. Do not unnecessarily recreate or replace the application foundation.

# 4. Brand Design System

## 4.1 Visual Direction

**Premium Vedic Modern**

The website design must follow the supplied VedicInsight Astrology Website Mockup.

Visual characteristics:

- Deep midnight-blue backgrounds.
- Rich royal-blue surfaces.
- Antique and champagne-gold details.
- Elegant gold headings.
- Refined borders and separators.
- Celestial and cosmic imagery.
- Vedic mandalas, yantras and zodiac motifs.
- Tasteful gradients and illuminated details.
- Balanced light and dark surfaces.

Avoid generic business templates, excessive glow, neon colors, clutter and unnecessary animations.

## 4.2 Approved Color Palette

| Color | Hex Code |
|---|---|
| Midnight Navy | #0B1220 |
| Royal Blue | #14233B |
| Antique Gold | #C5A15B |
| Champagne Gold | #E5CC91 |
| Warm Ivory | #F7F3EA |
| Muted Beige | #B9B2A5 |

## 4.3 Typography

| Usage | Font |
|---|---|
| Headings | Cormorant Garamond |
| Body Text | Inter |

Use the fonts already configured in the project. Avoid duplicate font loading.

# 5. Initial Active Services

The initial launch will contain exactly these nine active services:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Partner Secret Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

Additional services will remain in the master catalog and can be activated later.

Service content and card appearance must be dynamically configurable through the planned management system.

# 6. User Roles

The platform is planned to support:

- **Admin:** Website, users, services and platform management.
- **Astrologer:** Astrology service and consultation management.
- **Customer:** Service discovery, consultation and account management.

Detailed permissions will be defined in the Requirements documentation.

# 7. Payment and Language Support

- Online payment gateway integration is required.
- Hindi and English are the initial supported languages.
- Additional Indian languages may be introduced in future phases.

Payment provider and detailed payment workflow remain to be finalized.

# 8. Homepage Architecture

The homepage must contain these 13 independent sections in the approved order:

1. Announcement Bar
2. Navigation
3. Hero Slider
4. Trust Indicators
5. About VedicInsight
6. Services
7. Pricing
8. Why Choose VedicInsight
9. How It Works
10. Testimonials
11. FAQ
12. Final CTA
13. Footer

Every section must have its own PHP view file.

The homepage view is responsible for assembling these sections in the approved order.

# 9. Development Architecture

The project follows the existing CodeIgniter 4 application architecture.

Important locations:

| Purpose | Location |
|---|---|
| Website Views | `app/Views/website/` |
| Main Layout | `app/Views/website/layouts/main.php` |
| Homepage | `app/Views/website/pages/home.php` |
| Homepage Sections | `app/Views/website/sections/` |
| Website CSS Source | `resources/css/website.css` |
| Theme CSS | `resources/css/theme.css` |
| Website JavaScript | `resources/js/website/` |
| Compiled Assets | `public/assets/website/` |

### Section Development Rules

- Every homepage section is independent.
- Section-specific custom CSS stays inside its own PHP view.
- Small section-specific JavaScript stays inside its own PHP view when required.
- Global styles and genuinely shared functionality remain in their designated global files.
- Do not modify unrelated sections while developing an individual section.
- Use existing project conventions and preserve existing functionality.

# 10. Documentation Directory Structure

```text
docs/
│
├── README.md
├── Documentation-Master-Plan.md
│
├── 01_Business/
├── 02_Requirements/
├── 03_Architecture/
├── 04_Design/
├── 05_Prompts/
├── 06_Setup/
├── 07_Project-Management/
├── 08_Decisions/
├── 09_Questions-Answers/
├── 10_Progress/
├── 11_Development/
├── 12_Modules/
├── 13_Deployment/
├── 14_Reports/
└── 15_Archives/
```

The detailed documentation file list is maintained in `Documentation-Master-Plan.md`.

# 11. Original Mockup References

Original mockup images are maintained in:

`docs/04_Design/mockup/`

These include:

- Complete Website Mockup.
- Announcement Bar.
- Header Navigation.
- Hero Slider.
- Trust Indicators.
- About VedicInsight.
- Astrology Services.
- Pricing Plans.
- Why Choose VedicInsight.
- How It Works.
- Client Testimonials.
- FAQ.
- Final Call to Action.
- Footer.
- Brand Logos.
- Zodiac Icon Sprite Sheet.

The original mockup files should be preserved unchanged.

The mockups are visual references, not authoritative sources for business facts, prices, statistics or testimonials.

# 12. Master Development Prompts

All 15 original development prompts are maintained in:

`docs/05_Prompts/`

| Prompt | Section / Purpose |
|---|---|
| 01 | Global Frontend Design & Development Rules |
| 02 | Complete Website Architecture & Layout |
| 03 | Announcement Bar |
| 04 | Navigation |
| 05 | Hero Slider |
| 06 | Trust Indicators |
| 07 | About VedicInsight |
| 08 | Services |
| 09 | Pricing |
| 10 | Why Choose VedicInsight |
| 11 | How It Works |
| 12 | Testimonials |
| 13 | FAQ |
| 14 | Final CTA |
| 15 | Footer Section |

Preserve original prompts. Record any approved changes as revisions rather than silently replacing the original source.

# 13. Documentation Management Rules

1. Keep documentation in Markdown format wherever practical.
2. Avoid unnecessary duplication of information.
3. Separate business requirements, technical architecture and visual design.
4. Treat Prompt 01 as the global frontend authority.
5. Treat Prompt 02 as the website architecture authority.
6. Treat Prompts 03–15 as individual section instructions.
7. Use approved project decisions when resolving conflicts.
8. Keep proposed decisions separate from approved decisions.
9. Preserve original mockups and prompts.
10. Move obsolete documents to Archives instead of deleting them.
11. Update documentation whenever approved requirements or architecture change.
12. Maintain one dedicated development chat for each individual section.

# 14. Development Workflow

The planned workflow is:

1. Finalize project documentation.
2. Confirm global requirements and architecture.
3. Establish the global website layout.
4. Develop individual homepage sections using their dedicated prompts.
5. Test each section independently.
6. Integrate sections into the homepage.
7. Test responsive behavior and cross-section compatibility.
8. Implement future dynamic and administrative features.
9. Prepare deployment and maintenance documentation.

# 15. Pending Decisions

The following details require confirmation:

- Production domain.
- Hosting provider and hosting plan.
- Payment gateway provider.
- Final database connection and environment configuration.
- Detailed user-role permissions.
- Production deployment configuration.

Do not assume these decisions are finalized until explicitly approved.

# 16. Project Status

**Current Phase:** Documentation Review and Planning

**Current Focus:**

- Reviewing original mockups.
- Reviewing all 15 development prompts.
- Finalizing documentation structure.
- Reconciling existing documents with approved project requirements.
- Preparing architecture and design documentation before implementation.

---

**Project:** Vedic Insight  
**Brand:** VedicInsight  
**Owner:** TappIndia  
**Document:** README.md  
**Version:** 2.0