<div class="lahuta-plugin-settings container-fluid">
    <form id="lahuta-contact-settings-form">
        <input type="hidden" name="settings_section" value="<?php echo esc_attr( \LahutaRestAPI\Admin\LahutaPluginSettings::CONTACT_SECTION ); ?>">
        <header class="lahuta-page-header">
            <div>
                <h2><?php esc_html_e( 'Contact', 'lahuta-rest-api' ); ?></h2>
                <p><?php esc_html_e( 'Manage your contact information and social profiles.', 'lahuta-rest-api' ); ?></p>
            </div>
            <button type="submit" class="btn btn-success">
                <?php esc_html_e( 'Save changes', 'lahuta-rest-api' ); ?>
            </button>
        </header>
        <div id="lahuta-contact-settings-message" class="alert d-none mb-3" role="status" aria-live="polite"></div>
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
    </form>
</div>