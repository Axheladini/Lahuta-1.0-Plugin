<div class="lahuta-plugin-settings container-fluid">
    <form id="lahuta-plugin-settings-form">
        <input type="hidden" name="settings_section" 
                value="<?php echo esc_attr( \LahutaRestAPI\Admin\LahutaPluginSettings::PLUGIN_SETTINGS_SECTION ); ?>">
        <div class="row">
            <div class="col-12">
                <?php
                $settings = new \LahutaRestAPI\Admin\LahutaPluginSettings();
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::SOCIAL_SECTION );
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::FRONTEND_STYLING_SECTION );
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::GALLERY_SECTION );
                ?>
            </div>
        </div>

        <div class="row align-items-center mt-3">
            <div class="col-auto">
                <button type="submit" class="btn btn-success" id="lahuta-save-plugin-settings">
                    <?php esc_html_e( 'Save Settings', 'lahuta-rest-api' ); ?>
                </button>
            </div>
            <div class="col">
                <div id="lahuta-plugin-settings-message" class="alert d-none mb-0" role="status" aria-live="polite"></div>
            </div>
        </div>
    </form>
</div>
