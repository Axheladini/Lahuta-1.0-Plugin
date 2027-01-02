<?php

use LahutaRestAPI\Admin\LahutaPluginSettings;

defined( 'ABSPATH' ) || exit;
?>
<div class="lahuta-plugin-settings container-fluid">
    <form id="lahuta-about-settings-form">
        <input type="hidden" name="settings_section" value="<?php echo esc_attr( LahutaPluginSettings::ABOUT_SECTION ); ?>">
        <header class="lahuta-page-header">
            <div>
                <h2><?php esc_html_e( 'About', 'lahuta-rest-api' ); ?></h2>
                <p><?php esc_html_e( 'Manage your artist profile and About page content.', 'lahuta-rest-api' ); ?></p>
            </div>
            <button type="submit" class="btn btn-success">
                <?php esc_html_e( 'Save changes', 'lahuta-rest-api' ); ?>
            </button>
        </header>
        <div id="lahuta-about-settings-message" class="alert d-none mb-3" role="status" aria-live="polite"></div>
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
    </form>
</div>
