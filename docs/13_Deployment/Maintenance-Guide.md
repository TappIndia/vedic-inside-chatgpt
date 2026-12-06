# Vedic Insight – Maintenance Guide

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Initial Maintenance Guide  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document defines routine maintenance procedures for the Vedic Insight website to keep it secure, stable, reliable, and up to date.

The application uses CodeIgniter 4, PHP 8.2+, MySQL 8+, Tailwind CSS v4 CLI, and Vanilla JavaScript.

## 2. Maintenance Categories

Maintenance activities are divided into:

- Application maintenance.
- Server and hosting maintenance.
- Database maintenance.
- Security maintenance.
- Backup and recovery maintenance.
- Performance maintenance.
- Content and configuration maintenance.

## 3. Routine Maintenance Schedule

| Frequency | Maintenance Activity |
|---|---|
| Daily | Check website availability and critical errors |
| Daily | Review backup job status |
| Weekly | Review application and server logs |
| Weekly | Check disk space and resource usage |
| Weekly | Verify important forms and service pages |
| Monthly | Review dependencies and security updates |
| Monthly | Check database performance |
| Monthly | Review user access and permissions |
| Monthly | Test a backup restoration |
| Quarterly | Review security configuration |
| Quarterly | Review performance and recovery procedures |

Adjust this schedule according to traffic, business needs, and hosting capabilities.

## 4. Application Maintenance

Regularly:

- Check for application errors.
- Review CodeIgniter logs.
- Remove obsolete temporary files safely.
- Verify routes and forms.
- Check authentication and authorization.
- Test service catalog functionality.
- Verify active and inactive service visibility.
- Check website theme switching.
- Verify responsive layouts.
- Confirm Hindi and English content display correctly.

Do not make untested changes directly in production.

## 5. Server Maintenance

Monitor:

- PHP version and supported extensions.
- Web server status.
- MySQL availability.
- Disk space.
- CPU and memory usage.
- SSL certificate validity.
- File permissions.
- Server error logs.

Apply operating system and server updates through an approved maintenance process.

## 6. Database Maintenance

Regular database maintenance should include:

- Monitoring database size.
- Reviewing slow queries.
- Checking indexes.
- Verifying database backups.
- Reviewing failed database operations.
- Checking database user permissions.
- Monitoring database availability.

Run schema changes through reviewed migrations whenever possible.

Avoid manually deleting production records without authorization and a verified recovery plan.

## 7. Security Maintenance

Security reviews should cover:

- CodeIgniter and PHP security updates.
- Composer dependency updates.
- Authentication and authorization.
- Admin account access.
- Password policies.
- Session security.
- File upload validation.
- Input validation and output escaping.
- HTTPS and security headers.
- Payment gateway integration.
- API credentials and secrets.

Rotate credentials when exposure is suspected or when required by the security policy.

## 8. Dependency Updates

Before updating dependencies:

1. Review the update and its release notes.
2. Check compatibility with the current application.
3. Create a backup.
4. Apply updates in the development environment.
5. Run automated and manual tests.
6. Verify the staging environment.
7. Deploy through the approved release process.

Do not update production dependencies blindly.

## 9. Website Content Maintenance

Authorized administrators should review:

- Service names and descriptions.
- Service activation status.
- Pricing and offers.
- Homepage content.
- Testimonials and FAQs.
- Contact information.
- Legal and policy pages.
- SEO titles and descriptions.
- Website appearance and active theme.

Content changes must follow the approval process established for the website.

## 10. Payment and Booking Maintenance

When payment and booking modules are implemented, regularly verify:

- Payment gateway connectivity.
- Payment callback and webhook processing.
- Failed and pending transactions.
- Duplicate transaction protection.
- Booking status consistency.
- Order and payment records.
- Email notifications.
- Refund and cancellation workflows.

Never change transaction records merely to make reports appear correct. Maintain an auditable correction process.

## 11. Performance Maintenance

Monitor:

- Homepage loading time.
- Database query performance.
- Image sizes and formats.
- CSS and JavaScript bundle sizes.
- Cache behavior.
- Mobile performance.
- Server response time.

Optimize only after identifying the actual bottleneck.

## 12. Incident Handling

For a critical issue:

1. Identify the affected feature or service.
2. Assess its impact.
3. Restrict access if a security risk exists.
4. Record relevant error details.
5. Apply an approved fix or rollback.
6. Test the affected functionality.
7. Restore normal service.
8. Document the incident and preventive actions.

Do not expose sensitive customer or payment information in incident reports.

## 13. Maintenance Records

Maintain a record for significant maintenance activities.

| Field | Details |
|---|---|
| Date | Maintenance date |
| Activity | Description of work |
| Performed By | Authorized person |
| Environment | Development / Staging / Production |
| Backup | Backup reference |
| Result | Success / Failure |
| Issues | Issues found |
| Follow-up | Required next action |

## 14. Maintenance Checklist

- [ ] Website availability checked.
- [ ] Application logs reviewed.
- [ ] Server health checked.
- [ ] Database health checked.
- [ ] Backup status verified.
- [ ] Security updates reviewed.
- [ ] Dependencies reviewed.
- [ ] User permissions reviewed.
- [ ] Forms and important routes tested.
- [ ] Service catalog checked.
- [ ] Payment workflows checked when implemented.
- [ ] Website performance reviewed.
- [ ] Maintenance record updated.

## 15. Related Documents

- `docs/13_Deployment/Hosting-Requirements.md`
- `docs/13_Deployment/Server-Configuration.md`
- `docs/13_Deployment/Deployment-Guide.md`
- `docs/13_Deployment/Backup-Strategy.md`
- `docs/08_Decisions/Decision-Log.md`
- `docs/10_Progress/Project-Status.md`
- `docs/11_Development/Troubleshooting.md`

---

**End of Document**