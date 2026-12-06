# Vedic Insight – Project Plan

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Proposed Project Plan

---

## 1. Purpose

This document defines the overall development plan for Vedic Insight, including major phases, deliverables, dependencies, and completion criteria.

The project will be developed incrementally, with requirements and design decisions reviewed before implementation.

## 2. Project Objectives

- Build a professional, responsive astrology services website.
- Provide Hindi and English language support initially.
- Support Admin, Astrologer, and Customer roles.
- Provide configurable astrology services and service cards.
- Support online payments.
- Provide a secure administration system.
- Build a maintainable CodeIgniter 4 application.
- Keep the architecture ready for future languages and services.

## 3. Technology Stack

| Component | Technology |
|---|---|
| Backend | CodeIgniter 4 |
| Backend language | PHP 8.2+ |
| Database | MySQL 8+ |
| Frontend styling | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local environment | WAMP |
| Dependency management | Composer and npm |
| Version control | Git and GitHub |

## 4. Project Development Phases

### Phase 1 – Project Foundation

**Activities:**
- Review existing project files.
- Finalize project requirements.
- Review documentation and master prompts.
- Verify WAMP, PHP, Composer, Node.js, and MySQL.
- Configure CodeIgniter and Tailwind CSS.
- Verify local development environment.

**Deliverables:**
- Working local project.
- Approved project documentation.
- Verified development environment.

### Phase 2 – Architecture and Database

**Activities:**
- Finalize application architecture.
- Define website pages and routes.
- Define database structure.
- Define user roles and permissions.
- Plan authentication and authorization.
- Define reusable components and asset structure.

**Deliverables:**
- Approved architecture.
- Database design.
- Route and page structure.
- Security and permission plan.

### Phase 3 – Brand and Design System

**Activities:**
- Finalize brand identity.
- Configure colors and typography.
- Implement centralized theme variables.
- Prepare reusable UI components.
- Verify responsive design rules.
- Prepare and organize image assets.

**Deliverables:**
- Consistent design system.
- Centralized theme configuration.
- Reusable UI guidelines.
- Prepared asset structure.

### Phase 4 – Homepage Development

Develop the 13 approved homepage sections in the following order:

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

**Deliverables:**
- Responsive homepage.
- Integrated homepage sections.
- Verified navigation and interactions.
- Centralized theme compatibility.

### Phase 5 – Customer Features

**Activities:**
- Customer registration and login.
- Customer profile management.
- Service discovery.
- Service detail pages.
- Booking and consultation workflows.
- Order and payment history.
- Customer dashboard.

**Deliverables:**
- Functional customer-facing service experience.
- Customer account features.
- Booking workflow.

### Phase 6 – Astrologer Features

**Activities:**
- Astrologer registration or onboarding.
- Astrologer profile management.
- Service and consultation management.
- Booking management.
- Availability management.
- Customer interaction workflow.

**Deliverables:**
- Astrologer dashboard.
- Astrologer profile and availability features.
- Consultation management workflow.

### Phase 7 – Admin Panel

**Activities:**
- Admin authentication and permissions.
- Dashboard.
- User management.
- Astrologer management.
- Dynamic service catalog.
- Configurable service cards.
- Pricing and content management.
- Theme and website settings.
- Booking and payment management.

**Deliverables:**
- Functional administration system.
- Configurable business content.
- Role-based access control.

### Phase 8 – Payment and Business Workflows

**Activities:**
- Integrate an approved payment gateway.
- Handle payment success and failure.
- Verify payment status securely.
- Manage orders and booking status.
- Configure notifications and receipts.
- Handle refunds according to business policy.

**Deliverables:**
- Payment integration.
- Booking and order lifecycle.
- Payment records and status management.

### Phase 9 – Testing and Quality Assurance

**Activities:**
- Functional testing.
- Responsive testing.
- Browser compatibility testing.
- Security testing.
- Database testing.
- Payment workflow testing.
- Performance testing.
- Bug fixing and regression testing.

**Deliverables:**
- Testing reports.
- Resolved critical issues.
- Release readiness assessment.

### Phase 10 – Deployment and Launch

**Activities:**
- Finalize hosting environment.
- Configure production database.
- Configure domain and HTTPS.
- Set production environment variables.
- Build production CSS and assets.
- Configure backups and monitoring.
- Deploy and verify the application.

**Deliverables:**
- Production website.
- Deployment documentation.
- Backup and maintenance procedures.

## 5. Initial Active Services

The initial launch will display these nine active services:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Partner Secret Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

Other services remain in the master catalog as inactive until approved for launch.

## 6. Development Dependencies

| Work Item | Dependency |
|---|---|
| Homepage implementation | Approved prompts, mockups, and design system |
| Database implementation | Approved requirements and architecture |
| Customer features | Authentication and database foundation |
| Astrologer features | User roles and permission system |
| Admin panel | Database and authorization foundation |
| Service management | Configurable service catalog |
| Payment integration | Order and booking workflow |
| Deployment | Completed testing and production configuration |

## 7. Project Management Practices

- Work in small, reviewable tasks.
- Maintain one clear objective per development task.
- Record completed and pending work.
- Track significant decisions.
- Review dependencies before starting new modules.
- Avoid implementing unapproved features.
- Update documentation when requirements or implementation change.

## 8. Project Completion Criteria

The project can be considered ready for launch when:

- [ ] Approved requirements are implemented.
- [ ] Homepage sections are complete and integrated.
- [ ] Customer features are functional.
- [ ] Astrologer features are functional.
- [ ] Admin panel is functional.
- [ ] Initial nine services are configured correctly.
- [ ] Service cards are configurable.
- [ ] Hindi and English support works.
- [ ] Payment workflows are verified.
- [ ] Security testing is completed.
- [ ] Responsive and browser testing is completed.
- [ ] Critical bugs are resolved.
- [ ] Production deployment is verified.
- [ ] Backup and maintenance processes are ready.

## 9. Scope Management

Any feature outside the approved project scope must be reviewed before implementation.

Changes should be recorded in:

`docs/07_Project-Management/Change-Management.md`

Significant approved decisions should also be recorded in:

`docs/08_Decisions/Decision-Log.md`

## 10. Related Documentation

- `Documentation-Master-Plan.md`
- `01_Business/`
- `02_Requirements/`
- `03_Architecture/`
- `04_Design/`
- `05_Prompts/`
- `07_Project-Management/Development-Process.md`
- `07_Project-Management/Project-Timeline.md`
- `07_Project-Management/Milestones.md`
- `08_Decisions/Decision-Log.md`
- `10_Progress/`

---

**Document End**