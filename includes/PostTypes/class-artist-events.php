<?php

namespace LahutaRestAPI\PostTypes;

defined( 'ABSPATH' ) || exit;

final class ArtistEvents {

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
            'lahuta_events',
            array(
                'labels'          => $labels,
                'public'          => true,
                'show_ui'         => true,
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
                    'excerpt',
                    'author',
                    'revisions',
                    'custom-fields',
                )
            )
        );
    }
   

    /* Register the custom meta field for events */

    /*REGISTER ESENTIAL META FIELDS FOR EVENTS*/
    public function register_meta(): void {

        register_post_meta(
            'lahuta_events',
            'lahuta_event_category',
            array(
                'type'              => 'string',
                'single'            => true,
                'show_in_rest'      => true,
                'sanitize_callback' => 'sanitize_text_field',
                'auth_callback'     => array( $this, 'meta_auth_callback' ),
            )
        );

        register_post_meta(
            'lahuta_events', 
            'event_date', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => function( $value ) {

                $start_date = \DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $value );
                return $start_date && $start_date->format( 'Y-m-d' ) === $value ? $value : '';

            },
            'auth_callback'     => function(){
                return current_user_can( 'edit_posts' );
            }
        ]);

        register_post_meta(
            'lahuta_events',
            'start_time',
            array(
                'type'              => 'string',
                'single'            => true,
                'show_in_rest'      => true,
                'sanitize_callback' => array( $this, 'sanitize_event_time' ),
                'auth_callback'     => array( $this, 'meta_auth_callback' ),
            )
        );

        register_post_meta(
            'lahuta_events', 
            'ende_date', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => function( $value ) {

                $end_date = \DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $value );
                return $end_date && $end_date->format( 'Y-m-d' ) === $value ? $value : '';

            },
            'auth_callback'     => function(){
                return current_user_can( 'edit_posts' );
            }
        ]);

        register_post_meta(
            'lahuta_events',
            'end_time',
            array(
                'type'              => 'string',
                'single'            => true,
                'show_in_rest'      => true,
                'sanitize_callback' => array( $this, 'sanitize_event_time' ),
                'auth_callback'     => array( $this, 'meta_auth_callback' ),
            )
        );

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_time', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_address', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_city', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_country', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);
        
        register_post_meta(
            'lahuta_events', 
            'lahuta_event_maps_url', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_ticket_price', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_ticket_url', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_registration_deadline', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => function( $value ) {

                $deadline = \DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $value );
                return $deadline && $deadline->format( 'Y-m-d' ) === $value ? $value : '';

            },
            'auth_callback'     => function(){
                return current_user_can( 'edit_posts' );
            }
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_status', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_email', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_phone', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

         register_post_meta(
            'lahuta_events', 
            'lahuta_event_video_url', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

         register_post_meta(
            'lahuta_events', 
            'lahuta_event_participants', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

         register_post_meta(
            'lahuta_events', 
            'lahuta_event_lineup', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

         register_post_meta(
            'lahuta_events', 
            'lahuta_event_duration', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_medium', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_collection_name', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_collection_book_title', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_collection_film_title', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_collection_film_age_restriction', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_collection_film_language', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        register_post_meta(
            'lahuta_events', 
            'lahuta_event_capacity', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);
        
        register_post_meta(
            'lahuta_events', 
            'lahuta_event_online_link', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);



    }

    public function meta_auth_callback(
        $allowed,
        $meta_key,
        $post_id,
        $user_id,
        $cap,
        $caps
    ) {
        return user_can($user_id, 'edit_post', $post_id);
    }

    public function sanitize_event_time( $value ): string {

        if ( ! is_string( $value ) && ! is_numeric( $value ) ) {
            return '';
        }

        $value = trim( (string) $value );

        return preg_match( '/^(?:[01]\d|2[0-3]):[0-5]\d$/', $value ) ? $value : '';
    }

}
