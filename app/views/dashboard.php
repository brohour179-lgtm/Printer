<main class="min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Dashboard</div>
        <div class="page-heading">
            <div>
                <h1>Welcome back, <?php echo Security::escapeHTML($user['name']); ?></h1>
                <p>Printer overview for <?php echo Security::escapeHTML(BRANCH_NAME); ?>.</p>
            </div>
            <div class="page-actions">
                <a href="<?php echo APP_URL; ?>/printers" class="clean-button">
                    <i class="fas fa-list"></i>
                    <span>View Printers</span>
                </a>
                <a href="<?php echo APP_URL; ?>/monitor" class="secondary-button">
                    <i class="fas fa-satellite-dish"></i>
                    <span>Live Monitor</span>
                </a>
                
            </div>
        </div>

        <div class="dashboard-stats">
            <a href="<?php echo APP_URL; ?>/printers" class="stat-card">
                <span class="stat-icon"><i class="fas fa-print"></i></span>
                <span class="stat-label">Total Printers</span>
                <strong><?php echo count($printers); ?></strong>
            </a>
            <a href="<?php echo APP_URL; ?>/printer/ho" class="stat-card">
                <span class="stat-icon"><i class="fas fa-building-columns"></i></span>
                <span class="stat-label">HO Printers</span>
                <strong><?php echo count(array_filter($printers, function ($printer) { return $printer['type'] === 'HO'; })); ?></strong>
            </a>
            <a href="<?php echo APP_URL; ?>/printer/branch" class="stat-card">
                <span class="stat-icon"><i class="fas fa-building"></i></span>
                <span class="stat-label">Branch Printers</span>
                <strong><?php echo count(array_filter($printers, function ($printer) { return $printer['type'] === 'Branch'; })); ?></strong>
            </a>
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-circle-check"></i></span>
                <span class="stat-label">Online</span>
                <strong><?php echo (int) ($printerCounts['online'] ?? 0); ?></strong>
            </div>
            <a href="<?php echo APP_URL; ?>/monitor" class="stat-card">
                <span class="stat-icon"><i class="fas fa-triangle-exclamation"></i></span>
                <span class="stat-label">Offline</span>
                <strong><?php echo (int) ($printerCounts['offline'] ?? 0); ?></strong>
            </a>
           <!-- <a href="<?php echo APP_URL; ?>/reports" class="stat-card">
                <span class="stat-icon"><i class="fas fa-file-lines"></i></span>
                <span class="stat-label">Pages Printed</span>
                <strong><?php echo (int) ($printSummary['total_pages'] ?? 0); ?></strong>
            </a>
            <a href="<?php echo APP_URL; ?>/queue" class="stat-card">
                <span class="stat-icon"><i class="fas fa-layer-group"></i></span>
                <span class="stat-label">Print Jobs</span>
                <strong><?php echo (int) ($printSummary['total_jobs'] ?? 0); ?></strong>
            </a>!-->
        </div>

        <div class="printer-panel">
            <div class="printer-panel-header">
                <div class="panel-title">
                    <span class="panel-icon"><i class="fas fa-list"></i></span>
                    <div>
                        <h2>Recent Printers</h2>
                        <p>Quick view across HO and branches.</p>
                    </div>
                </div>
                <a href="<?php echo APP_URL; ?>/printers" class="clean-button">
                    <i class="fas fa-up-right-from-square"></i>
                    <span>Open Full List</span>
                </a>
            </div>

            <div class="printer-card-grid">
                <?php if (empty($printers)): ?>
                    <div class="dashboard-empty">
                        <i class="fas fa-print"></i>
                        <strong>No printers yet</strong>
                        <span>Add your first printer to see it here.</span>
                    </div>
                <?php else: ?>
                <?php foreach (array_slice($printers, 0, 6) as $printer): ?>
                    <?php
                        $statusClass = 'bg-green-100 text-green-700';
                        if ($printer['status'] === 'Offline') {
                            $statusClass = 'bg-red-100 text-red-700';
                        } elseif ($printer['status'] === 'Maintenance') {
                            $statusClass = 'bg-yellow-100 text-yellow-700';
                        }
                    ?>
                    <div class="printer-mini-card">
                        <div class="printer-mini-top">
                            <span class="printer-avatar"><i class="fas fa-print"></i></span>
                            <span class="status-pill <?php echo $statusClass; ?>"><?php echo Security::escapeHTML($printer['status']); ?></span>
                        </div>
                        <h3><?php echo Security::escapeHTML($printer['name']); ?></h3>
                        <p><?php echo Security::escapeHTML($printer['code']); ?></p>
                        <dl>
                            <div>
                                <dt>Branch</dt>
                                <dd><?php echo Security::escapeHTML($printer['branch_code'] . ' - ' . $printer['branch_name']); ?></dd>
                            </div>
                            <div>
                                <dt>IP</dt>
                                <dd><?php echo Security::escapeHTML($printer['ip']); ?></dd>
                            </div>
                        </dl>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
