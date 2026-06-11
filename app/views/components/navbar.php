<?php if (Security::isLoggedIn()): ?>
    <?php
        $currentPath = Security::currentInternalPath();
        $currentBranch = '';
        if (!empty($_GET['state_token'])) {
            $navState = Security::decryptUrlPayload($_GET['state_token']);
            $currentBranch = $navState['branch'] ?? '';
        } elseif (!empty($_GET['branch_token'])) {
            $currentBranch = Security::decryptUrlValue($_GET['branch_token']) ?? '';
        } elseif (!empty($_GET['branch'])) {
            $currentBranch = $_GET['branch'];
        }
        $isDashboard = substr($currentPath, -10) === '/dashboard';
        $isPrinters = substr($currentPath, -9) === '/printers';
        $isMonitor = substr($currentPath, -8) === '/monitor';
        $isQueue = substr($currentPath, -6) === '/queue';
        $isReports = substr($currentPath, -8) === '/reports';
        $isBranchesPage = substr($currentPath, -9) === '/branches';
        $isAdminUsers = substr($currentPath, -12) === '/admin/users';
        $isAdminLogs = substr($currentPath, -11) === '/admin/logs';
        $isHo = substr($currentPath, -11) === '/printer/ho';
        $isBranch = substr($currentPath, -15) === '/printer/branch';
        $isProfile = substr($currentPath, -8) === '/profile';
        $isAllowedIp = substr($currentPath, -11) === '/allowed-ip';
        require_once __DIR__ . '/../../models/Branch.php';
        $navBranches = (new Branch())->all();
        $currentBranchLabel = 'All Branches';
        foreach ($navBranches as $branch) {
            if ($currentBranch === $branch['code']) {
                $currentBranchLabel = $branch['code'] . ' - ' . $branch['name'];
                break;
            }
        }
    ?>
    <button type="button" class="mobile-nav-toggle" data-mobile-nav-toggle aria-expanded="false" aria-label="Open navigation menu">
        <i class="fas fa-bars"></i>
        <span>Menu</span>
    </button>
    <div class="mobile-nav-backdrop" data-mobile-nav-close></div>
    <aside class="app-sidebar" data-mobile-nav>
        <a href="<?php echo Security::secureUrl('/dashboard'); ?>" class="sidebar-brand">
            <span class="sidebar-logo"><img src="<?php echo APP_URL; ?>/images/printer-logo.svg" alt="" aria-hidden="true"></span>
            <span>
                <strong><?php echo Security::escapeHTML(APP_NAME); ?></strong>
                <small><?php echo Security::escapeHTML(BRANCH_NAME); ?></small>
            </span>
            <button type="button" class="mobile-nav-close" data-mobile-nav-close aria-label="Close navigation menu">
                <i class="fas fa-xmark"></i>
            </button>
        </a>

        <div class="sidebar-section">
            <p class="sidebar-label">Main</p>
            <a href="<?php echo Security::secureUrl('/dashboard'); ?>" class="sidebar-link <?php echo $isDashboard ? 'is-active' : ''; ?>">
                <i class="fas fa-table-columns"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?php echo Security::secureUrl('/printers'); ?>" class="sidebar-link <?php echo $isPrinters ? 'is-active' : ''; ?>">
                <i class="fas fa-list"></i>
                <span>Printers</span>
            </a>
            <a href="<?php echo Security::secureUrl('/monitor'); ?>" class="sidebar-link <?php echo $isMonitor ? 'is-active' : ''; ?>">
                <i class="fas fa-satellite-dish"></i>
                <span>Live Monitor</span>
           
         <!--   <a href="<?php echo Security::secureUrl('/queue'); ?>" class="sidebar-link <?php echo $isQueue ? 'is-active' : ''; ?>">
                <i class="fas fa-layer-group"></i>
                <span>Print Queue</span>
            </a>!-->
         <!--<a href="<?php echo Security::secureUrl('/allowed-ip'); ?>"
   class="sidebar-link <?php echo $isAllowedIp ? 'is-active' : ''; ?>">
    <i class="fas fa-shield-alt"></i>
    <span>Allowed IP</span>
</a>
           <a href="<?php echo Security::secureUrl('/reports'); ?>" class="sidebar-link <?php echo $isReports ? 'is-active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span>Permission</span>
            </a>!-->
            <a href="<?php echo Security::secureUrl('/branches'); ?>" class="sidebar-link <?php echo $isBranchesPage ? 'is-active' : ''; ?>">
                <i class="fas fa-building"></i>
                <span>Branches</span>
            </a>
        </div>

        <div class="sidebar-section">
            <p class="sidebar-label">Head Office</p>
            <a href="<?php echo Security::secureUrl('/printer/ho'); ?>" class="sidebar-link <?php echo $isHo ? 'is-active' : ''; ?>">
                <i class="fas fa-building-columns"></i>
                <span>HO Printers</span>
            </a>
        </div>

        <div class="sidebar-section sidebar-branch-list">
            <p class="sidebar-label">Branches</p>
            <details class="sidebar-branch-menu <?php echo $isBranch ? 'is-active' : ''; ?>">
                <summary aria-label="Choose branch">
                    <i class="fas fa-building"></i>
                    <span><?php echo Security::escapeHTML($currentBranchLabel); ?></span>
                    <i class="fas fa-chevron-down select-caret"></i>
                </summary>
                <div class="sidebar-branch-options">
                    <a href="<?php echo Security::secureUrl('/printer/branch'); ?>" class="<?php echo $isBranch && empty($currentBranch) ? 'is-selected' : ''; ?>">
                        All Branches
                    </a>
                    <?php foreach ($navBranches as $branch): ?>
                        <a href="<?php echo Security::secureUrl('/printer/branch', ['branch' => $branch['code']]); ?>" class="<?php echo $isBranch && $currentBranch === $branch['code'] ? 'is-selected' : ''; ?>">
                            <?php echo Security::escapeHTML($branch['code'] . ' - ' . $branch['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </details>
        </div>

        <?php if (Security::isSuperAdmin()): ?>
            <div class="sidebar-section">
                <p class="sidebar-label">Admin</p>
                <a href="<?php echo Security::secureUrl('/admin/users'); ?>" class="sidebar-link <?php echo $isAdminUsers ? 'is-active' : ''; ?>">
                    <i class="fas fa-users-gear"></i>
                    <span>Users</span>
                </a>
                <a href="<?php echo Security::secureUrl('/admin/logs'); ?>" class="sidebar-link <?php echo $isAdminLogs ? 'is-active' : ''; ?>">
                    <i class="fas fa-clock-rotate-left"></i>
                    <span>Logs</span>
                </a>
            </div>
        <?php endif; ?>

    </aside>
<?php else: ?>
    <nav class="guest-nav">
        <div class="guest-nav-inner">
            <div class="guest-nav-row">
                <a href="<?php echo APP_URL; ?>/" class="guest-brand">
                    <div class="guest-brand-icon">
                        <img src="<?php echo APP_URL; ?>/images/printer-logo.svg" alt="" aria-hidden="true">
                    </div>
                    <span><?php echo Security::escapeHTML(APP_NAME); ?></span>
                </a>

                <a href="<?php echo APP_URL; ?>/login" class="guest-login-link">
                    <i class="fas fa-right-to-bracket"></i>
                    <span>Login</span>
                </a>
            </div>
        </div>
    </nav>
<?php endif; ?>
