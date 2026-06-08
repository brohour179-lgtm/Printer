<div class="modal-backdrop" id="<?php echo $modalId; ?>" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="<?php echo $modalId; ?>-title">
        <div class="modal-header">
            <div>
                <h2 id="<?php echo $modalId; ?>-title"><?php echo $modalTitle; ?></h2>
                <p><?php echo $modalMode === 'edit' ? 'Update branch details.' : 'Create a new branch record.'; ?></p>
            </div>
            <button type="button" class="modal-close" data-modal-close aria-label="Close popup">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo $modalAction; ?>" class="printer-form modal-branch-form" data-mode="<?php echo $modalMode; ?>">
            <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
            <input type="hidden" name="original_code" value="<?php echo Security::escapeHTML($modalBranch['code']); ?>">

            <label>
                <span>Branch Code</span>
                <input type="text" name="code" value="<?php echo Security::escapeHTML($modalBranch['code']); ?>" placeholder="001-OLP" required>
            </label>

            <label>
                <span>Branch Name</span>
                <input type="text" name="name" value="<?php echo Security::escapeHTML($modalBranch['name']); ?>" placeholder="OLP Branch" required>
            </label>

            <label class="full-span">
                <span>Location</span>
                <input type="text" name="location" value="<?php echo Security::escapeHTML($modalBranch['location']); ?>" placeholder="Office location">
            </label>

            <label class="full-span">
                <span>Remark</span>
                <input type="text" name="remark" value="<?php echo Security::escapeHTML($modalBranch['remark']); ?>" placeholder="Optional note">
            </label>

            <div class="form-actions">
                <button type="submit" class="clean-button">
                    <i class="fas fa-floppy-disk"></i>
                    <span><?php echo $modalMode === 'edit' ? 'Update Branch' : 'Add Branch'; ?></span>
                </button>
                <button type="button" class="secondary-button" data-modal-close>Cancel</button>
            </div>
        </form>
    </div>
</div>
