# Vedic Insight – User Roles and Permissions

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the user roles, responsibilities and access permissions for the Vedic Insight platform.

The purpose is to ensure that every user can access only the features and information required for their role.

The initial platform will support three primary roles:

1. Admin
2. Astrologer
3. Customer

All access restrictions must be enforced on the server side.

## 2. Role Overview

| Role | Primary Responsibility |
|---|---|
| Admin | Manage and control the website and business operations |
| Astrologer | Process assigned astrology service requests |
| Customer | Purchase services and manage personal requests |

## 3. Admin Role

### 3.1 Responsibilities

Admin is responsible for overall website administration and business operations.

### 3.2 Dashboard Permissions

Admin can:

- Access the Admin Dashboard.
- View business summaries.
- View recent orders.
- View customer statistics.
- View service statistics.
- Review payment summaries.
- Access authorized reports.

### 3.3 User Management Permissions

Admin can:

- View customer accounts.
- Create and manage astrologer accounts.
- Edit permitted user information.
- Activate or deactivate accounts.
- Assign and manage user roles.
- Review relevant account activity.
- Manage access permissions.

Important administrative actions should be recorded in audit logs.

### 3.4 Service Management Permissions

Admin can:

- Create services.
- Edit services.
- Activate or deactivate services.
- Manage service categories.
- Edit service descriptions.
- Upload or select service images and icons.
- Configure service badges.
- Configure CTA text and destinations.
- Set service display order.
- Configure featured services.
- Manage service visibility.
- Configure service pricing.
- Preview service changes.

### 3.5 Service Card Design Permissions

Admin can configure:

- Card backgrounds.
- Solid and gradient colors.
- Border colors and widths.
- Border radius.
- Text and heading colors.
- Icon colors.
- Shadows.
- Padding and spacing.
- Image dimensions and positions.
- Logo positions.
- Button appearance.
- Approved animation presets.
- Responsive card layouts.

The system must support:

- Global default settings.
- Individual card overrides.
- Design presets.
- Preview before publishing.
- Reordering cards.
- Duplicating cards.
- Archiving services.

Admin must not be allowed to execute arbitrary JavaScript or unsafe HTML through card configuration.

### 3.6 Order Management Permissions

Admin can:

- View all orders.
- Search and filter orders.
- View order details.
- Assign orders to Astrologers.
- Reassign eligible orders.
- Update permitted order statuses.
- Review order history.
- Handle cancellation requests according to policy.
- Review completed service reports.

### 3.7 Payment Management Permissions

Admin can:

- View payment records.
- View transaction references.
- Review payment statuses.
- Review failed and pending payments.
- Verify payment records against gateway information.
- Initiate or approve refunds where authorized.
- Review refund history.

Admin must not have access to raw customer card credentials.

### 3.8 Website Content Management

Admin can manage configured website content, including:

- Announcement Bar.
- Homepage content.
- Hero Slider.
- About section.
- Services section.
- Pricing section.
- Why Choose Us section.
- How It Works section.
- Testimonials.
- FAQs.
- Final CTA.
- Footer content.

### 3.9 Website Settings Permissions

Admin can manage:

- Website name and basic settings.
- Logo selection.
- Active theme.
- Color and appearance settings.
- Language settings.
- SEO settings.
- Configured notification settings.
- Other approved website settings.

### 3.10 Reporting Permissions

Admin can access authorized reports relating to:

- Customers.
- Services.
- Orders.
- Payments.
- Astrologer assignments.
- Service completion.
- Business performance.

## 4. Astrologer Role

### 4.1 Responsibilities

Astrologers are responsible for processing assigned astrology service requests and preparing the relevant guidance or reports.

### 4.2 Dashboard Permissions

Astrologers can:

- Access the Astrologer Dashboard.
- View assigned orders.
- View pending assigned work.
- View work in progress.
- View completed assignments.
- View relevant deadlines where configured.

### 4.3 Order Permissions

Astrologers can:

- View orders assigned to them.
- Open assigned order details.
- Review authorized customer information.
- View service-specific submitted information.
- Update permitted work statuses.
- Add internal work notes.
- Submit completed service reports.
- View their own assignment history.

Astrologers cannot independently assign orders to themselves or other Astrologers unless explicitly authorized.

### 4.4 Customer Information Permissions

Astrologers can access only the information necessary to complete their assigned work.

Depending on the service, this may include:

- Customer name.
- Date of birth.
- Time of birth.
- Place of birth.
- Service-related questions.
- Additional submitted information relevant to the assignment.

Astrologers must not access unrelated customer profiles, private account information or payment credentials.

### 4.5 Report Submission Permissions

Astrologers can:

- Prepare service reports.
- Submit completed guidance.
- Upload permitted report files.
- Update work completion status.
- Revise a report when authorized.

The system should record report submission time and the responsible Astrologer.

### 4.6 Astrologer Restrictions

Astrologers cannot:

- Access the Admin Dashboard.
- Manage website settings.
- Change global themes.
- Create or deactivate services.
- Change service pricing.
- Manage customer accounts.
- Access unrelated orders.
- View payment credentials.
- Change their role or permissions.
- Delete important order or payment records.

## 5. Customer Role

### 5.1 Responsibilities

Customers use the website to explore services, submit requests, make payments and receive completed guidance.

### 5.2 Account Permissions

Customers can:

- Register an account.
- Log in and log out.
- View their profile.
- Edit permitted profile information.
- Change their password through an approved process.
- Manage permitted contact information.

### 5.3 Service Browsing Permissions

Customers can:

- View active services.
- View service descriptions.
- View service pricing.
- View service categories.
- View featured services.
- Open individual service details.
- Explore available service options.

Customers cannot view inactive or unpublished services through public routes unless explicitly intended.

### 5.4 Service Request Permissions

Customers can:

- Select an available service.
- Submit service-specific information.
- Provide required birth details where applicable.
- Submit relevant questions.
- Review request information before submission.
- Submit a service request.
- Receive a request reference.
- View their submitted requests.

Customers must not be able to modify protected order fields such as payment status, internal assignment or administrative status.

### 5.5 Order Permissions

Customers can:

- View their own orders.
- View order references.
- View service information.
- View order dates.
- View permitted order statuses.
- View relevant status updates.
- Access completed reports.
- Submit cancellation requests where policy permits.

Customers cannot:

- View another customer's orders.
- Assign Astrologers.
- Change internal order status.
- Modify payment verification records.
- Access internal work notes.

### 5.6 Payment Permissions

Customers can:

- Initiate payment for eligible orders.
- Complete payment through the approved gateway.
- View their payment status.
- View permitted transaction references.
- View payment history.
- Request a refund where policy permits.

Customers cannot directly modify payment status or transaction verification records.

### 5.7 Customer Restrictions

Customers cannot:

- Access Admin or Astrologer dashboards.
- Manage other users.
- Manage services or pricing.
- Access internal reports.
- View other customers' personal details.
- View internal assignment notes.
- Change system configuration.
- Access private administrative routes.

## 6. Permission Matrix

The following matrix defines the initial access policy.

**Legend:**

- Full: Full access within the role's authorized scope.
- Own: Access limited to the user's own records.
- Assigned: Access limited to assigned records.
- Limited: Only explicitly permitted actions.
- No: No access.

| Feature | Admin | Astrologer | Customer |
|---|---|---|---|
| Public Website | Full | Full | Full |
| Admin Dashboard | Full | No | No |
| Astrologer Dashboard | No | Full | No |
| Customer Account | Full | Limited | Own |
| User Management | Full | No | No |
| Role Management | Full | No | No |
| Service Management | Full | No | No |
| Service Card Design | Full | No | No |
| Pricing Management | Full | No | No |
| Website Content | Full | No | No |
| Theme Management | Full | No | No |
| Language Settings | Full | No | No |
| All Orders | Full | No | No |
| Assigned Orders | Full | Assigned | No |
| Own Orders | Full | No | Own |
| Order Assignment | Full | No | No |
| Work Status Updates | Full | Assigned | No |
| Internal Work Notes | Full | Assigned | No |
| Service Report Submission | Review/Manage | Assigned | No |
| Completed Reports | Full | Assigned | Own |
| All Payment Records | Full | No | No |
| Own Payment History | Full | No | Own |
| Refund Management | Limited/Full as authorized | No | Request Only |
| Business Reports | Full | No | No |
| Audit Logs | Full | No | No |
| System Configuration | Full | No | No |

## 7. Access Control Rules

### 7.1 General Rules

- All authenticated routes must verify the user's identity.
- Every protected action must verify the user's role and permission.
- Authorization must be enforced on the server.
- Frontend visibility controls are not security controls.
- Users must not gain permissions by modifying request parameters.
- Unauthorized access attempts must be rejected.

### 7.2 Customer Data Isolation

- Customers can access only their own records.
- Customer IDs must be verified against the authenticated account.
- Customers must not access another customer's data by changing URL identifiers.
- Personal and birth details must be protected.

### 7.3 Astrologer Data Isolation

- Astrologers can access only assigned orders.
- Assignment must be verified on every protected request.
- Unassigned customer records must remain inaccessible.
- Internal notes must not be visible to customers.

### 7.4 Admin Access

- Admin routes must require Admin authorization.
- Sensitive administrative operations should require additional confirmation where appropriate.
- Important actions should be logged.
- Admin accounts should use strong authentication controls.

## 8. Recommended Permission Architecture

The application should use role-based access control (RBAC).

Recommended conceptual structure:

```text
User
  |
  |-- Role
        |
        |-- Permissions
              |
              |-- Allowed Actions
```

Recommended database entities:

| Table | Purpose |
|---|---|
| users | Stores user accounts |
| roles | Stores role definitions |
| permissions | Stores permission definitions |
| role_permissions | Maps permissions to roles |
| user_roles | Maps users to roles |
| astrologer_assignments | Maps orders to assigned Astrologers |

These are conceptual entities. Final database names and relationships must follow the approved database architecture.

### 8.1 Permission Naming Convention

Use consistent permission identifiers.

Examples:

```text
users.view
users.create
users.update
users.deactivate

services.view
services.create
services.update
services.activate
services.deactivate

orders.view_all
orders.view_assigned
orders.view_own
orders.assign
orders.update_status

payments.view
payments.verify
payments.refund

reports.view
settings.manage
themes.manage
```

Permission identifiers must be enforced through centralized authorization logic.

## 9. Account Security Requirements

- Passwords must be securely hashed.
- Sessions must be protected.
- Sensitive account actions must be authorized.
- Login attempts should have appropriate abuse protection.
- Password reset must use a secure verification process.
- Disabled accounts must not be able to access protected features.
- Role changes must be restricted to authorized Admin users.
- Important account and permission changes should be logged.

## 10. Audit Log Requirements

The system should record important administrative and operational actions.

Examples:

- User account creation.
- User role changes.
- Account activation or deactivation.
- Service creation and modification.
- Service activation or deactivation.
- Pricing changes.
- Order assignment.
- Important order status changes.
- Payment verification actions.
- Refund actions.
- Website setting changes.
- Theme changes.

Audit records should include:

- Acting user.
- Action performed.
- Affected record.
- Date and time.
- Relevant change information, where appropriate.

Audit logs must not expose passwords, payment credentials or unnecessary personal information.

## 11. Future Roles

The following roles are not part of the initial three-role model unless separately approved:

- Super Admin.
- Content Manager.
- Support Executive.
- Finance Manager.
- Affiliate Partner.

If additional roles are introduced, permissions must be defined before implementation.

## 12. Acceptance Criteria

The role and permission system will be accepted when:

- Admin can access authorized administrative features.
- Astrologers can access only assigned work.
- Customers can access only their own private records.
- Unauthorized users cannot access protected dashboards.
- Role and permission checks are enforced server-side.
- Service and pricing management is restricted to Admin.
- Payment verification is restricted to authorized users.
- Internal work notes are not visible to customers.
- Important administrative actions are logged.
- Direct URL access cannot bypass permissions.

## 13. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/02_Requirements/Project-Requirements.md`
- `docs/02_Requirements/Functional-Requirements.md`
- `docs/02_Requirements/Non-Functional-Requirements.md`
- `docs/02_Requirements/Security-Requirements.md`
- `docs/03_Architecture/System-Architecture.md`
- `docs/03_Architecture/Database-Architecture.md`
- `docs/03_Architecture/Website-Pages-and-Routes.md`
- `docs/11_Development/Coding-Standards.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia