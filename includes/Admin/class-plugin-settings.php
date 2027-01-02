<?php 

namespace LahutaRestAPI\Admin;

use LahutaRestAPI\PostTypes\ArtistEvents;

defined( 'ABSPATH' ) || exit;

final class LahutaPluginSettings {

    public const SETTINGS_PAGE = 'lahuta-plugin-settings';
    public const PLUGIN_SETTINGS_SECTION = 'lahuta_plugin_settings';
    public const GALLERY_SECTION = 'lahuta_gallery_settings';
    public const EVENT_SECTION = 'lahuta_event_settings';
    public const SOCIAL_SECTION = 'lahuta_social_settings';
    public const CONTACT_SECTION = 'lahuta_contact_settings';
    public const CONTACT_PAGE_SECTION = 'lahuta_contact_page_settings';
    public const CONTACT_FEATURES_SECTION = 'lahuta_contact_features_settings';
    public const ABOUT_SECTION = 'lahuta_about_settings';
    public const ABOUT_FEATURES_SECTION = 'lahuta_about_features_settings';
    public const ABOUT_LABELS_SECTION = 'lahuta_about_labels_settings';
    public const ABOUT_CONTENT_SECTION = 'lahuta_about_content_settings';
    public const HOME_SECTION = 'lahuta_home_settings';
    public const HOME_FEATURES_SECTION = 'lahuta_home_features_settings';
    public const HOME_CONTENT_SECTION = 'lahuta_home_content_settings';
    public const FRONTEND_STYLING_SECTION = 'lahuta_frontend_styling_settings';

    private const OPTION_GROUP = 'lahuta_plugin_settings_group';
    private const OPTION_NAME = 'lahuta_plugin_settings';
    private const NONCE_ACTION = 'lahuta_plugin_settings_nonce';
    private const AJAX_ACTION = 'lahuta_save_plugin_settings';
    private const FRONTEND_COLOR_FIELDS = array(
        'primary'    => 'lahuta-frontend-color-primary',
        'secondary'  => 'lahuta-frontend-color-secondary',
        'accent'     => 'lahuta-frontend-color-accent',
        'background' => 'lahuta-frontend-color-background',
        'surface'    => 'lahuta-frontend-color-surface',
        'text'       => 'lahuta-frontend-color-text',
        'heading'    => 'lahuta-frontend-color-heading',
    );
    private const DEFAULT_FRONTEND_COLORS = array(
        'primary'    => '#2563eb',
        'secondary'  => '#1f2937',
        'accent'     => '#e8793e',
        'background' => '#ffffff',
        'surface'    => '#f3f4f6',
        'text'       => '#202124',
        'heading'    => '#111827',
    );
    private const CONTACT_ADDRESS_ENABLED_FIELD = 'lahuta-contact-address-enabled';
    private const CONTACT_ADDRESS_STREET_FIELD = 'lahuta-contact-address-street';
    private const CONTACT_ADDRESS_LINE_2_FIELD = 'lahuta-contact-address-line-2';
    private const CONTACT_ADDRESS_POSTAL_CODE_FIELD = 'lahuta-contact-address-postal-code';
    private const CONTACT_ADDRESS_LOCALITY_FIELD = 'lahuta-contact-address-locality';
    private const CONTACT_ADDRESS_REGION_FIELD = 'lahuta-contact-address-region';
    private const CONTACT_ADDRESS_COUNTRY_FIELD = 'lahuta-contact-address-country';
    private const CONTACT_EXTRA_CONTENT_ENABLED_FIELD = 'lahuta-contact-extra-content-enabled';
    private const CONTACT_EXTRA_CONTENT_FIELD = 'lahuta-contact-extra-content';
    private const CONTACT_PAGE_IMAGE_ENABLED_FIELD = 'lahuta-contact-page-image-enabled';
    private const CONTACT_PAGE_IMAGE_FIELD = 'lahuta-contact-page-image';
    private const CONTACT_FORM_ENABLED_FIELD = 'lahuta-contact-form-enabled';
    private const CONTACT_PHONE_ENABLED_FIELD = 'lahuta-contact-phone-enabled';
    private const CONTACT_PHONE_FIELD = 'lahuta-contact-phone';
    // Home controls and uploaded media use the shared settings option.
    private const HOME_OCCUPATION_ENABLED_FIELD = 'lahuta-home-occupation-enabled';
    private const HOME_INTRODUCTION_ENABLED_FIELD = 'lahuta-home-introduction-enabled';
    private const HOME_MEDIA_SOURCE_FIELD = 'lahuta-home-media-source';
    private const HOME_IMAGE_FIELD = 'lahuta-home-main-image';
    private const HOME_IMAGE_MIGRATION_OPTION = 'lahuta_home_image_meta_migrated';
    private const LEGACY_HOME_PAGE_FIELD = 'lahuta-home-page';
    private const LEGACY_HOME_IMAGE_META_KEY = '_lahuta_home_main_image';
    private const HOME_ABOUT_ENABLED_FIELD = 'lahuta-home-about-enabled';
    private const HOME_GALLERIES_ENABLED_FIELD = 'lahuta-home-galleries-enabled';
    private const HOME_EVENTS_ENABLED_FIELD = 'lahuta-home-events-enabled';
    private const HOME_CONTACT_CTA_ENABLED_FIELD = 'lahuta-home-contact-cta-enabled';
    private const HOME_OCCUPATION_FIELD = 'lahuta-home-occupation';
    private const HOME_HEADING_FIELD = 'lahuta-home-heading';
    private const HOME_INTRODUCTION_FIELD = 'lahuta-home-introduction';
    private const HOME_IMAGE_DESCRIPTION_FIELD = 'lahuta-home-image-description';
    private const HOME_GALLERY_FIELD = 'lahuta-home-gallery';
    private const ABOUT_BIOGRAPHY_ENABLED_FIELD = 'lahuta-about-biography-enabled';
    private const ABOUT_BIOGRAPHY_FIELD = 'lahuta-about-biography';
    private const ABOUT_IMAGE_ENABLED_FIELD = 'lahuta-about-image-enabled';
    private const ABOUT_IMAGE_FIELD = 'lahuta-about-image';
    private const ABOUT_RESUME_ENABLED_FIELD = 'lahuta-about-resume-enabled';
    private const ABOUT_RESUME_FIELD = 'lahuta-about-resume';
    private const ABOUT_STATEMENT_ENABLED_FIELD = 'lahuta-about-statement-enabled';
    private const ABOUT_STATEMENT_FIELD = 'lahuta-about-statement';
    private const ABOUT_EVENTS_ENABLED_FIELD = 'lahuta-about-events-enabled';
    private const ABOUT_BIOGRAPHY_TITLE_FIELD = 'lahuta-about-biography-title';
    private const ABOUT_STATEMENT_TITLE_FIELD = 'lahuta-about-statement-title';
    private const ABOUT_EVENTS_TITLE_FIELD = 'lahuta-about-events-title';
    private const CONTACT_EXTRA_CONTENT_MAX_LENGTH = 20000;
    private const CONTACT_PHONE_MAX_LENGTH = 32;
    private const HOME_OCCUPATION_MAX_LENGTH = 160;
    private const HOME_HEADING_MAX_LENGTH = 120;
    private const HOME_INTRODUCTION_MAX_LENGTH = 12000;
    private const HOME_IMAGE_DESCRIPTION_MAX_LENGTH = 255;
    private const ABOUT_CONTENT_MAX_LENGTH = 20000;
    private const ABOUT_TITLE_MAX_LENGTH = 100;
    private const CONTACT_PAGE_IMAGE_MAX_PIXELS = 64000000;
    private const CONTACT_PAGE_IMAGE_MIMES = array(
        'jpg|jpeg|jpe' => 'image/jpeg',
        'png'          => 'image/png',
        'gif'          => 'image/gif',
        'webp'         => 'image/webp',
    );
    private const ABOUT_RESUME_MIMES = array(
        'pdf' => 'application/pdf',
    );
    private const CONTACT_EMAIL_SOCIAL_ID = 'lahuta-email';
    private const CONTACT_ADDRESS_FIELDS = array(
        'street'         => self::CONTACT_ADDRESS_STREET_FIELD,
        'address_line_2' => self::CONTACT_ADDRESS_LINE_2_FIELD,
        'postal_code'    => self::CONTACT_ADDRESS_POSTAL_CODE_FIELD,
        'locality'       => self::CONTACT_ADDRESS_LOCALITY_FIELD,
        'region'         => self::CONTACT_ADDRESS_REGION_FIELD,
        'country'        => self::CONTACT_ADDRESS_COUNTRY_FIELD,
    );
   
    private const INPUT_TYPES = array(
        'hidden',
        'text',
        'search',
        'tel',
        'url',
        'email',
        'password',
        'date',
        'month',
        'week',
        'time',
        'datetime-local',
        'number',
        'range',
        'color',
        'checkbox',
        'radio',
    );
    private const FIELD_ATTRIBUTES = array(
        'placeholder',
        'min',
        'max',
        'step',
        'minlength',
        'maxlength',
        'pattern',
        'autocomplete',
        'inputmode',
        'size',
        'rows',
        'cols',
        'title',
        'required',
        'readonly',
        'disabled',
    );
    private const SOCIAL_MEDIA = array(
        
       'lahuta-email' => array(
            'label'    => 'E-mail',
            'type'     => 'email',
            'required' => true,    /** Set to true if you want the setting to appear by default on Contact tab */
        ),
        
        'instagram' => array(
            'label'    => 'Instagram',
            'domains'  => array( 'instagram.com' ),
            //'required' => true,    /** Set to true if you want the setting to appear by default on Contact tab */
        ),
        'facebook' => array(
            'label'    => 'Facebook',
            'domains'  => array( 'facebook.com', 'fb.com' ),
           
        ),
        'youtube' => array(
            'label'    => 'YouTube',
            'domains'  => array( 'youtube.com', 'youtu.be' ),
        ),
        'tiktok' => array(
            'label'   => 'TikTok',
            'domains' => array( 'tiktok.com' ),
        ),
        'spotify' => array(
            'label'   => 'Spotify',
            'domains' => array( 'spotify.com' ),
        ),
        'soundcloud' => array(
            'label'   => 'SoundCloud',
            'domains' => array( 'soundcloud.com' ),
        ),
        'bandcamp' => array(
            'label'   => 'Bandcamp',
            'domains' => array( 'bandcamp.com' ),
        ),
        'x' => array(
            'label'   => 'X',
            'domains' => array( 'x.com', 'twitter.com' ),
        ),
        'linkedin' => array(
            'label'   => 'LinkedIn',
            'domains' => array( 'linkedin.com' ),
        ),
        'pinterest' => array(
            'label'   => 'Pinterest',
            'domains' => array( 'pinterest.com' ),
        ),
        'behance' => array(
            'label'    => 'Behance',
            'domains'  => array( 'behance.net' ),
        ),
        'dribbble' => array(
            'label'   => 'Dribbble',
            'domains' => array( 'dribbble.com' ),
        ),
        'flickr' => array(
            'label'   => 'Flickr',
            'domains' => array( 'flickr.com' ),
        ),
        '500px' => array(
            'label'   => '500px',
            'domains' => array( '500px.com' ),
        ),
        'goodreads' => array(
            'label'   => 'Goodreads',
            'domains' => array( 'goodreads.com' ),
        ),
    );

    public function register(): void {

        add_action( 'init', array( $this, 'migrate_legacy_home_image_meta' ), 20 );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'wp_ajax_' . self::AJAX_ACTION, array( $this, 'ajax_save_settings' ) );
    }

    public function migrate_legacy_home_image_meta(): void {

        if ( get_option( self::HOME_IMAGE_MIGRATION_OPTION, false ) ) {
            return;
        }

        $options = self::get_saved_options();
        $legacy_page_id = absint( $options[ self::LEGACY_HOME_PAGE_FIELD ] ?? 0 );
        $image_id = self::get_home_image_id( $options[ self::HOME_IMAGE_FIELD ] ?? 0 );
        $options_changed = false;
        if ( ! $image_id && $legacy_page_id ) {
            $image_id = self::get_home_image_id(
                get_post_meta( $legacy_page_id, self::LEGACY_HOME_IMAGE_META_KEY, true )
            );
            if ( $image_id ) {
                $options[ self::HOME_IMAGE_FIELD ] = $image_id;
                $options_changed = true;
            }
        }

        if ( array_key_exists( self::LEGACY_HOME_PAGE_FIELD, $options ) ) {
            unset( $options[ self::LEGACY_HOME_PAGE_FIELD ] );
            $options_changed = true;
        }
        if ( $options_changed ) {
            update_option( self::OPTION_NAME, $options );
        }
        delete_post_meta_by_key( self::LEGACY_HOME_IMAGE_META_KEY );
        update_option( self::HOME_IMAGE_MIGRATION_OPTION, true );
    }

    public function register_settings(): void {

        register_setting(
            self::OPTION_GROUP,
            self::OPTION_NAME,
            array(
                'type'              => 'array',
                'default'           => array(),
                'sanitize_callback' => array( $this, 'sanitize_options' ),
            )
        );

        foreach ( $this->get_sections() as $section_id => $section ) {
            add_settings_section(
                $section_id,
                $section['title'],
                '__return_false',
                self::SETTINGS_PAGE
            );
        }

        foreach ( $this->get_fields() as $field_id => $field ) {
            add_settings_field(
                $field_id,
                $field['label'],
                array( $this, 'render_field' ),
                self::SETTINGS_PAGE,
                $field['section'],
                array(
                    'label_for' => $field_id,
                    'field_id'  => $field_id,
                )
            );
        }
    }

    public function enqueue_assets( string $hook ): void {

        if ( 'toplevel_page_lahuta-admin' !== $hook ) {
            return;
        }

        wp_enqueue_editor();

        wp_localize_script(
            'lahuta-script',
            'LahutaPluginSettings',
            array(
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( self::NONCE_ACTION ),
                'action'  => self::AJAX_ACTION,
                'strings' => array(
                    'saving' => __( 'Saving settings...', 'lahuta-rest-api' ),
                    'saved'  => __( 'Settings saved', 'lahuta-rest-api' ),
                    'error'  => __( 'Could not save settings. Please try again.', 'lahuta-rest-api' ),
                ),
            )
        );
    }

    public function render_field( array $args ): void {

        $field_id = $args['field_id'];
        $field    = $this->get_fields()[ $field_id ];
        $options  = self::get_saved_options();
        $value    = array_key_exists( $field_id, $options )
            ? $options[ $field_id ]
            : $field['default'];
        if (
            self::ABOUT_BIOGRAPHY_TITLE_FIELD === $field_id
            && is_string( $value )
            && self::is_legacy_about_biography_title( $value )
        ) {
            $value = $field['default'];
        }
        $name     = self::OPTION_NAME . '[' . $field_id . ']';

        if ( 'checkbox' === $field['type'] ) {
            printf(
                '<div class="form-check form-switch lahuta-setting-option"><input class="form-check-input" type="checkbox" id="%1$s" name="%2$s" value="1" %3$s></div>',
                esc_attr( $field_id ),
                esc_attr( $name ),
                checked( $value, true, false )
            );
            return;
        }

        if ( 'radio' === $field['type'] ) {
            foreach ( $field['options'] as $option_value => $option_label ) {
                $option_id = $field_id . '-' . sanitize_html_class( (string) $option_value );

                printf(
                    '<label class="form-check form-check-inline"><input class="form-check-input" type="radio" id="%1$s" name="%2$s" value="%3$s" %4$s> <span class="form-check-label">%5$s</span></label>',
                    esc_attr( $option_id ),
                    esc_attr( $name ),
                    esc_attr( (string) $option_value ),
                    checked( (string) $value, (string) $option_value, false ),
                    esc_html( $option_label )
                );
            }
            return;
        }

        if ( 'select' === $field['type'] ) {
            $multiple = ! empty( $field['multiple'] );
            $selected = $multiple && is_array( $value )
                ? array_map( 'strval', $value )
                : array( (string) $value );
            $select_name = $multiple ? $name . '[]' : $name;

            printf(
                '<select class="regular-text" id="%1$s" name="%2$s"%3$s%4$s>',
                esc_attr( $field_id ),
                esc_attr( $select_name ),
                $multiple ? ' multiple' : '',
                $this->render_field_attributes( $field )
            );

            foreach ( $field['options'] as $option_value => $option_label ) {
                printf(
                    '<option value="%1$s" %2$s>%3$s</option>',
                    esc_attr( (string) $option_value ),
                    selected( in_array( (string) $option_value, $selected, true ), true, false ),
                    esc_html( $option_label )
                );
            }

            echo '</select>';
            return;
        }

        if ( 'wysiwyg' === $field['type'] ) {
            wp_editor(
                is_string( $value ) ? wp_kses_post( $value ) : '',
                $field_id,
                array(
                    'textarea_name' => $name,
                    'textarea_rows' => 8,
                    'media_buttons' => false,
                    'tinymce'       => true,
                    'quicktags'     => true,
                )
            );
            return;
        }

        if ( 'image' === $field['type'] ) {
            if ( self::HOME_IMAGE_FIELD === $field_id ) {
                $input_attribute = 'data-home-image-input';
                $preview_attribute = 'data-home-image-preview';
            } elseif ( self::ABOUT_IMAGE_FIELD === $field_id ) {
                $input_attribute = 'data-about-image-input';
                $preview_attribute = 'data-about-image-preview';
            } else {
                $input_attribute = 'data-contact-page-image-input';
                $preview_attribute = 'data-contact-page-image-preview';
            }
            printf(
                '<input class="regular-text" type="file" id="%1$s" name="%2$s" accept="image/jpeg,image/png,image/gif,image/webp" %3$s>',
                esc_attr( $field_id ),
                esc_attr( $field_id ),
                esc_attr( $input_attribute )
            );

            if ( self::HOME_IMAGE_FIELD === $field_id ) {
                $attachment_id = self::get_home_image_id( $value );
                if ( ! $attachment_id ) {
                    $attachment_id = self::get_about_image_id( $options[ self::ABOUT_IMAGE_FIELD ] ?? 0 );
                }
            } else {
                $attachment_id = self::ABOUT_IMAGE_FIELD === $field_id
                    ? self::get_about_image_id( $value )
                    : self::get_contact_page_image_id( $value );
            }
            $preview_url = $attachment_id
                ? wp_get_attachment_image_url( $attachment_id, 'medium' )
                : false;
            if ( $attachment_id ) {
                $image_alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
                printf(
                    '<img class="lahuta-contact-page-image-preview" %1$s src="%2$s" alt="%3$s" style="display:block;max-width:300px;height:auto;margin-top:12px;">',
                    esc_attr( $preview_attribute ),
                    esc_url( is_string( $preview_url ) ? $preview_url : '' ),
                    esc_attr( is_string( $image_alt ) ? $image_alt : '' )
                );
            } else {
                printf(
                    '<img class="lahuta-contact-page-image-preview" %1$s alt="" hidden style="max-width:300px;height:auto;margin-top:12px;">',
                    esc_attr( $preview_attribute )
                );
            }
            return;
        }

        if ( 'file' === $field['type'] ) {
            printf(
                '<input class="regular-text" type="file" id="%1$s" name="%2$s" accept="application/pdf" data-about-resume-input>',
                esc_attr( $field_id ),
                esc_attr( $field_id )
            );

            $resume_id = self::get_about_resume_id( $value );
            $resume_url = $resume_id ? wp_get_attachment_url( $resume_id ) : false;
            if ( is_string( $resume_url ) && '' !== $resume_url ) {
                printf(
                    '<p><a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a></p>',
                    esc_url( $resume_url ),
                    esc_html__( 'View saved PDF', 'lahuta-rest-api' )
                );
            }
            return;
        }

        if ( 'textarea' === $field['type'] ) {
            printf(
                '<textarea class="large-text" id="%1$s" name="%2$s"%3$s>%4$s</textarea>',
                esc_attr( $field_id ),
                esc_attr( $name ),
                $this->render_field_attributes( $field ),
                esc_textarea( (string) $value )
            );
            return;
        }

        if ( ! in_array( $field['type'], self::INPUT_TYPES, true ) ) {
            wp_die( esc_html__( 'Unsupported plugin setting field type.', 'lahuta-rest-api' ) );
        }

        printf(
            '<input class="%1$s" type="%2$s" id="%3$s" name="%4$s" value="%5$s"%6$s>',
            'color' === $field['type'] ? 'form-control form-control-color' : 'regular-text',
            esc_attr( $field['type'] ),
            esc_attr( $field_id ),
            esc_attr( $name ),
            esc_attr( is_scalar( $value ) ? (string) $value : '' ),
            $this->render_field_attributes( $field )
        );
    }

    public function render_settings_section( string $section_id ): void {

        $section = $this->get_sections()[ $section_id ] ?? null;
        if ( null === $section ) {
            return;
        }

        $section_icons = array(
            self::HOME_FEATURES_SECTION         => 'bi bi-house-gear',
            self::HOME_CONTENT_SECTION         => 'bi bi-house',
            self::CONTACT_FEATURES_SECTION     => 'bi bi-toggles',
            self::CONTACT_PAGE_SECTION         => 'bi bi-person-lines-fill',
            self::ABOUT_FEATURES_SECTION       => 'bi bi-toggles',
            self::ABOUT_LABELS_SECTION         => 'bi bi-type',
            self::ABOUT_CONTENT_SECTION        => 'bi bi-person-vcard',
            self::GALLERY_SECTION              => 'bi bi-images',
            self::EVENT_SECTION                => 'bi bi-calendar-event',
            self::SOCIAL_SECTION               => 'bi bi-share',
            self::CONTACT_SECTION              => 'bi bi-share',
            self::FRONTEND_STYLING_SECTION     => 'bi bi-palette',
        );

        printf(
            '<section class="lahuta-settings-section lahuta-settings-section-%1$s"><header class="lahuta-settings-section__header"><span class="lahuta-settings-section__icon %2$s" aria-hidden="true"></span><div><h5>%3$s</h5>',
            esc_attr( sanitize_html_class( $section_id ) ),
            esc_attr( $section_icons[ $section_id ] ?? 'bi bi-sliders' ),
            esc_html( $section['title'] )
        );

        if ( ! empty( $section['description'] ) ) {
            printf( '<p class="lahuta-settings-section-description">%s</p>', esc_html( $section['description'] ) );
        }
        echo '</div></header>';

        $rendered_fields = 0;
        $options         = self::get_saved_options();

        foreach ( $this->get_fields() as $field_id => $field ) {
            if ( $section_id !== $field['section'] ) {
                continue;
            }

            if (
                self::CONTACT_SECTION === $section_id
                && ! empty( $field['social_network'] )
                && empty( $field['required'] )
                && empty( $options[ self::social_toggle_key( $field['social_network'] ) ] )
            ) {
                continue;
            }

            printf(
                '<div class="lahuta-setting-row lahuta-setting-row-%1$s"><div class="lahuta-setting-label"><label for="%2$s">%3$s</label></div><div class="lahuta-setting-control">',
                esc_attr( sanitize_html_class( $field_id ) ),
                esc_attr( $field_id ),
                esc_html( $field['label'] )
            );

            $this->render_field( array( 'field_id' => $field_id ) );
            if ( ! empty( $field['description'] ) && is_string( $field['description'] ) ) {
                printf(
                    '<p class="description">%s</p>',
                    esc_html( $field['description'] )
                );
            }
            echo '</div></div>';
            ++$rendered_fields;
        }

        if ( self::CONTACT_SECTION === $section_id && 0 === $rendered_fields ) {
            echo '<p class="lahuta-settings-empty">' . esc_html__( 'No social media fields are available.', 'lahuta-rest-api' ) . '</p>';
        }

        echo '</section>';
    }

    public function sanitize_options( $input ): array {

        if ( ! is_array( $input ) ) {
            $input = array();
        }

        $sanitized = array();

        foreach ( $this->get_fields() as $field_id => $field ) {
            $type = $field['type'];

            if ( 'checkbox' === $type ) {
                $sanitized[ $field_id ] = isset( $input[ $field_id ] )
                    && is_scalar( $input[ $field_id ] )
                    && rest_sanitize_boolean( $input[ $field_id ] );
                continue;
            }

            if ( 'image' === $type ) {
                $image_value = $input[ $field_id ] ?? self::get_saved_options()[ $field_id ] ?? 0;
                if ( self::HOME_IMAGE_FIELD === $field_id ) {
                    $sanitized[ $field_id ] = self::get_home_image_id( $image_value );
                } elseif ( self::ABOUT_IMAGE_FIELD === $field_id ) {
                    $sanitized[ $field_id ] = self::get_about_image_id( $image_value );
                } else {
                    $sanitized[ $field_id ] = self::get_contact_page_image_id( $image_value );
                }
                continue;
            }

            if ( 'file' === $type ) {
                $file_value = $input[ $field_id ] ?? self::get_saved_options()[ $field_id ] ?? 0;
                $sanitized[ $field_id ] = self::get_about_resume_id( $file_value );
                continue;
            }

            if ( ! array_key_exists( $field_id, $input ) ) {
                $sanitized[ $field_id ] = 'select' === $type && ! empty( $field['multiple'] )
                    ? array()
                    : $field['default'];
                continue;
            }

            $sanitized[ $field_id ] = $this->sanitize_field_value(
                $field,
                $input[ $field_id ]
            );
        }

        return $sanitized;
    }

    private function sanitize_field_value( array $field, $value ) {

        $type    = $field['type'];
        $default = $field['default'];

        if ( 'select' === $type && ! empty( $field['multiple'] ) ) {
            if ( ! is_array( $value ) ) {
                return array();
            }

            $allowed = array();
            foreach ( $value as $selected_value ) {
                if (
                    is_scalar( $selected_value )
                    && array_key_exists( (string) $selected_value, $field['options'] )
                ) {
                    $allowed[] = (string) $selected_value;
                }
            }

            return array_values( array_unique( $allowed ) );
        }

        if ( ! is_scalar( $value ) ) {
            return $default;
        }

        $value = (string) $value;

        if ( 'select' === $type || 'radio' === $type ) {
            return array_key_exists( $value, $field['options'] ) ? $value : $default;
        }

        if ( 'textarea' === $type ) {
            $value = sanitize_textarea_field( $value );
            return self::is_within_max_length( $field, $value ) ? $value : $default;
        }

        if ( 'wysiwyg' === $type ) {
            $value = wp_kses_post( $value );
            return self::is_within_max_length( $field, $value ) ? $value : $default;
        }

        if ( 'text' === $type ) {
            $value = sanitize_text_field( $value );
            return self::is_within_max_length( $field, $value ) ? $value : $default;
        }

        if ( 'email' === $type ) {
            $email = sanitize_email( $value );
            return is_email( $email ) ? $email : '';
        }

        if ( 'tel' === $type ) {
            return self::sanitize_contact_phone( $value ) ?? '';
        }

        if ( 'url' === $type ) {
            if ( ! empty( $field['social_network'] ) ) {
                return self::sanitize_social_profile_url( $field['social_network'], $value ) ?? '';
            }

            return esc_url_raw( $value );
        }

        if ( 'number' === $type || 'range' === $type ) {
            if ( ! is_numeric( $value ) ) {
                return $default;
            }

            $number     = (float) $value;
            $attributes = isset( $field['attributes'] ) && is_array( $field['attributes'] )
                ? $field['attributes']
                : array();

            if (
                ( isset( $attributes['min'] ) && $number < (float) $attributes['min'] )
                || ( isset( $attributes['max'] ) && $number > (float) $attributes['max'] )
            ) {
                return $default;
            }

            return $number;
        }

        if ( 'color' === $type ) {
            return sanitize_hex_color( $value ) ?: $default;
        }

        if ( in_array( $type, array( 'date', 'datetime-local', 'month', 'week', 'time' ), true ) ) {
            return $this->sanitize_temporal_value( $type, $value ) ?: $default;
        }

        return sanitize_text_field( $value );
    }

    private function sanitize_temporal_value( string $type, string $value ): string {

        $formats = array();

        switch ( $type ) {
            case 'date':
                $formats = array( '!Y-m-d' );
                break;
            case 'datetime-local':
                $formats = array( '!Y-m-d\TH:i', '!Y-m-d\TH:i:s', '!Y-m-d\TH:i:s.v' );
                break;
            case 'month':
                $formats = array( '!Y-m' );
                break;
            case 'week':
                $formats = array( '!o-\WW' );
                break;
            case 'time':
                $formats = array( '!H:i', '!H:i:s', '!H:i:s.v' );
                break;
        }

        foreach ( $formats as $format ) {
            $date = \DateTimeImmutable::createFromFormat( $format, $value );

            if ( false !== $date && $date->format( substr( $format, 1 ) ) === $value ) {
                return $value;
            }
        }

        return '';
    }

    private function render_field_attributes( array $field ): string {

        $attributes = isset( $field['attributes'] ) && is_array( $field['attributes'] )
            ? $field['attributes']
            : array();
        $markup = '';

        foreach ( self::FIELD_ATTRIBUTES as $attribute ) {
            if ( ! array_key_exists( $attribute, $attributes ) ) {
                continue;
            }

            $value = $attributes[ $attribute ];

            if ( in_array( $attribute, array( 'required', 'readonly', 'disabled' ), true ) ) {
                if ( $value ) {
                    $markup .= ' ' . esc_attr( $attribute );
                }
                continue;
            }

            if ( is_scalar( $value ) ) {
                $markup .= sprintf(
                    ' %1$s="%2$s"',
                    esc_attr( $attribute ),
                    esc_attr( (string) $value )
                );
            }
        }

        return $markup;
    }

    public function ajax_save_settings(): void {

        if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
            wp_send_json_error( array( 'message' => __( 'This action requires a POST request.', 'lahuta-rest-api' ) ), 405 );
        }

        check_ajax_referer( self::NONCE_ACTION, 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error(
                array( 'message' => __( 'You do not have permission to change plugin settings.', 'lahuta-rest-api' ) ),
                403
            );
        }

        if ( ! isset( $_POST[ self::OPTION_NAME ] ) || ! is_array( $_POST[ self::OPTION_NAME ] ) ) {
            wp_send_json_error(
                array( 'message' => __( 'The submitted settings are invalid.', 'lahuta-rest-api' ) ),
                400
            );
        }

        $section_id = $_POST['settings_section'] ?? self::PLUGIN_SETTINGS_SECTION;
        $allowed_sections = array(
            self::PLUGIN_SETTINGS_SECTION => array(
                self::GALLERY_SECTION,
                self::SOCIAL_SECTION,
                self::FRONTEND_STYLING_SECTION,
            ),
            self::GALLERY_SECTION         => array( self::GALLERY_SECTION ),
            self::SOCIAL_SECTION          => array( self::SOCIAL_SECTION ),
            self::EVENT_SECTION           => array( self::EVENT_SECTION ),
            self::CONTACT_SECTION         => array(
                self::CONTACT_FEATURES_SECTION,
                self::CONTACT_PAGE_SECTION,
                self::CONTACT_SECTION,
            ),
            self::ABOUT_SECTION           => array(
                self::ABOUT_FEATURES_SECTION,
                self::ABOUT_LABELS_SECTION,
                self::ABOUT_CONTENT_SECTION,
            ),
            self::HOME_SECTION            => array(
                self::HOME_FEATURES_SECTION,
                self::HOME_CONTENT_SECTION,
            ),
        );
        if ( ! is_string( $section_id ) || ! isset( $allowed_sections[ $section_id ] ) ) {
            wp_send_json_error( array( 'message' => __( 'Unknown settings section.', 'lahuta-rest-api' ) ), 400 );
        }

        $fields = array_filter(
            $this->get_fields(),
            static function ( array $field ) use ( $allowed_sections, $section_id ): bool {
                return in_array( $field['section'], $allowed_sections[ $section_id ], true );
            }
        );

        $submitted = wp_unslash( $_POST[ self::OPTION_NAME ] );
        if ( ! is_array( $submitted ) ) {
            wp_send_json_error( array( 'message' => __( 'The submitted settings are invalid.', 'lahuta-rest-api' ) ), 400 );
        }

        $sanitized     = array();
        $saved_options = self::get_saved_options();
        foreach ( $fields as $field_id => $field ) {
            if ( in_array( $field['type'], array( 'image', 'file' ), true ) ) {
                continue;
            }

            if ( 'checkbox' === $field['type'] ) {
                $value = $submitted[ $field_id ] ?? '0';
                if ( ! is_scalar( $value ) ) {
                    wp_send_json_error( array( 'message' => __( 'The submitted settings are invalid.', 'lahuta-rest-api' ) ), 400 );
                }
                $sanitized[ $field_id ] = rest_sanitize_boolean( $value );
                continue;
            }

            if ( ! array_key_exists( $field_id, $submitted ) ) {
                if ( empty( $field['required'] ) ) {
                    continue;
                }
                $submitted_value = '';
            } else {
                if ( ! is_scalar( $submitted[ $field_id ] ) ) {
                    wp_send_json_error( array( 'message' => __( 'The submitted settings are invalid.', 'lahuta-rest-api' ) ), 400 );
                }
                $submitted_value = (string) $submitted[ $field_id ];
            }

            if ( ! self::is_within_max_length( $field, $submitted_value ) ) {
                wp_send_json_error(
                    array(
                        'message' => sprintf(
                            /* translators: 1: field label, 2: maximum number of characters. */
                            __( '%1$s must be no longer than %2$d characters.', 'lahuta-rest-api' ),
                            $field['label'],
                            $field['max_length']
                        ),
                    ),
                    400
                );
            }

            if ( ! empty( $field['social_network'] ) ) {
                if (
                    empty( $field['required'] )
                    && empty( $saved_options[ self::social_toggle_key( $field['social_network'] ) ] )
                ) {
                    wp_send_json_error(
                        array( 'message' => __( 'This social media field is not enabled.', 'lahuta-rest-api' ) ),
                        400
                    );
                }

                $value = self::sanitize_social_profile_url(
                    $field['social_network'],
                    $submitted_value
                );
                if ( null === $value ) {
                    wp_send_json_error(
                        array( 'message' => sprintf(
                            /* translators: %s: social media platform name. */
                            __( 'Enter a valid HTTP or HTTPS %s ', 'lahuta-rest-api' ),
                            self::SOCIAL_MEDIA[ $field['social_network'] ]['label']
                        ) ),
                        400
                    );
                }
                if ( ! empty( $field['required'] ) && '' === $value ) {
                    wp_send_json_error(
                        array( 'message' => sprintf(
                            /* translators: %s: social media platform name. */
                            __( 'The %s profile URL is required.', 'lahuta-rest-api' ),
                            self::SOCIAL_MEDIA[ $field['social_network'] ]['label']
                        ) ),
                        400
                    );
                }
                $sanitized[ $field_id ] = $value;
                continue;
            }

            if ( 'color' === $field['type'] ) {
                $value = sanitize_hex_color( $submitted_value );
                if ( ! $value ) {
                    wp_send_json_error(
                        array( 'message' => sprintf(
                            /* translators: %s: color field label. */
                            __( 'Enter a valid hexadecimal value for %s.', 'lahuta-rest-api' ),
                            $field['label']
                        ) ),
                        400
                    );
                }
                $sanitized[ $field_id ] = $value;
                continue;
            }

            if ( 'tel' === $field['type'] ) {
                $phone_number = self::sanitize_contact_phone( $submitted_value );
                if ( null === $phone_number ) {
                    wp_send_json_error(
                        array(
                            'message' => __( 'Enter a valid phone number with 7 to 15 digits. Use only digits, spaces, +, hyphens, parentheses, or periods.', 'lahuta-rest-api' ),
                        ),
                        400
                    );
                }
                $sanitized[ $field_id ] = $phone_number;
                continue;
            }

            $value = $this->sanitize_field_value( $field, $submitted_value );
            if ( 'email' === $field['type'] && ! empty( $field['required'] ) && '' === $value ) {
                wp_send_json_error(
                    array( 'message' => __( 'Enter a valid email address.', 'lahuta-rest-api' ) ),
                    400
                );
            }
            $sanitized[ $field_id ] = $value;
        }

        if ( self::CONTACT_SECTION === $section_id ) {
            $uploaded_image_id = $this->upload_contact_page_image();
            if ( is_wp_error( $uploaded_image_id ) ) {
                wp_send_json_error(
                    array( 'message' => $uploaded_image_id->get_error_message() ),
                    400
                );
            }
            if ( null !== $uploaded_image_id ) {
                $sanitized[ self::CONTACT_PAGE_IMAGE_FIELD ] = $uploaded_image_id;
            }
        }

        if ( self::ABOUT_SECTION === $section_id ) {
            $uploaded_image_id = $this->upload_about_image();
            if ( is_wp_error( $uploaded_image_id ) ) {
                wp_send_json_error(
                    array( 'message' => $uploaded_image_id->get_error_message() ),
                    400
                );
            }
            if ( null !== $uploaded_image_id ) {
                $sanitized[ self::ABOUT_IMAGE_FIELD ] = $uploaded_image_id;
            }

            $uploaded_resume_id = $this->upload_about_resume();
            if ( is_wp_error( $uploaded_resume_id ) ) {
                if ( null !== $uploaded_image_id ) {
                    wp_delete_attachment( $uploaded_image_id, true );
                }
                wp_send_json_error(
                    array( 'message' => $uploaded_resume_id->get_error_message() ),
                    400
                );
            }
            if ( null !== $uploaded_resume_id ) {
                $sanitized[ self::ABOUT_RESUME_FIELD ] = $uploaded_resume_id;
            }
        }

        if ( self::HOME_SECTION === $section_id ) {
            $uploaded_image_id = $this->upload_home_image();
            if ( is_wp_error( $uploaded_image_id ) ) {
                wp_send_json_error(
                    array( 'message' => $uploaded_image_id->get_error_message() ),
                    400
                );
            }
            if ( null !== $uploaded_image_id ) {
                $sanitized[ self::HOME_IMAGE_FIELD ] = $uploaded_image_id;
            }
        }

        if ( self::PLUGIN_SETTINGS_SECTION === $section_id ) {
            $color_result = $this->save_frontend_colors_and_build(
                array_replace( $saved_options, $sanitized )
            );
            if ( is_wp_error( $color_result ) ) {
                wp_send_json_error(
                    array( 'message' => $color_result->get_error_message() ),
                    500
                );
            }
        }

        update_option( self::OPTION_NAME, array_replace( $saved_options, $sanitized ) );

        wp_send_json_success(
            array( 'message' => __( 'Settings saved', 'lahuta-rest-api' ) )
        );
    }

    private function save_frontend_colors_and_build( array $options ): true|\WP_Error {
        $theme_directory = get_stylesheet_directory();
        $styles_directory = trailingslashit( $theme_directory ) . 'src/styles';

        if ( ! is_dir( $styles_directory ) ) {
            return new \WP_Error(
                'lahuta_theme_styles_directory_missing',
                __( 'The active theme is missing src/styles. Install and activate the complete Vue frontend theme, including src/styles/variables.scss, then follow its README.md and the Frontend dynamic variables section in TECHNICAL.md.', 'lahuta-rest-api' )
            );
        }

        $theme_realpath = realpath( $theme_directory );
        $styles_realpath = realpath( $styles_directory );
        $theme_realpath = false !== $theme_realpath ? wp_normalize_path( $theme_realpath ) : false;
        $styles_realpath = false !== $styles_realpath ? wp_normalize_path( $styles_realpath ) : false;
        $theme_prefix = false !== $theme_realpath ? trailingslashit( $theme_realpath ) : '';
        if (
            false === $theme_realpath
            || false === $styles_realpath
            || 0 !== strncasecmp( $styles_realpath, $theme_prefix, strlen( $theme_prefix ) )
        ) {
            return new \WP_Error(
                'lahuta_theme_styles_directory_invalid',
                __( 'The active theme styles directory is not a valid writable theme path.', 'lahuta-rest-api' )
            );
        }

        $required_files = array(
            $theme_realpath . DIRECTORY_SEPARATOR . 'package.json',
            $theme_realpath . DIRECTORY_SEPARATOR . 'vite.config.js',
            $styles_realpath . DIRECTORY_SEPARATOR . 'main.scss',
        );
        foreach ( $required_files as $required_file ) {
            if ( ! is_file( $required_file ) || ! is_readable( $required_file ) ) {
                return new \WP_Error(
                    'lahuta_vue_frontend_missing',
                    __( 'The active theme does not contain the complete Vue/Vite frontend. Install and activate the full theme, including package.json, vite.config.js, and src files, then follow its README.md and the Frontend dynamic variables section in TECHNICAL.md.', 'lahuta-rest-api' )
                );
            }
        }

        if ( ! is_writable( $styles_realpath ) ) {
            return new \WP_Error(
                'lahuta_theme_styles_not_writable',
                __( 'The active theme src/styles directory is not writable by PHP. Check theme file permissions before saving frontend colors.', 'lahuta-rest-api' )
            );
        }

        $main_scss = file_get_contents( $styles_realpath . DIRECTORY_SEPARATOR . 'main.scss' );
        if (
            ! is_string( $main_scss )
            || ! preg_match( '/@(?:use|forward|import)\s+[\'"][^\'"]*variables(?:\.scss)?[\'"]/', $main_scss )
        ) {
            return new \WP_Error(
                'lahuta_theme_variables_not_imported',
                __( 'The active theme src/styles/main.scss must import variables.scss before frontend colors can be applied.', 'lahuta-rest-api' )
            );
        }

        $variables_file = $styles_realpath . DIRECTORY_SEPARATOR . 'variables.scss';
        if (
            is_link( $variables_file )
            || ( file_exists( $variables_file ) && ! is_file( $variables_file ) )
            || ( file_exists( $variables_file ) && ! is_writable( $variables_file ) )
        ) {
            return new \WP_Error(
                'lahuta_theme_variables_not_writable',
                __( 'The active theme src/styles/variables.scss is not writable. Check theme file permissions before saving frontend colors.', 'lahuta-rest-api' )
            );
        }

        $previous_contents = is_file( $variables_file )
            ? file_get_contents( $variables_file )
            : null;
        if ( false === $previous_contents ) {
            return new \WP_Error(
                'lahuta_theme_variables_unreadable',
                __( 'The active theme src/styles/variables.scss could not be read.', 'lahuta-rest-api' )
            );
        }

        $colors = self::get_frontend_colors( $options );
        $new_contents = self::get_frontend_variables_scss( $colors );
        $variables_changed = $previous_contents !== $new_contents;
        if ( $variables_changed ) {
            $bytes_written = file_put_contents( $variables_file, $new_contents, LOCK_EX );
            if ( false === $bytes_written || strlen( $new_contents ) !== $bytes_written ) {
                if ( ! $this->restore_frontend_variables_file( $variables_file, $previous_contents ) ) {
                    error_log( '[Lahuta] Could not restore src/styles/variables.scss after a failed write.' );
                    return new \WP_Error(
                        'lahuta_theme_variables_restore_failed',
                        __( 'Frontend colors could not be written and the previous color file could not be restored. Check the PHP error log and theme file permissions.', 'lahuta-rest-api' )
                    );
                }
                return new \WP_Error(
                    'lahuta_theme_variables_write_failed',
                    __( 'Frontend colors could not be written to the active theme. Check file permissions and try again.', 'lahuta-rest-api' )
                );
            }
        }

        $build_outputs_exist = self::has_frontend_build_outputs( $theme_realpath );
        if ( ! $variables_changed && $build_outputs_exist ) {
            return true;
        }

        $build_result = $this->run_frontend_build( $theme_realpath );
        if ( is_wp_error( $build_result ) ) {
            if ( $variables_changed && ! $this->restore_frontend_variables_file( $variables_file, $previous_contents ) ) {
                error_log( '[Lahuta] Could not restore src/styles/variables.scss after a failed frontend build.' );
                return new \WP_Error(
                    'lahuta_theme_variables_restore_failed',
                    __( 'The frontend build failed and the previous color file could not be restored. Check the PHP error log and theme file permissions.', 'lahuta-rest-api' )
                );
            }
            return $build_result;
        }

        return true;
    }

    private function run_frontend_build( string $theme_directory ): true|\WP_Error {
        if ( ! function_exists( 'proc_open' ) ) {
            return new \WP_Error(
                'lahuta_frontend_build_unavailable',
                __( 'PHP cannot start the frontend build because proc_open is unavailable. Enable proc_open or run npm run build manually in the active theme directory.', 'lahuta-rest-api' )
            );
        }

        $log_file = wp_tempnam( 'lahuta-frontend-build' );
        if ( ! is_string( $log_file ) || '' === $log_file ) {
            return new \WP_Error(
                'lahuta_frontend_build_log_failed',
                __( 'A temporary log file could not be created for the frontend build.', 'lahuta-rest-api' )
            );
        }

        $descriptors = array(
            0 => array( 'pipe', 'r' ),
            1 => array( 'file', $log_file, 'w' ),
            2 => array( 'redirect', 1 ),
        );
        $process = proc_open( 'npm run build', $descriptors, $pipes, $theme_directory );
        if ( ! is_resource( $process ) ) {
            unlink( $log_file );
            return new \WP_Error(
                'lahuta_frontend_build_start_failed',
                __( 'PHP could not start npm run build. Ensure Node.js and npm are available to the web-server user.', 'lahuta-rest-api' )
            );
        }

        if ( isset( $pipes[0] ) && is_resource( $pipes[0] ) ) {
            fclose( $pipes[0] );
        }

        $exit_code = proc_close( $process );
        $build_output = file_get_contents( $log_file );
        unlink( $log_file );

        if ( 0 !== $exit_code ) {
            error_log(
                sprintf(
                    '[Lahuta] npm run build failed with exit code %d. Output: %s',
                    $exit_code,
                    is_string( $build_output ) ? substr( $build_output, 0, 4000 ) : ''
                )
            );
            return new \WP_Error(
                'lahuta_frontend_build_failed',
                sprintf(
                    /* translators: %d: npm process exit code. */
                    __( 'The frontend build failed with exit code %d. Check that Node.js and npm are available to PHP, then review the PHP error log.', 'lahuta-rest-api' ),
                    $exit_code
                )
            );
        }

        if ( ! self::has_frontend_build_outputs( $theme_directory ) ) {
            return new \WP_Error(
                'lahuta_frontend_build_output_missing',
                __( 'npm run build completed without producing the expected theme index.html and build-assets CSS. Check the active theme Vite configuration.', 'lahuta-rest-api' )
            );
        }

        return true;
    }

    private static function has_frontend_build_outputs( string $theme_directory ): bool {
        $index_file = $theme_directory . DIRECTORY_SEPARATOR . 'index.html';
        if ( ! is_file( $index_file ) || ! is_readable( $index_file ) ) {
            return false;
        }

        $html = file_get_contents( $index_file );
        if (
            ! is_string( $html )
            || ! preg_match( '/(?:href|src)=["\']\.\/build-assets\/([^"\']+\.css)["\']/', $html, $matches )
            || ! preg_match( '/(?:href|src)=["\']\.\/build-assets\/([^"\']+\.js)["\']/', $html, $script_matches )
        ) {
            return false;
        }

        $assets_directory = $theme_directory . DIRECTORY_SEPARATOR . 'build-assets';
        $css_file = $assets_directory . DIRECTORY_SEPARATOR . basename( $matches[1] );
        $script_file = $assets_directory . DIRECTORY_SEPARATOR . basename( $script_matches[1] );

        return is_file( $css_file )
            && is_readable( $css_file )
            && is_file( $script_file )
            && is_readable( $script_file );
    }

    private function restore_frontend_variables_file( string $variables_file, ?string $previous_contents ): bool {
        if ( null === $previous_contents ) {
            return ! file_exists( $variables_file ) || unlink( $variables_file );
        }

        $bytes_written = file_put_contents( $variables_file, $previous_contents, LOCK_EX );
        return false !== $bytes_written && strlen( $previous_contents ) === $bytes_written;
    }

    private static function get_frontend_colors( array $options ): array {
        $colors = array();
        foreach ( self::FRONTEND_COLOR_FIELDS as $color_name => $field_id ) {
            $value = $options[ $field_id ] ?? self::DEFAULT_FRONTEND_COLORS[ $color_name ];
            $colors[ $color_name ] = is_string( $value )
                ? sanitize_hex_color( $value ) ?: self::DEFAULT_FRONTEND_COLORS[ $color_name ]
                : self::DEFAULT_FRONTEND_COLORS[ $color_name ];
        }

        return $colors;
    }

    private static function get_frontend_variables_scss( array $colors ): string {
        $lines = array( '// Generated from the Lahuta Plugin Settings color controls.' );
        foreach ( array_keys( self::FRONTEND_COLOR_FIELDS ) as $color_name ) {
            $variable_name = 'color-' . $color_name;
            $lines[] = '$' . $variable_name . ': ' . $colors[ $color_name ] . ';';
        }

        $lines[] = '';
        $lines[] = ':root {';
        foreach ( array_keys( self::FRONTEND_COLOR_FIELDS ) as $color_name ) {
            $variable_name = 'color-' . $color_name;
            $lines[] = '    --lahuta-' . $color_name . ': #{' . '$' . $variable_name . '};';
        }
        $lines[] = '}';

        return implode( "\n", $lines ) . "\n";
    }

    public static function get_saved_options(): array {
        $options = get_option( self::OPTION_NAME, array() );
        return is_array( $options ) ? $options : array();
    }

    public static function is_contact_form_enabled(): bool {
        $options = self::get_saved_options();
        return rest_sanitize_boolean( $options[ self::CONTACT_FORM_ENABLED_FIELD ] ?? true );
    }

    public static function get_public_contact_settings(): array {
        $options = self::get_saved_options();
        $address_enabled = rest_sanitize_boolean( $options[ self::CONTACT_ADDRESS_ENABLED_FIELD ] ?? false );
        $extra_content_enabled = rest_sanitize_boolean( $options[ self::CONTACT_EXTRA_CONTENT_ENABLED_FIELD ] ?? false );
        $contact_page_image_enabled = rest_sanitize_boolean( $options[ self::CONTACT_PAGE_IMAGE_ENABLED_FIELD ] ?? false );
        $phone_enabled = rest_sanitize_boolean( $options[ self::CONTACT_PHONE_ENABLED_FIELD ] ?? false );
        $phone_value = $options[ self::CONTACT_PHONE_FIELD ] ?? '';
        $phone_number = is_string( $phone_value ) ? self::sanitize_contact_phone( $phone_value ) : null;
        $contact_page_image_id = self::get_contact_page_image_id( $options[ self::CONTACT_PAGE_IMAGE_FIELD ] ?? 0 );
        $contact_page_image_url = '';
        if ( $contact_page_image_enabled && $contact_page_image_id ) {
            $contact_page_image_url = wp_get_original_image_url( $contact_page_image_id );
            if ( ! is_string( $contact_page_image_url ) || '' === $contact_page_image_url ) {
                $contact_page_image_url = wp_get_attachment_image_url( $contact_page_image_id, 'full' );
            }
        }
        $address = null;
        $contact_email = $options[ self::social_profile_key( self::CONTACT_EMAIL_SOCIAL_ID ) ] ?? '';
        $contact_email = is_string( $contact_email ) ? sanitize_email( $contact_email ) : '';
        $contact_email = is_email( $contact_email ) ? $contact_email : '';
        $social_profiles = array();

        if ( $address_enabled ) {
            $address = array();
            foreach ( self::CONTACT_ADDRESS_FIELDS as $public_key => $field_id ) {
                $value = $options[ $field_id ] ?? '';
                $address[ $public_key ] = is_string( $value ) ? sanitize_text_field( $value ) : '';
            }
        }

        foreach ( self::SOCIAL_MEDIA as $social_id => $social ) {
            if ( 'url' !== ( $social['type'] ?? 'url' ) ) {
                continue;
            }

            if (
                empty( $social['required'] )
                && empty( $options[ self::social_toggle_key( $social_id ) ] )
            ) {
                continue;
            }

            $profile = $options[ self::social_profile_key( $social_id ) ] ?? '';
            if ( ! is_string( $profile ) ) {
                continue;
            }

            $profile = self::sanitize_social_profile_url( $social_id, $profile );
            if ( null === $profile || '' === $profile ) {
                continue;
            }

            $social_profiles[ $social_id ] = array(
                'label' => $social['label'],
                'url'   => $profile,
            );
        }

        $extra_content = $options[ self::CONTACT_EXTRA_CONTENT_FIELD ] ?? '';

        return array(
            'email'                        => $contact_email,
            'social_profiles'              => $social_profiles,
            'address_enabled'             => $address_enabled,
            'address'                      => $address,
            'additional_content_enabled'   => $extra_content_enabled,
            'additional_content'           => $extra_content_enabled && is_string( $extra_content )
                ? wp_kses_post( $extra_content )
                : '',
            'contact_page_image_enabled' => $contact_page_image_enabled,
            'contact_page_image'         => is_string( $contact_page_image_url ) && '' !== $contact_page_image_url
                ? esc_url_raw( $contact_page_image_url )
                : '',
            'contact_form_enabled'        => rest_sanitize_boolean( $options[ self::CONTACT_FORM_ENABLED_FIELD ] ?? true ),
            'phone_enabled'               => $phone_enabled,
            'phone_number'                => $phone_enabled && null !== $phone_number ? $phone_number : '',
        );
    }

    public static function get_public_about_settings(): array {
        $options = self::get_saved_options();

        $biography_enabled = rest_sanitize_boolean( $options[ self::ABOUT_BIOGRAPHY_ENABLED_FIELD ] ?? false );
        $image_enabled = rest_sanitize_boolean( $options[ self::ABOUT_IMAGE_ENABLED_FIELD ] ?? false );
        $resume_enabled = rest_sanitize_boolean( $options[ self::ABOUT_RESUME_ENABLED_FIELD ] ?? false );
        $statement_enabled = rest_sanitize_boolean( $options[ self::ABOUT_STATEMENT_ENABLED_FIELD ] ?? false );
        $events_enabled = rest_sanitize_boolean( $options[ self::ABOUT_EVENTS_ENABLED_FIELD ] ?? false );

        $biography = $options[ self::ABOUT_BIOGRAPHY_FIELD ] ?? '';
        $statement = $options[ self::ABOUT_STATEMENT_FIELD ] ?? '';
        $image_id = self::get_about_image_id( $options[ self::ABOUT_IMAGE_FIELD ] ?? 0 );
        $image_url = '';
        if ( $image_enabled && $image_id ) {
            $image_url = wp_get_original_image_url( $image_id );
            if ( ! is_string( $image_url ) || '' === $image_url ) {
                $image_url = wp_get_attachment_image_url( $image_id, 'full' );
            }
        }

        $resume_id = self::get_about_resume_id( $options[ self::ABOUT_RESUME_FIELD ] ?? 0 );
        $resume_url = $resume_enabled && $resume_id ? wp_get_attachment_url( $resume_id ) : false;

        $default_biography_title = __( 'About us', 'lahuta-rest-api' );
        $default_statement_title = __( 'Artist statement', 'lahuta-rest-api' );
        $default_events_title = __( 'Last 3 exhibitions', 'lahuta-rest-api' );

        return array(
            'biography_enabled' => $biography_enabled,
            'biography_title'   => self::get_about_heading(
                $options,
                self::ABOUT_BIOGRAPHY_TITLE_FIELD,
                $default_biography_title
            ),
            'biography'         => $biography_enabled && is_string( $biography )
                ? wp_kses_post( $biography )
                : '',
            'image_enabled'     => $image_enabled,
            'image'             => is_string( $image_url ) && '' !== $image_url
                ? esc_url_raw( $image_url )
                : '',
            'resume_enabled'    => $resume_enabled,
            'resume_pdf'        => is_string( $resume_url ) && '' !== $resume_url
                ? esc_url_raw( $resume_url )
                : '',
            'artist_statement_enabled' => $statement_enabled,
            'artist_statement_title'   => self::get_about_heading(
                $options,
                self::ABOUT_STATEMENT_TITLE_FIELD,
                $default_statement_title
            ),
            'artist_statement'         => $statement_enabled && is_string( $statement )
                ? wp_kses_post( $statement )
                : '',
            'last_events_enabled' => $events_enabled,
            'last_events_title'   => self::get_about_heading(
                $options,
                self::ABOUT_EVENTS_TITLE_FIELD,
                $default_events_title
            ),
        );
    }

    public static function get_public_home_settings(): array {
        $options = self::get_saved_options();
        $occupation_enabled = rest_sanitize_boolean( $options[ self::HOME_OCCUPATION_ENABLED_FIELD ] ?? false );
        $introduction_enabled = rest_sanitize_boolean( $options[ self::HOME_INTRODUCTION_ENABLED_FIELD ] ?? false );
        $about_enabled = rest_sanitize_boolean( $options[ self::HOME_ABOUT_ENABLED_FIELD ] ?? false );
        $galleries_enabled = rest_sanitize_boolean( $options[ self::HOME_GALLERIES_ENABLED_FIELD ] ?? false );
        $events_enabled = rest_sanitize_boolean( $options[ self::HOME_EVENTS_ENABLED_FIELD ] ?? false );
        $contact_cta_enabled = rest_sanitize_boolean( $options[ self::HOME_CONTACT_CTA_ENABLED_FIELD ] ?? false );

        $media_source = $options[ self::HOME_MEDIA_SOURCE_FIELD ] ?? 'image';
        $media_source = is_string( $media_source ) && in_array( $media_source, array( 'image', 'gallery' ), true )
            ? $media_source
            : 'image';

        $image_id = self::get_home_image_id( $options[ self::HOME_IMAGE_FIELD ] ?? 0 );
        if ( ! $image_id ) {
            $image_id = self::get_about_image_id( $options[ self::ABOUT_IMAGE_FIELD ] ?? 0 );
        }
        $image_url = '';
        $image_description = $options[ self::HOME_IMAGE_DESCRIPTION_FIELD ] ?? '';
        $image_description = is_string( $image_description ) ? sanitize_text_field( $image_description ) : '';
        if ( 'image' === $media_source && $image_id ) {
            $image_url = wp_get_original_image_url( $image_id );
            if ( ! is_string( $image_url ) || '' === $image_url ) {
                $image_url = wp_get_attachment_image_url( $image_id, 'full' );
            }

            if ( '' === $image_description ) {
                $attachment_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
                $image_description = is_string( $attachment_alt ) ? sanitize_text_field( $attachment_alt ) : '';
            }
        }

        $selected_gallery_id = 0;
        if ( 'gallery' === $media_source ) {
            $gallery_value = $options[ self::HOME_GALLERY_FIELD ] ?? 0;
            $candidate_id = is_scalar( $gallery_value ) ? absint( $gallery_value ) : 0;
            $gallery = $candidate_id ? get_post( $candidate_id ) : null;
            if (
                $gallery instanceof \WP_Post
                && 'lahuta_gallery' === $gallery->post_type
                && 'publish' === $gallery->post_status
                && '' === $gallery->post_password
            ) {
                $selected_gallery_id = $candidate_id;
            }
        }

        $occupation = $options[ self::HOME_OCCUPATION_FIELD ] ?? '';
        $heading = $options[ self::HOME_HEADING_FIELD ] ?? '';
        $introduction = $options[ self::HOME_INTRODUCTION_FIELD ] ?? '';
        $biography = $options[ self::ABOUT_BIOGRAPHY_FIELD ] ?? '';
        $biography = is_string( $biography ) ? wp_kses_post( $biography ) : '';
        $biography_excerpt = sanitize_text_field( wp_strip_all_tags( $biography ) );

        return array(
            'occupation_enabled' => $occupation_enabled,
            'occupation'         => $occupation_enabled && is_string( $occupation )
                ? sanitize_text_field( $occupation )
                : '',
            'introduction_enabled' => $introduction_enabled,
            'heading'              => $introduction_enabled && is_string( $heading )
                ? sanitize_text_field( $heading )
                : '',
            'introduction'         => $introduction_enabled && is_string( $introduction )
                ? wp_kses_post( $introduction )
                : '',
            'main_media_source'    => $media_source,
            'main_image'           => 'image' === $media_source && is_string( $image_url ) && '' !== $image_url
                ? array(
                    'id'          => $image_id,
                    'url'         => esc_url_raw( $image_url ),
                    'description' => $image_description,
                )
                : null,
            'image_description'    => 'image' === $media_source ? $image_description : '',
            'selected_gallery_id'  => $selected_gallery_id,
            'selected_gallery'     => null,
            'about_section_enabled' => $about_enabled,
            'about_section'        => $about_enabled
                ? array(
                    'heading'           => self::get_about_heading(
                        $options,
                        self::ABOUT_BIOGRAPHY_TITLE_FIELD,
                        __( 'About us', 'lahuta-rest-api' )
                    ),
                    'excerpt'           => '' !== $biography_excerpt
                        ? wp_trim_words( $biography_excerpt, 45 )
                        : '',
                    'read_more_text'    => __( 'Read more', 'lahuta-rest-api' ),
                    'read_more_endpoint' => rest_url( 'wp/v2/lahuta-about' ),
                )
                : null,
            'last_galleries_enabled' => $galleries_enabled,
            'last_galleries'         => array(),
            'last_events_enabled'    => $events_enabled,
            'last_events'            => array(),
            'contact_cta_enabled'    => $contact_cta_enabled,
        );
    }

    private static function get_about_heading( array $options, string $field_id, string $default ): string {
        $value = $options[ $field_id ] ?? '';
        if ( ! is_string( $value ) ) {
            return $default;
        }

        $value = trim( sanitize_text_field( $value ) );
        return '' !== $value && ! self::is_legacy_about_biography_title( $value )
            ? $value
            : $default;
    }

    private static function is_legacy_about_biography_title( string $value ): bool {
        return __( 'About Artist name', 'lahuta-rest-api' ) === trim( sanitize_text_field( $value ) );
    }

    private static function get_contact_page_image_id( $value ): int {
        if ( ! is_scalar( $value ) ) {
            return 0;
        }

        $attachment_id = absint( $value );
        return $attachment_id && wp_attachment_is_image( $attachment_id ) ? $attachment_id : 0;
    }

    private function upload_contact_page_image(): int|\WP_Error|null {
        return $this->upload_image(
            self::CONTACT_PAGE_IMAGE_FIELD,
            'contact_page_image',
            __( 'contact page image', 'lahuta-rest-api' )
        );
    }

    private function upload_about_image(): int|\WP_Error|null {
        return $this->upload_image(
            self::ABOUT_IMAGE_FIELD,
            'about_image',
            __( 'About image', 'lahuta-rest-api' )
        );
    }

    private function upload_home_image(): int|\WP_Error|null {
        return $this->upload_image(
            self::HOME_IMAGE_FIELD,
            'home_image',
            __( 'Home page image', 'lahuta-rest-api' )
        );
    }

    private function upload_image( string $field_id, string $error_prefix, string $image_label, int $parent_post_id = 0 ): int|\WP_Error|null {
        $file = $_FILES[ $field_id ] ?? null;
        if ( null === $file || ( is_array( $file ) && UPLOAD_ERR_NO_FILE === ( $file['error'] ?? null ) ) ) {
            return null;
        }

        $invalid_message = 'contact_page_image' === $error_prefix
            ? __( 'The contact page image could not be uploaded. Please try again.', 'lahuta-rest-api' )
            : sprintf(
                /* translators: %s: image field label. */
                __( 'The %s could not be uploaded. Please try again.', 'lahuta-rest-api' ),
                $image_label
            );
        if (
            ! is_array( $file )
            || UPLOAD_ERR_OK !== ( $file['error'] ?? null )
            || ! isset( $file['tmp_name'], $file['name'] )
            || ! is_string( $file['tmp_name'] )
            || ! is_string( $file['name'] )
            || ! is_uploaded_file( $file['tmp_name'] )
        ) {
            return new \WP_Error(
                'invalid_' . $error_prefix,
                $invalid_message
            );
        }

        $bytes = filesize( $file['tmp_name'] );
        $dimensions = wp_getimagesize( $file['tmp_name'] );
        $type = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], self::CONTACT_PAGE_IMAGE_MIMES );
        if (
            ! $bytes
            || $bytes > wp_max_upload_size()
            || empty( $type['type'] )
            || empty( $type['ext'] )
            || empty( $dimensions['mime'] )
            || $type['type'] !== $dimensions['mime']
            || empty( $dimensions[0] )
            || empty( $dimensions[1] )
        ) {
            return new \WP_Error(
                'invalid_' . $error_prefix,
                'contact_page_image' === $error_prefix
                    ? __( 'Choose a valid JPEG, PNG, GIF, or WebP image within the upload limit.', 'lahuta-rest-api' )
                    : sprintf(
                        /* translators: %s: image field label. */
                        __( 'Choose a valid JPEG, PNG, GIF, or WebP image for %s within the upload limit.', 'lahuta-rest-api' ),
                        $image_label
                    )
            );
        }

        if ( $dimensions[0] * $dimensions[1] > self::CONTACT_PAGE_IMAGE_MAX_PIXELS ) {
            return new \WP_Error(
                $error_prefix . '_too_large',
                'contact_page_image' === $error_prefix
                    ? __( 'The contact page image must be at most 64 megapixels.', 'lahuta-rest-api' )
                    : sprintf(
                        /* translators: %s: image field label. */
                        __( 'The %s must be at most 64 megapixels.', 'lahuta-rest-api' ),
                        $image_label
                    )
            );
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $attachment_id = media_handle_upload(
            $field_id,
            $parent_post_id,
            array(),
            array(
                'test_form' => false,
                'mimes'     => self::CONTACT_PAGE_IMAGE_MIMES,
            )
        );

        if ( is_wp_error( $attachment_id ) ) {
            return new \WP_Error(
                $error_prefix . '_upload_failed',
                'contact_page_image' === $error_prefix
                    ? __( 'The contact page image could not be saved. Please try again.', 'lahuta-rest-api' )
                    : sprintf(
                        /* translators: %s: image field label. */
                        __( 'The %s could not be saved. Please try again.', 'lahuta-rest-api' ),
                        $image_label
                    )
            );
        }

        if ( self::ABOUT_IMAGE_FIELD === $field_id ) {
            $attachment_id = self::get_about_image_id( $attachment_id );
        } elseif ( self::HOME_IMAGE_FIELD === $field_id ) {
            $attachment_id = self::get_home_image_id( $attachment_id );
        } else {
            $attachment_id = self::get_contact_page_image_id( $attachment_id );
        }
        if ( ! $attachment_id ) {
            return new \WP_Error(
                'invalid_' . $error_prefix,
                __( 'The uploaded file is not a valid image.', 'lahuta-rest-api' )
            );
        }

        return $attachment_id;
    }

    private static function get_about_image_id( $value ): int {
        if ( ! is_scalar( $value ) ) {
            return 0;
        }

        $attachment_id = absint( $value );
        return $attachment_id && wp_attachment_is_image( $attachment_id ) ? $attachment_id : 0;
    }

    private static function get_home_image_id( $value ): int {
        if ( ! is_scalar( $value ) ) {
            return 0;
        }

        $attachment_id = absint( $value );
        return $attachment_id && wp_attachment_is_image( $attachment_id ) ? $attachment_id : 0;
    }

    private function upload_about_resume(): int|\WP_Error|null {
        $file = $_FILES[ self::ABOUT_RESUME_FIELD ] ?? null;
        if ( null === $file || ( is_array( $file ) && UPLOAD_ERR_NO_FILE === ( $file['error'] ?? null ) ) ) {
            return null;
        }

        if (
            ! is_array( $file )
            || UPLOAD_ERR_OK !== ( $file['error'] ?? null )
            || ! isset( $file['tmp_name'], $file['name'] )
            || ! is_string( $file['tmp_name'] )
            || ! is_string( $file['name'] )
            || ! is_uploaded_file( $file['tmp_name'] )
        ) {
            return new \WP_Error(
                'invalid_about_resume',
                __( 'The resume PDF could not be uploaded. Please try again.', 'lahuta-rest-api' )
            );
        }

        $bytes = filesize( $file['tmp_name'] );
        $type = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], self::ABOUT_RESUME_MIMES );
        $signature = file_get_contents( $file['tmp_name'], false, null, 0, 5 );
        if (
            ! $bytes
            || $bytes > wp_max_upload_size()
            || 'application/pdf' !== ( $type['type'] ?? '' )
            || 'pdf' !== ( $type['ext'] ?? '' )
            || '%PDF-' !== $signature
        ) {
            return new \WP_Error(
                'invalid_about_resume',
                __( 'Choose a valid PDF file within the upload limit.', 'lahuta-rest-api' )
            );
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';

        $attachment_id = media_handle_upload(
            self::ABOUT_RESUME_FIELD,
            0,
            array(),
            array(
                'test_form' => false,
                'mimes'     => self::ABOUT_RESUME_MIMES,
            )
        );

        if ( is_wp_error( $attachment_id ) ) {
            return new \WP_Error(
                'about_resume_upload_failed',
                __( 'The resume PDF could not be saved. Please try again.', 'lahuta-rest-api' )
            );
        }

        $attachment_id = self::get_about_resume_id( $attachment_id );
        if ( ! $attachment_id ) {
            return new \WP_Error(
                'invalid_about_resume',
                __( 'The uploaded file is not a valid PDF.', 'lahuta-rest-api' )
            );
        }

        return $attachment_id;
    }

    private static function get_about_resume_id( $value ): int {
        if ( ! is_scalar( $value ) ) {
            return 0;
        }

        $attachment_id = absint( $value );
        return $attachment_id
            && 'attachment' === get_post_type( $attachment_id )
            && 'application/pdf' === get_post_mime_type( $attachment_id )
                ? $attachment_id
                : 0;
    }

    private static function is_within_max_length( array $field, string $value ): bool {
        if ( ! isset( $field['max_length'] ) || ! is_int( $field['max_length'] ) ) {
            return true;
        }

        $length = function_exists( 'mb_strlen' )
            ? mb_strlen( $value, 'UTF-8' )
            : strlen( $value );

        return $length <= $field['max_length'];
    }

    private static function sanitize_contact_phone( string $value ): ?string {
        $value = trim( sanitize_text_field( $value ) );
        if ( '' === $value ) {
            return '';
        }

        if ( strlen( $value ) > self::CONTACT_PHONE_MAX_LENGTH || 1 !== preg_match( '/\A\+?[0-9][0-9(). -]*\z/', $value ) ) {
            return null;
        }

        $digits = preg_replace( '/\D/', '', $value );
        if ( ! is_string( $digits ) || strlen( $digits ) < 7 || strlen( $digits ) > 15 ) {
            return null;
        }

        return $value;
    }

    private function get_fields(): array {

        $gallery_options = self::get_published_gallery_options();
        $fields = array(
            self::HOME_OCCUPATION_ENABLED_FIELD => array(
                'label'   => __( 'Show artist occupation on the Home page', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::HOME_FEATURES_SECTION,
            ),
            self::HOME_INTRODUCTION_ENABLED_FIELD => array(
                'label'   => __( 'Show Home page heading and introduction', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::HOME_FEATURES_SECTION,
            ),
            self::HOME_MEDIA_SOURCE_FIELD => array(
                'label'   => __( 'Home page main media source', 'lahuta-rest-api' ),
                'type'    => 'select',
                'default' => 'image',
                'section' => self::HOME_FEATURES_SECTION,
                'options' => array(
                    'image'   => __( 'Home page image', 'lahuta-rest-api' ),
                    'gallery' => __( 'Gallery', 'lahuta-rest-api' ),
                ),
            ),
            self::HOME_ABOUT_ENABLED_FIELD => array(
                'label'   => __( 'Show About section with a Read more link', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::HOME_FEATURES_SECTION,
            ),
            self::HOME_GALLERIES_ENABLED_FIELD => array(
                'label'   => __( 'Show the latest two galleries', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::HOME_FEATURES_SECTION,
            ),
            self::HOME_EVENTS_ENABLED_FIELD => array(
                'label'   => __( 'Show the latest four events', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::HOME_FEATURES_SECTION,
            ),
            self::HOME_CONTACT_CTA_ENABLED_FIELD => array(
                'label'   => __( 'Show the contact call to action', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::HOME_FEATURES_SECTION,
            ),
            self::HOME_HEADING_FIELD => array(
                'label'      => __( 'Home page heading', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::HOME_CONTENT_SECTION,
                'max_length' => self::HOME_HEADING_MAX_LENGTH,
                'attributes' => array(
                    'maxlength'   => self::HOME_HEADING_MAX_LENGTH,
                    'placeholder' => __( 'Enter a heading', 'lahuta-rest-api' ),
                ),
            ),
            self::HOME_INTRODUCTION_FIELD => array(
                'label'      => __( 'Short introduction', 'lahuta-rest-api' ),
                'type'       => 'wysiwyg',
                'default'    => '',
                'section'    => self::HOME_CONTENT_SECTION,
                'max_length' => self::HOME_INTRODUCTION_MAX_LENGTH,
            ),
            self::HOME_OCCUPATION_FIELD => array(
                'label'      => __( 'Artist occupation or main activity', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::HOME_CONTENT_SECTION,
                'max_length' => self::HOME_OCCUPATION_MAX_LENGTH,
                'attributes' => array(
                    'maxlength'   => self::HOME_OCCUPATION_MAX_LENGTH,
                    'placeholder' => __( 'Painting & mixed media', 'lahuta-rest-api' ),
                ),
            ),
            self::HOME_IMAGE_FIELD => array(
                'label'       => __( 'Home page main image', 'lahuta-rest-api' ),
                'type'        => 'image',
                'default'     => 0,
                'section'     => self::HOME_CONTENT_SECTION,
                'description' => __( 'Upload a Home-specific image. Until then, the existing About artist image remains in use.', 'lahuta-rest-api' ),
            ),
            self::HOME_IMAGE_DESCRIPTION_FIELD => array(
                'label'      => __( 'Home page image description', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::HOME_CONTENT_SECTION,
                'max_length' => self::HOME_IMAGE_DESCRIPTION_MAX_LENGTH,
                'attributes' => array(
                    'maxlength' => self::HOME_IMAGE_DESCRIPTION_MAX_LENGTH,
                ),
            ),
            self::HOME_GALLERY_FIELD => array(
                'label'       => __( 'Select a Home page gallery', 'lahuta-rest-api' ),
                'type'        => 'select',
                'default'     => '',
                'section'     => self::HOME_CONTENT_SECTION,
                'options'     => $gallery_options,
                'description' => 1 === count( $gallery_options )
                    ? __( 'No published galleries are available. Add and publish a gallery first.', 'lahuta-rest-api' )
                    : __( 'Choose the published gallery used as the Home page main media.', 'lahuta-rest-api' ),
            ),
            self::CONTACT_ADDRESS_ENABLED_FIELD => array(
                'label'   => __( 'Show address on the contact page', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::CONTACT_FEATURES_SECTION,
            ),
            self::CONTACT_ADDRESS_STREET_FIELD => array(
                'label'      => __( 'Street and house number', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::CONTACT_PAGE_SECTION,
                'max_length' => 255,
                'attributes' => array(
                    'maxlength'   => 255,
                    'autocomplete' => 'address-line1',
                ),
            ),
            self::CONTACT_ADDRESS_LINE_2_FIELD => array(
                'label'      => __( 'Address line 2 (apartment, suite, etc.)', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::CONTACT_PAGE_SECTION,
                'max_length' => 255,
                'attributes' => array(
                    'maxlength'   => 255,
                    'autocomplete' => 'address-line2',
                ),
            ),
            self::CONTACT_ADDRESS_POSTAL_CODE_FIELD => array(
                'label'      => __( 'Postal / ZIP code', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::CONTACT_PAGE_SECTION,
                'max_length' => 32,
                'attributes' => array(
                    'maxlength'   => 32,
                    'autocomplete' => 'postal-code',
                ),
            ),
            self::CONTACT_ADDRESS_LOCALITY_FIELD => array(
                'label'      => __( 'City / locality', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::CONTACT_PAGE_SECTION,
                'max_length' => 100,
                'attributes' => array(
                    'maxlength'   => 100,
                    'autocomplete' => 'address-level2',
                ),
            ),
            self::CONTACT_ADDRESS_REGION_FIELD => array(
                'label'      => __( 'State / region / province', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::CONTACT_PAGE_SECTION,
                'max_length' => 100,
                'attributes' => array(
                    'maxlength'   => 100,
                    'autocomplete' => 'address-level1',
                ),
            ),
            self::CONTACT_ADDRESS_COUNTRY_FIELD => array(
                'label'      => __( 'Country', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'section'    => self::CONTACT_PAGE_SECTION,
                'max_length' => 100,
                'attributes' => array(
                    'maxlength'   => 100,
                    'autocomplete' => 'country-name',
                ),
            ),
            self::CONTACT_EXTRA_CONTENT_ENABLED_FIELD => array(
                'label'   => __( 'Show additional contact information', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::CONTACT_FEATURES_SECTION,
            ),
            self::CONTACT_EXTRA_CONTENT_FIELD => array(
                'label'      => __( 'Additional contact information', 'lahuta-rest-api' ),
                'type'       => 'wysiwyg',
                'default'    => '',
                'section'    => self::CONTACT_PAGE_SECTION,
                'max_length' => self::CONTACT_EXTRA_CONTENT_MAX_LENGTH,
            ),
            self::CONTACT_PAGE_IMAGE_ENABLED_FIELD => array(
                'label'   => __( 'Show contact page image', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::CONTACT_FEATURES_SECTION,
            ),
            self::CONTACT_PAGE_IMAGE_FIELD => array(
                'label'   => __( 'Contact page image', 'lahuta-rest-api' ),
                'type'    => 'image',
                'default' => 0,
                'section' => self::CONTACT_PAGE_SECTION,
            ),
            self::CONTACT_FORM_ENABLED_FIELD => array(
                'label'   => __( 'Show the contact form', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => true,
                'section' => self::CONTACT_FEATURES_SECTION,
            ),
            self::CONTACT_PHONE_ENABLED_FIELD => array(
                'label'   => __( 'Show phone number', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::CONTACT_FEATURES_SECTION,
            ),
            self::CONTACT_PHONE_FIELD => array(
                'label'      => __( 'Phone number', 'lahuta-rest-api' ),
                'type'       => 'tel',
                'default'    => '',
                'section'    => self::CONTACT_PAGE_SECTION,
                'max_length' => self::CONTACT_PHONE_MAX_LENGTH,
                'attributes' => array(
                    'maxlength'   => self::CONTACT_PHONE_MAX_LENGTH,
                    'autocomplete' => 'tel',
                    'placeholder' => __( '+49 30 123456', 'lahuta-rest-api' ),
                ),
            ),
            self::ABOUT_BIOGRAPHY_ENABLED_FIELD => array(
                'label'   => __( 'Show biography / about text', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::ABOUT_FEATURES_SECTION,
            ),
            self::ABOUT_IMAGE_ENABLED_FIELD => array(
                'label'   => __( 'Show artist image', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::ABOUT_FEATURES_SECTION,
            ),
            self::ABOUT_RESUME_ENABLED_FIELD => array(
                'label'   => __( 'Enable PDF resume / biography', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::ABOUT_FEATURES_SECTION,
            ),
            self::ABOUT_STATEMENT_ENABLED_FIELD => array(
                'label'   => __( 'Show artist statement', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::ABOUT_FEATURES_SECTION,
            ),
            self::ABOUT_EVENTS_ENABLED_FIELD => array(
                'label'   => __( 'Show the last 3 events', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::ABOUT_FEATURES_SECTION,
            ),
            self::ABOUT_BIOGRAPHY_TITLE_FIELD => array(
                'label'      => __( 'Biography section heading', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => __( 'About us', 'lahuta-rest-api' ),
                'section'    => self::ABOUT_LABELS_SECTION,
                'max_length' => self::ABOUT_TITLE_MAX_LENGTH,
                'attributes' => array(
                    'maxlength'   => self::ABOUT_TITLE_MAX_LENGTH,
                    'placeholder' => __( 'About us', 'lahuta-rest-api' ),
                ),
            ),
            self::ABOUT_STATEMENT_TITLE_FIELD => array(
                'label'      => __( 'Artist statement section heading', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => __( 'Artist statement', 'lahuta-rest-api' ),
                'section'    => self::ABOUT_LABELS_SECTION,
                'max_length' => self::ABOUT_TITLE_MAX_LENGTH,
                'attributes' => array(
                    'maxlength'   => self::ABOUT_TITLE_MAX_LENGTH,
                    'placeholder' => __( 'Artist statement', 'lahuta-rest-api' ),
                ),
            ),
            self::ABOUT_EVENTS_TITLE_FIELD => array(
                'label'      => __( 'Events section heading', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => __( 'Last 3 exhibitions', 'lahuta-rest-api' ),
                'section'    => self::ABOUT_LABELS_SECTION,
                'max_length' => self::ABOUT_TITLE_MAX_LENGTH,
                'attributes' => array(
                    'maxlength'   => self::ABOUT_TITLE_MAX_LENGTH,
                    'placeholder' => __( 'Last 3 exhibitions', 'lahuta-rest-api' ),
                ),
            ),
            self::ABOUT_BIOGRAPHY_FIELD => array(
                'label'      => __( 'About the artist', 'lahuta-rest-api' ),
                'type'       => 'wysiwyg',
                'default'    => '',
                'section'    => self::ABOUT_CONTENT_SECTION,
                'max_length' => self::ABOUT_CONTENT_MAX_LENGTH,
            ),
            self::ABOUT_IMAGE_FIELD => array(
                'label'   => __( 'Artist image', 'lahuta-rest-api' ),
                'type'    => 'image',
                'default' => 0,
                'section' => self::ABOUT_CONTENT_SECTION,
            ),
            self::ABOUT_RESUME_FIELD => array(
                'label'   => __( 'Resume / biography PDF', 'lahuta-rest-api' ),
                'type'    => 'file',
                'default' => 0,
                'section' => self::ABOUT_CONTENT_SECTION,
            ),
            self::ABOUT_STATEMENT_FIELD => array(
                'label'      => __( 'Artist statement', 'lahuta-rest-api' ),
                'type'       => 'wysiwyg',
                'default'    => '',
                'section'    => self::ABOUT_CONTENT_SECTION,
                'max_length' => self::ABOUT_CONTENT_MAX_LENGTH,
            ),
            'lahuta-gallery-date-created' => array(
                'label'   => __( 'Allow gallery date created', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::GALLERY_SECTION,
            ),
            'lahuta-image-date-created' => array(
                'label'   => __( 'Allow image date created', 'lahuta-rest-api' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::GALLERY_SECTION,
            ),
            'lahuta-artist-type' => array(
                'label'   => __( 'Artist type', 'lahuta-rest-api' ),
                'type'    => 'select',
                'default' => 'other',
                'section' => self::GALLERY_SECTION,
                'options' => array(
                    'other'        => __( 'Other creative professions', 'lahuta-rest-api' ),
                    'musician'     => __( 'Musician', 'lahuta-rest-api' ),
                    'painter'      => __( 'Painter', 'lahuta-rest-api' ),
                    'photographer' => __( 'Photographer', 'lahuta-rest-api' ),
                    'designer'     => __( 'Designer', 'lahuta-rest-api' ),
                    'actor'        => __( 'Actor / Actress', 'lahuta-rest-api' ),
                    'writer'       => __( 'Writer / Author / Poet', 'lahuta-rest-api' ),
                ),
            ),
            /* Sample additional fields for future use 
            'lahuta-gallery-description' => array(
                'label'   => __( 'Allow gallery description', 'lahuta-rest-api' ),
                'type'    => 'text',
                'default' => '',
                'attributes' => array(
                    'placeholder' => __( 'Enter gallery description', 'lahuta-rest-api' ),
                ),
            ), 
            'gallery-title' => array(
                'label'      => __( 'Gallery title', 'lahuta-rest-api' ),
                'type'       => 'text',
                'default'    => '',
                'attributes' => array( 'maxlength' => 100 ),
            ),*/
            
        );

        foreach ( self::FRONTEND_COLOR_FIELDS as $color_name => $field_id ) {
            $fields[ $field_id ] = array(
                'label'   => sprintf(
                    /* translators: %s: frontend color name. */
                    __( '%s color', 'lahuta-rest-api' ),
                    ucfirst( $color_name )
                ),
                'type'    => 'color',
                'default' => self::DEFAULT_FRONTEND_COLORS[ $color_name ],
                'section' => self::FRONTEND_STYLING_SECTION,
            );
        }

        foreach ( self::SOCIAL_MEDIA as $social_id => $social ) {
            $required = ! empty( $social['required'] );
            $profile_type = isset( $social['type'] ) ? $social['type'] : 'url';
            if ( ! $required ) {
                $fields[ self::social_toggle_key( $social_id ) ] = array(
                    'label'   => $social['label'],
                    'type'    => 'checkbox',
                    'default' => false,
                    'section' => self::SOCIAL_SECTION,
                );
            }

            $profile_field = array(
                'label'         => $social['label'],
                'type'          => $profile_type,
                'default'       => '',
                'section'       => self::CONTACT_SECTION,
                'required'      => $required,
                'attributes'    => array(
                    'maxlength'   => 2048,
                    'required'    => $required,
                ),
            );

            if ( 'email' === $profile_type ) {
                $profile_field['attributes']['placeholder'] = 'name@example.com';
                $profile_field['attributes']['autocomplete'] = 'email';
            } elseif ( 'url' === $profile_type ) {
                $profile_field['social_network'] = $social_id;
                $profile_field['attributes']['placeholder'] = 'https://';
                $profile_field['attributes']['autocomplete'] = 'url';
            }

            $fields[ self::social_profile_key( $social_id ) ] = $profile_field;
        }

        foreach ( ArtistEvents::configurable_fields() as $key => $field ) {
            $fields[ $key ] = array(
                'label'   => $field['label'],
                'type'    => 'checkbox',
                'default' => false,
                'section' => self::EVENT_SECTION,
            );
        }

        return $fields;
    }

    private static function get_published_gallery_options(): array {
        $options = array(
            '' => __( 'Select a gallery', 'lahuta-rest-api' ),
        );
        $galleries = get_posts(
            array(
                'post_type'              => 'lahuta_gallery',
                'post_status'            => 'publish',
                'has_password'           => false,
                'posts_per_page'         => -1,
                'orderby'                => 'title',
                'order'                  => 'ASC',
                'no_found_rows'          => true,
                'ignore_sticky_posts'    => true,
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
            )
        );

        foreach ( $galleries as $gallery ) {
            if ( ! $gallery instanceof \WP_Post || 'lahuta_gallery' !== $gallery->post_type ) {
                continue;
            }

            $options[ (string) $gallery->ID ] = sanitize_text_field( get_the_title( $gallery ) );
        }

        return $options;
    }

    private static function social_toggle_key( string $social_id ): string {
        return 'lahuta-social-enable-' . $social_id;
    }

    private static function social_profile_key( string $social_id ): string {
        return 'lahuta-contact-' . $social_id;
    }

    private static function sanitize_social_profile_url( string $social_id, string $value ): ?string {

        $value = trim( $value );
        if ( '' === $value ) {
            return '';
        }

        if ( ! isset( self::SOCIAL_MEDIA[ $social_id ] ) ) {
            return null;
        }

        $url = esc_url_raw( $value, array( 'http', 'https' ) );
        $parts = wp_parse_url( $url );

        if (
            '' === $url
            || ! is_array( $parts )
            || empty( $parts['scheme'] )
            || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true )
            || empty( $parts['host'] )
            || isset( $parts['user'] )
            || isset( $parts['pass'] )
        ) {
            return null;
        }

        $host = strtolower( rtrim( $parts['host'], '.' ) );
        foreach ( self::SOCIAL_MEDIA[ $social_id ]['domains'] as $domain ) {
            if (
                $host === $domain
                || (
                    strlen( $host ) > strlen( $domain )
                    && substr( $host, -strlen( $domain ) - 1 ) === '.' . $domain
                )
            ) {
                return $url;
            }
        }

        return null;
    }

    private function get_sections(): array {

        return array(
            self::HOME_FEATURES_SECTION => array(
                'title'       => __( 'Home Page Features', 'lahuta-rest-api' ),
                'description' => __( 'Choose which Home page sections are enabled. Disabling a feature keeps its saved content.', 'lahuta-rest-api' ),
            ),
            self::HOME_CONTENT_SECTION => array(
                'title'       => __( 'Home Page Content', 'lahuta-rest-api' ),
                'description' => __( 'Add the heading, short introduction, occupation, and media details for the Home page.', 'lahuta-rest-api' ),
            ),
            self::CONTACT_FEATURES_SECTION => array(
                'title'       => __( 'Contact Page Features', 'lahuta-rest-api' ),
                'description' => __( 'Choose which contact-page features are shown. Disabling a feature keeps its saved content.', 'lahuta-rest-api' ),
            ),
            self::CONTACT_PAGE_SECTION => array(
                'title'       => __( 'Contact Page Content', 'lahuta-rest-api' ),
                'description' => __( 'Enter the contact details and additional information to show. Phone numbers may include 7 to 15 digits with an optional leading plus sign and common formatting characters.', 'lahuta-rest-api' ),
            ),
            self::ABOUT_FEATURES_SECTION => array(
                'title'       => __( 'About Page Features', 'lahuta-rest-api' ),
                'description' => __( 'Choose which About page content is enabled. Disabling a feature keeps its saved content.', 'lahuta-rest-api' ),
            ),
            self::ABOUT_LABELS_SECTION => array(
                'title'       => __( 'About Page Section Headings', 'lahuta-rest-api' ),
                'description' => __( 'Customize the headings used for the biography, artist statement, and event sections.', 'lahuta-rest-api' ),
            ),
            self::ABOUT_CONTENT_SECTION => array(
                'title'       => __( 'About Page Content', 'lahuta-rest-api' ),
                'description' => __( 'Add the biography and artist statement, and upload an artist image or PDF resume.', 'lahuta-rest-api' ),
            ),
            self::GALLERY_SECTION => array(
                'title' => __( 'Gallery Settings', 'lahuta-rest-api' ),
                'description' => __( 'Manage general plugin settings.', 'lahuta-rest-api' ),
            ),
            self::EVENT_SECTION => array(
                'title' => __( 'Event Settings', 'lahuta-rest-api' ),
                'description' => __( 'Choose which fields appear when users add or edit an event.', 'lahuta-rest-api' ),
            ),
            self::SOCIAL_SECTION => array(
                'title' => __( 'Social Media', 'lahuta-rest-api' ),
                'description' => __( 'Choose which optional social profile fields are available on the Contact tab. Instagram, Facebook, YouTube, and Behance are always required.', 'lahuta-rest-api' ),
            ),
            self::CONTACT_SECTION => array(
                'title'       => __( 'Social Media', 'lahuta-rest-api' ),
                'description' => __( 'Instagram, Facebook, YouTube, and Behance profile URLs are required. Other enabled profile URLs are optional.', 'lahuta-rest-api' ),
            ),
            self::FRONTEND_STYLING_SECTION => array(
                'title' => __( 'Frontend Styling', 'lahuta-rest-api' ),
                'description' => __( 'Choose the seven main frontend colors. Defaults are in src/styles/variables.scss. Saving updates that file in the active Vue theme and builds its assets with npm run build.', 'lahuta-rest-api' ),
            ),
        );
    }

}
