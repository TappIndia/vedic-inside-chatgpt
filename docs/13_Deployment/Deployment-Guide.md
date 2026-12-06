# Vedic Insight – Deployment Guide

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Initial Deployment Guide  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document describes the process for deploying Vedic Insight from the development environment to a production server.

The application uses CodeIgniter 4, PHP 8.2+, MySQL 8+, Tailwind CSS v4 CLI, and Vanilla JavaScript.

## 2. Deployment Environments

Maintain three separate environments:

| Environment | Purpose |
|---|---|
| Local | Development on WAMP |
| Staging | Testing before production |
| Production | Live public website |

Never use the production database for local development or staging.

## 3. Pre-Deployment Requirements

Before deployment, verify:

- [ ] Production hosting is configured.
- [ ] Domain and DNS are configured.
- [ ] PHP 8.2+ is available.
- [ ] MySQL 8+ is available.
- [ ] Required PHP extensions are enabled.
- [ ] HTTPS certificate is installed.
- [ ] Web server document root points to `public/`.
- [ ] Production database is created.
- [ ] Production environment configuration is prepared.
- [ ] Required application dependencies are installed.
- [ ] Tailwind production CSS is generated.
- [ ] Application tests pass.
- [ ] Backup and rollback procedures are ready.

## 4. Prepare the Application

Before deployment:

1. Review the latest approved code changes.
2. Remove development-only files from the deployment package.
3. Install production dependencies using the approved Composer workflow.
4. Build production CSS using Tailwind CSS v4 CLI.
5. Optimize approved public assets.
6. Verify routes and application configuration.
7. Run available automated tests.
8. Review application logs for unresolved errors.

Do not manually modify generated production assets unless the build process requires it.

## 5. Prepare the Production Database

1. Create the production database.
2. Create a dedicated database user.
3. Grant only the required database permissions.
4. Configure `utf8mb4`.
5. Import the approved initial database structure or run the approved migrations.
6. Verify tables, indexes, and relationships.
7. Confirm database connectivity.

Do not copy development customer data into production without proper authorization and data protection review.

## 6. Configure the Production Environment

Prepare the production environment configuration.

Set:

`CI_ENVIRONMENT = production`

Configure the following values securely:

- Production base URL.
- Database hostname and database name.
- Database username and password.
- Encryption key.
- Session settings.
- Email configuration.
- Payment gateway configuration.
- Logging and cache settings.

Do not commit production secrets to GitHub or include them in publicly accessible directories.

## 7. Upload Application Files

Deploy the approved application files using a secure deployment method such as SSH, SFTP, or a controlled release process.

Ensure:

- The complete application structure is uploaded.
- The `vendor/` directory is available when required.
- Public assets are uploaded.
- The production document root points to `public/`.
- Private application files remain outside public access.
- File permissions are configured correctly.

Never expose `app/`, `system/`, `writable/`, database backups, or environment secrets through the public web root.

## 8. Configure Writable Directories

Ensure the application process can write to the required CodeIgniter directories.

Review:

- Application cache.
- Logs.
- Session storage.
- Uploaded files.
- Other required writable locations.

Use restrictive permissions and avoid unrestricted `777` permissions.

## 9. Run Database Migrations

If the project uses CodeIgniter migrations:

1. Take a database backup.
2. Review pending migrations.
3. Confirm compatibility with the deployed code.
4. Run migrations using the approved deployment command.
5. Verify the resulting database structure.

Never run unreviewed destructive migrations on production.

## 10. Configure Domain and HTTPS

- Point the domain to the production server.
- Configure DNS records.
- Install a valid SSL certificate.
- Redirect HTTP traffic to HTTPS.
- Configure the production base URL.
- Verify canonical URLs.
- Check secure session cookies.

The final production domain must be approved before this step.

## 11. Post-Deployment Verification

After deployment, verify:

- Homepage loads correctly.
- All 13 homepage sections render correctly.
- Navigation links work.
- Service cards display the nine approved active services.
- Pricing information is accurate.
- Forms validate correctly.
- Hindi and English content work.
- Login and account functionality work when implemented.
- Payment integration works in the approved test process.
- Email delivery works.
- Images, CSS, and JavaScript load correctly.
- Mobile and tablet layouts work.
- HTTPS is enforced.
- No sensitive files are publicly accessible.
- Application and server logs show no unresolved errors.

## 12. Payment Verification

Before accepting real payments:

- Verify gateway credentials.
- Verify server-side payment validation.
- Verify callback and webhook handling.
- Test successful and failed transactions.
- Verify duplicate callback protection.
- Verify payment records are stored correctly.
- Confirm the displayed amount matches the amount verified by the server.

Never treat a browser-side success message as proof of payment.

## 13. Deployment Rollback

If a deployment causes critical problems:

1. Stop further deployment changes.
2. Identify the failure.
3. Restore the previous application release if available.
4. Restore the database only when necessary and after reviewing data impact.
5. Verify application functionality.
6. Record the incident and corrective actions.

Do not overwrite production data blindly during rollback.

## 14. Deployment Record

Maintain a record for each production deployment:

| Field | Details |
|---|---|
| Deployment Date | Record actual date |
| Release Version | Record release identifier |
| Deployed By | Authorized person |
| Code Revision | Git commit identifier |
| Database Changes | Migration details |
| Backup Reference | Backup location or identifier |
| Verification Status | Pass / Fail |
| Issues | Record unresolved issues |

## 15. Deployment Checklist

- [ ] Code reviewed and approved.
- [ ] Production dependencies installed.
- [ ] Tailwind production build generated.
- [ ] Database backed up.
- [ ] Database migrations reviewed and applied.
- [ ] Production environment configured.
- [ ] Application uploaded securely.
- [ ] File permissions verified.
- [ ] HTTPS configured.
- [ ] Homepage tested.
- [ ] All homepage sections tested.
- [ ] Services tested.
- [ ] Forms tested.
- [ ] Authentication tested when implemented.
- [ ] Payment flow tested.
- [ ] Email delivery tested.
- [ ] Responsive layouts tested.
- [ ] Security checks completed.
- [ ] Logs reviewed.
- [ ] Deployment record updated.

## 16. Related Documents

- `docs/13_Deployment/Hosting-Requirements.md`
- `docs/13_Deployment/Server-Configuration.md`
- `docs/13_Deployment/Backup-Strategy.md`
- `docs/13_Deployment/Maintenance-Guide.md`
- `docs/06_Setup/Project-Installation.md`
- `docs/07_Project-Management/Development-Process.md`
- `docs/10_Progress/Project-Status.md`

---

**End of Document**