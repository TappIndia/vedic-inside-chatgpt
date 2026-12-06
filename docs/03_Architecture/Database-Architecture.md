# Database Architecture

**Project:** Vedic Insight  
**Document Version:** 1.0  
**Status:** Proposed — Pending Implementation Verification  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the database architecture for the Vedic Insight website.

The database must support:

- User accounts and authentication.
- Admin, Astrologer and Customer roles.
- Astrology and Tantra-related services.
- Configurable service cards.
- Pricing plans and service orders.
- Kundli and consultation requests.
- Online payments.
- Website settings and centralized theme management.
- Hindi and English content initially, with future language expansion.
- Customer communication and order tracking.
- Security, backups and future scalability.

The database structure should be modular, secure and maintainable.

## 2. Database Technology

| Component | Technology |
|---|---|
| Database | MySQL 8+ |
| Backend | CodeIgniter 4 |
| Language | PHP 8.2+ |
| Database Access | CodeIgniter Database / Query Builder |
| Schema Management | CodeIgniter Migrations |
| Development Environment | WAMP |

The actual installed MySQL version and current project database configuration must be verified before implementation.

## 3. Database Design Principles

1. Use relational database design.
2. Prefer normalized tables for core business data.
3. Use foreign keys where appropriate.
4. Use indexes for frequently searched fields.
5. Use consistent table and column naming conventions.
6. Store timestamps for important records.
7. Use transactions for operations involving multiple related records.
8. Avoid storing sensitive information unnecessarily.
9. Use migrations to manage database changes.
10. Avoid hardcoding services, prices, themes or website content in application code when they should be configurable.

## 4. Naming Conventions

Use lowercase snake_case for table and column names.

Examples:

```text
users
user_roles
services
service_categories
service_orders
payment_transactions
website_settings
```

Recommended conventions:

- Table names: plural, lowercase snake_case.
- Column names: lowercase snake_case.
- Primary keys: `id`.
- Foreign keys: `{referenced_table_singular}_id`, where practical.
- Created timestamp: `created_at`.
- Updated timestamp: `updated_at`.
- Deleted timestamp: `deleted_at`, only when soft deletion is required.
- Boolean fields: use clear names such as `is_active` or `is_featured`.

Use consistent naming throughout the application.

## 5. Core Database Modules

The database should be organized into these logical modules:

| Module | Responsibility |
|---|---|
| Users | User accounts and profiles |
| Roles & Permissions | Access control |
| Services | Service catalog |
| Service Categories | Service grouping |
| Service Card Configuration | Dynamic card appearance and behavior |
| Pricing | Plans and service prices |
| Orders | Customer service requests |
| Astrology Requests | Birth details and consultation information |
| Payments | Payment transactions and refunds |
| Website Settings | Global configuration |
| Themes | Centralized appearance configuration |
| Languages | Multilingual support |
| Content | Website pages and reusable content |
| Notifications | Customer and administrator notifications |
| Audit Logs | Important administrative actions |

These are logical modules. The final physical table structure must be reviewed against actual application requirements before migrations are created.

## 6. Users and Authentication

### 6.1 Users Table

Proposed table: `users`

Suggested fields:

| Field | Purpose |
|---|---|
| id | Primary key |
| name | User's display name |
| email | Email address |
| phone | Contact number |
| password_hash | Secure password hash |
| status | Account status |
| email_verified_at | Email verification timestamp |
| phone_verified_at | Phone verification timestamp |
| last_login_at | Last login timestamp |
| created_at | Creation timestamp |
| updated_at | Last update timestamp |

Requirements:

- Email and phone uniqueness rules must be finalized.
- Passwords must be stored as secure password hashes.
- Never store plain-text passwords.
- Account status must support active and inactive states.
- Authentication and password recovery must follow secure practices.

### 6.2 User Roles

Initial roles:

1. Admin
2. Astrologer
3. Customer

Suggested tables:

- `roles`
- `permissions`
- `user_roles`
- `role_permissions`

A role-permission system should allow future roles and permissions without redesigning the entire database.

Do not rely only on frontend visibility to enforce permissions. Access must be checked on the server.

## 7. Service Catalog

### 7.1 Services Table

Proposed table: `services`

Suggested fields:

| Field | Purpose |
|---|---|
| id | Primary key |
| category_id | Service category |
| name | Service name |
| slug | Unique URL identifier |
| short_description | Short service description |
| full_description | Detailed description |
| icon_path | Service icon reference |
| image_path | Featured image reference |
| badge_text | Optional badge |
| cta_text | Button label |
| cta_url | Button destination or route reference |
| is_active | Whether service is active |
| is_featured | Whether service is featured |
| display_order | Display sequence |
| created_at | Creation timestamp |
| updated_at | Last update timestamp |

The exact fields may be separated into translation, media and configuration tables when implementation requirements justify it.

### 7.2 Initial Active Services

The initial website launch must display these nine services:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Partner Secret Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

Other services may remain in the master catalog as inactive or hidden until approved for launch.

The service list must be database-driven rather than hardcoded into homepage views.

### 7.3 Service Categories

Proposed table: `service_categories`

Suggested fields:

- id
- name
- slug
- description
- is_active
- display_order
- created_at
- updated_at

A service may belong to a category according to the approved catalog design.

## 8. Configurable Service Card System

The service card system must support centralized defaults and individual card overrides.

Possible implementation:

- `service_card_settings`
- `service_card_overrides`

The final structure may use JSON configuration or normalized columns depending on the complexity and querying requirements.

Supported configuration areas:

| Area | Configurable Properties |
|---|---|
| Content | Title, description, badge, CTA |
| Media | Icon, logo, featured image |
| Colors | Background, heading, text, icon, border |
| Layout | Padding, spacing, image position |
| Border | Color, width, radius |
| Shadow | Shadow preset |
| Animation | Predefined animation type, duration, delay |
| Responsive | Desktop, tablet and mobile layout |
| Visibility | Active, hidden, featured |
| Ordering | Display sequence |
| Design | Approved design preset |

### Configuration Rules

1. Global defaults should apply to all cards unless overridden.
2. Individual card settings should override only selected properties.
3. Missing overrides should inherit global defaults.
4. Admin users should be able to preview changes before publishing.
5. Card design should be reusable across supported website pages.
6. Arbitrary JavaScript or unrestricted HTML must not be stored or executed as card configuration.
7. Use approved animation and design options.

See `Service-Catalog-and-Configurable-Cards.md` for the complete requirements.

## 9. Pricing and Plans

Proposed tables:

- `pricing_plans`
- `service_prices`
- `pricing_plan_translations`, if required.

Suggested pricing fields:

- id
- service_id, where applicable
- plan_name
- description
- price
- currency
- discount_amount
- validity_period
- is_active
- display_order
- created_at
- updated_at

Requirements:

- Prices must be manageable through the Admin Panel.
- Support INR initially.
- Keep currency configurable for future expansion.
- Store the price charged on an order as a historical snapshot.
- Updating a current service price must not change an already placed order.
- Define tax and discount calculations before payment implementation.

## 10. Orders and Service Requests

### 10.1 Orders Table

Proposed table: `service_orders`

Suggested fields:

| Field | Purpose |
|---|---|
| id | Primary key |
| order_number | Unique customer-facing order reference |
| user_id | Customer |
| service_id | Selected service |
| astrologer_id | Assigned astrologer, if applicable |
| amount | Order amount |
| currency | Currency code |
| discount_amount | Applied discount |
| tax_amount | Applicable tax |
| total_amount | Final payable amount |
| payment_status | Payment state |
| order_status | Service fulfillment state |
| customer_notes | Customer instructions |
| created_at | Order creation timestamp |
| updated_at | Last update timestamp |

The order should retain a snapshot of the purchased service name, price and relevant terms so that later catalog changes do not alter historical orders.

### 10.2 Order Status

Possible order statuses:

- Pending
- Confirmed
- Assigned
- In Progress
- Completed
- Cancelled
- Refunded

The actual workflow and permitted transitions must be defined before implementation.

Payment status and order status must be managed separately.

## 11. Astrology and Consultation Requests

Proposed table: `astrology_requests`

Potential fields:

- id
- order_id
- user_id
- request_type
- full_name
- date_of_birth
- time_of_birth
- place_of_birth
- birth_timezone
- gender, only if genuinely required
- question_or_concern
- additional_details
- created_at
- updated_at

Requirements:

- Collect only the information needed for the selected service.
- Validate date, time and location inputs.
- Store birth details securely.
- Restrict access to authorized personnel.
- Avoid exposing private customer information in public URLs.
- Define retention and deletion policies.

Additional service-specific information may be stored in dedicated tables when necessary rather than creating an unrestricted collection of fields.

## 12. Payments and Transactions

Proposed tables:

- `payment_transactions`
- `payment_refunds`

Suggested transaction fields:

| Field | Purpose |
|---|---|
| id | Primary key |
| order_id | Related order |
| gateway_name | Payment provider |
| gateway_transaction_id | Provider transaction reference |
| amount | Transaction amount |
| currency | Currency code |
| status | Transaction status |
| payment_method | Payment method, if provided |
| paid_at | Successful payment timestamp |
| gateway_response_reference | Safe reference to provider response |
| created_at | Creation timestamp |
| updated_at | Last update timestamp |

Requirements:

1. Integrate an approved online payment gateway.
2. Verify payment status through trusted server-side gateway verification.
3. Verify webhook signatures.
4. Prevent duplicate payment processing.
5. Use idempotent handling for payment callbacks.
6. Maintain transaction history.
7. Support refunds where required.
8. Never store card numbers, CVV or other prohibited payment credentials.
9. Do not treat a browser redirect alone as proof of successful payment.

The payment gateway provider is still to be finalized.

## 13. Website Settings

Proposed table: `website_settings`

Suggested fields:

| Field | Purpose |
|---|---|
| id | Primary key |
| setting_key | Unique setting identifier |
| setting_value | Stored configuration value |
| setting_type | Value type |
| updated_at | Last update timestamp |

Possible settings:

- Website name.
- Tagline.
- Contact information.
- Active theme.
- Default language.
- Maintenance mode.
- Social links.
- Website-wide display preferences.

Sensitive credentials must not be stored as ordinary readable website settings. Use secure environment configuration or an appropriate secret-management mechanism.

## 14. Centralized Theme Management

The website must support changing the complete theme through one central setting.

Proposed table: `themes`

Suggested fields:

- id
- theme_key
- theme_name
- description
- configuration
- is_active
- created_at
- updated_at

The selected theme identifier should be stored in `website_settings`.

### Theme Flow

```text
Admin Theme Selection
        |
        v
Website Settings
        |
        v
Active Theme Identifier
        |
        v
Root HTML data-theme Attribute
        |
        v
CSS Custom Properties
        |
        v
Entire Website
```

Requirements:

- Use predefined theme identifiers.
- Keep theme variables centralized.
- Avoid hardcoding theme colors in individual sections.
- Validate theme configuration before activation.
- Support future theme presets.
- Keep the CSS architecture independent of database implementation details.

The actual visual implementation is governed by `Color-Palette.md` and `CSS-JavaScript-Architecture.md`.

## 15. Multilingual Database Design

The initial website languages are:

- English
- Hindi

Additional languages may be introduced later.

Two possible approaches are available:

**Option A: Translation Tables**

Examples:

- `service_translations`
- `service_category_translations`
- `page_translations`

This approach is suitable for structured content with language-specific fields.

**Option B: JSON-Based Translations**

Language-specific content may be stored in JSON columns where appropriate.

The final approach should be selected based on query requirements, validation, maintainability and future language expansion.

For core searchable content, dedicated translation tables are generally preferable.

Requirements:

- Store a stable language code.
- Maintain a default language.
- Do not duplicate entire service records merely to translate them.
- Ensure translated content can be managed independently.
- Define fallback behavior when a translation is unavailable.

## 16. Website Content Management

Potential tables:

- `pages`
- `page_translations`
- `homepage_sections`
- `homepage_section_settings`
- `media_assets`

These should support approved dynamic website content.

The 13 homepage sections are:

1. Announcement Bar
2. Navigation
3. Hero Slider
4. Trust Indicators
5. About VedicInsight
6. Services
7. Pricing
8. Why Choose VedicInsight
9. How It Works
10. Client Testimonials
11. FAQ
12. Final CTA
13. Footer

The database should support configurable content and visibility where required.

The visual layout and section implementation must continue to follow the approved architecture and design documentation.

## 17. Notifications

A notification module may use:

- `notifications`
- `notification_templates`
- `notification_logs`

Potential notification events:

- Account registration.
- Email or phone verification.
- Order confirmation.
- Payment confirmation.
- Order status changes.
- Consultation assignment.
- Service completion.
- Refund status updates.

Notification channels may include email, SMS and approved messaging integrations.

Do not store unnecessary sensitive information in notification messages or logs.

## 18. Audit Logs

Proposed table: `audit_logs`

Potential fields:

- id
- user_id
- action
- entity_type
- entity_id
- old_values
- new_values
- ip_address, where justified
- created_at

Audit logs should record important administrative actions, such as:

- Service activation or deactivation.
- Pricing changes.
- Theme changes.
- User role changes.
- Order status changes.
- Refund actions.

Avoid logging passwords, payment credentials or unnecessary personal information.

## 19. Database Relationships

The following is a conceptual relationship overview:

```text
Users
  |
  |---- User Roles ---- Roles ---- Permissions
  |
  |---- Service Orders ---- Services ---- Service Categories
  |           |
  |           |---- Payment Transactions
  |           |
  |           |---- Astrology Requests
  |
  |---- Notifications
  |
  |---- Audit Logs

Services
  |
  |---- Service Card Settings
  |
  |---- Service Prices
  |
  |---- Service Translations

Website Settings
  |
  |---- Active Theme ---- Themes

Pages
  |
  |---- Page Translations
  |
  |---- Homepage Sections
```

This is a logical overview, not a finalized entity relationship diagram. Exact cardinalities and foreign keys must be established during detailed database design.

## 20. Indexing and Performance

Create indexes for frequently searched and joined fields.

Potential index candidates:

- `users.email`
- `users.phone`
- `services.slug`
- `services.is_active`
- `services.display_order`
- `service_orders.order_number`
- `service_orders.user_id`
- `service_orders.service_id`
- `service_orders.order_status`
- `payment_transactions.gateway_transaction_id`
- `website_settings.setting_key`

Use unique indexes where uniqueness is a business requirement.

Avoid adding indexes indiscriminately. Review query patterns and database execution plans.

## 21. Data Integrity

- Use foreign keys where appropriate.
- Define suitable delete and update behavior.
- Prevent orphaned orders and transactions.
- Preserve historical order and payment records.
- Use database transactions for related multi-table operations.
- Validate important business rules on the server.
- Use appropriate decimal types for monetary values.
- Define timezone handling consistently.
- Use UTC timestamps where practical and convert them for display.

## 22. Data Security and Privacy

The database may contain sensitive customer information, including birth details and consultation requests.

Requirements:

1. Restrict access according to user roles and permissions.
2. Never expose private database records publicly.
3. Hash passwords securely.
4. Protect sensitive information in backups.
5. Use encrypted connections in production where supported.
6. Apply secure database credentials and least-privilege access.
7. Validate and sanitize user input.
8. Use CodeIgniter Query Builder or parameterized queries.
9. Define data retention and deletion policies.
10. Keep secrets outside publicly accessible directories.
11. Avoid unnecessary storage of sensitive personal data.
12. Log access to sensitive administrative operations where appropriate.

## 23. Database Migrations and Seeders

Use CodeIgniter 4 migrations to manage database schema changes.

Use seeders for controlled initial data such as:

- Default roles.
- Initial permissions.
- Approved service categories.
- Initial nine active services.
- Additional inactive catalog entries where approved.
- Default theme configuration.
- Default website settings.
- Supported languages.

Requirements:

- Migrations must be version-controlled.
- Seeders should be safe to run according to their intended behavior.
- Do not overwrite production data accidentally.
- Test migrations on development before production deployment.
- Document schema changes.

## 24. Backup and Recovery

The project must maintain a database backup strategy.

Requirements:

- Schedule regular database backups.
- Keep backups separate from the production database.
- Restrict backup access.
- Protect backups containing personal information.
- Define backup retention periods.
- Test restoration periodically.
- Document recovery procedures.
- Include uploaded files in the overall backup strategy where required.

Detailed operational procedures belong in the deployment and backup documentation.

## 25. Future Scalability

The database architecture should allow future additions such as:

- More astrology services.
- Additional Tantra-related protection services.
- More astrologers.
- Astrologer availability and booking.
- More payment gateways.
- Additional languages.
- Coupons and promotional campaigns.
- Customer reviews.
- Reports and analytics.
- Appointment scheduling.
- Additional administrative roles.

New functionality should be introduced through modular schema changes rather than unnecessary restructuring of existing core tables.

## 26. Pending Decisions

The following decisions must be finalized before the production schema is approved:

| Item | Status |
|---|---|
| Actual MySQL version | To verify |
| Final payment gateway | Pending |
| Exact service-specific data fields | Pending |
| Translation storage approach | Pending |
| Astrologer assignment workflow | Pending |
| Appointment scheduling model | Pending |
| Tax and invoice requirements | Pending |
| Data retention policy | Pending |
| Final entity relationship diagram | Pending |
| Final migration sequence | Pending |

## 27. Related Documentation

- `docs/01_Business/Services.md`
- `docs/02_Requirements/Project-Requirements.md`
- `docs/02_Requirements/User-Roles-and-Permissions.md`
- `docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`
- `docs/02_Requirements/Multilingual-Requirements.md`
- `docs/02_Requirements/Security-Requirements.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/03_Architecture/View-File-Architecture.md`
- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/13_Deployment/Backup-Strategy.md`

---

**Document Status:** Proposed Database Architecture  
**Version:** 1.0