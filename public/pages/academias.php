<?php

$stmt = $pdo->query("
SELECT *
FROM academias
WHERE activo=1
ORDER BY nombre ASC
");

$academias = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h1 class="text-center mb-5">Escuelas Afiliadas</h1>

<?php foreach($academias as $a){ ?>

<div class="escuela">

<img 
src="<?php echo UPLOADS_URL; ?>/academias/<?php echo $a['foto']; ?>" 
alt="<?php echo $a['nombre']; ?>">

<div class="info">

<div class="nombre">
<?php echo $a['nombre']; ?>
</div>

<div class="director">
Instructor: <?php echo $a['instructor']; ?>
</div>

<div class="direccion">
Dirección: <?php echo $a['direccion']; ?>
</div>

<div class="telefono">
Teléfono: <?php echo $a['telefono']; ?>
</div>

<div class="descripcion">
<?php echo $a['descripcion']; ?>
</div>

</div>

<a href="<?php echo BASE_URL; ?>/public/academias/<?php echo $a['id']; ?>" class="btn btn-outline-primary mt-2">
    Ver academia
</a>

</div>

<?php } ?>
