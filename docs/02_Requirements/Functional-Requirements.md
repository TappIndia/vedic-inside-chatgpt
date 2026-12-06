# Vedic Insight – Functional Requirements

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the functional requirements of the Vedic Insight website.

It describes what the system must do, how users interact with it and what functionality each major module must provide.

These requirements apply to the initial project scope unless explicitly marked as future scope.

## 2. User Roles

The system will support three primary roles:

1. Admin
2. Astrologer
3. Customer

Each role must have access only to its authorized features and information.

## 3. Public Website Requirements

| ID | Requirement | Priority |
|---|---|---|
| FR-001 | Display the website homepage | Must Have |
| FR-002 | Display the brand logo and navigation | Must Have |
| FR-003 | Display announcement information when enabled | Should Have |
| FR-004 | Display the hero slider | Must Have |
| FR-005 | Display trust indicators | Must Have |
| FR-006 | Display About VedicInsight content | Must Have |
| FR-007 | Display active astrology services | Must Have |
| FR-008 | Display pricing information | Must Have |
| FR-009 | Display Why Choose Us content | Must Have |
| FR-010 | Display How It Works information | Must Have |
| FR-011 | Display customer testimonials when available | Should Have |
| FR-012 | Display FAQs | Must Have |
| FR-013 | Display the final CTA section | Must Have |
| FR-014 | Display the footer | Must Have |
| FR-015 | Provide navigation to relevant pages | Must Have |
| FR-016 | Support responsive layouts | Must Have |
| FR-017 | Support Hindi and English | Must Have |
| FR-018 | Provide customer registration and login entry points | Must Have |

## 4. Homepage Section Requirements

The homepage must display the following sections in the approved order:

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

Each section must follow its approved prompt and design reference.

Section-specific CSS and JavaScript must remain inside the corresponding section view, according to the approved architecture.

## 5. Service Catalog Requirements

### 5.1 Initial Active Services

The initial launch must display exactly nine active services:

| ID | Service Name |
|---|---|
| SRV-001 | Birth Chart Analysis |
| SRV-002 | Kundli Matching |
| SRV-003 | Career & Business Guidance |
| SRV-004 | Marriage & Relationship Guidance |
| SRV-005 | Financial Astrology |
| SRV-006 | Horoscope & Predictions |
| SRV-007 | Partner Secret Insights |
| SRV-008 | Rival & Opposition Insights |
| SRV-009 | Shatru Shanti & Raksha Guidance |

Other catalog services must remain inactive or hidden until approved.

### 5.2 Service Display

- FR-019: Display only active and visible services.
- FR-020: Display service name.
- FR-021: Display service description.
- FR-022: Display configured image or icon.
- FR-023: Display configured badge when enabled.
- FR-024: Display configured CTA.
- FR-025: Open the relevant service detail or request page.
- FR-026: Respect the configured display order.
- FR-027: Support featured service designation.
- FR-028: Support category-based service display.

### 5.3 Service Configuration

Admin must be able to:

- Create and edit services.
- Activate and deactivate services.
- Configure service descriptions.
- Configure service images and icons.
- Configure CTA labels and destinations.
- Configure display order.
- Assign service categories.
- Configure visibility.
- Configure pricing.
- Preview service changes before publishing.

The card system must support global defaults and individual card overrides.

Detailed requirements are maintained in:

`docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`

## 6. Customer Account Requirements

### 6.1 Registration

- FR-029: Allow customers to register.
- FR-030: Validate required registration fields.
- FR-031: Prevent duplicate accounts according to the configured account policy.
- FR-032: Store passwords securely using approved password hashing.
- FR-033: Display appropriate registration success or error messages.

### 6.2 Login and Logout

- FR-034: Allow customers to log in.
- FR-035: Validate login credentials securely.
- FR-036: Allow customers to log out.
- FR-037: Protect authenticated pages from unauthorized access.
- FR-038: Support secure session management.

### 6.3 Customer Profile

- FR-039: Allow customers to view their profile.
- FR-040: Allow customers to update permitted profile information.
- FR-041: Allow customers to manage relevant contact details.
- FR-042: Allow customers to view their service history.
- FR-043: Restrict profile information to authorized access.

## 7. Service Request Requirements

### 7.1 Request Submission

- FR-044: Allow customers to initiate a service request.
- FR-045: Display the relevant service request form.
- FR-046: Collect the information required for the selected service.
- FR-047: Validate mandatory fields.
- FR-048: Display clear validation messages.
- FR-049: Save valid service requests.
- FR-050: Generate a unique request or order reference.
- FR-051: Associate the request with the correct customer and service.
- FR-052: Record the request creation date and time.

### 7.2 Birth and Personal Details

Where required by a service, the system may collect:

- Customer name.
- Date of birth.
- Time of birth.
- Place of birth.
- Gender, where relevant and justified.
- Specific questions or concerns.
- Additional details required by that service.

The system must collect only information necessary for the selected service.

### 7.3 Request Tracking

- FR-053: Allow customers to view their requests.
- FR-054: Display request reference numbers.
- FR-055: Display request status.
- FR-056: Display relevant status updates.
- FR-057: Allow authorized Admin users to update request status.
- FR-058: Allow assigned Astrologers to update permitted work statuses.

## 8. Order Management Requirements

The system must support the following order lifecycle:

1. Request Submitted
2. Awaiting Payment, where payment is required before processing
3. Payment Confirmed
4. Pending Assignment
5. Assigned
6. In Progress
7. Completed
8. Cancelled, where permitted
9. Refund Processing or Refunded, where applicable

The exact workflow may vary according to the service and approved business policy.

Additional requirements:

- FR-059: Create an order record for an accepted purchase or service request.
- FR-060: Associate orders with customers.
- FR-061: Associate orders with the relevant services.
- FR-062: Store order amounts and relevant pricing details.
- FR-063: Allow Admin to view all authorized orders.
- FR-064: Allow Admin to update order status.
- FR-065: Allow Admin to assign eligible orders to Astrologers.
- FR-066: Allow customers to view their own order history.
- FR-067: Maintain order status history for important changes.

## 9. Payment Requirements

- FR-068: Provide an online payment process.
- FR-069: Associate payment transactions with orders.
- FR-070: Generate or store unique transaction references.
- FR-071: Verify payment status through the payment gateway.
- FR-072: Handle successful payments.
- FR-073: Handle failed payments.
- FR-074: Handle pending payments.
- FR-075: Prevent duplicate payment processing.
- FR-076: Store payment status and transaction details.
- FR-077: Allow Admin to review payment records.
- FR-078: Track refunds where supported.
- FR-079: Display relevant payment information to customers.

Raw card details must not be stored by the application.

The payment gateway provider remains undecided.

## 10. Admin Panel Requirements

### 10.1 Dashboard

- FR-080: Provide an Admin dashboard.
- FR-081: Display useful business summaries.
- FR-082: Display recent orders.
- FR-083: Display relevant customer and payment summaries.
- FR-084: Provide navigation to administrative modules.

### 10.2 User Management

- FR-085: View customer accounts.
- FR-086: View astrologer accounts.
- FR-087: Manage authorized user information.
- FR-088: Enable or disable accounts according to policy.
- FR-089: Manage user roles and permissions.

### 10.3 Service Management

- FR-090: Create services.
- FR-091: Edit services.
- FR-092: Activate or deactivate services.
- FR-093: Manage service categories.
- FR-094: Manage service descriptions and images.
- FR-095: Manage service pricing.
- FR-096: Configure service card appearance.
- FR-097: Manage service visibility and display order.

### 10.4 Order and Payment Management

- FR-098: View orders.
- FR-099: Filter orders by relevant criteria.
- FR-100: Assign orders to Astrologers.
- FR-101: Update permitted order statuses.
- FR-102: View payment records.
- FR-103: Review transaction references.
- FR-104: Review refund information where applicable.

### 10.5 Website Content and Settings

- FR-105: Manage approved website content.
- FR-106: Manage homepage section content where configured.
- FR-107: Manage FAQs.
- FR-108: Manage testimonials.
- FR-109: Manage announcement bar content.
- FR-110: Manage website language settings.
- FR-111: Manage active website theme.
- FR-112: Manage relevant website appearance settings.

## 11. Astrologer Panel Requirements

- FR-113: Allow authorized Astrologers to log in.
- FR-114: Display assigned orders.
- FR-115: Allow access to authorized customer and service information.
- FR-116: Display relevant service request details.
- FR-117: Allow permitted order status updates.
- FR-118: Allow submission of completed guidance or reports.
- FR-119: Maintain assignment and completion information.
- FR-120: Prevent access to unassigned customer requests unless separately authorized.

## 12. Multilingual Requirements

- FR-121: Support Hindi.
- FR-122: Support English.
- FR-123: Provide a language selector.
- FR-124: Display translated interface labels.
- FR-125: Support translated website content.
- FR-126: Maintain language consistency across website pages.
- FR-127: Allow future languages to be added through the approved translation architecture.

## 13. Theme and Appearance Requirements

- FR-128: Support centralized theme configuration.
- FR-129: Apply themes through a root `data-theme` attribute.
- FR-130: Use CSS variables for shared theme values.
- FR-131: Allow the active theme to be configured centrally.
- FR-132: Ensure all website sections respect the active theme.
- FR-133: Support approved theme presets.
- FR-134: Avoid requiring individual section edits when switching the global theme.

## 14. Notification Requirements

The system should support relevant notifications for:

- Successful registration.
- Important account events.
- Service request submission.
- Payment confirmation.
- Payment failure.
- Order assignment where relevant.
- Order status updates.
- Service completion.

The final notification channels, such as email, SMS or WhatsApp, remain subject to approval and provider integration.

## 15. Search and Filtering Requirements

Where applicable, the system should support:

- Service search.
- Service category filtering.
- Order search.
- Order status filtering.
- Customer search for authorized Admin users.
- Payment record filtering.

Search results must respect user permissions.

## 16. Security and Access Requirements

- FR-135: Enforce role-based access control.
- FR-136: Validate user input on the server.
- FR-137: Protect authenticated routes.
- FR-138: Restrict customers to their own records.
- FR-139: Restrict Astrologers to assigned work and authorized records.
- FR-140: Restrict administrative functions to authorized Admin users.
- FR-141: Protect sensitive customer information.
- FR-142: Verify payment gateway callbacks securely.
- FR-143: Maintain appropriate logs for important operations.

Detailed security controls are defined in:

`docs/02_Requirements/Security-Requirements.md`

## 17. Future Functional Requirements

The following are not required for the initial launch unless separately approved:

- Online consultation booking.
- Astrologer availability calendar.
- Live video consultations.
- Kundli generation tools.
- Numerology tools.
- Puja and remedies booking.
- Membership and subscription management.
- Advanced customer analytics.
- Additional language interfaces.
- International payment support.

## 18. Functional Acceptance Criteria

The functional implementation will be accepted when:

- All approved public homepage sections are displayed in order.
- Exactly nine approved services are active at initial launch.
- Service cards display dynamic configured information.
- Customers can register and log in.
- Customers can submit valid service requests.
- Orders are created and tracked correctly.
- Payment status is verified and recorded correctly.
- Admin can manage services, users, orders and relevant settings.
- Astrologers can access and process assigned work.
- Customers can view their own order history and results.
- Hindi and English interfaces are available.
- Centralized theme switching works across the website.
- Unauthorized access is blocked.
- Critical workflows pass testing.

## 19. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/01_Business/Project-Details.md`
- `docs/02_Requirements/Project-Requirements.md`
- `docs/02_Requirements/Non-Functional-Requirements.md`
- `docs/02_Requirements/User-Roles-and-Permissions.md`
- `docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`
- `docs/02_Requirements/Multilingual-Requirements.md`
- `docs/02_Requirements/Security-Requirements.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Database-Architecture.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia