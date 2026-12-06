# Vedic Insight – Development Environment Setup

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the local development environment required to develop, test and maintain the Vedic Insight website.

The development environment must provide a consistent setup for PHP application development, database management, frontend styling and browser testing.

## 2. Technology Stack

| Technology | Required Version / Choice | Purpose |
|---|---|---|
| Operating System | Windows | Local development |
| Local Server | WAMP | Apache, PHP and MySQL environment |
| PHP | 8.2+ | Backend development |
| Framework | CodeIgniter 4 | Application framework |
| Database | MySQL 8+ | Data storage |
| CSS Framework | Tailwind CSS v4 | Frontend styling |
| CSS Build Tool | Tailwind CSS CLI | CSS compilation |
| JavaScript | Vanilla JavaScript | Frontend interactions |
| Package Manager | npm | Frontend dependencies |
| Browser | Modern Chromium-based browser | Testing |
| Version Control | Git | Source code management |
| Repository | GitHub | Remote source control |

Actual installed versions must be verified before development and documented.

## 3. Project Information

| Item | Value |
|---|---|
| Project Name | Vedic Insight |
| Brand Name | VedicInsight |
| Project Owner | TappIndia |
| Project Root Folder | `Vedic-Insight-chatgpt` |
| GitHub Organization | `TappIndia` |
| GitHub Repository | `https://github.com/TappIndia/vedic-inside-chatgpt` |
| Local Development URL | `http://localhost/project/vedic-insight-chatgpt/public/` |
| Website Domain | Not decided |

## 4. Required Software

The following software should be installed:

### 4.1 WAMP Server

WAMP provides:

- Apache web server.
- PHP runtime.
- MySQL database server.
- phpMyAdmin for database administration.

The installed PHP and MySQL versions must meet the project requirements.

### 4.2 PHP

Required minimum version: PHP 8.2.

Required PHP extensions should include the extensions recommended by CodeIgniter 4 and the selected application dependencies.

Common extensions include:

- intl
- mbstring
- json
- mysqlnd
- curl
- openssl
- xml
- dom
- fileinfo

The actual extension requirements must be verified against the installed CodeIgniter version and application packages.

### 4.3 Composer

Composer is required for PHP dependency management.

It will be used to:

- Install CodeIgniter dependencies.
- Manage PHP packages.
- Update dependencies.
- Maintain dependency definitions.

### 4.4 Node.js and npm

Node.js and npm are required for frontend tooling.

They will be used to:

- Install Tailwind CSS.
- Manage frontend dependencies.
- Run the Tailwind CSS build process.

### 4.5 Git

Git is required for source control.

The project must use Git for:

- Version tracking.
- Change history.
- Branch management.
- Collaboration.
- GitHub synchronization.

## 5. Development Directory Structure

The project must maintain a clear separation between application code, frontend source files, generated assets and public resources.

The approved architecture uses:

```text
Vedic-Insight-chatgpt/
│
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   │   └── website/
│   └── Config/
│
├── public/
│   └── assets/
│       └── website/
│
├── resources/
│   ├── css/
│   │   ├── website.css
│   │   └── theme.css
│   │
│   └── js/
│       └── website/
│
├── docs/
│
├── writable/
│
├── tests/
│
├── vendor/
│
├── node_modules/
│
├── .env
├── composer.json
├── package.json
└── README.md
```

This is a conceptual overview. The final directory structure must follow `docs/03_Architecture/Folder-Structure.md`.

## 6. Local Server Configuration

The application must run through the configured WAMP Apache server.

Current local development URL:

```text
http://localhost/project/vedic-insight-chatgpt/public/
```

Requirements:

- Apache must be running.
- The application must be accessible through the configured local URL.
- Apache must point to the CodeIgniter public directory.
- URL rewriting must be configured.
- PHP must use the required extensions.
- MySQL must be running.
- Development configuration must remain separate from production configuration.

For a production-quality setup, Apache's document root should point directly to the application's `public` directory wherever the hosting environment permits.

## 7. PHP and CodeIgniter Configuration

The backend must use CodeIgniter 4.

Requirements:

- Use PHP 8.2 or higher.
- Install dependencies using Composer.
- Maintain environment-specific configuration.
- Use CodeIgniter routing and controller conventions.
- Use models for database interaction.
- Use validation for incoming data.
- Keep application configuration outside publicly accessible directories.
- Keep writable directories properly configured.

Development environment:

```ini
CI_ENVIRONMENT = development
```

Production environment must use the appropriate production configuration and must not expose debugging information.

## 8. Database Configuration

The database must use MySQL 8+.

Requirements:

- Create a dedicated project database.
- Use UTF-8 compatible character encoding.
- Prefer `utf8mb4` for Hindi and other multilingual content.
- Use a dedicated database user with appropriate permissions.
- Do not use the MySQL root account for normal application connections.
- Keep database credentials in environment configuration.
- Maintain database migrations.
- Back up important development data when required.

Database name and credentials must be configured locally and must not be committed to Git.

## 9. Tailwind CSS v4 CLI Setup

Tailwind CSS v4 CLI will be used for frontend styling.

Requirements:

- Install Tailwind CSS through npm.
- Use the official Tailwind CSS v4 CLI package.
- Keep source CSS inside the approved resources directory.
- Compile generated CSS into the public assets directory.
- Configure source scanning for relevant PHP and JavaScript files.
- Do not use the Tailwind CDN in the production website.
- Keep the compiled CSS updated after source changes.

The CSS architecture must follow:

- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Design-Guidelines.md`

## 10. JavaScript Configuration

The frontend will use Vanilla JavaScript.

Requirements:

- Avoid unnecessary JavaScript frameworks.
- Organize shared functionality appropriately.
- Keep section-specific JavaScript inside its respective section view when required by the approved architecture.
- Keep global functionality in the designated global JavaScript location.
- Avoid unsafe dynamic HTML insertion.
- Ensure interactive features work on desktop, tablet and mobile.

## 11. Environment Variables

Sensitive and environment-specific values must be stored in the `.env` file.

Examples include:

- Application environment.
- Application base URL.
- Database host.
- Database name.
- Database username.
- Database password.
- Encryption key.
- Email configuration.
- Payment gateway credentials.

The `.env` file must:

- Remain outside the public web root.
- Never be committed with real credentials.
- Have appropriate access permissions.
- Be configured separately for development and production.

## 12. Development Workflow

The standard development workflow is:

1. Start WAMP services.
2. Confirm Apache and MySQL are running.
3. Open the project in the development environment.
4. Review the relevant project documentation.
5. Make the required code changes.
6. Run the Tailwind CSS build process.
7. Test the application in the browser.
8. Check responsive behavior.
9. Review browser and server errors.
10. Test relevant application functionality.
11. Review the changes.
12. Commit approved changes to Git.

## 13. Browser Testing

The website must be tested in modern browsers.

Testing should include:

- Desktop layout.
- Tablet layout.
- Mobile layout.
- Navigation.
- Forms.
- Buttons and links.
- Theme switching.
- Language switching.
- Service cards.
- Responsive behavior.
- Browser console errors.

The initial development environment may use Chrome or another Chromium-based browser, but compatibility should be checked in other supported browsers before launch.

## 14. Git and GitHub Configuration

The project must use Git for version control.

Repository:

`https://github.com/TappIndia/vedic-inside-chatgpt`

Requirements:

- Commit meaningful changes.
- Use descriptive commit messages.
- Do not commit `.env`.
- Do not commit private credentials.
- Avoid committing unnecessary generated files.
- Maintain appropriate `.gitignore` rules.
- Keep the remote repository synchronized.
- Review changes before pushing.

## 15. Development Security

The local development environment must follow security practices.

Requirements:

- Never use real production credentials in source code.
- Protect database credentials.
- Do not expose private configuration files.
- Keep dependencies updated.
- Avoid unnecessary public access to the local server.
- Use test data where possible.
- Do not upload sensitive customer data to development environments unnecessarily.

## 16. Development Environment Verification

Before starting development, verify the following:

| Component | Expected Result |
|---|---|
| WAMP | Running |
| Apache | Running |
| PHP | Version 8.2+ |
| MySQL | Version 8+ |
| Composer | Available |
| Node.js | Installed |
| npm | Available |
| CodeIgniter | Application runs |
| Tailwind CSS CLI | Compiles CSS |
| Git | Available |
| GitHub Remote | Configured |
| Local URL | Accessible |
| Database Connection | Successful |

Record the actual installed software versions in the project setup notes.

## 17. Acceptance Criteria

The development environment will be accepted when:

- WAMP runs successfully.
- Apache serves the CodeIgniter application.
- PHP meets the minimum version requirement.
- MySQL connection works.
- Composer dependencies are installed.
- Tailwind CSS v4 CLI compiles successfully.
- Vanilla JavaScript functions correctly.
- The local development URL works.
- Git is configured.
- Environment variables are protected.
- The application can be tested in a browser.

## 18. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Folder-Structure.md`
- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/06_Setup/Documentation-Folder-Setup.md`
- `docs/06_Setup/WAMP-Setup.md`
- `docs/06_Setup/CodeIgniter-Setup.md`
- `docs/06_Setup/TailwindCSS-Setup.md`
- `docs/06_Setup/Project-Installation.md`
- `docs/11_Development/Coding-Standards.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia