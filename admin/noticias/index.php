<?php
require "../auth.php";
require "../../config/database.php";

include "../templates/header_1.php";

$stmt = $pdo->query("
SELECT * FROM posts
WHERE type='evento'
ORDER BY event_date DESC
");

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4">Noticias</h2>

<a href="create.php" class="btn btn-success mb-3">Nueva noticia</a>

<table class="table table-striped">

<thead>
<tr>
<th>Título</th>
<th>Fecha</th>
<th>Activo</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

<?php foreach($items as $i){ ?>

<tr>

<td><?php echo $i['title']; ?></td>

<td><?php echo $i['event_date']; ?></td>

<td>
<?php echo $i['active'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>'; ?>
</td>

<td>

<a href="edit.php?id=<?php echo $i['id']; ?>" class="btn btn-sm btn-warning">Editar</a>

<a href="delete.php?id=<?php echo $i['id']; ?>" class="btn btn-sm btn-danger">Eliminar</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<?php include "../templates/footer.php"; ?>