<?php

namespace LahutaRestAPI\Admin;

defined( 'ABSPATH' ) || exit;

final class AddNewGallery {

    private const POST_TYPE = 'lahuta_gallery';
    private const IMAGE_POST_TYPE = 'lahuta_gallery_image';
    private const TAXONOMY = 'lahuta_gallery_category';
    private const NONCE_ACTION = 'lahuta_gallery_nonce';
    private const EDITABLE_STATUSES = array( 'publish', 'future', 'draft', 'pending', 'private' );
    private const GALLERY_META_KEY = 'gallery_id_custom';
    private const MAIN_IMAGE_META_KEY = 'is_main_custom';
    private const GALLERY_CREATED_DATE_META_KEY = 'gallery_created_date';
    private const IMAGE_CREATED_DATE_META_KEY = 'image_created_date';

    private const TITLE_MIN = 5;
    private const TITLE_MAX = 200;
    private const EXCERPT_MAX = 500;
    private const IMAGE_DESCRIPTION_MAX = 2000;
    private const MAX_IMAGES = 50;
    private const MAX_IMAGE_PIXELS = 64000000;

    private const ALLOWED_MIMES = array(
        'jpg|jpeg|jpe' => 'image/jpeg',
        'png'          => 'image/png',
        'gif'          => 'image/gif',
        'webp'         => 'image/webp',
    );

    /** Posts and attachments created by the current request, removed again if it fails. */
    private array $created = array(
        'posts'       => array(),
        'attachments' => array(),
    );

    private array $edited = array();

    public function register(): void {

        add_action(
            'admin_enqueue_scripts',
            array( $this, 'enqueue_assets' )
        );

        add_action(
            'wp_ajax_lahuta_add_gallery',
            array( $this, 'ajax_save_gallery' )
        );

        add_action(
            'wp_ajax_lahuta_get_galleries',
            array( $this, 'ajax_get_galleries' )
        );

        add_action(
            'wp_ajax_lahuta_delete_gallery',
            array( $this, 'ajax_delete_gallery' )
        );
    }

    public function enqueue_assets( string $hook ): void {

        if ( 'toplevel_page_lahuta-admin' !== $hook ) {
            return;
        }

        // Loads TinyMCE so the per-image description editors can be created dynamically.
        wp_enqueue_editor();

        wp_localize_script(
            'lahuta-script',
            'LahutaGallery',
            array(
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( self::NONCE_ACTION ),
                'settings' => array(
                    'galleryDateCreatedEnabled' => $this->is_setting_enabled( 'lahuta-gallery-date-created' ),
                    'imageDateCreatedEnabled'   => $this->is_setting_enabled( 'lahuta-image-date-created' ),
                ),
                'limits'  => array(
                    'titleMin'    => self::TITLE_MIN,
                    'titleMax'    => self::TITLE_MAX,
                    'excerptMax'  => self::EXCERPT_MAX,
                    'descMax'     => self::IMAGE_DESCRIPTION_MAX,
                    'maxImages'   => self::MAX_IMAGES,
                ),
                'strings' => array(
                    'add'              => __( 'Add Gallery', 'lahuta-rest-api' ),
                    'update'           => __( 'Update Gallery', 'lahuta-rest-api' ),
                    'saving'           => __( 'Saving gallery...', 'lahuta-rest-api' ),
                    'edit'             => __( 'Edit', 'lahuta-rest-api' ),
                    'delete'           => __( 'Delete', 'lahuta-rest-api' ),
                    'remove'           => __( 'Remove', 'lahuta-rest-api' ),
                    'imageTitle'       => __( 'Image title', 'lahuta-rest-api' ),
                    'imageDescription' => __( 'Image description', 'lahuta-rest-api' ),
                    'dateDescription'  => __( 'Image or event date', 'lahuta-rest-api' ),
                    'mainImage'        => __( 'Main image', 'lahuta-rest-api' ),
                    'mainImageRequired'=> __( 'Select exactly one image as the main image before saving.', 'lahuta-rest-api' ),
                    'replaceThumb'     => __( 'Replace image (optional)', 'lahuta-rest-api' ),
                    'titleError'       => __( 'Image title is required and must be between 5 and 200 characters.', 'lahuta-rest-api' ),
                    'descError'        => __( 'Image description is required and must not exceed 2000 characters.', 'lahuta-rest-api' ),
                    'dateError'        => __( 'Image date is required.', 'lahuta-rest-api' ),
                    'invalidFile'      => __( 'Only jpg, jpeg, png, gif and webp images are allowed.', 'lahuta-rest-api' ),
                    'tooManyImages'    => __( 'You can add up to 50 images per gallery.', 'lahuta-rest-api' ),
                    'fixImageErrors'   => __( 'Please fix the errors in the highlighted images.', 'lahuta-rest-api' ),
                    'noGalleries'      => __( 'No galleries found.', 'lahuta-rest-api' ),
                    'noMatching'       => __( 'No galleries match your search.', 'lahuta-rest-api' ),
                    'loading'          => __( 'Loading galleries...', 'lahuta-rest-api' ),
                    'uncategorized'    => __( 'None', 'lahuta-rest-api' ),
                    'page'             => __( 'Page', 'lahuta-rest-api' ),
                    'of'               => __( 'of', 'lahuta-rest-api' ),
                    'previous'         => __( 'Previous', 'lahuta-rest-api' ),
                    'next'             => __( 'Next', 'lahuta-rest-api' ),
                    /* translators: %s: Gallery title. */
                    'deleteConfirm'    => __( 'Delete the gallery "%s" and all of its images? This cannot be undone.', 'lahuta-rest-api' ),
                    'requestFailed'    => __( 'The request failed. Please try again.', 'lahuta-rest-api' ),
                    'jqueryMissing'    => __( 'jQuery is not available. Reload the page and try again.', 'lahuta-rest-api' ),
                ),
            )
        );
    }

    /**
     * Creates or updates a gallery together with its images.
     */
    public function ajax_save_gallery(): void {
        $this->authorize_request();
        $gallery_id = $this->requested_gallery_id();
        $gallery    = $this->authorize_save( $gallery_id );
        $data       = $this->validate_request( $gallery_id );

        foreach ( $data['images'] as &$image ) {
            $key = 'image_thumbnail_' . $image['index'];
            if ( ! $this->has_file( $key ) ) {
                continue;
            }

            if ( ! current_user_can( 'upload_files' ) ) {
                $this->fail( __( 'You do not have permission to upload files.', 'lahuta-rest-api' ), 403 );
            }

            $attachment = $this->upload_file( $key, 0 );
            if ( is_wp_error( $attachment ) || ! wp_get_attachment_image_url( $attachment, 'thumbnail' ) ) {
                $this->fail( __( 'An image could not be uploaded. The gallery was not saved.', 'lahuta-rest-api' ), 400 );
            }

            $image['attachment'] = $attachment;
        }
        unset( $image );

        $post_data = array(
            'post_type'    => self::POST_TYPE,
            'post_title'   => $data['title'],
            'post_content' => $data['description'],
            'post_excerpt' => $data['excerpt'],
        );

        if ( $gallery ) {
            $this->remember_post( $gallery, array( 'category_id_custom', self::GALLERY_CREATED_DATE_META_KEY ), self::TAXONOMY );
            $post_data['ID'] = $gallery->ID;
            $result          = wp_update_post( wp_slash( $post_data ), true );
        } else {
            $post_data['post_status'] = 'publish';
            $result = wp_insert_post( wp_slash( $post_data ), true );
        }

        if ( is_wp_error( $result ) || ! $result ) {
            $this->fail( __( 'The gallery could not be saved.', 'lahuta-rest-api' ), 500 );
        }

        $gallery_id = (int) $result;

        if ( ! $data['is_edit'] ) {
            $this->created['posts'][] = $gallery_id;
        }

        $terms = wp_set_object_terms( $gallery_id, array( $data['category_id'] ), self::TAXONOMY );

        if ( is_wp_error( $terms ) ) {
            $this->fail( __( 'The gallery category could not be saved.', 'lahuta-rest-api' ), 500 );
        }
   
        if ( ! $this->write_meta( $gallery_id, 'category_id_custom', $data['category_id'] ) ) {
            $this->fail( __( 'The gallery category could not be saved.', 'lahuta-rest-api' ), 500 );
        }
        if ( '' !== $data['created_date'] ) {
            if ( ! $this->write_meta( $gallery_id, self::GALLERY_CREATED_DATE_META_KEY, $data['created_date'] ) ) {
                $this->fail( __( 'The gallery date could not be saved.', 'lahuta-rest-api' ), 500 );
            }
        }

        foreach ( $data['images'] as $position => $image ) {
            $saved = $this->save_image( $gallery_id, $image, $position, $gallery ? $gallery->post_status : 'publish' );

            if ( is_wp_error( $saved ) ) {
                $this->fail( __( 'A gallery image could not be saved.', 'lahuta-rest-api' ), 500 );
            }
        }

        foreach ( $data['removed_images'] as $image_id ) {
            $image = get_post( $image_id );
            if ( ! $image || self::IMAGE_POST_TYPE !== $image->post_type
                || $gallery_id !== (int) get_post_meta( $image_id, self::GALLERY_META_KEY, true )
                || ! current_user_can( 'delete_post', $image_id ) ) {
                $this->fail( __( 'A gallery image could not be removed.', 'lahuta-rest-api' ), 409 );
            }

            $this->remember_post( $image, array( '_wp_trash_meta_status', '_wp_trash_meta_time' ) );
            if ( ! $this->write_meta( $image_id, '_wp_trash_meta_status', $image->post_status )
                || ! $this->write_meta( $image_id, '_wp_trash_meta_time', time() )
                || is_wp_error( wp_update_post( array( 'ID' => $image_id, 'post_status' => 'trash' ), true ) ) ) {
                $this->fail( __( 'A gallery image could not be removed.', 'lahuta-rest-api' ), 500 );
            }
        }

        wp_send_json_success(
            array(
                'message' => $data['is_edit']
                    ? __( 'Gallery updated successfully.', 'lahuta-rest-api' )
                    : __( 'Gallery created successfully.', 'lahuta-rest-api' ),
                'gallery' => $this->format_gallery( get_post( $gallery_id ) ),
            )
        );
    }

    public function ajax_get_galleries(): void {
        $this->authorize_request();

        $galleries = get_posts(
            array(
                'post_type'      => self::POST_TYPE,
                'post_status'    => self::EDITABLE_STATUSES,
                'posts_per_page' => -1,
                'orderby'        => 'date',
                'order'          => 'DESC',
            )
        );

        $galleries = array_filter(
            $galleries,
            static function ( \WP_Post $gallery ): bool {
                return current_user_can( 'edit_post', $gallery->ID );
            }
        );
        wp_send_json_success( array_values( array_map( array( $this, 'format_gallery' ), $galleries ) ) );
    }

    public function ajax_delete_gallery(): void {

        $this->authorize_request();
        $gallery_id = $this->requested_gallery_id();

        if ( ! $gallery_id || self::POST_TYPE !== get_post_type( $gallery_id ) ) {
            wp_send_json_error(
                array( 'message' => __( 'The gallery could not be found.', 'lahuta-rest-api' ) ),
                404
            );
        }

        if ( ! current_user_can( 'delete_post', $gallery_id ) ) {
            wp_send_json_error(
                array( 'message' => __( 'You do not have permission to delete this gallery.', 'lahuta-rest-api' ) ),
                403
            );
        }

        $images = $this->get_image_posts( $gallery_id );
        foreach ( $images as $image ) {
            if ( ! current_user_can( 'delete_post', $image->ID ) ) {
                $this->fail( __( 'You do not have permission to delete all images in this gallery.', 'lahuta-rest-api' ), 403 );
            }
        }

        foreach ( $images as $image ) {
            if ( ! wp_delete_post( $image->ID, true ) ) {
                $this->fail( __( 'An image could not be deleted.', 'lahuta-rest-api' ), 500 );
            }
        }

        if ( ! wp_delete_post( $gallery_id, true ) ) {
            wp_send_json_error(
                array( 'message' => __( 'The gallery could not be deleted.', 'lahuta-rest-api' ) ),
                500
            );
        }

        wp_send_json_success(
            array( 'message' => __( 'Gallery deleted successfully.', 'lahuta-rest-api' ) )
        );
    }

    private function authorize_request(): void {
        if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
            $this->fail( __( 'This action requires a POST request.', 'lahuta-rest-api' ), 405 );
        }

        if ( ! check_ajax_referer( self::NONCE_ACTION, 'nonce', false ) || ! current_user_can( 'manage_options' ) ) {
            $this->fail( __( 'You cannot manage galleries. Reload the page and try again.', 'lahuta-rest-api' ), 403 );
        }
    }

    private function requested_gallery_id(): int {
        $value = $_POST['gallery_id'] ?? '';
        $id    = '' === $value ? 0 : $this->positive_id( $value );
        if ( null === $id ) {
            $this->fail( __( 'The gallery ID is invalid.', 'lahuta-rest-api' ) );
        }

        return $id;
    }

    private function authorize_save( int $gallery_id ): ?\WP_Post {
        $taxonomy = get_taxonomy( self::TAXONOMY );
        if ( ! $taxonomy || ! current_user_can( $taxonomy->cap->assign_terms ) ) {
            $this->fail( __( 'You do not have permission to assign gallery categories.', 'lahuta-rest-api' ), 403 );
        }

        if ( $gallery_id ) {
            $gallery = get_post( $gallery_id );
            if ( ! $gallery || self::POST_TYPE !== $gallery->post_type || ! in_array( $gallery->post_status, self::EDITABLE_STATUSES, true ) ) {
                $this->fail( __( 'The gallery could not be found.', 'lahuta-rest-api' ), 404 );
            }

            if ( ! current_user_can( 'edit_post', $gallery_id ) ) {
                $this->fail( __( 'You do not have permission to edit this gallery.', 'lahuta-rest-api' ), 403 );
            }
            return $gallery;
        }

        $caps = get_post_type_object( self::POST_TYPE )->cap;
        if ( ! current_user_can( $caps->create_posts ) || ! current_user_can( $caps->publish_posts ) ) {
            $this->fail( __( 'You do not have permission to create and publish galleries.', 'lahuta-rest-api' ), 403 );
        }

        return null;
    }

    /**
     * Validates and sanitizes every submitted field before anything is written.
     * Sends a JSON error containing per-field messages when validation fails.
     */
    private function validate_request( int $gallery_id ): array {
        $errors = array();
        $title  = sanitize_text_field( $this->request_text( $_POST, 'title' ) );
        $html   = array_key_exists( 'description', $_POST )
            ? $this->request_text( $_POST, 'description' )
            : wpautop( esc_html( $this->request_text( $_POST, 'excerpt' ) ) );
        $description = strlen( $html ) <= 65536 ? wp_kses_post( $html ) : '';
        $excerpt     = $this->plain_text( $description );
        $category_id = $this->positive_id( $_POST['lahuta_gallery_category'] ?? null );
        $created_date = '';

        if ( mb_strlen( $title ) < self::TITLE_MIN || mb_strlen( $title ) > self::TITLE_MAX ) {
            $errors['title'] = __( 'Gallery title is required and must be between 5 and 200 characters.', 'lahuta-rest-api' );
        }
        if ( '' === $excerpt || mb_strlen( $excerpt ) > self::EXCERPT_MAX ) {
            $errors['excerpt'] = __( 'Gallery description is required and must be up to 500 characters.', 'lahuta-rest-api' );
        }
        if ( ! $category_id || ! term_exists( $category_id, self::TAXONOMY ) ) {
            $errors['category'] = __( 'Please select a valid gallery category.', 'lahuta-rest-api' );
        }

        if ( $this->is_setting_enabled( 'lahuta-gallery-date-created' ) ) {
            $created_date = $this->request_text( $_POST, 'created_date' );
            if ( ! $this->is_valid_date( $created_date ) ) {
                $errors['gallery_created_date'] = __( 'Please enter a valid gallery date.', 'lahuta-rest-api' );
            }
        } elseif ( ! $gallery_id ) {
            $created_date = current_time( 'Y-m-d' );
        }

        $remaining = array();
        if ( $gallery_id ) {
            foreach ( $this->get_image_posts( $gallery_id ) as $post ) {
                $remaining[ $post->ID ] = $post;
            }
        }

        $removed = $_POST['removed_images'] ?? array();
        if ( ! is_array( $removed ) || count( $removed ) > self::MAX_IMAGES ) {
            $this->fail( __( 'The list of removed images is invalid.', 'lahuta-rest-api' ) );
        }

        $removed_images = array();
        foreach ( $removed as $value ) {
            $image_id = $this->positive_id( $value );
            if ( ! $image_id || ! isset( $remaining[ $image_id ] )
                || ! current_user_can( 'edit_post', $image_id ) || ! current_user_can( 'delete_post', $image_id ) ) {
                $this->fail( __( 'An image cannot be removed from this gallery.', 'lahuta-rest-api' ), 403 );
            }

            $removed_images[] = $image_id;
            unset( $remaining[ $image_id ] );
        }

        $raw_images = $_POST['images'] ?? array();
        if ( ! is_array( $raw_images ) || count( $raw_images ) > self::MAX_IMAGES ) {
            $this->fail( __( 'You can add up to 50 valid images per gallery.', 'lahuta-rest-api' ) );
        }

        $images             = array();
        $main_image_count   = 0;
        $image_date_enabled = $this->is_setting_enabled( 'lahuta-image-date-created' );
        $image_caps         = get_post_type_object( self::IMAGE_POST_TYPE )->cap;
        $will_publish       = ! $gallery_id || 'publish' === get_post_status( $gallery_id );

        foreach ( $raw_images as $key => $raw ) {
            $index = $this->positive_id( $key );
            if ( ! $index || ! is_array( $raw ) ) {
                $this->fail( __( 'An image entry is invalid.', 'lahuta-rest-api' ) );
            }

            $raw_id   = $raw['id'] ?? '0';
            $image_id = '0' === $raw_id || 0 === $raw_id ? 0 : $this->positive_id( $raw_id );
            $prefix   = 'images.' . $index . '.';

            if ( null === $image_id ) {
                $errors[ $prefix . 'title' ] = __( 'The image ID is invalid.', 'lahuta-rest-api' );
                continue;
            }

            if ( $image_id ) {
                if ( ! isset( $remaining[ $image_id ] ) || ! current_user_can( 'edit_post', $image_id ) ) {
                    $errors[ $prefix . 'title' ] = __( 'This image cannot be edited in this gallery.', 'lahuta-rest-api' );
                    continue;
                }

                unset( $remaining[ $image_id ] );
            } elseif ( ! current_user_can( $image_caps->create_posts ) || ( $will_publish && ! current_user_can( $image_caps->publish_posts ) ) ) {
                $this->fail( __( 'You do not have permission to add new gallery images.', 'lahuta-rest-api' ), 403 );
            }

            $image_title       = sanitize_text_field( $this->request_text( $raw, 'title' ) );
            $image_html        = $this->request_text( $raw, 'description' );
            $image_description = strlen( $image_html ) <= 131072 ? wp_kses_post( $image_html ) : '';
            $plain_desc        = $this->plain_text( $image_description );
            $image_created_date = '';

            if ( mb_strlen( $image_title ) < self::TITLE_MIN || mb_strlen( $image_title ) > self::TITLE_MAX ) {
                $errors[ $prefix . 'title' ] = __( 'Image title is required and must be between 5 and 200 characters.', 'lahuta-rest-api' );
            }
            if ( '' === $plain_desc || mb_strlen( $plain_desc ) > self::IMAGE_DESCRIPTION_MAX ) {
                $errors[ $prefix . 'description' ] = __( 'Image description is required and must not exceed 2000 characters.', 'lahuta-rest-api' );
            }

            if ( $image_date_enabled ) {
                $image_created_date = $this->request_text( $raw, 'created_date' );
                if ( ! $this->is_valid_date( $image_created_date ) ) {
                    $errors[ $prefix . 'created_date' ] = __( 'Please enter a valid image or event date.', 'lahuta-rest-api' );
                }
            } elseif ( ! $image_id ) {
                $image_created_date = current_time( 'Y-m-d' );
            }

            $thumb_error = $this->check_file( 'image_thumbnail_' . $index, ! $image_id, __( 'Image thumbnail', 'lahuta-rest-api' ) );
            if ( $thumb_error ) {
                $errors[ $prefix . 'thumbnail' ] = $thumb_error;
            }

            $main = $raw['is_main'] ?? '0';
            if ( ! in_array( $main, array( '0', '1' ), true ) ) {
                $errors[ $prefix . 'thumbnail' ] = __( 'The main image selection is invalid.', 'lahuta-rest-api' );
            }
            $is_main = '1' === $main;
            $main_image_count += $is_main ? 1 : 0;

            $images[] = array(
                'index'        => $index,
                'id'           => $image_id,
                'title'        => $image_title,
                'description'  => $image_description,
                'created_date' => $image_created_date,
                'is_main'      => $is_main,
            );
        }

        if ( ! $errors && $remaining ) {
            $this->fail( __( 'The gallery images have changed or include images you cannot edit. Reload the gallery and try again.', 'lahuta-rest-api' ), 409 );
        }
        if ( 1 !== $main_image_count ) {
            $errors['main_image'] = __( 'Select exactly one image as the main image before saving.', 'lahuta-rest-api' );
        }
        if ( $errors ) {
            $this->fail( reset( $errors ), 400, $errors );
        }

        return array(
            'is_edit'        => $gallery_id > 0,
            'title'          => $title,
            'description'    => $description,
            'excerpt'        => $excerpt,
            'category_id'    => $category_id,
            'created_date'   => $created_date,
            'images'         => $images,
            'removed_images' => $removed_images,
        );
    }

    private function positive_id( $value ): ?int {
        if ( ! is_int( $value ) && ( ! is_string( $value ) || ! preg_match( '/\A[1-9]\d*\z/', $value ) ) ) {
            return null;
        }

        $id = filter_var( $value, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
        return false === $id ? null : $id;
    }

    private function request_text( array $source, string $key ): string {
        return isset( $source[ $key ] ) && is_string( $source[ $key ] ) ? trim( wp_unslash( $source[ $key ] ) ) : '';
    }

    private function plain_text( string $html ): string {
        $text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        return trim( str_replace( "\u{00A0}", ' ', $text ) );
    }

    private function is_setting_enabled( string $setting_key ): bool {

        $settings = get_option( 'lahuta_plugin_settings', array() );

        return is_array( $settings ) && ! empty( $settings[ $setting_key ] );
    }

    private function is_valid_date( string $date ): bool {
        return preg_match( '/\A(\d{4})-(\d{2})-(\d{2})\z/', $date, $parts )
            && checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] );
    }

    /**
     * Returns an error message, or null when the file is acceptable (or optional and absent).
     */
    private function check_file( string $key, bool $required, string $label ): ?string {

        $file = $_FILES[ $key ] ?? null;
        if ( null === $file || ( is_array( $file ) && UPLOAD_ERR_NO_FILE === ( $file['error'] ?? null ) ) ) {
            /* translators: %s: field label */
            return $required ? sprintf( __( '%s is required.', 'lahuta-rest-api' ), $label ) : null;
        }

        if ( ! is_array( $file ) || UPLOAD_ERR_OK !== ( $file['error'] ?? null )
            || ! isset( $file['tmp_name'], $file['name'] ) || ! is_string( $file['tmp_name'] ) || ! is_string( $file['name'] )
            || ! is_uploaded_file( $file['tmp_name'] ) ) {
            /* translators: %s: field label */
            return sprintf( __( '%s could not be uploaded. Please try again.', 'lahuta-rest-api' ), $label );
        }

        $bytes = filesize( $file['tmp_name'] );
        if ( ! $bytes || $bytes > wp_max_upload_size() ) {
            /* translators: %s: field label */
            return sprintf( __( '%s exceeds the upload limit or is empty.', 'lahuta-rest-api' ), $label );
        }

        $type       = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], self::ALLOWED_MIMES );
        $dimensions = wp_getimagesize( $file['tmp_name'] );
        if ( empty( $type['type'] ) || empty( $type['ext'] ) || empty( $dimensions['mime'] )
            || $type['type'] !== $dimensions['mime'] || empty( $dimensions[0] ) || empty( $dimensions[1] ) ) {
            /* translators: %s: field label */
            return sprintf( __( '%s is not a valid image. Allowed types: jpg, jpeg, png, gif, webp.', 'lahuta-rest-api' ), $label );
        }

        if ( $dimensions[0] * $dimensions[1] > self::MAX_IMAGE_PIXELS ) {
            /* translators: %s: field label */
            return sprintf( __( '%s must be at most 64 megapixels.', 'lahuta-rest-api' ), $label );
        }

        return null;
    }

    private function has_file( string $key ): bool {
        return UPLOAD_ERR_OK === ( $_FILES[ $key ]['error'] ?? null );
    }

    private function upload_file( string $key, int $parent_id ): int|\WP_Error {

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $attachment_id = media_handle_upload(
            $key,
            $parent_id,
            array(),
            array(
                'test_form' => false,
                'mimes'     => self::ALLOWED_MIMES,
            )
        );

        if ( ! is_wp_error( $attachment_id ) ) {
            $this->created['attachments'][] = $attachment_id;
        }

        return $attachment_id;
    }

    private function save_image( int $gallery_id, array $image, int $position, string $gallery_status ): true|\WP_Error {

        $post_data = array(
            'post_type'    => self::IMAGE_POST_TYPE,
            'post_title'   => $image['title'],
            'post_content' => $image['description'],
            'menu_order'   => $position,
        );

        if ( $image['id'] ) {
            $post = get_post( $image['id'] );
            if ( ! $post || self::IMAGE_POST_TYPE !== $post->post_type
                || $gallery_id !== (int) get_post_meta( $post->ID, self::GALLERY_META_KEY, true )
                || ! current_user_can( 'edit_post', $post->ID ) ) {
                return new \WP_Error( 'lahuta_invalid_image' );
            }

            $this->remember_post(
                $post,
                array( self::GALLERY_META_KEY, self::MAIN_IMAGE_META_KEY, self::IMAGE_CREATED_DATE_META_KEY, '_thumbnail_id' )
            );
            $post_data['ID'] = $image['id'];
            $image_id        = wp_update_post( wp_slash( $post_data ), true );
        } else {
            $post_data['post_status'] = 'publish' === $gallery_status ? 'publish' : 'draft';
            $image_id = wp_insert_post( wp_slash( $post_data ), true );
        }

        if ( is_wp_error( $image_id ) || ! $image_id ) {
            return new \WP_Error( 'lahuta_image_save_failed' );
        }

        if ( ! $image['id'] ) {
            $this->created['posts'][] = $image_id;
        }

        if ( isset( $image['attachment'] ) ) {
            $attachment = $image['attachment'];
            $linked = wp_update_post( array( 'ID' => $attachment, 'post_parent' => $image_id ), true );
            if ( is_wp_error( $linked ) || ! $linked || ! set_post_thumbnail( $image_id, $attachment ) ) {
                return new \WP_Error( 'lahuta_thumbnail_save_failed' );
            }
        }

        if ( ! $this->write_meta( $image_id, self::GALLERY_META_KEY, $gallery_id )
            || ! $this->write_meta( $image_id, self::MAIN_IMAGE_META_KEY, $image['is_main'] )
            || ( '' !== $image['created_date'] && ! $this->write_meta( $image_id, self::IMAGE_CREATED_DATE_META_KEY, $image['created_date'] ) ) ) {
            return new \WP_Error( 'lahuta_image_meta_save_failed' );
        }

        return true;
    }

    private function write_meta( int $post_id, string $key, $value ): bool {
        return false !== update_post_meta( $post_id, $key, wp_slash( $value ) )
            || (string) get_post_meta( $post_id, $key, true ) === (string) $value;
    }

    private function remember_post( \WP_Post $post, array $keys, string $taxonomy = '' ): void {
        $meta = array();
        foreach ( $keys as $key ) {
            $meta[ $key ] = metadata_exists( 'post', $post->ID, $key ) ? get_post_meta( $post->ID, $key, true ) : null;
        }

        $terms = $taxonomy ? wp_get_object_terms( $post->ID, $taxonomy, array( 'fields' => 'ids' ) ) : array();
        if ( is_wp_error( $terms ) ) {
            $this->fail( __( 'The gallery category could not be loaded.', 'lahuta-rest-api' ), 500 );
        }

        $this->edited[ $post->ID ] = array(
            'post'     => array(
                'ID'           => $post->ID,
                'post_title'   => $post->post_title,
                'post_status'  => $post->post_status,
                'post_excerpt' => $post->post_excerpt,
                'post_content' => $post->post_content,
                'menu_order'   => $post->menu_order,
            ),
            'meta'     => $meta,
            'taxonomy' => $taxonomy,
            'terms'    => array_map( 'intval', $terms ),
        );
    }

    private function get_image_posts( int $gallery_id ): array {

        return get_posts(
            array(
                'post_type'      => self::IMAGE_POST_TYPE,
                'post_status'    => self::EDITABLE_STATUSES,
                'posts_per_page' => -1,
                'meta_key'       => self::GALLERY_META_KEY,
                'meta_value'     => $gallery_id,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            )
        );
    }

    private function format_gallery( \WP_Post $gallery ): array {

        $terms          = wp_get_object_terms( $gallery->ID, self::TAXONOMY );
        $term           = ( ! is_wp_error( $terms ) && $terms ) ? $terms[0] : null;
        $images         = array();
        $main_image_url = '';
        $has_main_image = false;
        $can_delete     = current_user_can( 'delete_post', $gallery->ID );

        $date_created   = get_post_meta( $gallery->ID, self::GALLERY_CREATED_DATE_META_KEY, true );

        foreach ( $this->get_image_posts( $gallery->ID ) as $image ) {
            $can_delete = $can_delete && current_user_can( 'delete_post', $image->ID );
            if ( ! current_user_can( 'edit_post', $image->ID ) ) {
                continue;
            }

            $is_main   = (bool) get_post_meta( $image->ID, self::MAIN_IMAGE_META_KEY, true );
            $image_url = (string) get_the_post_thumbnail_url( $image->ID, 'thumbnail' );

            if ( $is_main && ! $has_main_image ) {
                $main_image_url = $image_url;
                $has_main_image = true;
            } elseif ( $is_main ) {
                $is_main = false;
            }

            $images[] = array(
                'id'            => $image->ID,
                'title'         => $image->post_title,
                'description'   => wp_kses_post( $image->post_content ),
                'created_date'  => get_post_meta( $image->ID, self::IMAGE_CREATED_DATE_META_KEY, true ),
                'thumbnail_url' => $image_url,
                'is_main'       => $is_main,
            );
        }

        return array(
            'id'            => $gallery->ID,
            'title'         => $gallery->post_title,
            'excerpt'       => $gallery->post_excerpt,
            'description'   => '' !== $gallery->post_content
                ? wp_kses_post( $gallery->post_content )
                : wpautop( esc_html( $gallery->post_excerpt ) ),
            'category_id'   => $term ? $term->term_id : 0,
            'category_name' => $term ? $term->name : '',
            'created_date'  => $date_created,
            'thumbnail_url' => $main_image_url,
            'images'        => $images,
            'can_delete'    => $can_delete,
        );
    }

    /**
     * Removes everything created by this request, then sends the JSON error.
     */
    private function fail( string $message, int $status = 400, array $errors = array() ): never {
        foreach ( array_reverse( $this->edited, true ) as $id => $state ) {
            wp_update_post( wp_slash( $state['post'] ) );

            foreach ( $state['meta'] as $key => $value ) {
                if ( null === $value ) {
                    delete_post_meta( $id, $key );
                } else {
                    update_post_meta( $id, $key, wp_slash( $value ) );
                }
            }

            if ( $state['taxonomy'] ) {
                wp_set_object_terms( $id, $state['terms'], $state['taxonomy'] );
            }
        }
        $this->edited = array();

        foreach ( $this->created['attachments'] as $attachment_id ) {
            wp_delete_attachment( $attachment_id, true );
        }

        foreach ( $this->created['posts'] as $post_id ) {
            wp_delete_post( $post_id, true );
        }

        $this->created = array(
            'posts'       => array(),
            'attachments' => array(),
        );

        wp_send_json_error(
            array(
                'message' => $message,
                'errors'  => $errors,
            ),
            $status
        );
    }
}
