<?php
require_once "../../config/database.php";
include "../templates/header.php";

$eventos = $pdo->query("
SELECT * FROM posts 
WHERE type='evento' 
ORDER BY event_date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Eventos</h1>

<a href="crear.php" class="btn btn-success mb-3">+ Nuevo Evento</a>

<table class="table table-hover">

<thead>
<tr>
<th>Título</th>
<th>Fecha</th>
<th>Activo</th>
<th></th>
</tr>
</thead>

<tbody>

<?php foreach($eventos as $e){ ?>

<tr>
<td><?php echo $e['title']; ?></td>
<td><?php echo $e['event_date']; ?></td>
<td><?php echo $e['active'] ? 'Sí' : 'No'; ?></td>
<td>
<a href="editar.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-primary">Editar</a>
</td>
</tr>

<?php } ?>

</tbody>

</table>

<?php include "../templates/footer.php"; ?>