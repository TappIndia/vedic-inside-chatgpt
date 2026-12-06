# Vedic Insight – Service Catalog & Configurable Service Cards

**Project:** Vedic Insight  
**Project Owner:** TappIndia  
**Document Version:** 1.0  
**Status:** Approved Requirements  
**Category:** Functional Requirements / UI Configuration

---

# 1. Purpose

This document defines the Service Catalog and Dynamic Configurable Service Card System for the Vedic Insight website.

The system will allow administrators to manage astrology services dynamically without requiring code changes for adding, editing, removing, or modifying individual services.

The Service Card design must be reusable, flexible, responsive, and configurable.

# 2. Initial Active Services

The website will initially launch with the following nine services.

| No. | Service Name | Status |
|---|---|---|
| 01 | Birth Chart Analysis | Active |
| 02 | Kundli Matching | Active |
| 03 | Career & Business Guidance | Active |
| 04 | Marriage & Relationship Guidance | Active |
| 05 | Financial Astrology | Active |
| 06 | Horoscope & Predictions | Active |
| 07 | Partner Secret Insights | Active |
| 08 | Rival & Opposition Insights | Active |
| 09 | Shatru Shanti & Raksha Guidance | Active |

These nine services will be used for the initial website design and service catalog implementation.

# 3. Future Service Catalog

The architecture must support adding additional services in the future.

The following services will remain outside the initial active launch list:

- Online Astrology Consultation
- Kundli Generation
- Numerology
- Tantra-related Protection Services
- Online Astrologer Booking
- Puja / Remedies Booking

Administrators must be able to activate these services whenever required.

The system must not require redesigning the entire website when new services are introduced.

# 4. Dynamic Service Management

The Service Management System must support:

1. Add New Service.
2. Edit Existing Service.
3. Enable Service.
4. Disable Service.
5. Duplicate Service.
6. Archive Service.
7. Restore Archived Service.
8. Change Display Order.
9. Assign Service Category.
10. Upload and Replace Images.
11. Configure Individual Card Design.
12. Configure Service Visibility.

Service records should be managed dynamically rather than hardcoded into individual website pages.

# 5. Service Card Content Configuration

Every Service Card must support the following configurable content.

| Property | Description |
|---|---|
| Service Name | Display name |
| Short Description | Short introductory text |
| Full Description | Complete service description |
| Service Logo | Uploadable logo or icon |
| Featured Image | Main service image |
| Category | Service category |
| Badge | New, Popular, Featured, etc. |
| Button Text | Custom CTA text |
| Button Link | Destination URL |
| Display Order | Sorting position |
| SEO Title | Search engine title |
| Meta Description | Search engine description |
| URL Slug | Service-specific URL |
| Image Alt Text | Image accessibility text |

All content must be editable independently for each service.

# 6. Service Card Design Configuration

Each Service Card must provide individual design customization.

## 6.1 Background Settings

- Solid Background Color.
- Gradient Background.
- Gradient Direction.
- Background Image.
- Background Image Position.
- Background Image Size.
- Background Overlay.
- Background Opacity.

## 6.2 Border Settings

- Border Color.
- Border Width.
- Border Style.
- Border Radius.
- Individual Corner Radius.
- Hover Border Color.

## 6.3 Typography Settings

- Heading Color.
- Description Color.
- Font Family.
- Font Size.
- Font Weight.
- Line Height.
- Letter Spacing.
- Text Alignment.
- Text Transformation.

## 6.4 Spacing Settings

- Card Padding.
- Content Padding.
- Heading Margin.
- Description Margin.
- Image Spacing.
- Button Spacing.
- Internal Element Gap.

## 6.5 Image and Logo Settings

- Image Upload.
- SVG Logo Upload.
- Image Width.
- Image Height.
- Image Position.
- Image Alignment.
- Image Fit.
- Image Border Radius.
- Logo Width.
- Logo Height.
- Logo Position.
- Image Hover Effects.

## 6.6 Button Settings

- Button Background Color.
- Button Text Color.
- Button Border Color.
- Button Border Radius.
- Button Padding.
- Button Width.
- Button Alignment.
- Button Hover Effect.
- Button Icon.
- Button Text.
- Button Link.

## 6.7 Shadow and Effects

- Box Shadow.
- Shadow Color.
- Shadow Blur.
- Shadow Spread.
- Shadow Position.
- Hover Shadow.
- Card Opacity.
- Card Transform Effects.

# 7. Animation Configuration

The Service Card must support configurable animations.

## 7.1 Available Animation Types

- Fade In.
- Fade Out.
- Slide In.
- Slide Up.
- Slide Down.
- Scale In.
- Scale Out.
- Floating Animation.
- Image Zoom.
- Icon Rotation.
- SVG Animation.
- Hover Lift.
- Hover Glow.
- Pulse Animation.

## 7.2 Animation Settings

| Property | Configuration |
|---|---|
| Animation Type | Selectable |
| Duration | Configurable |
| Delay | Configurable |
| Direction | Configurable |
| Repeat | Configurable |
| Easing | Configurable |
| Hover Animation | Enable / Disable |
| Scroll Animation | Enable / Disable |
| Rotation Angle | Configurable |
| Rotation Speed | Configurable |

Animations must use approved predefined options.

Arbitrary JavaScript execution must not be allowed through the Admin Panel.

# 8. Global Design Settings and Individual Overrides

The system must support two levels of design configuration.

## 8.1 Global Design Settings

Administrators can configure default styles for all Service Cards.

Examples:

- Default Background Color.
- Default Border Color.
- Default Border Radius.
- Default Card Padding.
- Default Heading Color.
- Default Description Color.
- Default Button Style.
- Default Animation.
- Default Shadow.

## 8.2 Individual Card Overrides

Administrators can override global settings for individual cards.

Example:

| Property | Global Setting | Birth Chart Card |
|---|---|---|
| Background | Dark Navy | Purple Gradient |
| Border | Gold | Gold |
| Radius | 16px | 24px |
| Padding | 20px | 30px |
| Animation | Fade In | Floating |

If an individual property is not overridden, the card must inherit the global default.

Changing global settings must not destroy explicitly configured individual overrides.

# 9. Design Presets

The system should support reusable design presets.

Initial proposed presets:

1. Classic.
2. Premium Gold.
3. Modern.
4. Minimal.
5. Glassmorphism.

Administrators should be able to:

- Select a preset.
- Apply a preset to one card.
- Apply a preset to multiple cards.
- Customize a preset.
- Save custom presets.
- Restore default styles.

Presets must provide a starting design and must not restrict individual customization.

# 10. Responsive Configuration

Service Cards must be responsive across devices.

## Desktop

- Configurable cards per row.
- Configurable card width.
- Configurable card height.
- Configurable spacing.

## Tablet

- Configurable column layout.
- Responsive image positioning.
- Responsive typography.

## Mobile

- Single-column or configurable layout.
- Responsive image size.
- Responsive padding.
- Responsive button width.
- Mobile-friendly typography.

The system should provide separate responsive settings where required.

# 11. Service Visibility and Display Management

Each service must support the following statuses:

| Status | Description |
|---|---|
| Draft | Not published |
| Active | Available on the website |
| Inactive | Temporarily hidden |
| Archived | Preserved but removed from active management views |

Additional display settings:

- Show on Homepage.
- Show on Services Page.
- Show on Category Page.
- Featured Service.
- Display Order.
- Scheduled Visibility (future provision).

Inactive or archived services must not appear in public service listings.

# 12. Service Card Reusability

The same Service Card component must be reusable across multiple pages.

Initial planned locations:

1. Homepage.
2. Main Services Page.
3. Individual Service Category Pages.
4. Related Services Sections.
5. Recommended Services Sections.

The component must receive service content and design configuration dynamically.

The same service may have different visual configurations on different pages without duplicating its core service information.

# 13. Admin Management Requirements

The future Admin Panel should provide a dedicated Service Management interface.

Required capabilities:

- View All Services.
- Add Service.
- Edit Service.
- Duplicate Service.
- Enable / Disable Service.
- Archive / Restore Service.
- Reorder Services.
- Manage Service Images.
- Manage Service Logos.
- Configure Card Design.
- Manage Global Card Settings.
- Manage Design Presets.
- Preview Changes.
- Publish Changes.

Only authorized Admin users should be able to modify these settings.

# 14. Preview System

Before publishing design changes, the Admin should be able to preview:

- Desktop Layout.
- Tablet Layout.
- Mobile Layout.
- Default Card Appearance.
- Hover Effects.
- Animations.
- Individual Design Overrides.

Preview functionality should not modify the live website until changes are published.

# 15. Security and Validation

The system must follow these security principles:

1. Validate uploaded images and SVG files.
2. Restrict file types and file sizes.
3. Sanitize user-entered content.
4. Prevent arbitrary JavaScript execution.
5. Prevent arbitrary HTML injection.
6. Restrict design configuration to approved values.
7. Validate URLs before saving.
8. Apply Admin authorization checks.
9. Use secure file upload practices.

SVG files must be sanitized before they are rendered.

# 16. Accessibility Requirements

- Images must support alternative text.
- Buttons must have meaningful labels.
- Cards must support keyboard navigation.
- Color contrast must remain readable.
- Animations must respect reduced-motion preferences.
- Interactive elements must have visible focus states.

# 17. Technical Architecture Requirements

The implementation must follow the approved Vedic Insight architecture.

Expected technical principles:

- Dynamic service records.
- Reusable Service Card component.
- Centralized global design defaults.
- Individual card design overrides.
- Reusable design presets.
- Separate content and presentation configuration.
- Modular and maintainable implementation.
- Responsive Tailwind CSS styling.
- JavaScript interactions where required.

The exact database schema, controllers, models, view structure and configuration storage will be finalized in the Architecture documentation.

Service content and card configuration should not be hardcoded into individual page views.

# 18. Future Expansion

The system should be designed to support:

- Additional astrology services.
- Additional service categories.
- More design presets.
- Additional card layouts.
- New animation types.
- Additional languages.
- Service ratings and reviews.
- Service discounts.
- Service packages.
- Featured and recommended services.

These features may be implemented in later development phases.

# 19. Acceptance Criteria

The Service Catalog and Configurable Card System will be considered functionally complete when:

- [ ] All nine initial services can be managed.
- [ ] New services can be added without changing page code.
- [ ] Existing services can be edited.
- [ ] Services can be enabled and disabled.
- [ ] Services can be archived and restored.
- [ ] Display order can be changed.
- [ ] Card content is individually configurable.
- [ ] Card images and logos are configurable.
- [ ] Background and border settings are configurable.
- [ ] Typography and spacing are configurable.
- [ ] Animation settings are configurable.
- [ ] Global design defaults are available.
- [ ] Individual design overrides work correctly.
- [ ] Design presets can be applied.
- [ ] Cards work responsively.
- [ ] Cards can be reused across website pages.
- [ ] Preview functionality works.
- [ ] Accessibility and security requirements are implemented.

# 20. Related Documentation

| Document | Location |
|---|---|
| Master Documentation | docs/README.md |
| Project Details | docs/01_Business/Project-Details.md |
| Project Requirements | docs/02_Requirements/Project-Requirements.md |
| Business Services | docs/01_Business/Services.md |
| System Architecture | docs/03_Architecture/ |
| Design Guidelines | docs/04_Design/ |
| Development Prompts | docs/05_Prompts/ |
| Module Documentation | docs/12_Modules/ |

---

**Project:** Vedic Insight  
**Project Owner:** TappIndia  
**Document:** Service-Catalog-and-Configurable-Cards.md  
**Version:** 1.0  
**Status:** Approved Requirements