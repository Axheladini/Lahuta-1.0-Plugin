<?php

use LahutaRestAPI\Admin\AddNewEvent;

defined( 'ABSPATH' ) || exit;

$event_fields = AddNewEvent::form_fields();
$today = wp_date( 'Y-m-d' );

if ( isset( $event_fields['lahuta_event_gallery'] ) ) {
    $event_galleries = get_posts(
        array(
            'post_type'      => 'lahuta_gallery',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
        )
    );
}
?>

<div id="lahuta-events-admin" class="lahuta-gallery-cat-mng container-fluid">
    <div class="row">
        <div class="col-md-7">
            <div id="lahuta-event-list-message" class="alert d-none" role="status" aria-live="polite"></div>
            <div class="lahuta-category-search mb-3 lahuta-search">
                <label for="lahuta-event-search" class="form-label lahuta-search">
                    <?php esc_html_e( 'Filter by event name or status', 'lahuta-rest-api' ); ?>
                </label>
                <input type="search" id="lahuta-event-search" class="form-control lahuta-search__input" autocomplete="off">
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle lahuta-table">
                    <thead class="table-light lahuta-table__head">
                        <tr class="lahuta-table__head--row">
                            <th class="lahuta-table__head--cell" scope="col"><?php esc_html_e( 'Image', 'lahuta-rest-api' ); ?></th>
                            <th class="lahuta-table__head--cell" scope="col"><?php esc_html_e( 'Event', 'lahuta-rest-api' ); ?></th>
                            <th class="lahuta-table__head--cell" scope="col"><?php esc_html_e( 'Start date', 'lahuta-rest-api' ); ?></th>
                            <th class="lahuta-table__head--cell" scope="col"><?php esc_html_e( 'Status', 'lahuta-rest-api' ); ?></th>
                            <th class="lahuta-table__head--cell text-end" scope="col"><?php esc_html_e( 'Actions', 'lahuta-rest-api' ); ?></th>
                        </tr>
                    </thead>
                    <tbody class="lahuta-table__body" id="lahuta-event-list">
                        <tr class="lahuta-table__body--row">
                            <td class="lahuta-table__body--cell" colspan="5"><?php esc_html_e( 'Loading events…', 'lahuta-rest-api' ); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <nav aria-label="<?php esc_attr_e( 'Event pages', 'lahuta-rest-api' ); ?>">
                <ul id="lahuta-event-pagination" class="pagination justify-content-center"></ul>
            </nav>
            <p id="lahuta-event-page-status" class="text-muted text-center" aria-live="polite"></p>
        </div>

        <div class="col-md-5 lahuta-form-holder">
            <div class="card mb-6 lahuta-card">
                <form id="lahuta-event-form" class="lahuta-form lahuta-form--content" novalidate>
                    <header class="lahuta-card__header">
                        <div class="lahuta-card__heading">
                            <span class="lahuta-card__icon bi bi-calendar-event" aria-hidden="true"></span>
                            <div>
                                <h4 class="lahuta-h4" id="lahuta-event-form-title"><?php esc_html_e( 'Add event', 'lahuta-rest-api' ); ?></h4>
                                <p><?php esc_html_e( 'Add the event details and its featured image.', 'lahuta-rest-api' ); ?></p>
                            </div>
                        </div>
                        <div class="lahuta-card__actions">
                            <button type="submit" class="btn btn-primary lahuta-form__input lahuta-form__input--submit" id="lahuta-event-submit">
                                <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span>
                                <span data-event-submit-label><?php esc_html_e( 'Add event', 'lahuta-rest-api' ); ?></span>
                            </button>
                            <button type="button" class="btn btn-secondary" id="lahuta-event-cancel" hidden><?php esc_html_e( 'Cancel edit', 'lahuta-rest-api' ); ?></button>
                        </div>
                    </header>
                    <input type="hidden" name="event_id" value="">
                    <div id="lahuta-event-form-message" class="alert d-none" role="alert"></div>

                    <div class="form-group">
                        <label for="lahuta-event-title" class="lahuta-form__label"><?php esc_html_e( 'Event title', 'lahuta-rest-api' ); ?></label>
                        <input type="text" name="title" id="lahuta-event-title" class="form-control lahuta-form__input" required aria-describedby="lahuta-event-title-error">
                        <small class="invalid-feedback" id="lahuta-event-title-error" data-event-error="title"><?php esc_html_e( 'Enter an event title.', 'lahuta-rest-api' ); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="lahuta_event_description" class="lahuta-form__label"><?php esc_html_e( 'Event description', 'lahuta-rest-api' ); ?></label>
                        <div class="lahuta-form__editor">
                            <?php
                            wp_editor(
                                '',
                                'lahuta_event_description',
                                array(
                                    'textarea_name' => 'description',
                                    'media_buttons' => false,
                                    'textarea_rows' => 7,
                                    'editor_class'  => 'form-control lahuta-form__input',
                                )
                            );
                            ?>
                        </div>
                        <small class="invalid-feedback" id="lahuta-event-description-error" data-event-error="description"><?php esc_html_e( 'Enter an event description.', 'lahuta-rest-api' ); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="lahuta-event-choose-thumbnail" class="lahuta-form__label"><?php esc_html_e( 'Event thumbnail', 'lahuta-rest-api' ); ?></label>
                        <div class="lahuta-form__upload-wrapper">
                            <input type="hidden" name="thumbnail_id" value="">
                            <button type="button" class="lahuta-form__upload-btn" id="lahuta-event-choose-thumbnail" aria-describedby="lahuta-event-thumbnail-error">
                                <i class="bi bi-image" aria-hidden="true"></i>
                                <?php esc_html_e( 'Choose an image', 'lahuta-rest-api' ); ?>
                            </button>
                            <img class="img-thumbnail d-block mt-2" id="lahuta-event-thumbnail-preview" alt="" width="140" hidden>
                            <button type="button" class="btn btn-link mt-2" id="lahuta-event-remove-thumbnail" hidden>
                                <?php esc_html_e( 'Remove image', 'lahuta-rest-api' ); ?>
                            </button>
                        </div>
                        <small class="invalid-feedback" id="lahuta-event-thumbnail-error" data-event-error="thumbnail_id"><?php esc_html_e( 'Choose a valid image for the event thumbnail.', 'lahuta-rest-api' ); ?></small>
                    </div>

                    <?php foreach ( $event_fields as $key => $field ) :
                        $field_id   = 'lahuta-input-' . $key;
                        $field_name = 'fields[' . $key . ']';
                        $type       = $field['type'];
                        $field_error = AddNewEvent::field_error( $field );
                        ?>
                        <div class="form-group">
                            <label for="<?php echo esc_attr( $field_id ); ?>" class="lahuta-form__label"><?php echo esc_html( $field['label'] ); ?></label>
                            <?php if ( 'select' === $type || 'gallery' === $type ) : ?>
                                <select id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_name ); ?>" class="form-select lahuta-form__input lahuta-form__input--select" required aria-describedby="<?php echo esc_attr( $field_id ); ?>-error">
                                    <option value=""><?php esc_html_e( 'Select an option', 'lahuta-rest-api' ); ?></option>
                                    <?php if ( 'gallery' === $type ) : ?>
                                        <?php foreach ( $event_galleries as $gallery ) : ?>
                                            <option value="<?php echo esc_attr( $gallery->ID ); ?>"><?php echo esc_html( $gallery->post_title ); ?></option>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <?php foreach ( $field['options'] as $value => $label ) : ?>
                                            <option value="<?php echo esc_attr( $value ); ?>" <?php selected( 'lahuta_event_category' === $key && 'other' === $value ); ?>><?php echo esc_html( $label ); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <?php if ( 'gallery' === $type && ! $event_galleries ) : ?>
                                    <small class="form-text"><?php esc_html_e( 'Publish a gallery in the Gallery tab to select it here.', 'lahuta-rest-api' ); ?></small>
                                <?php endif; ?>
                            <?php elseif ( 'checkbox' === $type ) : ?>
                                <div class="form-check form-switch">
                                    <input type="checkbox" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_name ); ?>" class="form-check-input" value="1" aria-describedby="<?php echo esc_attr( $field_id ); ?>-error">
                                </div>
                            <?php elseif ( 'textarea' === $type ) : ?>
                                <textarea id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_name ); ?>" class="form-control lahuta-form__input" rows="3" required aria-describedby="<?php echo esc_attr( $field_id ); ?>-error"></textarea>
                            <?php else :
                                $is_number = in_array( $type, array( 'decimal', 'integer' ), true );
                                $value = 'event_date' === $key ? $today : '';
                                ?>
                                <input id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_name ); ?>"
                                    type="<?php echo esc_attr( $is_number ? 'number' : $type ); ?>"
                                    class="form-control lahuta-form__input" value="<?php echo esc_attr( $value ); ?>"
                                    <?php if ( $is_number ) : ?> min="0" step="<?php echo esc_attr( 'decimal' === $type ? '0.01' : '1' ); ?>"<?php endif; ?>
                                    required aria-describedby="<?php echo esc_attr( $field_id ); ?>-error">
                            <?php endif; ?>
                            <small class="invalid-feedback" id="<?php echo esc_attr( $field_id ); ?>-error" data-event-error="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field_error ); ?></small>
                        </div>
                    <?php endforeach; ?>

                </form>
            </div>
        </div>
    </div>
</div>
