# Vedic Insight – CodeIgniter 4 Setup Guide

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the setup and configuration requirements for CodeIgniter 4 in the Vedic Insight project.

CodeIgniter 4 will be used as the primary PHP backend framework.

The setup must provide a secure, maintainable foundation for:

- Website pages and layouts.
- User authentication.
- Admin Panel.
- Astrologer Dashboard.
- Customer Dashboard.
- Service management.
- Order management.
- Payment integration.
- Database operations.
- Multilingual functionality.

## 2. Technology Requirements

| Component | Requirement |
|---|---|
| Framework | CodeIgniter 4 |
| PHP | 8.2+ |
| Database | MySQL 8+ |
| Web Server | Apache through WAMP |
| Dependency Manager | Composer |
| Frontend CSS | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local OS | Windows |
| Version Control | Git |

Use a CodeIgniter 4 release compatible with the installed PHP version.

## 3. Prerequisites

Before installation, verify:

- WAMP is installed.
- Apache is running.
- PHP 8.2+ is available.
- MySQL 8+ is running.
- Required PHP extensions are enabled.
- Composer is installed.
- Git is installed.
- Project directory is available.

Verify PHP:

```powershell
php -v
```

Verify Composer:

```powershell
composer --version
```

Verify Git:

```powershell
git --version
```

## 4. CodeIgniter 4 Installation

### 4.1 Existing Project Check

The Vedic Insight project already uses CodeIgniter 4.

Therefore, do not create a second application or overwrite the existing project.

First verify the existing project root.

Expected project folder:

```text
Vedic-Insight-chatgpt/
```

### 4.2 Verify Existing Installation

Open PowerShell in the project root:

```powershell
Get-ChildItem
```

Check for:

- `app/`
- `public/`
- `system/` or the framework dependency under `vendor/`
- `writable/`
- `composer.json`
- `spark`

If these files and directories exist, verify the existing installation instead of reinstalling it.

### 4.3 Verify Dependencies

Run:

```powershell
composer install
```

This installs the dependencies defined in `composer.lock` when available.

Do not run `composer update` as a routine installation step because it may change dependency versions.

### 4.4 Verify CodeIgniter Version

Run:

```powershell
php spark --version
```

Record the actual installed framework version in the project setup notes.

## 5. Project Environment Configuration

CodeIgniter supports environment-specific configuration through the `.env` file.

### 5.1 Create or Verify `.env`

If the project contains `env` but does not contain `.env`, create a local copy.

PowerShell:

```powershell
Copy-Item env .env
```

Do not overwrite an existing `.env` file.

### 5.2 Development Environment

Configure:

```ini
CI_ENVIRONMENT = development
```

Development mode can display useful debugging information locally.

Production must use production mode and must not expose detailed errors.

### 5.3 Application Base URL

Configure the local application URL:

```ini
app.baseURL = 'http://localhost/project/vedic-insight-chatgpt/public/'
```

The value must match the actual local Apache configuration.

## 6. Database Configuration

### 6.1 Create Database

Recommended database name:

```text
vedic_insight
```

Recommended character set:

```text
utf8mb4
```

### 6.2 Configure Database Connection

Example `.env` configuration:

```ini
database.default.hostname = localhost
database.default.database = vedic_insight
database.default.username = your_local_db_user
database.default.password = your_local_db_password
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Replace the example credentials with actual local database credentials.

### 6.3 Database Security

- Do not use root credentials for normal application connections.
- Use a dedicated database user.
- Keep credentials out of Git.
- Use appropriate database permissions.
- Never expose database configuration publicly.

## 7. Important CodeIgniter Directories

| Directory | Purpose |
|---|---|
| `app/Config/` | Application configuration |
| `app/Controllers/` | Request handling |
| `app/Models/` | Database interaction |
| `app/Views/` | Application views |
| `app/Filters/` | Request filters and middleware-like controls |
| `app/Database/` | Migrations and seeders |
| `public/` | Public web entry point and assets |
| `writable/` | Logs, cache, sessions and temporary files |
| `vendor/` | Composer dependencies |
| `tests/` | Automated tests |

The actual project folder structure must follow the approved architecture documentation.

## 8. Apache Configuration

The web server should serve the CodeIgniter `public` directory.

Preferred structure:

```text
Project Root/
    app/
    public/
        index.php
    writable/
    vendor/
```

The browser must access the application through the public entry point.

Do not expose the project root directly.

### 8.1 URL Rewriting

Ensure Apache's `mod_rewrite` module is enabled.

Verify that the appropriate `.htaccess` rules are present in the public directory.

### 8.2 Apache Directory Permissions

Apache must be allowed to access the public directory and required application files.

The `writable` directory must have appropriate write permissions.

Avoid granting unnecessary write access to the entire project.

## 9. CodeIgniter Routing

Routes should be organized according to the approved website architecture.

Recommended route categories:

- Public website routes.
- Authentication routes.
- Admin routes.
- Astrologer routes.
- Customer routes.
- Service routes.
- Order routes.
- Payment routes.

Protected routes must use appropriate authentication and authorization filters.

Do not rely only on frontend visibility to protect routes.

## 10. Controllers

Controllers should handle incoming requests and coordinate application operations.

Requirements:

- Keep controllers focused.
- Validate incoming request data.
- Use models for database operations.
- Enforce authorization.
- Avoid placing complex business logic directly in views.
- Return appropriate responses.
- Handle errors safely.

## 11. Models and Database Operations

Models should manage database interactions.

Requirements:

- Use CodeIgniter's database tools.
- Validate model data.
- Protect against unsafe SQL construction.
- Use transactions for operations that require atomicity.
- Apply appropriate access restrictions.
- Avoid exposing sensitive records.
- Keep database logic organized.

## 12. Views and Frontend Integration

The website frontend must follow the approved architecture.

Important paths include:

```text
app/Views/website/
app/Views/website/layouts/main.php
app/Views/website/pages/home.php
app/Views/website/sections/
```

Requirements:

- Use PHP views for rendering.
- Keep shared layouts reusable.
- Keep homepage sections organized.
- Keep section-specific CSS and JavaScript inside the respective section view when required by the approved architecture.
- Keep global styling in designated global CSS files.
- Keep shared JavaScript functionality in designated global locations.
- Use Tailwind CSS v4 CLI for styling.
- Use Vanilla JavaScript for interactions.

## 13. Environment and Configuration Security

- Keep `.env` outside the public web root.
- Do not commit real secrets.
- Use separate development and production configuration.
- Protect encryption keys.
- Protect database credentials.
- Avoid exposing debug output in production.
- Use secure session configuration.
- Apply appropriate CSRF protection.

## 14. Writable Directory

CodeIgniter requires writable directories for application operations.

Important uses include:

- Logs.
- Cache.
- Sessions.
- Temporary files.
- Generated application data.

Requirements:

- Ensure Apache can write to required writable locations.
- Avoid exposing writable files publicly.
- Apply suitable permissions.
- Monitor disk usage.
- Do not delete active session or application files while the server is running.

## 15. Database Migrations and Seeders

Use CodeIgniter migrations to manage database structure.

Requirements:

- Maintain version-controlled migrations.
- Avoid manually changing production schemas without a migration plan.
- Use seeders for controlled initial or test data.
- Keep development and production data separate.
- Test migrations before deployment.

Useful commands:

```powershell
php spark migrate
```

```powershell
php spark migrate:status
```

Seeder execution should be performed only with the correct seeder and environment.

## 16. Application Testing

After setup, verify:

1. CodeIgniter version.
2. Application base URL.
3. Apache routing.
4. Database connection.
5. View rendering.
6. Static asset loading.
7. Writable directory access.
8. Error logging.
9. Session functionality.
10. Development environment configuration.

The application must load without PHP fatal errors or unresolved dependency errors.

## 17. Troubleshooting

### 17.1 Composer Dependency Error

Check:

- PHP version.
- Composer version.
- Required PHP extensions.
- `composer.json`.
- `composer.lock`.

Run:

```powershell
composer install
```

Do not delete dependency files as a first troubleshooting step.

### 17.2 Application Shows 404

Check:

- Apache rewrite module.
- `.htaccess`.
- Base URL.
- Route definitions.
- Apache document root.

### 17.3 Database Connection Error

Check:

- MySQL service.
- Database name.
- Credentials.
- Database port.
- PHP MySQL extension.

### 17.4 Permission Error

Check the permissions of the `writable` directory and ensure Apache can access the required files.

### 17.5 Debugging

During local development, inspect:

- Browser console.
- CodeIgniter logs.
- Apache error logs.
- PHP error logs.

Never expose detailed debugging information publicly in production.

## 18. Acceptance Criteria

The CodeIgniter setup will be accepted when:

- Existing CodeIgniter 4 installation is verified.
- Composer dependencies are installed.
- PHP version meets requirements.
- Application environment is configured.
- Database connection works.
- Apache serves the public directory.
- URL rewriting works.
- Application routes load correctly.
- Views render correctly.
- Writable directories work.
- Security configuration is appropriate.
- The application runs successfully through the local development URL.

## 19. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/06_Setup/Development-Environment.md`
- `docs/06_Setup/WAMP-Setup.md`
- `docs/06_Setup/TailwindCSS-Setup.md`
- `docs/06_Setup/Project-Installation.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/03_Architecture/Folder-Structure.md`
- `docs/02_Requirements/Security-Requirements.md`
- `docs/11_Development/Coding-Standards.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia