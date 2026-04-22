<?php 
require_once __DIR__ . '/../auth.php'; 
require_once __DIR__ . '/../../config/config.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    background:#1e293b;
    color:white;
    padding:20px;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    padding:10px;
    text-decoration:none;
    border-radius:8px;
}

.sidebar a:hover{
    background:#334155;
    color:white;
}

.content{
    margin-left:250px;
    padding:20px;
}
</style>

</head>

<body>

<div class="sidebar">

<h4>Admin</h4>

<a href="<?php echo BASE_URL; ?>/admin/dashboard.php">Dashboard</a>

<a href="<?php echo BASE_URL; ?>/admin/eventos/index.php">Eventos</a>
<!--
<a href="<?php echo BASE_URL; ?>/admin/carousel/index.php">Carrusel</a>
-->
<a href="<?php echo BASE_URL; ?>/admin/inscripciones.php">Inscripciones</a>

<a href="<?php echo BASE_URL; ?>/admin/logout.php" class="mt-3 text-danger">Salir</a>

</div>

<div class="content">
