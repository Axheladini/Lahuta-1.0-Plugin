<?php

namespace LahutaRestAPI\REST;

use LahutaRestAPI\Admin\LahutaPluginSettings;
use LahutaRestAPI\PostTypes\ArtistEvents;

defined( 'ABSPATH' ) || exit;

final class LahutaHomeApi {

    private const REST_NAMESPACE = 'wp/v2';
    private const REST_ROUTE = '/lahuta-home';
    private const GALLERY_POST_TYPE = 'lahuta_gallery';
    private const GALLERY_IMAGE_POST_TYPE = 'lahuta_gallery_image';
    private const GALLERY_LIMIT = 2;
    private const EVENT_LIMIT = 4;

    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }

    public function register_routes(): void {
        register_rest_route(
            self::REST_NAMESPACE,
            self::REST_ROUTE,
            array(
                array(
                    'methods'             => \WP_REST_Server::READABLE,
                    'callback'            => array( $this, 'get_home_settings' ),
                    'permission_callback' => '__return_true',
                ),
            )
        );
    }

    public function get_home_settings(): \WP_REST_Response {
        $settings = LahutaPluginSettings::get_public_home_settings();

        if ( $settings['selected_gallery_id'] ) {
            $settings['selected_gallery'] = $this->get_gallery( $settings['selected_gallery_id'] );
        }

        $settings['last_galleries'] = $settings['last_galleries_enabled']
            ? $this->get_last_galleries()
            : array();
        $settings['last_events'] = $settings['last_events_enabled']
            ? $this->get_last_events()
            : array();

        return new \WP_REST_Response( $settings, 200 );
    }

    private function get_last_galleries(): array {
        $galleries = get_posts(
            array(
                'post_type'              => self::GALLERY_POST_TYPE,
                'post_status'            => 'publish',
                'has_password'           => false,
                'posts_per_page'         => self::GALLERY_LIMIT,
                'orderby'                => 'date',
                'order'                  => 'DESC',
                'no_found_rows'          => true,
                'ignore_sticky_posts'    => true,
                'suppress_filters'       => false,
                'update_post_meta_cache' => true,
                'update_post_term_cache' => false,
            )
        );

        $results = array();
        foreach ( $galleries as $gallery ) {
            if ( ! $gallery instanceof \WP_Post || self::GALLERY_POST_TYPE !== $gallery->post_type ) {
                continue;
            }

            $results[] = $this->get_gallery_summary( $gallery );
        }

        return $results;
    }

    private function get_gallery( int $gallery_id ): ?array {
        $gallery = get_post( $gallery_id );
        if (
            ! $gallery instanceof \WP_Post
            || self::GALLERY_POST_TYPE !== $gallery->post_type
            || 'publish' !== $gallery->post_status
            || '' !== $gallery->post_password
        ) {
            return null;
        }

        return $this->get_gallery_summary( $gallery );
    }

    private function get_gallery_summary( \WP_Post $gallery ): array {
        $gallery_date = get_post_meta( $gallery->ID, 'gallery_created_date', true );
        $gallery_date = is_string( $gallery_date )
            ? ArtistEvents::sanitize_meta_value( 'date', $gallery_date )
            : null;
        $excerpt = $gallery->post_excerpt;
        if ( '' === trim( $excerpt ) ) {
            $excerpt = wp_trim_words( wp_strip_all_tags( $gallery->post_content ), 32 );
        }

        return array(
            'id'           => (int) $gallery->ID,
            'name'         => sanitize_text_field( get_the_title( $gallery ) ),
            'slug'         => sanitize_title( $gallery->post_name ),
            'status'       => 'publish',
            'date'         => get_the_date( DATE_W3C, $gallery ),
            'time'         => get_the_time( 'H:i', $gallery ),
            'created_date' => is_string( $gallery_date ) ? $gallery_date : '',
            'excerpt'      => sanitize_text_field( $excerpt ),
            'permalink'    => esc_url_raw( get_permalink( $gallery ) ),
            'main_image'   => $this->get_gallery_main_image( (int) $gallery->ID ),
        );
    }

    private function get_gallery_main_image( int $gallery_id ): ?array {
        $images = get_posts(
            array(
                'post_type'              => self::GALLERY_IMAGE_POST_TYPE,
                'post_status'            => 'publish',
                'has_password'           => false,
                'posts_per_page'         => 1,
                'orderby'                => 'menu_order',
                'order'                  => 'ASC',
                'no_found_rows'          => true,
                'meta_query'             => array(
                    'relation' => 'AND',
                    array(
                        'key'     => 'gallery_id_custom',
                        'value'   => $gallery_id,
                        'compare' => '=',
                        'type'    => 'NUMERIC',
                    ),
                    array(
                        'key'     => 'is_main_custom',
                        'value'   => '1',
                        'compare' => '=',
                    ),
                ),
                'update_post_meta_cache' => true,
                'update_post_term_cache' => false,
            )
        );

        $image = $images[0] ?? null;
        if ( ! $image instanceof \WP_Post || self::GALLERY_IMAGE_POST_TYPE !== $image->post_type ) {
            return null;
        }

        $attachment_id = absint( get_post_thumbnail_id( $image->ID ) );
        if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
            return null;
        }

        $image_url = wp_get_attachment_image_url( $attachment_id, 'full' );
        if ( ! is_string( $image_url ) || '' === $image_url ) {
            return null;
        }

        $thumbnail_url = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
        $alt_text = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
        $image_date = get_post_meta( $image->ID, 'image_created_date', true );
        $image_date = is_string( $image_date )
            ? ArtistEvents::sanitize_meta_value( 'date', $image_date )
            : null;

        return array(
            'id'           => $attachment_id,
            'name'         => sanitize_text_field( get_the_title( $image ) ),
            'url'          => esc_url_raw( $image_url ),
            'thumbnail'    => is_string( $thumbnail_url ) ? esc_url_raw( $thumbnail_url ) : '',
            'description'  => is_string( $alt_text ) ? sanitize_text_field( $alt_text ) : '',
            'created_date' => is_string( $image_date ) ? $image_date : '',
        );
    }

    private function get_last_events(): array {
        $events = get_posts(
            array(
                'post_type'              => ArtistEvents::POST_TYPE,
                'post_status'            => 'publish',
                'has_password'           => false,
                'posts_per_page'         => self::EVENT_LIMIT,
                'meta_key'               => 'event_date',
                'meta_type'              => 'DATE',
                'orderby'                => array(
                    'meta_value' => 'DESC',
                    'ID'         => 'DESC',
                ),
                'no_found_rows'          => true,
                'ignore_sticky_posts'    => true,
                'suppress_filters'       => false,
                'update_post_meta_cache' => true,
                'update_post_term_cache' => false,
            )
        );

        $results = array();
        foreach ( $events as $event ) {
            if ( ! $event instanceof \WP_Post || ArtistEvents::POST_TYPE !== $event->post_type ) {
                continue;
            }

            $date = ArtistEvents::sanitize_meta_value(
                'date',
                get_post_meta( $event->ID, 'event_date', true )
            );
            $end_date = ArtistEvents::sanitize_meta_value(
                'date',
                get_post_meta( $event->ID, 'ende_date', true )
            );
            $start_time = $this->get_event_time( $event->ID, 'lahuta_event_starting_time', 'start_time' );
            $end_time = $this->get_event_time( $event->ID, 'lahuta_event_endning_time', 'end_time' );
            $status_value = get_post_meta( $event->ID, 'lahuta_event_status', true );
            $status = is_scalar( $status_value ) ? sanitize_key( (string) $status_value ) : '';
            $status_labels = array(
                'upcoming'  => __( 'Upcoming', 'lahuta-rest-api' ),
                'ongoing'   => __( 'Ongoing', 'lahuta-rest-api' ),
                'completed' => __( 'Completed', 'lahuta-rest-api' ),
                'cancelled' => __( 'Cancelled', 'lahuta-rest-api' ),
                'postponed' => __( 'Postponed', 'lahuta-rest-api' ),
            );
            $image_url = get_the_post_thumbnail_url( $event, 'full' );

            $results[] = array(
                'id'           => (int) $event->ID,
                'name'         => sanitize_text_field( get_the_title( $event ) ),
                'slug'         => sanitize_title( $event->post_name ),
                'status'       => isset( $status_labels[ $status ] ) ? $status : '',
                'status_label' => $status_labels[ $status ] ?? '',
                'date'         => is_string( $date ) ? $date : '',
                'start_time'   => $start_time,
                'end_date'     => is_string( $end_date ) ? $end_date : '',
                'end_time'     => $end_time,
                'main_image'   => is_string( $image_url ) ? esc_url_raw( $image_url ) : '',
                'permalink'    => esc_url_raw( get_permalink( $event ) ),
            );
        }

        return $results;
    }

    private function get_event_time( int $event_id, string $meta_key, string $legacy_meta_key ): string {
        $value = get_post_meta( $event_id, $meta_key, true );
        if ( ! is_string( $value ) || '' === $value ) {
            $value = get_post_meta( $event_id, $legacy_meta_key, true );
        }

        $time = ArtistEvents::sanitize_meta_value( 'time', $value );
        return is_string( $time ) ? $time : '';
    }
}