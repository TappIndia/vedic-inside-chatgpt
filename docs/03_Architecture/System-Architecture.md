# Vedic Insight – System Architecture

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Proposed – Pending Architecture Approval

## 1. Purpose

This document defines the high-level technical architecture of the Vedic Insight website.

It explains the main application layers, technology stack, responsibilities, data flow and integration approach.

Detailed implementation specifications will be maintained in separate architecture and development documents.

## 2. Technology Stack

| Layer | Technology |
|---|---|
| Backend Framework | CodeIgniter 4 |
| Programming Language | PHP 8.2+ |
| Database | MySQL 8+ |
| Frontend CSS | Tailwind CSS v4 CLI |
| Frontend JavaScript | Vanilla JavaScript |
| Local Development | WAMP |
| Frontend Languages | Hindi and English initially |
| Payment | Online payment gateway – provider to be finalized |

Actual installed versions and production compatibility must be verified before deployment.

## 3. High-Level Architecture

The application will follow a layered architecture.

```text
Customer / Astrologer / Admin
              |
              v
       Web Browser
              |
              v
     CodeIgniter 4 Routes
              |
              v
        Controllers
              |
       +------+------+
       |             |
       v             v
    Services       Filters
       |
       v
    Models
       |
       v
     MySQL Database

Controllers
     |
     v
    Views
     |
     +--> Tailwind CSS
     |
     +--> Vanilla JavaScript
     |
     +--> Website Assets
```

This is a conceptual architecture. Exact classes, routes, database tables and implementation details will be documented separately.

## 4. Main Application Layers

### 4.1 Presentation Layer

Responsible for displaying the website interface.

Responsibilities:
- Homepage and public website pages.
- Announcement bar and navigation.
- Hero slider and homepage sections.
- Astrology service cards and pricing plans.
- Forms, buttons and interactive components.
- Hindi and English content presentation.
- Responsive layouts for desktop, tablet and mobile.

The presentation layer will use CodeIgniter views, Tailwind CSS v4 and Vanilla JavaScript.

### 4.2 Routing Layer

CodeIgniter 4 routing will direct incoming requests to the appropriate controllers.

Responsibilities:
- Public website routes.
- Authentication routes.
- Customer routes.
- Astrologer routes.
- Admin routes.
- Booking and payment-related routes.

Route definitions and URL conventions will be maintained in `Website-Pages-and-Routes.md`.

### 4.3 Controller Layer

Controllers will receive requests, validate input and coordinate application operations.

Responsibilities:
- Process incoming requests.
- Apply authorization and validation.
- Call appropriate services and models.
- Prepare data for views.
- Return appropriate responses.

Controllers should not contain unnecessary database queries or complex business logic.

### 4.4 Business Logic Layer

Reusable application services will handle business operations.

Potential responsibilities include:
- User and account management.
- Astrology service management.
- Booking management.
- Payment processing.
- Appointment management.
- Notification handling.
- Language and content management.

The final service classes and module boundaries will be determined during detailed architecture design.

### 4.5 Model and Data Layer

CodeIgniter models will manage database interactions.

Responsibilities:
- Read and write application data.
- Apply database-related validation where appropriate.
- Support relationships between application entities.
- Maintain consistent data access patterns.

Database tables, relationships and indexes will be documented in `Database-Architecture.md`.

### 4.6 Database Layer

MySQL will store the application's persistent information.

Expected data categories include:
- Users and role information.
- Website settings and appearance configuration.
- Astrology services and service-card configuration.
- Pricing and service packages.
- Bookings and appointments.
- Payment transaction records.
- Multilingual content.
- Notifications and application records.

The final schema must be designed before production implementation.

## 5. User Roles

The application will support three primary roles.

| Role | Main Responsibilities |
|---|---|
| Admin | Manage website settings, users, services, pricing, bookings and application operations |
| Astrologer | Manage assigned consultations, customer interactions and relevant service work |
| Customer | Browse services, submit details, book services and access relevant account information |

Access must be controlled through server-side authentication and authorization.

Hiding a menu item or button in the frontend must never be treated as sufficient authorization.

## 6. Website and Admin Architecture

The application will have two main functional areas.

### 6.1 Public Website

The public website will provide:
- Homepage.
- Astrology services.
- Service details.
- Pricing information.
- About and contact information.
- FAQs and testimonials.
- Customer registration and login.
- Booking entry points.

### 6.2 Admin Panel

The admin panel will provide centralized management of:
- Website settings.
- Active website theme.
- Homepage content and sections.
- Service catalog and service cards.
- Pricing and packages.
- Customer and astrologer accounts.
- Bookings and appointments.
- Payment records.
- Language-related content.

The exact admin modules and permissions will be defined in separate documents.

## 7. Dynamic Configuration

Frequently changing website content and appearance should be configurable rather than hardcoded.

Examples:
- Active website theme.
- Service visibility and display order.
- Service-card content and design settings.
- Homepage section visibility.
- Pricing information.
- Website language and content settings.

The service-card system must support global defaults and individual card overrides.

Configuration changes must be validated and safely applied. Admin users must not be allowed to execute arbitrary JavaScript or inject unrestricted HTML through configuration fields.

## 8. Centralized Theme Architecture

The website must support changing its visual theme through one centralized setting.

Proposed mechanism:

1. Admin selects an available theme from Website Settings → Appearance.
2. The selected theme identifier is stored in the database.
3. CodeIgniter renders the selected theme identifier on the root website element using a `data-theme` attribute.
4. CSS variables define the theme's colors and visual properties.
5. Website sections use shared theme variables instead of hardcoded theme colors.

Conceptual example:

```html
<html lang="en" data-theme="default">
```

The actual theme identifiers, variables and theme-switching implementation will be defined in `Color-Palette.md` and the relevant development documentation.

## 9. Frontend Asset Architecture

The frontend will use:

- Tailwind CSS v4 CLI for styling.
- Vanilla JavaScript for interactive functionality.
- Shared global styles for common website behavior.
- Section-specific CSS and JavaScript kept within the corresponding section view when required by the approved project rules.
- Page-specific code kept with its respective page.
- Global settings and shared functionality maintained in their designated global locations.

The detailed file paths and asset-loading rules will be defined in:

- `View-File-Architecture.md`
- `CSS-JavaScript-Architecture.md`
- `Asset-and-Image-Architecture.md`

## 10. Multilingual Architecture

Hindi and English will be supported initially.

The architecture should allow additional languages to be introduced later without redesigning the entire application.

Requirements:
- Keep user-facing text separate from business logic.
- Use a consistent translation mechanism.
- Support language selection.
- Store language-specific content appropriately.
- Consider Unicode support in the database.
- Ensure layouts work with both Hindi and English text.

Detailed implementation will be defined in `Multilingual-Requirements.md` and the relevant architecture documents.

## 11. Booking and Payment Architecture

The application will support online service bookings and payments.

The conceptual flow is:

1. Customer selects an available service.
2. Customer provides the required information.
3. Application validates the booking request.
4. Booking information is stored.
5. Customer proceeds to the payment gateway when payment is required.
6. Payment result is verified server-side.
7. Booking status is updated according to the verified result.
8. Relevant users receive appropriate status updates.

Payment provider, webhook handling, transaction states, refunds and security requirements must be finalized in the payment-module design.

Never treat a browser redirect alone as proof of successful payment.

## 12. Security Architecture

Security must be applied across all application layers.

Key requirements:
- Server-side input validation.
- Output escaping.
- Authentication and role-based authorization.
- CSRF protection where applicable.
- Secure password handling.
- Session security.
- Database query protection.
- Secure payment verification.
- Restricted file uploads.
- Safe handling of administrative configuration.
- Production error handling and logging.

Detailed requirements will be maintained in `Security-Requirements.md` and `Security-Guidelines.md`.

## 13. Development Principles

1. Follow CodeIgniter 4 conventions.
2. Separate presentation, business logic and data access.
3. Avoid unnecessary duplication.
4. Use reusable components where appropriate.
5. Keep global configuration centralized.
6. Keep individual homepage section implementation within its approved boundaries.
7. Use database-driven configuration for content that needs administrative control.
8. Validate all important operations on the server.
9. Keep the application responsive and accessible.
10. Document significant architectural changes.

## 14. Related Architecture Documents

This document is the high-level architecture reference.

The following documents will provide detailed specifications:

- `Website-Pages-and-Routes.md`
- `Homepage-Layout-and-Section-Order.md`
- `View-File-Architecture.md`
- `CSS-JavaScript-Architecture.md`
- `Asset-and-Image-Architecture.md`
- `Database-Architecture.md`
- `Folder-Structure.md`

## 15. Pending Architecture Decisions

The following items require confirmation before final implementation:

- Final database schema.
- Authentication and authorization implementation details.
- Payment gateway provider.
- Booking and appointment workflow.
- Notification providers and delivery methods.
- Final admin-panel module structure.
- Production hosting and server configuration.
- Backup and recovery strategy.

Do not treat these pending items as approved technical decisions.

---

**End of Document**