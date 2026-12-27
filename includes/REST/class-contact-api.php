<?php

namespace LahutaRestAPI\REST;

defined('ABSPATH') || exit;

class LahutaContactApi {

    private const REST_NAMESPACE = 'wp/v2';
    private const REST_ROUTE = '/lahuta-contact';
    private const NAME_PARAM = 'name';
    private const EMAIL_PARAM = 'email';
    private const MESSAGE_PARAM = 'message';
    private const NAME_MAX_LENGTH = 100;
    private const MESSAGE_MAX_LENGTH = 5000;
    private const ADMIN_EMAIL_OPTION = 'admin_email';
    private const ERROR_INVALID_CONTACT_DATA = 'invalid_contact_data';
    private const ERROR_INVALID_CONTACT_RECIPIENT = 'invalid_contact_recipient';
    private const ERROR_CONTACT_FORM_DISABLED = 'contact_form_disabled';
    private const ERROR_EMAIL_FAILED = 'email_failed';

    public function __construct() {

        add_action('rest_api_init', [$this, 'register_routes']);

    }

    public function register_routes() {

        register_rest_route(
            self::REST_NAMESPACE,
            self::REST_ROUTE,
            array(
                array(
                    'methods'             => \WP_REST_Server::READABLE,
                    'callback'            => array( $this, 'get_contact_settings' ),
                    'permission_callback' => '__return_true',
                ),
                array(
                    'methods'             => \WP_REST_Server::CREATABLE,
                    'callback'            => array( $this, 'lahuta_send_email' ),
                    'permission_callback' => '__return_true',
                    'args'                => array(
                        self::NAME_PARAM => array(
                            'required'          => true,
                            'type'              => 'string',
                            'maxLength'         => self::NAME_MAX_LENGTH,
                            'sanitize_callback' => 'sanitize_text_field',
                        ),
                        self::EMAIL_PARAM => array(
                            'required'          => true,
                            'type'              => 'string',
                            'format'            => 'email',
                            'sanitize_callback' => 'sanitize_email',
                        ),
                        self::MESSAGE_PARAM => array(
                            'required'          => true,
                            'type'              => 'string',
                            'maxLength'         => self::MESSAGE_MAX_LENGTH,
                            'sanitize_callback' => 'sanitize_textarea_field',
                        ),
                    ),
                ),
            )
        );
    }

    public function get_contact_settings(): \WP_REST_Response {
        return new \WP_REST_Response(
            \LahutaRestAPI\Admin\LahutaPluginSettings::get_public_contact_settings(),
            200
        );
    }

    public function lahuta_send_email(\WP_REST_Request $request) {
        if ( ! \LahutaRestAPI\Admin\LahutaPluginSettings::is_contact_form_enabled() ) {
            return new \WP_Error(
                self::ERROR_CONTACT_FORM_DISABLED,
                __( 'The contact form is currently disabled.', 'lahuta-rest-api' ),
                array( 'status' => 403 )
            );
        }

        $raw_name    = $request->get_param(self::NAME_PARAM);
        $raw_email   = $request->get_param(self::EMAIL_PARAM);
        $raw_message = $request->get_param(self::MESSAGE_PARAM);

        if ( ! is_string( $raw_name ) || ! is_string( $raw_email ) || ! is_string( $raw_message ) ) {
            return new \WP_Error(
                self::ERROR_INVALID_CONTACT_DATA,
                __( 'Please provide valid contact information.', 'lahuta-rest-api' ),
                ['status' => 400]
            );
        }

        $name    = trim( sanitize_text_field( $raw_name ) );
        $email   = sanitize_email( trim( $raw_email ) );
        $message = trim( sanitize_textarea_field( $raw_message ) );

        if ( '' === $name || '' === $message || ! is_email( $email ) ) {
            return new \WP_Error(
                self::ERROR_INVALID_CONTACT_DATA,
                __( 'Please provide valid contact information.', 'lahuta-rest-api' ),
                ['status' => 400]
            );
        }

        $contact_settings = \LahutaRestAPI\Admin\LahutaPluginSettings::get_public_contact_settings();
        $custom_email     = $contact_settings['email'] ?? '';
        $custom_email   = is_string( $custom_email ) ? sanitize_email( $custom_email ) : '';
        $admin_email    = get_option( self::ADMIN_EMAIL_OPTION, '' );
        $admin_email    = is_string( $admin_email ) ? sanitize_email( $admin_email ) : '';
        $to             = is_email( $custom_email ) ? $custom_email : $admin_email;

        if ( ! is_email( $to ) ) {
            return new \WP_Error(
                self::ERROR_INVALID_CONTACT_RECIPIENT,
                __( 'The contact recipient email address is invalid.', 'lahuta-rest-api' ),
                ['status' => 500]
            );
        }

        $subject = __( 'Website contact page submision', 'lahuta-rest-api' );

        $body = sprintf(
            /* translators: 1: sender name, 2: sender email, 3: contact message. */
            __( "Name: %1\$s\nEmail: %2\$s\n\nMessage:\n%3\$s", 'lahuta-rest-api' ),
            $name,
            $email,
            $message
        );

        $headers = [
            'Content-Type: text/plain; charset=UTF-8',
            'Reply-To: ' . $email,
        ];

        $sent = wp_mail($to, $subject, $body, $headers);

        if (!$sent) {
            return new \WP_Error(
                self::ERROR_EMAIL_FAILED,
                __( 'Unable to send the message.', 'lahuta-rest-api' ),
                ['status' => 500]
            );
        }

        return new \WP_REST_Response([
            'success' => true,
            'message' => __( 'Your message has been submitted successfully.', 'lahuta-rest-api' ),
        ], 200);
    }
}