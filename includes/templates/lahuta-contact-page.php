<div class="lahuta-plugin-settings container-fluid">
    <form id="lahuta-contact-settings-form">
        <input type="hidden" name="settings_section" value="<?php echo esc_attr( \LahutaRestAPI\Admin\LahutaPluginSettings::CONTACT_SECTION ); ?>">
        <div class="row">
            <div class="col-12">
                <?php
                $settings = new \LahutaRestAPI\Admin\LahutaPluginSettings();
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::CONTACT_FEATURES_SECTION );
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::CONTACT_PAGE_SECTION );
                $settings->render_settings_section( \LahutaRestAPI\Admin\LahutaPluginSettings::CONTACT_SECTION );
                ?>
            </div>
        </div>
        <div class="row align-items-center mt-3">
            <div class="col-auto">
                <button type="submit" class="btn btn-success">
                    <?php esc_html_e( 'Save Contact Settings', 'lahuta-rest-api' ); ?>
                </button>
            </div>
            <div class="col">
                <div id="lahuta-contact-settings-message" class="alert d-none mb-0" role="status" aria-live="polite"></div>
            </div>
        </div>
    </form>
</div>