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

    public function register_post_type(): void {

        register_post_type(
            'lahuta_events',
            array(
                'labels' => array(
                    'name'          => __( 'Lahuta Events', 'lahuta-rest-api' ),
                    'singular_name' => __( 'Lahuta Event', 'lahuta-rest-api' ),
                    'add_new_item'  => __( 'Add New Event', 'lahuta-rest-api' ),
                    'edit_item'     => __( 'Edit Event', 'lahuta-rest-api' ),
                ),
                'public'       => true,
                'show_ui'      => true,
                'show_in_rest' => true,
                'supports'     => array(
                    'title',
                    'editor',
                    'thumbnail',
                    'page-attributes',
                    'custom-fields',
                ),
            )
        );
    }

    /* Register the custom meta field for gallery ID */
    public function register_meta(): void {

        register_post_meta(
            'lahuta_events', 
            'gallery_id_custom', [
            'type'              => 'integer',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'absint',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);
     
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

}