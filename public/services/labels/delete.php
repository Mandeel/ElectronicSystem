<?php

require __DIR__ . '/../../../src/bootstrap.php';

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Services\Labels\LabelService;

Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::verify($_POST['csrf_token'] ?? null)) {
    $batchId = (int) ($_POST['batch'] ?? 0);
    LabelService::deleteBatch($batchId);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم حذف الدفعة.'];
}

header('Location: ' . Config::get('base_url') . '/services/labels/index.php');
exit;
