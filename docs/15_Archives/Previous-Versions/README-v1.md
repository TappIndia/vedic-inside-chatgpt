# Vedic Insight – Documentation Directory Structure

**Project:** Vedic Insight  
**Technology:** CodeIgniter, Tailwind CSS, WAMP Server  
**Documentation Format:** Markdown (.md)  
**Root Directory:** `Vedic-Insight/docs/`

---

## 1. Documentation Directory Hierarchy

```text
Vedic-Insight/
│
├── application/
├── system/
├── public/
│
├── docs/
│   │
│   ├── 01_Business/
│   │
│   ├── 02_Requirements/
│   │
│   ├── 03_Architecture/
│   │
│   ├── 04_Design/
│   │
│   ├── 05_Prompts/
│   │
│   ├── 06_Setup/
│   │
│   ├── 07_Project-Management/
│   │
│   ├── 08_Decisions/
│   │
│   ├── 09_Questions-Answers/
│   │
│   ├── 10_Progress/
│   │
│   ├── 11_Development/
│   │
│   ├── 12_Modules/
│   │
│   ├── 13_Deployment/
│   │
│   ├── 14_Reports/
│   │
│   ├── 15_Archives/
│   │
│   └── README.md
│
└── README.md
```

---

## 2. Directory Purpose and Usage

| No. | Directory | Purpose | Data / Documents Stored |
|---|---|---|---|
| 01 | Business | Business planning and strategy | Business model, target audience, services, pricing, revenue model |
| 02 | Requirements | Project requirements | Functional requirements, non-functional requirements, user requirements |
| 03 | Architecture | Technical architecture and website structure | System architecture, page structure, layouts, database design, folder structure |
| 04 | Design | UI/UX and visual design | Mockups, wireframes, color palette, typography, design guidelines |
| 05 | Prompts | Master AI prompts | All 15 prompts, prompt revisions, prompt instructions |
| 06 | Setup | Development environment configuration | WAMP setup, CodeIgniter installation, Tailwind CSS setup, installation guides |
| 07 | Project-Management | Project planning and management | Project plans, task lists, timelines, milestones, task tracking |
| 08 | Decisions | Important project decisions | Technical decisions, business decisions, change decisions, decision logs |
| 09 | Questions-Answers | Project-related discussions | Questions, answers, clarifications, technical explanations |
| 10 | Progress | Development progress tracking | Completed tasks, pending tasks, daily progress, milestones |
| 11 | Development | Coding and development guidelines | Coding standards, technical notes, development practices |
| 12 | Modules | Individual website sections and modules | Module specifications, functionality, CSS/JS details, integration notes |
| 13 | Deployment | Production deployment | Hosting configuration, server setup, deployment procedures, backup procedures |
| 14 | Reports | Project reports and analysis | Testing reports, performance reports, security reports, audit reports |
| 15 | Archives | Historical and obsolete documents | Old prompts, previous designs, deprecated documents, outdated plans |

---

## 3. Recommended Internal Directory Structure

### 01_Business

```text
01_Business/
├── Business-Plan.md
├── Business-Model.md
├── Target-Audience.md
├── Services.md
├── Pricing-Strategy.md
└── Revenue-Model.md
```

### 02_Requirements

```text
02_Requirements/
├── Project-Requirements.md
├── Functional-Requirements.md
├── Non-Functional-Requirements.md
├── User-Requirements.md
└── Feature-List.md
```

### 03_Architecture

```text
03_Architecture/
├── System-Architecture.md
├── Website-Pages.md
├── Layout-Structure.md
├── Database-Architecture.md
├── Folder-Structure.md
└── Technical-Architecture.md
```

### 04_Design

```text
04_Design/
├── Design-Guidelines.md
├── Color-Palette.md
├── Typography.md
├── UI-Components.md
├── Wireframes/
└── Mockups/
```

### 05_Prompts

```text
05_Prompts/
├── Prompt-01_Global-Settings.md
├── Prompt-02_Architecture.md
├── Prompt-03_Announcement-Bar.md
├── Prompt-04.md
├── Prompt-05.md
├── Prompt-06.md
├── Prompt-07.md
├── Prompt-08.md
├── Prompt-09.md
├── Prompt-10.md
├── Prompt-11.md
├── Prompt-12.md
├── Prompt-13.md
├── Prompt-14.md
└── Prompt-15.md
```

### 06_Setup

```text
06_Setup/
├── Development-Environment.md
├── WAMP-Installation.md
├── CodeIgniter-Setup.md
├── TailwindCSS-Setup.md
└── Project-Installation.md
```

### 07_Project-Management

```text
07_Project-Management/
├── Project-Plan.md
├── Project-Timeline.md
├── Milestones.md
├── Task-Management.md
└── Change-Management.md
```

### 08_Decisions

```text
08_Decisions/
├── Decision-Log.md
└── Technical-Decisions/
```

### 09_Questions-Answers

```text
09_Questions-Answers/
├── General-Questions.md
├── Technical-Questions.md
├── Design-Questions.md
└── Business-Questions.md
```

### 10_Progress

```text
10_Progress/
├── Project-Status.md
├── Completed-Tasks.md
├── Pending-Tasks.md
├── Development-Log.md
└── Milestone-Tracking.md
```

### 11_Development

```text
11_Development/
├── Coding-Standards.md
├── Naming-Conventions.md
├── CSS-Guidelines.md
├── JavaScript-Guidelines.md
├── PHP-Guidelines.md
└── Troubleshooting.md
```

### 12_Modules

```text
12_Modules/
├── Announcement-Bar/
│   ├── Module-Documentation.md
│   └── Testing.md
│
├── Header/
│   ├── Module-Documentation.md
│   └── Testing.md
│
├── Hero-Section/
│   ├── Module-Documentation.md
│   └── Testing.md
│
└── Other-Modules/
```

### 13_Deployment

```text
13_Deployment/
├── Hosting-Requirements.md
├── Server-Configuration.md
├── Deployment-Guide.md
├── Backup-Strategy.md
└── Maintenance-Guide.md
```

### 14_Reports

```text
14_Reports/
├── Testing-Reports/
├── Performance-Reports/
├── Security-Reports/
└── Project-Reports/
```

### 15_Archives

```text
15_Archives/
├── Old-Prompts/
├── Old-Designs/
├── Deprecated-Documents/
└── Previous-Versions/
```

---

## 4. Documentation Management Rules

1. All project documentation must be maintained in Markdown (`.md`) format wherever practical.
2. Every directory must contain documents relevant to its defined purpose.
3. All 15 master prompts must be maintained in the `05_Prompts` directory.
4. Every website module must have its own documentation under `12_Modules`.
5. Module-specific CSS and JavaScript implementation details must be documented with their respective modules.
6. Important technical and business decisions must be recorded in `08_Decisions`.
7. Project progress must be updated in `10_Progress`.
8. Outdated documents must be moved to `15_Archives` instead of being permanently deleted.
9. Documentation must be updated whenever an important project requirement, architecture, or implementation changes.
10. The `docs/README.md` file will act as the main index for all project documentation.

---

## 5. Directory Naming Convention

- Use two-digit numbering for all main documentation directories.
- Use descriptive English names.
- Use hyphens (`-`) between words.
- Use consistent Markdown filenames.
- Maintain the original directory numbering throughout the project.

**Example:** `03_Architecture/System-Architecture.md`

---

## 6. Documentation Priority and Workflow

The recommended documentation sequence is:

1. Business planning
2. Requirements definition
3. Architecture planning
4. Design documentation
5. Master prompt documentation
6. Development environment setup
7. Project management
8. Decision recording
9. Questions and answers
10. Progress tracking
11. Development documentation
12. Module documentation
13. Deployment documentation
14. Reports
15. Archives

---

**Document Status:** Initial Structure  
**Project:** Vedic Insight  
**Version:** 1.0  
**File:** `docs/README.md`