# Vedic Insight – Project Details

**Project Name:** Vedic Insight  
**Brand Name:** VedicInsight  
**Project Owner:** TappIndia  
**Document Version:** 2.0  
**Status:** Active Project  
**Last Updated:** 2026-12-05

---

## 1. Project Overview

Vedic Insight is an online astrology services platform being developed under the TappIndia organization.

The platform will provide customers with access to Vedic astrology, Kundli analysis, horoscope predictions, career and business guidance, relationship guidance and selected traditional spiritual protection services.

The website will offer a professional, responsive and multilingual experience through which customers can explore services, submit requests, make online payments and receive personalized guidance.

**Tagline:** Discover • Understand • Transform

**Project Purpose:** To build a modern digital platform for providing online astrology services.

## 2. Project Identity

| Item | Details |
|---|---|
| Project Name | Vedic Insight |
| Brand Name | VedicInsight |
| Owner | TappIndia |
| GitHub Organization / Username | TappIndia |
| GitHub Repository | https://github.com/TappIndia/vedic-inside-chatgpt |
| Project Root Folder | Vedic-Insight-chatgpt |
| Website Domain | Not finalized |
| Local Development URL | http://localhost/project/vedic-insight-chatgpt/public/ |
| Business Type | Online Astrology Services |
| Tagline | Discover • Understand • Transform |

## 3. Project Objectives

### 3.1 Primary Objectives

- Develop a professional astrology services website.
- Provide a clear catalog of astrology services.
- Launch with nine approved active services.
- Support Hindi and English initially.
- Provide responsive desktop, tablet and mobile layouts.
- Enable online service requests and order management.
- Integrate an online payment gateway.
- Provide Admin, Astrologer and Customer roles.
- Support dynamic service and pricing management.
- Maintain customer privacy and data security.

### 3.2 Long-Term Objectives

- Expand the service catalog.
- Introduce online astrologer consultations.
- Support additional Indian languages.
- Improve customer account functionality.
- Introduce additional payment options.
- Expand to international customers where feasible.
- Build a scalable and maintainable application.

## 4. Project Scope

### 4.1 Initial Website Scope

The initial website will include:

- Homepage.
- Astrology services listing.
- Individual service details.
- Pricing information.
- Customer registration and login.
- Customer profile.
- Service request forms.
- Order management.
- Online payment integration.
- Basic customer notifications.
- Admin Panel foundation.
- Astrologer functionality as defined in approved requirements.
- Hindi and English language support.

The exact page and route inventory is maintained in:

`docs/03_Architecture/Website-Pages-and-Routes.md`

### 4.2 Initial Active Services

Exactly nine services are approved for the initial launch.

| No. | Service Name | Initial Status |
|---:|---|---|
| 1 | Birth Chart Analysis | Active |
| 2 | Kundli Matching | Active |
| 3 | Career & Business Guidance | Active |
| 4 | Marriage & Relationship Guidance | Active |
| 5 | Financial Astrology | Active |
| 6 | Horoscope & Predictions | Active |
| 7 | Partner Secret Insights | Active |
| 8 | Rival & Opposition Insights | Active |
| 9 | Shatru Shanti & Raksha Guidance | Active |

All other catalog services must remain inactive or hidden until separately approved.

### 4.3 Future Services

Potential future services include:

- Online Astrology Consultation.
- Kundli Generation.
- Numerology.
- Tantra-related Protection Services.
- Online Astrologer Booking.
- Puja / Remedies Booking.

These are future possibilities and are not part of the initial nine-service launch.

## 5. Target Audience

The primary target audience is people in India interested in astrology and traditional spiritual guidance.

Potential customer groups include:

- Personal astrology seekers.
- Marriage and relationship guidance seekers.
- Career and business guidance seekers.
- Financial astrology seekers.
- Horoscope and prediction seekers.
- Spiritual protection guidance seekers.
- People dealing with competition or difficult situations.

The platform should serve both beginners and experienced astrology users.

Detailed audience information is maintained in:

`docs/01_Business/Target-Audience.md`

## 6. Business Model

VedicInsight will initially operate as an online service-based business.

The primary revenue model will be individual service purchases.

Potential future revenue sources include:

- Premium service packages.
- Online consultations.
- Astrologer bookings.
- Service bundles.
- Membership programs.
- Approved digital products.

Final pricing, commission structures and compensation arrangements remain subject to approval.

Related documents:

- `docs/01_Business/Business-Overview.md`
- `docs/01_Business/Pricing-Strategy.md`
- `docs/01_Business/Revenue-Model.md`

## 7. User Roles

The platform will initially support three main roles.

### 7.1 Admin

Responsible for overall website and business management.

Potential capabilities:

- Manage website settings.
- Manage services and categories.
- Manage service card designs.
- Manage pricing.
- Manage customers.
- Manage astrologers.
- Manage orders.
- Monitor payments.
- Manage website content.
- Manage themes and languages.
- View reports.

### 7.2 Astrologer

Responsible for assigned service requests.

Potential capabilities:

- View assigned orders.
- Review authorized customer information.
- Process assigned services.
- Prepare reports and guidance.
- Update service progress.
- Mark work as completed.

### 7.3 Customer

Uses the website to purchase and receive services.

Potential capabilities:

- Register and log in.
- Browse services.
- Submit service requests.
- Provide required details.
- Make payments.
- Track orders.
- Receive completed services.
- Manage profile information.

Detailed access permissions will be maintained in:

`docs/02_Requirements/User-Roles-and-Permissions.md`

## 8. Technology Stack

The approved development stack is:

| Component | Technology |
|---|---|
| Backend Framework | CodeIgniter 4 |
| Backend Language | PHP 8.2+ |
| Database | MySQL 8+ |
| Frontend CSS | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local Development | WAMP |
| Documentation | Markdown |
| Version Control | Git |
| Repository Hosting | GitHub |

Actual installed software versions must be verified during environment setup.

## 9. Development Environment

**Project Root Folder:**

`Vedic-Insight-chatgpt`

**Local Development URL:**

`http://localhost/project/vedic-insight-chatgpt/public/`

Development will use the WAMP local server environment.

The project must follow the approved CodeIgniter 4 application structure and Tailwind CSS v4 CLI build process.

Setup instructions are maintained in:

`docs/06_Setup/`

## 10. Frontend Architecture

The website frontend will use:

- CodeIgniter 4 PHP views.
- Tailwind CSS v4 CLI.
- Vanilla JavaScript.
- Reusable layouts and components.
- Responsive design.
- Centralized theme configuration.

### Important Frontend Rules

- Global settings must remain in their designated global locations.
- Page-specific code must remain associated with its page.
- Section-specific CSS and JavaScript should remain inside the corresponding section view.
- Do not create separate CSS or JavaScript files for individual homepage sections.
- Reusable global functionality belongs in the designated global files.
- Follow Prompt 01 and Prompt 02 as the primary frontend and architecture references.

## 11. Centralized Theme System

The website must support centralized theme switching.

The theme architecture will use:

- CSS custom properties (CSS variables).
- A root `data-theme` attribute.
- Centralized theme definitions.
- An Admin Panel appearance setting.
- Consistent theme application across website sections.

The active theme should be changeable centrally without editing every individual section.

The implementation must follow the approved Tailwind CSS v4 architecture.

Detailed design decisions are maintained in:

`docs/04_Design/Color-Palette.md`

## 12. Brand Identity and Design Direction

The approved visual direction is traditional, premium and modern.

### Primary Brand Colors

| Color | Hex Code |
|---|---|
| Midnight Navy | `#0B1220` |
| Royal Blue | `#14233B` |
| Antique Gold | `#C5A15B` |
| Champagne Gold | `#E5CC91` |
| Warm Ivory | `#F7F3EA` |
| Muted Beige | `#B9B2A5` |

### Typography

| Usage | Font |
|---|---|
| Headings | Cormorant Garamond |
| Body Text | Inter |

The existing brand assets and mockups are maintained in:

`docs/04_Design/mockup/`

Existing logo artwork must be preserved. Do not assume that the supplied logo PNG files have transparent backgrounds.

## 13. Homepage Structure

The approved homepage contains 13 sections in this exact order:

1. Announcement Bar
2. Navigation
3. Hero Slider
4. Trust Indicators
5. About VedicInsight
6. Services
7. Pricing
8. Why Choose VedicInsight
9. How It Works
10. Client Testimonials
11. FAQ
12. Final CTA
13. Footer

The Services section will initially display the nine approved active services.

Detailed layout information is maintained in:

`docs/03_Architecture/Homepage-Layout-and-Section-Order.md`

## 14. Service Catalog and Configurable Cards

The service catalog must be dynamically configurable.

The system should support:

- Service activation and deactivation.
- Categories.
- Service descriptions.
- Images and icons.
- Badges.
- CTA labels and links.
- Display order.
- Featured services.
- Global card design defaults.
- Individual card design overrides.
- Responsive settings.
- Approved animation options.
- Preview before publishing.

Arbitrary HTML or JavaScript execution must not be allowed through service card settings.

Detailed requirements are maintained in:

`docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`

## 15. Language Support

### Initial Languages

- Hindi.
- English.

### Future Languages

- Marathi.
- Kannada.
- Other approved Indian languages.

The language architecture should allow future languages to be added without rebuilding the application.

Language-specific content and interface labels should be managed through an appropriate translation system.

## 16. Payment Integration

Online payment capability is required.

The payment architecture should support:

- Secure online payments.
- Order-to-payment association.
- Payment status tracking.
- Transaction references.
- Failed payment handling.
- Refund tracking.
- Payment reconciliation.

The payment gateway provider is not finalized.

The platform must not store raw card credentials.

## 17. Security and Privacy

Security is a core project requirement.

The application must support:

- Secure authentication.
- Role-based access control.
- Server-side validation.
- CSRF protection.
- Secure session management.
- Database security.
- Protection of customer birth details.
- Restricted access to customer records.
- Secure payment integration.
- Audit logs for important administrative actions.
- Regular backups.

Detailed requirements are maintained in:

`docs/02_Requirements/Security-Requirements.md`

## 18. Documentation and Project Management

The project documentation is maintained inside the `docs/` directory.

Documentation is organized into 15 numbered folders.

The project uses:

- Markdown documentation.
- Original approved prompts.
- Mockup references.
- Technical architecture documents.
- Business and requirements documents.
- Development and setup guides.
- Decision records.
- Progress tracking.

The documentation workflow requires files to be reviewed and updated individually.

The master documentation index is:

`docs/Documentation-Master-Plan.md`

## 19. Development Rules

1. Follow the approved project documentation.
2. Follow Prompt 01 for global frontend rules.
3. Follow Prompt 02 for architecture and layouts.
4. Follow the relevant section prompt for individual homepage sections.
5. Keep section-specific CSS and JavaScript inside the corresponding section view.
6. Keep global configuration in designated global locations.
7. Do not modify original prompts without approval.
8. Do not modify original mockup images.
9. Avoid unnecessary dependencies.
10. Follow responsive design requirements.
11. Protect customer data.
12. Test changes before marking work complete.
13. Record important approved decisions in the decision log.

## 20. Project Repository

**GitHub Organization:** TappIndia

**Repository:**

`https://github.com/TappIndia/vedic-inside-chatgpt`

Git should be used for source control and tracking approved development changes.

The repository URL is recorded as supplied and should be verified before production deployment.

## 21. Pending Decisions

The following project details remain open:

- Final website domain.
- Final service pricing.
- Payment gateway provider.
- Final database configuration.
- Hosting provider and production environment.
- Refund and cancellation policy.
- Astrologer onboarding and compensation model.
- Service delivery timelines.
- Final operational and legal policies.
- International expansion requirements.

These decisions must be recorded in the project decision log when approved.

## 22. Related Documentation

- `docs/README.md`
- `docs/Documentation-Master-Plan.md`
- `docs/01_Business/Business-Overview.md`
- `docs/01_Business/Target-Audience.md`
- `docs/01_Business/Services.md`
- `docs/01_Business/Pricing-Strategy.md`
- `docs/01_Business/Revenue-Model.md`
- `docs/02_Requirements/Project-Requirements.md`
- `docs/02_Requirements/Functional-Requirements.md`
- `docs/02_Requirements/Non-Functional-Requirements.md`
- `docs/02_Requirements/User-Roles-and-Permissions.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/04_Design/Design-Guidelines.md`
- `docs/05_Prompts/`

---

**Document Status:** Active Project Details  
**Version:** 2.0  
**Owner:** TappIndia