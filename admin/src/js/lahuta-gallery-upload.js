if (window.jQuery) {
    jQuery(document).ready(function($) {

        const $galleryForm = $('#lahuta-gallery-add-new-form');

        // The form is not on the page when this script runs elsewhere.
        if (!$galleryForm.length || !window.LahutaGallery) {
            return;
        }

        const strings = LahutaGallery.strings;
        const limits = LahutaGallery.limits;
        const settings = LahutaGallery.settings || {};
        const galleryDateEnabled = !!settings.galleryDateCreatedEnabled;
        const imageDateEnabled = !!settings.imageDateCreatedEnabled;
        const fileExtensionPattern = /\.(jpe?g|png|gif|webp)$/i;

        const $message = $('#lahuta-gallery-message');
        const $submit = $('#lahuta-gallery-submit');
        const $submitLabel = $submit.find('.lahuta-gallery-submit__label');
        const $submitSpinner = $submit.find('.spinner-border');
        const $cancelEdit = $('#lahuta-cancel-gallery-edit');
        const $galleryCategory = $('#galleryCategory');
        const $galleryDescription = $('#lahutaGalleryDescription');
        const $imagesInput = $('#galleryImages');
        const $imagesList = $('#lahuta-gallery-images-list');
        const $galleryId = $('#galleryId');
        const $list = $('#lahuta-gallery-list');
        const $search = $('#lahuta-gallery-search');
        const $pagination = $('#lahuta-gallery-pagination');
        const $pageStatus = $('#lahuta-gallery-page-status');
        const $status = $('#lahuta-gallery-status');
        const $galleryCreatedDate = $('#galleryCreatedDate');

        const galleriesPerPage = 5;
        const imageItems = {};
        let galleries = [];
        let currentPage = 1;
        let imageCounter = 0;
        let removedImages = [];
        let submitting = false;

        const validationRules = {
            galleryTitle: {
                required: true,
                minlength: limits.titleMin,
                maxlength: limits.titleMax
            },
            galleryCategory: {
                required: true,
                min: 1
            }
        };

        if (galleryDateEnabled) {
            validationRules.galleryCreatedDate = {
                required: true,
                date: true
            };
        }

        $galleryForm.validate({
            onfocusout: false,
            onkeyup: false,
            onclick: false,
            rules: validationRules,
            errorPlacement: function() {}
        });

        if (galleryDateEnabled && $galleryCreatedDate.length && !$galleryCreatedDate.val()) {
            $galleryCreatedDate.val(getTodayDate());
        }
       
       
        $galleryForm.on('submit', function(event) {
            event.preventDefault();
            if (submitting) {
                return;
            }

            const validator = $galleryForm.data('validator');

            $galleryForm.find('.lahuta-form__error').css('display', 'none');
            hideMessage();

            if (!validator.element('#galleryTitle')) {
                $('#galleryTitleError').css('display', 'block');
            }
            const description = getEditorContent($galleryDescription);
            const descriptionLength = [...getPlainText(description)].length;
            const descriptionValid = descriptionLength > 0 && descriptionLength <= limits.excerptMax;
            if (!descriptionValid) {
                $('#galleryDescriptionError').css('display', 'block');
            }
            if (!validator.element('#galleryCategory')) {
                $('#galleryCategoryError').css('display', 'block');
            }
            if (galleryDateEnabled && !validator.element('#galleryCreatedDate')) {
                $('#galleryCreatedDateError').css('display', 'block');
            }
            const formValid = validator.form();
            const imagesValid = validateImageItems();

            if (!formValid || !descriptionValid) {
                return;
            }
            if (!imagesValid) {
                showMessage(strings.fixImageErrors, 'danger');
                return;
            }

            const formData = buildFormData(description);

            setSubmitting(true);

            $.ajax({
                url: LahutaGallery.ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        showMessage(response.data.message, 'success');
                        resetForm();
                        fetchGalleries();
                    } else {
                        showMessage(response.data.message, 'danger');
                    }
                },
                error: function(xhr) {
                    showMessage(getAjaxErrorMessage(xhr), 'danger');
                    showServerErrors(xhr.responseJSON && xhr.responseJSON.data
                        ? xhr.responseJSON.data.errors
                        : null);
                },
                complete: function() {
                    setSubmitting(false);
                }
            });
        });

        // Remove error message on focus
        $galleryForm.on('focus', 'input, textarea, select, date', function() {
            $(this).closest('.form-group, .lahuta-image-item__field')
                .find('.lahuta-form__error').first().css('display', 'none');
        });

        /**
         * Multiple image uploader: every selected file becomes an editable item.
         */
        $imagesInput.on('change', function() {
            const files = Array.from(this.files);
            let rejected = false;

            files.forEach(function(file) {
                if ($imagesList.children().length >= limits.maxImages) {
                    showMessage(strings.tooManyImages, 'danger');
                    return;
                }
                if (!fileExtensionPattern.test(file.name)) {
                    rejected = true;
                    return;
                }
                addImageItem({
                    file: file,
                    title: file.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ')
                });
            });

            if (rejected) {
                showMessage(strings.invalidFile, 'danger');
            }

            // Clear the selection so the same file can be picked again.
            $imagesInput.val('');
        });

        $imagesList.on('change', '.lahuta-image-item__replace', function() {
            const $input = $(this);
            const uid = $input.closest('.lahuta-image-item').data('uid');
            const file = this.files[0] || null;

            if (file && !fileExtensionPattern.test(file.name)) {
                $input.val('');
                showMessage(strings.invalidFile, 'danger');
                return;
            }

            imageItems[uid].file = file;
            if (file) {
                setItemPreview(uid, file);
            }
        });

        $imagesList.on('change', '.lahuta-image-item__main', function() {
            const selectedUid = $(this).closest('.lahuta-image-item').data('uid');

            Object.keys(imageItems).forEach(function(uid) {
                imageItems[uid].isMain = String(uid) === String(selectedUid);
            });
            $('#lahutaMainImageError').hide().empty();
        });

        $imagesList.on('click', '[data-image-action="remove"]', function() {
            const $item = $(this).closest('.lahuta-image-item');
            removeImageItem($item.data('uid'));
        });

        // Edit gallery, the button click handler from inside the gallery list
        $list.on('click', '[data-gallery-action="edit"]', function() {
            const gallery = findGallery($(this).data('gallery-id'));

            if (submitting || !gallery) {
                return;
            }

            resetForm();
            $galleryId.val(gallery.id);
            $('#galleryTitle').val(gallery.title);
            setGalleryDescription(gallery.description || '');
            $('#galleryCategory').val(gallery.category_id ? String(gallery.category_id) : '');
            $('#galleryCreatedDate').val(gallery.created_date ? String(gallery.created_date) : '');

            gallery.images.forEach(function(image) {
                addImageItem({ existing: image, title: image.title, description: image.description });
            });

            $cancelEdit.prop('hidden', false);
            $submit.prop('hidden', false).removeClass('d-none');
            $('#lahuta-gallery-form-title').text(strings.update);
            updateSubmitLabel();
            hideMessage();
            $status.empty();
            $('#galleryTitle').trigger('focus');
            $galleryForm[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        // Delete gallery and all of its images
        $list.on('click', '[data-gallery-action="delete"]', function() {
            const $button = $(this);
            const gallery = findGallery($button.data('gallery-id'));

            if (submitting || !gallery?.can_delete || !window.confirm(strings.deleteConfirm.replace('%s', () => gallery.title))) {
                return;
            }

            $button.prop('disabled', true);

            $.ajax({
                url: LahutaGallery.ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'lahuta_delete_gallery',
                    nonce: LahutaGallery.nonce,
                    gallery_id: gallery.id
                },
                success: function(response) {
                    if (response.success) {
                        if ($galleryId.val() === String(gallery.id)) {
                            resetForm();
                        }
                        showStatus(response.data.message, 'success');
                        fetchGalleries();
                    } else {
                        $button.prop('disabled', false);
                        showStatus(response.data.message, 'danger');
                    }
                },
                error: function(xhr) {
                    $button.prop('disabled', false);
                    showStatus(getAjaxErrorMessage(xhr), 'danger');
                }
            });
        });

        $cancelEdit.on('click', function() {
            resetForm();
            hideMessage();
        });

        $('#galleryImagesChooseButton').on('click', function() {
            $submit.prop('hidden', false).removeClass('d-none');
        });

        $search.on('input', function() {
            currentPage = 1;
            renderGalleryList();
        });

        $pagination.on('click', 'button[data-page]', function() {
            currentPage = parseInt($(this).data('page'), 10);
            renderGalleryList();
        });

        $('#add-gallery-tab').on('shown.bs.tab', refreshGalleryData);

        function esc(value) {
            return $('<div>').text(value == null ? '' : String(value)).html();
        }

        function hasEditor() {
            return !!(window.wp && wp.editor && wp.editor.initialize);
        }

        function addImageItem(options) {
            const uid = ++imageCounter;
            const existing = options.existing || null;
            const editorId = 'lahutaImageDesc' + uid;

            imageItems[uid] = {
                id: existing ? existing.id : 0,
                file: options.file || null,
                isMain: existing ? !!existing.is_main : false,
                previewUrl: null
            };

            const imageDateField = imageDateEnabled
                ? '<div class="form-group lahuta-image-item__field mb-2">' +
                    '<label class="form-label lahuta-form__label" for="LahutaImageDate' + uid + '">' + esc(strings.dateDescription) + '</label>' +
                    '<input type="date" name="imageCreatedDate" id="LahutaImageDate' + uid + '" class="form-control lahuta-form__input lahuta-image-item__created-date" aria-describedby="imageCreatedDateError">' +
                    '<small class="form-text text-muted lahuta-form__error lahuta-image-error lahuta-image-date-error" data-field="created_date">' + esc(strings.dateError) + '</small>' +
                '</div>'
                : '';

            const $item = $(
                '<div class="card mb-3 p-3 lahuta-image-item" data-uid="' + uid + '">' +
                    '<div class="row g-3">' +
                        '<div class="col-4">' +
                            '<img class="img-thumbnail lahuta-image-item__preview" alt="" style="max-width:100%">' +
                        '</div>' +
                        '<div class="col-8">' +
                            '<div class="form-group lahuta-image-item__field mb-2">' +
                                '<label class="form-label lahuta-form__label" for="lahutaImageTitle' + uid + '">' + esc(strings.imageTitle) + '</label>' +
                                '<input type="text" class="form-control lahuta-form__input lahuta-image-item__title" id="lahutaImageTitle' + uid + '">' +
                                '<small class="form-text text-muted lahuta-form__error lahuta-image-error" data-field="title">' + esc(strings.titleError) + '</small>' +
                            '</div>' +
                            '<div class="form-group lahuta-image-item__field mb-2">' +
                                '<label class="form-label lahuta-form__label" for="' + editorId + '">' + esc(strings.imageDescription) + '</label>' +
                                '<textarea class="form-control lahuta-form__input lahuta-image-item__description" id="' + editorId + '" rows="4"></textarea>' +
                                '<small class="form-text text-muted lahuta-form__error lahuta-image-error" data-field="description">' + esc(strings.descError) + '</small>' +
                            '</div>' +
                            (existing
                                ? '<div class="form-group lahuta-image-item__field lahuta-form__upload-wrapper mb-2">' +
                                    '<input type="file" id="lahutaImageReplace' + uid + '" class="form-control lahuta-image-item__replace" accept="image/jpeg,image/png,image/gif,image/webp" hidden>' +
                                    '<label for="lahutaImageReplace' + uid + '" class="lahuta-form__upload-btn"><i class="bi bi-image" aria-hidden="true"></i>' + esc(strings.replaceThumb) + '</label>' +
                                    '<small class="form-text text-muted lahuta-form__error lahuta-image-error" data-field="thumbnail"></small>' +
                                    '</div>'
                                : '<small class="form-text text-muted lahuta-form__error lahuta-image-error" data-field="thumbnail"></small>') +
                            '<div class="form-check lahuta-form__form-check mb-2">' +
                                '<input type="radio" required class="form-check-input lahuta-form__label lahuta-form__custom-radio lahuta-image-item__main" name="lahutaMainImage" id="lahutaImageMain' + uid + '" ' + (existing && existing.is_main ? 'checked' : '') + '>' +
                                '<label class="form-check-label lahuta-form__label lahuta-form__radio-label" for="lahutaImageMain' + uid + '">' + esc(strings.mainImage) + '</label>' +
                            '</div>' +
                                imageDateField +
                            '<button type="button" class="btn btn-sm btn-outline-danger" data-image-action="remove">' + esc(strings.remove) + '</button>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );

            $item.find('.lahuta-image-item__title').val(options.title || '');
            $item.find('.lahuta-image-item__description').val(options.description || '');
            if (imageDateEnabled) {
                $item.find('.lahuta-image-item__created-date').val(
                    existing && existing.created_date ? existing.created_date : getTodayDate()
                );
            }
            $imagesList.append($item);

            if (options.file) {
                setItemPreview(uid, options.file);
            } else if (existing && existing.thumbnail_url) {
                $item.find('.lahuta-image-item__preview').attr('src', existing.thumbnail_url);
            }

            if (hasEditor()) {
                wp.editor.initialize(editorId, {
                    tinymce: {
                        height: 150,
                        wpautop: true,
                        toolbar1: 'bold,italic,link,bullist,numlist,undo,redo'
                    },
                    quicktags: true,
                    mediaButtons: false
                });
            }
        }

        function setItemPreview(uid, file) {
            const item = imageItems[uid];

            if (item.previewUrl) {
                URL.revokeObjectURL(item.previewUrl);
            }
            item.previewUrl = URL.createObjectURL(file);
            $imagesList.find('.lahuta-image-item[data-uid="' + uid + '"] .lahuta-image-item__preview')
                .attr('src', item.previewUrl);
        }

        function removeImageItem(uid) {
            const item = imageItems[uid];
            const editorId = 'lahutaImageDesc' + uid;

            if (item.id) {
                removedImages.push(item.id);
            }
            if (item.previewUrl) {
                URL.revokeObjectURL(item.previewUrl);
            }
            if (hasEditor()) {
                wp.editor.remove(editorId);
            }

            delete imageItems[uid];
            $imagesList.find('.lahuta-image-item[data-uid="' + uid + '"]').remove();
        }

        function clearImageItems() {
            Object.keys(imageItems).forEach(function(uid) {
                const item = imageItems[uid];
                if (item.previewUrl) {
                    URL.revokeObjectURL(item.previewUrl);
                }
                if (hasEditor()) {
                    wp.editor.remove('lahutaImageDesc' + uid);
                }
                delete imageItems[uid];
            });
            $imagesList.empty();
            removedImages = [];
        }

        function getDescription(uid) {
            return getEditorContent($('#lahutaImageDesc' + uid));
        }

        function getEditorContent($textarea) {
            const editor = window.tinymce?.get($textarea.attr('id'));
            return editor && !editor.isHidden() ? editor.getContent() : $textarea.val();
        }

        function setGalleryDescription(html) {
            $galleryDescription.val(html);
            window.tinymce?.get($galleryDescription.attr('id'))?.setContent(html);
        }

        function getPlainText(html) {
            const template = document.createElement('template');
            template.innerHTML = html;
            template.content.querySelectorAll('script, style').forEach((element) => element.remove());
            return template.content.textContent.trim();
        }

        function getTodayDate() {
            const today = new Date();
            return today.getFullYear() + '-' +
                String(today.getMonth() + 1).padStart(2, '0') + '-' +
                String(today.getDate()).padStart(2, '0');
        }

        function isValidDate(value) {
            if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
                return false;
            }

            const date = new Date(value);
            return !Number.isNaN(date.getTime()) && date.toISOString().slice(0, 10) === value;
        }

        // Same rules the server applies to each image.
        function validateImageItems() {

            let valid = true;
            const mainImageCount = Object.keys(imageItems).filter(function(uid) {
                return imageItems[uid].isMain;
            }).length;

            if (mainImageCount !== 1) {
                $('#lahutaMainImageError')
                    .text(strings.mainImageRequired)
                    .css('display', 'block');
                valid = false;
            }

            $imagesList.find('.lahuta-image-item').each(function() {

                const $item = $(this);
                const uid = $item.data('uid');
                const title = $.trim($item.find('.lahuta-image-item__title').val());
                const description = getPlainText(getDescription(uid));
                if (title.length < limits.titleMin || title.length > limits.titleMax) {
                    showItemError($item, 'title', strings.titleError);
                    valid = false;
                }
                if (!description || [...description].length > limits.descMax) {
                    showItemError($item, 'description', strings.descError);
                    valid = false;
                }
                if (
                    imageDateEnabled
                    && !isValidDate($.trim($item.find('.lahuta-image-item__created-date').val()))
                ) {
                    showItemError($item, 'created_date', strings.dateError);
                    valid = false;
                }
            });

            return valid;
        }

        function showItemError($item, field, text) {
            $item.find('.lahuta-image-error[data-field="' + field + '"]')
                .text(text)
                .css('display', 'block');
        }

        function buildFormData(description) {
            const formData = new FormData();

            formData.append('action', 'lahuta_add_gallery');
            formData.append('nonce', LahutaGallery.nonce);
            formData.append('gallery_id', $galleryId.val());
            formData.append('title', $('#galleryTitle').val());
            formData.append('description', description);
            formData.append('lahuta_gallery_category', $('#galleryCategory').val());
            if (galleryDateEnabled) {
                formData.append('created_date', $galleryCreatedDate.val());
            }

            $imagesList.find('.lahuta-image-item').each(function() {
                const $item = $(this);
                const uid = $item.data('uid');
                const item = imageItems[uid];
                const prefix = 'images[' + uid + ']';

                formData.append(prefix + '[id]', item.id);
                formData.append(prefix + '[title]', $item.find('.lahuta-image-item__title').val());
                formData.append(prefix + '[description]', getDescription(uid));
                if (imageDateEnabled) {
                    formData.append(prefix + '[created_date]', $item.find('.lahuta-image-item__created-date').val() || '');
                }

                if (item.file) {
                    formData.append('image_thumbnail_' + uid, item.file);
                }
                formData.append(prefix + '[is_main]', item.isMain ? '1' : '0');
            });

            removedImages.forEach(function(id) {
                formData.append('removed_images[]', id);
            });

            return formData;
        }

        // Shows the per-field messages returned by the server validation.
        function showServerErrors(errors) {
            if (!errors) {
                return;
            }

            const topLevel = {
                title: '#galleryTitleError',
                excerpt: '#galleryDescriptionError',
                category: '#galleryCategoryError',
                gallery_created_date: '#galleryCreatedDateError',
                main_image: '#lahutaMainImageError'
            };

            $.each(errors, function(key, text) {
                const match = /^images\.(\d+)\.(\w+)$/.exec(key);

                if (match) {
                    const $item = $imagesList.find('.lahuta-image-item[data-uid="' + match[1] + '"]');
                    showItemError($item, match[2], text);
                } else if (topLevel[key]) {
                    $(topLevel[key]).text(text).css('display', 'block');
                }
            });
        }

        function resetForm() {
            $galleryForm[0].reset();
            setGalleryDescription('');
            $galleryForm.data('validator').resetForm();
            if (galleryDateEnabled && $galleryCreatedDate.length) {
                $galleryCreatedDate.val(getTodayDate());
            }
            $galleryId.val('');
            $galleryForm.find('.lahuta-form__error').css('display', 'none');
            clearImageItems();
            $cancelEdit.prop('hidden', true);
            $submit.prop('hidden', true).addClass('d-none');
            $('#lahuta-gallery-form-title').text(LahutaGallery.strings.add);
            updateSubmitLabel();
        }

        function updateSubmitLabel() {
            $submitLabel.text($galleryId.val() ? strings.update : strings.add);
        }

        function setSubmitting(isSubmitting) {
            submitting = isSubmitting;
            $submit.prop('disabled', isSubmitting).attr('aria-busy', isSubmitting ? 'true' : 'false');
            $submitSpinner.toggleClass('d-none', !isSubmitting);
            $submitLabel.text(isSubmitting ? strings.saving : ($galleryId.val() ? strings.update : strings.add));
        }

        function showMessage(text, type) {
            $message
                .removeClass('d-none alert-success alert-danger')
                .addClass('alert-' + type)
                .text(text);
        }

        function hideMessage() {
            $message.addClass('d-none').empty();
        }

        function showStatus(text, type) {
            $status.empty().append(
                $('<div>', { class: 'alert alert-' + type, role: 'alert', text: text })
            );
        }

        function getAjaxErrorMessage(xhr) {
            return xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message
                ? xhr.responseJSON.data.message
                : strings.requestFailed;
        }

        function findGallery(id) {
            return galleries.find(function(gallery) {
                return String(gallery.id) === String(id);
            });
        }

        function fetchGalleries() {
            $.ajax({
                url: LahutaGallery.ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'lahuta_get_galleries',
                    nonce: LahutaGallery.nonce
                },
                success: function(response) {
                    if (response.success) {
                        galleries = response.data;
                        renderGalleryList();
                    } else {
                        showStatus(response.data.message, 'danger');
                    }
                },
                error: function(xhr) {
                    showStatus(getAjaxErrorMessage(xhr), 'danger');
                }
            });
        }

        function fetchGalleryCategories() {
            if (!window.LahutaGalleryCategories) {
                showStatus(strings.requestFailed, 'danger');
                return;
            }

            $.ajax({
                url: LahutaGalleryCategories.ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'lahuta_get_gallery_categories',
                    nonce: LahutaGalleryCategories.nonce
                },
                success: function(response) {
                    if (response.success) {
                        renderGalleryCategories(response.data);
                    } else {
                        showStatus(response.data.message || strings.requestFailed, 'danger');
                    }
                },
                error: function(xhr) {
                    showStatus(getAjaxErrorMessage(xhr), 'danger');
                }
            });
        }

        function renderGalleryCategories(categories) {
            const selectedCategory = $galleryCategory.val();

            $galleryCategory.empty().append(
                $('<option>', { value: '-1', text: strings.uncategorized })
            );

            categories.forEach(function(category) {
                $galleryCategory.append(
                    $('<option>', {
                        value: category.id,
                        text: category.name
                    })
                );
            });

            if ($galleryCategory.find('option[value="' + selectedCategory + '"]').length) {
                $galleryCategory.val(selectedCategory);
            } else {
                $galleryCategory.val('-1');
            }
        }

        function refreshGalleryData() {
            fetchGalleryCategories();
            fetchGalleries();
        }

        function renderGalleryList() {
            const searchTerm = $.trim($search.val()).toLowerCase();
            const matching = galleries.filter(function(gallery) {
                return !searchTerm || gallery.title.toLowerCase().includes(searchTerm);
            });

            $list.empty();
            $pagination.empty();
            $pageStatus.empty();

            if (!matching.length) {
                $list.append(
                    $('<tr class="lahuta-table__body--row">').append(
                        $('<td class="lahuta-table__body--cell">', {
                            colspan: 5,
                            text: galleries.length ? strings.noMatching : strings.noGalleries
                        })
                    )
                );
                return;
            }

            const totalPages = Math.ceil(matching.length / galleriesPerPage);
            currentPage = Math.min(currentPage, totalPages);

            matching
                .slice((currentPage - 1) * galleriesPerPage, currentPage * galleriesPerPage)
                .forEach(renderGalleryRow);

            renderPagination(totalPages);
            $pageStatus.text(strings.page + ' ' + currentPage + ' ' + strings.of + ' ' + totalPages);
        }

        function renderGalleryRow(gallery) {
            const $row = $('<tr class="lahuta-table__body--row">');
            const $thumb = $('<td>');

            if (gallery.thumbnail_url) {
                $thumb.append($('<img>', {
                    src: gallery.thumbnail_url,
                    alt: '',
                    class: 'img-thumbnail',
                    width: 50
                }));
            }

            $row.append(
                $thumb,
                $('<td class="lahuta-table__body--cell">').text(gallery.title),
                $('<td>').text(gallery.category_name || strings.uncategorized),
                $('<td>').text(gallery.images.length),
                $('<td class="text-end text-nowrap">').append(
                    $('<button>', {
                        type: 'button',
                        class: 'btn btn-sm btn-outline-primary me-2 lahuta-table__update_btn',
                        text: strings.edit,
                        'data-gallery-action': 'edit',
                        'data-gallery-id': gallery.id
                    }),
                    gallery.can_delete ? $('<button>', {
                        type: 'button',
                        class: 'btn btn-sm btn-outline-danger lahuta-table__delete_btn',
                        text: strings.delete,
                        'data-gallery-action': 'delete',
                        'data-gallery-id': gallery.id
                    }) : null
                )
            );

            $list.append($row);
        }

        function renderPagination(totalPages) {
            if (totalPages < 2) {
                return;
            }

            appendPageButton(strings.previous, currentPage - 1, currentPage === 1, false);
            for (let page = 1; page <= totalPages; page++) {
                appendPageButton(page, page, false, page === currentPage);
            }
            appendPageButton(strings.next, currentPage + 1, currentPage === totalPages, false);
        }

        function appendPageButton(label, page, disabled, active) {
            $pagination.append(
                $('<li>', {
                    class: 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '')
                }).append(
                    $('<button>', {
                        type: 'button',
                        class: 'page-link',
                        text: label,
                        'data-page': page,
                        disabled: disabled
                    })
                )
            );
        }

        refreshGalleryData();

    }); // end of document ready
} else {
    alert('Jquery not loaded or not available');
}
