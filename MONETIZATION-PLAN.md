# Lahuta Freemium and Premium Plan

## Recommendation

Start with a freemium model. The free plugin should let a creative publish a useful portfolio and contact information on its own. Paid features should add workflow improvements, integrations, and customization rather than removing essential functionality.

## Suggested feature split

| Module | Keep in the free plugin | Potential premium additions |
| --- | --- | --- |
| Gallery | Create galleries, upload and manage images, organize categories, and use the existing public gallery REST endpoint. See [class-add-new-gallery.php](includes/Admin/class-add-new-gallery.php). | Bulk editing and reordering, advanced layouts and filters, image optimization or watermarking, and import tools. |
| Events | Basic event creation and publishing. Keep existing event fields available to users. See [class-artist-events.php](includes/PostTypes/class-artist-events.php). | Recurring events, calendar sync/export, reminders, and RSVP or ticketing integrations. |
| Contact and social | Basic contact form, social links, address, contact-page content and image, and the public contact endpoint. See [TECHNICAL.md](TECHNICAL.md). | Submission history, spam protection, autoresponders, CRM/email integrations, and analytics. |
| Frontend styling | The seven basic frontend colors, so the frontend remains usable. See [class-plugin-settings.php](includes/Admin/class-plugin-settings.php). | Additional design presets, typography, layout controls, and per-page branding. |
| Shop | Do not tier it yet; the current Shop tab is a placeholder in [class-admin.php](includes/Admin/class-admin.php). | Consider a WooCommerce integration after it is implemented and user demand is validated. |

Keep existing REST access and core content-management features free. Avoid removing features existing users already rely on if plans change later.

## Rollout approach

1. **Validate demand.** Interview artists and creative businesses using the plugin. Find out which workflow creates enough value that they would pay to improve it.
2. **Pilot one premium feature set.** Start with one validated area, such as advanced gallery workflows or event/calendar integrations, instead of building a large Pro package immediately.
3. **Keep the free plugin independently useful.** Make Pro additive, ideally as a separate add-on.
4. **Centralize entitlements.** Implement one feature-entitlement service rather than scattering license checks throughout the plugin. Enforce premium actions on the server, not only by hiding admin controls.
5. **Preserve content and rendering.** Expiring or deactivating Pro should not delete data or break already-published galleries, events, or contact pages.
6. **Run a small beta and test pricing.** Validate willingness to pay before setting annual, single-site, or agency pricing.
7. **Review distribution requirements.** Check WordPress.org plugin directory rules and applicable licensing requirements when packaging the free and premium versions.

## Product principle

Freemium is the better starting point than a fully paid plugin: it reduces adoption friction while leaving room to charge for higher-value workflows and integrations. Do not paywall basic REST access or the core ability to publish a portfolio and contact information.
