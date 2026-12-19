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

    private const OPTION_GROUP = 'lahuta_plugin_settings_group';
    private const OPTION_NAME = 'lahuta_plugin_settings';
    private const NONCE_ACTION = 'lahuta_plugin_settings_nonce';
    private const AJAX_ACTION = 'lahuta_save_plugin_settings';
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
        'instagram' => array(
            'label'    => 'Instagram',
            'domains'  => array( 'instagram.com' ),
            'required' => true,
        ),
        'facebook' => array(
            'label'    => 'Facebook',
            'domains'  => array( 'facebook.com', 'fb.com' ),
            'required' => true,
        ),
        'youtube' => array(
            'label'    => 'YouTube',
            'domains'  => array( 'youtube.com', 'youtu.be' ),
            'required' => true,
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
            'required' => true,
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

        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'wp_ajax_' . self::AJAX_ACTION, array( $this, 'ajax_save_settings' ) );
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

        wp_localize_script(
            'lahuta-script',
            'LahutaPluginSettings',
            array(
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( self::NONCE_ACTION ),
                'action'  => self::AJAX_ACTION,
                'strings' => array(
                    'saving' => __( 'Saving settings...', 'lahuta-plugin' ),
                    'saved'  => __( 'Settings saved', 'lahuta-plugin' ),
                    'error'  => __( 'Could not save settings. Please try again.', 'lahuta-plugin' ),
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
            wp_die( esc_html__( 'Unsupported plugin setting field type.', 'lahuta-plugin' ) );
        }

        printf(
            '<input class="regular-text" type="%1$s" id="%2$s" name="%3$s" value="%4$s"%5$s>',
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

        printf(
            '<section class="lahuta-settings-section lahuta-settings-section-%1$s"><h5>%2$s</h5>',
            esc_attr( sanitize_html_class( $section_id ) ),
            esc_html( $section['title'] )
        );

        if ( ! empty( $section['description'] ) ) {
            printf( '<p class="lahuta-settings-section-description">%s</p>', esc_html( $section['description'] ) );
        }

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
            echo '</div></div>';
            ++$rendered_fields;
        }

        if ( self::CONTACT_SECTION === $section_id && 0 === $rendered_fields ) {
            echo '<p class="lahuta-settings-empty">' . esc_html__( 'No social media fields are available.', 'lahuta-plugin' ) . '</p>';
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
            return sanitize_textarea_field( $value );
        }

        if ( 'email' === $type ) {
            $email = sanitize_email( $value );
            return is_email( $email ) ? $email : '';
        }

        if ( 'url' === $type ) {
            if ( ! empty( $field['social_network'] ) ) {
                return $this->sanitize_social_profile_url( $field['social_network'], $value ) ?? '';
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
            wp_send_json_error( array( 'message' => __( 'This action requires a POST request.', 'lahuta-plugin' ) ), 405 );
        }

        check_ajax_referer( self::NONCE_ACTION, 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error(
                array( 'message' => __( 'You do not have permission to change plugin settings.', 'lahuta-plugin' ) ),
                403
            );
        }

        if ( ! isset( $_POST[ self::OPTION_NAME ] ) || ! is_array( $_POST[ self::OPTION_NAME ] ) ) {
            wp_send_json_error(
                array( 'message' => __( 'The submitted settings are invalid.', 'lahuta-plugin' ) ),
                400
            );
        }

        $section_id = $_POST['settings_section'] ?? self::PLUGIN_SETTINGS_SECTION;
        $allowed_sections = array(
            self::PLUGIN_SETTINGS_SECTION => array( self::GALLERY_SECTION, self::SOCIAL_SECTION ),
            self::GALLERY_SECTION         => array( self::GALLERY_SECTION ),
            self::SOCIAL_SECTION          => array( self::SOCIAL_SECTION ),
            self::EVENT_SECTION           => array( self::EVENT_SECTION ),
            self::CONTACT_SECTION         => array( self::CONTACT_SECTION ),
        );
        if ( ! is_string( $section_id ) || ! isset( $allowed_sections[ $section_id ] ) ) {
            wp_send_json_error( array( 'message' => __( 'Unknown settings section.', 'lahuta-plugin' ) ), 400 );
        }

        $fields = array_filter(
            $this->get_fields(),
            static function ( array $field ) use ( $allowed_sections, $section_id ): bool {
                return in_array( $field['section'], $allowed_sections[ $section_id ], true );
            }
        );

        $submitted = wp_unslash( $_POST[ self::OPTION_NAME ] );
        if ( ! is_array( $submitted ) ) {
            wp_send_json_error( array( 'message' => __( 'The submitted settings are invalid.', 'lahuta-plugin' ) ), 400 );
        }

        $sanitized     = array();
        $saved_options = self::get_saved_options();
        foreach ( $fields as $field_id => $field ) {
            if ( 'checkbox' === $field['type'] ) {
                $value = $submitted[ $field_id ] ?? '0';
                if ( ! is_scalar( $value ) ) {
                    wp_send_json_error( array( 'message' => __( 'The submitted settings are invalid.', 'lahuta-plugin' ) ), 400 );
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
                    wp_send_json_error( array( 'message' => __( 'The submitted settings are invalid.', 'lahuta-plugin' ) ), 400 );
                }
                $submitted_value = (string) $submitted[ $field_id ];
            }

            if ( ! empty( $field['social_network'] ) ) {
                if (
                    empty( $field['required'] )
                    && empty( $saved_options[ self::social_toggle_key( $field['social_network'] ) ] )
                ) {
                    wp_send_json_error(
                        array( 'message' => __( 'This social media field is not enabled.', 'lahuta-plugin' ) ),
                        400
                    );
                }

                $value = $this->sanitize_social_profile_url(
                    $field['social_network'],
                    $submitted_value
                );
                if ( null === $value ) {
                    wp_send_json_error(
                        array( 'message' => sprintf(
                            /* translators: %s: social media platform name. */
                            __( 'Enter a valid HTTP or HTTPS %s profile URL.', 'lahuta-plugin' ),
                            self::SOCIAL_MEDIA[ $field['social_network'] ]['label']
                        ) ),
                        400
                    );
                }
                if ( ! empty( $field['required'] ) && '' === $value ) {
                    wp_send_json_error(
                        array( 'message' => sprintf(
                            /* translators: %s: social media platform name. */
                            __( 'The %s profile URL is required.', 'lahuta-plugin' ),
                            self::SOCIAL_MEDIA[ $field['social_network'] ]['label']
                        ) ),
                        400
                    );
                }
                $sanitized[ $field_id ] = $value;
                continue;
            }

            $sanitized[ $field_id ] = $this->sanitize_field_value( $field, $submitted_value );
        }

        update_option( self::OPTION_NAME, array_replace( $saved_options, $sanitized ) );

        wp_send_json_success(
            array( 'message' => __( 'Settings saved', 'lahuta-plugin' ) )
        );
    }

    public static function get_saved_options(): array {
        $options = get_option( self::OPTION_NAME, array() );
        return is_array( $options ) ? $options : array();
    }

    private function get_fields(): array {

        $fields = array(
            'lahuta-gallery-date-created' => array(
                'label'   => __( 'Allow gallery date created', 'lahuta-plugin' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => 'lahuta_gallery_settings',
            ),
            'lahuta-image-date-created' => array(
                'label'   => __( 'Allow image date created', 'lahuta-plugin' ),
                'type'    => 'checkbox',
                'default' => false,
                'section' => 'lahuta_gallery_settings',
            ),
            'lahuta-artist-type' => array(
                'label'   => __( 'Artist type', 'lahuta-plugin' ),
                'type'    => 'select',
                'default' => 'other',
                'section' => 'lahuta_gallery_settings',
                'options' => array(
                    'other'        => __( 'Other creative professions', 'lahuta-plugin' ),
                    'musician'     => __( 'Musician', 'lahuta-plugin' ),
                    'painter'      => __( 'Painter', 'lahuta-plugin' ),
                    'photographer' => __( 'Photographer', 'lahuta-plugin' ),
                    'designer'     => __( 'Designer', 'lahuta-plugin' ),
                    'actor'        => __( 'Actor / Actress', 'lahuta-plugin' ),
                    'writer'       => __( 'Writer / Author / Poet', 'lahuta-plugin' ),
                ),
            ),
            /* Sample additional fields for future use 
            'lahuta-gallery-description' => array(
                'label'   => __( 'Allow gallery description', 'lahuta-plugin' ),
                'type'    => 'text',
                'default' => '',
                'attributes' => array(
                    'placeholder' => __( 'Enter gallery description', 'lahuta-plugin' ),
                ),
            ), 
            'gallery-title' => array(
                'label'      => __( 'Gallery title', 'lahuta-plugin' ),
                'type'       => 'text',
                'default'    => '',
                'attributes' => array( 'maxlength' => 100 ),
            ),*/
            
        );

        foreach ( self::SOCIAL_MEDIA as $social_id => $social ) {
            $required = ! empty( $social['required'] );
            if ( ! $required ) {
                $fields[ self::social_toggle_key( $social_id ) ] = array(
                    'label'   => $social['label'],
                    'type'    => 'checkbox',
                    'default' => false,
                    'section' => self::SOCIAL_SECTION,
                );
            }

            $fields[ self::social_profile_key( $social_id ) ] = array(
                'label'         => sprintf(
                    /* translators: %s: social media platform name. */
                    __( '%s profile URL', 'lahuta-plugin' ),
                    $social['label']
                ),
                'type'          => 'url',
                'default'       => '',
                'section'       => self::CONTACT_SECTION,
                'social_network' => $social_id,
                'required'      => $required,
                'attributes'    => array(
                    'placeholder' => 'https://',
                    'maxlength'   => 2048,
                    'autocomplete' => 'url',
                    'required'    => $required,
                ),
            );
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

    private static function social_toggle_key( string $social_id ): string {
        return 'lahuta-social-enable-' . $social_id;
    }

    private static function social_profile_key( string $social_id ): string {
        return 'lahuta-contact-' . $social_id;
    }

    private function sanitize_social_profile_url( string $social_id, string $value ): ?string {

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
            'lahuta_gallery_settings' => array(
                'title' => __( 'Gallery Settings', 'lahuta-plugin' ),
                'description' => __( 'Manage general plugin settings.', 'lahuta-plugin' ),
            ),
            'lahuta_event_settings' => array(
                'title' => __( 'Event Settings', 'lahuta-plugin' ),
                'description' => __( 'Choose which fields appear when users add or edit an event.', 'lahuta-plugin' ),
            ),
            self::SOCIAL_SECTION => array(
                'title' => __( 'Social Media', 'lahuta-plugin' ),
                'description' => __( 'Choose which optional social profile fields are available on the Contact tab. Instagram, Facebook, YouTube, and Behance are always required.', 'lahuta-plugin' ),
            ),
            self::CONTACT_SECTION => array(
                'title' => __( 'Social Profiles', 'lahuta-plugin' ),
                'description' => __( 'Instagram, Facebook, YouTube, and Behance profile URLs are required. Other enabled profile URLs are optional.', 'lahuta-plugin' ),
            ),
        );
    }

}
