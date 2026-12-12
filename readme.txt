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
