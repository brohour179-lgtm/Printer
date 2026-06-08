<main class="printer-page min-h-screen py-8">
    <div class="app-content max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Printer Management</div>
        <div class="page-heading">
            <div>
                <h1><?php echo $mode === 'edit' ? 'Edit Printer' : 'Add Printer'; ?></h1>
                <p><?php echo $mode === 'edit' ? 'Update printer details.' : 'Create a new printer record.'; ?></p>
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
                        <h2>Printer Form</h2>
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

            <form method="POST" action="<?php echo $mode === 'edit' ? APP_URL . '/printer/edit/' . urlencode($originalCode ?? $printer['code']) : APP_URL . '/printer/new'; ?>" class="printer-form" enctype="multipart/form-data">
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::generateCSRFToken(); ?>">
                <input type="hidden" name="original_code" value="<?php echo Security::escapeHTML($originalCode ?? $printer['code']); ?>">
                <input type="hidden" name="return_url" value="<?php echo Security::escapeHTML($_GET['return'] ?? ($_SERVER['HTTP_REFERER'] ?? '/printers')); ?>">

                <label>
                    <span>Printer Code</span>
                    <input type="text" name="code" value="<?php echo Security::escapeHTML($printer['code']); ?>" placeholder="001-OLP" required>
                </label>

                <label>
                    <span>Printer Name</span>
                    <input type="text" name="name" value="<?php echo Security::escapeHTML($printer['name']); ?>" placeholder="Branch Office Printer" required>
                </label>

                <label>
                    <span>Type</span>
                    <select name="type" required>
                        <option value="HO" <?php echo $printer['type'] === 'HO' ? 'selected' : ''; ?>>HO</option>
                        <option value="Branch" <?php echo $printer['type'] === 'Branch' ? 'selected' : ''; ?>>Branch</option>
                    </select>
                </label>

                <label>
                    <span>Branch</span>
                    <select name="branch_code">
                        <option value="">Head Office / Select Branch</option>
                        <?php foreach ($branches as $branch): ?>
                            <option value="<?php echo Security::escapeHTML($branch['code']); ?>" <?php echo $printer['branch_code'] === $branch['code'] ? 'selected' : ''; ?>>
                                <?php echo Security::escapeHTML($branch['code'] . ' - ' . $branch['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>
                    <span>Location</span>
                    <input type="text" name="location" value="<?php echo Security::escapeHTML($printer['location']); ?>" placeholder="Service Desk" required>
                </label>

                <label>
                    <span>IP Address</span>
                    <input type="text" name="ip" value="<?php echo Security::escapeHTML($printer['ip']); ?>" placeholder="192.168.10.21" required>
                </label>

                <label>
                    <span>Status</span>
                    <select name="status" required>
                        <?php foreach (['Online', 'Offline', 'Maintenance'] as $status): ?>
                            <option value="<?php echo $status; ?>" <?php echo $printer['status'] === $status ? 'selected' : ''; ?>>
                                <?php echo $status; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <div class="full-span print-toggle">
                    <input type="hidden" name="is_print_active" value="0">
                    <label class="toggle-label">
                        <input type="checkbox" name="is_print_active" value="1" <?php echo !empty($printer['is_print_active']) || $mode === 'create' ? 'checked' : ''; ?>>
                        <span>
                            <strong>Active Print</strong>
                            <small>Keep this printer available for print jobs. Existing state is retained on updates unless this control is changed.</small>
                        </span>
                    </label>
                </div>

                <?php if ($mode === 'edit'): ?>
                    <section class="full-span attachment-section">
                        <div class="attachment-heading">
                            <div>
                                <h3>Pictures & Attachments</h3>
                                <p>Select one attachment from the dropdown instead of showing every image at once.</p>
                            </div>
                            <span><?php echo count($attachments ?? []); ?> file<?php echo count($attachments ?? []) === 1 ? '' : 's'; ?></span>
                        </div>

                        <?php if (!empty($attachments)): ?>
                            <label class="attachment-picker">
                                <span>Choose Attachment</span>
                                <select id="attachment-select">
                                    <option value="">Select a picture or document</option>
                                    <?php foreach ($attachments as $attachment): ?>
                                        <?php $attachmentUrl = APP_URL . '/printer/attachment/' . Security::routeToken((string) $attachment['id']); ?>
                                        <option
                                            value="<?php echo Security::escapeHTML($attachmentUrl); ?>"
                                            data-name="<?php echo Security::escapeHTML($attachment['attachment_name']); ?>"
                                            data-type="<?php echo Security::escapeHTML($attachment['file_type']); ?>"
                                            data-size="<?php echo Security::escapeHTML(PrinterAttachment::getFileSizeDisplay((int) $attachment['file_size'])); ?>"
                                            data-description="<?php echo Security::escapeHTML($attachment['description'] ?? ''); ?>"
                                            data-id="<?php echo (int) $attachment['id']; ?>"
                                        >
                                            <?php echo Security::escapeHTML($attachment['attachment_name'] . (!empty($attachment['is_primary']) ? ' (Primary)' : '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>

                            <div id="attachment-preview" class="attachment-preview is-empty">
                                <div class="attachment-empty">
                                    <i class="fas fa-image"></i>
                                    <span>Select an attachment to preview it here.</span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="attachment-preview is-empty">
                                <div class="attachment-empty">
                                    <i class="fas fa-folder-open"></i>
                                    <span>No pictures or documents have been uploaded yet.</span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="attachment-upload">
                            <label>
                                <span>Upload New Attachment</span>
                                <input type="file" name="new_attachment" accept="image/*,.pdf">
                            </label>
                            <label>
                                <span>Description</span>
                                <input type="text" name="attachment_description" placeholder="Optional note">
                            </label>
                            <button type="submit" name="action" value="upload_attachment" class="secondary-button">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Upload</span>
                            </button>
                        </div>
                    </section>
                <?php endif; ?>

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
