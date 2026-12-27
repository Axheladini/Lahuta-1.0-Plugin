<?php

namespace LahutaRestAPI\REST;

use LahutaRestAPI\Admin\LahutaPluginSettings;
use LahutaRestAPI\PostTypes\ArtistEvents;

defined( 'ABSPATH' ) || exit;

final class LahutaAboutApi {

    private const REST_NAMESPACE = 'wp/v2';
    private const REST_ROUTE = '/lahuta-about';
    private const LAST_EVENTS_LIMIT = 3;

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
                    'callback'            => array( $this, 'get_about_settings' ),
                    'permission_callback' => '__return_true',
                ),
            )
        );
    }

    public function get_about_settings(): \WP_REST_Response {
        $settings = LahutaPluginSettings::get_public_about_settings();
        $settings['last_events'] = $settings['last_events_enabled']
            ? $this->get_last_events()
            : array();

        return new \WP_REST_Response( $settings, 200 );
    }

    private function get_last_events(): array {
        $events = get_posts(
            array(
                'post_type'              => ArtistEvents::POST_TYPE,
                'post_status'            => 'publish',
                'posts_per_page'         => self::LAST_EVENTS_LIMIT,
                'meta_key'               => 'event_date',
                'orderby'                => 'meta_value',
                'order'                  => 'DESC',
                'no_found_rows'          => true,
                'ignore_sticky_posts'    => true,
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
            )
        );

        $last_events = array();
        foreach ( $events as $event ) {
            if ( ! $event instanceof \WP_Post || ArtistEvents::POST_TYPE !== $event->post_type ) {
                continue;
            }

            $image_url = get_the_post_thumbnail_url( $event, 'full' );
            $last_events[] = array(
                'name'       => sanitize_text_field( get_the_title( $event ) ),
                'main_image' => is_string( $image_url ) ? esc_url_raw( $image_url ) : '',
                'sug'        => sanitize_title( $event->post_name ),
            );
        }

        return $last_events;
    }
}
