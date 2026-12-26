# Contact module

## Admin settings

The Contact tab is rendered by `includes/templates/lahuta-contact-page.php`. It shows the Contact Page section before the existing email and social-profile fields. The section is defined in `includes/Admin/class-plugin-settings.php` and uses the existing field renderer, including the same switch controls and text-field styling used elsewhere in the admin.

The address is stored as separate values for street and house number, address line 2, postal code, city/locality, region/state/province, and country. This supports German addresses and the common address components used internationally. Country is free text so it is not restricted to a fixed country list.

The settings provide switches for showing the address, additional rich-text content, the contact-page image, and the contact form. Address, rich-text content, and image display default to off; the contact form defaults to on to preserve the existing behavior. Turning a display switch off does not erase its saved content.

The rich-text editor is intended for opening hours, external links, and other artist contact-page information. Its HTML is sanitized with `wp_kses_post()`. Address fields are sanitized as text and checked against server-side length limits.

The contact-page image uses a separate show/hide switch and an image upload field in the Contact Page section. Selecting a supported image previews it in the form before saving; a saved image is previewed when the settings are reopened. The preview is local to the browser and does not upload the file until the settings form is submitted. Replacing an image uploads a new WordPress attachment and stores its attachment ID in the `lahuta_plugin_settings` option; leaving the upload field empty preserves the existing image. Disabling display preserves the image so it can be shown again later.

Image uploads require the existing authenticated settings AJAX request, valid nonce, and `manage_options` capability. The server verifies the uploaded file, checks its actual image type, permits JPEG, PNG, GIF, and WebP only, enforces the WordPress upload-size limit and a 64-megapixel dimension limit, and saves the file through WordPress's media upload API. The browser's `accept` attribute and preview MIME check are usability aids, not substitutes for server-side validation.

Settings are stored in the `lahuta_plugin_settings` option. The existing authenticated settings AJAX request saves both Contact Page and Contact sections together and continues to require a valid nonce and the `manage_options` capability. The JavaScript syncs TinyMCE into its textarea before form serialization and includes unchecked switches as false values.

## Public REST API

`includes/REST/class-contact-api.php` registers both methods at `/wp-json/wp/v2/lahuta-contact`:

* `GET` returns the public contact email, enabled social profiles, and contact-page display settings. Address values are returned only when the address switch is enabled; rich-text content is returned only when its switch is enabled. `contact_page_image` is a fully qualified URL to the original uploaded image (falling back to WordPress's full attachment URL) only when the image switch is enabled and its attachment is still a valid image; otherwise it is an empty string. The frontend should check both `contact_page_image_enabled` and the URL before rendering the image. The `contact_form_enabled` boolean tells the frontend whether to render the form.
* `POST` accepts `name`, `email`, and `message` and sends the contact email. If the contact-form switch is off, the endpoint rejects submissions as well as telling the frontend to hide the form.

The public GET response has this shape:

```json
{
  "email": "artist@example.com",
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

The plugin exposes this data through REST for the public frontend to render; it does not add a theme-specific public page template. The frontend should render address, rich-text, and image values only when their corresponding `*_enabled` flags are true. The contact-page image field is a URL string, not an image object or attachment ID.

The settings class (`LahutaPluginSettings`) owns field definitions, upload validation, sanitization, and public settings access. The Contact API class owns the public GET response and contact-form POST behavior. The Contact tab template renders the fields, and `admin/src/js/lahuta-plugin-settings.js` handles the authenticated multipart save flow, local image preview, and rich-text synchronization.

## Frontend dynamic variables

The Plugin Settings tab includes a **Frontend Styling** section with seven HTML color-picker fields: primary, secondary, accent, background, surface, text, and heading. Values are restricted to valid hexadecimal colors by `sanitize_hex_color()`. Defaults are defined in `LahutaPluginSettings` and mirrored in the active Vue theme at `src/styles/variables.scss`: `#2563eb`, `#1f2937`, `#e8793e`, `#ffffff`, `#f3f4f6`, `#202124`, and `#111827`, in the same order.

When colors change, the settings handler writes Sass variables (`$color-primary`, `$color-secondary`, `$color-accent`, `$color-background`, `$color-surface`, `$color-text`, and `$color-heading`) and corresponding `--lahuta-*` CSS custom properties into `src/styles/variables.scss` under the active theme returned by `get_stylesheet_directory()`. The theme's `src/styles/main.scss` imports that file, so Vite compiles the values into the root `build-assets` CSS.

The active theme must include `src/styles/`, `src/styles/main.scss`, `package.json`, and `vite.config.js`. If the styles directory is missing, the admin save returns instructions to install or upload the complete Vue frontend theme and consult its frontend installation instructions. PHP also verifies that the Sass entry imports `variables.scss` and that the target paths remain inside the active theme.

After writing changed values, the handler runs the fixed command `npm run build` with the active theme as the working directory through `proc_open()`. It does not interpolate submitted values into the command. A successful exit must also produce the theme-root `index.html` and CSS in `build-assets/`. PHP must have `proc_open` enabled, Node.js/npm on its environment `PATH`, and write permission for the theme styles. Build output is recorded in the PHP error log on failure; the AJAX response reports the failure instead of claiming success, and the previous variables file is restored when possible. If colors and build output are already current, the build is skipped.

## Gallery REST API

The public gallery endpoint in `includes/REST/class-lauhta-galleries-with-images.php` includes only the plugin's intended gallery and image metadata in each `custom_fields` object: gallery category/date and image gallery/date/main-image values. It does not expose arbitrary post metadata.