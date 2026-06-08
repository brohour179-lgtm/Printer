<main class="monitor-page min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Live Printer View</div>
        <div class="page-heading">
            <div>
                <h1>Printer Server Monitor</h1>
                <p>Network status, paper levels, web portal health, and recent alerts.</p>
            </div>
            <button type="button" class="clean-button" data-ping-all>
                <i class="fas fa-rotate"></i>
                <span>Refresh Status</span>
            </button>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card"><span class="stat-label">Total</span><strong><?php echo (int) $counts['total']; ?></strong></div>
            <div class="stat-card"><span class="stat-label">Online</span><strong><?php echo (int) $counts['online']; ?></strong></div>
            <div class="stat-card"><span class="stat-label">Offline</span><strong><?php echo (int) $counts['offline']; ?></strong></div>
            <div class="stat-card"><span class="stat-label">Low Paper</span><strong><?php echo (int) $counts['lowPaper']; ?></strong></div>
         <!--   <div class="stat-card"><span class="stat-label">Low Toner</span><strong><?php echo (int) $counts['lowToner']; ?></strong></div>
            <div class="stat-card"><span class="stat-label">Web Down</span><strong><?php echo (int) $counts['webDown']; ?></strong></div>!-->
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mt-8">
            <?php foreach ($printers as $printer): ?>
                <?php
                    $status = $printer['status'] ?? 'Unknown';
                    $tone = in_array($status, ['Offline', 'Error', 'Out of paper', 'Paper jam'], true) ? 'red' : (in_array($status, ['Maintenance', 'Low toner'], true) ? 'yellow' : 'green');
                    $paper = isset($printer['current_paper_count']) && $printer['current_paper_count'] !== null ? (int) $printer['current_paper_count'] : null;
                    $paperPercent = $paper === null ? 0 : max(0, min(100, (int) round(($paper / 500) * 100)));
                ?>
                <?php $printerToken = Security::routeToken((string) $printer['id']); ?>
                <section class="monitor-card" data-monitor-card="<?php echo $printerToken; ?>">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500"><?php echo Security::escapeHTML($printer['code']); ?></p>
                            <h2 class="text-lg font-bold text-gray-900"><?php echo Security::escapeHTML($printer['name']); ?></h2>
                            <p class="text-sm text-gray-500"><?php echo Security::escapeHTML(($printer['branch_name'] ?? '') . ' - ' . ($printer['location'] ?? '')); ?></p>
                            <?php if (!empty($printer['monitor_url'])): ?>
                                <a class="monitor-url" href="<?php echo Security::escapeHTML($printer['monitor_url']); ?>" target="_blank" rel="noopener">
                                    <?php echo Security::escapeHTML($printer['monitor_url']); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                        <span class="status-pill <?php echo $tone === 'red' ? 'bg-red-100 text-red-700' : ($tone === 'yellow' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700'); ?>" data-monitor-status>
                            <?php echo Security::escapeHTML($status); ?>
                        </span>
                    </div>

                    <dl class="grid grid-cols-2 gap-4 mt-5 text-sm">
                        <div><dt class="text-gray-500">IP Address</dt><dd class="font-semibold"><?php echo Security::escapeHTML($printer['ip']); ?></dd></div>
                        <div><dt class="text-gray-500">Model</dt><dd class="font-semibold"><?php echo Security::escapeHTML($printer['model'] ?? '-'); ?></dd></div>
                         <!--  <div><dt class="text-gray-500">Toner</dt><dd class="font-semibold"><?php echo Security::escapeHTML(($printer['toner_level'] ?? '') !== '' ? $printer['toner_level'] . '%' : '-'); ?></dd></div>
                        <div><dt class="text-gray-500">Web Portal</dt><dd class="font-semibold" data-monitor-web><?php echo !empty($printer['is_web_portal_ok']) ? 'Reachable' : 'Down/Unknown'; ?></dd></div>!-->
                    </dl>

                    <div class="mt-5">
                       <!-- <div class="flex justify-between text-sm text-gray-600">
                            <span>Paper Remaining</span>
                            <strong><?php echo $paper === null ? '-' : $paper; ?></strong>
                        </div>!-->
                        <div class="h-2 rounded-full bg-gray-100 mt-2 overflow-hidden">
                            <div class="h-full bg-indigo-500" style="width: <?php echo $paperPercent; ?>%"></div>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3">
                        <span class="text-xs text-gray-500" data-monitor-time>
                            Last check: <?php echo Security::escapeHTML($printer['last_ping_at'] ?? 'Never'); ?>
                        </span>
                        <button type="button" class="secondary-button" data-ping-printer="<?php echo $printerToken; ?>">
                            <i class="fas fa-satellite-dish"></i>
                            <span>Check</span>
                        </button>
                    </div>
                    <p class="monitor-error" data-monitor-error></p>
                </section>
            <?php endforeach; ?>
        </div>

        <div class="printer-panel mt-8">
            <div class="printer-panel-header">
                <div class="panel-title">
                    <span class="panel-icon"><i class="fas fa-bell"></i></span>
                    <div>
                        <h2>Recent Monitoring Logs</h2>
                        <p>Latest printer availability and web portal events.</p>
                    </div>
                </div>
            </div>
            <div class="printer-table-wrap">
                <table class="printer-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Printer</th>
                            <th>Status</th>
                            <th>Ping</th>
                           <!-- <th>Web Portal</th>
                            <th>Error</th>!-->
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr><td colspan="6" class="empty-state">No monitoring logs yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?php echo Security::escapeHTML($log['created_at']); ?></td>
                                <td><?php echo Security::escapeHTML(($log['code'] ?? '') . ' ' . ($log['name'] ?? '')); ?></td>
                                <td><?php echo Security::escapeHTML($log['status']); ?></td>
                                <td><?php echo Security::escapeHTML($log['ping_ms'] !== null ? $log['ping_ms'] . ' ms' : '-'); ?></td>
                               <!-- <td><?php echo Security::escapeHTML($log['web_portal_status']); ?></td>
                                <td><?php echo Security::escapeHTML($log['error_message']); ?></td>!-->
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
