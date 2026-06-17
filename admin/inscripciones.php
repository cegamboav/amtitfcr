<?php

require_once "../config/config.php";
require_once "../config/database.php";
require_once "auth.php";

$modalidadLabels = [
    'combate' => 'Combate',
    'formas' => 'Formas',
    'combate_y_formas' => 'Combate y formas',
];

function formatMedida($valor) {
    if ($valor === null || $valor === '') {
        return '';
    }
    $n = (float) $valor;
    return $n == floor($n) ? (string) (int) $n : rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
}

// 🔥 EXPORTAR CSV (NO TOCAR HEADER)
if(isset($_GET['export'])){

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=competidores_torneo.csv');

    $output = fopen('php://output', 'w');

    fputcsv($output, [
        'nombre_competidor',
        'apellido_competidor',
        'escuela',
        'codigo_grado',
        'detalle_grado',
        'edad',
        'modalidad',
        'peso',
        'sexo'
    ]);

    $evento_id = $_GET['evento'] ?? '';

    $sql = "
    SELECT i.*, e.nombre as escuela, g.nombre_grado as detalle_grado
    FROM inscripciones_eventos i
    LEFT JOIN escuelas_web e ON i.escuela_id = e.id
    LEFT JOIN grados g ON i.codigo_grado = g.codigo_grado
    ";

    if($evento_id){
        $sql .= " WHERE i.post_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$evento_id]);
    }else{
        $stmt = $pdo->query($sql);
    }

    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

        $edad = null;
        if($row['fecha_nacimiento']){
            $fecha = new DateTime($row['fecha_nacimiento']);
            $hoy = new DateTime();
            $edad = $hoy->diff($fecha)->y;
        }

        fputcsv($output, [
            $row['nombre'],
            $row['apellido'],
            $row['escuela'],
            $row['codigo_grado'],
            $row['detalle_grado'],
            $edad,
            $modalidadLabels[$row['modalidad']] ?? $row['modalidad'],
            formatMedida($row['peso']),
            $row['sexo']
        ]);
    }

    exit;
}

// 🔥 HEADER DEL ADMIN
include "templates/header.php";

// 🔍 FILTRO
$evento_id = $_GET['evento'] ?? '';

// 🔥 EVENTOS
$eventos = $pdo->query("
SELECT id, title FROM posts 
WHERE type='evento' 
ORDER BY event_date DESC
")->fetchAll(PDO::FETCH_ASSOC);

// 🔥 CONSULTA
$sql = "
SELECT i.*, e.nombre as escuela, p.title as evento, g.nombre_grado as detalle_grado
FROM inscripciones_eventos i
LEFT JOIN escuelas_web e ON i.escuela_id = e.id
LEFT JOIN posts p ON i.post_id = p.id
LEFT JOIN grados g ON i.codigo_grado = g.codigo_grado
";

if($evento_id){
    $sql .= " WHERE i.post_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$evento_id]);
}else{
    $stmt = $pdo->query($sql);
}

$inscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="mb-4">Inscripciones</h1>

<!-- FILTRO -->
<div class="card p-3 mb-4 shadow-sm">

<form method="GET" class="row g-2">

<div class="col-md-6">
<select name="evento" class="form-select">
<option value="">Todos los eventos</option>

<?php foreach($eventos as $e){ ?>
<option value="<?php echo $e['id']; ?>" 
<?php if($evento_id == $e['id']) echo 'selected'; ?>>
<?php echo $e['title']; ?>
</option>
<?php } ?>

</select>
</div>

<div class="col-md-6 d-flex gap-2">
<button class="btn btn-primary">Filtrar</button>

<a href="?export=1<?php if($evento_id) echo '&evento='.$evento_id; ?>" 
class="btn btn-success">
Exportar CSV
</a>
</div>

</form>

</div>

<!-- TABLA -->
<div class="card p-3 shadow-sm">

<table class="table table-hover">

<thead>
<tr>
<th>Evento</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Escuela</th>
<th>Grado</th>
<th>Detalle grado</th>
<th>Edad</th>
<th>Modalidad</th>
<th>Peso</th>
<th>Altura</th>
</tr>
</thead>

<tbody>

<?php foreach($inscripciones as $i){

    $edad = '';
    if($i['fecha_nacimiento']){
        $fecha = new DateTime($i['fecha_nacimiento']);
        $hoy = new DateTime();
        $edad = $hoy->diff($fecha)->y;
    }

?>

<tr>
<td><?php echo $i['evento']; ?></td>
<td><?php echo $i['nombre']; ?></td>
<td><?php echo $i['apellido']; ?></td>
<td><?php echo $i['escuela']; ?></td>
<td><?php echo $i['codigo_grado']; ?></td>
<td><?php echo $i['detalle_grado'] ?? '-'; ?></td>
<td><?php echo $edad; ?></td>
<td><?php echo $modalidadLabels[$i['modalidad']] ?? '-'; ?></td>
<td><?php echo formatMedida($i['peso']); ?></td>
<td><?php echo formatMedida($i['estatura']); ?></td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

<?php include "templates/footer.php"; ?>