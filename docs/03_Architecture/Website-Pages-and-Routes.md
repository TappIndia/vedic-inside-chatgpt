# Vedic Insight – Website Pages and Routes

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Proposed – Pending Route Approval

## 1. Purpose

This document defines the planned website pages, URL structure and routing conventions for Vedic Insight.

It provides a reference for organizing public pages, customer accounts, astrologer access and administration.

The routes in this document are proposed conventions, not confirmation that these routes already exist in the application. Existing CodeIgniter routes must be inspected before implementation.

## 2. Routing Principles

1. Use CodeIgniter 4 routing conventions.
2. Keep URLs readable, meaningful and SEO-friendly.
3. Use lowercase URLs and hyphens between words.
4. Avoid exposing internal controller or database details in URLs.
5. Separate public, customer, astrologer and admin routes.
6. Apply authentication and authorization to protected routes.
7. Use server-side validation for all submitted data.
8. Avoid duplicate routes for the same purpose.
9. Preserve existing working routes unless an approved change is required.
10. Keep multilingual URL behavior consistent across the website.

## 3. Main Website Areas

The application is expected to have four primary areas:

| Area | Purpose | Access |
|---|---|---|
| Public Website | Homepage, services, pricing and informational pages | Everyone |
| Customer Area | Customer profile, bookings and account information | Authenticated customers |
| Astrologer Area | Assigned consultations and relevant work | Authorized astrologers |
| Admin Panel | Website, users, services and application management | Authorized administrators |

## 4. Public Website Pages

The following pages are proposed for the public website.

| Page | Proposed URL | Status |
|---|---|---|
| Homepage | `/` | Required |
| About Us | `/about` | Proposed |
| Astrology Services | `/services` | Required |
| Service Details | `/services/{slug}` | Proposed |
| Pricing | `/pricing` | Required |
| How It Works | `/how-it-works` | Proposed |
| Contact Us | `/contact` | Proposed |
| Frequently Asked Questions | `/faq` | Proposed |
| Privacy Policy | `/privacy-policy` | Required before launch |
| Terms and Conditions | `/terms-and-conditions` | Required before launch |
| Refund Policy | `/refund-policy` | Required before launch |

The final list must be confirmed against the business requirements and existing application.

## 5. Homepage Architecture

The homepage will be assembled through the following 13 independent sections, in the approved order:

1. Announcement Bar
2. Navigation
3. Hero Slider
4. Trust Indicators
5. About VedicInsight
6. Services
7. Pricing
8. Why Choose VedicInsight
9. How It Works
10. Testimonials
11. FAQ
12. Final CTA
13. Footer

These are homepage sections, not separate URL routes.

Their individual implementation will follow the corresponding section prompts and module documentation.

## 6. Service URLs

The public services page should display the approved active service catalog.

The initial active services are:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Partner Secret Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

Proposed URL pattern:

```text
/services
/services/birth-chart-analysis
/services/kundli-matching
/services/career-business-guidance
/services/marriage-relationship-guidance
/services/financial-astrology
/services/horoscope-predictions
/services/partner-secret-insights
/services/rival-opposition-insights
/services/shatru-shanti-raksha-guidance
```

Service detail URLs should use configurable SEO-friendly slugs.

The application must not depend on hardcoded service routes for every individual service. A reusable service-detail route should resolve the service using its configured slug.

Inactive services must not appear in public listings unless explicitly enabled.

## 7. Authentication Routes

The following route patterns are proposed:

| Purpose | Proposed URL |
|---|---|
| Login | `/login` |
| Registration | `/register` |
| Logout | `/logout` |
| Forgot Password | `/forgot-password` |
| Reset Password | `/reset-password` |
| Email Verification | `/verify-email` |

Authentication methods and verification requirements must be finalized separately.

Logout and other state-changing operations must use appropriate HTTP methods and security protections.

## 8. Customer Routes

Proposed customer area:

| Page | Proposed URL |
|---|---|
| Customer Dashboard | `/customer/dashboard` |
| My Profile | `/customer/profile` |
| My Bookings | `/customer/bookings` |
| Booking Details | `/customer/bookings/{id}` |
| My Payments | `/customer/payments` |
| Account Settings | `/customer/settings` |

All customer routes must require customer authentication and enforce ownership checks.

A customer must not be able to access another customer's booking or payment information by changing a URL identifier.

## 9. Astrologer Routes

Proposed astrologer area:

| Page | Proposed URL |
|---|---|
| Astrologer Dashboard | `/astrologer/dashboard` |
| Astrologer Profile | `/astrologer/profile` |
| Assigned Bookings | `/astrologer/bookings` |
| Booking Details | `/astrologer/bookings/{id}` |
| Availability | `/astrologer/availability` |
| Account Settings | `/astrologer/settings` |

Access must be restricted to authorized astrologers.

Astrologers should only access bookings and customer information assigned to them and permitted by the application.

## 10. Admin Routes

Proposed admin area:

| Module | Proposed URL |
|---|---|
| Admin Dashboard | `/admin` |
| Website Settings | `/admin/settings` |
| Appearance and Themes | `/admin/settings/appearance` |
| Homepage Management | `/admin/homepage` |
| Service Management | `/admin/services` |
| Pricing Management | `/admin/pricing` |
| Customer Management | `/admin/customers` |
| Astrologer Management | `/admin/astrologers` |
| Booking Management | `/admin/bookings` |
| Payment Management | `/admin/payments` |
| Language Management | `/admin/languages` |

The final admin route structure must follow the approved admin-panel architecture.

All admin routes must enforce server-side admin authorization.

## 11. Language and URL Strategy

The project must support a multilingual architecture.

Prompt 02 specifies these seven languages:

- English (`en`)
- Hindi (`hi`)
- Marathi (`mr`)
- Kannada (`kn`)
- Tamil (`ta`)
- Telugu (`te`)
- Malayalam (`ml`)

However, the current project launch requirement is Hindi and English initially, with additional languages planned later.

**Pending confirmation:** Finalize whether all seven languages should be enabled at launch or introduced progressively.

Proposed URL strategy:

```text
/en/
/hi/
/en/services
/hi/services
/en/about
/hi/about
```

English is the default language. Whether English URLs should omit the `/en` prefix must be decided before route implementation.

The routing system should avoid duplicate or conflicting URLs and should support appropriate canonical URLs and language metadata.

## 12. CodeIgniter 4 Route Organization

Routes should be organized using CodeIgniter 4's routing conventions.

Conceptual grouping:

```php
// Public website routes
$routes->get('/', 'Home::index');
$routes->get('services', 'Services::index');
$routes->get('services/(:segment)', 'Services::show/$1');
$routes->get('pricing', 'Pricing::index');

// Customer routes
$routes->group('customer', ['filter' => 'customerAuth'], static function ($routes) {
    $routes->get('dashboard', 'Customer\Dashboard::index');
    $routes->get('profile', 'Customer\Profile::index');
    $routes->get('bookings', 'Customer\Bookings::index');
});

// Astrologer routes
$routes->group('astrologer', ['filter' => 'astrologerAuth'], static function ($routes) {
    $routes->get('dashboard', 'Astrologer\Dashboard::index');
});

// Admin routes
$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('services', 'Admin\Services::index');
});
```

**Important:** This is an illustrative route organization, not ready-to-paste implementation code. Controller names, namespaces, filters and existing route conventions must be checked in the actual project before use.

## 13. HTTP Method Conventions

Use appropriate HTTP methods:

| Method | Intended Use |
|---|---|
| GET | Display pages and retrieve information |
| POST | Submit forms and create records |
| PUT/PATCH | Update existing records |
| DELETE | Delete records where deletion is permitted |

Use POST, PUT/PATCH or DELETE for state-changing operations rather than performing changes through GET requests.

Use CSRF protection and server-side validation where applicable.

## 14. SEO and URL Requirements

Public pages should support:

- Unique page titles.
- Meta descriptions.
- SEO-friendly slugs.
- Canonical URLs.
- Appropriate language metadata.
- XML sitemap integration.
- Appropriate robots directives.
- Structured data where relevant.

Private customer, astrologer and admin pages should not be exposed as public search results.

Service slugs should be stable. If an existing public slug changes, use an appropriate redirect strategy.

## 15. Route Security

1. Protect private routes with authentication filters.
2. Enforce role-based authorization on the server.
3. Verify resource ownership for customer data.
4. Restrict astrologer access to authorized assignments.
5. Protect admin routes and sensitive operations.
6. Validate route parameters before database operations.
7. Do not expose sensitive information through URL parameters.
8. Use secure payment verification and protected callbacks.
9. Return appropriate 404 or 403 responses.
10. Avoid revealing internal application details in error messages.

## 16. Related Documents

- `System-Architecture.md`
- `Homepage-Layout-and-Section-Order.md`
- `View-File-Architecture.md`
- `Database-Architecture.md`
- `Multilingual-Requirements.md`
- `Security-Requirements.md`

## 17. Pending Decisions

The following items must be finalized before route implementation:

- Complete public page list.
- Final login and registration workflow.
- Final customer and astrologer dashboard requirements.
- Admin-panel route and module structure.
- Language URL prefix strategy.
- Whether all seven languages are enabled at launch.
- Booking and payment URL workflows.
- Final controller and filter naming conventions.

Do not treat proposed URLs as existing or approved routes until they have been checked against the application and confirmed.

---

**End of Document**