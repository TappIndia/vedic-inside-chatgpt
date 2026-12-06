# Folder Structure

**Project:** Vedic Insight  
**Project Root:** `Vedic-Insight-chatgpt`  
**Document Version:** 1.0  
**Status:** Proposed — Pending Existing Project Verification  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the proposed directory and file structure for the Vedic Insight project.

The project uses:

- CodeIgniter 4
- PHP 8.2+
- MySQL 8+
- Tailwind CSS v4 CLI
- Vanilla JavaScript
- WAMP for local development

The objectives are to:

- Keep application code organized.
- Separate backend, frontend and public assets.
- Follow CodeIgniter 4 conventions.
- Keep homepage sections modular.
- Maintain the approved CSS and JavaScript architecture.
- Organize documentation separately from application code.
- Support future Admin Panel, Astrologer and Customer functionality.

**Important:** This is the target architecture. Before modifying the existing project, inspect its current structure and preserve working files and configurations. Do not replace an existing CodeIgniter installation blindly.

## 2. Project Root Structure

```text
Vedic-Insight-chatgpt/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Database/
│   ├── Filters/
│   ├── Helpers/
│   ├── Language/
│   ├── Libraries/
│   ├── Models/
│   ├── ThirdParty/
│   └── Views/
│
├── public/
│   ├── assets/
│   │   └── website/
│   │       ├── images/
│   │       ├── icons/
│   │       ├── fonts/
│   │       └── vendor/
│   ├── index.php
│   └── robots.txt
│
├── resources/
│   ├── css/
│   │   ├── website.css
│   │   └── theme.css
│   │
│   └── js/
│       └── website/
│
├── tests/
│
├── writable/
│
├── vendor/
│
├── docs/
│
├── .env
├── .gitignore
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── spark
```

Some files and directories may already exist in the CodeIgniter installation. Keep the framework's required structure and add project-specific directories only where needed.

## 3. Application Directory

The `app/` directory contains the main CodeIgniter application.

### 3.1 Config

```text
app/Config/
├── App.php
├── Autoload.php
├── Database.php
├── Filters.php
├── Routes.php
└── ...
```

Responsibilities:

- Application configuration.
- Database connection settings.
- Routing.
- Filters and middleware configuration.
- Security-related configuration.
- Localization configuration.

Keep environment-specific credentials in `.env` rather than committing secrets into configuration files.

### 3.2 Controllers

Proposed organization:

```text
app/Controllers/
├── Website/
│   ├── Home.php
│   ├── Services.php
│   ├── Pricing.php
│   └── Contact.php
│
├── Admin/
│   ├── Dashboard.php
│   ├── Services.php
│   ├── Pricing.php
│   ├── Orders.php
│   ├── Users.php
│   └── Settings.php
│
├── Astrologer/
│   ├── Dashboard.php
│   ├── Orders.php
│   └── Profile.php
│
└── Customer/
    ├── Dashboard.php
    ├── Orders.php
    └── Profile.php
```

Responsibilities:

- Receive HTTP requests.
- Validate request data.
- Apply authorization rules.
- Call appropriate models or services.
- Return views or responses.

Keep business logic out of controllers wherever practical.

The actual controller list will evolve as modules are implemented.

### 3.3 Models

Proposed organization:

```text
app/Models/
├── UserModel.php
├── RoleModel.php
├── PermissionModel.php
├── ServiceModel.php
├── ServiceCategoryModel.php
├── ServiceCardSettingModel.php
├── PricingPlanModel.php
├── ServiceOrderModel.php
├── AstrologyRequestModel.php
├── PaymentTransactionModel.php
├── WebsiteSettingModel.php
├── ThemeModel.php
├── NotificationModel.php
└── AuditLogModel.php
```

Responsibilities:

- Database interaction.
- Data retrieval and persistence.
- Model-level validation where appropriate.
- Reusable database operations.

Use clear model names and keep each model focused on its data responsibility.

### 3.4 Views

The frontend views must follow the approved architecture.

```text
app/Views/
└── website/
    ├── layouts/
    │   └── main.php
    │
    ├── pages/
    │   ├── home.php
    │   ├── services.php
    │   ├── pricing.php
    │   └── contact.php
    │
    └── sections/
        ├── announcement_bar.php
        ├── navigation.php
        ├── hero_slider.php
        ├── trust_indicators.php
        ├── about.php
        ├── services.php
        ├── pricing.php
        ├── why_choose_us.php
        ├── how_it_works.php
        ├── testimonials.php
        ├── faq.php
        ├── final_cta.php
        └── footer.php
```

Admin, Astrologer and Customer views should be organized separately when those interfaces are implemented.

Example:

```text
app/Views/
├── website/
├── admin/
├── astrologer/
└── customer/
```

## 4. Homepage Section Architecture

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

Each section must have its own PHP view file.

The homepage page view is responsible for assembling the sections in the approved order.

Section-specific styling and scripts must remain inside their respective section PHP view files.

Do not create separate CSS or JavaScript files for individual homepage sections.

## 5. CSS Directory

```text
resources/
└── css/
    ├── website.css
    └── theme.css
```

### website.css

Responsibilities:

- Tailwind CSS v4 entry point.
- Global website styling.
- Shared components.
- Global utilities and base styles.

### theme.css

Responsibilities:

- CSS custom properties.
- Theme color tokens.
- Theme-specific variables.
- Shared design tokens.

The exact Tailwind import and build configuration must be verified against the installed project setup.

## 6. JavaScript Directory

```text
resources/
└── js/
    └── website/
```

This directory is reserved for global and reusable website JavaScript.

Examples of shared functionality:

- Common navigation behavior.
- Shared accessibility utilities.
- Reusable form functionality.
- Website-wide interactions.

Section-specific scripts must remain inside their respective PHP section views.

Page-specific scripts must remain with their corresponding page views.

## 7. Public Assets Directory

```text
public/
└── assets/
    └── website/
        ├── images/
        │   ├── brand/
        │   │   ├── logos/
        │   │   └── favicon/
        │   │
        │   ├── homepage/
        │   │   ├── hero/
        │   │   ├── about/
        │   │   ├── trust-indicators/
        │   │   ├── why-choose-us/
        │   │   ├── how-it-works/
        │   │   ├── testimonials/
        │   │   └── cta/
        │   │
        │   ├── services/
        │   │   ├── icons/
        │   │   └── featured/
        │   │
        │   ├── decorative/
        │   │   ├── mandala/
        │   │   ├── zodiac/
        │   │   └── patterns/
        │   │
        │   └── placeholders/
        │
        ├── icons/
        │   ├── ui/
        │   ├── social/
        │   └── zodiac/
        │
        ├── fonts/
        └── vendor/
```

Responsibilities:

- Store public website images.
- Store logos and brand assets.
- Store icons and decorative graphics.
- Store approved local font files.
- Store required third-party frontend assets.

Original mockup files must remain in `docs/04_Design/mockup/`, not be mixed with production assets.

## 8. Database Directory

CodeIgniter database files should follow framework conventions.

```text
app/
└── Database/
    ├── Migrations/
    └── Seeds/
```

Responsibilities:

**Migrations**

- Create and modify database tables.
- Manage schema changes.
- Maintain version-controlled database structure.

**Seeds**

- Insert approved initial records.
- Set up default roles and permissions.
- Insert initial service catalog records.
- Create default website settings.
- Insert approved theme presets.

Use CodeIgniter migration and seeder conventions.

## 9. Other CodeIgniter Directories

### Filters

```text
app/Filters/
```

Responsibilities:

- Authentication checks.
- Role and permission checks.
- Request filtering.
- Security-related request handling.

### Helpers

```text
app/Helpers/
```

Responsibilities:

- Small reusable helper functions.
- Common formatting and utility operations.

### Libraries

```text
app/Libraries/
```

Responsibilities:

- Reusable application-level services.
- Integrations and specialized processing.

### Language

```text
app/Language/
```

Responsibilities:

- Framework language resources.
- Application localization files where appropriate.

Follow CodeIgniter conventions and avoid unnecessary custom directories.

## 10. Documentation Directory

The project documentation remains in the root `docs/` directory.

```text
docs/
├── README.md
├── Documentation-Master-Plan.md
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

Documentation must remain separate from application source code.

Original prompts and mockups must be preserved according to `Documentation-Master-Plan.md`.

## 11. Environment and Configuration Files

Important root-level files include:

| File | Responsibility |
|---|---|
| `.env` | Environment-specific configuration |
| `.gitignore` | Git exclusions |
| `composer.json` | PHP dependencies |
| `composer.lock` | Locked PHP dependencies |
| `package.json` | Frontend dependencies and scripts |
| `package-lock.json` | Locked frontend dependencies |
| `spark` | CodeIgniter CLI |

Do not commit production credentials, API secrets or database passwords.

Keep `.env` excluded from Git and maintain a safe example configuration file where appropriate.

## 12. Writable Directory

The CodeIgniter `writable/` directory is used for runtime-generated files.

Typical contents include:

```text
writable/
├── cache/
├── logs/
├── session/
└── uploads/
```

The exact contents depend on the CodeIgniter configuration.

Requirements:

- Ensure the web server has appropriate write permissions.
- Prevent direct public access to private uploads.
- Do not store application source code here.
- Define retention and cleanup policies for generated files.
- Back up important uploaded files separately.

## 13. Vendor Directory

The `vendor/` directory contains Composer-managed PHP dependencies.

Rules:

- Do not manually edit vendor files.
- Manage PHP dependencies through Composer.
- Keep `composer.lock` under version control.
- Deploy dependencies according to the approved deployment process.

## 14. Build Output and Generated Files

Tailwind CSS output must be stored in the project's approved public asset location.

The final generated CSS path and build scripts must be confirmed from the existing `package.json` and Tailwind configuration.

Do not assume or introduce a second build system unnecessarily.

Generated files should be handled consistently in development, Git and production deployment.

## 15. File Naming Conventions

### PHP Files

Follow CodeIgniter naming conventions for classes and files.

Examples:

```text
Home.php
ServiceModel.php
WebsiteSettingModel.php
```

For view files, use lowercase snake_case:

```text
home.php
hero_slider.php
trust_indicators.php
service_card.php
```

### CSS and JavaScript

Use descriptive lowercase filenames:

```text
website.css
theme.css
```

Global JavaScript files should use descriptive names that identify their responsibility.

### Assets

Use lowercase hyphen-separated names:

```text
logo-header.png
hero-slide-01.webp
service-birth-chart.webp
mandala-decoration.svg
```

## 16. Architecture Rules

The following rules are mandatory:

1. Follow CodeIgniter 4 application conventions.
2. Keep backend controllers, models and views organized by responsibility.
3. Keep website, admin, astrologer and customer interfaces separate.
4. Maintain one reusable main website layout.
5. Keep homepage sections in individual PHP view files.
6. Preserve the approved homepage section order.
7. Keep section-specific CSS inside the corresponding section view.
8. Keep section-specific JavaScript inside the corresponding section view.
9. Do not create separate CSS or JavaScript files for individual homepage sections.
10. Keep global CSS centralized.
11. Keep global JavaScript centralized.
12. Keep theme variables centralized.
13. Use one root-level theme identifier for website-wide theme switching.
14. Keep production assets under the public asset directory.
15. Keep original mockups and documentation under `docs/`.
16. Never expose private application files or environment credentials publicly.
17. Verify the existing project structure before making architectural changes.

## 17. Existing Project Verification Checklist

Before applying this target structure, inspect:

- [ ] Current CodeIgniter 4 installation.
- [ ] Existing `app/` structure.
- [ ] Existing controllers, models and views.
- [ ] Current `public/` directory.
- [ ] Current Tailwind CSS installation.
- [ ] Existing CSS and JavaScript files.
- [ ] Existing asset directories.
- [ ] Current `package.json` scripts.
- [ ] Current Composer dependencies.
- [ ] Existing environment configuration.
- [ ] Current database migrations and seeds.
- [ ] Git tracking and ignored files.

Preserve existing working functionality. Move or rename files only after checking all references and dependencies.

## 18. Related Documentation

- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/03_Architecture/Homepage-Layout-and-Section-Order.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/03_Architecture/Asset-and-Image-Architecture.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/03_Architecture/Folder-Structure.md`
- `docs/06_Setup/CodeIgniter-Setup.md`
- `docs/06_Setup/TailwindCSS-Setup.md`

---

**Document Status:** Proposed Project Folder Architecture  
**Version:** 1.0