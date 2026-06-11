<main class="min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="page-kicker">Security</div>

        <div class="page-heading">
            <div>
                <h1>Allowed IP Manager</h1>
                <p>Manage which IP addresses can access this website.</p>
                <p>Your current IP: <strong><?php echo Security::escapeHTML($currentIp); ?></strong></p>
            </div>
        </div>

        <div class="printer-panel">
            <form method="POST" action="<?php echo APP_URL; ?>/allowed-ip/store" class="queue-filter-bar">
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">

                <input type="text" name="ip_address" placeholder="Example: 192.168.1.10" required>
                <input type="text" name="description" placeholder="Description">

                <button type="submit" class="clean-button">Add IP</button>
            </form>

            <div class="printer-table-wrap">
                <table class="printer-table">
                    <thead>
                        <tr>
                            <th>IP Address</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($ips)): ?>
                            <tr>
                                <td colspan="5" class="empty-state">No allowed IP added yet.</td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($ips as $ip): ?>
                            <tr>
                                <td><?php echo Security::escapeHTML($ip['ip_address']); ?></td>
                                <td><?php echo Security::escapeHTML($ip['description'] ?? ''); ?></td>
                                <td>
                                    <?php echo (int) $ip['is_active'] === 1 ? 'Active' : 'Disabled'; ?>
                                </td>
                                <td><?php echo Security::escapeHTML($ip['created_at']); ?></td>
                                <td>
                                    <div class="table-actions">
                                        <form method="POST" action="<?php echo APP_URL; ?>/allowed-ip/toggle/<?php echo Security::routeToken((string) $ip['id']); ?>">
                                            <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                                            <button type="submit" class="secondary-button">
                                                <?php echo (int) $ip['is_active'] === 1 ? 'Disable' : 'Enable'; ?>
                                            </button>
                                        </form>

                                        <form method="POST" action="<?php echo APP_URL; ?>/allowed-ip/delete/<?php echo Security::routeToken((string) $ip['id']); ?>" onsubmit="return confirm('Delete this IP?');">
                                            <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                                            <button type="submit" class="secondary-button">Delete</button>
                                        </form>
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