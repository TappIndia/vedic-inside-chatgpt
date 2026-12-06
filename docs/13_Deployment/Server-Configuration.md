# Vedic Insight – Server Configuration

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Initial Server Configuration Guide  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document defines the production server configuration requirements for deploying Vedic Insight securely and reliably.

The application uses CodeIgniter 4, PHP 8.2+, MySQL 8+, Tailwind CSS v4 CLI, and Vanilla JavaScript.

## 2. Server Architecture

The production environment should contain:

- Web server: Apache or Nginx.
- PHP runtime: PHP 8.2 or newer.
- Database: MySQL 8+.
- Application: CodeIgniter 4.
- Public document root: CodeIgniter `public/` directory.
- HTTPS: Valid SSL certificate.
- Static assets: Optimized CSS, JavaScript, images, and fonts.

The final server software and hosting configuration remain subject to hosting-provider selection.

## 3. Directory Configuration

The web server document root must point to:

`Vedic-Insight-chatgpt/public/`

Only files intended for public access should be served directly.

The following directories must remain outside public web access:

- `app/`
- `system/`
- `writable/`
- `vendor/`
- Environment and configuration files.
- Database backups.
- Private customer documents.

Never point the production document root to the project root.

## 4. PHP Configuration

Configure PHP according to the installed CodeIgniter version and application requirements.

Expected configuration considerations:

- PHP version 8.2 or newer.
- Required CodeIgniter PHP extensions enabled.
- Appropriate memory limit.
- Appropriate maximum execution time.
- Suitable upload size limits.
- OPcache enabled where supported.
- Error display disabled in production.
- Error logging enabled.
- Secure session configuration.

Production must not display detailed PHP errors or stack traces to visitors.

## 5. MySQL Configuration

Configure the production database with:

- MySQL 8+.
- `utf8mb4` character set.
- Appropriate Unicode collation.
- Restricted database user permissions.
- Strong database password.
- Secure database connections where supported.
- Regular backups.
- Appropriate indexes and constraints.

Use a dedicated database user with only the permissions required by the application.

## 6. Apache Configuration

If Apache is selected:

- Enable URL rewriting.
- Allow the CodeIgniter public `.htaccess` configuration.
- Set the document root to the `public/` directory.
- Disable directory listing.
- Deny access to sensitive files.
- Configure HTTPS redirection.
- Configure suitable security headers.

Verify that the hosting provider supports the required Apache modules and directives.

## 7. Nginx Configuration

If Nginx is selected:

- Set the document root to the `public/` directory.
- Configure the CodeIgniter front controller.
- Route application requests through `index.php`.
- Configure PHP-FPM.
- Deny access to hidden and sensitive files.
- Disable directory listing.
- Configure HTTPS.
- Configure suitable security headers.

Use the official CodeIgniter deployment guidance when preparing the final server configuration.

## 8. Environment Configuration

Production settings must be managed through environment configuration.

Set the production environment appropriately:

`CI_ENVIRONMENT = production`

Configure:

- Production base URL.
- Database connection.
- Encryption key.
- Session settings.
- Email credentials.
- Payment gateway credentials.
- Logging configuration.
- Cache configuration.

Never commit production `.env` files or secrets to GitHub.

## 9. HTTPS and Security Headers

The production website must:

- Use a valid SSL certificate.
- Redirect HTTP to HTTPS.
- Use secure session cookies.
- Enable appropriate security headers.
- Protect sensitive routes.
- Restrict access to administrative functions.
- Prevent unauthorized access to private files.

Evaluate headers such as:

- `X-Content-Type-Options`
- `X-Frame-Options` or an appropriate CSP `frame-ancestors` policy.
- `Referrer-Policy`
- `Content-Security-Policy`

Configure Content Security Policy carefully so that required application resources and payment integrations continue to work.

## 10. File Permissions

Apply restrictive permissions:

- Application source files should not be writable by the web server unless required.
- Configuration files should be protected.
- `writable/` must be writable by the application process.
- Public uploads must be validated and restricted.
- Private uploads must remain outside public access.

Do not use unrestricted permissions such as `777` as a deployment shortcut.

## 11. Static Asset Configuration

Serve production assets from the approved public asset structure.

Examples:

- CSS.
- JavaScript.
- Images.
- SVG icons.
- Fonts.

Requirements:

- Use the production Tailwind CSS build.
- Minify and optimize assets where appropriate.
- Enable suitable cache headers.
- Use compression where supported.
- Avoid exposing development-only assets.

## 12. Logging and Monitoring

Configure:

- CodeIgniter application logs.
- Web server error logs.
- Web server access logs.
- Database error monitoring.
- Payment callback error logging.
- Backup failure alerts where supported.

Logs must not expose passwords, secret keys, full payment credentials, or unnecessary customer personal information.

## 13. Cron Jobs and Scheduled Tasks

If the application requires scheduled tasks, configure server cron jobs for approved commands.

Potential future uses include:

- Scheduled service visibility.
- Reminder notifications.
- Cleanup of temporary files.
- Expired session cleanup.
- Scheduled reporting.

Use the actual application commands and schedules approved during implementation. Do not configure unimplemented tasks.

## 14. Configuration Verification Checklist

- [ ] Document root points to `public/`.
- [ ] Sensitive directories are inaccessible publicly.
- [ ] PHP version is supported.
- [ ] Required PHP extensions are enabled.
- [ ] Production error display is disabled.
- [ ] Application logging works.
- [ ] MySQL connection works.
- [ ] Database uses `utf8mb4`.
- [ ] HTTPS works.
- [ ] HTTP redirects to HTTPS.
- [ ] URL rewriting works.
- [ ] File permissions are restrictive.
- [ ] Upload validation works.
- [ ] Static assets load correctly.
- [ ] Production Tailwind build is used.
- [ ] Backup process is configured.
- [ ] No secrets are exposed.

## 15. Related Documents

- `docs/13_Deployment/Hosting-Requirements.md`
- `docs/13_Deployment/Deployment-Guide.md`
- `docs/13_Deployment/Backup-Strategy.md`
- `docs/13_Deployment/Maintenance-Guide.md`
- `docs/06_Setup/CodeIgniter-Setup.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Folder-Structure.md`

---

**End of Document**