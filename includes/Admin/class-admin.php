<?php
namespace LahutaRestAPI\Admin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


class LahutaAdmin { 

    public function __construct() {
        
        add_action( 'admin_menu', array( $this, 'add_admin_page' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'lahuta_enqueue_admin_assets' ) );
    
    }

    public function add_admin_page() {
 
       add_menu_page(
            __( 'Lahuta Creatives', 'lahuta-rest-api' ), // Page title
            __( 'Lahuta Creatives', 'lahuta-rest-api' ), // Menu title
            'manage_options',                             // Capability
            'lahuta-admin',                               // Menu slug
             array( $this, 'render_lahuta_admin_page' ),  // Callback
            'dashicons-admin-generic',                    // Icon
            25                                            // Position
        );

        add_submenu_page(
            'lahuta-admin',                                 // Parent slug
            __( 'Admin page', 'lahuta-rest-api' ),         // Page title
            __( 'Admin page', 'lahuta-rest-api' ),         // Menu title
            'manage_options',                               // Capability
            'lahuta-admin',                                 // Same slug as parent
            '',                                             // We need this because the next zero needs to be on six parameter
            0                                               // First submenu position

        );
    }


    public function lahuta_enqueue_admin_assets( $hook ) {
        
       if ( 'toplevel_page_lahuta-admin' !== $hook ) {
            return;
        }

        wp_register_style(
            'bootstrap-icons',
             LAHUTA_PLUGIN_URL . 'dist/bootstrap-icons/bootstrap-icons.css',
             [],
            '1.0.0',
             false
        );

        wp_register_style(
            'bootstrap-style',
            LAHUTA_PLUGIN_URL . 'dist/bootstrap/css/bootstrap.min.css',
            [],
            '1.0.0',
            false
        );

        wp_register_style(
            'lahuta-style',
            LAHUTA_PLUGIN_URL . 'dist/css/style.css',
            [],
            (string) filemtime( LAHUTA_PLUGIN_DIR . 'dist/css/style.css' ),
            false
        );

        wp_register_script(
            'lahuta-script',
             LAHUTA_PLUGIN_URL . 'dist/js/admin.js',
            array( 'jquery' ),
            (string) filemtime( LAHUTA_PLUGIN_DIR . 'dist/js/admin.js' ),
            false
        );

        wp_register_script(
            'bootstrap-script',
             LAHUTA_PLUGIN_URL . 'dist/bootstrap/js/bootstrap.min.js',
            [],
            '1.0.0',
            false
        );

         wp_register_script(
            'validate-min',
             LAHUTA_PLUGIN_URL . 'dist/js/validate.min.js',
             array( 'jquery' ),
            '1.0.0',
            false
        );

        wp_enqueue_style('bootstrap-style');
        wp_enqueue_style('bootstrap-icons');
        wp_enqueue_style('lahuta-style');
        wp_enqueue_script('jquery');
        wp_enqueue_script('bootstrap-script');
        wp_enqueue_script('lahuta-script');
        wp_enqueue_script('validate-min');
        
    
    }

    public function render_lahuta_admin_page() {
       
        $gallery_categories = GalleryCategoryAdmin::get_categories_data();
        $gallery_category_load_error = '';

        if ( is_wp_error( $gallery_categories ) ) {
            error_log( 'Lahuta gallery categories could not be loaded: ' . $gallery_categories->get_error_message() );
            $gallery_categories = array();
            $gallery_category_load_error = __( 'Gallery categories could not be loaded.', 'lahuta-rest-api' );
        }
        ?>

        <div class="container-sm lahuta-admin-container">
            <header class="lahuta-admin-header">
                <h3 class="lahuta-logo-title"><?php esc_html_e( 'Lahuta.', 'lahuta-rest-api' ); ?></h3>
                    <ul class="nav nav-tabs lahuta-admin-nav" id="myTabs" role="tablist">
                        <li class="nav-item lahuta-admin-nav__item" role="presentation">
                            <button class="nav-link active"
                                    id="home-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab1"
                                    type="button"
                                    role="tab"
                                    aria-controls="tab1"
                                    aria-selected="true">
                                <?php esc_html_e( 'Home', 'lahuta-rest-api' ); ?>
                            </button>
                        </li>
                        <li class="nav-item lahuta-admin-nav__item" role="presentation">
                            <button class="nav-link"
                                    id="design-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab2"
                                    type="button"
                                    role="tab"
                                    aria-controls="tab2"
                                    aria-selected="false">
                                <?php esc_html_e( 'Gallery', 'lahuta-rest-api' ); ?>
                            </button>
                        </li>
                         <li class="nav-item lahuta-admin-nav__item" role="presentation">
                            <button class="nav-link"
                                    id="lahuta-events-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab3"
                                    type="button"
                                    role="tab"
                                    aria-controls="tab3"
                                    aria-selected="false">
                                <?php esc_html_e( 'Events', 'lahuta-rest-api' ); ?>
                            </button>
                        </li>
                        <li class="nav-item lahuta-admin-nav__item" role="presentation">
                            <button class="nav-link"
                                    id="about-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab5"
                                    type="button"
                                    role="tab"
                                    aria-controls="tab5"
                                    aria-selected="false">
                                <?php esc_html_e( 'About', 'lahuta-rest-api' ); ?>
                            </button>
                        </li>
                        <li class="nav-item lahuta-admin-nav__item" role="presentation">
                            <button class="nav-link"
                                    id="lahuta-contact-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#lahuta-contact-panel"
                                    type="button"
                                    role="tab"
                                    aria-controls="lahuta-contact-panel"
                                    aria-selected="false">
                                <?php esc_html_e( 'Contact', 'lahuta-rest-api' ); ?>
                            </button>
                        </li>
                        <li class="nav-item lahuta-admin-nav__item" role="presentation">
                            <button class="nav-link"
                                    id="settings-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab4"
                                    type="button"
                                    role="tab"
                                    aria-controls="tab4"
                                    aria-selected="false">
                                <?php esc_html_e( 'Settings', 'lahuta-rest-api' ); ?>
                            </button>
                        </li>
                        <li class="nav-item lahuta-admin-nav__item" role="presentation">
                            <button class="nav-link"
                                    id="shop-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab6"
                                    type="button"
                                    role="tab"
                                    aria-controls="tab6"
                                    aria-selected="false">
                                <?php esc_html_e( 'Shop', 'lahuta-rest-api' ); ?>
                            </button>
                        </li>
                    </ul>
            </header>
                    <div class="tab-content lahuta-admin-tabs">
                        <div class="tab-pane fade show active lahuta-admin-tabs__content" id="tab1" role="tabpanel" aria-labelledby="home-tab">
                            <?php include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-home-template.php'; ?>
                        </div>

                        <div class="tab-pane fade lahuta-admin-tabs__content" id="tab2" role="tabpanel" aria-labelledby="design-tab">
                           
                            <!-- Gallery management starts here -->
                            <?php include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-gallery-management.php'; ?>
                             <!-- Gallery management ENDS here -->

                        </div>

                         <div class="tab-pane fade lahuta-admin-tabs__content"
                             id="tab3" role="tabpanel"
                            aria-labelledby="lahuta-events-tab">
                            <!-- Gallery events starts here -->
                            <?php include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-events-management.php'; ?>
                             <!-- Gallery events ENDS here -->
                        </div>

                        <div class="tab-pane fade lahuta-admin-tabs__content"
                            id="tab5" role="tabpanel"
                            aria-labelledby="about-tab">
                            <?php include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-about-template.php'; ?>
                        </div>

                        <div class="tab-pane fade lahuta-admin-tabs__content"
                            id="lahuta-contact-panel" role="tabpanel"
                            aria-labelledby="lahuta-contact-tab">
                            <!-- Cpntact page -->
                            <?php include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-contact-page.php'; ?>
                            <!-- COntact page ends here -->
                        </div>

                        <div class="tab-pane fade lahuta-admin-tabs__content"
                            id="tab4" role="tabpanel"
                            aria-labelledby="settings-tab">
                            <!-- Gallery settings starts here -->
                            <?php include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-plugin-settings.php'; ?>
                             <!-- Gallery settings ENDS here -->
                        </div>

                        <div class="tab-pane fade lahuta-admin-tabs__content"
                            id="tab6" role="tabpanel"
                            aria-labelledby="shop-tab">
                            <header class="lahuta-page-header">
                                <div>
                                    <h2><?php esc_html_e( 'Shop', 'lahuta-rest-api' ); ?></h2>
                                    <p><?php esc_html_e( 'Manage your shop settings.', 'lahuta-rest-api' ); ?></p>
                                </div>
                            </header>
                        </div>
                    </div>  

        </div>

        <?php
    }
}
