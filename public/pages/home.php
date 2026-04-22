<?php

    // 🔥 EVENTOS PRÓXIMOS
    $stmt = $pdo->query("
    SELECT * FROM posts 
    WHERE type='evento' 
    AND active = 1 
    AND event_date >= CURDATE()
    ORDER BY event_date ASC
    LIMIT 6
    ");

    $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    include __DIR__ . '/../templates/header.php';
?>

<!-- HERO -->
<section class="hero text-white">
    <div class="hero-content">
        <h1>Asociación de Taekwondo ITF Costa Rica</h1>

        <p>Disciplina, formación y excelencia en el arte del Taekwondo</p>

        <a href="#eventos" class="btn btn-primary mt-3">
        Ver próximos eventos
        </a>
    </div>
</section>

<!-- EVENTOS -->
<section id="eventos" class="container">

    <h2>Próximos Eventos</h2>

    <div class="row mt-4">

        <?php if($eventos){ 
            foreach($eventos as $e){ ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?php echo UPLOADS_URL . '/eventos/' . $e['image']; ?>" class="card-img-top">
                    <div class="card-body">
                        <h5><?php echo $e['title']; ?></h5>
                        <p class="text-muted">
                            <?php
                                $fecha = new DateTime($e['event_date']);
                                $formateador = new IntlDateFormatter('es_ES', IntlDateFormatter::MEDIUM, IntlDateFormatter::NONE);
                                echo $formateador->format($fecha);
                            ?>
                        </p>
                        <p><?php echo $e['excerpt']; ?></p>
                        <a href="<?php echo BASE_URL . '/eventos/' . $e['slug']; ?>" class="btn btn-outline-primary">
                            Ver evento
                        </a>
                    </div>
                </div>
            </div>
        <?php }  } else { ?>
            <p>No hay eventos próximos.</p>
        <?php } ?>

    </div>

</section>

<!-- SOBRE NOSOTROS -->
<section class="container">

    <h2>Sobre Nosotros</h2>

    <div class="card p-4 mt-4 shadow-sm">

        <p>
        La Asociación de Taekwondo ITF Costa Rica es la entidad oficial encargada de promover, desarrollar y regular la práctica del Taekwondo ITF en el país. Nuestro objetivo es formar atletas íntegros, fomentar la disciplina y representar los valores del arte marcial tanto a nivel nacional como internacional.
        </p>

        <p>
        A través de eventos, seminarios y competencias, trabajamos continuamente para fortalecer la comunidad, elevar el nivel técnico y brindar oportunidades de crecimiento a estudiantes e instructores.
        </p>

        <a href="<?php echo BASE_URL; ?>/acerca" class="btn btn-primary mt-3">
        Conócenos
        </a>

    </div>

</section>

<!-- ACADEMIAS -->
<section class="container">

    <h2>Academias</h2>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="escuela text-center">
                <h5>Encuentra una academia</h5>
                <p>Busca la academia más cercana y comienza tu entrenamiento.</p>
                <a href="<?php echo BASE_URL; ?>/academias" class="btn btn-outline-primary">
                    Ver academias
                </a>
            </div>
        </div>

    </div>

</section>

<!-- NOTICIAS -->
<section class="container">

    <h2>Noticias</h2>

    <p class="mt-3">Próximamente estaremos compartiendo noticias y actualizaciones importantes.</p>

</section>

<!-- MIEMBROS -->
<section class="container text-center">

    <h2>Miembros</h2>

    <p class="mt-3">Accede a la plataforma exclusiva para miembros.</p>

    <a href="https://amtucr.com/login.html" class="btn btn-success">
        Ingresar
    </a>

</section>

<?php include __DIR__ . '/../templates/footer.php'; ?>
