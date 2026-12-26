<?php

namespace LahutaRestAPI\PostTypes;

defined( 'ABSPATH' ) || exit;

final class GalleryImagePostType {

    public function register(): void {

        $actions = array(
           'register_post_type', 
           'register_meta',
        );

       foreach ( $actions as $action ) {
           add_action( 'init', array( $this, $action ) );
       }

       add_filter( 'map_meta_cap', array( $this, 'restrict_attached_image_edits' ), 10, 4 );
       add_filter( 'rest_pre_insert_lahuta_gallery_image', array( $this, 'validate_rest_gallery_link' ), 10, 2 );
       
    }

    public function register_post_type(): void {

        register_post_type(
            'lahuta_gallery_image',
            array(
                'labels' => array(
                    'name'          => __( 'Gallery Images', 'lahuta-rest-api' ),
                    'singular_name' => __( 'Gallery Image', 'lahuta-rest-api' ),
                    'add_new_item'  => __( 'Add New Gallery Image', 'lahuta-rest-api' ),
                    'edit_item'     => __( 'Edit Gallery Image', 'lahuta-rest-api' ),
                ),
                'public'       => true,
                'show_ui'      => true,
                'show_in_rest' => true,
                'show_in_menu' => 'lahuta-admin',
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
            'lahuta_gallery_image', 
            'gallery_id_custom', [
            'type'              => 'integer',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => array( $this, 'sanitize_gallery_id' ),
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);


        register_post_meta(
            'lahuta_gallery_image', 
            'image_created_date', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => static function ( $value ): string {
                return is_string( $value ) && preg_match( '/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $parts )
                    && checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] ) ? $value : '';
            },
            'auth_callback'     => array( $this, 'meta_auth_callback' ),
        ]);
        

        register_post_meta(
            'lahuta_gallery_image',
            'is_main_custom', [
            'type'              => 'boolean',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        add_filter( 'add_post_metadata', array( $this, 'restrict_gallery_link' ), 10, 4 );
        add_filter( 'update_post_metadata', array( $this, 'restrict_gallery_link' ), 10, 4 );
    }

    public function restrict_attached_image_edits( array $caps, string $cap, int $user_id, array $args ): array {
        $post_id = (int) ( $args[0] ?? 0 );
        if ( ! in_array( $cap, array( 'edit_post', 'delete_post' ), true ) || ! $post_id || 'lahuta_gallery_image' !== get_post_type( $post_id ) ) {
            return $caps;
        }

        $gallery_id = (int) get_post_meta( $post_id, 'gallery_id_custom', true );
        if ( $gallery_id && 'lahuta_gallery' === get_post_type( $gallery_id ) && ! user_can( $user_id, 'edit_post', $gallery_id ) ) {
            $caps[] = 'do_not_allow';
        }

        return $caps;
    }

    public function validate_rest_gallery_link( $prepared, \WP_REST_Request $request ) {
        if ( is_wp_error( $prepared ) ) {
            return $prepared;
        }

        $meta = $request->get_param( 'meta' );
        if ( ! is_array( $meta ) || ! array_key_exists( 'gallery_id_custom', $meta ) || null === $meta['gallery_id_custom'] ) {
            return $prepared;
        }

        $gallery_id = $this->sanitize_gallery_id( $meta['gallery_id_custom'] );
        if ( $gallery_id < 0 || ( $gallery_id && ! $this->is_gallery( $gallery_id ) ) ) {
            return new \WP_Error( 'lahuta_invalid_gallery', __( 'Select a valid gallery for this image.', 'lahuta-rest-api' ), array( 'status' => 400 ) );
        }
        if ( $gallery_id && ! current_user_can( 'edit_post', $gallery_id ) ) {
            return new \WP_Error( 'lahuta_forbidden_gallery', __( 'You cannot add images to this gallery.', 'lahuta-rest-api' ), array( 'status' => 403 ) );
        }

        return $prepared;
    }

    public function sanitize_gallery_id( $value ): int {
        if ( ! is_int( $value ) && ! is_string( $value ) ) {
            return -1;
        }

        $id = filter_var( $value, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 0 ) ) );
        return false === $id ? -1 : $id;
    }

    public function restrict_gallery_link( $result, int $post_id, string $key, $value ) {
        if ( null !== $result || 'gallery_id_custom' !== $key || 'lahuta_gallery_image' !== get_post_type( $post_id ) ) {
            return $result;
        }

        $gallery_id = $this->sanitize_gallery_id( $value );
        if ( $gallery_id < 0 || ( $gallery_id && ! $this->is_gallery( $gallery_id ) ) ) {
            return false;
        }
        if ( get_current_user_id() && ( ! current_user_can( 'edit_post', $post_id ) || ( $gallery_id && ! current_user_can( 'edit_post', $gallery_id ) ) ) ) {
            return false;
        }

        return $result;
    }

    private function is_gallery( int $gallery_id ): bool {
        return 'lahuta_gallery' === get_post_type( $gallery_id ) && 'trash' !== get_post_status( $gallery_id );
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
