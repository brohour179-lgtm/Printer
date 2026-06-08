# Code Examples & Usage Patterns

## Table of Contents
1. [Print Activation](#1-print-activation)
2. [Attachment Management](#2-attachment-management)
3. [Controller Integration](#3-controller-integration)
4. [Database Queries](#4-database-queries)
5. [Frontend JavaScript](#5-frontend-javascript)

---

## 1. Print Activation

### Example 1.1: Creating a Printer with Print Active

```php
<?php
// In PrinterController.php

public function store() {
    $printerModel = new Printer($db);
    
    $printerData = [
        'code' => 'NEW-PRN-01',
        'name' => 'New Office Printer',
        'type' => 'HO',
        'branch_code' => 'HO',
        'branch_name' => 'Head Office',
        'location' => 'Reception',
        'ip' => '192.168.10.100',
        'status' => 'Online',
        'is_print_active' => isset($_POST['is_print_active']) ? 1 : 0  // ✨ From checkbox
    ];

    $result = $printerModel->create($printerData);
    
    if ($result['success']) {
        echo "Printer created with ID: " . $result['id'];
    }
}
```

### Example 1.2: Updating Printer (Retaining Print Status)

```php
<?php
// The key: if is_print_active is NOT in the data, it stays as is

public function update($code) {
    $printerModel = new Printer($db);
    
    // Get current printer
    $currentPrinter = $printerModel->find($code);
    // $currentPrinter['is_print_active'] = 1  // Currently active
    
    // User updates other fields but NOT the print active checkbox
    $updateData = [
        'code' => 'UPDATED-PRN-01',
        'name' => 'Updated Name',
        'type' => $currentPrinter['type'],
        'branch_code' => $currentPrinter['branch_code'],
        'location' => 'New Location',
        'ip' => '192.168.10.101',
        'status' => 'Online'
        // ✨ NOTE: is_print_active NOT included
    ];

    // In the update() method:
    // if (!isset($data['is_print_active'])) {
    //     $isPrintActive = $printer['is_print_active'];  // ✨ Keeps current value!
    // }
    
    $result = $printerModel->update($code, $updateData);
    // Result: Printer updated, is_print_active still = 1
}
```

### Example 1.3: Managing Print Status

```php
<?php
$printerModel = new Printer($db);

// Check if printer is active
if ($printerModel->isPrintActive('HO-PRN-01')) {
    echo "This printer is active for printing";
}

// Get only active printers
$activePrinters = $printerModel->getActivePrinters();
foreach ($activePrinters as $printer) {
    echo "Active: " . $printer['name'] . "\n";
}

// Set printer as active
$result = $printerModel->setPrintActive('HO-PRN-01', true);
if ($result['success']) {
    echo "Printer activated";
}

// Set printer as inactive
$result = $printerModel->setPrintActive('HO-PRN-01', false);
if ($result['success']) {
    echo "Printer deactivated";
}

// Get print configuration
$config = $printerModel->getPrintConfig('HO-PRN-01');
echo "Color Printing: " . ($config['color'] ?? false ? 'Yes' : 'No');

// Set print configuration
$printerModel->setPrintConfig('HO-PRN-01', [
    'color' => true,
    'duplex' => true,
    'default_tray' => 'tray1',
    'quality' => 'high'
]);
```

---

## 2. Attachment Management

### Example 2.1: Uploading an Attachment

```php
<?php
require_once 'app/models/PrinterAttachment.php';

$attachmentModel = new PrinterAttachment($db);

// Get printer first
$printer = $printerModel->find('HO-PRN-01');

if ($printer && isset($_FILES['attachment'])) {
    $result = $attachmentModel->upload(
        $printer['id'],
        $_FILES['attachment'],
        'Front view of the printer'  // Description
    );

    if ($result['success']) {
        echo "Attachment uploaded, ID: " . $result['id'];
        // First attachment automatically becomes primary
    } else {
        foreach ($result['errors'] as $error) {
            echo "Error: " . $error . "\n";
        }
    }
}
```

### Example 2.2: Retrieving Attachments

```php
<?php
$attachmentModel = new PrinterAttachment($db);
$printer = $printerModel->find('HO-PRN-01');

// Get all attachments for printer
$allAttachments = $attachmentModel->getByPrinterId($printer['id']);

foreach ($allAttachments as $attachment) {
    echo "Name: " . $attachment['attachment_name'] . "\n";
    echo "Size: " . PrinterAttachment::getFileSizeDisplay($attachment['file_size']) . "\n";
    echo "Type: " . $attachment['file_type'] . "\n";
    echo "Primary: " . ($attachment['is_primary'] ? 'Yes' : 'No') . "\n";
    echo "---\n";
}

// Get primary (cover) image
$primaryImage = $attachmentModel->getPrimaryImage($printer['id']);

if ($primaryImage) {
    echo "<img src='" . $primaryImage['file_path'] . "' alt='Primary'>";
}
```

### Example 2.3: Managing Primary Image

```php
<?php
$attachmentModel = new PrinterAttachment($db);

// Get attachment by ID
$attachment = $attachmentModel->getById(5);

if ($attachment) {
    // Set as primary
    $result = $attachmentModel->setPrimary($attachment['id']);
    
    if ($result['success']) {
        echo "Primary image updated!";
    }
}

// When deleted, next attachment auto becomes primary
$attachmentModel->delete($attachmentId);
```

### Example 2.4: Reordering Attachments

```php
<?php
$attachmentModel = new PrinterAttachment($db);
$printer = $printerModel->find('HO-PRN-01');

// User drags and reorders attachments
// New order: attachment_id 3, then 1, then 2
$newOrder = [3, 1, 2];

$result = $attachmentModel->reorder($printer['id'], $newOrder);

if ($result['success']) {
    echo "Attachments reordered";
    // Display order will now be: 3, 1, 2
}
```

### Example 2.5: Updating Description

```php
<?php
$attachmentModel = new PrinterAttachment($db);

$result = $attachmentModel->updateDescription(
    5,
    'Updated description for this printer photo'
);

if ($result['success']) {
    echo "Description updated";
}
```

---

## 3. Controller Integration

### Example 3.1: Complete Create/Update Flow

```php
<?php
// app/controllers/PrinterController.php

class PrinterController extends Controller {
    private function printerModel() {
        require_once __DIR__ . '/../models/Printer.php';
        return new Printer();
    }

    private function branchModel() {
        require_once __DIR__ . '/../models/Branch.php';
        return new Branch();
    }

    public function create() {
        Middleware::requireLogin();

        $this->view('printer/form_refactored', [
            'title' => 'Add Printer',
            'mode' => 'create',
            'printer' => [
                'code' => '',
                'name' => '',
                'type' => 'Branch',
                'branch_code' => '',
                'branch_name' => '',
                'location' => '',
                'ip' => '',
                'status' => 'Online',
                'is_print_active' => 1  // Default: active
            ],
            'attachments' => [],  // No attachments for new printer
            'branches' => $this->branchModel()->all(),
            'errors' => []
        ]);
    }

    public function store() {
        Middleware::requireLogin();
        $this->verifyPostToken();

        $normalizedPrinter = $this->printerModel()->normalizePrinter($_POST);
        $errors = $this->printerModel()->validatePrinter($normalizedPrinter);

        if (!empty($errors)) {
            $this->view('printer/form_refactored', [
                'title' => 'Add Printer',
                'mode' => 'create',
                'printer' => $normalizedPrinter,
                'attachments' => [],
                'branches' => $this->branchModel()->all(),
                'errors' => $errors
            ]);
            return;
        }

        $result = $this->printerModel()->create($normalizedPrinter);

        if ($result['success']) {
            $_SESSION['success'] = 'Printer created successfully!';
            $this->redirect('/printers');
        } else {
            $_SESSION['errors'] = $result['errors'];
            $this->redirect('/printer/new');
        }
    }

    public function edit($code) {
        Middleware::requireLogin();

        $printer = $this->printerModel()->find($code);
        if (!$printer) {
            $_SESSION['error'] = 'Printer not found';
            $this->redirect('/printers');
        }

        require_once __DIR__ . '/../models/PrinterAttachment.php';
        $attachmentModel = new PrinterAttachment();
        $attachments = $attachmentModel->getByPrinterId($printer['id']);

        $this->view('printer/form_refactored', [
            'title' => 'Edit Printer',
            'mode' => 'edit',
            'printer' => $printer,
            'attachments' => $attachments,
            'originalCode' => $code,
            'branches' => $this->branchModel()->all(),
            'errors' => $_SESSION['errors'] ?? []
        ]);

        unset($_SESSION['errors']);
    }

    public function update($code) {
        Middleware::requireLogin();
        $this->verifyPostToken();

        $originalCode = $_POST['original_code'] ?? $code;
        
        // Handle attachment operations
        if (isset($_POST['action'])) {
            $this->handleAttachmentAction($_POST['action'], $originalCode);
            return;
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

    private function handleAttachmentAction($action, $printerCode) {
        require_once __DIR__ . '/../models/PrinterAttachment.php';
        $attachmentModel = new PrinterAttachment();
        $printer = $this->printerModel()->find($printerCode);

        if (!$printer) {
            $_SESSION['error'] = 'Printer not found';
            $this->redirect('/printers');
        }

        switch ($action) {
            case 'upload_attachment':
                if (!empty($_FILES['new_attachment'])) {
                    $result = $attachmentModel->upload(
                        $printer['id'],
                        $_FILES['new_attachment'],
                        $_POST['attachment_description'] ?? ''
                    );
                    
                    if ($result['success']) {
                        $_SESSION['success'] = 'Attachment uploaded!';
                    } else {
                        $_SESSION['errors'] = $result['errors'];
                    }
                }
                break;

            case 'delete_attachment':
                $result = $attachmentModel->delete($_POST['attachment_id']);
                if ($result['success']) {
                    $_SESSION['success'] = 'Attachment deleted!';
                }
                break;

            case 'set_primary_attachment':
                $result = $attachmentModel->setPrimary($_POST['attachment_id']);
                if ($result['success']) {
                    $_SESSION['success'] = 'Primary image updated!';
                }
                break;
        }

        $this->redirect('/printer/edit/' . urlencode($printerCode));
    }
}
```

---

## 4. Database Queries

### Example 4.1: Raw SQL Examples

```sql
-- Get all active printers
SELECT * FROM printers WHERE is_print_active = 1;

-- Get printers for a branch with attachment count
SELECT 
    p.id, p.code, p.name, p.status,
    COUNT(pa.id) as attachment_count,
    MAX(CASE WHEN pa.is_primary = 1 THEN pa.file_path ELSE NULL END) as primary_image
FROM printers p
LEFT JOIN printer_attachments pa ON p.id = pa.printer_id
WHERE p.branch_code = 'BKK'
GROUP BY p.id;

-- Get printer with all its attachments
SELECT p.*, pa.* 
FROM printers p
LEFT JOIN printer_attachments pa ON p.id = pa.printer_id
WHERE p.code = 'HO-PRN-01'
ORDER BY pa.upload_order ASC;

-- Find printers that are offline AND inactive
SELECT * FROM printers 
WHERE status = 'Offline' AND is_print_active = 0;

-- Get attachment statistics
SELECT 
    p.code,
    COUNT(pa.id) as total_attachments,
    SUM(CASE WHEN pa.is_primary = 1 THEN 1 ELSE 0 END) as has_primary,
    SUM(pa.file_size) as total_size
FROM printers p
LEFT JOIN printer_attachments pa ON p.id = pa.printer_id
GROUP BY p.id;
```

### Example 4.2: Update Print Status

```php
<?php
// Mass update: deactivate all offline printers
$db->query('UPDATE printers SET is_print_active = 0 WHERE status = "Offline"');
$db->execute();
echo "Offline printers deactivated";

// Reactivate specific printer
$db->query('UPDATE printers SET is_print_active = 1 WHERE code = :code');
$db->bind(':code', 'HO-PRN-01');
$db->execute();
```

---

## 5. Frontend JavaScript

### Example 5.1: Attachment Dropdown Handler

```javascript
function handleAttachmentChange(select) {
    const attachmentId = select.value;
    const preview = document.getElementById('attachment_preview');
    const previewContent = document.getElementById('preview_content');

    if (!attachmentId) {
        preview.classList.add('hidden');
        return;
    }

    // Fetch attachment details via AJAX (optional)
    fetch(`/api/attachment/${attachmentId}`)
        .then(response => response.json())
        .then(data => {
            const option = select.options[select.selectedIndex];
            const fileType = option.dataset.type;

            if (fileType.startsWith('image/')) {
                previewContent.innerHTML = 
                    `<img src="${data.file_path}" alt="Preview">`;
            } else if (fileType === 'application/pdf') {
                previewContent.innerHTML = 
                    '<div class="file-icon"><i class="fas fa-file-pdf"></i></div><p>PDF Document</p>';
            } else {
                previewContent.innerHTML = 
                    '<div class="file-icon"><i class="fas fa-file"></i></div>';
            }

            preview.classList.remove('hidden');
        });
}
```

### Example 5.2: File Validation

```javascript
function validateAttachmentFile(input) {
    if (!input.files || input.files.length === 0) return;

    const file = input.files[0];
    const maxSize = 5 * 1024 * 1024; // 5MB
    const allowedTypes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp',
        'application/pdf'
    ];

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

    // Show file info
    console.log(`✓ Valid file: ${file.name} (${file.size} bytes)`);
}
```

### Example 5.3: Set Primary via AJAX

```javascript
function setPrimary(attachmentId) {
    if (!confirm('Set this as primary image?')) return;

    fetch('/api/attachment/set-primary', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': document.querySelector('[name="csrf_token"]').value
        },
        body: JSON.stringify({
            attachment_id: attachmentId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Primary image updated!');
            location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    });
}
```

---

## 6. Complete Print Activation Workflow

### Scenario: Update Printer While Retaining Print Status

```
1. Initial State
   └─ Printer: HO-PRN-01
      ├─ Name: Office Printer
      ├─ Status: Online
      └─ is_print_active: 1 (Active) ✓

2. User Edits Printer
   └─ Changes:
      ├─ Name: "Office Printer (Updated)"
      ├─ Location: "New Location"
      └─ (Does NOT touch Print Active checkbox)

3. Form Submission
   └─ POST Data:
      ├─ code: HO-PRN-01
      ├─ name: Office Printer (Updated)
      ├─ status: Online
      ├─ location: New Location
      └─ is_print_active: (MISSING - not in POST)

4. Controller Update
   └─ Calls: $printerModel->update('HO-PRN-01', $data)
      
5. Model Update Logic
   └─ if (!isset($data['is_print_active'])) {
        $isPrintActive = $printer['is_print_active'];  // Current: 1
      }

6. Database Update
   └─ UPDATE printers 
      SET name = 'Office Printer (Updated)',
          location = 'New Location',
          is_print_active = 1 ✓ (Retained!)
      WHERE code = 'HO-PRN-01'

7. Final State
   └─ Printer: HO-PRN-01
      ├─ Name: Office Printer (Updated) ✓
      ├─ Status: Online ✓
      ├─ Location: New Location ✓
      └─ is_print_active: 1 (Still Active!) ✓
```

---

**All Examples Ready for Implementation**  
**Status**: ✅ Complete Code Reference
