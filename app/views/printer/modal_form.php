<?php $modalReturnUrl = $_SERVER['REQUEST_URI'] ?? '/printers'; ?>
<div class="modal-backdrop" id="<?php echo $modalId; ?>" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="<?php echo $modalId; ?>-title">
        <div class="modal-header">
            <div>
                <h2 id="<?php echo $modalId; ?>-title"><?php echo $modalTitle; ?></h2>
                <p><?php echo $modalMode === 'edit' ? 'Update printer details.' : 'Create a new printer record.'; ?></p>
            </div>
            <button type="button" class="modal-close" data-modal-close aria-label="Close popup">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo $modalAction; ?>" class="printer-form modal-printer-form" data-mode="<?php echo $modalMode; ?>">
            <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
            <input type="hidden" name="original_code" value="<?php echo Security::escapeHTML($modalPrinter['code']); ?>">
            <input type="hidden" name="return_url" value="<?php echo Security::escapeHTML($modalReturnUrl); ?>">

            <label>
                <span>Printer Code</span>
                <input type="text" name="code" value="<?php echo Security::escapeHTML($modalPrinter['code']); ?>" placeholder="001-OLP" required>
            </label>

            <label>
                <span>Printer Name</span>
                <input type="text" name="name" value="<?php echo Security::escapeHTML($modalPrinter['name']); ?>" placeholder="Branch Office Printer" required>
            </label>

            <label>
                <span>Printer Model</span>
                <input type="text" name="model" value="<?php echo Security::escapeHTML($modalPrinter['model'] ?? ''); ?>" placeholder="HP LaserJet M404dn">
            </label>

          <!--  <label>
                <span>Driver Information</span>
                <input type="text" name="driver_info" value="<?php echo Security::escapeHTML($modalPrinter['driver_info'] ?? ''); ?>" placeholder="Universal PCL 6">
            </label>!-->

            <label class="full-span">
                <span> Monitor URL</span>
                <input type="url" name="monitor_url" value="<?php echo Security::escapeHTML($modalPrinter['monitor_url'] ?? ''); ?>" placeholder="Optional monitor URL">
            </label>

             <!-- <label>
                <span>SNMP Community</span>
                <input type="password" name="snmp_community" value="" placeholder="<?php echo $modalMode === 'edit' ? 'Leave blank to keep existing' : 'public'; ?>" autocomplete="new-password">
            </label>!-->

            <label>
                <span>Type</span>
                <select name="type" required>
                    <option value="HO" <?php echo $modalPrinter['type'] === 'HO' ? 'selected' : ''; ?>>HO</option>
                    <option value="Branch" <?php echo $modalPrinter['type'] === 'Branch' ? 'selected' : ''; ?>>Branch</option>
                </select>
            </label>

            <label>
                <span>Branch</span>
                <select name="branch_code">
                    <option value="">Head Office / Select Branch</option>
                    <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo Security::escapeHTML($branch['code']); ?>" <?php echo $modalPrinter['branch_code'] === $branch['code'] ? 'selected' : ''; ?>>
                            <?php echo Security::escapeHTML($branch['code'] . ' - ' . $branch['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                <span>Location</span>
                <input type="text" name="location" value="<?php echo Security::escapeHTML($modalPrinter['location']); ?>" placeholder="Service Desk" required>
            </label>

            <label>
                <span>IP Address</span>
                <input type="text" name="ip" value="<?php echo Security::escapeHTML($modalPrinter['ip']); ?>" placeholder="192.168.10.21" required>
            </label>

            <label>
                <span>Status</span>
                <select name="status" required>
                    <?php foreach (['Online', 'Offline', 'Printing', 'Idle', 'Error', 'Out of paper', 'Low toner', 'Paper jam', 'Maintenance'] as $status): ?>
                        <option value="<?php echo $status; ?>" <?php echo ($modalPrinter['status'] ?? '') === $status ? 'selected' : ''; ?>>
                            <?php echo Security::escapeHTML($status); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

         <!--   <label>
                <span>Toner Level (%)</span>
                <input type="number" name="toner_level" min="0" max="100" value="<?php echo Security::escapeHTML($modalPrinter['toner_level'] ?? ''); ?>" placeholder="80">
            </label>

            <label>
                <span>Paper Count</span>
                <input type="number" name="current_paper_count" min="0" value="<?php echo Security::escapeHTML($modalPrinter['current_paper_count'] ?? ''); ?>" placeholder="500">
            </label>!-->

            <div class="full-span print-toggle">
                <input type="hidden" name="is_print_active" value="0">
                <label class="toggle-label">
                    <input type="checkbox" name="is_print_active" value="1" <?php echo !empty($modalPrinter['is_print_active']) || $modalMode === 'create' ? 'checked' : ''; ?>>
                    <span>
                        <strong>Active Print</strong>
                        <small>Keep the current print availability unless you intentionally change it.</small>
                    </span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="clean-button">
                    <i class="fas fa-floppy-disk"></i>
                    <span><?php echo $modalMode === 'edit' ? 'Update Printer' : 'Add Printer'; ?></span>
                </button>
                <button type="button" class="secondary-button" data-modal-close>Cancel</button>
            </div>
        </form>
    </div>
</div>
