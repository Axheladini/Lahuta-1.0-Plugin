# About module

## Admin settings

The About tab is rendered by `includes/templates/lahuta-about-template.php`. It presents three ordered sections: feature switches, editable section headings, and content fields. The settings are added to the `lahuta_plugin_settings` option and use the existing authenticated settings AJAX request, nonce, `manage_options` capability check, field sanitization, and error responses. Turning a feature off preserves its content.

The biography and artist statement use the WordPress rich-text editor and are sanitized with `wp_kses_post()`. Heading fields are translatable by default, can be customized, and fall back to the localized defaults when empty. The artist image accepts JPEG, PNG, GIF, or WebP only and is checked as a real image upload with the WordPress size limit and 64-megapixel limit. The resume uploader accepts PDF only, checks the upload MIME, extension, PDF signature, and upload-size limit, and stores a validated attachment ID. Leaving either upload empty preserves its saved attachment.

`admin/src/js/lahuta-plugin-settings.js` handles About, Contact, Home, and Plugin Settings form saves, synchronizes TinyMCE before submission, includes unchecked switches, and previews image selections.

## Public REST API

`includes/REST/class-about-api.php` registers `GET /wp-json/wp/v2/lahuta-about`. It returns feature-enabled flags and only returns biography, image URL, resume URL, or artist statement content when the corresponding feature is enabled. Section headings are returned even when a saved heading is empty, using the localized defaults `About us`, `Artist statement`, and `Last 3 exhibitions`.

When `last_events_enabled` is true, `last_events` contains up to three events ordered by event date descending. The response includes each event's `name`, `main_image` URL, and `sug` slug for frontend linking. It includes all event statuses stored in `lahuta_event_status`; only WordPress-published event posts are exposed by this public endpoint, so drafts, private posts, and trashed posts are not disclosed.

## Multilingual REST support (implementation guide)

The About endpoint currently does not read a `lang` parameter. A request such as `/wp-json/wp/v2/lahuta-about?lang=de` reaches the route, but the callback reads the same `lahuta_plugin_settings` option and does not explicitly select German. The route should not depend on a translation plugin silently interpreting a custom endpoint's query parameters.

### Shared endpoint contract

Use an optional, lowercase language code such as `de` or `en` on every Lahuta REST endpoint. When it is omitted, use the active language from the configured translation provider, or WordPress's site locale when no provider is active. Validate a supplied code against the provider's active-language list before switching; return a translated `WP_Error` with HTTP 400 for an unsupported code instead of silently returning another language. Keep the response shape stable across languages. If useful to clients, return the normalized code as a `language` response property.

Register `lang` as a REST argument and resolve it through a shared language-provider/helper, not by embedding WPML checks in every API class. The helper should expose the active codes, the current/default code, and a scoped way to run a callback in the requested language. It should clearly report whether `lang` is unsupported or no translation provider can serve it.

For each route, declare the same optional parameter and validate it through that provider:

```php
'args' => array(
    'lang' => array(
        'type'              => 'string',
        'required'          => false,
        'sanitize_callback' => 'sanitize_key',
        'validate_callback' => static function ( $value ) use ( $language_provider ): bool {
            return is_string( $value ) && $language_provider->supports( $value );
        },
    ),
),
```

In the callback, resolve the request's language, return the provider's `WP_Error` if resolution fails, and build the whole response inside its language scope. This ensures option reads and the event query use the same language.

### When WPML is active

1. Confirm the WPML language hooks are available, then validate `lang` against WPML's active languages. Use `wpml_current_language` to read the active code when the request omits `lang`.
2. Run option reads and language-sensitive queries inside a WPML language scope. WPML documents `wpml_switch_language` as a scoped action; always close the scope in `finally`:

   ```php
   do_action( 'wpml_switch_language', $language_code );
   try {
       // Read translated options and run language-sensitive queries here.
   } finally {
       do_action( 'wpml_switch_language', null );
   }
   ```

   Each language switch must be paired with `null` to close that scope. Do not restore by passing the previous language code: current WPML versions treat that as opening another nested scope.
3. Tell WPML which saved About strings to translate. Because the settings live inside the serialized `lahuta_plugin_settings` option, add a root-level `wpml-config.xml` with `<admin-texts>` entries for the biography, its heading, the artist statement, its heading, and the events heading:

   ```xml
   <wpml-config>
     <admin-texts>
       <key name="lahuta_plugin_settings">
         <key name="lahuta-about-biography" />
         <key name="lahuta-about-biography-title" />
         <key name="lahuta-about-statement" />
         <key name="lahuta-about-statement-title" />
         <key name="lahuta-about-events-title" />
       </key>
     </admin-texts>
   </wpml-config>
   ```

   Keep feature switches shared across languages unless the product explicitly requires per-language enablement. Decide separately whether images and the PDF are shared or translated attachments.
4. Alternatively, register and retrieve user-entered strings through WPML String Translation (`wpml_register_single_string` when settings are saved and `wpml_translate_single_string` when returned). Do this consistently for rich text and custom headings; PHP `__()` translations cover plugin-owned labels/defaults only and do not translate arbitrary option values by themselves.
5. Set `suppress_filters` to `false` on the `get_posts()` event query so WPML can apply its language filtering. Continue querying only published WordPress posts to avoid exposing drafts or private events.

WPML's documented language hooks are [`wpml_current_language`](https://wpml.org/wpml-hook/wpml_current_language/), [`wpml_switch_language`](https://wpml.org/wpml-hook/wpml_switch_language/), [`wpml_register_single_string`](https://wpml.org/wpml-hook/wpml_register_single_string/), and [`wpml_translate_single_string`](https://wpml.org/wpml-hook/wpml_translate_single_string/). Its [`wpml-config.xml` guide](https://wpml.org/documentation/support/language-configuration-files/translate-strings-in-wp-options-table/) describes translating values saved in `wp_options`.

### When WPML is not active

Do not call WPML hooks unconditionally. If the site has no multilingual provider, use the current WordPress locale when `lang` is omitted. If Lahuta chooses to honor explicit language codes without a provider, maintain an explicit, validated mapping such as `de` to `de_DE` and use `switch_to_locale()` / `restore_previous_locale()` in a `try` / `finally` scope for plugin-owned gettext strings. This only changes WordPress's text locale; it does not translate the artist's saved biography, statement, or headings.

For translated user content without a provider, store each translatable value per language (for example, a language-keyed option structure) and read the matching entry through the same helper. Define a deliberate fallback, such as requested language → configured default language → empty content. Never infer locale codes from arbitrary request input, and return 400 for language codes outside the configured set.

### Other multilingual plugins

Keep the REST route and response format plugin-agnostic. Add a provider adapter for each supported translation plugin that can supply active language codes, resolve the current/default language, select translated option values, and scope language-sensitive queries. Detect each plugin through its documented API and avoid switching global language state in the route itself. If no adapter is available, use the no-provider behavior above. This makes adding Polylang or another provider an adapter change rather than a rewrite of the endpoint.

### Verification checklist

Test `/lahuta-about` with no `lang`, with `lang=de`, with another active language, and with an invalid code. Verify that biography, headings, and statement match the selected language; that event results are translated/filtered as configured; that the response keeps the same keys; that disabling a feature still hides its content; and that the active language is restored after the request's scoped work.

# Home module

The Home tab is the first admin tab and is rendered by `includes/templates/lahuta-home-template.php`. It has feature switches and a main-media source selector, followed by fields for the heading, short introduction, occupation, Home page image, image description, and gallery selection. Home settings, including the Home image attachment ID, are stored in `lahuta_plugin_settings`; the frontend Home page is built from the public REST endpoint rather than WordPress page metadata. Any image saved by the previous page-meta implementation is migrated once into the settings option, and its legacy metadata is removed. Home values are saved through the authenticated settings AJAX handler with its nonce and `manage_options` check. Image uploads use the existing file validation. Text fields are sanitized and length-limited; rich text is sanitized with `wp_kses_post()`. The gallery selector includes published Lahuta galleries only and rejects IDs that do not resolve to a published gallery.

When the Home media source is **Home page image**, the endpoint uses the Home image attachment ID saved in `lahuta_plugin_settings` and the Home-specific image description. Until a Home image is uploaded, the existing About image remains a backward-compatible fallback. When the source is **Gallery**, it returns the selected published gallery and its published main image. The gallery selector displays its usage hint beneath the control and, if there are no published galleries, explains that one must be added and published first.

`includes/REST/class-home-api.php` registers the public `GET /wp-json/wp/v2/lahuta-home` endpoint. It returns Home feature flags and only returns enabled text content. The optional About teaser uses the saved About biography, returns a plain-text excerpt and provides the About REST endpoint for clients that need the full content. Latest galleries are limited to two published posts; latest events are limited to four published event posts ordered by event date descending. Event results include validated dates and times, status and status label, featured image URL, and permalink. Selected and latest gallery results include their name, publication date and local publication time (`H:i`), status, excerpt, permalink, and main image details. Drafts, private posts, password-protected galleries, and unpublished gallery images are not exposed.

The response shape is:

```json
{
  "occupation_enabled": false,
  "occupation": "",
  "introduction_enabled": false,
  "heading": "",
  "introduction": "",
  "main_media_source": "image",
  "main_image": null,
  "image_description": "",
  "selected_gallery_id": 0,
  "selected_gallery": null,
  "about_section_enabled": false,
  "about_section": null,
  "last_galleries_enabled": false,
  "last_galleries": [],
  "last_events_enabled": false,
  "last_events": [],
  "contact_cta_enabled": false
}
```

The frontend should check each feature flag before rendering its content. `main_image` is an object with the attachment ID, URL, and description when an About image is configured and selected; otherwise it is `null`. `selected_gallery` is `null` unless Gallery is selected and a valid published gallery is saved. `last_galleries` and `last_events` are empty arrays when their features are disabled.

# Contact module

## Admin settings

The Contact tab is rendered by `includes/templates/lahuta-contact-page.php` as three ordered sections: Contact Page Features, Contact Page Content, and Social Media. The sections are defined in `includes/Admin/class-plugin-settings.php` and use the existing field renderer, including the same switch controls and text-field styling used elsewhere in the admin.

The address is stored as separate values for street and house number, address line 2, postal code, city/locality, region/state/province, and country. This supports German addresses and the common address components used internationally. Country is free text so it is not restricted to a fixed country list.

The first section provides switches for showing the address, additional rich-text content, the contact-page image, the contact form, and the phone number. Address, rich-text content, image, and phone display default to off; the contact form defaults to on to preserve existing behavior. Turning a display switch off does not erase its saved content.

The Contact Page Content section contains the address fields, phone number, rich-text editor, and image uploader. The phone number is optional; when non-empty, it must contain 7 to 15 digits and may use a leading `+`, spaces, hyphens, parentheses, or periods. The input is sanitized and validated server-side; invalid values receive an AJAX error rather than being saved. The rich-text editor is intended for opening hours, external links, and other artist contact-page information. Its HTML is sanitized with `wp_kses_post()`. Address fields are sanitized as text and checked against server-side length limits.

The contact-page image uses a separate show/hide switch and an image upload field in the Contact Page section. Selecting a supported image previews it in the form before saving; a saved image is previewed when the settings are reopened. The preview is local to the browser and does not upload the file until the settings form is submitted. Replacing an image uploads a new WordPress attachment and stores its attachment ID in the `lahuta_plugin_settings` option; leaving the upload field empty preserves the existing image. Disabling display preserves the image so it can be shown again later.

Image uploads require the existing authenticated settings AJAX request, valid nonce, and `manage_options` capability. The server verifies the uploaded file, checks its actual image type, permits JPEG, PNG, GIF, and WebP only, enforces the WordPress upload-size limit and a 64-megapixel dimension limit, and saves the file through WordPress's media upload API. The browser's `accept` attribute and preview MIME check are usability aids, not substitutes for server-side validation.

Settings are stored in the `lahuta_plugin_settings` option. The existing authenticated settings AJAX request saves Contact Page Features, Contact Page Content, and Social Media together and continues to require a valid nonce and the `manage_options` capability. The JavaScript syncs TinyMCE into its textarea before form serialization and includes unchecked switches as false values.

## Public REST API

`includes/REST/class-contact-api.php` registers both methods at `/wp-json/wp/v2/lahuta-contact`:

* `GET` returns the public contact email, enabled social profiles, phone, and contact-page display settings. Address values are returned only when the address switch is enabled; rich-text content is returned only when its switch is enabled. `phone_number` is returned only when `phone_enabled` is true and the saved number passes validation; otherwise it is an empty string. `contact_page_image` is a fully qualified URL to the original uploaded image (falling back to WordPress's full attachment URL) only when the image switch is enabled and its attachment is still a valid image; otherwise it is an empty string. The frontend should check each `*_enabled` flag and its corresponding value before rendering. The `contact_form_enabled` boolean tells the frontend whether to render the form.
* `POST` accepts `name`, `email`, and `message` and sends the contact email. If the contact-form switch is off, the endpoint rejects submissions as well as telling the frontend to hide the form.

The public GET response has this shape:

```json
{
  "email": "artist@example.com",
  "phone_enabled": true,
  "phone_number": "+49 30 123456",
  "social_profiles": {
    "instagram": {
      "label": "Instagram",
      "url": "https://instagram.com/artist"
    }
  },
  "address_enabled": true,
  "address": {
    "street": "Street and house number",
    "address_line_2": "",
    "postal_code": "10115",
    "locality": "Berlin",
    "region": "",
    "country": "Germany"
  },
  "additional_content_enabled": true,
  "additional_content": "<p>Opening hours and other contact information.</p>",
  "contact_page_image_enabled": true,
  "contact_page_image": "https://example.com/wp-content/uploads/contact-page.jpg",
  "contact_form_enabled": true
}
```

The plugin exposes this data through REST for the public frontend to render; it does not add a theme-specific public page template. The frontend should render address, rich-text, phone, and image values only when their corresponding `*_enabled` flags are true. The contact-page image field is a URL string, not an image object or attachment ID.

The settings class (`LahutaPluginSettings`) owns field definitions, upload validation, sanitization, and public settings access. The Contact API class owns the public GET response and contact-form POST behavior. The Contact tab template renders the fields, and `admin/src/js/lahuta-plugin-settings.js` handles the authenticated multipart save flow, local image preview, and rich-text synchronization.

## Frontend dynamic variables

The Plugin Settings tab includes a **Frontend Styling** section with seven HTML color-picker fields: primary, secondary, accent, background, surface, text, and heading. Values are restricted to valid hexadecimal colors by `sanitize_hex_color()`. Defaults are defined in `LahutaPluginSettings` and mirrored in the active Vue theme at `src/styles/variables.scss`: `#2563eb`, `#1f2937`, `#e8793e`, `#ffffff`, `#f3f4f6`, `#202124`, and `#111827`, in the same order.

When colors change, the settings handler writes Sass variables (`$color-primary`, `$color-secondary`, `$color-accent`, `$color-background`, `$color-surface`, `$color-text`, and `$color-heading`) and corresponding `--lahuta-*` CSS custom properties into `src/styles/variables.scss` under the active theme returned by `get_stylesheet_directory()`. The theme's `src/styles/main.scss` imports that file, so Vite compiles the values into the root `build-assets` CSS.

The active theme must include `src/styles/`, `src/styles/main.scss`, `package.json`, and `vite.config.js`. If the styles directory is missing, the admin save returns instructions to install or upload the complete Vue frontend theme and consult its frontend installation instructions. PHP also verifies that the Sass entry imports `variables.scss` and that the target paths remain inside the active theme.

After writing changed values, the handler runs the fixed command `npm run build` with the active theme as the working directory through `proc_open()`. It does not interpolate submitted values into the command. A successful exit must also produce the theme-root `index.html` and CSS in `build-assets/`. PHP must have `proc_open` enabled, Node.js/npm on its environment `PATH`, and write permission for the theme styles. Build output is recorded in the PHP error log on failure; the AJAX response reports the failure instead of claiming success, and the previous variables file is restored when possible. If colors and build output are already current, the build is skipped.

## Gallery REST API

The public gallery endpoint in `includes/REST/class-lauhta-galleries-with-images.php` includes only the plugin's intended gallery and image metadata in each `custom_fields` object: gallery category/date and image gallery/date/main-image values. It does not expose arbitrary post metadata.

# Admin interface

The Lahuta admin pages use the existing green and cream palette, with clearer page and section headings, Bootstrap Icons, bordered settings cards, row dividers, and green switches without a checkmark. The main active tab has a slightly darker green background; Gallery and Events sub-tabs stay horizontal with a green underline. Settings save actions and Gallery/Event form actions are positioned at the top of their forms. These changes are limited to the plugin admin UI; settings storage, form IDs, and save handlers remain unchanged. Admin styles are authored in `admin/src/scss/admin.scss` and compiled to `dist/css/style.css`, which the plugin enqueues.