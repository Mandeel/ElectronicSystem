<?php

require __DIR__ . '/../src/bootstrap.php';

use App\Core\Auth;
use App\Core\Config;

Auth::logout();

header('Location: ' . Config::get('base_url') . '/login.php');
exit;
