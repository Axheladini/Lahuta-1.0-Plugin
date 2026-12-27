<?php

use LahutaRestAPI\Admin\LahutaPluginSettings;

defined( 'ABSPATH' ) || exit;
?>
<div class="lahuta-plugin-settings container-fluid">
    <form id="lahuta-about-settings-form">
        <input type="hidden" name="settings_section" value="<?php echo esc_attr( LahutaPluginSettings::ABOUT_SECTION ); ?>">
        <div class="row">
            <div class="col-12">
                <?php
                $settings = new LahutaPluginSettings();
                $settings->render_settings_section( LahutaPluginSettings::ABOUT_FEATURES_SECTION );
                $settings->render_settings_section( LahutaPluginSettings::ABOUT_LABELS_SECTION );
                $settings->render_settings_section( LahutaPluginSettings::ABOUT_CONTENT_SECTION );
                ?>
            </div>
        </div>
        <div class="row align-items-center mt-3">
            <div class="col-auto">
                <button type="submit" class="btn btn-success">
                    <?php esc_html_e( 'Save About Settings', 'lahuta-rest-api' ); ?>
                </button>
            </div>
            <div class="col">
                <div id="lahuta-about-settings-message" class="alert d-none mb-0" role="status" aria-live="polite"></div>
            </div>
        </div>
    </form>
</div>
