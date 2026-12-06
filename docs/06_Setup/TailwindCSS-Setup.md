# Vedic Insight â€“ Tailwind CSS v4 Setup Guide

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Active  
**Last Updated:** 2026-12-05

---

## 1. Purpose

This document defines the installation, configuration and build process for Tailwind CSS v4 in the Vedic Insight project.

Tailwind CSS v4 CLI will be used to generate the website's production CSS.

The setup must integrate with CodeIgniter 4 and support:

- Responsive layouts.
- Reusable UI components.
- Centralized theme management.
- Multiple website themes.
- Custom colors and typography.
- Homepage sections.
- Admin-configurable service cards.
- Production-ready CSS generation.

## 2. Technology Requirements

| Component | Technology |
|---|---|
| Backend | CodeIgniter 4 |
| PHP | 8.2+ |
| CSS Framework | Tailwind CSS v4 |
| Build Tool | Tailwind CSS CLI |
| Package Manager | npm |
| JavaScript | Vanilla JavaScript |
| Local Server | WAMP |
| Operating System | Windows |

**Important:** This project uses Tailwind CSS v4 CLI, not Tailwind CSS v3 CDN.

## 3. Prerequisites

Before installation, verify:

- Node.js is installed.
- npm is available.
- CodeIgniter 4 project exists.
- Project root directory is accessible.
- Git is configured.

Verify Node.js:

```powershell
node -v
```

Verify npm:

```powershell
npm -v
```

## 4. Required Directory Structure

The approved frontend source and output locations are:

```text
Vedic-Insight-chatgpt/
â”‚
â”œâ”€â”€ resources/
â”‚   â”œâ”€â”€ css/
â”‚   â”‚   â”œâ”€â”€ website.css
â”‚   â”‚   â””â”€â”€ theme.css
â”‚   â”‚
â”‚   â””â”€â”€ js/
â”‚       â””â”€â”€ website/
â”‚
â”œâ”€â”€ public/
â”‚   â””â”€â”€ assets/
â”‚       â””â”€â”€ website/
â”‚           â””â”€â”€ css/
â”‚               â””â”€â”€ website.css
â”‚
â”œâ”€â”€ app/
â”‚   â””â”€â”€ Views/
â”‚
â”œâ”€â”€ package.json
â””â”€â”€ package-lock.json
```

This structure must remain consistent with the approved architecture documentation.

## 5. Install Tailwind CSS v4 CLI

Open PowerShell in the project root.

Install Tailwind CSS and its CLI package:

```powershell
npm install -D tailwindcss @tailwindcss/cli
```

This installs the dependencies locally within the project.

Do not install Tailwind CSS globally unless there is a specific approved reason.

## 6. Configure Input CSS

Create or update:

`resources/css/website.css`

Example:

```css
@import "tailwindcss";

@source "../../app/Views/**/*.php";
@source "../js/**/*.js";
```

The source paths must be checked relative to the actual CSS file location.

Tailwind must scan the relevant PHP views and JavaScript files to identify utility classes.

### 6.1 Dynamic Class Names

Avoid constructing Tailwind class names dynamically in ways the scanner cannot detect.

Example to avoid:

```javascript
const className = "bg-" + color + "-500";
```

Prefer complete, statically detectable class names or an approved CSS-variable-based approach.

For Admin-configurable card designs, use CSS variables and predefined design options rather than arbitrary dynamically generated Tailwind classes.

## 7. Centralized Theme Architecture

The website must support switching the complete visual theme through a centralized setting.

The approved architecture uses:

- CSS variables.
- Root-level `data-theme` attribute.
- Central theme configuration.
- Admin-controlled active theme selection.

Example:

```html
<html lang="en" data-theme="default">
```

Example theme CSS:

```css
:root,
[data-theme="default"] {
    --color-midnight-navy: #0B1220;
    --color-royal-blue: #14233B;
    --color-antique-gold: #C5A15B;
    --color-champagne-gold: #E5CC91;
    --color-warm-ivory: #F7F3EA;
    --color-muted-beige: #B9B2A5;
}

[data-theme="light"] {
    --color-midnight-navy: #F7F3EA;
    --color-royal-blue: #E5CC91;
    --color-antique-gold: #C5A15B;
}
```

The example themes are illustrative. Final theme definitions must follow the approved design system.

### 7.1 Theme Switching

Theme switching should work through a central dropdown or a root attribute update.

Requirements:

- One central theme configuration.
- No need to edit every section when changing themes.
- All sections must use theme variables for configurable colors.
- Admin should be able to select the active theme.
- The selected theme should persist according to website settings.
- Theme switching must not break responsive layouts.

## 8. Theme CSS File

Create or maintain:

`resources/css/theme.css`

This file should contain:

- Global color variables.
- Theme definitions.
- Typography variables.
- Shared spacing variables where appropriate.
- Border and shadow variables.
- Common design tokens.

Avoid duplicating theme definitions across individual homepage sections.

The input CSS should import the theme file where required.

Example:

```css
@import "tailwindcss";
@import "./theme.css";

@source "../../app/Views/**/*.php";
@source "../js/**/*.js";
```

## 9. Configure npm Scripts

Update `package.json` to include convenient build commands.

Example:

```json
{
  "scripts": {
    "dev": "npx @tailwindcss/cli -i ./resources/css/website.css -o ./public/assets/website/css/website.css --watch",
    "build": "npx @tailwindcss/cli -i ./resources/css/website.css -o ./public/assets/website/css/website.css --minify"
  },
  "devDependencies": {
    "@tailwindcss/cli": "^4.0.0",
    "tailwindcss": "^4.0.0"
  }
}
```

The example dependency versions are illustrative. Keep the actual installed versions and lockfile consistent.

If `package.json` already exists, update its scripts and dependencies without removing unrelated configuration.

## 10. Development Build

Run the development watcher:

```powershell
npm run dev
```

This command should:

- Read the input CSS.
- Scan configured source files.
- Generate the output CSS.
- Watch for relevant file changes.
- Rebuild CSS when source changes are detected.

Keep the watcher running while developing frontend sections.

## 11. Production Build

Run:

```powershell
npm run build
```

The production build should:

- Compile the final CSS.
- Remove unnecessary output.
- Minify the generated CSS.
- Produce the CSS file required by the website.

Run the production build before deployment.

## 12. Include Compiled CSS in CodeIgniter

The main website layout should load the generated CSS file.

Expected layout:

`app/Views/website/layouts/main.php`

Example:

```php
<link rel="stylesheet" href="<?= base_url('assets/website/css/website.css') ?>">
```

The path must match the actual generated CSS output location.

Avoid loading source CSS directly in production.

## 13. CSS Architecture Rules

The project must follow the approved CSS architecture.

### 13.1 Global CSS

Global styles should be maintained in designated files such as:

- `resources/css/website.css`
- `resources/css/theme.css`

### 13.2 Section-Specific CSS

Section-specific CSS must remain inside its respective PHP section view when required by the approved project architecture.

Do not create separate CSS files for individual homepage sections.

### 13.3 Page-Specific CSS

Page-specific styling should remain with the relevant page according to the approved architecture.

### 13.4 Shared Components

Shared design tokens and reusable global styles should be maintained centrally.

Avoid unnecessary duplicate CSS.

## 14. Tailwind Utility Guidelines

Requirements:

- Use responsive utility classes.
- Follow the approved design system.
- Use consistent spacing.
- Avoid unnecessary arbitrary values.
- Reuse shared design tokens.
- Keep layouts maintainable.
- Avoid conflicting utility classes.
- Use CSS variables for centrally configurable theme values.

## 15. Responsive Design

The frontend must support:

- Desktop.
- Tablet.
- Mobile.

Use appropriate responsive utilities and test all important layouts.

The services section must support:

- Three cards per row on desktop.
- Two cards per row on tablet.
- One card per row on mobile.

Other sections must follow their respective approved responsive specifications.

## 16. Asset and Font Integration

The generated CSS must support the approved project fonts and assets.

Approved typography:

- Cormorant Garamond for headings.
- Inter for body text.

Requirements:

- Use locally hosted fonts where practical and appropriately licensed.
- Define font variables centrally.
- Avoid duplicate font declarations.
- Optimize image assets.
- Use appropriate asset paths.
- Do not assume supplied logo PNG files have transparent backgrounds.

## 17. Admin-Configurable Design

The service card system must support configurable visual properties.

Examples:

- Background colors.
- Gradients.
- Borders.
- Border radius.
- Text colors.
- Icon colors.
- Shadows.
- Padding.
- Spacing.
- Image dimensions.
- Button appearance.
- Approved animation options.

Requirements:

- Use CSS variables for dynamic design values.
- Use predefined design presets.
- Validate configuration values.
- Do not execute arbitrary CSS or JavaScript supplied by Admin.
- Keep responsive behavior controlled and predictable.

## 18. Troubleshooting

### 18.1 npm Command Not Found

Check Node.js installation and PATH configuration.

Run:

```powershell
node -v
npm -v
```

### 18.2 Tailwind CLI Not Found

Verify dependencies:

```powershell
npm ls tailwindcss @tailwindcss/cli
```

If required, install dependencies:

```powershell
npm install
```

### 18.3 CSS Is Not Generated

Check:

- Input CSS path.
- Output CSS path.
- Tailwind CLI installation.
- npm scripts.
- File permissions.
- Terminal error messages.

### 18.4 Utility Classes Are Missing

Check:

- `@source` paths.
- PHP view locations.
- JavaScript source locations.
- Dynamically constructed class names.

Ensure source paths are correct relative to the input CSS file.

### 18.5 CSS Changes Are Not Visible

Check:

- Whether the watcher is running.
- Whether the output CSS file is updated.
- Whether the layout loads the correct file.
- Browser cache.
- CSS compilation errors.

## 19. Git Requirements

The repository should include:

- `package.json`
- `package-lock.json`
- Tailwind source CSS.
- Relevant frontend source files.

Generated files should follow the project's approved Git strategy.

Do not commit:

- `node_modules/`
- Private credentials.
- Unnecessary temporary build files.

If generated CSS is required for deployment or repository-based hosting, include it according to the approved release workflow.

## 20. Acceptance Criteria

Tailwind CSS setup will be accepted when:

- Tailwind CSS v4 CLI is installed.
- npm scripts work.
- Source CSS is configured.
- PHP and JavaScript source scanning works.
- Development watcher works.
- Production build works.
- Compiled CSS loads through CodeIgniter.
- Responsive utilities work.
- Centralized theme variables work.
- The active theme can be switched through the root theme attribute.
- No Tailwind CDN dependency exists in production.

## 21. Related Documents

- `docs/Documentation-Master-Plan.md`
- `docs/06_Setup/Development-Environment.md`
- `docs/06_Setup/WAMP-Setup.md`
- `docs/06_Setup/CodeIgniter-Setup.md`
- `docs/06_Setup/Project-Installation.md`
- `docs/03_Architecture/CSS-JavaScript-Architecture.md`
- `docs/03_Architecture/Asset-and-Image-Architecture.md`
- `docs/03_Architecture/Folder-Structure.md`
- `docs/04_Design/Design-Guidelines.md`
- `docs/04_Design/Color-Palette.md`
- `docs/04_Design/Typography.md`
- `docs/02_Requirements/Service-Catalog-and-Configurable-Cards.md`

---

**Document Status:** Active  
**Version:** 1.0  
**Owner:** TappIndia