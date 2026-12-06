# Vedic Insight – Homepage Layout and Section Order

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Proposed – Based on Approved Homepage Structure

## 1. Purpose

This document defines the structural layout and section order of the Vedic Insight homepage.

It establishes:
- The exact order of homepage sections.
- The purpose of each section.
- The main content expected in each section.
- The relationship between sections.
- The responsive layout expectations.
- The references to use during implementation.

This document defines homepage architecture, not detailed visual styling or individual section implementation.

## 2. Homepage Structure

The homepage will contain the following 13 sections in this exact order:

| Order | Section | Purpose |
|---:|---|---|
| 1 | Announcement Bar | Display important announcements and offers |
| 2 | Navigation | Provide branding and website navigation |
| 3 | Hero Slider | Present primary messages and calls to action |
| 4 | Trust Indicators | Establish credibility and confidence |
| 5 | About VedicInsight | Introduce the brand and its purpose |
| 6 | Astrology Services | Present available astrology services |
| 7 | Pricing Plans | Display service pricing or packages |
| 8 | Why Choose VedicInsight | Explain the brand's key advantages |
| 9 | How It Works | Explain the customer journey |
| 10 | Client Testimonials | Present customer feedback |
| 11 | FAQ | Answer common customer questions |
| 12 | Final Call to Action | Encourage visitors to take the next step |
| 13 | Footer | Provide secondary navigation and business information |

The order must remain consistent with the approved homepage mockup unless the project owner explicitly approves a change.

## 3. Homepage Layout Overview

```text
Homepage
│
├── 01. Announcement Bar
│
├── 02. Header / Navigation
│
├── 03. Hero Slider
│
├── 04. Trust Indicators
│
├── 05. About VedicInsight
│
├── 06. Astrology Services
│
├── 07. Pricing Plans
│
├── 08. Why Choose VedicInsight
│
├── 09. How It Works
│
├── 10. Client Testimonials
│
├── 11. FAQ
│
├── 12. Final Call to Action
│
└── 13. Footer
```

Each section should have a clear responsibility and should not unnecessarily duplicate another section's content.

## 4. Section Specifications

### 4.1 Announcement Bar

**Position:** First section at the top of the homepage.

**Purpose:** Communicate important announcements, promotional messages, or service updates.

Expected content:
- Short announcement text.
- Optional promotional link.
- Optional close control.
- Optional configurable visibility.

The announcement bar should be manageable through centralized website settings.

Detailed design and interaction rules belong to the Announcement Bar module documentation.

### 4.2 Header / Navigation

**Position:** Immediately below the announcement bar.

**Purpose:** Provide the main website identity and navigation.

Expected content:
- Brand logo.
- Main navigation links.
- Astrology Services entry.
- Pricing entry.
- About and Contact links where applicable.
- Login or account entry.
- Primary CTA where approved.
- Mobile navigation control.

The navigation should remain usable on desktop, tablet and mobile devices.

### 4.3 Hero Slider

**Position:** Immediately below the header.

**Purpose:** Introduce the primary value proposition and direct visitors toward important actions.

Expected content:
- Main headline.
- Supporting description.
- Primary CTA.
- Optional secondary CTA.
- Relevant visual or background imagery.
- Multiple slides where configured.

The slider should support responsive presentation and accessible controls.

### 4.4 Trust Indicators

**Position:** Immediately after the hero slider.

**Purpose:** Establish confidence and communicate relevant credibility indicators.

Possible content:
- Verified experience or qualifications.
- Customer satisfaction information.
- Consultation availability.
- Other verified business credibility indicators.

Only information supported by actual business records should be published. Do not invent customer counts, ratings, experience figures or certifications.

### 4.5 About VedicInsight

**Position:** After Trust Indicators.

**Purpose:** Introduce VedicInsight, its purpose and its approach to astrology services.

Expected content:
- About heading.
- Short brand introduction.
- Supporting description.
- Relevant visual.
- Optional CTA to a detailed About page.

The brand tagline is:

**Discover • Understand • Transform**

### 4.6 Astrology Services

**Position:** After About VedicInsight.

**Purpose:** Present the available astrology services and direct visitors to their details.

The initial launch must display these nine active services:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Partner Secret Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

Layout requirements:
- Desktop: 3 columns.
- Tablet: 2 columns.
- Mobile: 1 column.
- Nine active cards at initial launch.
- Consistent card alignment and spacing.
- Each card should provide an appropriate service-detail CTA.

The service catalog must remain dynamically configurable. Service content, visibility and ordering must not depend on hardcoded homepage markup.

Other catalog services may remain inactive and hidden until enabled.

Detailed card appearance and configuration belong to:
- `Service-Card-Design-Guidelines.md`
- `Service-Catalog-and-Configurable-Cards.md`
- The Services module documentation.

### 4.7 Pricing Plans

**Position:** After Astrology Services.

**Purpose:** Communicate available service pricing and packages.

Expected content:
- Pricing heading.
- Supporting description.
- Configurable pricing plans.
- Price and included features.
- Appropriate booking or purchase CTA.

Pricing must remain configurable and consistent with the actual services offered.

Do not display unapproved prices or misleading discounts.

### 4.8 Why Choose VedicInsight

**Position:** After Pricing Plans.

**Purpose:** Explain the reasons customers may choose VedicInsight.

Possible content:
- Service approach.
- Relevant expertise and qualifications.
- Customer support.
- Consultation process.
- Privacy and responsible handling of customer information.

All factual claims must be verifiable.

### 4.9 How It Works

**Position:** After Why Choose VedicInsight.

**Purpose:** Explain the customer journey in simple steps.

The final steps will depend on the approved booking workflow. The section may explain:

1. Select an astrology service.
2. Provide the required information.
3. Choose an available consultation or service option.
4. Complete payment when required.
5. Receive the service or consultation.

The displayed process must match the actual application workflow.

### 4.10 Client Testimonials

**Position:** After How It Works.

**Purpose:** Display genuine customer feedback.

Expected content:
- Customer feedback text.
- Customer display name where permission exists.
- Optional profile image with appropriate permission.
- Optional verified rating.

Only genuine and authorized testimonials should be published. Do not create fabricated customer reviews or ratings.

### 4.11 FAQ

**Position:** After Client Testimonials.

**Purpose:** Answer common questions and reduce uncertainty before booking.

Expected content:
- Frequently asked questions.
- Expandable or collapsible answers.
- Relevant service, booking and payment information.
- Links to additional help where appropriate.

FAQ content should be manageable without changing the homepage layout.

### 4.12 Final Call to Action

**Position:** Immediately before the footer.

**Purpose:** Give visitors a clear final opportunity to take action.

Expected content:
- Short heading.
- Supporting message.
- Primary CTA.
- Optional secondary CTA.

The CTA should lead to a relevant service, booking or contact destination.

### 4.13 Footer

**Position:** Final homepage section.

**Purpose:** Provide secondary navigation, business information and legal links.

Expected content:
- Brand logo.
- Short brand description.
- Important navigation links.
- Service links.
- Contact information.
- Social media links where configured.
- Privacy Policy.
- Terms and Conditions.
- Refund Policy.
- Copyright information.

The footer should be consistent across the public website pages.

## 5. Responsive Layout Requirements

The homepage must support:

| Device | Expected Layout |
|---|---|
| Desktop | Full multi-column layouts where appropriate |
| Tablet | Adapted navigation and reduced column counts |
| Mobile | Single-column content where appropriate and mobile-friendly navigation |

The Services section must follow the approved 3-column, 2-column and 1-column layout for desktop, tablet and mobile respectively.

Other section-specific responsive behavior will be defined in `Responsive-Design-Guidelines.md`.

## 6. Dynamic Content and Administration

Where content requires regular updates, it should be managed through the Admin Panel.

Potential configurable content includes:
- Announcement messages.
- Navigation settings.
- Hero slides.
- Trust indicators.
- About content.
- Service cards.
- Pricing plans.
- Why Choose Us content.
- How It Works steps.
- Testimonials.
- FAQ entries.
- Final CTA content.
- Footer information.

The application should support section visibility and content configuration where appropriate.

The exact configuration model and database design will be specified separately.

## 7. Homepage Implementation Boundaries

The homepage should use a clear page-and-section structure.

Proposed view organization:

```text
app/
└── Views/
    └── website/
        ├── layouts/
        │   └── main.php
        │
        ├── pages/
        │   └── home.php
        │
        └── sections/
            ├── announcement-bar.php
            ├── navigation.php
            ├── hero-slider.php
            ├── trust-indicators.php
            ├── about.php
            ├── services.php
            ├── pricing.php
            ├── why-choose-us.php
            ├── how-it-works.php
            ├── testimonials.php
            ├── faq.php
            ├── final-cta.php
            └── footer.php
```

This is the proposed logical view organization. Verify it against the existing project structure and Prompt 02 before creating or moving files.

Implementation rules:
- `main.php` provides the shared public website layout.
- `home.php` assembles the homepage sections in the approved order.
- Each section view is responsible for its own section markup.
- Section-specific CSS and JavaScript should remain within the corresponding section view when required by the approved project rules.
- Shared global styles and functionality must remain in their designated global files.
- Page-specific functionality belongs with its page.
- Avoid duplicating the same section markup across pages.

## 8. Design and Mockup References

The approved full homepage mockup and individual section mockups are maintained in:

`docs/04_Design/mockup/`

The mockup reference guide is:

`docs/04_Design/Mockup-Reference-Guide.md`

Use the original mockup images as visual references. Do not modify or overwrite the original files.

If an approved project decision changes the layout, update the relevant documentation and record the decision.

## 9. Related Documents

- `System-Architecture.md`
- `Website-Pages-and-Routes.md`
- `View-File-Architecture.md`
- `CSS-JavaScript-Architecture.md`
- `Asset-and-Image-Architecture.md`
- `Design-Guidelines.md`
- `Responsive-Design-Guidelines.md`
- `Service-Card-Design-Guidelines.md`
- `Service-Catalog-and-Configurable-Cards.md`
- `Mockup-Reference-Guide.md`

## 10. Acceptance Checklist

- [ ] All 13 homepage sections are present.
- [ ] Sections appear in the approved order.
- [ ] The homepage uses the shared public website layout.
- [ ] The nine approved services are displayed initially.
- [ ] Service cards are dynamically configurable.
- [ ] Pricing content matches approved business information.
- [ ] Testimonials are genuine and authorized.
- [ ] All sections are responsive.
- [ ] Navigation works on desktop and mobile.
- [ ] Section visibility and content settings work as intended.
- [ ] The homepage follows the approved global theme system.
- [ ] No unnecessary duplication exists between sections.
- [ ] All CTAs lead to valid destinations.

---

**End of Document**