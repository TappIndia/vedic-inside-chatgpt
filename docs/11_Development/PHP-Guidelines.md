# Vedic Insight – PHP Development Guidelines

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Development Guideline  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document defines PHP development standards for the Vedic Insight project.

All PHP development must follow CodeIgniter 4 conventions and maintain security, readability, performance, and maintainability.

## 2. PHP Environment

| Item | Requirement |
|---|---|
| PHP Version | 8.2 or higher |
| Framework | CodeIgniter 4 |
| Local Server | WAMP |
| Database | MySQL 8+ |
| Coding Style | PSR-12 principles, adapted to CodeIgniter conventions |

Verify the actual installed PHP version before development and deployment.

## 3. PHP Coding Standards

- Use `<?php` for PHP opening tags.
- Use four spaces for indentation.
- Use meaningful variable and method names.
- Follow PSR-12 formatting principles.
- Use type declarations where practical.
- Use strict comparisons (`===` and `!==`) where appropriate.
- Keep methods focused on a single responsibility.
- Avoid deeply nested conditional structures.
- Do not use deprecated PHP functions.
- Avoid closing PHP tags in PHP-only files.

Example:

```php
<?php

namespace App\Controllers;

class Services extends BaseController
{
    public function index()
    {
        return view('website/pages/services');
    }
}
```

## 4. CodeIgniter 4 Architecture

Follow the framework's MVC structure.

### Controllers

Controllers should:

- Handle HTTP requests.
- Validate request data.
- Coordinate models and services.
- Return appropriate views or responses.
- Enforce authorization where required.

Avoid placing large business workflows directly in controllers.

### Models

Models should:

- Handle database-related operations.
- Define allowed fields.
- Apply suitable validation rules.
- Use CodeIgniter model features appropriately.
- Avoid exposing sensitive fields.

### Views

Views should:

- Handle presentation only.
- Use escaped output for untrusted data.
- Avoid complex business logic.
- Reuse layouts and partials where appropriate.
- Follow the approved website view architecture.

### Services and Libraries

Use service classes or suitable reusable components for complex business operations that should not belong in controllers or views.

## 5. Naming Conventions

| Element | Convention | Example |
|---|---|---|
| Classes | PascalCase | `ServiceController` |
| Methods | camelCase | `getActiveServices()` |
| Variables | camelCase | `$serviceName` |
| Constants | UPPER_SNAKE_CASE | `DEFAULT_LANGUAGE` |
| Database tables | snake_case | `service_orders` |
| Model files | PascalCase | `ServiceModel.php` |
| Controller files | PascalCase | `Services.php` |

Follow CodeIgniter 4 autoloading and namespace conventions.

## 6. Input Validation

- Validate all user-submitted data.
- Use CodeIgniter validation services.
- Validate data on the server even when client-side validation exists.
- Apply suitable length, format, type, and range checks.
- Reject invalid or unexpected input.
- Never trust hidden form fields or client-provided role information.

Example:

```php
$rules = [
    'name' => 'required|min_length[2]|max_length[100]',
    'email' => 'required|valid_email',
];

if (! $this->validate($rules)) {
    return redirect()->back()
        ->withInput()
        ->with('errors', $this->validator->getErrors());
}
```

Adjust validation rules to the actual form and business requirements.

## 7. Database Operations

- Use CodeIgniter models, Query Builder, or parameterized queries.
- Never concatenate untrusted values into SQL statements.
- Use transactions for multi-step operations requiring atomicity.
- Use database migrations for schema changes.
- Use seeders for controlled initial data.
- Handle database errors safely.
- Avoid unnecessary queries inside loops.

## 8. Security

### Authentication and Authorization

- Use secure authentication practices.
- Hash passwords using PHP's `password_hash()` or an approved framework authentication solution.
- Verify passwords securely.
- Enforce permissions on the server.
- Never rely only on hiding frontend controls.
- Protect Admin, Astrologer, and Customer operations according to their permissions.

### Output Escaping

Escape dynamic output in views.

Example:

```php
<?= esc($service['name']) ?>
```

Use appropriate escaping for the output context, including HTML attributes and JavaScript data.

### CSRF Protection

Use CodeIgniter's CSRF protection for applicable state-changing requests.

### Sensitive Information

- Do not expose passwords, API keys, payment secrets, or database credentials.
- Store environment-specific secrets in protected configuration.
- Do not include sensitive data in error messages or logs.

## 9. Error and Exception Handling

- Use CodeIgniter's error handling mechanisms.
- Log technical details securely.
- Display user-friendly error messages.
- Never expose stack traces or database credentials in production.
- Handle expected failures explicitly.
- Do not silently ignore important exceptions.

## 10. File Uploads

For customer and astrologer uploads:

- Validate file extensions and MIME types.
- Enforce file size limits.
- Generate safe server-side filenames.
- Reject executable and unexpected file types.
- Store uploads outside publicly executable locations where practical.
- Restrict access to private documents.
- Never trust the original filename.

## 11. Configuration Management

- Use environment-specific configuration.
- Keep production secrets outside source control.
- Use CodeIgniter environment configuration appropriately.
- Avoid hardcoding URLs, credentials, and environment-specific paths.
- Keep local and production settings separate.

## 12. Performance

- Avoid unnecessary database queries.
- Use pagination for large datasets.
- Select only required columns.
- Use caching where it provides measurable benefit.
- Avoid expensive operations during every request.
- Optimize image and file processing.

## 13. Testing

Test PHP changes for:

- Valid and invalid input.
- Authentication and authorization.
- Database success and failure cases.
- Error handling.
- Security-sensitive operations.
- Expected behavior across user roles.

Use automated tests where appropriate.

## 14. PHP Review Checklist

- [ ] Code follows PHP and CodeIgniter conventions.
- [ ] Namespaces and class names are correct.
- [ ] Input validation is implemented.
- [ ] Database operations are safe.
- [ ] Output is escaped appropriately.
- [ ] Authorization is enforced.
- [ ] Sensitive information is protected.
- [ ] Errors are handled safely.
- [ ] No deprecated functions are used.
- [ ] Relevant tests have been completed.

## 15. Related Documents

- `docs/11_Development/Coding-Standards.md`
- `docs/11_Development/CSS-Guidelines.md`
- `docs/11_Development/JavaScript-Guidelines.md`
- `docs/02_Requirements/Security-Requirements.md`
- `docs/03_Architecture/System-Architecture.md`

---

**End of Document**