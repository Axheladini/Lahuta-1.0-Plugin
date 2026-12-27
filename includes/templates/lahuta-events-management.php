
<?php

use LahutaRestAPI\Admin\LahutaPluginSettings;

defined( 'ABSPATH' ) || exit;
?>
<div class="lahuta-gallery">
    <div class="lahuta-gallery__menu">
        <div
        class="nav nav-pills flex-column"
        id="lahuta-event-tabs"
        role="tablist"
        aria-orientation="vertical"
        >
          

            <button
                class="nav-link active"
                id="lahuta-manage-events-tab"
                data-bs-toggle="pill"
                data-bs-target="#events-management"
                type="button"
                role="tab"
                aria-controls="events-management"
                aria-selected="true"
            >
            <?php esc_html_e( 'Manage Events', 'lahuta-rest-api' ); ?>
            </button>

            <button
                class="nav-link"
                id="events-settings-tab"
                data-bs-toggle="pill"
                data-bs-target="#events-settings"
                type="button"
                role="tab"
                aria-controls="events-settings"
                aria-selected="false"
            >
            <?php esc_html_e( 'Event Settings', 'lahuta-rest-api' ); ?>
            </button>
        </div>
    </div>

    <div class="lahuta-gallery__content tab-content">
        <div
            class="tab-pane fade show active lahuta-gallery__pane"
            id="events-management"
            role="tabpanel"
            aria-labelledby="lahuta-manage-events-tab"
            tabindex="0"
            >
            <h4 class="lahuta-h4"><?php esc_html_e( 'Events Management', 'lahuta-rest-api' ); ?></h4>
            <?php include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-events-add-new.php'; ?>
        </div>

        <div
            class="tab-pane fade lahuta-gallery__pane"
            id="events-settings"
            role="tabpanel"
            aria-labelledby="events-settings-tab"
            tabindex="0"
            >
            <div class="lahuta-plugin-settings container-fluid">
                <form id="lahuta-event-settings-form">
                    <input type="hidden" name="settings_section" value="<?php echo esc_attr( LahutaPluginSettings::EVENT_SECTION ); ?>">
                    <div class="row">
                        <div class="col-12">
                            <?php
                             $settings = new LahutaPluginSettings();
                             $settings->render_settings_section( LahutaPluginSettings::EVENT_SECTION );
                            ?>
                        </div>
                    </div>
                    <div class="row align-items-center mt-3">
                        <div class="col-auto">
                            <button type="submit" class="btn btn-success"><?php esc_html_e( 'Save Settings', 'lahuta-rest-api' ); ?></button>
                        </div>
                        <div class="col">
                            <div id="lahuta-event-settings-message" class="alert d-none mb-0" role="status" aria-live="polite"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
