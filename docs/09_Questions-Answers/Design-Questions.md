# Vedic Insight – Design Questions & Answers

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Active Reference

---

## 1. Purpose

This document records design-related questions, clarifications, and approved answers for the Vedic Insight website.

It serves as a reference for branding, colors, typography, layouts, responsive behavior, components, animations, and visual consistency.

## 2. Brand Identity

### Q1. What is the official brand name?

**Answer:** VedicInsight.

### Q2. What is the project name?

**Answer:** Vedic Insight.

### Q3. What is the official tagline?

**Answer:** Discover • Understand • Transform.

### Q4. Which visual direction should the website follow?

**Answer:** A premium, elegant, spiritual, trustworthy, and modern astrology-inspired design.

### Q5. Should the original logo and mockup assets be modified?

**Answer:** No. Preserve original assets. Create optimized or modified copies separately when required.

## 3. Colors and Typography

### Q6. What is the primary color palette?

**Answer:**

| Color | Hex Code | Purpose |
|---|---|---|
| Midnight Navy | `#0B1220` | Primary dark background |
| Royal Blue | `#14233B` | Secondary dark surfaces |
| Antique Gold | `#C5A15B` | Primary accent |
| Champagne Gold | `#E5CC91` | Highlight accent |
| Warm Ivory | `#F7F3EA` | Light background |
| Muted Beige | `#B9B2A5` | Secondary text and muted elements |

### Q7. Which fonts are selected?

**Answer:**
- Cormorant Garamond for headings.
- Inter for body text and interface elements.

### Q8. Can additional colors or fonts be introduced?

**Answer:** Only when required and consistent with the approved brand identity. Any major change must be reviewed and approved.

## 4. Homepage Design

### Q9. What is the approved homepage section order?

**Answer:**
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

### Q10. Should the homepage follow the supplied mockups?

**Answer:** Yes. Mockups are the primary visual reference. Approved project requirements take priority if a mockup conflicts with them.

### Q11. Can the homepage section order be changed?

**Answer:** Only after explicit approval. The approved order must remain consistent across implementation and documentation.

## 5. Service Cards

### Q12. How many services should initially appear?

**Answer:** Exactly nine active services.

### Q13. What is the responsive service-card layout?

**Answer:**
- Desktop: 3 cards per row.
- Tablet: 2 cards per row.
- Mobile: 1 card per row.

### Q14. What is the intended service-card visual style?

**Answer:** Dark celestial/navy styling, antique-gold borders and accents, centered icons, titles and descriptions, decorative mandala elements, and clear calls to action.

### Q15. Should service cards be hardcoded?

**Answer:** No. They must be dynamically configurable through the Admin Panel, using global defaults and per-card overrides.

## 6. Responsive Design

### Q16. Should the website support desktop, tablet, and mobile?

**Answer:** Yes. All website sections and components must be responsive.

### Q17. Should mobile layouts simply shrink desktop layouts?

**Answer:** No. Components should adapt their spacing, typography, alignment, layout, and interactions to the available screen size.

### Q18. Should responsive behavior be consistent across sections?

**Answer:** Yes. Follow shared responsive design guidelines while allowing section-specific layouts where needed.

## 7. Themes and Appearance

### Q19. Should the website support centralized theme switching?

**Answer:** Yes. A central theme setting must control website-wide colors through CSS variables and a root `data-theme` attribute or class.

### Q20. Where should the active theme be configured?

**Answer:** Admin Panel → Website Settings → Appearance → Active Theme.

### Q21. Should individual sections use unrelated hardcoded colors?

**Answer:** No. They should use the centralized theme system unless an approved component-specific override is required.

## 8. Animations and Interactions

### Q22. Should animations be used?

**Answer:** Yes, selectively. Animations should improve the experience without distracting users or reducing performance.

### Q23. Should administrators be able to enter arbitrary JavaScript or HTML for animations?

**Answer:** No. Use safe, predefined animation options and configuration controls.

### Q24. Should accessibility and reduced-motion preferences be considered?

**Answer:** Yes. Interactive components must remain usable, and unnecessary motion should be avoidable.

## 9. Design Approval and Change Management

### Q25. What happens when a mockup conflicts with an approved requirement?

**Answer:** Follow the approved requirement and record the necessary clarification or change.

### Q26. Can developers independently change the brand colors, typography, or layout?

**Answer:** No. Significant visual changes require owner approval.

### Q27. What is the approval status of the Service Card Design Guidelines v2.0?

**Answer:** Pending final visual approval. Do not treat the pending visual approval as completed.

### Q28. Where should new design decisions be recorded?

**Answer:** In the relevant design documentation and, when they affect project-wide decisions, in `08_Decisions/Decision-Log.md`.

## 10. Open Design Questions

Questions without an approved answer must remain open until the owner decides. Do not treat assumptions as approved requirements.

| Topic | Status |
|---|---|
| Final visual approval of Service Card Design Guidelines v2.0 | Pending |
| Any additional theme presets | Not finalized |
| Final section-specific visual refinements | Subject to review |

---

**Document End**