# Vedic Insight – Project Installation Guide

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Development Guide

---

## 1. Purpose

This document explains how to configure, install, and run the existing Vedic Insight project in a local Windows development environment.

The project uses:

- CodeIgniter 4
- PHP 8.2 or higher
- MySQL 8 or higher
- WAMP Server
- Composer
- Tailwind CSS v4 CLI
- Vanilla JavaScript

**Important:** Vedic Insight is an existing CodeIgniter 4 project. Do not create a fresh CodeIgniter project over the existing project or overwrite its files during installation.

## 2. Project Information

| Setting | Value |
|---|---|
| Project name | Vedic Insight |
| Project root folder | `Vedic-Insight-chatgpt` |
| Local URL | `http://localhost/project/vedic-insight-chatgpt/public/` |
| Framework | CodeIgniter 4 |
| PHP | 8.2+ |
| Database | MySQL 8+ |
| Frontend CSS | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local server | WAMP |

The actual project directory may differ depending on the local WAMP installation. Update commands and paths accordingly.

## 3. Prerequisites

Before installation, verify the following tools are available.

### 3.1 WAMP Server

- WAMP Server is installed and running.
- Apache service is running.
- MySQL service is running.
- PHP version is 8.2 or higher.
- Required PHP extensions are enabled.

### 3.2 Composer

Check Composer:

```powershell
composer --version
```

### 3.3 PHP

Check PHP:

```powershell
php -v
```

Check loaded extensions:

```powershell
php -m
```

Important extensions include:

- `intl`
- `mbstring`
- `mysqli`
- `mysqlnd`
- `curl`
- `json`
- `openssl`
- `pdo`
- `pdo_mysql`
- `xml`
- `zip`

Enable missing extensions through the active WAMP PHP configuration.

### 3.4 Node.js and npm

Check:

```powershell
node -v
npm -v
```

Use a supported Node.js LTS release compatible with the installed Tailwind CSS v4 tooling.

## 4. Verify the Existing Project

Open PowerShell and navigate to the project root.

```powershell
Set-Location "C:\wamp64\www\project\vedic-insight-chatgpt"
```

Adjust the path if the project is stored elsewhere.

Verify important files:

```powershell
Get-ChildItem
```

Expected CodeIgniter project items include:

```text
app/
public/
system/
writable/
tests/
vendor/
.env
composer.json
spark
```

Some files or folders may not exist yet. Do not create or overwrite them blindly; first check the existing project structure and Git history.

## 5. Install PHP Dependencies

From the project root:

```powershell
composer install
```

This installs dependencies defined in `composer.json` and `composer.lock`.

If `composer.lock` exists, retain it to keep dependency versions consistent.

Verify CodeIgniter:

```powershell
php spark
```

The command should display the available CodeIgniter CLI commands.

Do not use `composer update` as a routine installation command because it may change dependency versions.

## 6. Configure Environment

### 6.1 Prepare the Environment File

Check whether `.env` exists in the project root.

If only `env` exists, create a local copy:

```powershell
Copy-Item env .env
```

If `.env` already exists, do not overwrite it.

### 6.2 Configure Application Settings

Open `.env` and configure:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/project/vedic-insight-chatgpt/public/'
```

Use the exact local URL configured for the project.

### 6.3 Configure Database Settings

Update the database section in `.env`:

```ini
database.default.hostname = localhost
database.default.database = vedic_insight
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

These are example local settings. Use the actual database name, username, password, and port configured in WAMP.

**Security:** Never commit `.env` or real database credentials to GitHub.

## 7. Create the Database

1. Start WAMP.
2. Confirm MySQL is running.
3. Open phpMyAdmin.
4. Create a database named `vedic_insight`.
5. Select a suitable `utf8mb4` character set and collation.
6. Confirm the database credentials match `.env`.

Do not import an unrelated or outdated database dump.

## 8. Configure Writable Permissions

CodeIgniter needs write access to its `writable` directory.

Important directories include:

```text
writable/
├── cache/
├── logs/
├── session/
└── uploads/
```

On Windows, verify that the Apache/PHP process can write to these directories.

Do not grant broad permissions to the entire project directory unnecessarily.

## 9. Configure Tailwind CSS v4

Follow the separate `TailwindCSS-Setup.md` guide for the complete Tailwind installation and build configuration.

The installation should:

1. Verify the existing `package.json`.
2. Install the required Tailwind CSS v4 dependencies.
3. Configure the CLI build command.
4. Use the project's approved CSS entry point.
5. Generate the production CSS in the approved public asset location.

Do not install Tailwind CSS v3 or replace an existing working configuration without an approved reason.

## 10. Database Migrations and Seeders

After confirming database configuration, inspect the existing migrations:

```powershell
php spark migrate:status
```

Run migrations only when the project is ready and the database is correct:

```powershell
php spark migrate
```

Run seeders only when the required seeder classes exist and their data has been reviewed:

```powershell
php spark db:seed SeederName
```

Do not run destructive database commands against an existing database without a verified backup.

## 11. Start and Verify the Website

### 11.1 Using WAMP

1. Start Apache and MySQL.
2. Confirm the project is accessible through the configured local URL.
3. Open:

`http://localhost/project/vedic-insight-chatgpt/public/`

### 11.2 Using CodeIgniter Development Server

Alternatively, from the project root:

```powershell
php spark serve
```

Open the local URL displayed by the command.

Use this only for local development, not production hosting.

### 11.3 Verify Important Features

- Homepage loads without PHP errors.
- CodeIgniter routes work.
- Database connection succeeds.
- CSS loads correctly.
- JavaScript loads correctly.
- Images and other assets load.
- Tailwind styles appear correctly.
- Application logs do not show unexpected errors.

## 12. Git Configuration

Check Git:

```powershell
git status
```

Verify that sensitive and generated files are excluded where appropriate.

The `.gitignore` should protect:

- `.env`
- `vendor/` when dependencies are managed through Composer
- `node_modules/`
- Temporary files
- Logs and local runtime data
- Local database backups containing private data

Review the existing `.gitignore` before changing it.

Do not commit passwords, API keys, payment credentials, or customer information.

## 13. Common Installation Problems

| Problem | Suggested check |
|---|---|
| Composer command not found | Verify Composer installation and PATH |
| PHP command not found | Verify active WAMP PHP path |
| Missing PHP extension | Enable the extension in WAMP |
| Database connection failed | Check MySQL status and `.env` credentials |
| 404 error | Check Apache configuration, project path, and routes |
| CSS not loading | Check Tailwind build output and asset URL |
| JavaScript not loading | Check script path and browser console |
| Permission error | Check `writable/` directory permissions |
| Blank page | Check CodeIgniter logs and PHP error logs |

## 14. Security Checklist

Before sharing the development environment or deploying:

- Keep `.env` private.
- Never expose database credentials.
- Do not enable production debug output.
- Keep dependencies updated through reviewed changes.
- Validate environment configuration.
- Use secure authentication and authorization.
- Protect customer and astrologer information.
- Do not store payment card details directly.
- Use HTTPS in production.
- Keep database backups secure.

## 15. Installation Completion Checklist

- [ ] WAMP installed and running.
- [ ] PHP 8.2+ verified.
- [ ] MySQL 8+ verified.
- [ ] Composer verified.
- [ ] Node.js and npm verified.
- [ ] Existing CodeIgniter project verified.
- [ ] Composer dependencies installed.
- [ ] `.env` configured.
- [ ] Database created.
- [ ] Database connection verified.
- [ ] Writable directory permissions verified.
- [ ] Tailwind CSS v4 configured and built.
- [ ] Migrations reviewed and executed where appropriate.
- [ ] Local website opened successfully.
- [ ] CSS, JavaScript, and assets verified.
- [ ] Git and `.gitignore` reviewed.

## 16. Related Documentation

- `Development-Environment.md`
- `WAMP-Setup.md`
- `CodeIgniter-Setup.md`
- `TailwindCSS-Setup.md`
- `Documentation-Folder-Setup.md`
- `Project-Requirements.md`
- `System-Architecture.md`

---

**Document End**