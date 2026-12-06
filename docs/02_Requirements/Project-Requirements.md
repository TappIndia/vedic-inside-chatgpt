# Vedic Insight – Project Requirements

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 2.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the overall requirements for the Vedic Insight website and its supporting application.

It serves as a common reference for business, functional, technical, design, security and operational requirements.

All implementation work must follow approved project decisions and the documentation priority defined in `Documentation-Master-Plan.md`.

## 2. Project Overview

Vedic Insight is an online astrology services platform operated under TappIndia.

The platform will allow customers to explore astrology services, submit service requests, make online payments and receive personalized astrology-related guidance.

**Tagline:** Discover • Understand • Transform

**Primary objective:** Build a professional, secure, responsive and configurable astrology services website.

## 3. Project Scope

### 3.1 Included in Initial Scope

- Public-facing website.
- Homepage with 13 approved sections.
- Astrology services catalog.
- Individual service information.
- Pricing display.
- Customer registration and login.
- Customer profile management.
- Service request submission.
- Order management.
- Online payment integration.
- Admin Panel foundation.
- Astrologer role and assigned-work functionality.
- Hindi and English language support.
- Responsive layouts.
- Configurable service cards.
- Centralized website theme system.
- Basic notifications and order status updates.

### 3.2 Future Scope

The following features may be introduced in later phases:

- Additional Indian languages.
- Online astrologer consultations.
- Astrologer booking and scheduling.
- Kundli generation tools.
- Numerology services.
- Puja and remedies booking.
- Additional Tantra-related protection services.
- Membership and subscription plans.
- Advanced analytics and reporting.
- International customer support.

Future features must not be treated as active initial-launch requirements without approval.

## 4. Business Requirements

| ID | Requirement | Priority |
|---|---|---|
| BR-01 | Provide online astrology services | Must Have |
| BR-02 | Launch with nine approved active services | Must Have |
| BR-03 | Allow customers to submit service requests | Must Have |
| BR-04 | Support online payments | Must Have |
| BR-05 | Provide Admin, Astrologer and Customer roles | Must Have |
| BR-06 | Support Hindi and English initially | Must Have |
| BR-07 | Allow services to be configured dynamically | Must Have |
| BR-08 | Allow future service catalog expansion | Should Have |
| BR-09 | Support future language expansion | Should Have |
| BR-10 | Support future consultation and booking features | Future |

## 5. Functional Requirements

### 5.1 Public Website

- FR-01: Visitors must be able to access the homepage.
- FR-02: Visitors must be able to browse available services.
- FR-03: Visitors must be able to view service details.
- FR-04: Visitors must be able to view available pricing.
- FR-05: Visitors must be able to navigate between website pages.
- FR-06: Visitors must be able to switch supported languages.
- FR-07: Visitors must be able to use the website on desktop, tablet and mobile devices.

### 5.2 Customer Account

- FR-08: Customers must be able to register.
- FR-09: Customers must be able to log in and log out.
- FR-10: Customers must be able to manage permitted profile information.
- FR-11: Customers must be able to view their service requests.
- FR-12: Customers must be able to view order status.
- FR-13: Customers must be able to access completed service results.
- FR-14: Customers must only access their own authorized information.

### 5.3 Service Request Management

- FR-15: Customers must be able to submit service requests.
- FR-16: Each service must support its required input fields.
- FR-17: The system must validate submitted information.
- FR-18: Each request must receive a unique order or request reference.
- FR-19: Admin must be able to view and manage requests.
- FR-20: Admin must be able to assign eligible requests to astrologers.
- FR-21: Astrologers must be able to access their assigned requests.
- FR-22: Authorized users must be able to update request status.
- FR-23: Customers must be able to see relevant status updates.

### 5.4 Payment Management

- FR-24: The system must support online payment integration.
- FR-25: Payment records must be associated with the relevant order.
- FR-26: The system must track payment status.
- FR-27: Failed and pending payments must be handled appropriately.
- FR-28: Admin must be able to review payment records.
- FR-29: Refund records must be trackable when refunds are supported.
- FR-30: Payment confirmation must be verified securely through the gateway.

### 5.5 Admin Panel

- FR-31: Admin must be able to manage services.
- FR-32: Admin must be able to activate or deactivate services.
- FR-33: Admin must be able to manage service categories.
- FR-34: Admin must be able to manage service descriptions and content.
- FR-35: Admin must be able to manage pricing.
- FR-36: Admin must be able to manage customers.
- FR-37: Admin must be able to manage astrologers.
- FR-38: Admin must be able to manage orders.
- FR-39: Admin must be able to review payment information.
- FR-40: Admin must be able to manage website content and settings.
- FR-41: Admin must be able to configure the active website theme.
- FR-42: Admin must be able to manage supported languages.

### 5.6 Configurable Service Cards

- FR-43: Service cards must use dynamic data rather than hardcoded content.
- FR-44: Each card must support configurable name and description.
- FR-45: Each card must support configurable image or icon.
- FR-46: Each card must support configurable CTA text and destination.
- FR-47: Cards must support configurable display order.
- FR-48: Cards must support active/inactive and visibility settings.
- FR-49: The system must support global design defaults.
- FR-50: Individual cards must support design overrides.
- FR-51: Cards must support responsive display settings.
- FR-52: Cards must support approved animation presets.
- FR-53: Admin should be able to preview changes before publishing.

Detailed requirements are maintained in:

`docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`

## 6. Initial Service Requirements

The initial launch must display exactly these nine active services:

| No. | Service | Initial Status |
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

Other catalog services must remain inactive or hidden until approved.

Services involving partners, rivals or opposition must be presented as ethical guidance based on information supplied or lawfully available. The website must not promise unauthorized access to another person's private information or claim certainty about unverified allegations.

## 7. User Roles and Permissions

The initial platform must support three roles.

### Admin

- Manage website configuration.
- Manage users and roles.
- Manage services and pricing.
- Manage orders and payments.
- Manage content and appearance.
- Access authorized reports.

### Astrologer

- Access assigned service requests.
- Review authorized customer information.
- Update assigned work.
- Submit completed guidance or reports.

### Customer

- Register and log in.
- Browse services.
- Submit requests.
- Make payments.
- View personal orders.
- Access completed results.

Access must be restricted according to role and ownership.

Detailed permissions are maintained in:

`docs/02_Requirements/User-Roles-and-Permissions.md`

## 8. Non-Functional Requirements

### 8.1 Performance

- Pages should load efficiently.
- Images should be optimized.
- CSS and JavaScript should be production-built.
- Unnecessary scripts and dependencies should be avoided.
- Database queries should be optimized.
- Caching should be considered where appropriate.

### 8.2 Responsive Design

- The website must support desktop, tablet and mobile.
- Layouts must adapt to screen sizes.
- Text must remain readable.
- Navigation must be usable on touch devices.
- Service cards must adapt to the approved responsive grid.

### 8.3 Reliability

- Important customer and order data must be protected against accidental loss.
- Payment status must be reconciled with gateway responses.
- Errors must be logged.
- Critical operations must handle failures safely.

### 8.4 Maintainability

- Follow CodeIgniter 4 conventions.
- Use reusable layouts and components.
- Maintain clear separation of application responsibilities.
- Keep section-specific code within its designated view as approved.
- Document important technical decisions.

### 8.5 Scalability

- The application should support additional services.
- The database should support future features.
- The language system should allow new languages.
- The architecture should permit future consultation and booking modules.

### 8.6 Accessibility

- Provide meaningful image alternative text.
- Maintain sufficient text contrast.
- Support keyboard navigation for interactive controls.
- Respect reduced-motion preferences.
- Use appropriate semantic HTML.

## 9. Technical Requirements

The approved technology stack is:

| Component | Requirement |
|---|---|
| Backend Framework | CodeIgniter 4 |
| Programming Language | PHP 8.2+ |
| Database | MySQL 8+ |
| CSS Framework | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local Server | WAMP |
| Version Control | Git |
| Repository | GitHub |
| Documentation | Markdown |

Actual installed versions and environment configuration must be verified before implementation.

### 9.1 Frontend Architecture

The website must follow the approved view architecture.

Important locations include:

- `app/Views/website/`
- `app/Views/website/layouts/main.php`
- `app/Views/website/pages/home.php`
- `app/Views/website/sections/`
- `resources/css/website.css`
- `resources/css/theme.css`
- `resources/js/website/`
- `public/assets/website/`

The approved architecture documents define the exact responsibilities of these locations.

### 9.2 CSS and JavaScript Rules

- Use Tailwind CSS v4 CLI.
- Use Vanilla JavaScript.
- Do not use Tailwind CDN as the production setup.
- Keep section-specific CSS and JavaScript inside the corresponding section view.
- Keep global styles and shared functionality in designated global files.
- Avoid unnecessary external dependencies.

## 10. Design Requirements

The website must follow the approved premium Vedic astrology design direction.

### 10.1 Approved Color Palette

| Color | Hex |
|---|---|
| Midnight Navy | `#0B1220` |
| Royal Blue | `#14233B` |
| Antique Gold | `#C5A15B` |
| Champagne Gold | `#E5CC91` |
| Warm Ivory | `#F7F3EA` |
| Muted Beige | `#B9B2A5` |

### 10.2 Typography

- Headings: Cormorant Garamond.
- Body text: Inter.

### 10.3 Theme Switching

The website must support centralized theme switching.

Requirements:

- Use CSS variables for theme values.
- Apply the active theme through a root `data-theme` attribute.
- Support a centralized theme selector.
- Allow approved theme changes without editing individual sections.
- Store the selected theme through website settings.
- Ensure all website sections use the shared theme variables.

### 10.4 Mockup Compliance

The supplied mockups are visual references.

The approved project requirements and prompts take priority when a mockup differs from a confirmed requirement.

Original mockup files must remain unchanged.

## 11. Homepage Requirements

The homepage must contain these 13 sections in the approved order:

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

The Services section must initially display nine active service cards.

The approved desktop, tablet and mobile card layout is:

- Desktop: 3 columns.
- Tablet: 2 columns.
- Mobile: 1 column.

## 12. Multilingual Requirements

Initial languages:

- Hindi.
- English.

Future languages may include:

- Marathi.
- Kannada.
- Other approved languages.

Requirements:

- Provide a language selection mechanism.
- Support translated interface labels.
- Support translated website content.
- Avoid hardcoding user-facing text throughout application logic.
- Keep the translation architecture expandable.

Detailed requirements are maintained in:

`docs/02_Requirements/Multilingual-Requirements.md`

## 13. Security Requirements

The platform must implement:

- Secure authentication.
- Role-based authorization.
- Server-side validation.
- CSRF protection.
- Secure session handling.
- Password hashing.
- Protection against SQL injection.
- Output escaping and XSS protection.
- Secure file upload validation.
- Restricted access to customer data.
- Secure payment gateway verification.
- Regular backups.
- Appropriate error logging.

Sensitive customer information, including birth details, must only be accessible to authorized users.

Detailed requirements are maintained in:

`docs/02_Requirements/Security-Requirements.md`

## 14. Payment Requirements

The system must integrate an approved payment gateway.

Requirements:

- Secure checkout.
- Unique transaction references.
- Order and payment association.
- Payment status tracking.
- Gateway response verification.
- Failure handling.
- Refund tracking where supported.
- Payment logs and reconciliation.

The gateway provider and commercial terms remain undecided.

Raw card details must not be stored by the application.

## 15. Documentation Requirements

Project documentation must be maintained under `docs/`.

Documentation must:

- Follow the approved Documentation Master Plan.
- Use Markdown format.
- Use the established folder and filename conventions.
- Reflect approved decisions.
- Avoid duplicate or conflicting requirements.
- Preserve original prompts and mockups.
- Be updated when significant project decisions change.

## 16. Acceptance Criteria

The initial project requirements will be considered implemented when:

- The approved CodeIgniter 4 application structure is in place.
- The homepage contains all 13 approved sections in the correct order.
- The nine approved services are active and displayed.
- Other unapproved services are hidden or inactive.
- Service cards are dynamically configurable.
- Desktop, tablet and mobile layouts work correctly.
- Hindi and English are supported.
- Admin, Astrologer and Customer roles are implemented with appropriate access restrictions.
- Customers can submit service requests.
- Order management works.
- Online payment integration is functional and verified.
- Centralized theme switching works across website sections.
- Essential security controls are implemented.
- Important workflows have been tested.

## 17. Pending Decisions

The following items require separate approval:

- Website domain.
- Payment gateway provider.
- Final service pricing.
- Refund and cancellation policy.
- Hosting provider.
- Production server configuration.
- Astrologer onboarding and compensation.
- Service delivery timelines.
- Final notification channels.
- Additional language rollout.
- Future booking and consultation features.

Pending decisions must not be treated as approved implementation requirements.

## 18. Requirement Change Management

Any new or changed requirement must be reviewed before implementation.

The process should be:

1. Record the proposed change.
2. Identify affected documents and modules.
3. Review business and technical impact.
4. Obtain approval.
5. Update relevant documentation.
6. Implement the approved change.
7. Test the affected functionality.

Important approved decisions must be recorded in:

`docs/08_Decisions/Decision-Log.md`

## 19. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/01_Business/Project-Details.md`
- `docs/01_Business/Business-Overview.md`
- `docs/01_Business/Services.md`
- `docs/02_Requirements/Functional-Requirements.md`
- `docs/02_Requirements/Non-Functional-Requirements.md`
- `docs/02_Requirements/User-Roles-and-Permissions.md`
- `docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`
- `docs/02_Requirements/Multilingual-Requirements.md`
- `docs/02_Requirements/Security-Requirements.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/04_Design/Design-Guidelines.md`
- `docs/05_Prompts/`

---

**Document Status:** Active  
**Version:** 2.0  
**Owner:** TappIndia