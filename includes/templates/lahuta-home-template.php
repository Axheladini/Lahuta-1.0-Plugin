<?php

use LahutaRestAPI\Admin\LahutaPluginSettings;

defined( 'ABSPATH' ) || exit;
?>
<div class="lahuta-plugin-settings container-fluid">
    <form id="lahuta-home-settings-form">
        <input type="hidden" name="settings_section" value="<?php echo esc_attr( LahutaPluginSettings::HOME_SECTION ); ?>">
        <div class="row">
            <div class="col-12">
                <?php
                $settings = new LahutaPluginSettings();
                $settings->render_settings_section( LahutaPluginSettings::HOME_FEATURES_SECTION );
                $settings->render_settings_section( LahutaPluginSettings::HOME_CONTENT_SECTION );
                ?>
            </div>
        </div>
        <div class="row align-items-center mt-3">
            <div class="col-auto">
                <button type="submit" class="btn btn-success">
                    <?php esc_html_e( 'Save Home Settings', 'lahuta-rest-api' ); ?>
                </button>
            </div>
            <div class="col">
                <div id="lahuta-home-settings-message" class="alert d-none mb-0" role="status" aria-live="polite"></div>
            </div>
        </div>
    </form>
</div>
