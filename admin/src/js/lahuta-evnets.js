/* global jQuery */
jQuery(function ($) {
    const config = window.LahutaEvents;
    const $form = $('#lahuta-event-form');

    if (!config || !$form.length) {
        return;
    }

    const { strings } = config;
    const $list = $('#lahuta-event-list');
    const $search = $('#lahuta-event-search');
    const $pagination = $('#lahuta-event-pagination');
    const $pageStatus = $('#lahuta-event-page-status');
    const $listMessage = $('#lahuta-event-list-message');
    const $formMessage = $('#lahuta-event-form-message');
    const $submit = $('#lahuta-event-submit');
    const $cancel = $('#lahuta-event-cancel');
    const $editor = $('#lahuta_event_description');
    const $image = $('#lahuta-event-thumbnail-preview');
    const $removeImage = $('#lahuta-event-remove-thumbnail');
    const $category = $('#lahuta-input-lahuta_event_category');
    const pageSize = 5;
    let events = [];
    let page = 1;
    let busy = false;
    let mediaFrame;

    function request(action, data = {}) {
        return $.ajax({
            url: config.ajaxUrl,
            method: 'POST',
            dataType: 'json',
            data: { ...data, action, nonce: config.nonce },
        }).then(function (response, textStatus, xhr) {
            if (response?.success === true && response.data) {
                return response;
            }

            return $.Deferred().reject(xhr, 'invalidresponse').promise();
        });
    }

    function showMessage($element, text, type = 'danger') {
        $element.removeClass('d-none alert-danger alert-success').addClass('alert-' + type).text(text);
    }

    function clearMessage($element) {
        $element.addClass('d-none').empty();
    }

    function errorMessage(xhr, textStatus, fallback = strings.error) {
        const response = xhr.responseJSON;
        const message = response?.data?.message || response?.message;
        if (typeof message === 'string' && message.trim()) {
            const reference = response?.data?.reference;
            return reference ? message + ' ' + strings.reference.replace('%s', () => reference) : message;
        }

        const status = xhr.status;
        const body = xhr.responseText?.trim();
        if (textStatus === 'timeout') {
            return strings.timeout;
        }
        if (status === 503) {
            return strings.unavailable;
        }
        if (status === 401 || body === '-1') {
            return strings.sessionExpired;
        }
        if (body === '0') {
            return strings.handlerMissing;
        }
        if (!status) {
            return strings.offline;
        }
        if (status === 413) {
            return strings.tooLarge;
        }
        if (status >= 500) {
            return strings.serverError.replace('%s', status);
        }
        if (textStatus === 'parsererror' || textStatus === 'invalidresponse') {
            return strings.invalidResponse.replace('%s', status);
        }

        return fallback + ' ' + strings.httpStatus.replace('%s', status);
    }

    function setBusy(value) {
        busy = value;
        $form.attr('aria-busy', value ? 'true' : 'false');
        $submit.prop('disabled', value).find('.spinner-border').toggleClass('d-none', !value);
        $cancel.prop('disabled', value);
    }

    function setThumbnail(id, url) {
        $form.find('[name="thumbnail_id"]').val(id || '');
        $image.prop('hidden', !url);
        $removeImage.prop('hidden', !id);
        if (url) {
            $image.attr('src', url);
        } else {
            $image.removeAttr('src');
        }
    }

    function editor() {
        return window.tinymce?.get($editor.attr('id'));
    }

    function setDescription(value) {
        $editor.val(value);
        editor()?.setContent(value);
    }

    function currentDescription() {
        const richEditor = editor();
        return richEditor && !richEditor.isHidden() ? richEditor.getContent() : $editor.val();
    }

    function fieldControl(key) {
        if (key === 'thumbnail_id') {
            return $('#lahuta-event-choose-thumbnail');
        }

        return $form.find(':input').filter(function () {
            return this.name === key || this.name === 'fields[' + key + ']';
        });
    }

    function fieldFeedback(key) {
        return $form.find('[data-event-error]').filter(function () {
            return this.dataset.eventError === key;
        });
    }

    function clearErrors() {
        $form.find('.is-invalid').removeClass('is-invalid').removeAttr('aria-invalid');
        $form.find('[data-event-error]').removeClass('d-block');
    }

    function showErrors(errors, message) {
        for (const [key, text] of Object.entries(errors)) {
            fieldControl(key).addClass('is-invalid').attr('aria-invalid', 'true');
            fieldFeedback(key).text(text).addClass('d-block');
        }
        showMessage($formMessage, message);
    }

    $form.find('[data-event-error]').each(function () {
        this.dataset.defaultText = this.textContent.trim();
    });

    function resetForm() {
        $category.find('[data-legacy-category]').remove();
        $form[0].reset();
        setDescription('');
        setThumbnail(0, '');
        clearErrors();
        clearMessage($formMessage);
        $cancel.prop('hidden', true);
        $('#lahuta-event-form-title').text(strings.add);
        $submit.find('[data-event-submit-label]').text(strings.add);
    }

    function populateForm(event) {
        resetForm();
        $form.find('[name="event_id"]').val(event.id);
        fieldControl('title').val(event.title);
        setDescription(event.description);
        setThumbnail(event.thumbnailId, event.thumbnail);

        const category = event.fields.lahuta_event_category;
        if (category && !$category.find('option').toArray().some((option) => option.value === category)) {
            $('<option>', {
                value: category,
                text: strings.legacyCategory + ': ' + category,
                'data-legacy-category': '',
            }).appendTo($category);
        }

        for (const [key, value] of Object.entries(event.fields)) {
            const $input = fieldControl(key);
            if ($input.is(':checkbox')) {
                $input.prop('checked', Boolean(value));
            } else {
                $input.val(value);
            }
        }

        $cancel.prop('hidden', false);
        $('#lahuta-event-form-title').text(strings.edit);
        $submit.find('[data-event-submit-label]').text(strings.update);
        fieldControl('title').trigger('focus');
    }

    $('#lahuta-event-choose-thumbnail').on('click', function () {
        if (!mediaFrame) {
            mediaFrame = window.wp.media({
                title: strings.chooseImage,
                button: { text: strings.useImage },
                library: { type: 'image' },
                multiple: false,
            });

            mediaFrame.on('select', function () {
                const attachment = mediaFrame.state().get('selection').first().toJSON();
                setThumbnail(attachment.id, attachment.sizes?.medium?.url || attachment.url);
                fieldControl('thumbnail_id').removeClass('is-invalid').removeAttr('aria-invalid');
                fieldFeedback('thumbnail_id').removeClass('d-block');
            });

            mediaFrame.on('open', function () {
                const selection = mediaFrame.state().get('selection');
                const id = Number($form.find('[name="thumbnail_id"]').val());
                selection.reset(id ? [window.wp.media.attachment(id)] : []);
            });
        }

        mediaFrame.open();
    });

    $removeImage.on('click', function () {
        setThumbnail(0, '');
    });
    $cancel.on('click', resetForm);

    $form.on('submit', function (event) {
        event.preventDefault();
        if (busy) {
            return;
        }

        clearMessage($formMessage);
        clearErrors();
        const errors = {};
        const data = {};
        const fields = {};
        const fieldName = /^fields\[([a-z0-9_]+)\]$/;

        $form.find(':input[name]').each(function () {
            const key = this.name.match(fieldName)?.[1];
            if (key) {
                fields[key] = this.type === 'checkbox' ? String(Number(this.checked)) : this.value.trim();
            } else {
                data[this.name] = this.value;
            }

            if (this.required && (!this.validity.valid || !this.value.trim())) {
                const errorKey = key || this.name;
                errors[errorKey] = fieldFeedback(errorKey).attr('data-default-text');
            }
        });

        data.description = currentDescription();
        const richEditor = editor();
        const descriptionText = richEditor && !richEditor.isHidden()
            ? richEditor.getContent({ format: 'text' })
            : data.description;

        for (const [key, value] of Object.entries({ description: descriptionText, thumbnail_id: data.thumbnail_id })) {
            if (!value.trim()) {
                errors[key] = fieldFeedback(key).attr('data-default-text');
            }
        }

        if (Object.keys(errors).length) {
            showErrors(errors, strings.invalid);
            return;
        }

        setBusy(true);
        request('lahuta_save_event', { ...data, fields })
            .done(function (response) {
                resetForm();
                showMessage($listMessage, response.data.message, 'success');
                loadEvents();
            })
            .fail(function (xhr, textStatus) {
                showErrors(xhr.responseJSON?.data?.fields || {}, errorMessage(xhr, textStatus));
            })
            .always(function () {
                setBusy(false);
            });
    });

    $list.on('click', 'button[data-event-action]', function () {
        const action = this.dataset.eventAction;
        const event = events.find((item) => item.id === Number(this.dataset.eventId));

        if (busy || !event) {
            return;
        }

        clearMessage($listMessage);
        if (action === 'edit') {
            setBusy(true);
            request('lahuta_get_event', { event_id: event.id })
                .done((response) => populateForm(response.data))
                .fail((xhr, textStatus) => showMessage($listMessage, errorMessage(xhr, textStatus)))
                .always(() => setBusy(false));
            return;
        }

        if (!window.confirm(strings.deleteConfirm.replace('%s', () => event.title || strings.untitled))) {
            return;
        }

        setBusy(true);
        request('lahuta_delete_event', { event_id: event.id })
            .done(function (response) {
                if (Number($form.find('[name="event_id"]').val()) === event.id) {
                    resetForm();
                }
                showMessage($listMessage, response.data.message, 'success');
                loadEvents();
            })
            .fail((xhr, textStatus) => showMessage($listMessage, errorMessage(xhr, textStatus)))
            .always(() => setBusy(false));
    });

    function loadEvents() {
        request('lahuta_list_events')
            .done(function (response) {
                events = response.data.events;
                renderList();
            })
            .fail(function (xhr, textStatus) {
                renderList();
                showMessage($listMessage, errorMessage(xhr, textStatus));
            });
    }

    function renderList() {
        const query = $search.val().trim().toLocaleLowerCase();
        const matches = events.filter(function (event) {
            return [event.title || strings.untitled, event.status, event.statusKey]
                .some((value) => value.toLocaleLowerCase().includes(query));
        });
        const pages = Math.ceil(matches.length / pageSize);

        $list.empty();
        $pagination.empty();
        $pageStatus.empty();

        if (!pages) {
            $('<tr>', { class: 'lahuta-table__body--row' })
                .append($('<td>', { colspan: 5, class: 'lahuta-table__body--cell', text: strings.empty }))
                .appendTo($list);
            return;
        }

        page = Math.min(page, pages);
        matches.slice((page - 1) * pageSize, page * pageSize).forEach(renderRow);

        if (pages > 1) {
            pageButton(strings.previous, page - 1, page === 1);
            for (let number = 1; number <= pages; number++) {
                pageButton(number, number, false, number === page);
            }
            pageButton(strings.next, page + 1, page === pages);
            $pageStatus.text(strings.page.replace('%1$s', page).replace('%2$s', pages));
        }
    }

    function renderRow(event) {
        const $row = $('<tr>', { class: 'lahuta-table__body--row' }).appendTo($list);
        const $thumbnail = $('<td>', { class: 'lahuta-table__body--cell' }).appendTo($row);

        if (event.thumbnail) {
            $('<img>', {
                src: event.thumbnail,
                alt: '',
                class: 'rounded object-fit-cover',
                width: 48,
                height: 48,
            }).appendTo($thumbnail);
        }

        [event.title || strings.untitled, event.date, event.status].forEach(function (value) {
            $('<td>', { class: 'lahuta-table__body--cell', text: value }).appendTo($row);
        });

        const $actions = $('<td>', { class: 'lahuta-table__body--cell text-end text-nowrap' }).appendTo($row);
        if (event.canEdit) {
            eventButton($actions, event.id, 'edit', strings.editAction, 'btn-outline-primary me-2 lahuta-table__update_btn');
        }
        if (event.canDelete) {
            eventButton($actions, event.id, 'delete', strings.deleteAction, 'btn-outline-danger lahuta-table__delete_btn');
        }
    }

    function eventButton($cell, id, action, label, style) {
        $('<button>', {
            type: 'button',
            class: 'btn btn-sm ' + style,
            'data-event-action': action,
            'data-event-id': id,
            text: label,
        }).appendTo($cell);
    }

    function pageButton(label, number, disabled, active = false) {
        const $item = $('<li>', { class: 'page-item' })
            .toggleClass('disabled', disabled)
            .toggleClass('active', active)
            .appendTo($pagination);
        const $button = $('<button>', {
            type: 'button',
            class: 'page-link',
            'data-page': number,
            text: label,
        }).prop('disabled', disabled).appendTo($item);
        if (active) {
            $button.attr('aria-current', 'page');
        }
    }

    $search.on('input', function () {
        page = 1;
        renderList();
    });

    $pagination.on('click', '[data-page]', function () {
        page = Number(this.dataset.page);
        renderList();
        $pagination.find('[aria-current="page"]').trigger('focus');
    });

    const $settingsForm = $('#lahuta-event-settings-form');
    const $settingsMessage = $('#lahuta-event-settings-message');
    const settings = window.LahutaPluginSettings;

    if (settings) {
        $settingsForm.on('submit', function (event) {
            event.preventDefault();
            const data = $settingsForm.serializeArray();
            const $button = $settingsForm.find('button[type="submit"]');
            const buttonText = $button.text();

            $settingsForm.find('input[type="checkbox"][name]:not(:checked)').each(function () {
                data.push({ name: this.name, value: '0' });
            });
            data.push(
                { name: 'action', value: settings.action },
                { name: 'nonce', value: settings.nonce },
            );

            clearMessage($settingsMessage);
            $button.prop('disabled', true).text(settings.strings.saving);
            $.ajax({ url: settings.ajaxUrl, method: 'POST', dataType: 'json', data })
                .done(function (response) {
                    showMessage($settingsMessage, response.data.message, 'success');
                    window.history.replaceState(null, '', '#events-settings');
                    window.setTimeout(() => window.location.reload(), 800);
                })
                .fail(function (xhr, textStatus) {
                    showMessage($settingsMessage, errorMessage(xhr, textStatus, settings.strings.error));
                    $button.prop('disabled', false).text(buttonText);
                });
        });
    }

    if (window.location.hash === '#events-settings' && window.bootstrap?.Tab) {
        window.bootstrap.Tab.getOrCreateInstance(document.getElementById('lahuta-events-tab')).show();
        window.bootstrap.Tab.getOrCreateInstance(document.getElementById('events-settings-tab')).show();
    }

    loadEvents();
});
