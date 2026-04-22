<?php
require "../auth.php";
require "../../config/database.php";
require "../helpers.php";

include "../templates/header.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if($_POST){

$title = $_POST['title'];
$slug = generarSlug($title);
$excerpt = $_POST['excerpt'];
$content = $_POST['content'];
$date = $_POST['event_date'];
$link = $_POST['registration_link'];
$active = isset($_POST['active']) ? 1:0;

$image = $item['image'];

if($_FILES['image']['name']){
    $image = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/noticias/".$image);
}

$stmt = $pdo->prepare("
UPDATE posts
SET title=?,slug=?,excerpt=?,content=?,image=?,event_date=?,registration_link=?,active=?
WHERE id=?
");

$stmt->execute([$title,$slug,$excerpt,$content,$image,$date,$link,$active,$id]);

header("Location: index.php");
}
?>

<h2 class="mb-4">Editar Noticia</h2>

<form method="POST" enctype="multipart/form-data" class="card p-4">

<input name="title" value="<?php echo $item['title']; ?>" class="form-control mb-3">

<textarea name="excerpt" class="form-control mb-3"><?php echo $item['excerpt']; ?></textarea>

<textarea name="content" class="form-control mb-3"><?php echo $item['content']; ?></textarea>

<input type="date" name="event_date" value="<?php echo $item['event_date']; ?>" class="form-control mb-3">

<input name="registration_link" value="<?php echo $item['registration_link']; ?>" class="form-control mb-3">

<input type="file" name="image" class="form-control mb-3">

<div class="form-check mb-3">
<input type="checkbox" name="active" <?php if($item['active']) echo 'checked'; ?>>
<label>Activo</label>
</div>

<button class="btn btn-primary">Actualizar</button>

</form>

<?php include "../templates/footer.php"; ?>