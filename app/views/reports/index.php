<main class="min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Reports</div>
        <div class="page-heading">
            <div>
                <h1>Print Usage Analytics</h1>
                <p>Filter print history by date, printer, and status. Export CSV or Excel.</p>
            </div>
            <div class="page-actions">
                <?php $reportState = array_filter($filters, function ($value) { return $value !== ''; }); ?>
                <a class="secondary-button" href="<?php echo APP_URL; ?>/reports/export?<?php echo Security::encryptedPayloadQuery('state', $reportState); ?>&<?php echo Security::encryptedQuery('format', 'csv'); ?>">CSV</a>
                <a class="secondary-button" href="<?php echo APP_URL; ?>/reports/export?<?php echo Security::encryptedPayloadQuery('state', $reportState); ?>&<?php echo Security::encryptedQuery('format', 'excel'); ?>">Excel</a>
                <a class="secondary-button" href="<?php echo APP_URL; ?>/reports/export?<?php echo Security::encryptedPayloadQuery('state', $reportState); ?>&<?php echo Security::encryptedQuery('format', 'pdf'); ?>">PDF</a>
            </div>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card"><span class="stat-label">Total Jobs</span><strong><?php echo (int) $summary['total_jobs']; ?></strong></div>
            <div class="stat-card"><span class="stat-label">Total Pages</span><strong><?php echo (int) $summary['total_pages']; ?></strong></div>
            <div class="stat-card"><span class="stat-label">Today</span><strong><?php echo (int) $summary['daily_jobs']; ?></strong></div>
            <div class="stat-card"><span class="stat-label">This Month</span><strong><?php echo (int) $summary['monthly_jobs']; ?></strong></div>
        </div>

        <div class="printer-panel mt-8">
            <form method="POST" action="<?php echo APP_URL; ?>/reports/filter" class="report-filter-bar">
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                <input type="date" name="date_from" aria-label="Date from" value="<?php echo Security::escapeHTML($filters['date_from']); ?>">
                <input type="date" name="date_to" aria-label="Date to" value="<?php echo Security::escapeHTML($filters['date_to']); ?>">
                <select name="printer_id" aria-label="Printer">
                    <option value="">All printers</option>
                    <?php foreach ($printers as $printer): ?>
                        <option value="<?php echo Security::escapeHTML(Security::encryptUrlValue((string) $printer['id'])); ?>" <?php echo (string) $filters['printer_id'] === (string) $printer['id'] ? 'selected' : ''; ?>>
                            <?php echo Security::escapeHTML($printer['code'] . ' - ' . $printer['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="status" aria-label="Status">
                    <option value="">All status</option>
                    <?php foreach (['Pending', 'Paused', 'Processing', 'Completed', 'Failed', 'Canceled', 'Reprinted'] as $status): ?>
                        <option value="<?php echo Security::escapeHTML(Security::encryptUrlValue($status)); ?>" <?php echo $filters['status'] === $status ? 'selected' : ''; ?>><?php echo $status; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="clean-button">Filter</button>
            </form>

            <div class="printer-table-wrap mt-6">
                <table class="printer-table">
                    <thead><tr><th>Date/Time</th><th>Username</th><th>Printer</th><th>Document</th><th>Pages</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if (empty($jobs)): ?>
                            <tr><td colspan="6" class="empty-state">No print history found for this filter.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($jobs as $job): ?>
                            <tr>
                                <td><?php echo Security::escapeHTML($job['created_at']); ?></td>
                                <td><?php echo Security::escapeHTML($job['user_name'] ?: $job['user_email']); ?></td>
                                <td><?php echo Security::escapeHTML($job['printer_name'] ?: $job['printer_code']); ?></td>
                                <td><?php echo Security::escapeHTML($job['document_name']); ?></td>
                                <td><?php echo (int) $job['pages_count']; ?></td>
                                <td><?php echo Security::escapeHTML($job['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
