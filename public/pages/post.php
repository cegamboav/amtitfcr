<?php

include __DIR__ . '/../templates/header.php';

// ✅ PROCESAR FORMULARIO (SOLO UNA VEZ)
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    // 🔍 1. VALIDAR SI ESCUELA YA EXISTE
    $stmt = $pdo->prepare("SELECT id FROM escuelas_web WHERE nombre = ?");
    $stmt->execute([$_POST['escuela_nombre']]);
    $escuela = $stmt->fetch();

    if($escuela){
        $escuela_id = $escuela['id'];
    }else{

        // ✅ CREAR ESCUELA
        $escuela_id = null;

// 👉 SI seleccionó existente
if($_POST['escuela_select'] !== 'nueva'){
    $escuela_id = $_POST['escuela_select'];
    }else{

        // 👉 crear nueva
        $stmt = $pdo->prepare("
        INSERT INTO escuelas_web
        (nombre,direccion,telefono,nombre_profesor,email_profesor,telefono_profesor)
        VALUES (?,?,?,?,?,?)
        ");

        $stmt->execute([
            $_POST['escuela_nombre'],
            $_POST['escuela_direccion'],
            $_POST['escuela_telefono'],
            $_POST['profesor_nombre'],
            $_POST['profesor_email'],
            $_POST['profesor_telefono']
        ]);

        $escuela_id = $pdo->lastInsertId();
    }
    }

    // ✅ INSERTAR INSCRIPCIÓN
    $stmt = $pdo->prepare("
    INSERT INTO inscripciones_eventos
    (post_id,nombre,apellido,escuela_id,codigo_grado,fecha_nacimiento,sexo,peso,estatura,modalidad)
    VALUES (?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->execute([
        $_POST['post_id'],
        $_POST['nombre'],
        $_POST['apellido'],
        $escuela_id,
        $_POST['codigo_grado'],
        $_POST['fecha_nacimiento'],
        $_POST['sexo'],
        $_POST['peso'],
        $_POST['estatura'],
        $_POST['modalidad']
    ]);

    // 🔁 REDIRECCIÓN (ANTI DUPLICADOS)
    header("Location: " . $_SERVER['REQUEST_URI'] . "&success=1");
    exit;
}


// 🔍 OBTENER POST
$stmt = $pdo->prepare("
SELECT posts.*, categories.name as category_name
FROM posts
LEFT JOIN categories ON posts.category_id = categories.id
WHERE posts.slug = ? AND posts.active = 1
");
$stmt->execute([$slug]);

$post = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$post){
    include "404.php";
    return;
}

?>

<!-- ✅ MENSAJE -->
<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success">
    Inscripción realizada correctamente
</div>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-text {
            background: rgba(0, 0, 0, 0.6);
            display: inline-block;
            padding: 10px 15px;
            border-radius: 8px;
        }
        .hero-content h1,
        .hero-content p {
            text-shadow: 0 2px 6px rgba(0,0,0,0.7);
            background: rgba(0, 0, 0, 0.6);
        }
    </style>
</head>


<?php } ?>

<!--
<a href="<?php echo BASE_URL . '/'; ?>" class="btn btn-secondary mb-3">
    Volver atrás
</a>
-->

<!-- HERO -->
<div class="event-hero" style="background-image: url('<?php echo UPLOADS_URL . '/eventos/' . $post['image']; ?>');">
    <div class="event-overlay"></div>

    <div class="event-hero-content">

        <h1 style="background: rgba(0, 0, 0, 0.6);display: inline-block;border-radius: 8px;padding: 10px 15px;"><?php echo $post['title']; ?></h1>

        <?php if($post['event_date']){ 
            $fecha = new DateTime($post['event_date']);

            $formateador = new IntlDateFormatter(
                'es_ES',
                IntlDateFormatter::LONG,
                IntlDateFormatter::NONE
            );?>

        <p></p>
        <p class="event-date" style="background: rgba(0, 0, 0, 0.6);display: inline-block;border-radius: 8px;padding: 10px 15px;">
            📅 
            <?php echo $formateador->format($fecha); ?>
        </p>
        <?php } ?>

        <?php if($post['allow_registration']){ ?>
            <div class="text-center mt-4">
                <a href="?inscribirse=1&#formulario" class="btn btn-success btn-lg">
                    Inscribirme ahora
                </a>
            </div>
        <?php } ?>

    </div>

</div>
    <div class="container mt-4">
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="info-card">
                    📅 <strong>Fecha</strong><br>
                    <?php 
                    $fecha = new DateTime($post['event_date']);

                    $formateador = new IntlDateFormatter(
                        'es_ES',
                        IntlDateFormatter::LONG,
                        IntlDateFormatter::NONE
                    );          
                         echo $formateador->format($fecha);
                    ?>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="info-card">
                    📍 <strong>Lugar</strong><br>
                    San José
                </div>
            </div>

            <div class="col-md-4 mb-3">
            <div class="info-card">
                🥋 <strong>Tipo</strong><br>
                Seminario
            </div>
        </div>
    </div>
</div>



<?php if(isset($_GET['inscribirse']) && $post['allow_registration']){ ?>
    <hr>
    <div class="form-bg" style="background-image: url('<?php echo UPLOADS_URL . '/eventos/' . $post['image']; ?>');">
        <div id="formulario" class="container mt-5">
            <?php include "form-inscripcion.php"; ?>
        </div>
    </div>
<?php } ?>

<!--
<?php if($post['image']){ ?>
    <img src="<?php echo UPLOADS_URL . '/' . $post['image']; ?>" class="img-fluid mb-4">
<?php } ?>
-->

<div class="container mt-4">
    <div class="card p-4 shadow-sm">
        <?php echo nl2br($post['content']); ?>
    </div>
</div>

<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href'))
                .scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>