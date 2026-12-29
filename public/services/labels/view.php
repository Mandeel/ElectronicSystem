<?php

require __DIR__ . '/../../../src/bootstrap.php';

use App\Core\Auth;
use App\Services\Labels\LabelService;

Auth::requireLogin();

$batchId = (int) ($_GET['batch'] ?? 0);
$batch = LabelService::getBatch($batchId);
if (!$batch) {
    http_response_code(404);
    exit('الدفعة غير موجودة.');
}

$students = LabelService::getStudents($batchId);
$pageTitle = $batch['title'];
include __DIR__ . '/../../partials/chrome_start.php';
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="panel__title"><?= htmlspecialchars($batch['title']) ?></h1>
        <a class="btn btn--primary" href="print.php?batch=<?= $batchId ?>" target="_blank">طباعة البطاقات</a>
    </div>
    <p class="panel__lead"><?= count($students) ?> طالبًا — أنشئت في <?= htmlspecialchars($batch['created_at']) ?></p>

    <table class="roster-table">
        <thead>
            <tr><th>الاسم</th><th>القسم</th><th>المرحلة</th></tr>
        </thead>
        <tbody>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['department'] ?? '') ?></td>
                <td><?= htmlspecialchars($s['stage'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php include __DIR__ . '/../../partials/chrome_end.php'; ?>
