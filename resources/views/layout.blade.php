<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .module-card, .content-card {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background: #f8f9fa;
        }
        .module-header, .content-header {
            background: #e9ecef;
            padding: 0.75rem;
            margin: -1rem -1rem 1rem -1rem;
            border-radius: 0.375rem 0.375rem 0 0;
        }
        .nested-content {
            margin-left: 2rem;
            border-left: 3px solid #007bff;
            padding-left: 1rem;
        }
        .drag-handle {
            cursor: move;
            color: #6c757d;
        }
        .sortable-ghost {
            opacity: 0.4;
            background: #cce5ff;
        }
    </style>
</head>
<body>

        @yield('content')

     <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>

 <script>

$(document).ready(function() {
    let moduleCounter = 0;
    let contentCounters = {};

    // Initialize Sortable for modules
    const modulesContainer = document.getElementById('modulesContainer');
    new Sortable(modulesContainer, {
        handle: '.drag-handle',
        ghostClass: 'sortable-ghost',
        animation: 150,
        onEnd: function() {
            updateModuleOrders();
        }
    });

    // Add Module
    $('#addModule').click(function() {
        addModule();
    });

    // Add Content to Module
    $(document).on('click', '.add-content', function() {
        const moduleIndex = $(this).closest('.module-card').data('module-index');
        addContent(moduleIndex);
    });

    // Remove Module
    $(document).on('click', '.remove-module', function() {
        if ($('.module-card').length > 1) {
            $(this).closest('.module-card').remove();
            updateModuleOrders();
        } else {
            alert('At least one module is required.');
        }
    });

    // Remove Content
    $(document).on('click', '.remove-content', function() {
        const $module = $(this).closest('.module-card');
        const moduleIndex = $module.data('module-index');
        const $contentContainer = $(this).closest('.content-card').parent();

        if ($contentContainer.find('.content-card').length > 1) {
            $(this).closest('.content-card').remove();
            updateContentOrders(moduleIndex);
        } else {
            alert('At least one content item is required per module.');
        }
    });

    // Handle content type change
    $(document).on('change', '.content-type', function() {
        const $contentCard = $(this).closest('.content-card');
        const type = $(this).val();
        updateContentFields($contentCard, type);
    });

    // Form Submission
    $('#courseForm').on('submit', function(e) {
        e.preventDefault();
        submitForm();
    });

    function addModule() {
        moduleCounter++;
        const moduleIndex = moduleCounter;

        const moduleHTML = `
            <div class="module-card" data-module-index="${moduleIndex}">
                <div class="module-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-grip-vertical drag-handle me-2"></i>
                        <strong>Module ${moduleIndex}</strong>
                    </div>
                    <button type="button" class="btn btn-sm btn-danger remove-module">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="mb-3">
                    <label class="form-label">Module Title *</label>
                    <input type="text" class="form-control module-title" name="modules[${moduleIndex}][title]" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="contents-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Content Items</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary add-content">
                            <i class="fas fa-plus"></i> Add Content
                        </button>
                    </div>
                    <div class="nested-content" id="contents_${moduleIndex}">
                        <!-- Content items will be added here -->
                    </div>
                </div>
            </div>
        `;

        $('#modulesContainer').append(moduleHTML);
        contentCounters[moduleIndex] = 0;
        addContent(moduleIndex);

        // Initialize Sortable for contents
        new Sortable(document.getElementById(`contents_${moduleIndex}`), {
            handle: '.drag-handle',
            ghostClass: 'sortable-ghost',
            animation: 150,
            onEnd: function() {
                updateContentOrders(moduleIndex);
            }
        });
    }

    function addContent(moduleIndex) {
        contentCounters[moduleIndex]++;
        const contentIndex = contentCounters[moduleIndex];
        const $contentsContainer = $(`#contents_${moduleIndex}`);

        const contentHTML = `
            <div class="content-card mb-3">
                <div class="content-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-grip-vertical drag-handle me-2"></i>
                        <strong>Content Item</strong>
                    </div>
                    <button type="button" class="btn btn-sm btn-danger remove-content">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Content Type *</label>
                            <select class="form-control content-type" name="modules[${moduleIndex}][contents][${contentIndex}][type]" required>
                                <option value="text">Text</option>
                                <option value="image">Image</option>
                                <option value="video">Video</option>
                                <option value="link">Link</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3 content-file-field">
                            <label class="form-label">File</label>
                            <input type="file" class="form-control content-file" name="modules[${moduleIndex}][contents][${contentIndex}][file]" accept="">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Content *</label>
                            <textarea class="form-control content-text" name="modules[${moduleIndex}][contents][${contentIndex}][content]" rows="3" required placeholder="Enter content text, image description, video description, or URL"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        $contentsContainer.append(contentHTML);
        updateContentOrders(moduleIndex);
    }

    function updateContentFields($contentCard, type) {
        const $fileField = $contentCard.find('.content-file-field');
        const $fileInput = $contentCard.find('.content-file');
        const $contentText = $contentCard.find('.content-text');

        switch (type) {
            case 'text':
                $fileField.hide();
                $fileInput.removeAttr('required');
                $contentText.attr('placeholder', 'Enter text content');
                $fileInput.attr('accept', '');
                break;
            case 'image':
                $fileField.show();
                $fileInput.attr('required', 'required');
                $contentText.attr('placeholder', 'Enter image description');
                $fileInput.attr('accept', 'image/*');
                break;
            case 'video':
                $fileField.show();
                $fileInput.attr('required', 'required');
                $contentText.attr('placeholder', 'Enter video description');
                $fileInput.attr('accept', 'video/*');
                break;
            case 'link':
                $fileField.hide();
                $fileInput.removeAttr('required');
                $contentText.attr('placeholder', 'Enter URL');
                $fileInput.attr('accept', '');
                break;
        }
    }

    function updateModuleOrders() {
        $('.module-card').each(function(index) {
            const moduleIndex = index + 1;
            $(this).data('module-index', moduleIndex);
            $(this).find('.module-header strong').text(`Module ${moduleIndex}`);

            // Update all input names for this module
            $(this).find('[name*="modules["]').each(function() {
                const oldName = $(this).attr('name');
                const newName = oldName.replace(/modules\[\d+\]/, `modules[${moduleIndex}]`);
                $(this).attr('name', newName);
            });
        });
    }

    function updateContentOrders(moduleIndex) {
        $(`#contents_${moduleIndex} .content-card`).each(function(index) {
            const contentIndex = index + 1;
            $(this).find('.content-header strong').text(`Content Item ${contentIndex}`);

            // Update all input names for this content
            $(this).find('[name*="contents["]').each(function() {
                const oldName = $(this).attr('name');
                const newName = oldName.replace(/contents\[\d+\]/, `contents[${contentIndex}]`);
                $(this).attr('name', newName);
            });
        });
    }

  function submitForm() {
    const formData = new FormData();
    const submitBtn = $('#submitBtn');

    // Reset validation
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');

    // Add basic course data
    formData.append('_token', $('input[name="_token"]').val());
    formData.append('title', $('#title').val());
    formData.append('description', $('#description').val());
    formData.append('category', $('#category').val());

    // Add feature video file
    const featureVideo = $('#feature_video')[0].files[0];
    if (featureVideo) {
        formData.append('feature_video', featureVideo);
    }

    // Add modules data
    $('.module-card').each(function(moduleIndex) {
        const moduleDataIndex = moduleIndex + 1;
        const moduleTitle = $(this).find('.module-title').val();

        formData.append(`modules[${moduleDataIndex}][title]`, moduleTitle);
        formData.append(`modules[${moduleDataIndex}][order]`, moduleDataIndex);

        // Add contents for this module
        $(this).find('.content-card').each(function(contentIndex) {
            const contentDataIndex = contentIndex + 1;
            const contentType = $(this).find('.content-type').val();
            const contentText = $(this).find('.content-text').val();
            const contentFile = $(this).find('.content-file')[0].files[0];

            formData.append(`modules[${moduleDataIndex}][contents][${contentDataIndex}][type]`, contentType);
            formData.append(`modules[${moduleDataIndex}][contents][${contentDataIndex}][content]`, contentText);
            formData.append(`modules[${moduleDataIndex}][contents][${contentDataIndex}][order]`, contentDataIndex);

            if (contentFile) {
                formData.append(`modules[${moduleDataIndex}][contents][${contentDataIndex}][file]`, contentFile);
            }
        });
    });

    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating Course...');

    $.ajax({
        url: '{{ route("courses.store") }}',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                alert('Course created successfully!');
                window.location.href = '/courses/' + response.course_id;
            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                for (const field in errors) {
                    const input = $(`[name="${field}"]`);
                    input.addClass('is-invalid');
                    input.siblings('.invalid-feedback').text(errors[field][0]);
                }
                // Scroll to first error
                const firstError = $('.is-invalid').first();
                if (firstError.length) {
                    $('html, body').animate({
                        scrollTop: firstError.offset().top - 100
                    }, 500);
                }
            } else {
                alert('An unexpected error occurred. Please try again.');
                console.error(xhr);
            }
        },
        complete: function() {
            submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Create Course');
        }
    });
}

    // Add first module on page load
    addModule();
});

</script>

</body>
</html>

