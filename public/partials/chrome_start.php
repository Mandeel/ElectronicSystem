<?php

use App\Core\Auth;
use App\Core\Config;

$base = Config::get('base_url');
$services = require Config::get('base_path') . '/config/services.php';
$currentUrl = $_SERVER['SCRIPT_NAME'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? Config::get('app_name')) ?> — <?= htmlspecialchars(Config::get('app_name')) ?></title>
<link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/assets/css/app.css">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="sidebar__brand">
            <img src="<?= htmlspecialchars($base) ?>/assets/img/logo.png" alt="" class="sidebar__crest">
            <div class="sidebar__name">قسم هندسة الحفر وإنتاج النفط والغاز</div>
            <div class="sidebar__sub">جامعة الفرات الأوسط التقنية</div>
        </div>
        <nav class="sidebar__nav">
            <a href="<?= htmlspecialchars($base) ?>/index.php"
               class="sidebar__link<?= (strpos($currentUrl, '/services/') === false) ? ' is-active' : '' ?>">الرئيسية</a>
            <?php foreach ($services as $service): ?>
                <?php if ($service['status'] === 'available'): ?>
                <a href="<?= htmlspecialchars($base . $service['url']) ?>"
                   class="sidebar__link<?= (strpos($currentUrl, '/' . $service['key'] . '/') !== false) ? ' is-active' : '' ?>">
                    <?= htmlspecialchars($service['title']) ?>
                </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <form method="post" action="<?= htmlspecialchars($base) ?>/logout.php" class="sidebar__logout">
            <span class="sidebar__user"><?= htmlspecialchars(Auth::username() ?? '') ?></span>
            <button type="submit" class="btn btn--ghost btn--small">تسجيل الخروج</button>
        </form>
    </aside>
    <main class="content">
