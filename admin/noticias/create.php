<?php
require "../auth.php";
require "../../config/database.php";
require "../helpers.php";

include "../templates/header.php";

if($_POST){

$title = $_POST['title'];
$slug = generarSlug($title);
$excerpt = $_POST['excerpt'];
$content = $_POST['content'];
$date = $_POST['event_date'];
$link = $_POST['registration_link'];
$active = isset($_POST['active']) ? 1:0;

$image = '';

if($_FILES['image']['name']){
    $image = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/noticias/".$image);
}

$stmt = $pdo->prepare("
INSERT INTO posts
(type,title,slug,excerpt,content,image,event_date,registration_link,active)
VALUES ('noticia',?,?,?,?,?,?,?,?)
");

$stmt->execute([$title,$slug,$excerpt,$content,$image,$date,$link,$active]);

header("Location: index.php");
}
?>

<h2 class="mb-4">Nueva noticia</h2>

<form method="POST" enctype="multipart/form-data" class="card p-4">

<div class="mb-3">
<label>Título</label>
<input name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>Resumen</label>
<textarea name="excerpt" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Contenido</label>
<textarea name="content" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Fecha</label>
<input type="date" name="event_date" class="form-control">
</div>

<div class="mb-3">
<label>Link inscripción</label>
<input name="registration_link" class="form-control">
</div>

<div class="mb-3">
<label>Imagen</label>
<input type="file" name="image" class="form-control">
</div>

<div class="form-check mb-3">
<input type="checkbox" name="active" class="form-check-input" checked>
<label>Activo</label>
</div>

<button class="btn btn-primary">Guardar</button>

</form>

<?php include "../templates/footer.php"; ?>