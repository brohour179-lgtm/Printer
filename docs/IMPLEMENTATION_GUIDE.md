# Complete Application Refactoring Guide

## Overview
This guide covers the complete refactoring of your printer management application with:
1. ✅ Print Activation Logic (retains state during updates)
2. ✅ UI Improvement with Attachment Dropdown
3. ✅ Normalized Database Schema

---

## Part 1: Database Changes

### Migration Applied
Run this migration to set up the database:
```bash
php migrate-add-print-activation.php
```

### New Columns Added to `printers` Table
```sql
ALTER TABLE printers 
ADD COLUMN is_print_active TINYINT(1) DEFAULT 1 AFTER status,
ADD COLUMN print_config JSON AFTER is_print_active,
ADD INDEX idx_print_active (is_print_active);
```

### New Tables Created

#### `printer_attachments` Table
Stores pictures and documents attached to printers.

```sql
CREATE TABLE printer_attachments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    printer_id INT NOT NULL,                          -- FK to printers.id
    attachment_name VARCHAR(255) NOT NULL,           -- Name for display
    file_path VARCHAR(500) NOT NULL,                 -- Relative path
    original_filename VARCHAR(255) NOT NULL,         -- Original file name
    file_size INT,                                   -- Size in bytes
    file_type VARCHAR(50),                           -- MIME type
    description VARCHAR(500),                        -- User notes
    upload_order INT DEFAULT 0,                      -- Display order
    is_primary TINYINT(1) DEFAULT 0,                -- Cover/Default image
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (printer_id) REFERENCES printers(id) ON DELETE CASCADE,
    INDEX idx_printer_id (printer_id),
    INDEX idx_is_primary (is_primary)
);
```

#### `print_jobs` Table (Optional - for tracking)
```sql
CREATE TABLE print_jobs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    printer_id INT NOT NULL,
    document_name VARCHAR(255),
    pages_count INT,
    status ENUM('Pending', 'Processing', 'Completed', 'Failed') DEFAULT 'Pending',
    created_by INT,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (printer_id) REFERENCES printers(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_printer_id (printer_id),
    INDEX idx_status (status)
);
```

---

## Part 2: Print Activation Logic

### Problem Solved
**Before**: When updating a printer, the `is_print_active` status would reset to default.
**After**: The status is retained during updates unless explicitly changed.

### How It Works

#### In the Model ([app/models/Printer.php](app/models/Printer.php))

```php
/**
 * Update printer - RETAINS Print Active Status if not explicitly changed
 */
public function update($code, $data) {
    $printer = $this->find($code);
    if (!$printer) {
        return ['success' => false, 'error' => 'Printer not found'];
    }

    // ... validation ...

    // ✨ KEY LOGIC: RETAIN PRINT ACTIVE STATE ✨
    // If is_print_active is not explicitly provided in the update, keep the current value
    if (!isset($data['is_print_active'])) {
        // Preserve existing state
        $isPrintActive = $printer['is_print_active'];
    } else {
        // Explicitly set if provided
        $isPrintActive = (int)(bool)$data['is_print_active'];
    }

    // Update with preserved state
    $this->db->query('UPDATE printers SET ... is_print_active = :is_print_active ...');
    $this->db->bind(':is_print_active', $isPrintActive);
    // ... execute ...
}
```

#### Key Methods in Printer Model

```php
// Set printer as active/inactive
$printer->setPrintActive('HO-PRN-01', true);

// Check if printer is active
if ($printer->isPrintActive('HO-PRN-01')) {
    // Printer is active
}

// Get only active printers
$activePrinters = $printer->getActivePrinters();

// Get/set print configuration
$config = $printer->getPrintConfig('HO-PRN-01');
$printer->setPrintConfig('HO-PRN-01', ['color' => true, 'duplex' => false]);
```

### Usage in Controller

```php
public function store() {
    // ... validation ...
    
    // Create printer
    $result = $this->printerModel()->create([
        'code' => $_POST['code'],
        'name' => $_POST['name'],
        'is_print_active' => isset($_POST['is_print_active']) ? 1 : 0,
        // ... other fields ...
    ]);
}

public function update($code) {
    // ... get form data ...
    
    // Update printer - print active status is retained!
    $result = $this->printerModel()->update($code, [
        'code' => $_POST['code'],
        'name' => $_POST['name'],
        // is_print_active NOT in data = keeps current value
        // is_print_active in data = updates to new value
        // ... other fields ...
    ]);
}
```

---

## Part 3: Attachment Management

### New Model: PrinterAttachment

**Location**: [app/models/PrinterAttachment.php](app/models/PrinterAttachment.php)

#### Key Methods

```php
$attachment = new PrinterAttachment($db);

// Upload attachment
$result = $attachment->upload($printerId, $_FILES['file'], 'My Description');
// Returns: ['success' => true, 'id' => 1]

// Get all attachments for printer
$attachments = $attachment->getByPrinterId($printerId);

// Get primary (cover) image
$primary = $attachment->getPrimaryImage($printerId);

// Set image as primary
$attachment->setPrimary($attachmentId);

// Delete attachment
$attachment->delete($attachmentId);

// Update description
$attachment->updateDescription($attachmentId, 'New description');

// Reorder attachments
$attachment->reorder($printerId, [3, 1, 2]); // New order: 3, 1, 2

// Delete all attachments for printer
$attachment->deleteByPrinterId($printerId);

// Get file size display
echo PrinterAttachment::getFileSizeDisplay(1024000); // "1000 KB"

// Get icon class for file type
$icon = PrinterAttachment::getFileIcon('image/png'); // "fa-image"
```

### Storage Structure
```
storage/uploads/printers/
├── HO-PRN-01/
│   ├── att_abc123.jpg
│   ├── att_def456.pdf
│   └── att_ghi789.png
├── BR-PRN-01/
│   └── att_jkl012.jpg
└── ...
```

### Allowed File Types
- Images: JPEG, PNG, GIF, WebP
- Documents: PDF
- Max Size: 5MB per file

---

## Part 4: Updated Form UI

### New Form Layout ([app/views/printer/form_refactored.php](app/views/printer/form_refactored.php))

The form now includes:

#### 1. Basic Information Section
- Printer Code
- Printer Name
- Type (HO/Branch)
- Branch Selection
- Location
- IP Address
- Status

#### 2. Print Settings Section
- **Print Active Checkbox** with:
  - Clear label explaining the feature
  - Help text about status retention
  - Info box in edit mode explaining persistence

#### 3. Attachments & Pictures Section (Edit Mode Only)
- **Dropdown Selector** to view attachments
- **Preview Area** showing selected image/file
- **Attachments Grid** showing all attachments with:
  - Thumbnail preview
  - Primary badge for default image
  - File name and size
  - Description
  - Actions (Set Primary, Delete)
- **Upload New Attachment** input with validation

### Form Features

#### Print Active Checkbox
```html
<label class="checkbox-label">
    <input type="checkbox" name="is_print_active" value="1" 
           <?php echo (!empty($printer['is_print_active']) || $mode === 'create') ? 'checked' : ''; ?>>
    <span class="checkbox-text">
        <strong>Activate Print Service</strong>
        <small>When checked, this printer will be active and available for print jobs...</small>
    </span>
</label>
```

#### Attachment Dropdown
```html
<select id="attachment_dropdown" class="attachment-select" onchange="handleAttachmentChange(this)">
    <option value="">-- Select an attachment --</option>
    <?php foreach ($attachments as $att): ?>
        <option value="<?php echo $att['id']; ?>">
            <?php echo $att['attachment_name']; ?>
            <?php if ($att['is_primary']) echo ' ⭐ (Primary)'; ?>
        </option>
    <?php endforeach; ?>
</select>
```

#### Attachment Grid
- Clean, organized layout
- Responsive grid (auto-fill, min 150px columns)
- Visual indicators for primary image
- Quick action buttons
- File size display

---

## Part 5: Controller Integration

### Updated PrinterController Methods

```php
public function store() {
    Middleware::requireLogin();
    $this->verifyPostToken();

    $normalizedPrinter = $this->printerModel()->normalizePrinter($_POST);
    $errors = $this->printerModel()->validatePrinter($normalizedPrinter);

    if (!empty($errors)) {
        // ... show form with errors ...
        return;
    }

    // Create printer
    $result = $this->printerModel()->create($normalizedPrinter);
    
    if ($result['success']) {
        $_SESSION['success'] = 'Printer created successfully!';
        $this->redirect('/printers');
    } else {
        // ... handle error ...
    }
}

public function edit($code) {
    Middleware::requireLogin();
    
    $printer = $this->printerModel()->find($code);
    if (!$printer) {
        $this->redirect('/printers');
    }

    // Get attachments
    require_once __DIR__ . '/../models/PrinterAttachment.php';
    $attachment = new PrinterAttachment();
    $attachments = $attachment->getByPrinterId($printer['id']);

    $this->view('printer/form_refactored', [
        'title' => 'Edit Printer',
        'mode' => 'edit',
        'printer' => $printer,
        'attachments' => $attachments,
        'branches' => $this->branchModel()->all(),
        'errors' => [],
    ]);
}

public function update($code) {
    Middleware::requireLogin();
    $this->verifyPostToken();

    $originalCode = $_POST['original_code'] ?? $code;
    
    // Handle attachment operations first
    if (isset($_POST['action'])) {
        require_once __DIR__ . '/../models/PrinterAttachment.php';
        $attachment = new PrinterAttachment();
        
        if ($_POST['action'] === 'upload_attachment' && !empty($_FILES['new_attachment'])) {
            $result = $attachment->upload($printer['id'], $_FILES['new_attachment'], $_POST['attachment_description'] ?? '');
            if ($result['success']) {
                $_SESSION['success'] = 'Attachment uploaded successfully!';
            } else {
                $_SESSION['errors'] = $result['errors'];
            }
            $this->redirect('/printer/edit/' . urlencode($originalCode));
        }
        
        if ($_POST['action'] === 'delete_attachment') {
            $attachment->delete($_POST['attachment_id']);
            $_SESSION['success'] = 'Attachment deleted successfully!';
            $this->redirect('/printer/edit/' . urlencode($originalCode));
        }
        
        if ($_POST['action'] === 'set_primary_attachment') {
            $attachment->setPrimary($_POST['attachment_id']);
            $_SESSION['success'] = 'Primary attachment updated!';
            $this->redirect('/printer/edit/' . urlencode($originalCode));
        }
    }

    // Main printer update
    $normalizedPrinter = $this->printerModel()->normalizePrinter($_POST);
    $errors = $this->printerModel()->validatePrinter($normalizedPrinter, $originalCode);

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $this->redirect('/printer/edit/' . urlencode($originalCode));
    }

    // ✨ Print active state is retained here!
    $result = $this->printerModel()->update($originalCode, $normalizedPrinter);
    
    if ($result['success']) {
        $_SESSION['success'] = 'Printer updated successfully!';
        $this->redirect('/printers');
    } else {
        $_SESSION['errors'] = [$result['error']];
        $this->redirect('/printer/edit/' . urlencode($originalCode));
    }
}
```

---

## Part 6: Database Relationships

### ER Diagram

```
┌──────────────────┐
│    branches      │
├──────────────────┤
│ id (PK)          │
│ code (UNIQUE)    │
│ name             │
└────────┬─────────┘
         │ 1:N
         │
┌────────▼──────────────────────┐
│       printers                 │
├────────────────────────────────┤
│ id (PK)                        │
│ code (UNIQUE)                  │
│ branch_code (FK)               │
│ is_print_active ✨             │
│ print_config (JSON) ✨         │
└────────┬──────────────────────┘
         │ 1:N
         │
┌────────▼──────────────────────────┐
│  printer_attachments ✨           │
├────────────────────────────────────┤
│ id (PK)                            │
│ printer_id (FK)                    │
│ attachment_name                    │
│ file_path                          │
│ file_type                          │
│ is_primary                         │
└────────────────────────────────────┘
```

### Relationships

| Relationship | From | To | Type | Cascade |
|---|---|---|---|---|
| **Branches to Printers** | branches.id | printers.branch_code | 1:N | DELETE CASCADE |
| **Printers to Attachments** | printers.id | printer_attachments.printer_id | 1:N | DELETE CASCADE |

---

## Part 7: Implementation Checklist

- [ ] Run migration script: `php migrate-add-print-activation.php`
- [ ] Create upload directory: `mkdir -p storage/uploads/printers && chmod 755 storage/uploads/printers`
- [ ] Copy new Attachment model to `app/models/PrinterAttachment.php`
- [ ] Update Printer model with new methods
- [ ] Replace form view with new version
- [ ] Update PrinterController with attachment handling
- [ ] Test printer creation with print activation
- [ ] Test printer update (verify print active state is retained)
- [ ] Test attachment upload
- [ ] Test dropdown functionality
- [ ] Verify primary image selection works
- [ ] Test file deletion
- [ ] Check database relationships

---

## Part 8: Key Features Summary

### ✨ Print Activation Logic

**Problem**: Status resets during updates
**Solution**: Database value persists; only updates if explicitly changed in form

```php
// Before update
$printer['is_print_active'] = 1; // Active

// User updates printer (but doesn't touch print active checkbox)
$data = ['code' => '...', 'name' => '...'];  // No is_print_active key

// After update
$printer['is_print_active'] = 1; // ✅ Still active!
```

### ✨ Attachment Dropdown UI

**Problem**: All images displayed cluttered
**Solution**: Clean dropdown with preview

```
User clicks dropdown → Selects attachment → Preview shows image → 
Can set as primary or delete
```

### ✨ Normalized Schema

**Problem**: Mixed storage approaches
**Solution**: Unified MySQL structure with proper relationships

```
All data (users, branches, printers, attachments) → MySQL
Foreign keys → Data integrity
Indexes → Performance
```

---

## Part 9: Troubleshooting

### Attachment Upload Fails
```
Issue: File not uploading
Check:
1. Upload directory exists: storage/uploads/printers/
2. Directory permissions: chmod 755
3. File size < 5MB
4. MIME type in allowed list
```

### Print Active Not Retained
```
Issue: Status resets during update
Check:
1. Form doesn't include is_print_active field
2. Controller passes data correctly
3. Model update() checks isset()
```

### Dropdown Not Working
```
Issue: Attachment selector not functional
Check:
1. JavaScript included in form
2. Attachments exist for printer
3. Browser console for JS errors
```

---

## Part 10: Best Practices

1. **Always Load Attachments in Edit Mode**
   ```php
   $attachment = new PrinterAttachment($db);
   $attachments = $attachment->getByPrinterId($printer['id']);
   ```

2. **Validate Files on Upload**
   ```php
   - Check MIME type
   - Check file size
   - Check extension
   ```

3. **Set Primary Image Automatically**
   - First uploaded image becomes primary
   - One primary per printer
   - Auto-reassign if primary is deleted

4. **Clean Up on Delete**
   ```php
   - Delete printer → Delete all attachments
   - Delete attachment → Reassign primary if needed
   ```

5. **Index Frequently Searched Columns**
   - is_print_active (for filtering)
   - printer_id (for attachment queries)

---

**Status**: ✅ Complete Implementation Guide  
**Last Updated**: May 26, 2026
