<main class="min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Website Preview</div>
        <div class="page-heading">
            <div>
                <h1><?php echo Security::escapeHTML($printer['name']); ?></h1>
                <p>
                    <?php echo Security::escapeHTML($printer['code']); ?> -
                    <?php echo Security::escapeHTML($printer['monitor_url']); ?>
                </p>
            </div>
            <div class="page-actions">
                <a href="<?php echo APP_URL; ?>/printers" class="secondary-button">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back</span>
                </a>
                <a href="<?php echo Security::escapeHTML($printer['monitor_url']); ?>" target="_blank" rel="noopener" class="clean-button">
                    <i class="fas fa-up-right-from-square"></i>
                    <span>Open Website</span>
                </a>
            </div>
        </div>

        <section class="preview-shell">
            <div class="preview-toolbar">
                <span class="status-pill bg-blue-100 text-blue-700">
                    <i class="fas fa-eye"></i>
                    Preview inside app
                </span>
                <span>If this frame is blank, the website blocks iframe embedding. Use Open Website for full preview.</span>
            </div>
            <iframe
                src="<?php echo Security::escapeHTML($printer['monitor_url']); ?>"
                title="Website preview for <?php echo Security::escapeHTML($printer['name']); ?>"
                referrerpolicy="no-referrer"
            ></iframe>
        </section>
    </div>
</main>
