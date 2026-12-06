# Vedic Insight – WAMP Server Setup Guide

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document explains how to configure the WAMP development environment for the Vedic Insight project on Windows.

WAMP will provide the local web server, PHP runtime and MySQL database required for CodeIgniter 4 development.

## 2. WAMP Components

WAMP includes:

| Component | Purpose |
|---|---|
| Apache | Web server |
| PHP | Backend runtime |
| MySQL | Database server |
| phpMyAdmin | Database administration interface |

The installed versions must meet the project requirements.

## 3. System Requirements

Recommended development environment:

- Windows 10 or Windows 11.
- PHP 8.2 or higher.
- MySQL 8 or higher.
- Apache version compatible with the installed PHP version.
- Required Microsoft Visual C++ Redistributables.
- Sufficient disk space for project files and databases.

Check the official WampServer documentation for version compatibility and installation requirements.

## 4. WAMP Installation

### 4.1 Download

Download WampServer from its official website:

https://www.wampserver.com/

Use the installer appropriate for the Windows system.

### 4.2 Installation

1. Run the WampServer installer.
2. Accept the license agreement.
3. Select the installation directory.
4. Complete the installation.
5. Follow any required runtime installation instructions.
6. Launch WampServer.

Avoid installing multiple conflicting Apache or MySQL services unless their configurations are intentionally managed.

### 4.3 Installation Directory

WAMP may be installed in a directory such as:

```text
C:\wamp64\
```

The actual installation directory depends on the selected setup.

## 5. Start and Verify WAMP

1. Launch WampServer.
2. Wait for all required services to start.
3. Check the WAMP tray icon.
4. Open the local server homepage.

Default local address:

```text
http://localhost/
```

Verify that Apache and MySQL are running.

If the WAMP icon indicates an error, inspect the service status and Apache/MySQL logs before continuing.

## 6. PHP Configuration

### 6.1 Required Version

The project requires:

```text
PHP 8.2+
```

### 6.2 Verify PHP Version

Open PowerShell:

```powershell
php -v
```

If the command is unavailable, PHP may not be included in the Windows PATH. The PHP version can also be checked through the WAMP PHP information page or a temporary local PHP information file.

### 6.3 Required PHP Extensions

Verify that the required extensions are enabled.

Common requirements include:

- intl
- mbstring
- json
- curl
- openssl
- xml
- dom
- fileinfo
- mysqli or pdo_mysql

The exact requirements must be checked against the installed CodeIgniter version and project dependencies.

### 6.4 PHP Configuration

Review the active PHP configuration file.

Common settings to review:

- `memory_limit`
- `upload_max_filesize`
- `post_max_size`
- `max_execution_time`
- `date.timezone`

Choose values appropriate for development and the application's requirements.

Do not expose detailed PHP configuration information on a production website.

## 7. MySQL Configuration

### 7.1 Required Version

The project requires:

```text
MySQL 8+
```

### 7.2 Verify MySQL

Open the WAMP database administration interface or use the MySQL command-line client.

Example:

```powershell
mysql --version
```

If the command is unavailable, verify the version through phpMyAdmin.

### 7.3 Database Creation

Create a dedicated database for Vedic Insight.

Recommended database name:

```text
vedic_insight
```

Recommended character set:

```text
utf8mb4
```

Recommended collation:

```text
utf8mb4_unicode_ci
```

The selected collation must be supported by the installed MySQL version.

### 7.4 Database User

Create a dedicated application database user.

Requirements:

- Do not use the MySQL root account for normal application connections.
- Grant only the permissions required by the application.
- Keep database credentials in the local environment configuration.
- Never commit real database credentials to GitHub.

## 8. phpMyAdmin

phpMyAdmin can be used to:

- Create databases.
- Create database users.
- Manage tables.
- Run SQL queries.
- Import and export database files.
- Inspect database records.

Default local address:

```text
http://localhost/phpmyadmin/
```

Access to phpMyAdmin must be restricted appropriately in production environments.

## 9. Project Directory Configuration

The Vedic Insight project must remain in its approved development directory.

Current project root folder name:

```text
Vedic-Insight-chatgpt
```

Current local development URL:

```text
http://localhost/project/vedic-insight-chatgpt/public/
```

The actual filesystem path must be verified against the existing WAMP installation.

### Important

CodeIgniter's public directory should be the web-accessible entry point.

Application files, environment configuration, vendor dependencies and private data should not be directly accessible through public URLs.

## 10. Apache Configuration

### 10.1 Required Features

Apache must support:

- PHP execution.
- URL rewriting.
- Access to the CodeIgniter public directory.
- Appropriate directory permissions.
- Secure production configuration.

### 10.2 Rewrite Module

Ensure that Apache's rewrite module is enabled.

CodeIgniter requires URL rewriting for clean application routes when using the standard Apache configuration.

### 10.3 Document Root

For the preferred configuration, Apache should serve the CodeIgniter `public` directory.

Example conceptual mapping:

```text
Project Root:
Vedic-Insight-chatgpt/

Apache Document Root:
Vedic-Insight-chatgpt/public/
```

This prevents direct public access to private application directories.

## 11. Optional Apache Virtual Host

A virtual host can provide a cleaner local development URL.

Example local domain:

```text
http://vedic-insight.local/
```

Conceptual Apache configuration:

```apache
<VirtualHost *:80>
    ServerName vedic-insight.local

    DocumentRoot "D:/path/to/Vedic-Insight-chatgpt/public"

    <Directory "D:/path/to/Vedic-Insight-chatgpt/public">
        AllowOverride All
        Require local
    </Directory>
</VirtualHost>
```

Replace the example directory with the actual project path.

The local Windows hosts file must also resolve the selected domain to `127.0.0.1`.

Virtual host setup is optional. The existing local URL may continue to be used if it is configured securely.

## 12. CodeIgniter Compatibility

WAMP must be configured to support CodeIgniter 4.

Requirements:

- PHP 8.2 or higher.
- Required PHP extensions enabled.
- Apache URL rewriting enabled.
- Correct project base URL.
- Writable directory permissions.
- Environment configuration loaded correctly.

The application must be tested through its `public` entry point.

## 13. Environment Configuration

The project must use its `.env` file for local configuration.

Example:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/project/vedic-insight-chatgpt/public/'

database.default.hostname = localhost
database.default.database = vedic_insight
database.default.username = your_local_db_user
database.default.password = your_local_db_password
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Replace example database credentials with the actual local credentials.

Requirements:

- Keep `.env` outside public access.
- Do not commit real credentials.
- Use separate configuration for production.
- Do not reuse development credentials in production.

## 14. Troubleshooting

### 14.1 WAMP Does Not Start

Possible causes:

- Apache port conflict.
- MySQL port conflict.
- Missing Visual C++ runtime.
- Incorrect service configuration.
- Another server already using the required port.

Recommended checks:

- Review WAMP service status.
- Check Apache error logs.
- Check MySQL error logs.
- Identify conflicting services and ports.

### 14.2 Apache Does Not Start

Check:

- Whether port 80 is occupied.
- Whether Apache configuration contains syntax errors.
- Whether the required modules are enabled.
- Whether another Apache installation is running.

### 14.3 MySQL Does Not Start

Check:

- Whether port 3306 is occupied.
- Whether another MySQL service is running.
- Whether MySQL configuration is valid.
- Whether the database data directory is accessible.

Do not delete MySQL data files as a troubleshooting shortcut.

### 14.4 PHP Version Is Incorrect

Check the PHP version selected in WAMP.

Also verify that the command-line PHP version and Apache PHP version are compatible with the project requirements. They may use different PHP installations.

### 14.5 CodeIgniter Routes Return 404

Check:

- Apache rewrite module.
- `.htaccess` configuration.
- Apache `AllowOverride` setting.
- Application base URL.
- Public directory configuration.

### 14.6 Database Connection Fails

Check:

- MySQL service status.
- Database name.
- Database username and password.
- Database host and port.
- PHP MySQL extension.
- Database user permissions.

## 15. Local Development Security

- Do not expose the WAMP server publicly.
- Restrict phpMyAdmin access.
- Do not store production credentials locally in shared files.
- Keep private application files outside the public web root.
- Use test data where possible.
- Keep backups outside publicly accessible directories.
- Do not disable security controls merely to resolve configuration errors.

## 16. WAMP Setup Verification Checklist

| Item | Expected Result |
|---|---|
| WAMP Installed | Yes |
| Apache Running | Yes |
| MySQL Running | Yes |
| PHP 8.2+ | Verified |
| MySQL 8+ | Verified |
| Required PHP Extensions | Enabled |
| phpMyAdmin | Accessible locally |
| Database Created | `vedic_insight` |
| Apache Rewrite | Enabled |
| Project Directory | Verified |
| Local Project URL | Accessible |
| CodeIgniter | Runs successfully |

Record the actual installed versions and configuration details after setup.

## 17. Acceptance Criteria

WAMP setup will be accepted when:

- WAMP starts successfully.
- Apache serves the local project.
- PHP meets the project requirements.
- MySQL is running.
- phpMyAdmin is accessible locally.
- The Vedic Insight database is created.
- Required PHP extensions are enabled.
- Apache URL rewriting works.
- CodeIgniter loads successfully.
- The local development URL is accessible.
- Private configuration files are not publicly accessible.

## 18. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/06_Setup/Development-Environment.md`
- `docs/06_Setup/CodeIgniter-Setup.md`
- `docs/06_Setup/TailwindCSS-Setup.md`
- `docs/06_Setup/Project-Installation.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Folder-Structure.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/11_Development/Troubleshooting.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia