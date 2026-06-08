<main class="printer-page min-h-screen py-8">
    <div class="app-content max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Printer Management</div>
        <div class="page-heading">
            <div>
                <h1>Import Printers</h1>
                <p>Upload a CSV file to add or update printer records.</p>
            </div>
            <a href="<?php echo APP_URL; ?>/printers" class="clean-button">
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </a>
        </div>

        <div class="printer-panel">
            <div class="printer-panel-header">
                <div class="panel-title">
                    <span class="panel-icon"><i class="fas fa-file-import"></i></span>
                    <div>
                        <h2>CSV Import</h2>
                        <p>Use columns: code, name, type, branch_code, branch_name, location, ip, status.</p>
                    </div>
                </div>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="form-errors">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo Security::escapeHTML($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo APP_URL; ?>/printer/import" enctype="multipart/form-data" class="printer-form">
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">

                <label class="full-span">
                    <span>CSV File</span>
                    <input type="file" name="printer_csv" accept=".csv,text/csv" required>
                </label>

                <div class="csv-example full-span">
                    <strong>Example</strong>
                    <code>code,name,type,branch_code,branch_name,location,ip,status</code>
                    <code>001-OLP,New Counter Printer,Branch,BKK,Bangkok Branch,Front Counter,192.168.20.70,Online</code>
                </div>

                <div class="form-actions full-span">
                    <button type="submit" class="clean-button">
                        <i class="fas fa-file-import"></i>
                        <span>Import</span>
                    </button>
                    <a href="<?php echo APP_URL; ?>/printers" class="secondary-button">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>
