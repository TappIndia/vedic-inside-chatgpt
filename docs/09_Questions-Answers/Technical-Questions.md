# Vedic Insight – Technical Questions & Answers

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Active Reference

---

## 1. Purpose

This document records technical questions, clarifications, and approved answers related to the Vedic Insight application.

It serves as a technical reference for development, architecture, configuration, integrations, and maintenance.

## 2. Technology Stack

### Q1. Which backend framework is used?

**Answer:** CodeIgniter 4.

### Q2. Which PHP version is required?

**Answer:** PHP 8.2 or higher.

### Q3. Which database is planned?

**Answer:** MySQL 8 or higher.

### Q4. Which CSS framework is used?

**Answer:** Tailwind CSS v4 through its CLI build process.

### Q5. Which JavaScript approach is used?

**Answer:** Vanilla JavaScript. Avoid adding frontend frameworks unless separately approved.

### Q6. Which local development environment is used?

**Answer:** WAMP Server.

### Q7. Which dependency managers are used?

**Answer:**
- Composer for PHP dependencies.
- npm for frontend tooling and dependencies.

## 3. Application Architecture

### Q8. Where are website views located?

**Answer:** The approved website view structure uses:

```text
app/Views/website/
├── layouts/
│   └── main.php
├── pages/
│   └── home.php
└── sections/
```

### Q9. Where are global CSS files located?

**Answer:** The approved architecture includes:

```text
resources/css/
├── website.css
└── theme.css
```

### Q10. Where are JavaScript files located?

**Answer:** The approved architecture uses:

```text
resources/js/website/
```

### Q11. Where are public website assets stored?

**Answer:** Under:

```text
public/assets/website/
```

### Q12. Should every homepage section have a separate CSS file?

**Answer:** No. Section-specific CSS and JavaScript should remain inside the relevant section view when required by the approved architecture. Shared styles and functionality belong in designated global files.

### Q13. Should sections be developed independently?

**Answer:** Yes. Each section should be developed and reviewed independently before homepage integration.

## 4. Database and Configuration

### Q14. How should database changes be managed?

**Answer:** Use CodeIgniter migrations for schema changes and reviewed seeders for initial or reference data.

### Q15. Where should database credentials be stored?

**Answer:** In the local `.env` file or approved environment configuration. Never commit real credentials to Git.

### Q16. Should configurable website content be hardcoded?

**Answer:** No. Content that administrators need to manage should use the approved database-driven configuration approach.

### Q17. How should service cards be configured?

**Answer:** Through a dynamic service catalog and reusable card component, using global defaults and per-card overrides.

## 5. Theme and Frontend

### Q18. How will centralized theme switching work?

**Answer:** Use CSS variables and a root `data-theme` attribute. The active theme should be controlled through the approved website settings system.

### Q19. Should colors be hardcoded inside every section?

**Answer:** No. Theme-dependent values should use shared CSS variables.

### Q20. How should responsive layouts be handled?

**Answer:** Follow the approved responsive design guidelines for desktop, tablet, and mobile.

### Q21. How should animations be implemented?

**Answer:** Use approved CSS and Vanilla JavaScript interactions. Respect reduced-motion preferences and avoid unnecessary animation.

## 6. Security and Access

### Q22. How should user access be controlled?

**Answer:** Use server-side authentication and role-based authorization for Admin, Astrologer, and Customer.

### Q23. Should frontend visibility alone protect restricted pages?

**Answer:** No. All protected routes and operations must enforce permissions on the server.

### Q24. How should user input be handled?

**Answer:** Validate input on the server, use safe database operations, and escape output appropriately.

### Q25. Should payment card details be stored in the application database?

**Answer:** Do not store raw card details. Use the approved payment gateway's secure payment flow.

## 7. Integrations

### Q26. Which payment gateway will be used?

**Answer:** Not finalized. The provider must be selected and documented before integration.

### Q27. How should payment status be verified?

**Answer:** Through secure server-side verification using the gateway's approved API, signature verification, or webhook mechanism.

### Q28. Which notification provider will be used?

**Answer:** Not finalized. Email, SMS, or other notification providers will be selected separately.

## 8. Development and Testing

### Q29. How should the project be tested locally?

**Answer:** Use the configured WAMP environment and CodeIgniter development tools. Verify routes, database operations, assets, browser behavior, and logs.

### Q30. Should production use the CodeIgniter development server?

**Answer:** No. Use an appropriate production web server configuration.

### Q31. How should PHP errors be investigated?

**Answer:** Review CodeIgniter logs, PHP logs, and the active environment configuration. Do not expose detailed errors to production visitors.

### Q32. How should CSS and JavaScript builds be verified?

**Answer:** Run the approved npm build command and verify that generated assets load correctly from the public directory.

## 9. Pending Technical Decisions

The following details remain to be finalized:

| Item | Status |
|---|---|
| Production hosting provider | Pending |
| Production domain | Pending |
| Payment gateway provider | Pending |
| Email/SMS provider | Pending |
| Production server configuration | Pending |
| Automated deployment method | Pending |
| Backup storage provider | Pending |
| Monitoring solution | Pending |

Do not assume a pending option is approved.

## 10. Adding New Technical Questions

Use this template:

```markdown
### Q33. Question title?

**Answer:** Approved technical answer.

**Status:** Open / Answered / Pending Approval

**Related Document:** Path/to/document.md
```

Use sequential numbering.

For significant technical decisions, also create a record in:

`docs/08_Decisions/Decision-Log.md`

## 11. Related Documentation

- `03_Architecture/System-Architecture.md`
- `03_Architecture/Database-Architecture.md`
- `03_Architecture/View-File-Architecture.md`
- `03_Architecture/CSS-JavaScript-Architecture.md`
- `03_Architecture/Asset-and-Image-Architecture.md`
- `06_Setup/Development-Environment.md`
- `06_Setup/CodeIgniter-Setup.md`
- `06_Setup/TailwindCSS-Setup.md`
- `11_Development/Coding-Standards.md`
- `11_Development/PHP-Guidelines.md`
- `11_Development/CSS-Guidelines.md`
- `11_Development/JavaScript-Guidelines.md`

---

**Document End**