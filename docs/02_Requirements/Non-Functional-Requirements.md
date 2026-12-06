# Vedic Insight – Non-Functional Requirements

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the non-functional requirements (NFRs) for the Vedic Insight website.

Non-functional requirements describe how well the application must operate, including its performance, security, reliability, scalability, usability, accessibility and maintainability.

These requirements apply to the initial launch and provide a foundation for future expansion.

## 2. Requirement Categories

The project will follow these non-functional requirement categories:

1. Performance
2. Security
3. Reliability and Availability
4. Scalability
5. Maintainability
6. Usability
7. Responsive Design
8. Accessibility
9. Compatibility
10. Data Integrity and Privacy
11. Backup and Recovery
12. Monitoring and Logging
13. SEO and Discoverability

## 3. Performance Requirements

### 3.1 Page Loading

- NFR-001: Website pages must load efficiently on supported devices.
- NFR-002: The homepage should target a Largest Contentful Paint (LCP) of 2.5 seconds or less under representative good network conditions.
- NFR-003: Interaction responsiveness should target an Interaction to Next Paint (INP) of 200 milliseconds or less under representative conditions.
- NFR-004: Cumulative Layout Shift (CLS) should target 0.1 or less.
- NFR-005: Large images must be optimized before publication.
- NFR-006: Unnecessary scripts and styles must be avoided.
- NFR-007: Production CSS and JavaScript must use optimized build output.
- NFR-008: Fonts should be loaded efficiently.
- NFR-009: Below-the-fold images should use appropriate lazy loading.

These targets should be measured using suitable performance testing tools. They are targets, not guarantees for every device or network.

### 3.2 Backend Performance

- NFR-010: Database queries must be optimized.
- NFR-011: Repeated database operations should be reduced where practical.
- NFR-012: Expensive operations should not unnecessarily block normal user interactions.
- NFR-013: Pagination should be used for large result sets.
- NFR-014: Caching should be considered for suitable frequently accessed content.
- NFR-015: Payment and order operations must maintain correct processing even when performance is constrained.

### 3.3 Asset Performance

- NFR-016: Use suitable image formats and dimensions.
- NFR-017: Avoid unnecessarily large image files.
- NFR-018: Load only the assets needed for the current page.
- NFR-019: Use SVG icons where appropriate.
- NFR-020: Avoid excessive animation and visual effects.

## 4. Security Requirements

### 4.1 Authentication

- NFR-021: Passwords must be stored using secure password hashing.
- NFR-022: Authentication must use secure session handling.
- NFR-023: Login and sensitive account operations should have appropriate abuse protection.
- NFR-024: Logout must invalidate the relevant authenticated session.
- NFR-025: Sensitive account operations should require appropriate verification.

### 4.2 Authorization

- NFR-026: Role-based access control must be enforced server-side.
- NFR-027: Customers must not access another customer's private records.
- NFR-028: Astrologers must only access assigned work and other explicitly authorized records.
- NFR-029: Administrative functions must be restricted to authorized Admin users.
- NFR-030: Hiding a button or menu item must never be treated as sufficient authorization.

### 4.3 Application Security

- NFR-031: Protect forms against CSRF attacks.
- NFR-032: Validate and sanitize input on the server.
- NFR-033: Escape output to reduce XSS risks.
- NFR-034: Use parameterized database queries or CodeIgniter's safe database facilities.
- NFR-035: Validate uploaded file types, sizes and content.
- NFR-036: Prevent unauthorized file access.
- NFR-037: Protect sensitive configuration and credentials.
- NFR-038: Use HTTPS in production.
- NFR-039: Production error messages must not expose internal paths, stack traces or database details.
- NFR-040: Security updates must be applied to supported dependencies.

### 4.4 Payment Security

- NFR-041: Payment processing must use an approved secure gateway.
- NFR-042: Gateway callbacks and webhooks must be verified.
- NFR-043: Payment status must not rely solely on browser redirects.
- NFR-044: Duplicate payment processing must be prevented through appropriate transaction controls.
- NFR-045: Raw card credentials must not be stored by the application.
- NFR-046: Payment secrets must not be exposed in frontend code or public repositories.

Detailed security controls are maintained in:

`docs/02_Requirements/Security-Requirements.md`

## 5. Reliability and Availability

- NFR-047: The application must handle unexpected errors safely.
- NFR-048: Critical operations must not silently fail.
- NFR-049: Order and payment records must remain consistent.
- NFR-050: Failed operations should provide meaningful feedback.
- NFR-051: Important transactions must use appropriate database transaction handling.
- NFR-052: Production deployments should include an appropriate error monitoring process.
- NFR-053: External service failures must not corrupt local order records.
- NFR-054: Recovery procedures must be documented.

### Availability Target

The production website should initially target 99.5% monthly availability, excluding approved maintenance windows and clearly defined external provider outages.

This is a target that must be evaluated against the selected hosting provider and monitoring arrangements.

## 6. Scalability Requirements

- NFR-055: The architecture must support adding more astrology services.
- NFR-056: The database must support future service and order growth.
- NFR-057: The language architecture must support additional languages.
- NFR-058: The application must allow new modules to be added without unnecessary changes to existing modules.
- NFR-059: Service cards must be configurable through reusable components and data.
- NFR-060: The architecture should support future consultation and booking functionality.
- NFR-061: The system should support increased customer and order volumes through appropriate infrastructure improvements.

Future scaling must preserve existing customer data and business workflows.

## 7. Maintainability Requirements

- NFR-062: Follow CodeIgniter 4 development conventions.
- NFR-063: Maintain a clear application folder structure.
- NFR-064: Use meaningful filenames and naming conventions.
- NFR-065: Keep code readable and documented where necessary.
- NFR-066: Avoid unnecessary code duplication.
- NFR-067: Use reusable components where appropriate.
- NFR-068: Keep global configuration in designated locations.
- NFR-069: Keep page-specific code associated with its page.
- NFR-070: Keep section-specific CSS and JavaScript inside the corresponding section view, as approved.
- NFR-071: Record important architectural and technical decisions.
- NFR-072: Maintain project documentation as implementation evolves.

## 8. Usability Requirements

- NFR-073: Navigation must be easy to understand.
- NFR-074: Important actions must be clearly visible.
- NFR-075: Forms must provide clear labels and instructions.
- NFR-076: Validation errors must explain what needs correction.
- NFR-077: Success and failure messages must be understandable.
- NFR-078: Service information must be easy to read.
- NFR-079: Pricing and payment information must be presented clearly.
- NFR-080: The customer journey from service selection to request submission must be straightforward.
- NFR-081: Customers must be able to understand the status of their requests.

## 9. Responsive Design Requirements

The website must support:

- Desktop.
- Laptop.
- Tablet.
- Mobile phone.

Requirements:

- NFR-082: Layouts must adapt to different viewport sizes.
- NFR-083: Horizontal scrolling must be avoided for normal page content.
- NFR-084: Navigation must work on touch devices.
- NFR-085: Buttons and interactive controls must have usable touch targets.
- NFR-086: Text must remain readable on smaller screens.
- NFR-087: Images must scale appropriately.
- NFR-088: Forms must remain usable on mobile.
- NFR-089: Service card layouts must follow the approved responsive rules.

### Service Card Grid

| Device | Columns |
|---|---:|
| Desktop | 3 |
| Tablet | 2 |
| Mobile | 1 |

Detailed design rules are maintained in:

`docs/04_Design/Responsive-Design-Guidelines.md`

## 10. Accessibility Requirements

- NFR-090: Use semantic HTML elements.
- NFR-091: Images must have meaningful alternative text where appropriate.
- NFR-092: Interactive elements must be keyboard accessible.
- NFR-093: Focus indicators must be visible.
- NFR-094: Text and background combinations must provide sufficient contrast.
- NFR-095: Form fields must have associated labels.
- NFR-096: Error messages must be identifiable and understandable.
- NFR-097: Decorative icons must not create unnecessary screen-reader output.
- NFR-098: SVG icons must include suitable accessibility treatment.
- NFR-099: Animations must respect the user's reduced-motion preference.
- NFR-100: Important information must not be conveyed through color alone.

The implementation should aim for WCAG 2.2 Level AA where applicable.

## 11. Browser and Device Compatibility

- NFR-101: The website must support current stable versions of major browsers.
- NFR-102: Support should include Google Chrome, Microsoft Edge, Mozilla Firefox and Apple Safari.
- NFR-103: Layouts must work on common Android and iOS devices.
- NFR-104: JavaScript functionality must degrade gracefully where practical.
- NFR-105: Unsupported browser features must not break essential customer workflows.

Compatibility must be tested before production release.

## 12. Data Integrity and Privacy

- NFR-106: Customer records must be protected against unauthorized access.
- NFR-107: Birth details and other personal information must be treated as confidential.
- NFR-108: Only necessary customer information should be collected.
- NFR-109: Order and payment relationships must remain consistent.
- NFR-110: Important data changes must be validated.
- NFR-111: Sensitive information must not be unnecessarily exposed in logs.
- NFR-112: Customer information must be retained and deleted according to the approved retention policy and applicable law.
- NFR-113: Data access must follow role-based permissions.
- NFR-114: Privacy and consent notices must be provided where legally required.

## 13. Backup and Recovery

- NFR-115: Production database backups must be performed regularly.
- NFR-116: Important uploaded files and assets must be included in the backup strategy.
- NFR-117: Backup files must be stored securely.
- NFR-118: Backup restoration must be tested periodically.
- NFR-119: Recovery procedures must be documented.
- NFR-120: Backup access must be restricted to authorized personnel.

Initial operational targets:

| Item | Target |
|---|---|
| Database backup | Daily |
| Backup retention | Minimum 30 days, subject to storage and policy |
| Restoration test | Periodic |
| Backup access | Authorized personnel only |

Final backup frequency, retention and recovery objectives must be aligned with hosting capacity and business requirements.

## 14. Monitoring and Logging

- NFR-121: Important application errors must be logged.
- NFR-122: Authentication-related security events should be logged appropriately.
- NFR-123: Important order status changes should be recorded.
- NFR-124: Payment transaction events must be traceable.
- NFR-125: Logs must not expose passwords, payment credentials or unnecessary personal data.
- NFR-126: Production monitoring should identify service interruptions.
- NFR-127: Logs must have appropriate access and retention controls.

## 15. SEO and Discoverability

- NFR-128: Public pages should support unique page titles.
- NFR-129: Public pages should support meaningful meta descriptions.
- NFR-130: URLs should be readable and descriptive.
- NFR-131: Images should support appropriate alternative text.
- NFR-132: Public pages should support search engine crawling where intended.
- NFR-133: Private customer and Admin pages must not be publicly indexed.
- NFR-134: Sitemap and robots directives should be configured appropriately.
- NFR-135: Structured data may be added where relevant and accurate.

SEO implementation must not expose private customer information.

## 16. Theme and Animation Requirements

- NFR-136: The active theme must be controlled centrally.
- NFR-137: Theme values must use shared CSS variables.
- NFR-138: Theme switching must work consistently across website sections.
- NFR-139: Animation settings must not significantly degrade page performance.
- NFR-140: Animation duration and intensity should remain appropriate.
- NFR-141: Reduced-motion preferences must be respected.
- NFR-142: Admin-configurable visual effects must use approved safe presets.

## 17. Environment Requirements

The approved technology stack is:

| Component | Requirement |
|---|---|
| Backend | CodeIgniter 4 |
| PHP | 8.2+ |
| Database | MySQL 8+ |
| CSS | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local Server | WAMP |
| Version Control | Git |
| Repository | GitHub |

Actual installed versions must be verified during setup.

Development, testing and production environments should use appropriate separate configuration values and credentials.

## 18. Testing Requirements

- NFR-143: Important customer workflows must be tested.
- NFR-144: Authentication and authorization must be tested.
- NFR-145: Service request validation must be tested.
- NFR-146: Payment success and failure scenarios must be tested.
- NFR-147: Responsive layouts must be tested.
- NFR-148: Theme switching must be tested across sections.
- NFR-149: Supported languages must be tested.
- NFR-150: Security controls must be tested.
- NFR-151: Performance must be measured before production release.
- NFR-152: Regression testing must be performed after significant changes.

## 19. Acceptance Criteria

The non-functional requirements will be considered sufficiently implemented when:

- Performance targets have been measured and reviewed.
- The application enforces authentication and authorization correctly.
- Customer and payment data are protected.
- The website works on supported browsers and devices.
- Responsive layouts are functional.
- The application follows maintainable architecture.
- The theme system works centrally.
- Accessibility requirements have been reviewed.
- Backup and recovery procedures are documented and tested.
- Important errors and transactions are traceable.
- Critical workflows pass the required tests.

## 20. Pending Operational Decisions

The following items require final approval:

- Production hosting provider.
- Production availability commitment.
- Expected initial and peak traffic.
- Final backup retention policy.
- Recovery Time Objective (RTO).
- Recovery Point Objective (RPO).
- Monitoring provider.
- Log retention period.
- Security audit schedule.
- Final privacy and data retention policy.

These values must be finalized before production operations.

## 21. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/02_Requirements/Project-Requirements.md`
- `docs/02_Requirements/Functional-Requirements.md`
- `docs/02_Requirements/Security-Requirements.md`
- `docs/02_Requirements/Multilingual-Requirements.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Responsive-Design-Guidelines.md`
- `docs/04_Design/Animation-and-Interaction-Guidelines.md`
- `docs/06_Setup/Development-Environment.md`
- `docs/13_Deployment/Backup-Strategy.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia