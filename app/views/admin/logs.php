<main class="logs-page min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php
            $pageQuery = [];
            if (!empty($searchTerm)) {
                $pageQuery['q'] = $searchTerm;
            }
            $pageUrl = function ($page) use ($pageQuery) {
                $query = array_merge($pageQuery, ['page' => $page]);
                return APP_URL . '/admin/logs?' . Security::encryptedPayloadQuery('state', $query);
            };
            $pageStart = max(1, (int) $currentPage - 2);
            $pageEnd = min((int) $totalPages, (int) $currentPage + 2);
        ?>
        <div class="page-kicker">Super Admin</div>
        <div class="page-heading">
            <div>
                <h1>Activity Logs</h1>
                <p>
                    <?php echo (int) $totalLogs; ?> log<?php echo (int) $totalLogs === 1 ? '' : 's'; ?> found<?php echo !empty($searchTerm) ? ' for "' . Security::escapeHTML($searchTerm) . '"' : ''; ?>.
                </p>
            </div>
            <div class="page-actions">
                <a href="<?php echo APP_URL; ?>/admin/users" class="secondary-button">
                    <i class="fas fa-users-gear"></i>
                    <span>Manage Users</span>
                </a>
            </div>
        </div>

        <div class="printer-panel">
            <div class="printer-panel-header">
                <div class="panel-title">
                    <span class="panel-icon"><i class="fas fa-clock-rotate-left"></i></span>
                    <div>
                        <h2>Audit Trail</h2>
                        <p>Search user, action, detail, IP, or date.</p>
                    </div>
                </div>

                <form method="POST" action="<?php echo APP_URL; ?>/admin/logs/filter" class="printer-search">
                    <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                    <label for="log-search" class="sr-only">Search activity logs</label>
                    <i class="fas fa-search"></i>
                    <input
                        id="log-search"
                        type="search"
                        name="q"
                        value="<?php echo Security::escapeHTML($searchTerm ?? ''); ?>"
                        placeholder="Search logs..."
                    >
                    <button type="submit">Search</button>
                    <?php if (!empty($searchTerm)): ?>
                        <a href="<?php echo APP_URL; ?>/admin/logs" class="search-clear">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="printer-table-wrap">
                <table class="printer-table admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Date/Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Details</th>
                            <!--<th>IP</th> !-->
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="fas fa-search"></i>
                                    <strong>No activity logs found</strong>
                                    <span>Try another search word.</span>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($logs as $index => $log): ?>
                            <?php $rowNumber = ((int) ($currentPage ?? 1) - 1) * (int) ($perPage ?? count($logs)) + $index + 1; ?>
                            <tr>
                                <td class="printer-no"><?php echo $rowNumber; ?></td>
                                <td><?php echo Security::escapeHTML($log['created_at']); ?></td>
                                <td>
                                    <div class="branch-cell">
                                        <span><?php echo Security::escapeHTML($log['user_name'] ?? 'System'); ?></span>
                                        <small><?php echo Security::escapeHTML($log['user_email'] ?? ''); ?></small>
                                    </div>
                                </td>
                                <td><span class="role-pill"><?php echo Security::escapeHTML($log['action']); ?></span></td>
                                <td><?php echo Security::escapeHTML($log['details'] ?? ''); ?></td>
                               <!-- <td><?php echo Security::escapeHTML($log['ip_address'] ?? ''); ?></td> -->
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination-bar">
                <div class="pagination-meta">
                    Page <?php echo (int) $currentPage; ?> of <?php echo (int) $totalPages; ?>
                </div>
                <div class="pagination-actions">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?php echo $pageUrl($currentPage - 1); ?>" class="page-link">Previous</a>
                    <?php else: ?>
                        <span class="page-link is-disabled">Previous</span>
                    <?php endif; ?>

                    <?php if ($pageStart > 1): ?>
                        <a href="<?php echo $pageUrl(1); ?>" class="page-link">1</a>
                        <?php if ($pageStart > 2): ?>
                            <span class="page-link is-disabled">...</span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for ($page = $pageStart; $page <= $pageEnd; $page++): ?>
                        <a href="<?php echo $pageUrl($page); ?>" class="page-link <?php echo $page === $currentPage ? 'is-current' : ''; ?>">
                            <?php echo $page; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($pageEnd < $totalPages): ?>
                        <?php if ($pageEnd < $totalPages - 1): ?>
                            <span class="page-link is-disabled">...</span>
                        <?php endif; ?>
                        <a href="<?php echo $pageUrl($totalPages); ?>" class="page-link"><?php echo (int) $totalPages; ?></a>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?php echo $pageUrl($currentPage + 1); ?>" class="page-link">Next</a>
                    <?php else: ?>
                        <span class="page-link is-disabled">Next</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
