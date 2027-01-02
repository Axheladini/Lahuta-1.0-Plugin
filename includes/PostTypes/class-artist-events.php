<?php

namespace LahutaRestAPI\PostTypes;

defined( 'ABSPATH' ) || exit;

final class ArtistEvents {

    public const POST_TYPE = 'lahuta_events';

    public function register(): void {

        $actions = array(
           'register_post_type', 
           'register_meta',
        );

       foreach ( $actions as $action ) {

         add_action( 'init', array( $this, $action ) );

       }
       
    }

    /* Register the custom post type for events */
    public function register_post_type(): void {

        $labels = array(
            'name'               => __( 'Events', 'lahuta-rest-api' ),
            'singular_name'      => __( 'Event', 'lahuta-rest-api' ),
            'add_new_item'       => __( 'Add New Event', 'lahuta-rest-api' ),
            'edit_item'          => __( 'Edit Event', 'lahuta-rest-api' ),
            'new_item'           => __( 'New Event', 'lahuta-rest-api' ),
            'view_item'          => __( 'View Event', 'lahuta-rest-api' ),
            'search_items'       => __( 'Search Events', 'lahuta-rest-api' ),
            'not_found'          => __( 'No events found', 'lahuta-rest-api' ),
            'menu_name'          => __( 'Events', 'lahuta-rest-api' ),
        );

        register_post_type(
            self::POST_TYPE,
            array(
                'labels'          => $labels,
                'public'          => true,
                'show_ui'         => true,
                'show_in_menu'    => 'lahuta-admin',
                'show_in_rest'    => true,
                'rest_base'       => 'events',
                'has_archive'     => true,
                'rewrite'         => array(
                    'slug' => 'events',
                ),
                'menu_icon'       => 'dashicons-star-half',
                'supports'        => array(
                    'title',
                    'editor',
                    'thumbnail',
                    'excerpt',
                    'author',
                    'revisions',
                    'custom-fields',
                )
            )
        );
    }
   

    public function register_meta(): void {
        $this->register_meta_fields( self::essential_fields() );

        // Keep the original time keys available for existing REST clients.
        $this->register_meta_fields(
            array(
                'start_time'        => array( 'type' => 'time' ),
                'end_time'          => array( 'type' => 'time' ),
                'lahuta_event_time' => array( 'type' => 'textarea' ),
            )
        );

        /*REGISTER OPTIONAL META FIELDS STARTS HERE*/
        $this->register_meta_fields( self::optional_fields() );
        /**REGISTER OPTIONAL META FIELDS ENDS HERE**/

        /*REGISTER ADVANCED META FIELDS STARTS HERE*/
        $this->register_meta_fields( self::advanced_fields() );
        /**REGISTER ADVANCED META FIELDS ENDS HERE**/
    }

    public static function essential_fields(): array {
        return array(
            'lahuta_event_category'      => array( 'label' => __( 'Event category', 'lahuta-rest-api' ), 'type' => 'select' ),
            'event_date'                 => array( 'label' => __( 'Start date', 'lahuta-rest-api' ), 'type' => 'date' ),
            'lahuta_event_starting_time' => array( 'label' => __( 'Start time', 'lahuta-rest-api' ), 'type' => 'time' ),
            'ende_date'                  => array( 'label' => __( 'End date', 'lahuta-rest-api' ), 'type' => 'date' ),
            'lahuta_event_endning_time'  => array( 'label' => __( 'End time', 'lahuta-rest-api' ), 'type' => 'time' ),
            'lahuta_event_status'        => array( 'label' => __( 'Event status', 'lahuta-rest-api' ), 'type' => 'select' ),
        );
    }

    public static function configurable_fields(): array {
        return self::optional_fields() + self::advanced_fields();
    }

    private static function optional_fields(): array {
        return array(
            'lahuta_event_venue'                 => array( 'label' => __( 'Venue', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_address'               => array( 'label' => __( 'Address', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_city'                  => array( 'label' => __( 'City', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_country'               => array( 'label' => __( 'Country', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_maps_url'              => array( 'label' => __( 'Google Maps', 'lahuta-rest-api' ), 'type' => 'url' ),
            'lahuta_event_ticket_url'            => array( 'label' => __( 'Ticket URL', 'lahuta-rest-api' ), 'type' => 'url' ),
            'lahuta_event_ticket_price'          => array( 'label' => __( 'Ticket price', 'lahuta-rest-api' ), 'type' => 'decimal' ),
            'lahuta_event_booking_required'     => array( 'label' => __( 'Booking required', 'lahuta-rest-api' ), 'type' => 'checkbox' ),
            'lahuta_event_organizer'             => array( 'label' => __( 'Organizer', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_external_url'          => array( 'label' => __( 'External event', 'lahuta-rest-api' ), 'type' => 'url' ),
            'lahuta_event_registration_deadline' => array( 'label' => __( 'Registration deadline', 'lahuta-rest-api' ), 'type' => 'date' ),
            'lahuta_event_gallery'               => array( 'label' => __( 'Event gallery', 'lahuta-rest-api' ), 'type' => 'gallery' ),
            'lahuta_event_video_url'             => array( 'label' => __( 'Video', 'lahuta-rest-api' ), 'type' => 'url' ),
            'lahuta_event_email'                 => array( 'label' => __( 'Contact email', 'lahuta-rest-api' ), 'type' => 'email' ),
            'lahuta_event_phone'                 => array( 'label' => __( 'Contact phone', 'lahuta-rest-api' ), 'type' => 'tel' ),
        );
    }

    private static function advanced_fields(): array {
        return array(
            'lahuta_event_participants'                    => array( 'label' => __( 'Participating artists', 'lahuta-rest-api' ), 'type' => 'textarea' ),
            'lahuta_event_lineup'                           => array( 'label' => __( 'Lineup', 'lahuta-rest-api' ), 'type' => 'textarea' ),
            'lahuta_event_duration'                        => array( 'label' => __( 'Duration', 'lahuta-rest-api' ), 'type' => 'time' ),
            'lahuta_event_medium'                          => array( 'label' => __( 'Medium / technique', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_collection_name'                 => array( 'label' => __( 'Collection name', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_collection_book_title'           => array( 'label' => __( 'Book title', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_collection_film_title'           => array( 'label' => __( 'Film title', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_collection_film_age_restriction' => array( 'label' => __( 'Age restriction', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_collection_film_language'        => array( 'label' => __( 'Language', 'lahuta-rest-api' ), 'type' => 'text' ),
            'lahuta_event_capacity'                        => array( 'label' => __( 'Capacity', 'lahuta-rest-api' ), 'type' => 'integer' ),
            'lahuta_event_online_link'                     => array( 'label' => __( 'Online event', 'lahuta-rest-api' ), 'type' => 'url' ),
        );
    }

    private function register_meta_fields( array $fields ): void {
        $meta_types = array( 'checkbox' => 'boolean', 'decimal' => 'number', 'integer' => 'integer', 'gallery' => 'integer' );
        $defaults   = array( 'boolean' => false, 'number' => 0.0, 'integer' => 0, 'string' => '' );

        foreach ( $fields as $key => $field ) {
            $input_type = $field['type'];
            $meta_type  = $meta_types[ $input_type ] ?? 'string';

            register_post_meta(
                self::POST_TYPE,
                $key,
                array(
                    'type'              => $meta_type,
                    'single'            => true,
                    'show_in_rest'      => true,
                    'sanitize_callback' => static function ( $value ) use ( $input_type, $defaults, $meta_type ) {
                        return self::sanitize_meta_value( $input_type, $value ) ?? $defaults[ $meta_type ];
                    },
                    'auth_callback'     => array( $this, 'meta_auth_callback' ),
                )
            );
        }
    }

    public static function sanitize_meta_value( string $type, $value ) {
        if ( 'checkbox' === $type ) {
            if ( in_array( $value, array( true, '1', 1 ), true ) ) {
                return true;
            }

            return in_array( $value, array( false, '0', 0 ), true ) ? false : null;
        }

        if ( ! is_string( $value ) && ! is_int( $value ) && ! is_float( $value ) ) {
            return null;
        }

        $value = trim( (string) $value );
        if ( '' === $value ) {
            return null;
        }

        switch ( $type ) {
            case 'date':
                if ( ! preg_match( '/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $parts ) ) {
                    return null;
                }
                return checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] ) ? $value : null;

            case 'time':
                return preg_match( '/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $value ) ? $value : null;

            case 'url':
                $url   = esc_url_raw( $value, array( 'http', 'https' ) );
                $parts = wp_parse_url( $url );
                return preg_match( '~\Ahttps?://~i', $value ) && ! empty( $parts['host'] )
                    && ! isset( $parts['user'] ) && ! isset( $parts['pass'] ) ? $url : null;

            case 'email':
                return is_email( $value ) ? sanitize_email( $value ) : null;

            case 'decimal':
                return preg_match( '/\A\d+(?:\.\d{1,2})?\z/', $value ) && is_finite( (float) $value ) ? (float) $value : null;

            case 'integer':
                $number = filter_var( $value, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 0 ) ) );
                return false === $number ? null : $number;

            case 'gallery':
                $gallery_id = filter_var( $value, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
                if ( false === $gallery_id ) {
                    return null;
                }

                $gallery = get_post( $gallery_id );
                return $gallery && 'lahuta_gallery' === $gallery->post_type && 'publish' === $gallery->post_status
                    ? $gallery_id
                    : null;

            case 'textarea':
                $value = sanitize_textarea_field( $value );
                break;

            default:
                $value = sanitize_text_field( $value );
        }

        return '' === $value ? null : $value;
    }

    public function meta_auth_callback( $allowed, $meta_key, $post_id, $user_id ): bool {
        return user_can( $user_id, 'edit_post', $post_id );
    }
}
