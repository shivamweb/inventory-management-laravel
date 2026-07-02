# Manual Test Steps — Inventory Management (with worked example)

This guide walks a tester through the full app with **concrete values**. Every step lists the exact input to enter and the exact result you should see. Follow the steps in order — later steps depend on earlier data.

## Prerequisites

| # | Action | Expected result |
|---|--------|-----------------|
| P1 | Start XAMPP → click **Start** next to MySQL. | MySQL status turns green (running on `127.0.0.1:3306`). |
| P2 | Open a terminal: `cd c:\xampp\htdocs\inventory-management` then run `php artisan serve`. | Console prints `INFO  Server running on [http://127.0.0.1:8000]`. |
| P3 | Open `http://127.0.0.1:8000` in a browser. | URL becomes `http://127.0.0.1:8000/manage`. Table shows "No materials yet. Add a category first, then a material." |

---

## Section 1 — Category CRUD

### 1.1 Display (empty)
- **Do:** Click **Categories** in the top nav.
- **See:** Heading "Categories". Table with columns `ID | Name | Actions`. Message "No categories yet."

### 1.2 Add — validation (empty name)
- **Do:** Click **+ Add Category**. Leave Name blank. Click **Save**.
- **See:** Red error box:
  > Please fix the following:
  > * The name field is required.
- URL stays at `/categories/create`.

### 1.3 Add — success (Raw material)
- **Do:** Enter Name = `Raw material`. Click **Save**.
- **See:**
  - URL redirects to `/categories`.
  - Green banner: `Category added.`
  - Table row: `ID = 1 | Name = Raw material | Edit | Delete`.

### 1.4 Add — duplicate name blocked
- **Do:** Click **+ Add Category**. Enter Name = `Raw material` again. Click **Save**.
- **See:** Red error box:
  > * The name has already been taken.

### 1.5 Add — three more categories
Add each of these one by one:

| Input Name       | Expected ID | Expected list order after |
|------------------|-------------|---------------------------|
| `Finish goods`   | 2           | Finish goods, Machines, Raw material, Spares (once step complete) |
| `Spares`         | 3           |                          |
| `Machines`       | 4           |                          |

After all four are added, the list shows **4 rows** sorted alphabetically:
```
2 | Finish goods | Edit Delete
4 | Machines     | Edit Delete
1 | Raw material | Edit Delete
3 | Spares       | Edit Delete
```

### 1.6 Update — rename `Machines` → `Machinery`
- **Do:** On the `Machines` row, click **Edit**. Change Name to `Machinery`. Click **Save**.
- **See:** Green banner `Category updated.` Row 4 now reads `Machinery`.

### 1.7 Delete — soft delete `Machinery`
- **Do:** On the `Machinery` row, click **Delete**. Confirm the browser prompt "Delete this category?" → **OK**.
- **See:** Green banner `Category deleted.` Row disappears. List shows 3 categories.

### 1.8 SQL verification of soft delete
- **Do:** In a terminal: `mysql -u root inventory_management -e "SELECT id, name, deleted_at FROM categories;"`
- **See:**
```
id  name          deleted_at
1   Raw material  NULL
2   Finish goods  NULL
3   Spares        NULL
4   Machinery     2026-07-02 14:05:22   ← non-NULL, still in the DB
```

---

## Section 2 — Material CRUD

Assumes the 3 remaining categories from Section 1: `Raw material` (id=1), `Finish goods` (id=2), `Spares` (id=3).

### 2.1 Display (empty)
- **Do:** Click **Materials** in the top nav.
- **See:** Empty list, message "No materials yet."

### 2.2 Add — required field validation
- **Do:** Click **+ Add Material**. Submit the form empty.
- **See:** Red error box lists 3 errors:
  > * The category id field is required.
  > * The name field is required.
  > * The opening balance field is required.

### 2.3 Add — alphanumeric rule on name
- **Do:** Category = `Raw material`, Name = `Steel Rod@10mm`, Opening Balance = `100`. Click **Save**.
- **See:**
  > * Material name must be alphanumeric (letters, digits and spaces only).
- (The `@` character is rejected.)

### 2.4 Add — 2-decimal rule on opening balance
- **Do:** Change Name to `Steel Rod 10mm`, Opening Balance = `100.555`. Click **Save**.
- **See:**
  > * Opening balance must have at most 2 digits after the decimal point.

### 2.5 Add — success (M-1: Steel Rod 10mm)
- **Do:** Set Opening Balance = `100.50`. Click **Save**.
- **See:**
  - URL → `/materials`. Banner `Material added.`
  - Table row: `Material ID = 1 | Category = Raw material | Name = Steel Rod 10mm | Opening Balance = 100.50 | Edit Delete`.

### 2.6 Add — two more materials
Add each in turn:

| Category      | Name            | Opening Balance | Expected Material ID |
|---------------|-----------------|-----------------|----------------------|
| Finish goods  | `Widget A1`     | `50.25`         | 2                    |
| Spares        | `Bearing 6205`  | `20.00`         | 3                    |

After all three, the Materials list shows **3 rows** with IDs 1, 2, 3.

### 2.7 Update — change `Widget A1` opening balance
- **Do:** On `Widget A1`, click **Edit**. Change Opening Balance from `50.25` to `55.00`. Click **Save**.
- **See:** Banner `Material updated.` Row now shows Opening Balance `55.00`.

### 2.8 Auto-increment sanity
- **Do:** Add a throwaway material — Category = `Spares`, Name = `Test Only 99`, Opening Balance = `1.00`. Then **Delete** it from the list.
- **See:** New material gets **ID 4** (not 3). After delete, if you add another material it will get **ID 5** — IDs are never reused.

---

## Section 3 — Inward / Outward Entry

Assumes the three real materials from Section 2: **M-1** Steel Rod 10mm (opening 100.50), **M-2** Widget A1 (opening 55.00), **M-3** Bearing 6205 (opening 20.00).

### 3.1 Display (empty)
- **Do:** Click **Inward / Outward** in the top nav.
- **See:** Empty list.

### 3.2 Add — required fields
- **Do:** Click **+ Add Entry**. Submit empty.
- **See:** 4 errors (category, material, date, quantity).

### 3.3 Cascading material dropdown
- **Do:** In the Add Entry form, choose Category = `Raw material`.
- **See:** The Material dropdown replaces its placeholder and now lists exactly `Steel Rod 10mm`. Switch Category to `Finish goods` → dropdown reloads to show only `Widget A1`.

### 3.4 Add — 2-decimal rule on quantity
- **Do:** Category = `Raw material`, Material = `Steel Rod 10mm`, Date = `2026-07-02`, Quantity = `25.755`. Click **Save**.
- **See:**
  > * Quantity must have at most 2 digits after the decimal point.

### 3.5 Add — success, inward +25.75 for M-1
- **Do:** Same as 3.4 but Quantity = `25.75`. Click **Save**.
- **See:**
  - URL → `/inwards`. Banner `Inward/outward entry saved.`
  - List shows: `Inward ID = 1 | Date = 2026-07-02 | Category = Raw material | Material = Steel Rod 10mm | Quantity = 25.75 (green)`.

### 3.6 Add — outward −10.00 for M-1
- **Do:** Category = `Raw material`, Material = `Steel Rod 10mm`, Date = `2026-07-02`, Quantity = `-10.00`. Click **Save**.
- **See:** Inward ID = 2, Quantity = `-10.00` shown in **red**.

### 3.7 Add — five more mixed entries (for the balance math in Section 4)
Add each of these:

| Inward ID (auto) | Category      | Material        | Date         | Quantity |
|------------------|---------------|-----------------|--------------|----------|
| 3                | Finish goods  | Widget A1       | 2026-07-02   | `12.50`  |
| 4                | Finish goods  | Widget A1       | 2026-07-02   | `-5.25`  |
| 5                | Spares        | Bearing 6205    | 2026-07-02   | `100.00` |
| 6                | Spares        | Bearing 6205    | 2026-07-02   | `-20.00` |
| 7                | Spares        | Bearing 6205    | 2026-07-02   | `-10.00` |

After this the Inward list has **7 rows**, positive quantities green and negatives red.

### 3.8 Tamper guard — mismatched category/material
- **Do:** Open the Add Entry form. Choose Category = `Raw material`. In DevTools, edit the Material `<select>` to inject an `<option>` with Widget A1's ID (2) and select it. Submit.
- **See:**
  > * Selected material does not belong to the chosen category.

---

## Section 4 — Manage Page (the money shot)

### 4.1 Table content
- **Do:** Click **Manage** in the top nav.
- **See:** Three rows with the following exact values:

| Category      | Material        | Opening Balance | Current Balance | Actions       |
|---------------|-----------------|-----------------|-----------------|---------------|
| Spares        | Bearing 6205    | `20.00`         | `90.00` (green) | Edit / Delete |
| Raw material  | Steel Rod 10mm  | `100.50`        | `116.25` (green)| Edit / Delete |
| Finish goods  | Widget A1       | `55.00`         | `62.25` (green) | Edit / Delete |

**How each Current Balance is calculated:**
- Bearing 6205: `20.00 + 100.00 − 20.00 − 10.00 = 90.00`
- Steel Rod 10mm: `100.50 + 25.75 − 10.00 = 116.25`
- Widget A1: `55.00 + 12.50 − 5.25 = 62.25`

### 4.2 Edit from Manage — basic details only
- **Do:** Click **Edit** on `Steel Rod 10mm`.
- **See:** Opens material edit form pre-filled with Category `Raw material`, Name `Steel Rod 10mm`, Opening Balance `100.50`. No inward rows are shown/editable here (per spec).
- **Do:** Change Opening Balance to `110.50` and click **Save**.
- **See:** Manage page now shows:
  - Opening Balance `110.50`
  - Current Balance `110.50 + 25.75 − 10.00 = 126.25`

### 4.3 Drive balance to zero, then negative
- **Do:** Add Inward entry: Raw material / Steel Rod 10mm / today / Quantity = `-126.25`. Return to Manage.
- **See:** Steel Rod 10mm shows Current Balance `0.00`.
- **Do:** Add one more: Raw material / Steel Rod 10mm / today / Quantity = `-1.00`. Return to Manage.
- **See:** Current Balance `-1.00` in **red**.

### 4.4 Soft delete from Manage
- **Do:** Click **Delete** on `Steel Rod 10mm`, confirm.
- **See:** Manage now shows only 2 rows (Bearing 6205, Widget A1). Steel Rod 10mm is gone from Manage and Materials, but its historical Inward entries are still visible on the Inward/Outward list — with the Material column showing `—` (dash) because the material row is soft-deleted.

---

## Section 5 — SQL verification

Run in `mysql -u root inventory_management`:

### 5.1 Soft delete flags
```sql
SELECT id, name, deleted_at FROM materials ORDER BY id;
```
Expected:
```
id  name            deleted_at
1   Steel Rod 10mm  2026-07-02 14:20:15   ← soft-deleted from step 4.4
2   Widget A1       NULL
3   Bearing 6205    NULL
4   Test Only 99    2026-07-02 14:08:11   ← soft-deleted from step 2.8
```

### 5.2 Inward rows preserved (including negatives)
```sql
SELECT id, material_id, date, quantity FROM inwards ORDER BY id;
```
Expected:
```
id  material_id  date        quantity
1   1            2026-07-02  25.75
2   1            2026-07-02  -10.00
3   2            2026-07-02  12.50
4   2            2026-07-02  -5.25
5   3            2026-07-02  100.00
6   3            2026-07-02  -20.00
7   3            2026-07-02  -10.00
8   1            2026-07-02  -126.25
9   1            2026-07-02  -1.00
```

### 5.3 Server-side balance matches Manage page
```sql
SELECT m.id,
       m.name,
       m.opening_balance,
       m.opening_balance + COALESCE(SUM(i.quantity),0) AS current_balance
FROM materials m
LEFT JOIN inwards i ON i.material_id = m.id
WHERE m.deleted_at IS NULL
GROUP BY m.id, m.name, m.opening_balance;
```
Expected:
```
id  name          opening_balance  current_balance
2   Widget A1     55.00            62.25
3   Bearing 6205  20.00            90.00
```
These match the two rows shown on the Manage page after step 4.4.

---

## Reset instructions

Wipe data (keeps schema):
```
mysql -u root inventory_management -e "DELETE FROM inwards; DELETE FROM materials; DELETE FROM categories; ALTER TABLE inwards AUTO_INCREMENT=1; ALTER TABLE materials AUTO_INCREMENT=1; ALTER TABLE categories AUTO_INCREMENT=1;"
```

Full rebuild (drops and re-runs migrations):
```
php artisan migrate:fresh
```

---

## Result summary sheet

Fill in **Pass** / **Fail** after each section:

| Section | Result | Notes |
|---------|--------|-------|
| 1. Category CRUD | ☐ Pass / ☐ Fail |  |
| 2. Material CRUD | ☐ Pass / ☐ Fail |  |
| 3. Inward / Outward | ☐ Pass / ☐ Fail |  |
| 4. Manage page | ☐ Pass / ☐ Fail |  |
| 5. SQL verification | ☐ Pass / ☐ Fail |  |
