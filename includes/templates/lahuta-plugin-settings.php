<div class="lahuta-plugin-settings container-fluid">
    <div class="row">
        <div class="col-12">
            <h4><?php //esc_html_e( 'Plugin Settings', 'lahuta-plugin' ); ?></h4>
            <p><?php esc_html_e( 'Manage general plugin settings.', 'lahuta-plugin' ); ?></p>
        </div>
    </div>

    <form id="lahuta-plugin-settings-form">
        <div class="row">
            <div class="col-12">
                <?php
                  $settings = new \LahutaRestAPI\Admin\LahutaPluginSettings();
                  $settings->render_settings_section( 'lahuta_gallery_settings' );
                ?>
            </div>
        </div>

        <div class="row align-items-center mt-3">
            <div class="col-auto">
                <button type="submit" class="btn btn-success" id="lahuta-save-plugin-settings">
                    <?php esc_html_e( 'Save Settings', 'lahuta-plugin' ); ?>
                </button>
            </div>
            <div class="col">
                <div id="lahuta-plugin-settings-message" class="alert d-none mb-0" role="status" aria-live="polite"></div>
            </div>
        </div>
    </form>
</div>
