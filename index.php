<?php
// Alfalen web sitesi — giriş noktası. Her istek app/router.php'ye gider.
define('PUBLIC_DIR', __DIR__);
$app = is_dir(__DIR__ . '/../app') ? __DIR__ . '/../app' : __DIR__ . '/app';
require $app . '/router.php';
