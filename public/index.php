<?php

require __DIR__ . '/../src/bootstrap.php';

use App\Core\Auth;
use App\Core\Config;

Auth::requireLogin();

$services = require Config::get('base_path') . '/config/services.php';
$pageTitle = 'الرئيسية';
include __DIR__ . '/partials/chrome_start.php';
?>
<section class="panel">
    <h1 class="panel__title">الخدمات المتاحة</h1>
    <p class="panel__lead">اختر إحدى الخدمات أدناه. هذه اللوحة مصممة لتنمو: يمكن إضافة خدمة جديدة لاحقًا دون التأثير على البيانات الحالية.</p>

    <ol class="registry">
        <?php foreach ($services as $service): ?>
        <li class="registry__row registry__row--<?= htmlspecialchars($service['status']) ?>">
            <div class="registry__info">
                <span class="registry__name"><?= htmlspecialchars($service['title']) ?></span>
                <span class="registry__desc"><?= htmlspecialchars($service['description']) ?></span>
            </div>
            <?php if ($service['status'] === 'available'): ?>
                <a class="btn btn--ghost" href="<?= htmlspecialchars(Config::get('base_url') . $service['url']) ?>">فتح الخدمة</a>
            <?php else: ?>
                <span class="tag">قيد الإعداد</span>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ol>
</section>
<?php include __DIR__ . '/partials/chrome_end.php'; ?>
