# Vedic Insight – Change Management

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Version:** 1.0  
**Status:** Project Management Guidelines

---

## 1. Purpose

This document defines how changes to Vedic Insight requirements, design, architecture, code, and project scope are proposed, reviewed, approved, implemented, and documented.

The objective is to prevent uncontrolled changes, maintain consistency, and protect previously approved project decisions.

## 2. Scope of Change Management

This process applies to changes involving:

- Business requirements and services.
- Project scope and priorities.
- Website pages and sections.
- UI/UX and mockups.
- Brand identity, colors, and typography.
- System architecture.
- Database structure.
- CodeIgniter controllers, models, and views.
- CSS and JavaScript architecture.
- User roles and permissions.
- Payment and booking workflows.
- Security requirements.
- Deployment and hosting configuration.
- Project timelines and milestones.
- Documentation and master prompts.

## 3. Change Categories

| Category | Examples |
|---|---|
| Business | New services, pricing changes, revenue model |
| Requirements | New feature or modified functionality |
| Design | Color, layout, typography, component changes |
| Architecture | New routes, modules, database changes |
| Technical | Framework or dependency changes |
| Security | Authentication, permissions, data protection |
| Content | Text, images, translations |
| Project Management | Timeline, milestone, priority changes |
| Deployment | Hosting, domain, server configuration |

## 4. Change Priority

| Priority | Description |
|---|---|
| Critical | Required to resolve a serious security, data, or operational issue |
| High | Important for core functionality or launch |
| Medium | Useful improvement that does not block core functionality |
| Low | Minor enhancement or cosmetic adjustment |

## 5. Change Management Workflow

### Step 1 – Identify the Change

Describe the requested change clearly.

Include:
- Change title.
- Reason for the change.
- Current behavior or decision.
- Proposed behavior or decision.
- Expected benefit.

### Step 2 – Impact Analysis

Review the effect on:

- Existing requirements.
- Architecture and database.
- Related website sections.
- Other modules and integrations.
- Security and privacy.
- Performance.
- Responsive behavior.
- Documentation.
- Project timeline and dependencies.

### Step 3 – Review Conflicts

Check the change against the approved source-of-truth hierarchy:

1. Explicitly approved project-owner decisions.
2. Approved project requirements.
3. Prompt 01 – Global Frontend Design & Development Rules.
4. Prompt 02 – Complete Website Architecture & Layout.
5. Relevant individual section prompt.
6. Original mockup images.
7. Earlier draft documentation.

Do not silently override an approved decision.

### Step 4 – Obtain Approval

Significant changes require project-owner approval before implementation.

Minor implementation corrections may proceed when they do not alter approved requirements, design, or architecture.

### Step 5 – Update Documentation

Update all affected documents before or alongside implementation.

Examples:

- Requirements changes → `02_Requirements/`
- Architecture changes → `03_Architecture/`
- Design changes → `04_Design/`
- Prompt changes → `05_Prompts/`
- Technical decisions → `08_Decisions/`
- Progress changes → `10_Progress/`

Preserve original prompts and mockups. Store approved revisions separately or maintain version history rather than silently replacing originals.

### Step 6 – Implement and Test

- Implement only the approved change.
- Follow existing coding standards.
- Test affected features.
- Check for regressions.
- Verify responsive behavior.
- Review security implications.

### Step 7 – Close the Change

Mark the change as completed only after:

- Implementation is finished.
- Required tests pass.
- Documentation is updated.
- Relevant approval is recorded.

## 6. Change Request Record

Use the following template for each significant change:

```markdown
## Change ID: CR-001

- **Title:**
- **Date:**
- **Requested By:**
- **Category:**
- **Priority:**
- **Status:** Proposed

### Current Situation

Describe the current behavior or decision.

### Proposed Change

Describe the requested modification.

### Reason

Explain why the change is required.

### Impact Analysis

- Requirements:
- Architecture:
- Design:
- Database:
- Security:
- Timeline:
- Documentation:

### Approval

- **Approved By:**
- **Approval Date:**

### Implementation

- **Implementation Status:**
- **Testing Status:**
- **Related Files:**

### Final Result

Describe the completed outcome.
```

## 7. Change Statuses

| Status | Meaning |
|---|---|
| Proposed | Change has been requested |
| Under Review | Impact and conflicts are being evaluated |
| Awaiting Approval | Waiting for project-owner approval |
| Approved | Approved for implementation |
| Rejected | Not approved |
| In Progress | Implementation has started |
| Under Testing | Implementation is being verified |
| Completed | Change is implemented and verified |
| Deferred | Approved or proposed change postponed |

## 8. Important Project Rules

- Do not introduce unapproved features.
- Do not change the approved homepage section order without approval.
- Do not replace original master prompts or mockups.
- Do not change the technology stack without reviewing the impact.
- Do not introduce duplicate configuration systems.
- Preserve centralized theme management.
- Keep configurable business content out of unnecessary hardcoded locations.
- Maintain compatibility with the existing CodeIgniter 4 project.
- Record significant technical and business decisions.
- Keep previous approved versions available for reference.

## 9. Emergency Changes

Changes required to address serious security vulnerabilities, data loss risks, or production outages may follow an expedited review.

However:

- Record the reason.
- Minimize the scope of the change.
- Preserve a backup where appropriate.
- Test the correction.
- Document the implementation afterward.
- Inform the project owner.

## 10. Related Documentation

- `Documentation-Master-Plan.md`
- `Project-Plan.md`
- `Project-Timeline.md`
- `Milestones.md`
- `Development-Process.md`
- `08_Decisions/Decision-Log.md`
- `10_Progress/Development-Log.md`

---

**Document End**