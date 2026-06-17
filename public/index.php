<?php

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

// 🔥 Obtener URL limpia
$url = $_GET['url'] ?? '';
$url = trim($url, '/');

// Quitar prefijos de despliegue (local vs producción)
$basePath = trim(BASE_URL, '/');
if ($basePath !== '' && str_starts_with($url, $basePath . '/')) {
    $url = substr($url, strlen($basePath) + 1);
} elseif ($basePath !== '' && $url === $basePath) {
    $url = '';
}

foreach (['amtitfcr', 'amtucr-v2'] as $prefix) {
    if (str_starts_with($url, $prefix . '/')) {
        $url = substr($url, strlen($prefix) + 1);
        break;
    }
}

if (str_starts_with($url, 'public/')) {
    $url = substr($url, 7);
}

$url = trim($url, '/');

$segments = explode('/', $url);

// 🔥 HOME
if ($url === '' || $url === 'home') {
    include __DIR__ . "/pages/home.php";
    exit;
}

// 🔥 EVENTOS (detalle por slug)
if ($segments[0] === 'eventos' && isset($segments[1])) {

    $slug = $segments[1];

    $stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ? AND active = 1 LIMIT 1");
    $stmt->execute([$slug]);

    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($post) {
        include __DIR__ . "/pages/post.php";
    } else {
        include __DIR__ . "/pages/404.php";
    }

    exit;
}

// 🔥 LISTA DE EVENTOS (opcional)
if ($segments[0] === 'eventos') {
    include __DIR__ . "/pages/eventos.php";
    exit;
}

// 🔥 NOTICIAS (preparado para futuro)
if ($segments[0] === 'noticias' && isset($segments[1])) {
    
    $slug = $segments[1];

    $stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ? AND active = 1 LIMIT 1");
    $stmt->execute([$slug]);

    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($post) {
        include __DIR__ . "/pages/post.php";
        exit;
    } else {
        include __DIR__ . "/pages/404.php";
        exit;
    }
}

// 🔥 DEFAULT → 404
include __DIR__ . "/pages/404.php";