<?php
require "../auth.php";
require "../../config/database.php";
include "../templates/header.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM carousel WHERE id=?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if($_POST){

    $title = $_POST['title'];
    $desc = $_POST['description'];
    $btn = $_POST['button_text'];
    $link = $_POST['link'];
    $active = isset($_POST['active']) ? 1:0;

    $image = $item['image'];

    if($_FILES['image']['name']){
        $image = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/carousel/".$image);
    }

    $stmt = $pdo->prepare("
    UPDATE carousel
    SET title=?,description=?,image=?,button_text=?,link=?,active=?
    WHERE id=?
    ");

    $stmt->execute([$title,$desc,$image,$btn,$link,$active,$id]);

    header("Location: index.php");
    exit;
}
?>

<h2 class="mb-4">Editar Banner del Carrusel</h2>

<div class="card p-4 shadow-sm">

<form method="POST" enctype="multipart/form-data">

<!-- TÍTULO -->
<div class="mb-3">
<label class="form-label">Título principal</label>
<input name="title" class="form-control" value="<?php echo $item['title']; ?>" required>
</div>

<!-- DESCRIPCIÓN -->
<div class="mb-3">
<label class="form-label">Descripción</label>
<textarea name="description" class="form-control" rows="3"><?php echo $item['description']; ?></textarea>
</div>

<!-- BOTÓN -->
<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Texto del botón</label>
<input name="button_text" class="form-control" value="<?php echo $item['button_text']; ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Link (URL o slug)</label>
<input name="link" class="form-control" value="<?php echo $item['link']; ?>">
<small class="text-muted">
Ej: /public/eventos/seminario-arbitraje
</small>
</div>

</div>

<!-- IMAGEN -->
<div class="mb-3">
<label class="form-label">Imagen del banner</label>

<?php if($item['image']){ ?>
    <div class="mb-2">
        <img 
        src="<?php echo '/amtitfcr/uploads/carousel/' . $item['image']; ?>" 
        style="max-width:100%; height:200px; object-fit:cover; border-radius:8px;">
    </div>
<?php } ?>

<input type="file" name="image" class="form-control" onchange="previewImage(event)">

<img id="preview" style="max-width:100%; margin-top:10px; display:none;">
</div>

<!-- ACTIVO -->
<div class="form-check mb-3">
<input type="checkbox" name="active" class="form-check-input"
<?php if($item['active']) echo 'checked'; ?>>
<label class="form-check-label">Mostrar en carrusel</label>
</div>

<!-- BOTONES -->
<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-secondary">
← Volver
</a>

<button class="btn btn-primary">
Guardar cambios
</button>

</div>

</form>

</div>

<script>
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        const img = document.getElementById('preview');
        img.src = reader.result;
        img.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<?php include "../templates/footer.php"; ?>