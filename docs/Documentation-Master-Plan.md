# Vedic Insight – Documentation Master Plan

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Proposed Documentation Structure

## 1. Documentation Directory Structure

```text
docs/
│
├── README.md
│
├── 01_Business/
│   ├── Project-Details.md
│   ├── Business-Overview.md
│   ├── Target-Audience.md
│   ├── Services.md
│   ├── Pricing-Strategy.md
│   └── Revenue-Model.md
│
├── 02_Requirements/
│   ├── Project-Requirements.md
│   ├── Functional-Requirements.md
│   ├── Non-Functional-Requirements.md
│   ├── User-Roles-and-Permissions.md
│   ├── Service-Catalog-and-Configurable-Cards.md
│   ├── Multilingual-Requirements.md
│   └── Security-Requirements.md
│
├── 03_Architecture/
│   ├── System-Architecture.md
│   ├── Website-Pages-and-Routes.md
│   ├── Homepage-Layout-and-Section-Order.md
│   ├── View-File-Architecture.md
│   ├── CSS-JavaScript-Architecture.md
│   ├── Asset-and-Image-Architecture.md
│   ├── Database-Architecture.md
│   └── Folder-Structure.md
│
├── 04_Design/
│   ├── Design-Guidelines.md
│   ├── Brand-Identity.md
│   ├── Color-Palette.md
│   ├── Typography.md
│   ├── Component-Design-Guidelines.md
│   ├── Service-Card-Design-Guidelines.md
│   ├── Responsive-Design-Guidelines.md
│   └── mockup/
│       └── [Existing mockup images]
│
├── 05_Prompts/
│   ├── Prompt 01 — Global Frontend Design & Development Rules.md
│   ├── Prompt 02 — Complete Website Architecture & Layout.md
│   └── [Original Prompts 03–15]
│
├── 06_Setup/
│   ├── Development-Environment.md
│   ├── Documentation-Folder-Setup.md
│   ├── WAMP-Setup.md
│   ├── CodeIgniter-Setup.md
│   ├── TailwindCSS-Setup.md
│   └── Project-Installation.md
│
├── 07_Project-Management/
│   ├── Development-Process.md
│   ├── Project-Plan.md
│   ├── Project-Timeline.md
│   ├── Milestones.md
│   └── Change-Management.md
│
├── 08_Decisions/
│   ├── Decision-Log.md
│   └── Technical-Decisions/
│
├── 09_Questions-Answers/
│   ├── General-Questions.md
│   ├── Technical-Questions.md
│   ├── Design-Questions.md
│   └── Business-Questions.md
│
├── 10_Progress/
│   ├── Project-Status.md
│   ├── Completed-Tasks.md
│   ├── Pending-Tasks.md
│   └── Development-Log.md
│
├── 11_Development/
│   ├── Coding-Standards.md
│   ├── PHP-Guidelines.md
│   ├── CSS-Guidelines.md
│   ├── JavaScript-Guidelines.md
│   └── Troubleshooting.md
│
├── 12_Modules/
│   ├── Announcement-Bar/
│   ├── Navigation/
│   ├── Hero-Slider/
│   ├── Trust-Indicators/
│   ├── About/
│   ├── Services/
│   ├── Pricing/
│   ├── Why-Choose-Us/
│   ├── How-It-Works/
│   ├── Testimonials/
│   ├── FAQ/
│   ├── Final-CTA/
│   └── Footer/
│
├── 13_Deployment/
│   ├── Hosting-Requirements.md
│   ├── Server-Configuration.md
│   ├── Deployment-Guide.md
│   ├── Backup-Strategy.md
│   └── Maintenance-Guide.md
│
├── 14_Reports/
│   ├── Testing-Reports/
│   ├── Performance-Reports/
│   ├── Security-Reports/
│   └── Project-Reports/
│
└── 15_Archives/
    ├── Old-Prompts/
    ├── Old-Designs/
    ├── Deprecated-Documents/
    └── Previous-Versions/
```

## 2. Document Responsibilities

### 01_Business
Business identity, business model, target audience, service descriptions, pricing and revenue planning.

### 02_Requirements
All functional and non-functional requirements, user roles, service configuration, multilingual support and security requirements.

### 03_Architecture
Technical structure, routes, page composition, homepage sections, view architecture, asset handling and database design.

### 04_Design
Brand identity, colors, fonts, reusable components, Service Card design, responsive rules and original mockup references.

### 05_Prompts
The original 15 prompts must be preserved. Do not rewrite or replace them without recording a revision.

### 06_Setup
Local environment, WAMP, CodeIgniter, Tailwind and project installation instructions.

### 07_Project-Management
Development workflow, plans, milestones and change management.

### 08_Decisions
Approved business and technical decisions with dates and reasons.

### 09_Questions-Answers
Important project clarifications and answers.

### 10_Progress
Completed, pending and ongoing work.

### 11_Development
Coding conventions, PHP, CSS, JavaScript and troubleshooting guidance.

### 12_Modules
One documentation folder per homepage section. Each module should contain:
- Module-Documentation.md
- Design-Specification.md
- Functionality.md
- Testing.md

Only create these files when the corresponding details are known.

### 13_Deployment
Hosting, production configuration, deployment, backups and maintenance.

### 14_Reports
Testing, performance, security and project reports.

### 15_Archives
Superseded prompts, previous designs and obsolete documents.

## 3. Documentation Rules

1. Do not duplicate the same information in multiple documents.
2. Keep business requirements separate from technical implementation.
3. Keep visual design separate from functional requirements.
4. Treat Prompt 01 as the global frontend authority.
5. Treat Prompt 02 as the website architecture authority.
6. Treat Prompts 03–15 as individual section development instructions.
7. Keep the original mockup images unchanged.
8. Record conflicts between prompts and approved project decisions.
9. Mark proposed decisions separately from approved decisions.
10. Update README.md whenever the document structure changes.

## 4. Source of Truth

Use this priority when information conflicts:

1. Explicitly approved decisions by the project owner.
2. Approved project requirements.
3. Prompt 01 – Global Design and Development Rules.
4. Prompt 02 – Website Architecture.
5. Individual section prompts.
6. Mockup images as visual references.
7. Earlier draft documentation.

Mockups are visual references, not sources of business facts.

## 5. Documentation Status

The structure is a proposed master plan. Existing documents should be reviewed and reconciled before being marked final.

Do not create empty documentation files merely to fill folders.