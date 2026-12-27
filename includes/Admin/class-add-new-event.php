<?php

namespace LahutaRestAPI\Admin;

use LahutaRestAPI\PostTypes\ArtistEvents;

defined( 'ABSPATH' ) || exit;

final class AddNewEvent {

    private const NONCE_ACTION = 'lahuta_manage_events';
    private const STATUSES = array( 'publish', 'future', 'draft', 'pending', 'private' );
    private const THUMBNAIL_MIMES = array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif' );
    private const LEGACY_TIME_KEYS = array(
        'lahuta_event_starting_time' => 'start_time',
        'lahuta_event_endning_time'  => 'end_time',
    );

    public function register(): void {
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'wp_ajax_lahuta_list_events', array( $this, 'ajax_list_events' ) );
        add_action( 'wp_ajax_lahuta_get_event', array( $this, 'ajax_get_event' ) );
        add_action( 'wp_ajax_lahuta_save_event', array( $this, 'ajax_save_event' ) );
        add_action( 'wp_ajax_lahuta_delete_event', array( $this, 'ajax_delete_event' ) );
    }

    public function enqueue_assets( string $hook ): void {
        if ( 'toplevel_page_lahuta-admin' !== $hook ) {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_editor();
        $script = 'admin/src/js/lahuta-evnets.js';
        wp_enqueue_script(
            'lahuta-events',
            LAHUTA_PLUGIN_URL . $script,
            array( 'jquery', 'lahuta-script' ),
            (string) filemtime( LAHUTA_PLUGIN_DIR . $script ),
            true
        );
        wp_localize_script(
            'lahuta-events',
            'LahutaEvents',
            array(
                'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( self::NONCE_ACTION ),
                'strings'  => array(
                    'add'            => __( 'Add event', 'lahuta-rest-api' ),
                    'edit'           => __( 'Edit event', 'lahuta-rest-api' ),
                    'update'         => __( 'Update event', 'lahuta-rest-api' ),
                    'editAction'     => __( 'Edit', 'lahuta-rest-api' ),
                    'deleteAction'   => __( 'Delete', 'lahuta-rest-api' ),
                    /* translators: %s: Event title. */
                    'deleteConfirm'  => __( 'Delete “%s”?', 'lahuta-rest-api' ),
                    'chooseImage'    => __( 'Choose an event thumbnail', 'lahuta-rest-api' ),
                    'useImage'       => __( 'Use this image', 'lahuta-rest-api' ),
                    'empty'          => __( 'No events found.', 'lahuta-rest-api' ),
                    'error'          => __( 'The event request failed. Please try again.', 'lahuta-rest-api' ),
                    'unavailable'    => __( 'WordPress is temporarily unavailable (HTTP 503). An update may be in progress. Try again when the site is available.', 'lahuta-rest-api' ),
                    'sessionExpired' => __( 'Your WordPress session expired. Sign in again before retrying.', 'lahuta-rest-api' ),
                    'handlerMissing' => __( 'WordPress could not find the event action. Check that you are signed in and the Lahuta plugin is active.', 'lahuta-rest-api' ),
                    'offline'        => __( 'The browser could not reach WordPress. Check the connection to the site and try again.', 'lahuta-rest-api' ),
                    'timeout'        => __( 'WordPress took too long to respond. Check the Events list before retrying a save.', 'lahuta-rest-api' ),
                    'tooLarge'       => __( 'The request exceeds the server size limit (HTTP 413). Shorten the event description and try again.', 'lahuta-rest-api' ),
                    /* translators: %s: HTTP status code. */
                    'serverError'    => __( 'WordPress or its web server returned HTTP %s. Check the Events list and the WordPress debug log before retrying a save.', 'lahuta-rest-api' ),
                    /* translators: %s: HTTP status code. */
                    'invalidResponse' => __( 'WordPress returned an unexpected response (HTTP %s). Check the WordPress debug log.', 'lahuta-rest-api' ),
                    /* translators: %s: HTTP status code. */
                    'httpStatus'     => __( 'HTTP %s', 'lahuta-rest-api' ),
                    /* translators: %s: Event save reference. */
                    'reference'      => __( 'Reference: %s', 'lahuta-rest-api' ),
                    'invalid'        => __( 'Review the highlighted fields.', 'lahuta-rest-api' ),
                    'untitled'       => __( '(No title)', 'lahuta-rest-api' ),
                    'previous'       => __( 'Previous', 'lahuta-rest-api' ),
                    'next'           => __( 'Next', 'lahuta-rest-api' ),
                    /* translators: %1$s: Current page number. %2$s: Total pages. */
                    'page'           => __( 'Page %1$s of %2$s', 'lahuta-rest-api' ),
                    'legacyCategory' => __( 'Previously saved category', 'lahuta-rest-api' ),
                ),
            )
        );
    }

    public static function form_fields(): array {
        $fields   = ArtistEvents::essential_fields();
        $settings = LahutaPluginSettings::get_saved_options();

        $fields['lahuta_event_category']['options'] = self::category_options( $settings['lahuta-artist-type'] ?? 'other' );
        $fields['lahuta_event_status']['options'] = self::status_options();

        foreach ( ArtistEvents::configurable_fields() as $key => $field ) {
            if ( ! empty( $settings[ $key ] ) ) {
                $fields[ $key ] = $field;
            }
        }

        return $fields;
    }

    private static function status_options(): array {
        return array(
            'upcoming'  => __( 'Upcoming', 'lahuta-rest-api' ),
            'ongoing'   => __( 'Ongoing', 'lahuta-rest-api' ),
            'completed' => __( 'Completed', 'lahuta-rest-api' ),
            'cancelled' => __( 'Cancelled', 'lahuta-rest-api' ),
            'postponed' => __( 'Postponed', 'lahuta-rest-api' ),
        );
    }

    private static function category_options( string $artist_type ): array {
        $categories = array(
            'other' => array(
                'other' => __( 'Other', 'lahuta-rest-api' ),
            ),
            'musician' => array(
                'concert'          => __( 'Concert', 'lahuta-rest-api' ),
                'live-performance' => __( 'Live Performance', 'lahuta-rest-api' ),
                'tour-date'        => __( 'Tour Date', 'lahuta-rest-api' ),
                'festival'         => __( 'Festival', 'lahuta-rest-api' ),
                'album-release'    => __( 'Album Release', 'lahuta-rest-api' ),
                'listening-session' => __( 'Listening Session', 'lahuta-rest-api' ),
                'music-workshop'   => __( 'Music Workshop', 'lahuta-rest-api' ),
                'meet-greet'       => __( 'Meet & Greet', 'lahuta-rest-api' ),
                'dj-set'           => __( 'DJ Set', 'lahuta-rest-api' ),
                'jam-session'      => __( 'Jam Session', 'lahuta-rest-api' ),
            ),
            'painter' => array(
                'exhibition'             => __( 'Exhibition', 'lahuta-rest-api' ),
                'art-opening-vernissage' => __( 'Art Opening / Vernissage', 'lahuta-rest-api' ),
                'gallery-presentation'   => __( 'Gallery Presentation', 'lahuta-rest-api' ),
                'art-fair'               => __( 'Art Fair', 'lahuta-rest-api' ),
                'open-studio'            => __( 'Open Studio', 'lahuta-rest-api' ),
                'workshop'               => __( 'Workshop', 'lahuta-rest-api' ),
                'artist-talk'            => __( 'Artist Talk', 'lahuta-rest-api' ),
                'live-painting'          => __( 'Live Painting', 'lahuta-rest-api' ),
                'art-residency'          => __( 'Art Residency', 'lahuta-rest-api' ),
            ),
            'photographer' => array(
                'photography-exhibition' => __( 'Photography Exhibition', 'lahuta-rest-api' ),
                'film-screening'         => __( 'Film Screening', 'lahuta-rest-api' ),
                'film-premiere'          => __( 'Film Premiere', 'lahuta-rest-api' ),
                'photography-workshop'   => __( 'Photography Workshop', 'lahuta-rest-api' ),
                'photo-walk'             => __( 'Photo Walk', 'lahuta-rest-api' ),
                'portfolio-presentation' => __( 'Portfolio Presentation', 'lahuta-rest-api' ),
                'documentary-screening'  => __( 'Documentary Screening', 'lahuta-rest-api' ),
            ),
            'designer' => array(
                'fashion-show'            => __( 'Fashion Show', 'lahuta-rest-api' ),
                'design-exhibition'      => __( 'Design Exhibition', 'lahuta-rest-api' ),
                'product-launch'         => __( 'Product Launch', 'lahuta-rest-api' ),
                'collection-presentation' => __( 'Collection Presentation', 'lahuta-rest-api' ),
                'design-workshop'        => __( 'Design Workshop', 'lahuta-rest-api' ),
                'creative-conference'    => __( 'Creative Conference', 'lahuta-rest-api' ),
                'trade-fair'              => __( 'Trade Fair', 'lahuta-rest-api' ),
                'portfolio-presentation' => __( 'Portfolio Presentation', 'lahuta-rest-api' ),
            ),
            'actor' => array(
                'theatre-performance' => __( 'Theatre Performance', 'lahuta-rest-api' ),
                'film-screening'      => __( 'Film Screening', 'lahuta-rest-api' ),
                'premiere'            => __( 'Premiere', 'lahuta-rest-api' ),
                'dance-performance'   => __( 'Dance Performance', 'lahuta-rest-api' ),
                'comedy-show'         => __( 'Comedy Show', 'lahuta-rest-api' ),
                'public-reading'      => __( 'Public Reading', 'lahuta-rest-api' ),
                'festival'            => __( 'Festival', 'lahuta-rest-api' ),
                'live-show'           => __( 'Live Show', 'lahuta-rest-api' ),
            ),
            'writer' => array(
                'book-reading'     => __( 'Book Reading', 'lahuta-rest-api' ),
                'book-launch'      => __( 'Book Launch', 'lahuta-rest-api' ),
                'book-signing'     => __( 'Book Signing', 'lahuta-rest-api' ),
                'literary-festival' => __( 'Literary Festival', 'lahuta-rest-api' ),
                'poetry-reading'   => __( 'Poetry Reading', 'lahuta-rest-api' ),
                'writing-workshop' => __( 'Writing Workshop', 'lahuta-rest-api' ),
                'author-talk'      => __( 'Author Talk', 'lahuta-rest-api' ),
            ),
        );

        return $categories[ $artist_type ] ?? $categories['other'];
    }

    public function ajax_list_events(): void {
        $this->authorize();
        $posts = get_posts(
            array(
                'post_type'      => ArtistEvents::POST_TYPE,
                'post_status'    => self::STATUSES,
                'posts_per_page' => -1,
                'orderby'        => array( 'date' => 'DESC', 'ID' => 'DESC' ),
            )
        );
        $statuses = self::status_options();
        $events   = array();

        foreach ( $posts as $post ) {
            $can_edit   = current_user_can( 'edit_post', $post->ID );
            $can_delete = current_user_can( 'delete_post', $post->ID );
            if ( ! $can_edit && ! $can_delete ) {
                continue;
            }

            $status   = (string) get_post_meta( $post->ID, 'lahuta_event_status', true );
            $events[] = array(
                'id'         => $post->ID,
                'title'      => $post->post_title,
                'date'       => (string) get_post_meta( $post->ID, 'event_date', true ),
                'status'     => $statuses[ sanitize_key( $status ) ] ?? $status,
                'statusKey'  => sanitize_key( $status ),
                'thumbnail'  => get_the_post_thumbnail_url( $post, 'thumbnail' ) ?: '',
                'canEdit'    => $can_edit,
                'canDelete'  => $can_delete,
            );
        }

        wp_send_json_success( array( 'events' => $events ) );
    }

    public function ajax_get_event(): void {
        $this->authorize();
        $post   = $this->require_event( $this->request_id(), 'edit_post' );
        $fields = self::form_fields();
        $values = array();

        foreach ( $fields as $key => $field ) {
            $value = get_post_meta( $post->ID, $key, true );

            if ( '' === $value && isset( self::LEGACY_TIME_KEYS[ $key ] ) ) {
                $value = get_post_meta( $post->ID, self::LEGACY_TIME_KEYS[ $key ], true );
            }

            $values[ $key ] = 'checkbox' === $field['type'] ? '1' === (string) $value : $value;
        }

        $category     = $values['lahuta_event_category'];
        $category_key = sanitize_title( $category );
        if ( isset( $fields['lahuta_event_category']['options'][ $category_key ] ) ) {
            $values['lahuta_event_category'] = $category_key;
        }
        $values['lahuta_event_status'] = sanitize_key( $values['lahuta_event_status'] );

        wp_send_json_success(
            array(
                'id'          => $post->ID,
                'title'       => $post->post_title,
                'description' => wp_kses_post( $post->post_content ),
                'thumbnailId' => (int) get_post_thumbnail_id( $post ),
                'thumbnail'   => get_the_post_thumbnail_url( $post, 'medium' ) ?: '',
                'fields'      => $values,
            )
        );
    }

    public function ajax_save_event(): void {
        $this->authorize();
        $id   = $this->request_id();
        $post = $id ? $this->require_event( $id, 'edit_post' ) : null;
        $type = get_post_type_object( ArtistEvents::POST_TYPE );

        if ( ! $type ) {
            $this->send_save_failure( new \WP_Error( 'invalid_post_type' ), $id );
        }

        if ( ! $post && ( ! current_user_can( $type->cap->create_posts ) || ! current_user_can( $type->cap->publish_posts ) ) ) {
            wp_send_json_error( array( 'message' => __( 'You cannot create events.', 'lahuta-rest-api' ) ), 403 );
        }

        $title        = sanitize_text_field( self::request_text( 'title' ) );
        $raw_description = self::request_text( 'description' );
        $description  = strlen( $raw_description ) <= 262144 ? wp_kses_post( $raw_description ) : '';
        $thumbnail_id = filter_var(
            self::request_text( 'thumbnail_id' ),
            FILTER_VALIDATE_INT,
            array( 'options' => array( 'min_range' => 1 ) )
        );
        $errors       = array();
        $meta         = array();

        if ( '' === $title ) {
            $errors['title'] = __( 'Enter an event title.', 'lahuta-rest-api' );
        }
        $plain_text = html_entity_decode( wp_strip_all_tags( $description ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        if ( strlen( $raw_description ) > 262144 ) {
            $errors['description'] = __( 'The event description is too large. Reduce its size and try again.', 'lahuta-rest-api' );
        } elseif ( '' === trim( str_replace( "\u{00A0}", ' ', $plain_text ) ) ) {
            $errors['description'] = __( 'Enter an event description.', 'lahuta-rest-api' );
        }
        if ( ! $thumbnail_id || ! current_user_can( 'read_post', $thumbnail_id )
            || ! wp_attachment_is_image( $thumbnail_id ) || ! in_array( get_post_mime_type( $thumbnail_id ), self::THUMBNAIL_MIMES, true )
            || ! wp_get_attachment_image_url( $thumbnail_id, 'thumbnail' ) || 'trash' === get_post_status( $thumbnail_id ) ) {
            $errors['thumbnail_id'] = __( 'Choose a valid image for the event thumbnail.', 'lahuta-rest-api' );
        }

        $submitted = isset( $_POST['fields'] ) && is_array( $_POST['fields'] ) ? wp_unslash( $_POST['fields'] ) : array();
        foreach ( self::form_fields() as $key => $field ) {
            $value = ArtistEvents::sanitize_meta_value( $field['type'], $submitted[ $key ] ?? null );
            if ( null === $value || ! $this->is_allowed_choice( $key, $field, $value, $post ) ) {
                $errors[ $key ] = self::field_error( $field );
                continue;
            }
            $meta[ $key ] = $value;
        }

        $start_time = 'lahuta_event_starting_time';
        $end_time   = 'lahuta_event_endning_time';
        if ( isset( $meta['event_date'], $meta['ende_date'], $meta[ $start_time ], $meta[ $end_time ] ) ) {
            if ( $meta['ende_date'] < $meta['event_date'] ) {
                $errors['ende_date'] = __( 'The end date must be on or after the start date.', 'lahuta-rest-api' );
            } elseif ( $meta['ende_date'] === $meta['event_date'] && $meta[ $end_time ] < $meta[ $start_time ] ) {
                $errors[ $end_time ] = __( 'The end time must be on or after the start time.', 'lahuta-rest-api' );
            }
        }

        if ( $errors ) {
            wp_send_json_error(
                array(
                    'message' => __( 'Review the highlighted fields.', 'lahuta-rest-api' ),
                    'fields'  => $errors,
                ),
                422
            );
        }

        foreach ( self::LEGACY_TIME_KEYS as $key => $legacy_key ) {
            $meta[ $legacy_key ] = $meta[ $key ];
        }
        $meta['_thumbnail_id'] = $thumbnail_id;

        $data = array(
            'post_type'     => ArtistEvents::POST_TYPE,
            'post_title'    => $title,
            'post_content'  => $description,
            'meta_input'    => $meta,
        );
        if ( $post ) {
            $data['ID'] = $id;
        } else {
            $data['post_status'] = 'publish';
        }

        try {
            $saved_id = $post ? wp_update_post( wp_slash( $data ), true ) : wp_insert_post( wp_slash( $data ), true );
        } catch ( \Throwable $error ) {
            $this->send_save_failure( $error, $id );
        }

        if ( is_wp_error( $saved_id ) ) {
            $this->send_save_failure( $saved_id, $id );
        }
        if ( ! $saved_id ) {
            $this->send_save_failure( new \WP_Error( 'save_returned_no_id' ), $id );
        }

        wp_send_json_success(
            array(
                'id'      => $saved_id,
                'message' => $post ? __( 'Event updated.', 'lahuta-rest-api' ) : __( 'Event added.', 'lahuta-rest-api' ),
            )
        );
    }

    private function send_save_failure( \WP_Error|\Throwable $error, int $event_id ): never {
        $reference = substr( wp_generate_uuid4(), 0, 8 );
        $code      = is_wp_error( $error ) ? sanitize_key( $error->get_error_code() ) : 'php_error';
        $detail    = $error instanceof \Throwable
            ? sprintf( ' %s at %s:%d.', get_class( $error ), basename( $error->getFile() ), $error->getLine() )
            : '';

        error_log( sprintf( '[Lahuta Events %s] Save failed: %s. Event ID: %d.%s', $reference, $code, $event_id, $detail ) );

        $message = match ( $code ) {
            'db_insert_error', 'db_update_error' => __( 'WordPress could not write the event to the database.', 'lahuta-rest-api' ),
            'invalid_post' => __( 'The event no longer exists. Reload the Events list before making changes.', 'lahuta-rest-api' ),
            'invalid_post_type' => __( 'WordPress has not registered the event post type. Check that the Lahuta plugin loaded correctly.', 'lahuta-rest-api' ),
            default => __( 'WordPress could not confirm the save. Check the Events list before trying again.', 'lahuta-rest-api' ),
        };
        wp_send_json_error(
            array(
                'message'   => $message,
                'code'      => $code,
                'reference' => $reference,
            ),
            'invalid_post' === $code ? 404 : 500
        );
    }

    public function ajax_delete_event(): void {
        $this->authorize();
        $post = $this->require_event( $this->request_id(), 'delete_post' );

        if ( ! wp_trash_post( $post->ID ) ) {
            wp_send_json_error( array( 'message' => __( 'The event could not be deleted.', 'lahuta-rest-api' ) ), 500 );
        }

        wp_send_json_success( array( 'message' => __( 'Event deleted.', 'lahuta-rest-api' ) ) );
    }

    private function authorize(): void {
        if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
            wp_send_json_error( array( 'message' => __( 'This action requires a POST request.', 'lahuta-rest-api' ) ), 405 );
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Your account does not have permission to manage events.', 'lahuta-rest-api' ) ), 403 );
        }
        if ( ! check_ajax_referer( self::NONCE_ACTION, 'nonce', false ) ) {
            wp_send_json_error( array( 'message' => __( 'This event form has expired. Copy any unsaved details, reload the page, and try again.', 'lahuta-rest-api' ) ), 403 );
        }
    }

    private function require_event( int $id, string $capability ): \WP_Post {
        $post = $id > 0 ? get_post( $id ) : null;
        if ( ! $post || ArtistEvents::POST_TYPE !== $post->post_type || ! in_array( $post->post_status, self::STATUSES, true ) ) {
            wp_send_json_error( array( 'message' => __( 'This event could not be found.', 'lahuta-rest-api' ) ), 404 );
        }

        if ( ! current_user_can( $capability, $id ) ) {
            wp_send_json_error( array( 'message' => __( 'You do not have permission to change this event.', 'lahuta-rest-api' ) ), 403 );
        }

        return $post;
    }

    private function request_id(): int {
        $value = $_POST['event_id'] ?? '';
        if ( '' === $value ) {
            return 0;
        }

        $id = is_string( $value ) ? filter_var( $value, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) ) : false;
        if ( false === $id ) {
            wp_send_json_error( array( 'message' => __( 'The event ID is invalid.', 'lahuta-rest-api' ) ), 400 );
        }

        return $id;
    }

    private static function request_text( string $key ): string {
        return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
    }

    private function is_allowed_choice( string $key, array $field, $value, ?\WP_Post $post ): bool {
        if ( 'select' !== $field['type'] || isset( $field['options'][ $value ] ) ) {
            return true;
        }

        return 'lahuta_event_category' === $key && $post
            && $value === get_post_meta( $post->ID, $key, true );
    }

    public static function field_error( array $field ): string {
        $messages = array(
            /* translators: %s: Event field label. */
            'select'  => __( 'Select a value for %s.', 'lahuta-rest-api' ),
            /* translators: %s: Event field label. */
            'gallery' => __( 'Select an existing gallery for %s.', 'lahuta-rest-api' ),
            /* translators: %s: Event field label. */
            'date'    => __( 'Enter a valid date for %s.', 'lahuta-rest-api' ),
            /* translators: %s: Event field label. */
            'time'    => __( 'Enter a valid time for %s.', 'lahuta-rest-api' ),
            /* translators: %s: Event field label. */
            'url'     => __( 'Enter a valid HTTP or HTTPS URL for %s.', 'lahuta-rest-api' ),
            /* translators: %s: Event field label. */
            'email'   => __( 'Enter a valid email address for %s.', 'lahuta-rest-api' ),
            /* translators: %s: Event field label. */
            'decimal' => __( 'Enter a nonnegative amount with up to two decimal places for %s.', 'lahuta-rest-api' ),
            /* translators: %s: Event field label. */
            'integer' => __( 'Enter a nonnegative whole number for %s.', 'lahuta-rest-api' ),
        );
        /* translators: %s: Event field label. */
        $message = $messages[ $field['type'] ] ?? __( 'Enter a value for %s.', 'lahuta-rest-api' );

        return sprintf( $message, $field['label'] );
    }
}
