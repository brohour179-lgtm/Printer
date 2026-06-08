<main class="min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Print Queue</div>
        <div class="page-heading">
            <div>
                <h1>Queue Management</h1>
                <p>Pause, resume, cancel, reprint, and filter all tracked print job history.</p>
            </div>
        </div>

        <div class="printer-panel">
            <form method="POST" action="<?php echo APP_URL; ?>/queue/filter" class="queue-filter-bar">
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                <input type="date" name="date_from" aria-label="Date from" value="<?php echo Security::escapeHTML($filters['date_from'] ?? ''); ?>">
                <input type="date" name="date_to" aria-label="Date to" value="<?php echo Security::escapeHTML($filters['date_to'] ?? ''); ?>">
                <select name="printer_id" aria-label="Printer">
                    <option value="">All printers</option>
                    <?php foreach ($printers as $printer): ?>
                        <option value="<?php echo Security::escapeHTML(Security::encryptUrlValue((string) $printer['id'])); ?>" <?php echo (string) ($filters['printer_id'] ?? '') === (string) $printer['id'] ? 'selected' : ''; ?>>
                            <?php echo Security::escapeHTML($printer['code'] . ' - ' . $printer['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="status" aria-label="Status">
                    <option value="">All job status</option>
                    <?php foreach (['Pending', 'Paused', 'Processing', 'Completed', 'Failed', 'Canceled', 'Reprinted'] as $status): ?>
                        <option value="<?php echo Security::escapeHTML(Security::encryptUrlValue($status)); ?>" <?php echo ($filters['status'] ?? '') === $status ? 'selected' : ''; ?>>
                            <?php echo $status; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="clean-button">Filter</button>
                <a href="<?php echo APP_URL; ?>/queue" class="search-clear">Clear</a>
            </form>

            <div class="printer-table-wrap">
                <table class="printer-table">
                    <thead><tr><th>Document</th><th>User</th><th>Printer</th><th>Pages</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php if (empty($jobs)): ?>
                            <tr><td colspan="7" class="empty-state">No print jobs are currently tracked.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($jobs as $job): ?>
                            <tr>
                                <td><?php echo Security::escapeHTML($job['document_name'] ?: 'Untitled'); ?></td>
                                <td><?php echo Security::escapeHTML($job['user_name'] ?: $job['user_email']); ?></td>
                                <td><?php echo Security::escapeHTML($job['printer_name'] ?: $job['printer_code']); ?></td>
                                <td><?php echo (int) $job['pages_count']; ?></td>
                                <td><?php echo Security::escapeHTML($job['status']); ?></td>
                                <td><?php echo Security::escapeHTML($job['created_at']); ?></td>
                                <td>
                                    <div class="table-actions">
                                        <?php foreach (['pause' => 'Pause', 'resume' => 'Resume', 'cancel' => 'Cancel', 'reprint' => 'Reprint'] as $action => $label): ?>
                                            <form method="POST" action="<?php echo APP_URL; ?>/queue/job/<?php echo Security::routeToken((string) $job['id']); ?>">
                                                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                                                <input type="hidden" name="queue_action" value="<?php echo $action; ?>">
                                                <button type="submit" class="secondary-button"><?php echo $label; ?></button>
                                            </form>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
