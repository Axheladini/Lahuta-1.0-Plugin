if (window.jQuery) {
    jQuery(document).ready(function($) {

        const $forms = $(
            '#lahuta-plugin-settings-form, #lahuta-contact-settings-form'
        );
        
        const settings = window.LahutaPluginSettings;

        if (!$forms.length || !settings) {
            return;
        }

        $forms.on('submit', function(event) {
            event.preventDefault();

            const $form = $(this);
            const $button = $form.find('button[type="submit"]');
            const $message = $form.find('[role="status"]');
            const buttonText = $button.text();
            const data = $form.serializeArray();

            $form.find('input[type="checkbox"][name]').each(function() {
                if (!this.checked) {
                    data.push({ name: this.name, value: '0' });
                }
            });

            data.push(
                { name: 'action', value: settings.action },
                { name: 'nonce', value: settings.nonce }
            );

            $button.prop('disabled', true).text(settings.strings.saving);
            $message.stop(true, true).addClass('d-none').removeClass('alert-success alert-danger').empty();

            $.ajax({
                url: settings.ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: data,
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
        });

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
}