<?php
// Builds TEST_STEPS.docx — a Word-native document containing the full manual
// test plan for the Inventory Management app, with concrete example values
// for every step. Run: php build_test_doc.php

// -----------------------------------------------------------------------------
// Small OOXML (Word .docx) builder helpers.
// A .docx is a ZIP with a small set of XML files. We assemble strings, then
// pack them with ZipArchive.
// -----------------------------------------------------------------------------

$paragraphs = [];   // sequence of Word XML fragments for the document body

// Escape text for XML content.
function xe(string $s): string {
    return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

// Add a heading paragraph (level 1/2/3).
function heading(int $level, string $text): void {
    global $paragraphs;
    $style = "Heading{$level}";
    $paragraphs[] = '<w:p><w:pPr><w:pStyle w:val="' . $style . '"/></w:pPr>'
        . '<w:r><w:t xml:space="preserve">' . xe($text) . '</w:t></w:r></w:p>';
}

// Add a normal-body paragraph. $runs is a list of ['text'=>..., 'bold'=>bool, 'code'=>bool].
function para(array $runs): void {
    global $paragraphs;
    $xml = '<w:p>';
    foreach ($runs as $r) {
        $rprXml = '';
        if (!empty($r['bold']))  { $rprXml .= '<w:b/>'; }
        if (!empty($r['code']))  { $rprXml .= '<w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/>'; }
        if (!empty($r['color'])) { $rprXml .= '<w:color w:val="' . xe($r['color']) . '"/>'; }
        $rpr = $rprXml !== '' ? "<w:rPr>{$rprXml}</w:rPr>" : '';
        $xml .= '<w:r>' . $rpr . '<w:t xml:space="preserve">' . xe($r['text']) . '</w:t></w:r>';
    }
    $xml .= '</w:p>';
    $paragraphs[] = $xml;
}

// Convenience: plain text paragraph.
function p(string $text): void { para([['text' => $text]]); }

// Convenience: bold paragraph.
function pb(string $text): void { para([['text' => $text, 'bold' => true]]); }

// Convenience: monospace paragraph (for expected output blocks).
function pc(string $text): void {
    // Preserve line breaks by emitting <w:br/> between lines.
    global $paragraphs;
    $lines = explode("\n", $text);
    $xml = '<w:p><w:pPr><w:pStyle w:val="CodeBlock"/></w:pPr><w:r><w:rPr><w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/></w:rPr>';
    $first = true;
    foreach ($lines as $line) {
        if (!$first) { $xml .= '<w:br/>'; }
        $xml .= '<w:t xml:space="preserve">' . xe($line) . '</w:t>';
        $first = false;
    }
    $xml .= '</w:r></w:p>';
    $paragraphs[] = $xml;
}

// Add a table. $rows is an array where the first row is the header.
// Each row is a list of cell strings.
function table(array $rows): void {
    global $paragraphs;
    if (empty($rows)) return;
    $colCount = count($rows[0]);

    // Grid: fixed nominal column widths (in twips, 1/1440 inch).
    $colWidth = intdiv(9000, $colCount); // ~6.25 inches spread across cols
    $grid = '<w:tblGrid>' . str_repeat('<w:gridCol w:w="' . $colWidth . '"/>', $colCount) . '</w:tblGrid>';

    $tblPr = '<w:tblPr>'
        . '<w:tblW w:w="9000" w:type="dxa"/>'
        . '<w:tblBorders>'
        . '<w:top w:val="single" w:sz="4" w:color="808080"/>'
        . '<w:left w:val="single" w:sz="4" w:color="808080"/>'
        . '<w:bottom w:val="single" w:sz="4" w:color="808080"/>'
        . '<w:right w:val="single" w:sz="4" w:color="808080"/>'
        . '<w:insideH w:val="single" w:sz="4" w:color="C0C0C0"/>'
        . '<w:insideV w:val="single" w:sz="4" w:color="C0C0C0"/>'
        . '</w:tblBorders>'
        . '</w:tblPr>';

    $xml = '<w:tbl>' . $tblPr . $grid;
    foreach ($rows as $idx => $row) {
        $isHeader = ($idx === 0);
        $xml .= '<w:tr>';
        foreach ($row as $cellText) {
            $shading = $isHeader ? '<w:shd w:val="clear" w:color="auto" w:fill="F2F2F2"/>' : '';
            $rpr = $isHeader ? '<w:rPr><w:b/></w:rPr>' : '';
            $xml .= '<w:tc>'
                . '<w:tcPr><w:tcW w:w="' . $colWidth . '" w:type="dxa"/>' . $shading . '</w:tcPr>'
                . '<w:p><w:r>' . $rpr . '<w:t xml:space="preserve">' . xe((string) $cellText) . '</w:t></w:r></w:p>'
                . '</w:tc>';
        }
        $xml .= '</w:tr>';
    }
    $xml .= '</w:tbl>';
    // A blank paragraph after the table so following paragraphs don't glue to it.
    $xml .= '<w:p/>';
    $paragraphs[] = $xml;
}

// =============================================================================
// Compose the document content.
// =============================================================================

heading(1, 'Inventory Management — Manual Test Steps with Worked Example');
p('This document walks a tester through every feature of the Inventory Management app with concrete values. Every step lists the exact input to type and the exact result you should see. Follow the steps in order — later steps depend on earlier data.');
p('Application URL: http://127.0.0.1:8000');
p('Database: MySQL, schema "inventory_management"');
p('');

// --- Prerequisites -----------------------------------------------------------
heading(2, 'Prerequisites');
table([
    ['#', 'Action', 'Expected result'],
    ['P1', 'Open XAMPP Control Panel and click Start next to MySQL.', 'MySQL status turns green (running on 127.0.0.1:3306).'],
    ['P2', 'In a terminal: cd c:\\xampp\\htdocs\\inventory-management then run: php artisan serve', 'Console prints: INFO  Server running on [http://127.0.0.1:8000]'],
    ['P3', 'Open http://127.0.0.1:8000 in a browser.', 'URL becomes /manage. Table shows "No materials yet. Add a category first, then a material."'],
]);

// --- Section 1: Category CRUD -----------------------------------------------
heading(2, 'Section 1 — Category CRUD');

heading(3, '1.1 Display (empty list)');
p('Do: Click Categories in the top nav.');
p('See: Heading "Categories". Table columns: ID | Name | Actions. Message "No categories yet."');

heading(3, '1.2 Add — validation (empty name)');
p('Do: Click + Add Category. Leave Name blank. Click Save.');
p('See: Red error box shows:');
pc('Please fix the following:
* The name field is required.');
p('URL stays at /categories/create.');

heading(3, '1.3 Add — success (Raw material)');
p('Do: Enter Name = "Raw material". Click Save.');
p('See: URL redirects to /categories. Green banner "Category added." Table row:');
pc('ID = 1 | Name = Raw material | Edit | Delete');

heading(3, '1.4 Add — duplicate name blocked');
p('Do: Click + Add Category again. Enter Name = "Raw material". Click Save.');
p('See: Red error box: "The name has already been taken."');

heading(3, '1.5 Add — three more categories');
p('Add each of these one by one:');
table([
    ['Input Name', 'Expected ID'],
    ['Finish goods', '2'],
    ['Spares', '3'],
    ['Machines', '4'],
]);
p('After all four are added, the list shows 4 rows sorted alphabetically:');
pc('2 | Finish goods | Edit Delete
4 | Machines     | Edit Delete
1 | Raw material | Edit Delete
3 | Spares       | Edit Delete');

heading(3, '1.6 Update — rename Machines to Machinery');
p('Do: On the Machines row click Edit. Change Name to "Machinery". Click Save.');
p('See: Green banner "Category updated." Row 4 now reads "Machinery".');

heading(3, '1.7 Delete — soft delete Machinery');
p('Do: On the Machinery row click Delete. Confirm the browser prompt.');
p('See: Green banner "Category deleted." Row disappears. List shows 3 categories.');

heading(3, '1.8 SQL verification of soft delete');
p('Do: In a terminal:');
pc('mysql -u root inventory_management -e "SELECT id, name, deleted_at FROM categories;"');
p('See:');
pc('id  name          deleted_at
1   Raw material  NULL
2   Finish goods  NULL
3   Spares        NULL
4   Machinery     2026-07-02 14:05:22   (non-NULL, soft-deleted)');

// --- Section 2: Material CRUD -----------------------------------------------
heading(2, 'Section 2 — Material CRUD');
p('Assumes the 3 remaining categories from Section 1: Raw material (id=1), Finish goods (id=2), Spares (id=3).');

heading(3, '2.1 Display (empty)');
p('Do: Click Materials in the top nav.');
p('See: Empty list, message "No materials yet."');

heading(3, '2.2 Add — required field validation');
p('Do: Click + Add Material. Submit the form empty.');
p('See: Red error box lists 3 errors:');
pc('* The category id field is required.
* The name field is required.
* The opening balance field is required.');

heading(3, '2.3 Add — alphanumeric rule on name');
p('Do: Category = Raw material, Name = "Steel Rod@10mm", Opening Balance = 100. Click Save.');
p('See:');
pc('* Material name must be alphanumeric (letters, digits and spaces only).');
p('The "@" character is rejected.');

heading(3, '2.4 Add — 2-decimal rule on opening balance');
p('Do: Change Name to "Steel Rod 10mm". Opening Balance = 100.555. Click Save.');
p('See:');
pc('* Opening balance must have at most 2 digits after the decimal point.');

heading(3, '2.5 Add — success M-1 Steel Rod 10mm');
p('Do: Set Opening Balance = 100.50. Click Save.');
p('See: URL -> /materials. Banner "Material added." Table row:');
pc('Material ID = 1 | Category = Raw material | Name = Steel Rod 10mm | Opening Balance = 100.50 | Edit Delete');

heading(3, '2.6 Add — two more materials');
p('Add each in turn:');
table([
    ['Category', 'Name', 'Opening Balance', 'Expected Material ID'],
    ['Finish goods', 'Widget A1', '50.25', '2'],
    ['Spares', 'Bearing 6205', '20.00', '3'],
]);
p('After all three, the Materials list shows 3 rows with IDs 1, 2, 3.');

heading(3, '2.7 Update — change Widget A1 opening balance');
p('Do: On Widget A1 click Edit. Change Opening Balance from 50.25 to 55.00. Click Save.');
p('See: Banner "Material updated." Row now shows Opening Balance 55.00.');

heading(3, '2.8 Auto-increment sanity');
p('Do: Add a throwaway material — Category = Spares, Name = "Test Only 99", Opening Balance = 1.00. Then Delete it from the list.');
p('See: New material gets ID 4 (not 3). After delete, if you add another material it will get ID 5. IDs are never reused.');

// --- Section 3: Inward/Outward ----------------------------------------------
heading(2, 'Section 3 — Inward / Outward Entry');
p('Assumes 3 materials from Section 2: M-1 Steel Rod 10mm (opening 100.50), M-2 Widget A1 (opening 55.00), M-3 Bearing 6205 (opening 20.00).');

heading(3, '3.1 Display (empty)');
p('Do: Click Inward / Outward in the top nav.');
p('See: Empty list.');

heading(3, '3.2 Add — required fields');
p('Do: Click + Add Entry. Submit empty.');
p('See: 4 errors (category, material, date, quantity).');

heading(3, '3.3 Cascading material dropdown');
p('Do: In the Add Entry form, choose Category = Raw material.');
p('See: The Material dropdown auto-loads via AJAX and shows only "Steel Rod 10mm". Switch Category to Finish goods -> dropdown reloads to show only "Widget A1".');

heading(3, '3.4 Add — 2-decimal rule on quantity');
p('Do: Category = Raw material, Material = Steel Rod 10mm, Date = 2026-07-02, Quantity = 25.755. Click Save.');
p('See:');
pc('* Quantity must have at most 2 digits after the decimal point.');

// -------- The detailed 7-row worked example (the key section) ---------------
heading(3, '3.5 Worked example — add 7 inward/outward rows');
p('This exercises positive math, negative math, decimals, whole numbers and multiple movements per material. Add the rows in this exact order. After each row, the running current balance (opening + all inwards so far) is shown so you can immediately spot-check the Manage page.');

pb('Starting state (from Section 2):');
table([
    ['Material ID', 'Material', 'Opening Balance', 'Running Current Balance'],
    ['1', 'Steel Rod 10mm', '100.50', '100.50'],
    ['2', 'Widget A1', '55.00', '55.00'],
    ['3', 'Bearing 6205', '20.00', '20.00'],
]);

// Row 1
pb('Row 1 — inward +25.75 for Steel Rod 10mm  (positive math)');
table([
    ['Field', 'Value'],
    ['Material Category', 'Raw material'],
    ['Material Name', 'Steel Rod 10mm  (loads after picking category)'],
    ['Date', '2026-07-02'],
    ['Quantity', '25.75'],
]);
p('After Save:');
p('  * Inward list row -> Inward ID = 1 | 2026-07-02 | Raw material | Steel Rod 10mm | +25.75 (green)');
p('  * Running current balance for Steel Rod 10mm: 100.50 + 25.75 = 126.25');

// Row 2
pb('Row 2 — outward -10.00 for Steel Rod 10mm  (negative math)');
table([
    ['Field', 'Value'],
    ['Category', 'Raw material'],
    ['Material', 'Steel Rod 10mm'],
    ['Date', '2026-07-02'],
    ['Quantity', '-10.00'],
]);
p('After Save:');
p('  * Inward list row -> Inward ID = 2 | ... | -10.00 (red)');
p('  * Running current balance for Steel Rod 10mm: 126.25 - 10.00 = 116.25   [matches Manage page for M-1]');

// Row 3
pb('Row 3 — inward +12.50 for Widget A1  (positive math, decimal)');
table([
    ['Field', 'Value'],
    ['Category', 'Finish goods'],
    ['Material', 'Widget A1'],
    ['Date', '2026-07-02'],
    ['Quantity', '12.50'],
]);
p('After Save:');
p('  * Inward list row -> Inward ID = 3 | ... | +12.50 (green)');
p('  * Running current balance for Widget A1: 55.00 + 12.50 = 67.50');

// Row 4
pb('Row 4 — outward -5.25 for Widget A1  (negative math, decimal)');
table([
    ['Field', 'Value'],
    ['Category', 'Finish goods'],
    ['Material', 'Widget A1'],
    ['Date', '2026-07-02'],
    ['Quantity', '-5.25'],
]);
p('After Save:');
p('  * Inward list row -> Inward ID = 4 | ... | -5.25 (red)');
p('  * Running current balance for Widget A1: 67.50 - 5.25 = 62.25   [matches Manage page for M-2]');

// Row 5
pb('Row 5 — inward +100.00 for Bearing 6205  (large positive, whole number)');
table([
    ['Field', 'Value'],
    ['Category', 'Spares'],
    ['Material', 'Bearing 6205'],
    ['Date', '2026-07-02'],
    ['Quantity', '100.00'],
]);
p('After Save:');
p('  * Inward list row -> Inward ID = 5 | ... | +100.00 (green)');
p('  * Running current balance for Bearing 6205: 20.00 + 100.00 = 120.00');

// Row 6
pb('Row 6 — outward -20.00 for Bearing 6205  (partial withdrawal, whole number)');
table([
    ['Field', 'Value'],
    ['Category', 'Spares'],
    ['Material', 'Bearing 6205'],
    ['Date', '2026-07-02'],
    ['Quantity', '-20.00'],
]);
p('After Save:');
p('  * Inward list row -> Inward ID = 6 | ... | -20.00 (red)');
p('  * Running current balance for Bearing 6205: 120.00 - 20.00 = 100.00');

// Row 7
pb('Row 7 — outward -10.00 for Bearing 6205  (second withdrawal)');
table([
    ['Field', 'Value'],
    ['Category', 'Spares'],
    ['Material', 'Bearing 6205'],
    ['Date', '2026-07-02'],
    ['Quantity', '-10.00'],
]);
p('After Save:');
p('  * Inward list row -> Inward ID = 7 | ... | -10.00 (red)');
p('  * Running current balance for Bearing 6205: 100.00 - 10.00 = 90.00   [matches Manage page for M-3]');

pb('Final state — the Inward/Outward list should show exactly this (newest first):');
table([
    ['Inward ID', 'Date', 'Category', 'Material', 'Quantity'],
    ['7', '2026-07-02', 'Spares', 'Bearing 6205', '-10.00 (red)'],
    ['6', '2026-07-02', 'Spares', 'Bearing 6205', '-20.00 (red)'],
    ['5', '2026-07-02', 'Spares', 'Bearing 6205', '100.00 (green)'],
    ['4', '2026-07-02', 'Finish goods', 'Widget A1', '-5.25 (red)'],
    ['3', '2026-07-02', 'Finish goods', 'Widget A1', '12.50 (green)'],
    ['2', '2026-07-02', 'Raw material', 'Steel Rod 10mm', '-10.00 (red)'],
    ['1', '2026-07-02', 'Raw material', 'Steel Rod 10mm', '25.75 (green)'],
]);

pb('Coverage of the 7 rows:');
p('  * Positive quantity: rows 1, 3, 5');
p('  * Negative quantity: rows 2, 4, 6, 7');
p('  * Multiple movements on same material: Bearing 6205 has 3 rows; Steel Rod & Widget have 2 each');
p('  * Fractional decimals (25.75, 12.50, -5.25) validate the 2-decimal rule');
p('  * Whole numbers (100.00, -20.00, -10.00) validate whole-number quantities');
p('  * All 3 categories touched: Raw material, Finish goods, Spares');

heading(3, '3.6 Tamper guard — mismatched category and material');
p('Do: Open the Add Entry form. Choose Category = Raw material. In DevTools, edit the Material <select> to inject an <option> with Widget A1\'s ID (2) and select it. Submit.');
p('See:');
pc('* Selected material does not belong to the chosen category.');

// --- Section 4: Manage Page --------------------------------------------------
heading(2, 'Section 4 — Manage Page (the money shot)');

heading(3, '4.1 Table content');
p('Do: Click Manage in the top nav.');
p('See: Three rows with the following exact values:');
table([
    ['Category', 'Material', 'Opening Balance', 'Current Balance', 'Actions'],
    ['Spares', 'Bearing 6205', '20.00', '90.00 (green)', 'Edit / Delete'],
    ['Raw material', 'Steel Rod 10mm', '100.50', '116.25 (green)', 'Edit / Delete'],
    ['Finish goods', 'Widget A1', '55.00', '62.25 (green)', 'Edit / Delete'],
]);
pb('How each Current Balance is calculated:');
p('  * Bearing 6205: 20.00 + 100.00 - 20.00 - 10.00 = 90.00');
p('  * Steel Rod 10mm: 100.50 + 25.75 - 10.00 = 116.25');
p('  * Widget A1: 55.00 + 12.50 - 5.25 = 62.25');

heading(3, '4.2 Edit from Manage — basic details only');
p('Do: Click Edit on Steel Rod 10mm.');
p('See: Opens material edit form pre-filled with Category = Raw material, Name = Steel Rod 10mm, Opening Balance = 100.50. NO inward rows are shown/editable here (per spec).');
p('Do: Change Opening Balance to 110.50 and click Save.');
p('See: Manage page now shows:');
p('  * Opening Balance = 110.50');
p('  * Current Balance = 110.50 + 25.75 - 10.00 = 126.25');

heading(3, '4.3 Drive balance to zero, then negative');
p('Do: Add Inward entry: Raw material / Steel Rod 10mm / today / Quantity = -126.25. Return to Manage.');
p('See: Steel Rod 10mm shows Current Balance = 0.00.');
p('Do: Add one more: Raw material / Steel Rod 10mm / today / Quantity = -1.00. Return to Manage.');
p('See: Current Balance = -1.00 in red.');

heading(3, '4.4 Soft delete from Manage');
p('Do: Click Delete on Steel Rod 10mm, confirm.');
p('See: Manage now shows only 2 rows (Bearing 6205, Widget A1). Steel Rod 10mm is gone from Manage and Materials, but its historical Inward entries are still visible on the Inward/Outward list — with the Material column showing "-" (dash) because the material row is soft-deleted.');

// --- Section 5: SQL verification --------------------------------------------
heading(2, 'Section 5 — SQL verification');
p('Run in: mysql -u root inventory_management');

heading(3, '5.1 Soft delete flags');
pc('SELECT id, name, deleted_at FROM materials ORDER BY id;');
p('Expected:');
pc('id  name            deleted_at
1   Steel Rod 10mm  2026-07-02 14:20:15   (soft-deleted step 4.4)
2   Widget A1       NULL
3   Bearing 6205    NULL
4   Test Only 99    2026-07-02 14:08:11   (soft-deleted step 2.8)');

heading(3, '5.2 Inward rows preserved (including negatives)');
pc('SELECT id, material_id, date, quantity FROM inwards ORDER BY id;');
p('Expected:');
pc('id  material_id  date        quantity
1   1            2026-07-02  25.75
2   1            2026-07-02  -10.00
3   2            2026-07-02  12.50
4   2            2026-07-02  -5.25
5   3            2026-07-02  100.00
6   3            2026-07-02  -20.00
7   3            2026-07-02  -10.00
8   1            2026-07-02  -126.25
9   1            2026-07-02  -1.00');

heading(3, '5.3 Server-side balance matches Manage page');
pc('SELECT m.id,
       m.name,
       m.opening_balance,
       m.opening_balance + COALESCE(SUM(i.quantity),0) AS current_balance
FROM materials m
LEFT JOIN inwards i ON i.material_id = m.id
WHERE m.deleted_at IS NULL
GROUP BY m.id, m.name, m.opening_balance;');
p('Expected:');
pc('id  name          opening_balance  current_balance
2   Widget A1     55.00            62.25
3   Bearing 6205  20.00            90.00');
p('These match the two rows shown on the Manage page after step 4.4.');

// --- Reset instructions ------------------------------------------------------
heading(2, 'Reset instructions');
p('Wipe data (keeps schema):');
pc('mysql -u root inventory_management -e "DELETE FROM inwards; DELETE FROM materials; DELETE FROM categories; ALTER TABLE inwards AUTO_INCREMENT=1; ALTER TABLE materials AUTO_INCREMENT=1; ALTER TABLE categories AUTO_INCREMENT=1;"');
p('Full rebuild (drops and re-runs migrations):');
pc('php artisan migrate:fresh');

// --- Result summary ----------------------------------------------------------
heading(2, 'Result summary sheet');
p('Fill in Pass / Fail after each section:');
table([
    ['Section', 'Result (Pass / Fail)', 'Notes'],
    ['1. Category CRUD', '', ''],
    ['2. Material CRUD', '', ''],
    ['3. Inward / Outward (7 rows)', '', ''],
    ['4. Manage page', '', ''],
    ['5. SQL verification', '', ''],
]);

// =============================================================================
// Emit the docx package.
// =============================================================================

$body = implode('', $paragraphs);

$documentXml =
    '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
    . '<w:body>' . $body
    . '<w:sectPr><w:pgSz w:w="12240" w:h="15840"/><w:pgMar w:top="1080" w:right="1080" w:bottom="1080" w:left="1080" w:header="720" w:footer="720" w:gutter="0"/></w:sectPr>'
    . '</w:body></w:document>';

$stylesXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:docDefaults>
    <w:rPrDefault>
      <w:rPr>
        <w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/>
        <w:sz w:val="22"/>
      </w:rPr>
    </w:rPrDefault>
    <w:pPrDefault>
      <w:pPr>
        <w:spacing w:after="120" w:line="276" w:lineRule="auto"/>
      </w:pPr>
    </w:pPrDefault>
  </w:docDefaults>
  <w:style w:type="paragraph" w:styleId="Heading1">
    <w:name w:val="heading 1"/>
    <w:pPr><w:spacing w:before="360" w:after="120"/><w:outlineLvl w:val="0"/></w:pPr>
    <w:rPr><w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/><w:b/><w:color w:val="1F3864"/><w:sz w:val="36"/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading2">
    <w:name w:val="heading 2"/>
    <w:pPr><w:spacing w:before="280" w:after="80"/><w:outlineLvl w:val="1"/></w:pPr>
    <w:rPr><w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/><w:b/><w:color w:val="2E74B5"/><w:sz w:val="28"/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading3">
    <w:name w:val="heading 3"/>
    <w:pPr><w:spacing w:before="200" w:after="60"/><w:outlineLvl w:val="2"/></w:pPr>
    <w:rPr><w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/><w:b/><w:color w:val="1F4E79"/><w:sz w:val="24"/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="CodeBlock">
    <w:name w:val="Code Block"/>
    <w:pPr>
      <w:shd w:val="clear" w:color="auto" w:fill="F5F5F5"/>
      <w:spacing w:before="60" w:after="60"/>
      <w:ind w:left="240"/>
    </w:pPr>
    <w:rPr><w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/><w:sz w:val="20"/></w:rPr>
  </w:style>
</w:styles>
XML;

$contentTypesXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
</Types>
XML;

$rootRelsXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>
XML;

$documentRelsXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
XML;

$outPath = __DIR__ . DIRECTORY_SEPARATOR . 'TEST_STEPS.docx';
if (file_exists($outPath)) {
    unlink($outPath);
}

$zip = new ZipArchive();
if ($zip->open($outPath, ZipArchive::CREATE) !== true) {
    fwrite(STDERR, "Could not create $outPath\n");
    exit(1);
}
$zip->addFromString('[Content_Types].xml', $contentTypesXml);
$zip->addFromString('_rels/.rels', $rootRelsXml);
$zip->addFromString('word/_rels/document.xml.rels', $documentRelsXml);
$zip->addFromString('word/styles.xml', $stylesXml);
$zip->addFromString('word/document.xml', $documentXml);
$zip->close();

echo "Wrote: $outPath (" . number_format(filesize($outPath)) . " bytes)\n";
