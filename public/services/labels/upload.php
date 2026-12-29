<?php

require __DIR__ . '/../../../src/bootstrap.php';

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Services\Labels\LabelService;

Auth::requireLogin();

function redirect_back(string $type, string $message): never
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    header('Location: ' . Config::get('base_url') . '/services/labels/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verify($_POST['csrf_token'] ?? null)) {
    redirect_back('error', 'الطلب غير صالح، يرجى المحاولة من جديد.');
}

$title = trim($_POST['title'] ?? '');
if ($title === '') {
    redirect_back('error', 'يرجى إدخال عنوان للدفعة.');
}

if (empty($_FILES['roster']) || $_FILES['roster']['error'] !== UPLOAD_ERR_OK) {
    redirect_back('error', 'تعذر رفع الملف، حاول مرة أخرى.');
}

$file = $_FILES['roster'];

if ($file['size'] > Config::get('max_upload_bytes')) {
    redirect_back('error', 'حجم الملف أكبر من الحد المسموح (5 ميجابايت).');
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($ext !== 'xlsx') {
    redirect_back('error', 'يجب أن يكون الملف بصيغة xlsx.');
}

$destination = Config::get('upload_path') . '/' . uniqid('roster_', true) . '.xlsx';
if (!move_uploaded_file($file['tmp_name'], $destination)) {
    redirect_back('error', 'تعذر حفظ الملف على الخادم.');
}

try {
    $result = LabelService::importFromXlsx($destination, $title);
    @unlink($destination);
    redirect_back('success', "تم استيراد {$result['count']} طالبًا بنجاح.");
} catch (\Throwable $e) {
    @unlink($destination);
    redirect_back('error', 'تعذرت قراءة الملف: ' . $e->getMessage());
}
