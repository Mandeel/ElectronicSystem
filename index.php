<?php
// Student Label Creator - PHP version of the studentsChairLabelCreator Python script.
// Upload an .xlsx file with columns: Name | Stage | Department (header row + data from row 2).

require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

header('Content-Type: text/html; charset=utf-8');

$students = [];
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excel_file'])) {
    $upload = $_FILES['excel_file'];

    if ($upload['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload failed (error code ' . (int) $upload['error'] . ').';
    } else {
        $ext = strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx', 'xls'], true)) {
            $error = 'Please upload an .xlsx or .xls file.';
        } else {
            try {
                $spreadsheet = IOFactory::load($upload['tmp_name']);
                $sheet = $spreadsheet->getActiveSheet();
                $highestRow = $sheet->getHighestRow();

                for ($row = 2; $row <= $highestRow; $row++) {
                    $name = trim((string) $sheet->getCell('A' . $row)->getValue());
                    $stage = trim((string) $sheet->getCell('B' . $row)->getValue());
                    $dept = trim((string) $sheet->getCell('C' . $row)->getValue());

                    if ($name !== '') {
                        $students[] = ['name' => $name, 'stage' => $stage, 'dept' => $dept];
                    }
                }

                if (empty($students)) {
                    $error = 'No student rows found. Make sure column A has names starting at row 2.';
                }
            } catch (Throwable $e) {
                $error = 'Could not read that file: ' . $e->getMessage();
            }
        }
    }
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Student Label Creator</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <h1>Student Label Creator</h1>
    <p class="subtitle">Upload an Excel sheet (Name, Stage, Department) to generate printable labels with the university watermark.</p>

    <div class="upload-box no-print">
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="excel_file" accept=".xlsx,.xls" required>
            <button type="submit">Generate Labels</button>
        </form>
    </div>

    <?php if ($error): ?>
        <div class="error no-print"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($students)): ?>
        <div class="toolbar no-print">
            <span class="count"><?= count($students) ?> label(s) generated</span>
            <button type="button" onclick="window.print()">Print / Save as PDF</button>
        </div>

        <div class="label-grid">
            <?php foreach ($students as $student): ?>
                <div class="label">
                    <img class="watermark" src="assets/watermark.png" alt="">
                    <p class="name"><?= h($student['name']) ?></p>
                    <p class="meta"><?= h($student['stage']) ?><?= $student['dept'] !== '' ? ' - ' . h($student['dept']) : '' ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
