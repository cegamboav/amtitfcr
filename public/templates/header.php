<?php
    require_once __DIR__ . "/../../config/config.php";
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AMTCR</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">

    <style>
        .logo img {
            height: 151px;   /* 👈 controla el tamaño */
            width: auto;    /* 👈 mantiene proporción */
        }
        .navbar {
            display: flex;
            align-items: right;
            height: 140px;
        }

        .logo img {
            transition: transform 0.2s ease;
        }

        .logo img:hover {
            transform: scale(1.05);
        }
        @media (max-width: 768px) {
            .logo img {
                height: 100px;
            }
        }
    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <!--
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>/public/">
            AMTCR
        </a>
        -->
    
        <nav class="navbar">
            <div class="logo">
                <img src="/uploads/base/logo_asociacion.png" alt="Logo">
            </div>
        </nav>

<!--
         <img src="/uploads/base/logo_asociacion.png" alt="AMTCR" class="card-img-top"> 
         -->

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/">Inicio</a>
                </li>

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Publicaciones
                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item" href="<?php echo BASE_URL; ?>/public/noticias">Noticias</a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="/eventos">Eventos</a>
                        </li>

                    </ul>

                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/academias">Academias</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/galeria">Galería</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/recursos">Recursos</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/resultados">Resultados</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/acerca">Acerca</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="https://amtucr.com/login.html">Miembros</a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<div class="container mt-4"></div>

