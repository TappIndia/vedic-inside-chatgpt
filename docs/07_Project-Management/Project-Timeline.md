# Vedic Insight – Project Timeline

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Proposed Timeline

---

## 1. Purpose

This document defines the planned sequence of development activities for Vedic Insight.

The timeline is phase-based rather than a fixed-date commitment. Actual dates and durations will be finalized after reviewing project progress, available resources, and technical dependencies.

## 2. Timeline Principles

- Complete foundational work before dependent development.
- Develop and verify features incrementally.
- Prioritize the initial launch scope.
- Keep testing and documentation part of every phase.
- Review progress regularly.
- Update the timeline when approved scope or dependencies change.

## 3. Proposed Development Phases

| Phase | Work Area | Main Activities |
|---|---|---|
| 1 | Project Foundation | Requirements, documentation, environment verification |
| 2 | Architecture | Routes, database, application structure, permissions |
| 3 | Design System | Brand, typography, colors, themes, reusable components |
| 4 | Homepage | Development and integration of 13 sections |
| 5 | Customer Features | Registration, login, profile, services, bookings |
| 6 | Astrologer Features | Profiles, availability, consultations, bookings |
| 7 | Admin Panel | Users, services, pricing, content, settings |
| 8 | Payments | Gateway integration, payment verification, order workflows |
| 9 | Quality Assurance | Functional, responsive, security, and performance testing |
| 10 | Launch | Hosting, production configuration, deployment, verification |

## 4. Phase Details

### Phase 1 – Project Foundation

**Tasks:**
- Review project documentation.
- Verify existing CodeIgniter 4 project.
- Verify WAMP, PHP, MySQL, Composer, and Node.js.
- Configure the local environment.
- Review master prompts and mockups.

**Completion condition:** Existing project runs successfully in the local environment.

### Phase 2 – Architecture

**Tasks:**
- Finalize page and route structure.
- Review view-file architecture.
- Finalize database design.
- Define user roles and permissions.
- Review asset and CSS/JavaScript architecture.

**Completion condition:** Architecture and database design are approved.

### Phase 3 – Design System

**Tasks:**
- Finalize brand identity.
- Configure colors and typography.
- Implement centralized theme switching.
- Prepare reusable UI components.
- Verify responsive design standards.

**Completion condition:** Shared design system is ready for implementation.

### Phase 4 – Homepage

**Tasks:**
- Develop the 13 homepage sections in approved order.
- Implement responsive layouts.
- Add section interactions.
- Integrate the sections into the homepage.
- Verify theme compatibility.

**Completion condition:** Homepage is integrated and reviewed.

### Phase 5 – Customer Features

**Tasks:**
- Customer registration and login.
- Customer profile.
- Service browsing.
- Service details.
- Booking workflow.
- Customer dashboard.

**Completion condition:** Customer can complete the approved service discovery and booking workflow.

### Phase 6 – Astrologer Features

**Tasks:**
- Astrologer onboarding.
- Astrologer profiles.
- Availability management.
- Booking management.
- Consultation workflow.

**Completion condition:** Astrologer can manage the approved profile and consultation workflow.

### Phase 7 – Admin Panel

**Tasks:**
- Admin dashboard.
- User and role management.
- Astrologer management.
- Dynamic service catalog.
- Configurable service cards.
- Pricing management.
- Website content and theme settings.
- Booking management.

**Completion condition:** Admin can manage the approved website and business configuration.

### Phase 8 – Payments

**Tasks:**
- Select and configure the approved payment gateway.
- Implement payment initiation.
- Verify payment status securely.
- Handle successful and failed payments.
- Connect payments with bookings and orders.
- Test refunds where supported.

**Completion condition:** Payment workflows pass testing.

### Phase 9 – Testing

**Tasks:**
- Functional testing.
- Responsive testing.
- Browser compatibility testing.
- Security testing.
- Payment testing.
- Performance testing.
- Regression testing.

**Completion condition:** No unresolved critical launch-blocking issues remain.

### Phase 10 – Deployment

**Tasks:**
- Prepare production hosting.
- Configure domain and HTTPS.
- Configure production environment.
- Build production assets.
- Deploy application.
- Verify production functionality.
- Configure backups and monitoring.

**Completion condition:** Production website is operational and verified.

## 5. Priority Levels

| Priority | Meaning |
|---|---|
| P0 – Critical | Required for secure and functional launch |
| P1 – High | Important for initial business operation |
| P2 – Medium | Useful improvement after core functionality |
| P3 – Future | Planned enhancement for a later release |

Priorities should be assigned to individual tasks in the project tracker.

## 6. Timeline Tracking

Maintain the following information for each task:

- Task name.
- Related phase.
- Priority.
- Planned start date.
- Planned completion date.
- Actual start date.
- Actual completion date.
- Current status.
- Dependencies.
- Notes or blockers.

Use these task statuses:

- Not Started
- In Progress
- Under Review
- Blocked
- Completed
- Deferred

## 7. Timeline Review

Review the timeline whenever:

- A major phase is completed.
- A dependency changes.
- A significant requirement is added or removed.
- Technical issues affect planned work.
- The project owner approves a scope change.

Record approved timeline changes in the project management documentation.

## 8. Related Documentation

- `Project-Plan.md`
- `Development-Process.md`
- `Milestones.md`
- `Change-Management.md`
- `10_Progress/Project-Status.md`
- `10_Progress/Pending-Tasks.md`
- `10_Progress/Completed-Tasks.md`

---

**Document End**