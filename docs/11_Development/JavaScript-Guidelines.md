# Vedic Insight – JavaScript Development Guidelines

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Development Guideline  
**Last Updated:** 06 December 2026

---

## 1. Purpose

This document defines JavaScript development standards for the Vedic Insight website.

The objective is to ensure consistent, secure, responsive, and maintainable frontend interactions.

## 2. JavaScript Technology

| Item | Standard |
|---|---|
| JavaScript | Vanilla JavaScript |
| Framework | No frontend JavaScript framework by default |
| Module Approach | Native JavaScript modules where appropriate |
| Browser Support | Modern browsers |
| CSS Integration | Tailwind CSS v4 and standard CSS |

Do not introduce React, Vue, jQuery, or another JavaScript framework without project-owner approval.

## 3. Core Principles

- Write clean and readable JavaScript.
- Use meaningful variable and function names.
- Keep functions focused on specific responsibilities.
- Avoid unnecessary global variables.
- Avoid duplicate event listeners.
- Reuse common functionality where appropriate.
- Avoid unnecessary dependencies.
- Do not mix complex business logic into presentation code.
- Handle errors gracefully.

## 4. Naming Conventions

| Element | Convention | Example |
|---|---|---|
| Variables | camelCase | `serviceCards` |
| Functions | camelCase | `initializeSlider()` |
| Constants | UPPER_SNAKE_CASE | `MAX_RETRIES` |
| Classes | PascalCase | `ThemeManager` |
| IDs | kebab-case | `service-slider` |
| Data attributes | kebab-case | `data-theme` |

## 5. JavaScript Organization

The approved global JavaScript location is:

```text
resources/
└── js/
    └── website/
```

Use this directory for shared website functionality.

Section-specific JavaScript should remain inside its corresponding PHP section view when required by the approved architecture.

Do not create separate JavaScript files for individual homepage sections unless the project owner approves an architecture change.

## 6. DOM Manipulation

- Use standard DOM APIs.
- Use specific selectors instead of unnecessarily broad selectors.
- Scope selectors to the relevant component where possible.
- Check that elements exist before interacting with them.
- Avoid replacing large sections of HTML unnecessarily.
- Use event delegation when appropriate.

Example:

```javascript
document.addEventListener('DOMContentLoaded', () => {
    const button = document.querySelector('[data-menu-toggle]');

    if (!button) {
        return;
    }

    button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') === 'true';

        button.setAttribute('aria-expanded', String(!expanded));
    });
});
```

## 7. Event Handling

- Register event listeners in a controlled initialization process.
- Avoid attaching duplicate listeners.
- Use event delegation for repeated dynamic elements where appropriate.
- Support keyboard interaction.
- Provide clear interactive states.
- Avoid inline event-handler attributes in HTML.

## 8. Centralized Theme Switching

The website must support centralized theme switching.

The theme system should use the root `data-theme` attribute and CSS custom properties.

Example:

```javascript
function setWebsiteTheme(themeName) {
    document.documentElement.dataset.theme = themeName;
}
```

Theme selection should be controlled through the approved website appearance settings.

JavaScript should change the active theme identifier only. CSS custom properties should control the actual visual appearance.

Do not hardcode theme colors throughout JavaScript.

## 9. Slider and Animation Interactions

For sliders, menus, accordions, tabs, and other interactive components:

- Provide predictable behavior.
- Support keyboard navigation where appropriate.
- Avoid unnecessary automatic motion.
- Pause or control automatic animations when required.
- Respect the user's reduced-motion preference.
- Ensure controls remain usable on touch devices.

## 10. Security

- Never insert untrusted content using unsafe `innerHTML`.
- Prefer `textContent` for plain text.
- Validate client-side input for usability, but always validate again on the server.
- Do not store sensitive credentials in JavaScript.
- Do not expose private API keys or payment secrets.
- Avoid unsafe dynamic code execution such as `eval()`.
- Do not trust client-provided role or permission values.

## 11. Performance

- Avoid unnecessary DOM updates.
- Avoid expensive operations during frequent events.
- Use debouncing or throttling where appropriate.
- Load scripts efficiently.
- Avoid blocking page rendering unnecessarily.
- Clean up listeners and observers when components are removed.
- Do not introduce libraries for functionality that can be handled simply with native JavaScript.

## 12. Accessibility

- Support keyboard navigation.
- Maintain appropriate ARIA attributes.
- Keep focus states visible.
- Ensure menus, dialogs, tabs, and accordions are accessible.
- Do not rely only on mouse hover.
- Respect `prefers-reduced-motion`.
- Ensure dynamic content changes are understandable to assistive technologies.

## 13. Error Handling and Debugging

- Handle expected failures explicitly.
- Use browser developer tools during development.
- Avoid leaving unnecessary `console.log()` statements in production.
- Do not expose sensitive data in console messages.
- Provide graceful fallback behavior when an element or feature is unavailable.

## 14. Testing Checklist

- [ ] JavaScript executes without console errors.
- [ ] Event listeners are not duplicated.
- [ ] Components work on desktop and mobile.
- [ ] Keyboard interactions work.
- [ ] Theme switching works correctly.
- [ ] Reduced-motion preferences are respected.
- [ ] User input is handled safely.
- [ ] No sensitive information is exposed.
- [ ] Dynamic components handle missing elements safely.
- [ ] Browser compatibility has been checked.

## 15. Related Documents

- `docs/11_Development/Coding-Standards.md`
- `docs/11_Development/PHP-Guidelines.md`
- `docs/11_Development/CSS-Guidelines.md`
- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/04_Design/Animation-and-Interaction-Guidelines.md`

---

**End of Document**