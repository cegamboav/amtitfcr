<?php

$host = $_SERVER['HTTP_HOST'] ?? '';
$isLocal = in_array($host, ['amtitfcr.test', 'localhost', '127.0.0.1'], true);

define('BASE_URL', $isLocal ? '' : '/amtitfcr');

define('UPLOADS_URL', ($isLocal ? '' : BASE_URL) . '/uploads');

define('ASSETS_URL', ($isLocal ? '' : BASE_URL) . '/assets');

define('ROOT_PATH', dirname(__DIR__));
