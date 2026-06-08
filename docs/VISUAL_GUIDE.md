# Visual Architecture & Flow Diagrams

## 1. Print Activation Logic Flow

### Update Flow - Retaining State

```
┌─────────────────────────────────────────────────────────────────┐
│ PRINTER UPDATE - RETAINING PRINT ACTIVE STATUS                 │
└─────────────────────────────────────────────────────────────────┘

INITIAL STATE
┌──────────────────┐
│ Printer: HO-PRN-01
│ ✓ Print Active
│ Name: Office Printer
└──────────────────┘
         │
         ▼
    USER EDITS
    (Changes location, name, etc)
    (DOES NOT change Print Active checkbox)
         │
         ▼
    FORM SUBMISSION
┌──────────────────────┐
│ POST Data:          │
│ - code             │
│ - name (changed)   │
│ - location (new)   │
│ - status           │
│ - branch_code      │
│ ❌ NO is_print_active key
└──────────────────────┘
         │
         ▼
    CONTROLLER
┌──────────────────────┐
│ $printerModel->     │
│ update($code, $data)│
└──────────────────────┘
         │
         ▼
    MODEL UPDATE LOGIC
┌─────────────────────────────────┐
│ if (!isset($data[               │
│   'is_print_active'])) {        │
│   // Keep current value ✓        │
│   $isPrintActive = $printer[    │
│     'is_print_active'];         │
│ } else {                         │
│   // Update if explicitly set   │
│   $isPrintActive = (int)(bool)  │
│     $data['is_print_active'];   │
│ }                               │
└─────────────────────────────────┘
         │
         ▼
    DATABASE UPDATE
    UPDATE printers
    SET name = 'new name',
        location = 'new location',
        is_print_active = 1 ✓ RETAINED
    WHERE code = 'HO-PRN-01'
         │
         ▼
    FINAL STATE
┌──────────────────┐
│ Printer: HO-PRN-01
│ ✓ Print Active (RETAINED!)
│ Name: Office Printer (Updated)
│ Location: New Location
└──────────────────┘
```

---

## 2. Attachment Dropdown UI Flow

```
┌──────────────────────────────────────────────────────────────┐
│ ATTACHMENT MANAGEMENT - UI FLOW                              │
└──────────────────────────────────────────────────────────────┘

PRINTER EDIT PAGE
┌──────────────────────────────────┐
│ Attachments Section              │
├──────────────────────────────────┤
│                                  │
│ Select Image/Attachment:         │
│ ┌────────────────────────────┐  │
│ │ -- Select an attachment ▼ │  │ ◄── DROPDOWN (CLEAN!)
│ ├────────────────────────────┤  │
│ │ Front View ⭐ (Primary)    │  │
│ │ Side View                  │  │
│ │ Label View                 │  │
│ └────────────────────────────┘  │
│          ▲                       │
│          │                       │
│      USER CLICKS                 │
│          │                       │
│          ▼                       │
│ ┌─ PREVIEW AREA ────────────┐  │
│ │                            │  │
│ │  [  SELECTED IMAGE  ]      │  │ ◄── PREVIEW
│ │                            │  │
│ │  Size: 1.2 MB             │  │
│ │  Format: JPEG             │  │
│ │                            │  │
│ └────────────────────────────┘  │
│                                  │
│ All Attachments:                 │
│ ┌──┐ ┌──┐ ┌──┐ ┌──┐            │
│ │ ⭐ │ │  │ │  │ │  │            │ ◄── ATTACHMENT GRID
│ │F │ │S │ │L │ │  │            │     (not cluttered!)
│ │V │ │V │ │V │ │  │            │
│ └──┘ └──┘ └──┘ └──┘            │
│                                  │
│ Upload New: [Choose File] [Add] │
│                                  │
└──────────────────────────────────┘
```

---

## 3. Database Schema Relationships

```
┌─────────────────────────────────────────────────────────────┐
│ DATABASE RELATIONSHIPS - ONE TO MANY                        │
└─────────────────────────────────────────────────────────────┘

BRANCHES TABLE                    PRINTERS TABLE
┌──────────────────┐             ┌──────────────────┐
│ id (PK)          │             │ id (PK)          │
│ code (UNIQUE)    │─────────────▶│ branch_code (FK) │
│ name             │ 1:N         │ is_print_active ✨│
│ location         │             │ print_config ✨  │
└──────────────────┘             └────────┬─────────┘
                                          │ 1:N
                          PRINTER_ATTACHMENTS TABLE ✨
                          ┌──────────────────┐
                          │ id (PK)          │
                          │ printer_id (FK)  │
                          │ attachment_name  │
                          │ file_path        │
                          │ is_primary       │
                          │ upload_order     │
                          └──────────────────┘

Example Data Flow:
─────────────────

Branches:
BKK ─┐
CNX ─┼─────┬───────────┬──────────────┬────────────┐
HKT ─┤     │           │              │            │
     │  Printers:      │              │            │
     │  HO-PRN-01 ◄────┘              │            │
     │  BR-PRN-01 ◄────────────┐      │            │
     │  BR-PRN-02 ◄────────────┤      │            │
     │  BR-PRN-03 ◄────────────┘      │            │
     │                             Attachments:    │
     │                             front.jpg ◄────┘
     │                             side.jpg ◄──────┘
     │                             label.pdf ◄─────┘
     │
     └─ Printers in Branch: 3
```

---

## 4. File Upload & Storage Flow

```
┌────────────────────────────────────────────────────────────┐
│ FILE UPLOAD & STORAGE FLOW                                 │
└────────────────────────────────────────────────────────────┘

USER ACTION
   │
   ├─ Click "Upload Attachment"
   │
   ▼
SELECT FILE
   │
   ├─ File: printer_photo.jpg (1.2 MB)
   │
   ▼
BROWSER VALIDATION (JS)
   │
   ├─ Check size: 1.2 MB < 5 MB ✓
   ├─ Check type: image/jpeg in allowed ✓
   │
   ▼
SUBMIT FORM (POST)
   │
   ├─ $_FILES['new_attachment'] ← File data
   ├─ attachment_description ← Optional text
   │
   ▼
SERVER VALIDATION (PHP)
   │
   ├─ Check MIME type: finfo_file() ✓
   ├─ Check size again: 1.2 MB < 5 MB ✓
   ├─ Check printer exists ✓
   │
   ▼
GENERATE UNIQUE NAME
   │
   ├─ uniqid('att_') = att_abc123def
   ├─ Extension = jpg
   ├─ Final name = att_abc123def.jpg
   │
   ▼
CREATE DIRECTORY
   │
   ├─ storage/uploads/printers/HO-PRN-01/
   │
   ▼
MOVE FILE
   │
   ├─ move_uploaded_file(tmp, storage/uploads/printers/HO-PRN-01/att_abc123def.jpg)
   │
   ▼
INSERT INTO DATABASE
   │
   ├─ printer_id: 5
   ├─ attachment_name: printer_photo
   ├─ file_path: uploads/printers/HO-PRN-01/att_abc123def.jpg
   ├─ file_type: image/jpeg
   ├─ file_size: 1258291
   ├─ is_primary: 1 (first image)
   │
   ▼
SUCCESS
   │
   ├─ File stored physically
   ├─ Database record created
   ├─ Dropdown updated
   ├─ Preview available
```

---

## 5. Attachment Management Actions

```
┌────────────────────────────────────────────────────────┐
│ ATTACHMENT LIFECYCLE - ALL POSSIBLE ACTIONS            │
└────────────────────────────────────────────────────────┘

1. UPLOAD
   ┌──────────────┐
   │   User File  │
   └──────┬───────┘
          │
          ▼
   ┌──────────────────────┐
   │ New Attachment       │
   │ - Auto-primary (1st) │
   │ - Added to DB        │
   │ - Shows in dropdown  │
   └──────────────────────┘

2. SELECT FROM DROPDOWN
   ┌──────────────┐
   │  Dropdown    │
   │  (Select ▼)  │
   └──────┬───────┘
          │
          ▼
   ┌──────────────────────┐
   │ Preview Shows        │
   │ - Thumbnail/icon     │
   │ - File metadata      │
   │ - Description        │
   └──────────────────────┘

3. SET AS PRIMARY
   ┌──────────────┐
   │ Click ⭐     │
   └──────┬───────┘
          │
          ▼
   ┌──────────────────────┐
   │ Update Database      │
   │ - Old primary = 0    │
   │ - New primary = 1    │
   │ - Dropdown updated   │
   └──────────────────────┘

4. DELETE
   ┌──────────────┐
   │ Click 🗑️      │
   └──────┬───────┘
          │
          ▼
   ┌──────────────────────┐
   │ Delete File + DB     │
   │ - File removed       │
   │ - Record deleted     │
   │ - If primary, next   │
   │   becomes primary    │
   └──────────────────────┘

5. REORDER
   ┌──────────────┐
   │ Drag & Drop  │
   │ (Future)     │
   └──────┬───────┘
          │
          ▼
   ┌──────────────────────┐
   │ Update Order         │
   │ - Save new sequence  │
   │ - Display updates    │
   └──────────────────────┘
```

---

## 6. Data Flow: Create vs Update

```
┌─────────────────────────────────────────────────────────┐
│ PRINT ACTIVE: CREATE vs UPDATE COMPARISON              │
└─────────────────────────────────────────────────────────┘

CREATE (NEW PRINTER)
────────────────────

Form Submission:
  └─ is_print_active checkbox checked?
     
If CHECKED:
  POST data: is_print_active = "1"
  Model: $isPrintActive = 1
  Database: INSERT ... is_print_active = 1
  Result: ✓ Active printer created

If UNCHECKED:
  POST data: (no is_print_active key)
  Model: isset() returns false → DEFAULT = 1
  Database: INSERT ... is_print_active = 1
  Result: ✓ Active by default


UPDATE (EXISTING PRINTER)
──────────────────────────

Current State: is_print_active = 1 (Active)

User edits BUT doesn't change checkbox:
  POST data: (no is_print_active key)
  Model: isset() returns false → USE CURRENT = 1
  Database: UPDATE ... is_print_active = 1
  Result: ✓ RETAINED - Still active!

User explicitly checks checkbox:
  POST data: is_print_active = "1"
  Model: isset() returns true → USE VALUE = 1
  Database: UPDATE ... is_print_active = 1
  Result: ✓ Explicitly set to active

User explicitly unchecks checkbox:
  POST data: (no is_print_active key)
  Model: isset() returns false → USE CURRENT = 1
  Database: UPDATE ... is_print_active = 1
  Result: ✓ RETAINED - Still active!
  
  ⚠️  Issue: Cannot deactivate by unchecking!
  
  Fix: Add hidden field before checkbox
  <input type="hidden" name="is_print_active" value="0">
  <input type="checkbox" name="is_print_active" value="1">
  
  Then:
  POST data: is_print_active = "0" (from hidden)
  If checkbox checked: is_print_active = "1" (overrides)
  If checkbox unchecked: is_print_active = "0" (hidden value)
  Model works correctly!
```

---

## 7. Complete Request Flow

```
┌───────────────────────────────────────────────────────┐
│ COMPLETE REQUEST FLOW: CREATE NEW PRINTER            │
└───────────────────────────────────────────────────────┘

1. USER REQUEST
   GET /printer/new
   │
   ├─ PrinterController::create()
   ├─ Load printerModel()->all()
   ├─ Load branchModel()->all()
   ├─ Render form_refactored.php
   │
   └─ Browser: Form displayed
      - Code input
      - Name input
      - Print Active checkbox ✓ checked
      - No attachments (new printer)

2. USER FILLS FORM
   ├─ Code: NEW-PRN-01
   ├─ Name: New Printer
   ├─ Print Active: ✓ CHECKED
   ├─ (Other fields...)
   │
   └─ Click "Add Printer" button

3. FORM SUBMISSION
   POST /printer/new
   │
   ├─ CSRF token validation ✓
   ├─ All fields present ✓
   ├─ is_print_active = "1" ✓
   │
   └─ PrinterController::store()

4. CONTROLLER PROCESSING
   ├─ normalize: Convert data
   ├─ validate: Check all fields
   ├─ printerModel->create(data) with is_print_active
   │
   └─ If success:
      ├─ $_SESSION['success'] = 'Created!'
      ├─ redirect('/printers')
      │
      └─ If fail:
         ├─ $_SESSION['errors'] = [...]
         ├─ redirect back to form

5. DATABASE OPERATION
   INSERT INTO printers (
     code, name, type, branch_code,
     branch_name, location, ip, status,
     is_print_active ✓
   )
   VALUES (...)

6. RESPONSE
   ├─ Redirect to /printers
   ├─ Display success message
   ├─ Printer visible in list
   ├─ Status: "Online" ✓
   ├─ Print Active: ✓ CHECKED
```

---

## 8. Implementation Priority & Timeline

```
PRIORITY LEVELS
═════════════════════════════════════════════════════════

PHASE 1: CRITICAL (0-30 min)
├─ ✅ Run migration script
├─ ✅ Create upload directory
├─ ✅ Copy models
└─ ✅ Update form view

PHASE 2: IMPORTANT (30-60 min)
├─ Update controller
├─ Test print activation
├─ Test attachment upload
└─ Test dropdown UI

PHASE 3: NICE-TO-HAVE (60-90 min)
├─ Optimize images
├─ Add advanced filtering
├─ Analytics/statistics
└─ User documentation

QUICK START
═════════════════════════════════════════════════════════

1. php migrate-add-print-activation.php
2. mkdir -p storage/uploads/printers && chmod 755 storage/uploads/printers
3. Review and copy models if needed
4. Copy form_refactored.php → form.php
5. Test!
```

---

## 9. Architecture Overview

```
┌─────────────────────────────────────────────────────────┐
│ LAYERED ARCHITECTURE                                    │
└─────────────────────────────────────────────────────────┘

PRESENTATION LAYER (Views)
┌────────────────────────────────┐
│ form_refactored.php            │
│ ├─ Printer fields              │
│ ├─ Print active checkbox ✨    │
│ ├─ Attachment dropdown ✨      │
│ └─ Upload form                 │
└────────────┬───────────────────┘
             │ Data binding
             ▼
BUSINESS LOGIC LAYER (Controllers)
┌────────────────────────────────┐
│ PrinterController              │
│ ├─ create()                    │
│ ├─ store() ← Handles uploads   │
│ ├─ edit()                      │
│ ├─ update() ← Retains state ✨│
│ └─ methods...                  │
└────────────┬───────────────────┘
             │ Model calls
             ▼
MODEL LAYER (Data Access)
┌────────────────────────────────┐
│ Printer.php                    │
│ ├─ CRUD operations             │
│ ├─ isPrintActive() ✨         │
│ ├─ setPrintActive() ✨        │
│ └─ methods...                  │
│                                │
│ PrinterAttachment.php ✨       │
│ ├─ upload()                    │
│ ├─ delete()                    │
│ ├─ setPrimary()                │
│ └─ methods...                  │
└────────────┬───────────────────┘
             │ SQL queries
             ▼
DATABASE LAYER (MySQL)
┌────────────────────────────────┐
│ printers                       │
│ ├─ id, code, name              │
│ ├─ is_print_active ✨         │
│ └─ ...                         │
│                                │
│ printer_attachments ✨         │
│ ├─ id, printer_id (FK)         │
│ ├─ attachment_name, file_path  │
│ └─ ...                         │
└────────────────────────────────┘

FILE SYSTEM LAYER
┌────────────────────────────────┐
│ storage/uploads/printers/      │
│ ├─ HO-PRN-01/                  │
│ │  ├─ att_123.jpg              │
│ │  └─ att_456.pdf              │
│ └─ BR-PRN-01/                  │
│    └─ att_789.jpg              │
└────────────────────────────────┘
```

---

**Visual Guide Complete** ✅  
**All diagrams provided above** ✅  
**Ready for implementation** ✅
