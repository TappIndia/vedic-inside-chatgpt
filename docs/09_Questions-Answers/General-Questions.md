# Vedic Insight – General Questions & Answers

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Active Reference

---

## 1. Purpose

This document maintains general business and project-related questions, clarifications, and approved answers for Vedic Insight.

It helps keep important information in one place and avoids repeatedly discussing already-resolved questions.

Technical questions, design questions, and business-specific questions should be recorded in their respective documents.

## 2. Project Identity

### Q1. What is the project name?

**Answer:** Vedic Insight.

### Q2. What is the brand name?

**Answer:** VedicInsight.

### Q3. Who owns the project?

**Answer:** TappIndia.

### Q4. What is the project tagline?

**Answer:** Discover • Understand • Transform.

### Q5. What is the purpose of the website?

**Answer:** To provide astrology-related services through an online platform.

### Q6. What is the GitHub repository?

**Answer:** `https://github.com/TappIndia/vedic-inside-chatgpt`

### Q7. What is the local development URL?

**Answer:** `http://localhost/project/vedic-insight-chatgpt/public/`

The production domain has not yet been finalized.

## 3. Business and Services

### Q8. What services will the website initially offer?

**Answer:** The initial launch will display exactly nine active services:

1. Birth Chart Analysis
2. Kundli Matching
3. Career & Business Guidance
4. Marriage & Relationship Guidance
5. Financial Astrology
6. Horoscope & Predictions
7. Partner Secret Insights
8. Rival & Opposition Insights
9. Shatru Shanti & Raksha Guidance

### Q9. Can more services be added later?

**Answer:** Yes. The service catalog must support adding, editing, activating, deactivating, and organizing services through configuration.

### Q10. Will all services be displayed at launch?

**Answer:** No. Only the nine approved active services will initially be displayed. Other catalog entries will remain inactive until approved.

### Q11. Will service cards be hardcoded?

**Answer:** No. Service cards should be dynamically configurable, with global defaults and individual card overrides.

### Q12. Will the website support online payments?

**Answer:** Yes. Online payment gateway integration is required. The provider will be selected separately.

### Q13. Will pricing be configurable?

**Answer:** Pricing should be manageable through the approved website administration system.

## 4. Users and Languages

### Q14. What user roles are planned?

**Answer:**

1. Admin
2. Astrologer
3. Customer

### Q15. Which languages will be supported initially?

**Answer:**

- Hindi
- English

### Q16. Can more languages be added later?

**Answer:** Yes. The multilingual architecture should allow future languages such as Marathi and Kannada without redesigning the application.

## 5. Website and Design

### Q17. How many sections are planned for the homepage?

**Answer:** Thirteen sections, in the approved order documented in `03_Architecture/Homepage-Layout-and-Section-Order.md`.

### Q18. Can the website theme be changed centrally?

**Answer:** Yes. The website must support centralized theme switching using CSS variables and a root `data-theme` attribute.

### Q19. Will the website be responsive?

**Answer:** Yes. Desktop, tablet, and mobile layouts are required.

### Q20. Will the original mockups be preserved?

**Answer:** Yes. Original mockup images must remain unchanged and serve as visual reference materials.

### Q21. Can individual service cards have different designs?

**Answer:** Yes. Individual card overrides should be supported while retaining global design defaults.

## 6. Development and Project Management

### Q22. Will the project be developed section by section?

**Answer:** Yes. Homepage sections will be developed and reviewed independently before integration.

### Q23. Which prompts define development instructions?

**Answer:**

- Prompt 01: Global frontend design and development rules.
- Prompt 02: Complete website architecture and layout.
- Prompts 03–15: Individual homepage section instructions.

### Q24. Should documentation be updated during development?

**Answer:** Yes. Requirements, architecture, design, decisions, progress, and module documentation should be updated when relevant changes occur.

### Q25. How should significant project changes be handled?

**Answer:** Follow the change-management process, review impacts, obtain required approval, and record significant decisions.

## 7. Future Planning

The following items require separate planning or approval before implementation:

- Final production domain.
- Hosting provider and hosting plan.
- Payment gateway provider.
- Final service pricing.
- Consultation delivery methods.
- Notification providers.
- Additional language rollout.
- Future service catalog expansion.
- Production launch date.

Do not treat these pending items as approved decisions.

## 8. Adding New Questions

Use this format when adding a new question:

```markdown
### Q26. Question title?

**Answer:** Provide the approved answer.

**Status:** Open / Answered / Pending Approval

**Related Document:** Path/to/document.md
```

Use sequential question numbers.

For questions that require a formal business, design, or technical decision, record the approved decision in `08_Decisions/Decision-Log.md`.

## 9. Related Documentation

- `Documentation-Master-Plan.md`
- `01_Business/`
- `02_Requirements/`
- `03_Architecture/`
- `04_Design/`
- `05_Prompts/`
- `07_Project-Management/`
- `08_Decisions/Decision-Log.md`
- `09_Questions-Answers/Technical-Questions.md`
- `09_Questions-Answers/Design-Questions.md`
- `09_Questions-Answers/Business-Questions.md`

---

**Document End**