<?php

namespace LahutaRestAPI\PostTypes;

defined( 'ABSPATH' ) || exit;

final class GalleryPostType {
 

    public function register(): void {
        
       $actions = array(
           'register_post_type', 
           'register_meta_category_id',
        );

       foreach ( $actions as $action ) {
           add_action( 'init', array( $this, $action ) );
       }

    }
    
    /* Register the custom post type for galleries */
    public function register_post_type(): void {

        $labels = array(
            'name'               => __( 'Galleries', 'lahuta-rest-api' ),
            'singular_name'      => __( 'Gallery', 'lahuta-rest-api' ),
            'add_new_item'       => __( 'Add New Gallery', 'lahuta-rest-api' ),
            'edit_item'          => __( 'Edit Gallery', 'lahuta-rest-api' ),
            'new_item'           => __( 'New Gallery', 'lahuta-rest-api' ),
            'view_item'          => __( 'View Gallery', 'lahuta-rest-api' ),
            'search_items'       => __( 'Search Galleries', 'lahuta-rest-api' ),
            'not_found'          => __( 'No galleries found', 'lahuta-rest-api' ),
            'menu_name'          => __( 'Galleries', 'lahuta-rest-api' ),
        );

        register_post_type(
            'lahuta_gallery',
            array(
                'labels'          => $labels,
                'public'          => true,
                'show_ui'         => true,
                'show_in_menu' => 'lahuta-admin',
                'show_in_rest'    => true,
                'rest_base'       => 'galleries',
                'has_archive'     => true,
                'rewrite'         => array(
                    'slug' => 'galleries',
                ),
                'menu_icon'       => 'dashicons-format-gallery',
                'supports'        => array(
                    'title',
                    'editor',
                    'excerpt',
                    'author',
                    'revisions',
                    'custom-fields',
                ),
                'taxonomies'      => array(
                    'lahuta_gallery_category',
                ),
            )
        );
    }
    
    /* Register the custom meta field for gallery category ID */
    public function register_meta_category_id(): void {

        register_post_meta(
            'lahuta_gallery', 
            'category_id_custom', [
            'type'              => 'integer',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => static function ( $value ): int {
                $id = is_int( $value ) || is_string( $value ) ? filter_var( $value, FILTER_VALIDATE_INT ) : false;
                return $id > 0 && term_exists( $id, 'lahuta_gallery_category' ) ? $id : 0;
            },
            'auth_callback'     => [$this, 'meta_auth_callback'],
        ]);

        
        register_post_meta(
            'lahuta_gallery', 
            'gallery_created_date', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => static function ( $value ): string {
                return is_string( $value ) && preg_match( '/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $parts )
                    && checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] ) ? $value : '';
            },
            'auth_callback'     => array( $this, 'meta_auth_callback' ),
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
