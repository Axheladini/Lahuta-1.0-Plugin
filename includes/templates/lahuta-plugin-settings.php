<div class="lahuta-plugin-settings container-fluid">
    <form id="lahuta-plugin-settings-form">
        <input type="hidden" name="settings_section" 
                value="<?php echo esc_attr( \LahutaRestAPI\Admin\LahutaPluginSettings::PLUGIN_SETTINGS_SECTION ); ?>">
        <header class="lahuta-page-header">
            <div>
                <h2><?php esc_html_e( 'Settings', 'lahuta-rest-api' ); ?></h2>
                <p><?php esc_html_e( 'Personalize your website and its functionality.', 'lahuta-rest-api' ); ?></p>
            </div>
            <button type="submit" class="btn btn-success" id="lahuta-save-plugin-settings">
                <?php esc_html_e( 'Save changes', 'lahuta-rest-api' ); ?>
            </button>
        </header>
        <div id="lahuta-plugin-settings-message" class="alert d-none mb-3" role="status" aria-live="polite"></div>
        <div class="row">
            <div class="col-12">
                <?php
                $settings = new \LahutaRestAPI\Admin\LahutaPluginSettings();
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::FRONTEND_STYLING_SECTION );
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::GALLERY_SECTION );
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::SOCIAL_SECTION );
                ?>
            </div>
        </div>
    </form>
</div>
