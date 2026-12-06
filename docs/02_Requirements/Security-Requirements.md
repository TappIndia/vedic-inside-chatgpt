# Vedic Insight – Security Requirements

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the security requirements for the Vedic Insight website and its supporting application infrastructure.

The objectives are to:

- Protect customer and business information.
- Prevent unauthorized access.
- Secure user authentication and sessions.
- Protect application data and database records.
- Secure online payment operations.
- Prevent common web application vulnerabilities.
- Maintain the confidentiality, integrity and availability of the platform.

Security controls must be implemented at both application and infrastructure levels.

## 2. Security Scope

Security requirements apply to:

- Public website.
- Admin Panel.
- Astrologer Dashboard.
- Customer Dashboard.
- User authentication.
- Service request forms.
- Customer birth information.
- Order management.
- Payment processing.
- File uploads and downloads.
- Database.
- APIs and server-side endpoints.
- Third-party integrations.
- Hosting and deployment environment.

## 3. Authentication Requirements

### 3.1 User Authentication

The platform must provide secure authentication for registered users.

Requirements:

- Users must authenticate before accessing protected features.
- Admin, Astrologer and Customer accounts must have appropriate access restrictions.
- Authentication must be validated on the server.
- Invalid login attempts must return safe error messages.
- Login forms must use secure validation.
- Logout must properly invalidate the authenticated session.

### 3.2 Password Requirements

- Passwords must never be stored in plain text.
- Passwords must be securely hashed using PHP's supported password hashing functions, preferably Argon2id where supported or bcrypt.
- Password verification must use secure password verification functions.
- Password reset must use a secure, time-limited verification process.
- Password reset tokens must be single-use.
- Password changes should invalidate other active sessions where appropriate.
- Passwords must not be included in logs or error messages.

### 3.3 Login Protection

The system should implement:

- Login attempt rate limiting.
- Temporary protection against repeated failed attempts.
- Secure authentication error messages.
- Protection against automated login abuse.
- Additional verification for sensitive administrative access where appropriate.

## 4. Authorization and Access Control

The platform must use server-side Role-Based Access Control (RBAC).

Initial roles:

1. Admin
2. Astrologer
3. Customer

Requirements:

- Every protected route must verify authentication.
- Every protected action must verify authorization.
- Permissions must be checked on the server.
- Hiding buttons or links in the frontend is not sufficient security.
- Users must not gain access by modifying URLs, form fields or request parameters.
- Customer data must be restricted to the authenticated customer.
- Astrologer data must be restricted to assigned work.
- Administrative functions must be restricted to authorized Admin users.

All authorization failures must be handled safely.

## 5. Session Security

Requirements:

- Use secure session handling.
- Regenerate the session identifier after successful authentication.
- Configure appropriate session expiration.
- Invalidate sessions during logout.
- Use secure cookie settings.
- Enable `HttpOnly` cookies.
- Enable `Secure` cookies in HTTPS production environments.
- Configure an appropriate `SameSite` cookie policy.
- Protect against session fixation.
- Avoid exposing session identifiers in URLs.
- Require re-authentication for particularly sensitive operations where appropriate.

## 6. Data Privacy and Protection

### 6.1 Customer Information

The platform may collect:

- Customer name.
- Email address.
- Phone number.
- Date of birth.
- Time of birth.
- Place of birth.
- Service-related questions.
- Order information.
- Other information necessary to provide purchased services.

Requirements:

- Collect only information necessary for the service.
- Restrict access to personal information.
- Protect sensitive customer data during transmission and storage.
- Do not expose private customer details in public URLs.
- Do not expose personal information in application error messages.
- Avoid collecting unnecessary personal information.
- Define appropriate data retention and deletion policies.
- Provide a privacy policy explaining data collection and usage.

### 6.2 Data Access

- Customers can access only their own private records.
- Astrologers can access only information necessary for assigned work.
- Admin access must be controlled and auditable.
- Database access must follow least-privilege principles.
- Sensitive information must not be exposed through public API responses.

### 6.3 Data Deletion and Retention

The platform should define policies for:

- Customer account deletion requests.
- Data retention periods.
- Order record retention.
- Payment record retention.
- Backup retention.
- Legal and regulatory retention requirements.

Deletion must not accidentally remove records that must legally be retained.

## 7. Database Security

Requirements:

- Use parameterized queries or CodeIgniter's Query Builder.
- Never construct SQL queries by directly concatenating untrusted input.
- Validate all database inputs.
- Use least-privilege database accounts.
- Do not expose database credentials in public files.
- Store environment-specific credentials outside publicly accessible directories.
- Disable unnecessary database remote access.
- Restrict database administration access.
- Back up the database regularly.
- Protect backup files from public access.
- Use appropriate database character encoding and collation.

## 8. Protection Against Common Web Vulnerabilities

### 8.1 SQL Injection

- Use CodeIgniter Query Builder or parameterized queries.
- Avoid unsafe raw SQL construction.
- Validate and normalize input.
- Do not trust client-side validation alone.

### 8.2 Cross-Site Scripting (XSS)

- Escape untrusted output according to its HTML, attribute, URL or JavaScript context.
- Use CodeIgniter's escaping facilities where appropriate.
- Do not render untrusted HTML directly.
- Sanitize any permitted rich-text content.
- Avoid unsafe DOM insertion of user-controlled content.
- Apply a Content Security Policy where practical.

### 8.3 Cross-Site Request Forgery (CSRF)

- Enable CodeIgniter CSRF protection for relevant state-changing requests.
- Validate CSRF tokens server-side.
- Do not use GET requests for state-changing operations.
- Protect sensitive forms and administrative actions.
- Review CSRF handling for AJAX requests.

### 8.4 Clickjacking

- Configure suitable anti-framing response headers.
- Use `Content-Security-Policy: frame-ancestors` where appropriate.
- Do not allow the website to be embedded by untrusted websites.

### 8.5 Open Redirects

- Validate redirect destinations.
- Avoid redirecting users to arbitrary URLs supplied through request parameters.
- Prefer internal route identifiers or allowlisted destinations.

### 8.6 Path Traversal

- Do not trust user-provided file paths.
- Restrict file access to approved directories.
- Validate file identifiers before download.
- Prevent access to application configuration and private files.

## 9. File Upload Security

The platform may support customer report files, profile images and other approved uploads.

Requirements:

- Allow only approved file types.
- Validate file extensions and actual file content.
- Set maximum file size limits.
- Generate safe server-side filenames.
- Do not trust the original uploaded filename.
- Prevent executable files from being uploaded.
- Store private files outside the public web root where practical.
- Restrict access to private downloads.
- Verify authorization before serving a private file.
- Scan uploaded files for malware where practical.
- Do not execute uploaded content.
- Apply appropriate storage and retention policies.

## 10. Payment Security

The platform must use an approved payment gateway.

Requirements:

- Use HTTPS for all payment-related communication.
- Do not store raw card numbers, CVV values or payment credentials.
- Prefer gateway-hosted checkout or tokenized payment flows.
- Verify payment results on the server.
- Validate payment gateway signatures or webhook authenticity.
- Prevent duplicate payment processing.
- Verify order references and payment amounts.
- Handle failed, pending and successful payment states safely.
- Maintain transaction references.
- Restrict refund operations to authorized users.
- Log important payment administration actions without storing sensitive credentials.

The browser redirect after payment must not be treated as sufficient proof of successful payment.

## 11. API and AJAX Security

Requirements:

- Authenticate protected API requests.
- Enforce role and permission checks.
- Validate request data.
- Apply rate limiting to sensitive endpoints.
- Use secure response formats.
- Avoid returning unnecessary personal information.
- Restrict permitted HTTP methods.
- Validate content types where appropriate.
- Protect state-changing requests against CSRF or use an appropriate authenticated API security mechanism.
- Do not expose internal errors or stack traces.

## 12. HTTPS and Network Security

Production requirements:

- HTTPS must be enabled across the entire website.
- HTTP traffic should redirect to HTTPS.
- Use a valid SSL/TLS certificate.
- Use secure TLS configurations supported by the hosting environment.
- Configure HSTS after HTTPS deployment is verified.
- Avoid mixed content.
- Protect administrative access.
- Restrict unnecessary exposed server ports.
- Disable insecure services and protocols.

Local WAMP development may use HTTP, but production must use HTTPS.

## 13. Security Headers

The production application should configure appropriate HTTP security headers.

Recommended headers include:

- Content-Security-Policy.
- Strict-Transport-Security.
- X-Content-Type-Options.
- Referrer-Policy.
- Permissions-Policy.
- Frame protection through CSP `frame-ancestors`.

Header values must be tested against the website's actual assets, scripts, payment gateway and third-party integrations.

Do not apply an unnecessarily restrictive policy that breaks required functionality.

## 14. Admin Panel Security

The Admin Panel requires stronger protection because it controls the platform.

Requirements:

- Admin routes must require Admin authorization.
- Use strong password policies.
- Enable additional authentication protection where practical.
- Apply rate limiting to login attempts.
- Require confirmation for destructive or sensitive actions.
- Log important administrative activities.
- Restrict access to sensitive settings.
- Do not expose administrative routes or data through public endpoints.
- Automatically expire inactive sessions according to policy.

## 15. Astrologer and Customer Security

### 15.1 Astrologer

- Astrologers must access only assigned orders.
- Customer details must be limited to the information necessary for service delivery.
- Internal work notes must remain private.
- Astrologers must not access payment credentials.
- Astrologers must not modify administrative settings.

### 15.2 Customer

- Customers must access only their own records.
- Customers must not modify payment verification status.
- Customers must not access internal work notes.
- Customers must not access another user's files or reports.
- Sensitive account actions must require proper authorization.

## 16. Logging and Monitoring

The platform should maintain security-related logs.

Events should include:

- Successful and failed login attempts.
- Password reset requests.
- Account activation and deactivation.
- Permission changes.
- Unauthorized access attempts.
- Important administrative changes.
- Order assignment changes.
- Payment verification actions.
- Refund actions.
- Security-related application errors.

Requirements:

- Logs must include relevant timestamps.
- Logs must identify the acting account where appropriate.
- Logs must not contain passwords, session secrets or payment credentials.
- Access to logs must be restricted.
- Log retention must follow an approved policy.
- Suspicious activity should be reviewed.

## 17. Error Handling

Requirements:

- Production must not display detailed PHP errors.
- Stack traces must not be exposed to website visitors.
- Database errors must not reveal schema or credentials.
- User-facing messages should be safe and understandable.
- Detailed technical errors should be recorded in protected logs.
- Development and production error configurations must be separate.

## 18. Backup and Recovery Security

Requirements:

- Maintain regular database backups.
- Maintain backups of important application files and assets.
- Protect backups with access restrictions.
- Encrypt backups containing sensitive information where appropriate.
- Define backup retention periods.
- Test backup restoration periodically.
- Restrict backup access to authorized personnel.
- Never store publicly accessible backup archives inside the web root.

## 19. Third-Party Integration Security

Third-party integrations may include:

- Payment gateways.
- Email services.
- SMS services.
- Analytics tools.
- External APIs.

Requirements:

- Use trusted providers.
- Protect API credentials.
- Store secrets outside publicly accessible files.
- Validate incoming webhooks.
- Use HTTPS for integrations.
- Request only necessary permissions.
- Review third-party data handling and privacy practices.
- Rotate compromised or exposed credentials promptly.

## 20. Development and Deployment Security

### Development

- Keep secrets out of source control.
- Use environment-specific configuration.
- Keep dependencies updated.
- Review third-party packages before installation.
- Do not use production customer data unnecessarily in development.
- Use safe test payment credentials in development environments.

### Deployment

- Disable production debugging.
- Protect environment configuration files.
- Set appropriate file and directory permissions.
- Remove unnecessary development tools and files.
- Configure secure server headers.
- Enable HTTPS.
- Restrict access to logs and backups.
- Review deployment configuration before public launch.

## 21. Security Testing

Before launch, the project should undergo security testing.

Testing should cover:

- Authentication.
- Authorization.
- Session management.
- Password reset.
- Customer data isolation.
- Astrologer assignment isolation.
- SQL injection.
- XSS.
- CSRF.
- File upload validation.
- Payment verification.
- Webhook verification.
- Rate limiting.
- Security headers.
- Backup access restrictions.
- Error handling.

Critical security issues must be resolved before production launch.

## 22. Incident Response

The project should maintain a basic security incident response process.

Steps:

1. Identify the suspected incident.
2. Restrict affected access or systems.
3. Preserve relevant logs and evidence.
4. Assess affected data and services.
5. Resolve the underlying vulnerability.
6. Restore services safely.
7. Notify affected parties or authorities where legally required.
8. Document the incident and corrective actions.

## 23. Security Responsibility

| Area | Responsible Role |
|---|---|
| Overall security policy | Project Owner |
| Application security implementation | Developer |
| User and role management | Admin |
| Customer data handling | Authorized Admin and assigned Astrologer |
| Payment administration | Authorized Admin |
| Hosting and server security | Hosting/Infrastructure Administrator |
| Security review | Authorized Technical Reviewer |

## 24. Acceptance Criteria

The security implementation will be accepted when:

- Authentication is secure.
- Passwords are securely hashed.
- Role-based access is enforced server-side.
- Customer data is isolated.
- Astrologer access is limited to assigned work.
- CSRF protection is implemented.
- SQL injection and XSS protections are implemented.
- File uploads are validated and protected.
- Payment verification is performed server-side.
- Production uses HTTPS.
- Sensitive configuration files are protected.
- Security logs are maintained.
- Backups are protected.
- Production errors do not expose sensitive technical information.
- Critical security issues are resolved before launch.

## 25. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/02_Requirements/Project-Requirements.md`
- `docs/02_Requirements/Functional-Requirements.md`
- `docs/02_Requirements/Non-Functional-Requirements.md`
- `docs/02_Requirements/User-Roles-and-Permissions.md`
- `docs/02_Requirements/Multilingual-Requirements.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/06_Setup/CodeIgniter-Setup.md`
- `docs/11_Development/Coding-Standards.md`
- `docs/11_Development/PHP-Guidelines.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia