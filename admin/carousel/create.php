<?php
require "../auth.php";
require "../../config/database.php";

include "../templates/header.php";

if($_POST){

$title = $_POST['title'];
$desc = $_POST['description'];
$btn = $_POST['button_text'];
$link = $_POST['link'];
$active = isset($_POST['active']) ? 1:0;

$image = '';

if($_FILES['image']['name']){
    $image = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/carousel/".$image);
}

$stmt = $pdo->prepare("
INSERT INTO carousel (title,description,image,button_text,link,active)
VALUES (?,?,?,?,?,?)
");

$stmt->execute([$title,$desc,$image,$btn,$link,$active]);

header("Location: index.php");
}
?>

<h2 class="mb-4">Nuevo anuncio</h2>

<form method="POST" enctype="multipart/form-data" class="card p-4">

<div class="mb-3">
<label>Título</label>
<input name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>Descripción</label>
<textarea name="description" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Texto botón</label>
<input name="button_text" class="form-control">
</div>

<div class="mb-3">
<label>Link</label>
<input name="link" class="form-control">
</div>

<div class="mb-3">
<label>Imagen</label>
<input type="file" name="image" class="form-control" required>
</div>

<div class="form-check mb-3">
<input type="checkbox" name="active" class="form-check-input" checked>
<label class="form-check-label">Activo</label>
</div>

<button class="btn btn-primary">Guardar</button>

</form>

<?php include "../templates/footer.php"; ?>