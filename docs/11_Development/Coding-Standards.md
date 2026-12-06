# Vedic Insight – Coding Standards

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Development Guideline  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document defines the coding standards for the Vedic Insight project.

All developers should follow these guidelines to maintain consistent, readable, secure, and maintainable code.

## 2. Technology Stack

| Technology | Standard |
|---|---|
| Backend Framework | CodeIgniter 4 |
| Backend Language | PHP 8.2+ |
| Database | MySQL 8+ |
| Frontend CSS | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local Environment | WAMP |
| Markup | HTML5 |
| Data Format | JSON where required |

## 3. General Coding Principles

- Write clean, readable, and maintainable code.
- Use meaningful names for variables, functions, classes, and files.
- Avoid unnecessary code duplication.
- Keep business logic separate from presentation.
- Follow the existing project architecture.
- Prefer reusable components for repeated functionality.
- Avoid hardcoding configurable business or design values.
- Add comments only where they improve understanding.
- Remove unused code and temporary debugging statements before completion.

## 4. Naming Conventions

| Item | Convention | Example |
|---|---|---|
| PHP Classes | PascalCase | `ServiceController` |
| PHP Methods | camelCase | `getActiveServices()` |
| PHP Variables | camelCase | `$serviceName` |
| Constants | UPPER_SNAKE_CASE | `DEFAULT_LANGUAGE` |
| Database Tables | snake_case | `service_categories` |
| Database Columns | snake_case | `created_at` |
| JavaScript Functions | camelCase | `initializeSlider()` |
| CSS Custom Properties | kebab-case | `--color-primary` |
| View Files | lowercase with hyphens where appropriate | `service-details.php` |

Follow CodeIgniter 4 naming and autoloading conventions for framework-specific files.

## 5. PHP and CodeIgniter Standards

- Follow CodeIgniter 4 conventions.
- Use controllers for request handling.
- Use models for database operations.
- Use views for presentation.
- Use validation for incoming user data.
- Use migrations and seeders for database structure and initial data.
- Use framework-supported routing and security features.
- Avoid placing complex business logic directly in view files.
- Use dependency injection or suitable framework services where appropriate.

Detailed PHP rules are maintained in `PHP-Guidelines.md`.

## 6. Frontend Standards

### HTML

- Use semantic HTML5 elements.
- Maintain valid and accessible markup.
- Use descriptive attributes and meaningful IDs or classes.
- Provide alternative text for meaningful images.
- Avoid unnecessary nested elements.

### CSS and Tailwind

- Use Tailwind CSS v4 CLI.
- Follow the centralized theme architecture.
- Use CSS variables for shared theme values.
- Avoid unnecessary inline styles.
- Do not introduce another CSS framework without approval.
- Keep section-specific CSS inside its designated section view, as defined by the project architecture.

### JavaScript

- Use Vanilla JavaScript.
- Avoid unnecessary external dependencies.
- Keep code modular and maintainable.
- Scope DOM selectors to the relevant component where possible.
- Avoid global variables unless explicitly required.
- Support keyboard interaction and reduced-motion preferences where applicable.

Detailed frontend rules are maintained in:

- `CSS-Guidelines.md`
- `JavaScript-Guidelines.md`

## 7. Architecture and File Organization

Follow the approved project structure.

Important locations include:

- `app/Controllers/`
- `app/Models/`
- `app/Views/website/`
- `app/Views/website/layouts/`
- `app/Views/website/pages/`
- `app/Views/website/sections/`
- `resources/css/`
- `resources/js/`
- `public/assets/`

Section-specific CSS and JavaScript should remain inside the corresponding section view when required by the approved architecture. Shared functionality belongs in the appropriate global files.

Do not create separate section CSS files unless the project owner approves an architecture change.

## 8. Database Standards

- Use consistent snake_case naming.
- Define appropriate primary and foreign keys.
- Use indexes for frequently queried columns where justified.
- Use transactions for operations requiring atomicity.
- Use migrations to manage schema changes.
- Avoid storing duplicate or unnecessary data.
- Validate data before database operations.
- Never build SQL queries by directly concatenating untrusted input.

## 9. Security Standards

- Validate and sanitize incoming data appropriately.
- Use framework-supported CSRF protection.
- Escape output to prevent cross-site scripting.
- Use password hashing provided by secure PHP/framework APIs.
- Enforce role-based access control.
- Protect sensitive configuration and credentials.
- Never commit production secrets to Git.
- Use secure file upload validation.
- Apply authorization checks on protected operations.

## 10. Git and Version Control

- Use meaningful commit messages.
- Keep commits focused on related changes.
- Avoid committing generated files, secrets, logs, and temporary files.
- Review changes before committing.
- Do not overwrite approved project files without checking their current version.
- Keep important project decisions documented.

## 11. Code Review Checklist

Before considering a change complete, verify:

- [ ] Code follows project naming conventions.
- [ ] Code follows the approved architecture.
- [ ] No unnecessary duplication exists.
- [ ] Input validation and output escaping are handled.
- [ ] Database operations are safe.
- [ ] Responsive behavior is considered.
- [ ] Accessibility requirements are considered.
- [ ] No temporary debugging code remains.
- [ ] Relevant documentation is updated.
- [ ] Changes have been tested.

## 12. Enforcement

These standards apply to new development and relevant modifications to existing code.

If a standard needs to change, record the reason and approval in the project decision log before updating related guidelines.

---

**End of Document**