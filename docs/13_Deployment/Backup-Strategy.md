# Vedic Insight – Backup Strategy

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Initial Backup Strategy  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document defines how Vedic Insight application files, databases, and important configuration data will be backed up and restored.

The objective is to protect business data, customer information, application code, and operational continuity.

## 2. Backup Scope

The backup strategy covers:

### 2.1 Database

- Customer accounts and profiles.
- Astrologer accounts and profiles.
- Service catalog and configurations.
- Pricing and service settings.
- Orders and bookings.
- Payment transaction records.
- Website settings and active theme configuration.
- Testimonials, FAQs, and other managed content.
- Application-related records.

### 2.2 Application Files

- Approved application source code.
- Custom configuration files.
- Public assets and uploaded media.
- Required application-generated files.
- Deployment and release information.

### 2.3 Documentation

- Project documentation.
- Approved prompts.
- Design guidelines.
- Architecture documents.
- Technical decisions.
- Deployment records.

## 3. Backup Types

| Backup Type | Description |
|---|---|
| Full Backup | Complete database or selected application files |
| Incremental Backup | Changes made since the previous backup |
| Database Backup | MySQL database export or backup |
| File Backup | Application files and uploaded media |
| Configuration Backup | Required deployment configuration, excluding exposed secrets |

Use a backup method compatible with the selected hosting environment.

## 4. Recommended Backup Schedule

The following is the initial recommended schedule. Final frequency should be adjusted according to transaction volume, hosting capabilities, and recovery requirements.

| Data | Recommended Frequency |
|---|---|
| Production database | Daily |
| Application uploads | Daily |
| Application source code | Every approved release |
| Configuration | After approved changes |
| Complete recovery backup | Weekly |
| Documentation | After significant updates |

Important transaction data may require more frequent backups as the application grows.

## 5. Backup Storage

Maintain backups separately from the production application.

Recommended storage options:

- Secure external backup storage.
- Cloud object storage.
- Hosting-provider backup service.
- Encrypted offline storage for selected critical backups.

Do not store the only backup copy on the same production server.

## 6. Backup Security

All production backups must be protected.

Requirements:

- Encrypt sensitive backups.
- Restrict backup access to authorized personnel.
- Use strong authentication.
- Protect database exports.
- Never expose backup files through public URLs.
- Keep credentials separate from backup files.
- Maintain access logs where supported.
- Securely dispose of expired backup copies.

Do not store payment gateway secrets or unnecessary personal information in backup packages.

## 7. Backup Retention

Suggested initial retention policy:

| Backup Type | Suggested Retention |
|---|---|
| Daily backups | 14 days |
| Weekly backups | 8 weeks |
| Monthly backups | 6 months |
| Release backups | Until the release is no longer needed |

Retention periods must comply with applicable legal, business, and data-protection requirements.

## 8. Database Backup

Database backups should use a reliable MySQL-compatible backup method.

Before restoring a database:

1. Identify the required backup.
2. Verify backup integrity.
3. Confirm the target database.
4. Take a backup of the current database if possible.
5. Restore using the approved procedure.
6. Verify tables and important records.
7. Test application connectivity.

Avoid restoring an older database over newer production data without assessing the data loss impact.

## 9. Application File Backup

Back up:

- Required application source files.
- Public uploads.
- Custom configuration templates.
- Approved release assets.
- Required deployment metadata.

Do not unnecessarily back up temporary cache files, generated logs, or reproducible dependencies.

Never include public-accessible backup archives in the live website directory.

## 10. Backup Verification

A successful backup job does not guarantee a usable backup.

Perform regular verification:

- Confirm backup file exists.
- Confirm expected file size.
- Check database export integrity.
- Verify encrypted files can be decrypted by authorized personnel.
- Test restoration in a separate environment.
- Confirm restored application functionality.

Record verification results.

## 11. Recovery Procedure

In case of data loss or server failure:

1. Identify the incident and affected systems.
2. Restrict access if a security incident is suspected.
3. Select the latest suitable verified backup.
4. Prepare a clean recovery environment.
5. Restore application files.
6. Restore the database.
7. Restore required uploads and configuration.
8. Verify permissions and environment settings.
9. Test critical application features.
10. Reopen public access after approval.
11. Record the recovery process and remaining issues.

If the incident involves compromised credentials, rotate affected secrets before restoring normal service.

## 12. Recovery Objectives

Define these targets before production launch:

- **RPO (Recovery Point Objective):** Maximum acceptable data loss measured in time.
- **RTO (Recovery Time Objective):** Maximum acceptable time to restore service.

Initial targets should be agreed according to business requirements and hosting capabilities. Do not treat these targets as guaranteed until recovery testing confirms them.

## 13. Backup Responsibility

Assign responsibility for:

- Monitoring backup jobs.
- Reviewing backup failures.
- Managing backup access.
- Verifying backup integrity.
- Performing restoration tests.
- Maintaining retention policies.
- Recording recovery incidents.

Only authorized personnel should perform production restoration.

## 14. Backup Checklist

- [ ] Database backup schedule configured.
- [ ] Application upload backup configured.
- [ ] Backup storage separated from production.
- [ ] Sensitive backups encrypted.
- [ ] Backup access restricted.
- [ ] Retention policy configured.
- [ ] Backup jobs monitored.
- [ ] Backup integrity verified.
- [ ] Restoration tested.
- [ ] Recovery objectives approved.
- [ ] Backup records maintained.

## 15. Related Documents

- `docs/13_Deployment/Hosting-Requirements.md`
- `docs/13_Deployment/Server-Configuration.md`
- `docs/13_Deployment/Deployment-Guide.md`
- `docs/13_Deployment/Maintenance-Guide.md`
- `docs/08_Decisions/Decision-Log.md`
- `docs/10_Progress/Project-Status.md`

---

**End of Document**