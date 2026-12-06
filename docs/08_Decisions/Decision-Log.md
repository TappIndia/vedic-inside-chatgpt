# Vedic Insight – Decision Log

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Active

---

## 1. Purpose

This document maintains a central record of important business, design, architecture, and technical decisions made during the development of Vedic Insight.

The purpose is to:
- Preserve approved decisions.
- Explain why decisions were made.
- Prevent repeated discussions.
- Resolve conflicts between documents.
- Track changes to previously approved decisions.

## 2. Decision Status

| Status | Meaning |
|---|---|
| Proposed | Decision is under consideration |
| Approved | Project owner has approved it |
| Rejected | Decision was not approved |
| Superseded | Replaced by a newer decision |

## 3. Decision Record Format

Use this format for every significant decision:

```markdown
## DEC-001 – Decision Title

- **Date:** YYYY-MM-DD
- **Category:** Business / Design / Architecture / Technical
- **Status:** Approved
- **Decision Owner:** TappIndia

### Context

Explain the problem or requirement.

### Decision

Describe the approved decision.

### Reason

Explain why this decision was selected.

### Impact

Describe affected requirements, documents, modules, or workflows.

### Related Documents

- Path/to/document.md

### Revision History

- YYYY-MM-DD: Initial decision.
```

## 4. Approved Project Decisions

### DEC-001 – Project Identity

- **Category:** Business
- **Status:** Approved

**Decision:**

- Project Name: Vedic Insight
- Brand Name: VedicInsight
- Project Owner: TappIndia
- GitHub Organization: TappIndia
- GitHub Repository: `https://github.com/TappIndia/vedic-inside-chatgpt`
- Project Root Folder: `Vedic-Insight-chatgpt`
- Tagline: `Discover • Understand • Transform`
- Purpose: Astrology Services

**Impact:** Used across project documentation, branding, and development.

### DEC-002 – Technology Stack

- **Category:** Technical
- **Status:** Approved

**Decision:**

- Backend: CodeIgniter 4
- PHP: 8.2+
- Database: MySQL 8+
- Frontend CSS: Tailwind CSS v4 CLI
- JavaScript: Vanilla JavaScript
- Local Development: WAMP

**Impact:** All implementation and setup documentation must remain consistent with this stack.

### DEC-003 – Initial Language Support

- **Category:** Business / Technical
- **Status:** Approved

**Decision:**

Initial website languages:
- Hindi
- English

Future language support may include Marathi, Kannada, and other languages.

**Impact:** The application must support extensible multilingual content and translation management.

### DEC-004 – User Roles

- **Category:** Architecture
- **Status:** Approved

**Decision:**

The initial user roles are:
1. Admin
2. Astrologer
3. Customer

**Impact:** Authentication, authorization, dashboards, and permissions must support these roles.

### DEC-005 – Initial Active Services

- **Category:** Business
- **Status:** Approved

**Decision:**

The initial launch will display exactly these nine active services:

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

**Impact:** Service management must support active/inactive status and configurable visibility.

### DEC-006 – Configurable Service Cards

- **Category:** Architecture / Design
- **Status:** Approved

**Decision:**

Service cards must be dynamically configurable rather than hardcoded.

Configuration should support:
- Content and descriptions.
- Icons and images.
- Colors and backgrounds.
- Borders, shadows, and spacing.
- Buttons and links.
- Animations and transitions.
- Responsive layouts.
- Visibility and display order.
- Featured status.
- Design presets.
- Global defaults and individual overrides.

**Impact:** The service catalog and card components must support centralized configuration through the approved application architecture.

### DEC-007 – Centralized Theme Switching

- **Category:** Design / Technical
- **Status:** Approved

**Decision:**

The website must support centralized theme switching.

The approved approach uses:
- CSS variables for theme-dependent values.
- A root `data-theme` attribute.
- A centralized theme configuration.
- An active theme setting managed through website settings.

All website sections must use shared theme variables rather than independently hardcoded theme colors.

**Impact:** The theme must be switchable across the entire website without editing individual sections.

### DEC-008 – Homepage Section Order

- **Category:** Design
- **Status:** Approved

**Decision:**

The homepage contains 13 sections in this order:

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

**Impact:** Homepage implementation and integration must preserve this order unless a change is approved.

### DEC-009 – Section-Based Development

- **Category:** Architecture / Development
- **Status:** Approved

**Decision:**

Each homepage section is developed and reviewed independently.

- Prompt 01 provides global frontend rules.
- Prompt 02 provides overall architecture.
- Prompts 03–15 provide individual section instructions.
- Section-specific CSS and JavaScript remain inside the relevant section view where required by the approved architecture.
- Shared functionality remains in designated global files.

**Impact:** Development must follow the approved section-based workflow and avoid unrelated cross-section implementation.

### DEC-010 – Documentation Structure

- **Category:** Project Management
- **Status:** Approved

**Decision:**

Project documentation is organized under 15 numbered folders:

1. Business
2. Requirements
3. Architecture
4. Design
5. Prompts
6. Setup
7. Project Management
8. Decisions
9. Questions & Answers
10. Progress
11. Development
12. Modules
13. Deployment
14. Reports
15. Archives

The central documentation index is `docs/Documentation-Master-Plan.md`.

**Impact:** New project documents must follow the approved directory structure.

### DEC-011 – Brand Typography

- **Category:** Design
- **Status:** Approved

**Decision:**

- Headings: Cormorant Garamond
- Body text: Inter

**Impact:** Use consistent typography across the website and its shared components.

### DEC-012 – Brand Color Palette

- **Category:** Design
- **Status:** Approved

**Decision:**

The approved primary palette includes:

| Color | Hex |
|---|---|
| Midnight Navy | `#0B1220` |
| Royal Blue | `#14233B` |
| Antique Gold | `#C5A15B` |
| Champagne Gold | `#E5CC91` |
| Warm Ivory | `#F7F3EA` |
| Muted Beige | `#B9B2A5` |

**Impact:** These values form the foundation of the centralized theme system.

### DEC-013 – Online Payment Requirement

- **Category:** Business / Technical
- **Status:** Approved

**Decision:**

The website requires an online payment gateway.

The payment provider and final integration details will be selected and documented separately.

**Impact:** Booking, order, payment verification, and transaction management must support online payments.

### DEC-014 – Local Development URL

- **Category:** Technical
- **Status:** Approved

**Decision:**

The current local development URL is:

`http://localhost/project/vedic-insight-chatgpt/public/`

**Impact:** Local setup and environment documentation should use this URL unless the local configuration changes.

### DEC-015 – Original Prompts and Mockups Preservation

- **Category:** Project Management
- **Status:** Approved

**Decision:**

Original prompts and mockup images must be preserved as reference materials.

- Do not silently rewrite original prompts.
- Do not overwrite original mockup images.
- Store approved revisions separately or maintain version history.
- Use the approved source-of-truth hierarchy when resolving conflicts.

**Impact:** Original project references remain available for review and future comparison.

## 5. Adding New Decisions

When a new significant decision is approved:

1. Assign the next sequential decision ID.
2. Record the date and category.
3. Explain the context.
4. Record the exact decision.
5. Document the reason and impact.
6. Link related documents.
7. Update the revision history.

## 6. Revising Existing Decisions

When an approved decision changes:

- Do not silently delete the previous decision.
- Mark the old decision as Superseded when appropriate.
- Create a new decision record.
- Reference the decision it replaces.
- Update all affected documentation.
- Record the approval date.

## 7. Related Documentation

- `Documentation-Master-Plan.md`
- `01_Business/`
- `02_Requirements/`
- `03_Architecture/`
- `04_Design/`
- `05_Prompts/`
- `07_Project-Management/`
- `10_Progress/`

---

**Document End**