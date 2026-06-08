<main class="branch-page min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php $canManageBranches = in_array(Security::getUserRole(), ['Super Admin', 'Administrator', 'Operator'], true); ?>
        <div class="page-kicker">Branch Management</div>
        <div class="page-heading">
            <div>
                <h1>Branches</h1>
                <p>Create branch records with code, branch name, location, and remark.</p>
            </div>
            <?php if ($canManageBranches): ?>
            <div class="page-actions">
                <button type="button" class="clean-button" data-modal-open="add-branch-modal">
                    <i class="fas fa-plus"></i>
                    <span>Add Branch</span>
                </button>
            </div>
            <?php endif; ?>
        </div>

        <div class="printer-panel">
            <div class="printer-panel-header">
                <div class="panel-title">
                    <span class="panel-icon"><i class="fas fa-building"></i></span>
                    <div>
                        <h2>Branch List</h2>
                        <p>Printers are related by branch code.</p>
                    </div>
                </div>
            </div>

            <div class="printer-table-wrap">
                <table class="printer-table branch-table">
                    <thead>
                        <tr class="text-left">
                            <th>No</th>
                            <th>Code</th>
                            <th>Branch</th>
                            <th>Location</th>
                            <th>Remark</th>
                            <th>Printers</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($branches)): ?>
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <i class="fas fa-building"></i>
                                    <strong>No branches found</strong>
                                    <span>Add your first branch.</span>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($branches as $index => $branch): ?>
                            <tr>
                                <td class="printer-code"><?php echo $index + 1; ?></td>
                                <td class="branch-code"><?php echo Security::escapeHTML($branch['code']); ?></td>
                                <td><?php echo Security::escapeHTML($branch['name']); ?></td>
                                <td><?php echo Security::escapeHTML($branch['location'] ?? ''); ?></td>
                                <td><?php echo Security::escapeHTML($branch['remark'] ?? ''); ?></td>
                                <td>
                                    <span class="status-pill bg-green-100 text-green-700">
                                        <?php echo $printerCounts[$branch['code']] ?? 0; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <?php if ($canManageBranches): ?>
                                        <?php $branchModalData = array_merge($branch, ['code_token' => Security::routeToken($branch['code'])]); ?>
                                        <button type="button" class="icon-action" title="Edit branch" data-modal-open="edit-branch-modal" data-edit-branch="<?php echo Security::escapeHTML(json_encode($branchModalData)); ?>">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <form method="POST" action="<?php echo APP_URL; ?>/branch/delete/<?php echo Security::routeToken($branch['code']); ?>" onsubmit="return confirm('Delete this branch?');">
                                            <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                                            <button type="submit" class="icon-action danger" title="Delete branch">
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
        </div>
    </div>

    <?php if ($canManageBranches): ?>
    <?php
        $modalBranch = $blankBranch;
        $modalMode = 'create';
        $modalId = 'add-branch-modal';
        $modalTitle = 'Add Branch';
        $modalAction = APP_URL . '/branch/new';
        include __DIR__ . '/modal_form.php';

        $modalBranch = $blankBranch;
        $modalMode = 'edit';
        $modalId = 'edit-branch-modal';
        $modalTitle = 'Edit Branch';
        $modalAction = APP_URL . '/branch/edit/';
        include __DIR__ . '/modal_form.php';
    ?>
    <?php endif; ?>
</main>
