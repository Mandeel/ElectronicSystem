<?php

require __DIR__ . '/../src/bootstrap.php';

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;

$base = Config::get('base_url');

if (Auth::userCount() > 0) {
    header('Location: ' . $base . '/login.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        $error = 'انتهت صلاحية النموذج، يرجى إعادة المحاولة.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirm'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'يرجى تعبئة جميع الحقول.';
        } elseif (strlen($password) < 6) {
            $error = 'يجب ألا تقل كلمة المرور عن 6 أحرف.';
        } elseif ($password !== $confirm) {
            $error = 'كلمتا المرور غير متطابقتين.';
        } else {
            Auth::createFirstUser($username, $password);
            Auth::attempt($username, $password);
            header('Location: ' . $base . '/index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>إعداد الحساب الأول — <?= htmlspecialchars(Config::get('app_name')) ?></title>
<link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/assets/css/app.css">
</head>
<body class="auth-page">
    <main class="auth-card">
        <img src="<?= htmlspecialchars($base) ?>/assets/img/logo.png" alt="" class="auth-card__crest">
        <h1 class="auth-card__title">إنشاء حساب المدير الأول</h1>
        <?php if ($error): ?><p class="alert alert--error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post" class="form">
            <?= Csrf::field() ?>
            <label class="field">
                <span>اسم المستخدم</span>
                <input type="text" name="username" required autofocus>
            </label>
            <label class="field">
                <span>كلمة المرور</span>
                <input type="password" name="password" required minlength="6">
            </label>
            <label class="field">
                <span>تأكيد كلمة المرور</span>
                <input type="password" name="password_confirm" required minlength="6">
            </label>
            <button type="submit" class="btn btn--primary btn--block">إنشاء الحساب والدخول</button>
        </form>
    </main>
</body>
</html>
