# Vedic Insight – Troubleshooting Guide

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Technical Reference  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document provides solutions and diagnostic steps for common development problems encountered while building and maintaining Vedic Insight.

It covers WAMP, PHP, CodeIgniter 4, MySQL, Tailwind CSS v4 CLI, JavaScript, and frontend issues.

## 2. General Troubleshooting Process

When an issue occurs:

1. Identify the affected feature or technology.
2. Reproduce the problem.
3. Check the browser console and server logs.
4. Read the complete error message.
5. Identify the likely cause.
6. Make one controlled change at a time.
7. Retest the affected functionality.
8. Document important fixes when necessary.

Do not modify unrelated files while troubleshooting.

## 3. WAMP Issues

### Problem: WAMP server does not start

Possible causes:

- Apache port conflict.
- MySQL port conflict.
- Another application is using a required port.
- Incorrect WAMP configuration.

Recommended checks:

- Check WAMP service status.
- Verify Apache and MySQL ports.
- Review Apache and MySQL error logs.
- Check whether another service is already using the ports.

### Problem: Local website is not accessible

Check:

- WAMP services are running.
- Apache is active.
- The project directory exists.
- The configured document root is correct.
- The local URL matches the project configuration.

Expected project URL:

`http://localhost/project/vedic-insight-chatgpt/public/`

## 4. PHP Issues

### Problem: PHP version is incompatible

Check the active PHP version:

```powershell
php -v
```

The project requires PHP 8.2 or higher.

Ensure the PHP version used by the command line and WAMP Apache is compatible.

### Problem: PHP errors are displayed

Recommended checks:

- Read the complete error message.
- Verify file paths and namespaces.
- Check syntax and class names.
- Review PHP error logs.
- Check framework compatibility.

Do not expose detailed errors on the production website.

## 5. CodeIgniter 4 Issues

### Problem: Page shows 404

Check:

- Route definitions.
- Controller class and method names.
- HTTP method configuration.
- Base URL configuration.
- Rewrite and `.htaccess` settings.
- Apache rewrite module.

### Problem: Database connection fails

Check:

- Database server is running.
- Database name is correct.
- Username and password are correct.
- Host and port are correct.
- Database driver is configured correctly.
- The database exists.

Review the environment configuration without sharing credentials.

### Problem: View file is not found

Check:

- View file path.
- File naming and case.
- Correct view namespace.
- Controller's `view()` call.
- Actual location of the view file.

### Problem: Writable directory errors

Check that CodeIgniter's `writable/` directory and required subdirectories have appropriate permissions.

## 6. MySQL Issues

### Problem: MySQL service does not start

Check:

- Port conflicts.
- MySQL error logs.
- Data directory configuration.
- Existing MySQL service processes.
- WAMP service status.

Avoid deleting or replacing database files as an initial troubleshooting step.

### Problem: SQL query fails

Check:

- Table and column names.
- SQL syntax.
- Data types.
- Required fields.
- Foreign-key relationships.
- Database permissions.

Use safe test data when investigating queries.

## 7. Tailwind CSS v4 CLI Issues

### Problem: Tailwind classes are not applied

Check:

- Tailwind CSS v4 is installed.
- The CLI command is correct.
- The input CSS file is correct.
- The output CSS file is generated.
- Source files are included in Tailwind's detection process.
- The browser loads the latest generated CSS.

### Problem: CSS changes do not appear

Try:

1. Run the Tailwind build command again.
2. Check for build errors.
3. Verify the output CSS path.
4. Refresh the browser.
5. Clear the browser cache if necessary.

### Problem: Production CSS is missing

Verify that the production build command completed successfully and that the generated CSS file is deployed to the expected public location.

## 8. JavaScript Issues

### Problem: JavaScript is not executing

Check:

- Browser console errors.
- Script file path.
- Script loading order.
- JavaScript syntax.
- DOM element availability.
- Event listener registration.

### Problem: Button or menu does not respond

Check:

- Correct element selector.
- Event listener registration.
- Whether another element blocks interaction.
- Whether the element is dynamically generated.
- Whether JavaScript errors stop initialization.

### Problem: Theme switching does not work

Verify the root element's `data-theme` attribute.

Example:

```javascript
document.documentElement.dataset.theme = 'default';
```

Also verify that the selected theme has corresponding CSS variable definitions.

## 9. Frontend and Responsive Issues

### Problem: Layout breaks on mobile

Check:

- Responsive Tailwind classes.
- Container widths.
- Grid and flex behavior.
- Image dimensions.
- Overflow settings.
- Text wrapping.
- Mobile navigation behavior.

For service cards, verify the expected layout:

| Device | Columns |
|---|---:|
| Mobile | 1 |
| Tablet | 2 |
| Desktop | 3 |

### Problem: Images are not displayed

Check:

- Image file exists.
- Image URL is correct.
- File extension matches the actual format.
- File permissions are correct.
- Public asset path is correct.
- Browser network errors.

## 10. Asset and Logo Issues

The supplied logo PNG files currently have opaque backgrounds.

If a logo appears with an unwanted background:

- Verify which logo variant is being used.
- Check whether a transparent variant has been prepared.
- Do not assume that an RGBA PNG is transparent; inspect its alpha channel.
- Preserve the original artwork.
- Use a properly prepared light or dark variant where appropriate.

## 11. Security-Related Issues

If a security issue is suspected:

1. Restrict access to the affected feature if necessary.
2. Preserve relevant logs.
3. Identify the affected account or functionality.
4. Review authentication and authorization checks.
5. Check input validation and output escaping.
6. Avoid exposing sensitive information during investigation.
7. Record the incident and corrective action.

Never disable security protections simply to make an error disappear.

## 12. Logging and Diagnostic Information

Useful diagnostic sources include:

- Browser developer console.
- Browser network panel.
- CodeIgniter application logs.
- PHP error logs.
- Apache error logs.
- MySQL error logs.
- Tailwind CLI output.

Remove or mask passwords, tokens, personal information, and other secrets before sharing logs.

## 13. Troubleshooting Record Template

Use this format for significant issues:

### Issue: [Short Description]

**Date:** YYYY-MM-DD

**Affected Area:** WAMP / PHP / CodeIgniter / MySQL / Tailwind / JavaScript / Frontend

**Error Message:**

Record the exact error without sensitive information.

**Cause:**

Describe the confirmed cause, or mark it as unknown.

**Solution:**

Describe the steps taken.

**Verification:**

Explain how the fix was tested.

**Status:** Open / In Progress / Resolved

## 14. Troubleshooting Rules

- Do not guess when an error message can be inspected.
- Back up important data before risky changes.
- Avoid changing multiple unrelated settings at once.
- Never share credentials in screenshots or logs.
- Test fixes locally before deploying them.
- Document recurring or important issues.

---

**End of Document**