# Vedic Insight – Hosting Requirements

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Initial Hosting Requirements  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document defines the hosting and server requirements for deploying the Vedic Insight website.

The production environment must support the CodeIgniter 4 application, PHP, MySQL database, Tailwind CSS-generated assets, multilingual content, administration panel, and online payment integration.

## 2. Technology Requirements

| Component | Requirement |
|---|---|
| Backend Framework | CodeIgniter 4 |
| PHP | 8.2 or newer |
| Database | MySQL 8+ |
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| CSS Framework | Tailwind CSS v4 CLI |
| Web Server | Apache or Nginx |
| Local Development | WAMP |
| SSL | Valid HTTPS certificate |

Confirm compatibility with the selected hosting provider before deployment.

## 3. Server Requirements

The production server should provide:

- PHP 8.2+ support.
- Required PHP extensions for CodeIgniter 4.
- MySQL 8+ database support.
- Apache or Nginx configuration.
- URL rewriting support.
- HTTPS support.
- Cron job support where required.
- Secure file and directory permissions.
- Database backup facilities.
- Error and access logs.
- Sufficient storage for application files, uploads, and backups.

## 4. PHP Extensions

Verify that the hosting environment supports the PHP extensions required by the installed CodeIgniter 4 version and application features.

Expected extensions may include:

- `intl`
- `mbstring`
- `json`
- `mysqlnd` or `mysqli`
- `curl`
- `xml`
- `fileinfo`
- `gd` or `imagick`
- `openssl`
- `zip`

The exact extension requirements must be checked against the installed framework version and selected integrations.

## 5. Database Requirements

The production database should support:

- MySQL 8+.
- UTF-8 multilingual content using `utf8mb4`.
- Secure database credentials.
- Regular automated backups.
- Restricted database access.
- Appropriate indexing.
- Database migration support.
- Separate development and production databases.

Never use development database credentials in production.

## 6. Domain and HTTPS

The production website domain is not yet finalized.

Before launch:

- Register or configure the approved domain.
- Configure DNS records.
- Enable HTTPS using a valid SSL certificate.
- Redirect HTTP traffic to HTTPS.
- Configure the canonical website URL.
- Verify secure cookie settings.
- Ensure payment and authentication pages use HTTPS.

Do not assume the local development URL is the production domain.

## 7. Web Server Configuration

The web server must:

- Point the public document root to the CodeIgniter `public/` directory.
- Support URL rewriting.
- Prevent direct public access to application and system directories.
- Deny access to environment and configuration files.
- Serve static assets efficiently.
- Apply suitable security headers.
- Support HTTPS.

Application source files, database credentials, logs, and private uploads must not be publicly accessible.

## 8. Storage and Upload Requirements

The hosting plan should provide sufficient storage for:

- Application files.
- Public website assets.
- Approved logo and image assets.
- Customer-uploaded files, where applicable.
- Generated documents.
- Database backups.
- Application logs.

Uploaded files must be validated for type and size. Store private customer documents outside the public web root whenever possible.

## 9. Security Requirements

Production hosting must support:

- HTTPS.
- Secure database access.
- Environment-based configuration.
- Restricted file permissions.
- Protection against unauthorized access.
- Regular software updates.
- Secure session handling.
- CSRF protection.
- Backup and recovery procedures.
- Monitoring of application errors.

Do not commit production secrets, API keys, payment credentials, or database passwords to GitHub.

## 10. Email and Payment Integration

The hosting environment should support the selected email delivery method and approved payment gateway.

Requirements include:

- SMTP or another supported transactional email service.
- Secure storage of email credentials.
- HTTPS callback and webhook endpoints.
- Payment gateway credential protection.
- Payment verification on the server.
- Logging of relevant transaction events without exposing sensitive payment data.

The email provider and payment gateway are still subject to final selection.

## 11. Performance and Scalability

The hosting provider should offer:

- Adequate CPU and memory resources.
- Fast storage.
- Database performance suitable for expected traffic.
- PHP OPcache support.
- Static asset caching.
- Compression support.
- CDN compatibility where useful.
- Upgrade options as traffic grows.

Choose the hosting plan based on measured application needs rather than assuming a fixed traffic capacity.

## 12. Environment Separation

Maintain separate environments for:

1. Local development.
2. Testing or staging.
3. Production.

Each environment should have its own configuration and database credentials.

Never test unfinished changes directly on the production website.

## 13. Hosting Provider Selection Checklist

Before selecting a provider, verify:

- [ ] PHP 8.2+ is supported.
- [ ] MySQL 8+ is available.
- [ ] Required PHP extensions are enabled.
- [ ] Apache or Nginx configuration is supported.
- [ ] Document root can point to `public/`.
- [ ] HTTPS and SSL are available.
- [ ] SSH or secure deployment access is available where needed.
- [ ] Automated database backups are available.
- [ ] Cron jobs are supported.
- [ ] Sufficient storage and bandwidth are available.
- [ ] Email integration is supported.
- [ ] Server logs are accessible.
- [ ] Upgrade options are available.
- [ ] Provider security and support policies are acceptable.

## 14. Pending Decisions

The following items must be finalized before production deployment:

- Production domain.
- Hosting provider.
- Hosting plan.
- Server operating system.
- Apache or Nginx selection.
- Production PHP version.
- Database hosting configuration.
- Email delivery provider.
- Payment gateway.
- Backup retention policy.
- CDN requirement.

## 15. Related Documents

- `docs/06_Setup/Development-Environment.md`
- `docs/06_Setup/WAMP-Setup.md`
- `docs/06_Setup/CodeIgniter-Setup.md`
- `docs/06_Setup/Project-Installation.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/13_Deployment/Server-Configuration.md`
- `docs/13_Deployment/Deployment-Guide.md`
- `docs/13_Deployment/Backup-Strategy.md`

---

**End of Document**