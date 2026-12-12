
<div class="lahuta-gallery">
    <div class="lahuta-gallery__menu">
        <div
        class="nav nav-pills flex-column"
        id="settings-tabs"
        role="tablist"
        aria-orientation="vertical"
        >
          

            <button
                class="nav-link active"
                id="add-gallery-tab"
                data-bs-toggle="pill"
                data-bs-target="#events-management"
                type="button"
                role="tab"
                aria-controls="events-management"
                aria-selected="true"
            >
            <?php echo __('Manage Events', 'lahuta-plugin'); ?>
            </button>

            <button
                class="nav-link"
                id="events-settings-tab"
                data-bs-toggle="pill"
                data-bs-target="#events-settings"
                type="button"
                role="tab"
                aria-controls="events-settings"
                aria-selected="false"
            >
            <?php echo __('Events Settings', 'lahuta-plugin'); ?>
            </button>
        </div>
    </div>

    <div class="lahuta-gallery__content tab-content">
        <div
            class="tab-pane fade show active lahuta-gallery__pane"
            id="events-management"
            role="tabpanel"
            aria-labelledby="add-gallery-tab"
            tabindex="0"
            >
             <h4 class="lahuta-h4"><?php echo __('Events Management', 'lahuta-plugin'); ?></h4>
            <!-- Include the add gallery template --> 
             <?php //include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-gallery-add-new.php'; ?>
            <!-- Gallery structure ENDS here -->
        </div>

        <div
            class="tab-pane fade lahuta-gallery__pane"
            id="events-settings"
            role="tabpanel"
            aria-labelledby="events-settings-tab"
            tabindex="0"
            >
            <h4 class="lahuta-h4"><?php echo __('Manage your events settings.', 'lahuta-plugin'); ?></h4>

            <!-- Include the events settings template --> 
            <?php //include LAHUTA_PLUGIN_DIR . 'includes/templates/lahuta-events-settings.php'; ?>
            <!-- Events structure ENDS here -->
        </div>
    </div>
</div>