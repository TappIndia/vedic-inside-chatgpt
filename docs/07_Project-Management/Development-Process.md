# Vedic Insight – Development Process

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Development Guidelines

---

## 1. Purpose

This document defines the standard development workflow for the Vedic Insight website.

The objective is to maintain consistent code quality, organized development, controlled changes, and reliable integration across all website sections and modules.

## 2. Technology Stack

| Area | Technology |
|---|---|
| Backend | CodeIgniter 4 |
| Programming language | PHP 8.2+ |
| Database | MySQL 8+ |
| Frontend CSS | Tailwind CSS v4 CLI |
| JavaScript | Vanilla JavaScript |
| Local server | WAMP |
| Dependency management | Composer and npm |
| Version control | Git and GitHub |

## 3. Development Principles

1. Follow approved project requirements and architecture.
2. Reuse existing project structure wherever possible.
3. Avoid unnecessary dependencies.
4. Keep code modular and maintainable.
5. Follow responsive-first design practices.
6. Protect customer, astrologer, and business data.
7. Test changes before integration.
8. Keep documentation updated alongside implementation.

## 4. Source of Truth and Priority

When instructions or documents conflict, follow this priority:

1. Explicitly approved project-owner decisions.
2. Approved project requirements.
3. Prompt 01 – Global Frontend Design & Development Rules.
4. Prompt 02 – Complete Website Architecture & Layout.
5. Relevant individual section prompt.
6. Original mockup images as visual references.
7. Earlier draft documentation.

Do not silently change approved decisions. Record significant changes in the Decision Log.

## 5. Development Workflow

Use the following workflow for each feature or section:

### Step 1 – Review Requirements

- Identify the feature or section to be developed.
- Read its relevant requirements.
- Review the applicable master prompts.
- Check the original mockup and design documentation.
- Identify dependencies and integration points.

### Step 2 – Confirm Architecture

- Identify the correct CodeIgniter controller and view.
- Check whether an existing component can be reused.
- Confirm database requirements, if any.
- Confirm asset and route requirements.
- Avoid creating unnecessary files.

### Step 3 – Prepare the Implementation

- Follow the approved naming conventions.
- Keep section-specific CSS and JavaScript inside the relevant section view when required by the architecture.
- Keep shared and global functionality in designated global files.
- Use reusable components where appropriate.
- Follow the centralized theme system.

### Step 4 – Implement

- Develop the feature according to approved requirements.
- Use Tailwind CSS v4 utility classes.
- Use Vanilla JavaScript for frontend interactions.
- Follow CodeIgniter 4 conventions for backend code.
- Ensure responsive behavior.
- Avoid hardcoding configurable business content.

### Step 5 – Test

- Check desktop, tablet, and mobile layouts.
- Test interactive behavior.
- Verify CSS, JavaScript, and asset loading.
- Check browser console errors.
- Check PHP and CodeIgniter logs.
- Test database operations where applicable.

### Step 6 – Review

- Compare the implementation with the approved mockup.
- Check accessibility and usability.
- Review code quality and security.
- Confirm there are no unintended changes to existing sections.

### Step 7 – Integrate

- Integrate the completed feature into the main website.
- Verify shared layouts and navigation.
- Check for CSS and JavaScript conflicts.
- Test the complete affected page.

### Step 8 – Update Documentation

- Update relevant module documentation.
- Record significant decisions.
- Update completed and pending tasks.
- Record known issues.

## 6. Section-Based Development Rules

The homepage contains 13 approved sections:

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

Each section should be developed and reviewed independently before final integration.

Follow these rules:

- Work only on the section assigned to the current development task.
- Use Prompt 01 and Prompt 02 as foundational context.
- Use the relevant individual section prompt for section-specific requirements.
- Do not implement another section as an unrelated addition.
- Preserve the approved homepage section order.
- Keep section-specific CSS and JavaScript within the relevant section view, as defined in the approved architecture.

## 7. Centralized Theme Development

The website must support centralized theme switching.

- Use CSS variables for theme-dependent colors and design values.
- Use the root `data-theme` attribute to identify the active theme.
- Store the selected theme through the approved website settings system.
- Ensure all sections use shared theme variables.
- Avoid hardcoding theme-specific colors throughout individual sections.
- Test theme switching across the entire website.

## 8. Dynamic and Configurable Features

Business content that may change through the Admin Panel should not be unnecessarily hardcoded.

Examples include:

- Service names and descriptions.
- Service card visibility and ordering.
- Pricing and plans.
- Homepage content.
- Testimonials.
- FAQs.
- Website appearance settings.
- Language-specific content.

Use database-driven configuration and reusable components where required by the approved architecture.

## 9. Code Quality Standards

- Use meaningful filenames and variable names.
- Follow consistent formatting.
- Avoid duplicate code.
- Keep functions focused.
- Validate user input on the server.
- Use secure database queries.
- Escape output appropriately.
- Handle errors safely.
- Avoid exposing secrets or internal configuration.
- Comment complex logic where necessary.

Refer to the documents in `docs/11_Development/` for detailed coding standards.

## 10. Testing Standards

Testing should cover:

| Testing Area | Expected Verification |
|---|---|
| Functional | Feature works as intended |
| Responsive | Desktop, tablet, and mobile layouts |
| Browser | Supported browsers |
| UI | Matches approved design |
| Accessibility | Keyboard and readable content |
| Security | Input validation and access control |
| Database | Correct data operations |
| Performance | Reasonable loading and rendering |
| Integration | No conflicts with existing features |

Record important test results in `docs/14_Reports/Testing-Reports/`.

## 11. Git and Version Control

Use Git to track project changes.

Recommended workflow:

1. Check the current branch and working tree.
2. Create a feature branch for significant changes.
3. Implement and test the change.
4. Review the modified files.
5. Commit meaningful changes.
6. Merge only after review and successful testing.

Suggested branch naming:

```text
main
develop
feature/homepage-services
feature/admin-service-management
fix/responsive-navigation
```

Suggested commit format:

```text
feat: add homepage service cards
fix: correct mobile navigation layout
docs: update installation guide
refactor: improve shared layout
```

Never commit `.env`, passwords, API keys, or private customer data.

## 12. Change Management

For significant changes:

1. Describe the proposed change.
2. Explain why it is needed.
3. Identify affected documents, sections, and modules.
4. Check for conflicts with approved requirements.
5. Obtain project-owner approval where necessary.
6. Update the relevant documentation.
7. Implement and test the change.
8. Record the decision in `docs/08_Decisions/Decision-Log.md`.

## 13. Definition of Done

A feature or section is considered complete when:

- [ ] Approved requirements are implemented.
- [ ] Correct architecture is followed.
- [ ] UI matches the approved design.
- [ ] Responsive layouts are verified.
- [ ] Interactive behavior works.
- [ ] No critical console or server errors remain.
- [ ] Security checks are completed where applicable.
- [ ] Integration testing is successful.
- [ ] Documentation is updated.
- [ ] Changes are reviewed and committed.

## 14. Related Documentation

- `Documentation-Master-Plan.md`
- `03_Architecture/System-Architecture.md`
- `03_Architecture/View-File-Architecture.md`
- `03_Architecture/CSS-JavaScript-Architecture.md`
- `04_Design/Design-Guidelines.md`
- `05_Prompts/`
- `08_Decisions/Decision-Log.md`
- `10_Progress/Project-Status.md`
- `11_Development/Coding-Standards.md`

---

**Document End**