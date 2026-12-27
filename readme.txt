Plugin file structure an logic
==============================

Main files and directories
--------------------------

* lahuta-rest-api.php - Plugin entry point. Defines plugin constants, loads the PHP classes, registers activation and deactivation hooks, and starts the plugin after WordPress loads.
* includes/class-plugin.php - Creates and registers the plugin's admin screens, post types, taxonomy, and REST endpoint.
* includes/class-activator.php and includes/class-deactivator.php - Handle plugin activation and deactivation tasks.
* includes/Admin/ - Admin menus, settings, gallery management, category management and events. Usually through this files 
*                   we keep the backend of the code for saving menus, settings and all involved post types and post taxonomies.
                    In a nutshell we have the backend for the jQuery saving, editing or deleting settings, CPT and CPM from backend. 
                    Important to mention the "class-admin.php" keeps the first tabbed Admin interface. 
* includes/PostTypes/ - Gallery, gallery image, artist event post types, and the gallery category taxonomy.
* includes/REST/ - REST API routes and response formatting. The galleries endpoint returns published galleries for a category together with their images and custom fields.
* includes/Repositories/ and includes/Services/ - Data access and gallery-related service logic.
* includes/templates/ - PHP templates used by the admin interface.
* admin/src/ - Source JavaScript and Sass for the admin interface; compiled assets are in dist/.
* languages/ - Translation files.
* uninstall.php - Cleanup performed when the plugin is uninstalled.

Startup and request flow
------------------------

WordPress loads lahuta-rest-api.php, which includes the plugin classes and registers the lifecycle hooks. On plugins_loaded, LahutaRestAPI\Plugin initializes the admin components, post types, taxonomy, and REST endpoint. The REST class registers a readable route at /wp-json/wp/v2/lahuta-galleries. It requires a positive category_id_custom parameter, finds published galleries assigned to that category, gathers their published image posts, and returns each gallery with its image data, main image, and visible custom fields.

Event management
================

Creating and editing events
---------------------------

Open Lahuta SPA > Events > Manage Events in the WordPress admin. The table shows each event's thumbnail, title, start date, and status. Search above the table by title or status. The results are displayed five at a time, and changing the search starts at the first page.

* To create an event, enter a title, write the description in the WordPress visual editor, and select or upload a thumbnail through the Media Library. Fill in the category, start date, start time, end date, end time, and status, then select Add event. The start date defaults to today in the WordPress site's time zone. The date and time controls use the browser's native pickers.
* To edit an event, choose Edit on its row. The same form loads the current event details and thumbnail. Choose Update event when you're done, or Cancel edit to return to a blank form. Editing a draft or private event preserves its WordPress publication status.
* To delete an event, choose Delete and confirm the warning. The event goes to the WordPress Trash when Trash is enabled.
* Available event statuses are Upcoming, Ongoing, Completed, Cancelled, and Postponed. This status describes the event and is separate from the WordPress post's publication status. The form checks that the end is on or after the start and shows validation messages beside the relevant fields.

Event categories and settings
-----------------------------

The Event category list follows the Artist type selected under Lahuta SPA > Plugin Settings. An older event can retain its saved category after the artist type changes.

* Other defaults to Other.
* Musician uses Concert, Live Performance, Tour Date, Festival, Album Release, Listening Session, Music Workshop, Meet & Greet, DJ Set, and Jam Session.
* Painter uses Exhibition, Art Opening / Vernissage, Gallery Presentation, Art Fair, Open Studio, Workshop, Artist Talk, Live Painting, and Art Residency.
* Photographer uses Photography Exhibition, Film Screening, Film Premiere, Photography Workshop, Photo Walk, Portfolio Presentation, and Documentary Screening.
* Designer uses Fashion Show, Design Exhibition, Product Launch, Collection Presentation, Design Workshop, Creative Conference, Trade Fair, and Portfolio Presentation.
* Actor uses Theatre Performance, Film Screening, Premiere, Dance Performance, Comedy Show, Public Reading, Festival, and Live Show.
* Writer uses Book Reading, Book Launch, Book Signing, Literary Festival, Poetry Reading, Writing Workshop, and Author Talk.

In Lahuta SPA > Events > Event Settings, use the same switches as on the Plugin Settings screen to choose which extra fields appear in the event form. Select Save Settings to apply the changes. Enabled fields are required when creating or updating an event. A Booking required switch that's off is a valid No. Switching a field off hides it from the form and keeps previously saved values. Saving the Event Settings and Plugin Settings sections preserves the values saved in the other section.

* Optional fields include Venue, Address, City, Country, Google Maps, Ticket URL, Ticket price, Booking required, Organizer, External event, Registration deadline, Event gallery, Video, Contact email, and Contact phone.
* Advanced fields include Participating artists, Lineup, Duration, Medium / technique, Collection name, Book title, Film title, Age restriction, Language, Capacity, and Online event.
* When Event gallery is enabled, select an existing published Lahuta gallery. The event stores the gallery's WordPress post ID. Publish the gallery from the Gallery tab first if it isn't listed.
* URLs must use HTTP or HTTPS. Ticket price accepts nonnegative amounts with up to two decimal places. Capacity accepts whole numbers of zero or more. Dates must be valid calendar dates, and times use 24-hour HH:MM.

Social media and contact links
==============================

Open Lahuta SPA > Plugin Settings to manage Gallery and Social Media settings together with the single Save Settings button. Instagram, Facebook, YouTube, and Behance are always available on the Contact form and are required. The Social Media section has enable/disable switches for optional platforms: TikTok, Spotify, SoundCloud, Bandcamp, X, LinkedIn, Pinterest, Dribbble, Flickr, 500px, and Goodreads.

Open Lahuta SPA > Contact to manage the contact-page features, contact details, and social profiles. Enable phone-number display in Contact Page Features, then enter the number in Contact Page Content. Phone numbers must contain 7 to 15 digits and may use a leading plus sign, spaces, hyphens, parentheses, or periods.

The Social Media section contains the profile links. The four required platforms must have a valid profile URL. Optional platforms appear only when enabled in Plugin Settings, and their previously saved links are retained if they are disabled later. Non-empty values must be HTTP or HTTPS URLs on the matching platform's domain; invalid submissions are rejected with an error.

Contact links and social-media switches are saved in the `lahuta_plugin_settings` WordPress option. Saving uses the authenticated WordPress AJAX endpoint, POST requests, a nonce, and the `manage_options` capability. Submitted values are unslashed, type-checked, validated and sanitized before being stored through the WordPress Options API; rendered form values are escaped. No direct SQL is used.

About page
==========

Open Lahuta SPA > About to enable or disable the biography, artist image, PDF resume, artist statement, and latest events. The page also lets you customize the biography, statement, and event headings. Add rich text, select an image, or upload a PDF in the content section; leaving an upload empty keeps the existing file.

The public About endpoint is `GET /wp-json/wp/v2/lahuta-about`. It includes enabled content and localized default section headings. When the latest-events feature is enabled, the response includes up to three published events ordered by event date, with each event's name, main image URL, and `sug` slug. All Lahuta event-status values are eligible; unpublished WordPress posts are not exposed.

Home page
=========

Open Lahuta SPA > Home to choose which Home page features are enabled and configure its heading, short introduction, occupation, image description, and main media source. The image source reuses the artist image set on the About tab. The gallery source lets you choose a published Lahuta gallery; if none are published, add and publish a gallery first. The Home tab also has independent switches for the About teaser, latest two galleries, latest four events, and the Contact call to action.

The public Home endpoint is `GET /wp-json/wp/v2/lahuta-home`. It returns feature flags and enabled content, a selected gallery or artist image, up to two latest published galleries, and up to four published events ordered by event date. Selected and latest gallery data includes the name, publication date and local publication time (`H:i`), status, excerpt, permalink, and main image. Event data includes the event name, date, times, status, featured image URL, and permalink. Only public, published content is exposed. The frontend should check each feature's `*_enabled` flag before rendering it.

Implementation and public API
-----------------------------

* includes/PostTypes/class-artist-events.php registers the lahuta_events post type and its REST meta. Essential keys are lahuta_event_category, event_date, lahuta_event_starting_time, ende_date, lahuta_event_endning_time, and lahuta_event_status. The editor reads earlier start_time and end_time values when the new keys are missing, and updates both sets of time keys when saving. The WordPress REST route for the post type is /wp-json/wp/v2/events. Fields exposed through REST can be read with published events, including any public contact details entered there.
* includes/Admin/class-add-new-event.php handles the authenticated list, read, save, and delete AJAX actions. The event and settings templates render the form and switches, and admin/src/js/lahuta-evnets.js supplies the search, pagination, editor updates, media picker, and AJAX requests.
* Event requests use POST, a WordPress nonce, admin permissions, and permission to edit or delete the selected post. Creation also requires permission to create and publish events. The server validates choices and data types and checks that the thumbnail is an accessible image in the Media Library. Event descriptions and gallery descriptions use WordPress's allowed HTML.

Gallery and image editing
-------------------------

The Add Gallery form uses the WordPress visual editor for the gallery description. Formatting is stored in the gallery's content, and up to 500 characters of visible text are kept as the plain excerpt. If an older gallery has only an excerpt, that text is loaded into the editor. Standard inputs on the gallery and event forms have a 3 px top margin and a 20 px bottom margin. Event validation displays field messages without adding icons inside the inputs.

Gallery saves check the selected category, image ownership, permissions on each post, and the final main image selection before saving. A gallery may contain up to 50 images. JPEG, PNG, GIF, and WebP files must be actual image uploads and fit both the site's upload limit and the 64 megapixel limit. File uploads are prepared before existing gallery posts are changed. Replacing an image leaves the previous attachment in the Media Library. Removing an image during a gallery edit moves its image post to the Trash and keeps the attachment available in the Media Library.

Only published galleries and images without a password are returned by the public galleries endpoint.
