<main class="printer-page min-h-screen py-8">
    <div class="app-content max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Printer Management</div>
        <div class="page-heading">
            <div>
                <h1><?php echo $mode === 'edit' ? 'Edit Printer' : 'Add Printer'; ?></h1>
                <p><?php echo $mode === 'edit' ? 'Update printer details and settings.' : 'Create a new printer record.'; ?></p>
            </div>
            <a href="<?php echo APP_URL; ?>/printers" class="clean-button">
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </a>
        </div>

        <div class="printer-panel">
            <div class="printer-panel-header">
                <div class="panel-title">
                    <span class="panel-icon"><i class="fas fa-print"></i></span>
                    <div>
                        <h2>Printer Details</h2>
                        <p>Code, name, type, branch, location, IP, and status.</p>
                    </div>
                </div>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="form-errors">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo Security::escapeHTML($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo $mode === 'edit' ? APP_URL . '/printer/edit/' . urlencode($originalCode ?? $printer['code']) : APP_URL . '/printer/new'; ?>" class="printer-form">
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                <input type="hidden" name="original_code" value="<?php echo Security::escapeHTML($originalCode ?? $printer['code']); ?>">

                <!-- Basic Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-info-circle"></i> Basic Information
                    </h3>

                    <label>
                        <span>Printer Code <span class="required">*</span></span>
                        <input type="text" name="code" value="<?php echo Security::escapeHTML($printer['code']); ?>" placeholder="001-OLP" required>
                    </label>

                    <label>
                        <span>Printer Name <span class="required">*</span></span>
                        <input type="text" name="name" value="<?php echo Security::escapeHTML($printer['name']); ?>" placeholder="Branch Office Printer" required>
                    </label>

                    <label>
                        <span>Type <span class="required">*</span></span>
                        <select name="type" required>
                            <option value="HO" <?php echo $printer['type'] === 'HO' ? 'selected' : ''; ?>>HO (Head Office)</option>
                            <option value="Branch" <?php echo $printer['type'] === 'Branch' ? 'selected' : ''; ?>>Branch</option>
                        </select>
                    </label>

                    <label>
                        <span>Branch <span class="required">*</span></span>
                        <select name="branch_code" required>
                            <option value="">-- Select Branch --</option>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?php echo Security::escapeHTML($branch['code']); ?>" <?php echo $printer['branch_code'] === $branch['code'] ? 'selected' : ''; ?>>
                                    <?php echo Security::escapeHTML($branch['code'] . ' - ' . $branch['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label>
                        <span>Location <span class="required">*</span></span>
                        <input type="text" name="location" value="<?php echo Security::escapeHTML($printer['location']); ?>" placeholder="Service Desk" required>
                    </label>

                    <label>
                        <span>IP Address <span class="required">*</span></span>
                        <input type="text" name="ip" value="<?php echo Security::escapeHTML($printer['ip']); ?>" placeholder="192.168.10.21" required>
                    </label>

                    <label>
                        <span>Status <span class="required">*</span></span>
                        <select name="status" required>
                            <option value="Online" <?php echo $printer['status'] === 'Online' ? 'selected' : ''; ?>>Online</option>
                            <option value="Offline" <?php echo $printer['status'] === 'Offline' ? 'selected' : ''; ?>>Offline</option>
                            <option value="Maintenance" <?php echo $printer['status'] === 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                    </label>
                </div>

                <!-- Print Activation Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-cogs"></i> Print Settings
                    </h3>

                    <div class="form-group-checkbox">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_print_active" value="1" 
                                   <?php echo (!empty($printer['is_print_active']) || $mode === 'create') ? 'checked' : ''; ?>>
                            <span class="checkbox-text">
                                <strong>Activate Print Service</strong>
                                <small>When checked, this printer will be active and available for print jobs. This status is retained during updates.</small>
                            </span>
                        </label>
                    </div>

                    <?php if ($mode === 'edit'): ?>
                        <div class="info-box">
                            <i class="fas fa-info-circle"></i>
                            <strong>Note:</strong> The Print Active status will be retained during updates. Uncheck only if you want to deactivate printing for this printer.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Attachments Section (Edit Mode Only) -->
                <?php if ($mode === 'edit' && isset($attachments) && is_array($attachments)): ?>
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-images"></i> Attachments & Pictures
                        </h3>

                        <?php if (!empty($attachments)): ?>
                            <!-- Attachments Dropdown -->
                            <div class="form-group">
                                <label for="attachment_dropdown">
                                    <span>Select Image/Attachment</span>
                                    <small>Click to view or manage attachments</small>
                                </label>
                                <div class="dropdown-container">
                                    <select id="attachment_dropdown" class="attachment-select" onchange="handleAttachmentChange(this)">
                                        <option value="">-- Select an attachment --</option>
                                        <?php foreach ($attachments as $att): ?>
                                            <option value="<?php echo $att['id']; ?>" data-type="<?php echo $att['file_type']; ?>">
                                                <?php 
                                                $icon = 'fa-file';
                                                if (strpos($att['file_type'], 'image/') === 0) {
                                                    $icon = 'fa-image';
                                                } elseif ($att['file_type'] === 'application/pdf') {
                                                    $icon = 'fa-file-pdf';
                                                }
                                                $primary = $att['is_primary'] ? ' ⭐ (Primary)' : '';
                                                echo Security::escapeHTML($att['attachment_name'] . $primary);
                                                ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Attachment Preview -->
                            <div id="attachment_preview" class="attachment-preview hidden">
                                <div class="attachment-preview-header">
                                    <h4>Attachment Preview</h4>
                                    <button type="button" class="close-btn" onclick="closePreview()">×</button>
                                </div>
                                <div id="preview_content" class="preview-content"></div>
                            </div>

                            <!-- Attachments List -->
                            <div class="attachments-list">
                                <h4 class="list-title">All Attachments</h4>
                                <div class="attachments-grid">
                                    <?php foreach ($attachments as $att): ?>
                                        <div class="attachment-item" id="att_<?php echo $att['id']; ?>">
                                            <div class="attachment-thumbnail">
                                                <?php if (strpos($att['file_type'], 'image/') === 0): ?>
                                                    <img src="<?php echo APP_URL . '/' . $att['file_path']; ?>" alt="<?php echo Security::escapeHTML($att['attachment_name']); ?>">
                                                <?php else: ?>
                                                    <div class="file-icon">
                                                        <i class="fas fa-file"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($att['is_primary']): ?>
                                                    <span class="primary-badge">PRIMARY</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="attachment-info">
                                                <p class="att-name"><?php echo Security::escapeHTML($att['attachment_name']); ?></p>
                                                <p class="att-size"><?php echo PrinterAttachment::getFileSizeDisplay($att['file_size']); ?></p>
                                                <?php if (!empty($att['description'])): ?>
                                                    <p class="att-desc"><?php echo Security::escapeHTML($att['description']); ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="attachment-actions">
                                                <?php if (!$att['is_primary']): ?>
                                                    <button type="button" class="action-btn set-primary" onclick="setPrimary(<?php echo $att['id']; ?>)" title="Set as primary">
                                                        <i class="fas fa-star"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <button type="button" class="action-btn delete" onclick="deleteAttachment(<?php echo $att['id']; ?>)" title="Delete attachment">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="info-box">
                                <i class="fas fa-info-circle"></i>
                                <strong>No attachments yet.</strong> Save the printer first, then you can add pictures and documents.
                            </div>
                        <?php endif; ?>

                        <!-- Upload New Attachment -->
                        <div class="form-group">
                            <label for="new_attachment">
                                <span>Upload New Attachment</span>
                                <small>Images (JPEG, PNG, GIF, WebP) or PDF files. Max 5MB.</small>
                            </label>
                            <input type="file" id="new_attachment" name="new_attachment" accept="image/*,.pdf" onchange="validateAttachmentFile(this)">
                            <input type="text" id="attachment_description" name="attachment_description" placeholder="Optional: Add a description" class="optional-field">
                            <button type="submit" name="action" value="upload_attachment" class="secondary-button">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Upload Attachment</span>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="clean-button">
                        <i class="fas fa-floppy-disk"></i>
                        <span><?php echo $mode === 'edit' ? 'Update Printer' : 'Add Printer'; ?></span>
                    </button>
                    <a href="<?php echo APP_URL; ?>/printers" class="secondary-button">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<style>
    .required {
        color: #e11d48;
        font-weight: bold;
    }

    .form-section {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e5e7eb;
    }

    .form-section:first-child {
        margin-top: 0;
        padding-top: 0;
        border-top: none;
    }

    .form-section-title {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group-checkbox {
        margin: 1rem 0;
    }

    .checkbox-label {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 1rem;
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .checkbox-label:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
    }

    .checkbox-label input[type="checkbox"] {
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.125rem;
        cursor: pointer;
        accent-color: #16a34a;
    }

    .checkbox-text {
        flex: 1;
    }

    .checkbox-text strong {
        display: block;
        margin-bottom: 0.25rem;
        color: #1f2937;
    }

    .checkbox-text small {
        display: block;
        color: #6b7280;
        font-size: 0.875rem;
    }

    .info-box {
        padding: 1rem;
        background-color: #dbeafe;
        border-left: 4px solid #0284c7;
        border-radius: 0.375rem;
        display: flex;
        gap: 0.75rem;
        margin: 1rem 0;
        color: #0c4a6e;
    }

    .info-box i {
        flex-shrink: 0;
        margin-top: 0.125rem;
    }

    .dropdown-container {
        position: relative;
    }

    .attachment-select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 1rem;
        cursor: pointer;
        background-color: white;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
        padding-right: 2.5rem;
        appearance: none;
    }

    .attachment-select:hover {
        border-color: #9ca3af;
    }

    .attachment-select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .attachment-preview {
        margin-top: 1.5rem;
        padding: 1rem;
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
    }

    .attachment-preview.hidden {
        display: none;
    }

    .attachment-preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .attachment-preview-header h4 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #6b7280;
        transition: color 0.2s;
    }

    .close-btn:hover {
        color: #1f2937;
    }

    .preview-content {
        text-align: center;
    }

    .preview-content img {
        max-width: 100%;
        max-height: 400px;
        border-radius: 0.375rem;
    }

    .preview-content .file-icon {
        font-size: 4rem;
        color: #d1d5db;
        margin: 2rem 0;
    }

    .attachments-list {
        margin-top: 2rem;
    }

    .list-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #1f2937;
    }

    .attachments-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 1rem;
    }

    .attachment-item {
        position: relative;
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        overflow: hidden;
        transition: all 0.3s;
    }

    .attachment-item:hover {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-color: #d1d5db;
    }

    .attachment-thumbnail {
        position: relative;
        width: 100%;
        aspect-ratio: 1;
        overflow: hidden;
        background-color: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .attachment-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .file-icon {
        font-size: 2rem;
        color: #d1d5db;
    }

    .primary-badge {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background-color: #fbbf24;
        color: #78350f;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .attachment-info {
        padding: 0.75rem;
    }

    .att-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 0.25rem 0;
        word-break: break-word;
    }

    .att-size {
        font-size: 0.75rem;
        color: #6b7280;
        margin: 0;
    }

    .att-desc {
        font-size: 0.75rem;
        color: #6b7280;
        margin: 0.25rem 0 0 0;
        font-style: italic;
    }

    .attachment-actions {
        display: flex;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        border-top: 1px solid #e5e7eb;
        background-color: #fafbfc;
    }

    .action-btn {
        flex: 1;
        padding: 0.5rem;
        background-color: white;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        cursor: pointer;
        font-size: 0.875rem;
        color: #6b7280;
        transition: all 0.2s;
    }

    .action-btn:hover {
        background-color: #f3f4f6;
        border-color: #9ca3af;
        color: #1f2937;
    }

    .action-btn.delete:hover {
        background-color: #fee2e2;
        border-color: #fecaca;
        color: #dc2626;
    }

    .optional-field {
        margin-top: 0.5rem;
    }
</style>

<script>
    function handleAttachmentChange(select) {
        const attachmentId = select.value;
        const preview = document.getElementById('attachment_preview');
        const previewContent = document.getElementById('preview_content');

        if (!attachmentId) {
            preview.classList.add('hidden');
            return;
        }

        // In a real app, you'd fetch this via AJAX
        const option = select.options[select.selectedIndex];
        const fileType = option.dataset.type;

        if (fileType.startsWith('image/')) {
            previewContent.innerHTML = '<img src="' + select.value + '" alt="Preview">';
        } else if (fileType === 'application/pdf') {
            previewContent.innerHTML = '<div class="file-icon"><i class="fas fa-file-pdf"></i></div><p>PDF Document</p>';
        } else {
            previewContent.innerHTML = '<div class="file-icon"><i class="fas fa-file"></i></div><p>Document</p>';
        }

        preview.classList.remove('hidden');
    }

    function closePreview() {
        document.getElementById('attachment_preview').classList.add('hidden');
        document.getElementById('attachment_dropdown').value = '';
    }

    function validateAttachmentFile(input) {
        if (!input.files || input.files.length === 0) return;

        const file = input.files[0];
        const maxSize = 5 * 1024 * 1024; // 5MB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];

        if (file.size > maxSize) {
            alert('File size exceeds 5MB limit');
            input.value = '';
            return;
        }

        if (!allowedTypes.includes(file.type)) {
            alert('File type not allowed. Use: JPEG, PNG, GIF, WebP, or PDF');
            input.value = '';
            return;
        }
    }

    function setPrimary(attachmentId) {
        if (confirm('Set this attachment as primary?')) {
            // Submit form with action
            const form = document.querySelector('form');
            const action = document.createElement('input');
            action.type = 'hidden';
            action.name = 'action';
            action.value = 'set_primary_attachment';
            const id = document.createElement('input');
            id.type = 'hidden';
            id.name = 'attachment_id';
            id.value = attachmentId;
            form.appendChild(action);
            form.appendChild(id);
            form.submit();
        }
    }

    function deleteAttachment(attachmentId) {
        if (confirm('Delete this attachment?')) {
            // Submit form with action
            const form = document.querySelector('form');
            const action = document.createElement('input');
            action.type = 'hidden';
            action.name = 'action';
            action.value = 'delete_attachment';
            const id = document.createElement('input');
            id.type = 'hidden';
            id.name = 'attachment_id';
            id.value = attachmentId;
            form.appendChild(action);
            form.appendChild(id);
            form.submit();
        }
    }
</script>
