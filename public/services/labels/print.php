<?php

require __DIR__ . '/../../../src/bootstrap.php';

use App\Core\Auth;
use App\Core\Config;
use App\Services\Labels\LabelService;

Auth::requireLogin();

$batchId = (int) ($_GET['batch'] ?? 0);
$batch = LabelService::getBatch($batchId);
if (!$batch) {
    http_response_code(404);
    exit('الدفعة غير موجودة.');
}

$students = LabelService::getStudents($batchId);
$base = Config::get('base_url');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>طباعة — <?= htmlspecialchars($batch['title']) ?></title>
<link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/assets/css/app.css">
</head>
<body class="print-page">
    <div class="print-toolbar no-print">
        <a class="btn btn--ghost" href="view.php?batch=<?= $batchId ?>">رجوع</a>
        <button class="btn btn--primary" onclick="window.print()">طباعة / حفظ PDF</button>
    </div>

    <div class="label-sheet">
        <?php foreach ($students as $s): ?>
        <div class="label">
            <div class="label__watermark">
                <img src="<?= htmlspecialchars($base) ?>/assets/img/logo_faded.png" alt="">
            </div>
            <div class="label__name"><?= htmlspecialchars($s['name']) ?></div>
            <div class="label__meta">
                <?= htmlspecialchars($s['stage'] ?? '') ?><?= ($s['stage'] && $s['department']) ? ' — ' : '' ?><?= htmlspecialchars($s['department'] ?? '') ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
