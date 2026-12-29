<?php

require __DIR__ . '/../../../src/bootstrap.php';

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Services\Labels\LabelService;

Auth::requireLogin();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$batches = LabelService::listBatches();
$pageTitle = 'بطاقات أسماء الطلبة';
include __DIR__ . '/../../partials/chrome_start.php';
?>
<section class="panel">
    <h1 class="panel__title">استيراد كشف جديد</h1>
    <p class="panel__lead">ارفع ملف إكسل يحتوي على أعمدة الاسم والقسم والمرحلة (بأي ترتيب) لإنشاء دفعة جديدة من البطاقات.</p>

    <?php if ($flash): ?>
        <p class="alert alert--<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars(Config::get('base_url')) ?>/services/labels/upload.php"
          enctype="multipart/form-data" class="form form--inline">
        <?= Csrf::field() ?>
        <label class="field">
            <span>عنوان الدفعة</span>
            <input type="text" name="title" placeholder="مثال: المرحلة الأولى — هندسة الحفر" required>
        </label>
        <label class="field">
            <span>ملف الإكسل (.xlsx)</span>
            <input type="file" name="roster" accept=".xlsx" required>
        </label>
        <button type="submit" class="btn btn--primary">رفع واستيراد</button>
    </form>
</section>

<section class="panel">
    <h2 class="panel__title">الدفعات المحفوظة</h2>
    <?php if (empty($batches)): ?>
        <p class="empty-state">لا توجد دفعات بعد. ابدأ برفع أول ملف إكسل أعلاه.</p>
    <?php else: ?>
    <ol class="registry">
        <?php foreach ($batches as $batch): ?>
        <li class="registry__row">
            <div class="registry__info">
                <span class="registry__name"><?= htmlspecialchars($batch['title']) ?></span>
                <span class="registry__desc"><?= (int) $batch['student_count'] ?> طالبًا — <?= htmlspecialchars($batch['created_at']) ?></span>
            </div>
            <div class="registry__actions">
                <a class="btn btn--ghost" href="view.php?batch=<?= (int) $batch['id'] ?>">عرض</a>
                <a class="btn btn--ghost" href="print.php?batch=<?= (int) $batch['id'] ?>" target="_blank">طباعة</a>
                <form method="post" action="delete.php" class="inline-form" onsubmit="return confirm('حذف هذه الدفعة نهائيًا؟');">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="batch" value="<?= (int) $batch['id'] ?>">
                    <button type="submit" class="btn btn--danger">حذف</button>
                </form>
            </div>
        </li>
        <?php endforeach; ?>
    </ol>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../../partials/chrome_end.php'; ?>
