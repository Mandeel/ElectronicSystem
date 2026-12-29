<?php

require __DIR__ . '/../src/bootstrap.php';

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;

$base = Config::get('base_url');

if (Auth::userCount() === 0) {
    header('Location: ' . $base . '/setup.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        $error = 'انتهت صلاحية النموذج، يرجى إعادة المحاولة.';
    } elseif (Auth::attempt(trim($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''))) {
        header('Location: ' . $base . '/index.php');
        exit;
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>تسجيل الدخول — <?= htmlspecialchars(Config::get('app_name')) ?></title>
<link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/assets/css/app.css">
</head>
<body class="auth-page">
    <main class="auth-card">
        <img src="<?= htmlspecialchars($base) ?>/assets/img/logo.png" alt="" class="auth-card__crest">
        <h1 class="auth-card__title"><?= htmlspecialchars(Config::get('app_name')) ?></h1>
        <?php if ($error): ?><p class="alert alert--error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post" class="form">
            <?= Csrf::field() ?>
            <label class="field">
                <span>اسم المستخدم</span>
                <input type="text" name="username" required autofocus>
            </label>
            <label class="field">
                <span>كلمة المرور</span>
                <input type="password" name="password" required>
            </label>
            <button type="submit" class="btn btn--primary btn--block">تسجيل الدخول</button>
        </form>
    </main>
</body>
</html>
