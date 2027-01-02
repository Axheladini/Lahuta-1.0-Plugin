(function($) {
    if (!$) {
        return;
    }

    $(function() {
        const settings = window.LahutaPluginSettings;
        const $forms = $(
            '#lahuta-plugin-settings-form, #lahuta-contact-settings-form, #lahuta-about-settings-form, #lahuta-home-settings-form'
        );

        if (!$forms.length || !settings) {
            return;
        }

        $forms.on('submit', handleSettingsSubmit);
        $forms.on(
            'change',
            '[data-contact-page-image-input], [data-about-image-input], [data-home-image-input]',
            handleContactPageImageChange
        );

        const $homeForm = $forms.filter('#lahuta-home-settings-form');
        if ($homeForm.length) {
            $homeForm.on('change', '#lahuta-home-media-source', updateHomeMediaFields);
            updateHomeMediaFields();
        }

        function handleSettingsSubmit(event) {
            event.preventDefault();

            const $form = $(this);
            const $button = $form.find('button[type="submit"]');
            const $message = $form.find('[role="status"]');
            const buttonText = $button.text();
            const data = serializeForm($form);

            data.append('action', settings.action);
            data.append('nonce', settings.nonce);

            $button.prop('disabled', true).text(settings.strings.saving);
            $message
                .stop(true, true)
                .addClass('d-none')
                .removeClass('alert-success alert-danger')
                .empty();

            $.ajax({
                url: settings.ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: data,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (!response.success) {
                        showMessage(
                            $message,
                            response.data && response.data.message
                                ? response.data.message
                                : settings.strings.error,
                            'danger'
                        );
                        return;
                    }

                    showMessage($message, settings.strings.saved, 'success', true);
                    window.setTimeout(function() {
                        window.location.reload();
                    }, 2600);
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    const errorMessage = response && response.data && response.data.message
                        ? response.data.message
                        : settings.strings.error;

                    showMessage($message, errorMessage, 'danger');
                },
                complete: function() {
                    $button.prop('disabled', false).text(buttonText);
                }
            });
        }

        function handleContactPageImageChange() {
            const file = this.files && this.files[0];
            if (!file || !/^image\/(jpeg|png|gif|webp)$/.test(file.type)) {
                return;
            }

            const $input = $(this);
            const previewSelector = $input.is('[data-about-image-input]')
                ? '[data-about-image-preview]'
                : $input.is('[data-home-image-input]')
                    ? '[data-home-image-preview]'
                    : '[data-contact-page-image-preview]';
            const $preview = $input.siblings(previewSelector);
            if (!$preview.length) {
                return;
            }

            const previousUrl = $preview.data('previewUrl');
            if (previousUrl) {
                window.URL.revokeObjectURL(previousUrl);
            }

            const previewUrl = window.URL.createObjectURL(file);
            $preview
                .attr('src', previewUrl)
                .removeAttr('srcset sizes')
                .prop('hidden', false)
                .data('previewUrl', previewUrl)
                .off('error.contactPageImagePreview')
                .on('error.contactPageImagePreview', function() {
                    $(this).prop('hidden', true);
                });
        }

        function updateHomeMediaFields() {
            const isImageSource = $('#lahuta-home-media-source').val() === 'image';
            $('#lahuta-home-main-image')
                .closest('.lahuta-setting-row')
                .toggle(isImageSource);
            $('#lahuta-home-main-image').prop('disabled', !isImageSource);
            $('#lahuta-home-image-description')
                .closest('.lahuta-setting-row')
                .toggle(isImageSource);
            $('#lahuta-home-gallery')
                .closest('.lahuta-setting-row')
                .toggle(!isImageSource);
        }

        function serializeForm($form) {
            // TinyMCE keeps edited content outside the textarea until it is synced.
            if (window.tinymce && typeof window.tinymce.triggerSave === 'function') {
                window.tinymce.triggerSave();
            }

            const data = new FormData($form[0]);

            // Unchecked switches are omitted by the browser, so submit them as false.
            $form.find('input[type="checkbox"][name]').each(function() {
                if (!this.checked) {
                    data.append(this.name, '0');
                }
            });

            return data;
        }

        function showMessage($message, text, type, dismiss) {
            $message
                .stop(true, true)
                .removeClass('d-none alert-success alert-danger')
                .addClass('alert-' + type)
                .text(text)
                .fadeIn();

            if (dismiss) {
                $message.delay(2500).fadeOut(function() {
                    $message.addClass('d-none').show();
                });
            }
        }
    });
})(window.jQuery);
