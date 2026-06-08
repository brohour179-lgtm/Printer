<main class="printer-page min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php
            $baseRoute = $printerType === 'HO' ? APP_URL . '/printer/ho' : ($printerType === 'Branch' ? APP_URL . '/printer/branch' : APP_URL . '/printers');
            $pageQuery = [];
            if (!empty($selectedBranch)) {
                $pageQuery['branch'] = $selectedBranch;
            }
            if (!empty($searchTerm)) {
                $pageQuery['q'] = $searchTerm;
            }
            $pageUrl = function ($page) use ($baseRoute, $pageQuery) {
                $query = array_merge($pageQuery, ['page' => $page]);
                return $baseRoute . '?' . Security::encryptedPayloadQuery('state', $query);
            };
            $exportQuery = $pageQuery;
            if ($printerType === 'HO' || $printerType === 'Branch') {
                $exportQuery['type'] = $printerType;
            }
            $exportUrl = APP_URL . '/printer/export' . (!empty($exportQuery) ? '?' . Security::encryptedPayloadQuery('state', $exportQuery) : '');
            $blankPrinter = [
                'code' => '',
                'name' => '',
                'type' => 'Branch',
                'branch_code' => '',
                'branch_name' => '',
                'location' => '',
                'ip' => '',
                'status' => 'Online',
                'is_print_active' => 1,
                'model' => '',
                'driver_info' => '',
                'monitor_url' => '',
                'snmp_community' => '',
                'toner_level' => '',
                'current_paper_count' => '',
            ];
            $canManagePrinters = in_array(Security::getUserRole(), ['Super Admin', 'Administrator', 'Operator'], true);
        ?>
        <div class="page-kicker">Printer Management</div>
        <div class="page-heading">
            <div>
                <h1><?php echo Security::escapeHTML($branchName); ?></h1>
                <p>
                    <?php echo $totalPrinters; ?> printer<?php echo $totalPrinters === 1 ? '' : 's'; ?> found<?php echo !empty($searchTerm) ? ' for "' . Security::escapeHTML($searchTerm) . '"' : ''; ?>.
                </p>
            </div>
            <div class="page-actions">
                <button type="button" class="secondary-button" data-refresh-visible-printers>
                    <i class="fas fa-rotate"></i>
                    <span>Refresh Status</span>
                </button>
                <a href="<?php echo $exportUrl; ?>" class="secondary-button">
                    <i class="fas fa-file-export"></i>
                    <span>Export</span>
                </a>
                <?php if ($canManagePrinters): ?>
                    <a href="<?php echo APP_URL; ?>/printer/import" class="secondary-button">
                        <i class="fas fa-file-import"></i>
                        <span>Import</span>
                    </a>
                    <button type="button" class="clean-button" data-modal-open="add-printer-modal">
                        <i class="fas fa-plus"></i>
                        <span>Add New</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="printer-panel">
            <div class="printer-panel-header">
                <div class="panel-title">
                    <span class="panel-icon"><i class="fas fa-print"></i></span>
                    <div>
                        <h2>Printer List</h2>
                        <p><?php echo Security::escapeHTML($description); ?></p>
                    </div>
                </div>

                <form method="POST" action="<?php echo $printerType === 'HO' ? APP_URL . '/printer/ho/filter' : ($printerType === 'Branch' ? APP_URL . '/printer/branch/filter' : APP_URL . '/printers/filter'); ?>" class="printer-search">
                    <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                    <?php if (!empty($selectedBranch)): ?>
                        <input type="hidden" name="branch" value="<?php echo Security::escapeHTML(Security::encryptUrlValue($selectedBranch)); ?>">
                    <?php endif; ?>
                    <label for="printer-search" class="sr-only">Search printers</label>
                    <i class="fas fa-search"></i>
                    <input
                        id="printer-search"
                        type="search"
                        name="q"
                        value="<?php echo Security::escapeHTML($searchTerm ?? ''); ?>"
                        placeholder="Search code, branch code, IP..."
                    >
                    <button type="submit">Search</button>
                    <?php if (!empty($searchTerm)): ?>
                        <a href="<?php echo $printerType === 'HO' ? APP_URL . '/printer/ho' : ($printerType === 'Branch' ? APP_URL . '/printer/branch' . (!empty($selectedBranch) ? '?' . Security::encryptedPayloadQuery('state', ['branch' => $selectedBranch]) : '') : APP_URL . '/printers'); ?>" class="search-clear">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="printer-summary">
                <div>
                    <span>Total</span>
                    <strong><?php echo $totalPrinters; ?></strong>
                </div>
                <div>
                    <span>Active Print</span>
                    <strong><?php echo $activePrintPrinters ?? 0; ?></strong>
                </div>
                <div>
                    <span>Online</span>
                    <strong><?php echo $onlinePrinters; ?></strong>
                </div>
                <div>
                    <span>Issue</span>
                    <strong><?php echo $issuePrinters; ?></strong>
                </div>
            </div>

            <div class="printer-table-wrap">
                <table class="printer-table">
                    <thead>
                        <tr class="text-left">
                            <th>No</th>
                            <th>Code</th>
                            <th>Printer Name</th>
                            <th>Type</th>
                            <th>Branch Code</th>
                            <th>Branch</th>
                            <th>Location</th>
                            <th>IP Address</th>
                            <th>Model</th>
                            <!--<th>Paper</th>
                            <th>Toner</th>!-->
                            <th>Status</th>
                            <th>Print Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($printers)): ?>
                            <tr>
                                <td colspan="14" class="empty-state">
                                    <i class="fas fa-search"></i>
                                    <strong>No printers found</strong>
                                    <span>Try another search word.</span>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($printers as $index => $printer): ?>
                            <?php
                                $rowNumber = ((int) ($currentPage ?? 1) - 1) * (int) ($perPage ?? count($printers)) + $index + 1;
                                $statusClass = 'bg-green-100 text-green-700';
                                if (in_array($printer['status'], ['Offline', 'Error', 'Out of paper', 'Paper jam'], true)) {
                                    $statusClass = 'bg-red-100 text-red-700';
                                } elseif (in_array($printer['status'], ['Maintenance', 'Low toner'], true)) {
                                    $statusClass = 'bg-yellow-100 text-yellow-700';
                                } elseif ($printer['status'] === 'Printing') {
                                    $statusClass = 'bg-blue-100 text-blue-700';
                                }
                            ?>
                            <tr data-printer-row="<?php echo (int) $printer['id']; ?>">
                                <td class="printer-no"><?php echo $rowNumber; ?></td>
                                <td class="printer-code"><?php echo Security::escapeHTML($printer['code']); ?></td>
                                <td>
                                    <div class="printer-name">
                                        <div class="printer-avatar">
                                            <i class="fas fa-print text-indigo-600"></i>
                                        </div>
                                        <span><?php echo Security::escapeHTML($printer['name']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo Security::escapeHTML($printer['type']); ?></td>
                                <td class="branch-code"><?php echo Security::escapeHTML($printer['branch_code']); ?></td>
                                <td>
                                    <div class="branch-cell">
                                        <span><?php echo Security::escapeHTML($printer['branch_name']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo Security::escapeHTML($printer['location']); ?></td>
                                <td><?php echo Security::escapeHTML($printer['ip']); ?></td>
                                <td><?php echo Security::escapeHTML($printer['model'] ?? ''); ?></td>
                                <!--<td><?php echo Security::escapeHTML(($printer['current_paper_count'] ?? '') !== '' ? $printer['current_paper_count'] : '-'); ?></td>
                                <td><?php echo Security::escapeHTML(($printer['toner_level'] ?? '') !== '' ? $printer['toner_level'] . '%' : '-'); ?></td>!-->
                                <td>
                                    <span class="status-pill <?php echo $statusClass; ?>" data-printer-status="<?php echo Security::routeToken((string) $printer['id']); ?>">
                                        <?php echo Security::escapeHTML($printer['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($printer['is_print_active'])): ?>
                                        <span class="status-pill print-active-pill">
                                            <i class="fas fa-check"></i>
                                            Active
                                        </span>
                                    <?php else: ?>
                                        <span class="status-pill print-inactive-pill">
                                            <i class="fas fa-pause"></i>
                                            Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <?php if ($canManagePrinters): ?>
                                            <?php $modalPrinterData = array_merge($printer, ['snmp_community' => '', 'code_token' => Security::routeToken($printer['code'])]); ?>
                                            <button type="button" class="icon-action" title="Edit printer" data-modal-open="edit-printer-modal" data-edit-printer="<?php echo Security::escapeHTML(json_encode($modalPrinterData)); ?>">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                        <?php endif; ?>
                                        <?php if (!empty($printer['monitor_url'])): ?>
                                            <a class="icon-action" title="Preview website" href="<?php echo APP_URL; ?>/printer/preview/<?php echo Security::routeToken((string) $printer['id']); ?>">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($canManagePrinters): ?>
                                            <form method="POST" action="<?php echo APP_URL; ?>/printer/delete/<?php echo Security::routeToken($printer['code']); ?>" onsubmit="return confirm('Delete this printer?');">
                                                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                                                <button type="submit" class="icon-action danger" title="Delete printer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination-bar">
                <div class="pagination-meta">
                    Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>
                </div>
                <div class="pagination-actions">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?php echo $pageUrl($currentPage - 1); ?>" class="page-link">Previous</a>
                    <?php else: ?>
                        <span class="page-link is-disabled">Previous</span>
                    <?php endif; ?>

                    <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                        <a href="<?php echo $pageUrl($page); ?>" class="page-link <?php echo $page === $currentPage ? 'is-current' : ''; ?>">
                            <?php echo $page; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?php echo $pageUrl($currentPage + 1); ?>" class="page-link">Next</a>
                    <?php else: ?>
                        <span class="page-link is-disabled">Next</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($canManagePrinters): ?>
    <?php
        $modalPrinter = $blankPrinter;
        $modalMode = 'create';
        $modalId = 'add-printer-modal';
        $modalTitle = 'Add Printer';
        $modalAction = APP_URL . '/printer/new';
        include __DIR__ . '/modal_form.php';

        $modalPrinter = $blankPrinter;
        $modalMode = 'edit';
        $modalId = 'edit-printer-modal';
        $modalTitle = 'Edit Printer';
        $modalAction = APP_URL . '/printer/edit/';
        include __DIR__ . '/modal_form.php';
    ?>
    <?php endif; ?>
</main>
