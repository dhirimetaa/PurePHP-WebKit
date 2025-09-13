<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

App\System\init_session();
require_once __DIR__ . '/../../system/auth.php';
logout();
App\System\redirect_to('/login');
