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
        $allow = isset($_POST['allow_registration']) ? 1 : 0;

        $image = $item['image'];

        

        if(!empty($_FILES['image']['name'])){

            // 🔒 Validar tipo real del archivo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);

            $allowed = ['image/jpeg','image/png','image/webp'];

            if(!in_array($mime, $allowed)){
                die("Formato de imagen no permitido");
            }

            // 🧹 Limpiar nombre
            $originalName = $_FILES['image']['name'];
            $cleanName = preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $originalName);
            $cleanName = strtolower($cleanName);

            // 🆔 Nombre único
            $newImage = time().'_'.$cleanName;

            

            $uploadDir = __DIR__ . "/../../public/uploads/eventos/";
            $uploadPath = $uploadDir . $newImage;

            // 📦 Subir archivo
            if(move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)){
                echo "SUBIO OK";
                $image = $newImage; // se reemplaza
            } else {
                echo "FALLO SUBIDA";
            }
            
        }

        $stmt = $pdo->prepare("
        UPDATE posts SET
        title=?, content=?, excerpt=?, image=?, event_date=?, allow_registration=?
        WHERE id=?
        ");

        $stmt->execute([
            $_POST['title'],
            $_POST['content'],
            $_POST['excerpt'],
            $image,
            $_POST['event_date'],
            isset($_POST['allow_registration']) ? 1 : 0,
            $_POST['id']
        ]);

        header("Location: index.php");
    }
    
?>

<h2 class="mb-4">Editar evento</h2>

<form method="POST" enctype="multipart/form-data" class="card p-4">
    <input type="hidden" name="id" value="<?= $item['id'] ?>">

    <div class="mb-3">
        <label>Título</label>
        <input name="title" id="title" value="<?php echo $item['title']; ?>"  class="form-control mb-3" required>
    </div>

    <!-- CONTENIDO -->
    <div class="mb-3">
        <label>Contenido</label>
        <textarea name="content" class="form-control" rows="5"><?php echo $item['content']; ?></textarea>
    </div>

    <!-- RESUMEN -->
    <div class="mb-3">
        <label>Resumen</label>
        <textarea name="excerpt" class="form-control" rows="2"><?php echo $item['excerpt']; ?></textarea>
    </div>

    <!-- FECHA -->
    <div class="mb-3">
        <label>Fecha del evento</label>
        <input type="date" name="event_date" value="<?php echo $item['event_date']; ?>" class="form-control">
    </div>

    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)" id="imageInput">

    <img id="preview" style="max-width:150px; display:none; margin-top:10px;">

    <?php if(!empty($item['image'])): ?>
        <div style="margin-bottom:10px;">
            <label>Imagen actual:</label><br>
            <img src="/uploads/eventos/<?= $item['image'] ?>" style="max-width:150px; border-radius:8px;">
        </div>
    <?php endif; ?>

    <div class="form-check mb-3">
        <input type="checkbox" name="allow_registration" value="1"
        <?php if($item['allow_registration']) echo 'checked'; ?>>
        <label class="form-check-label">Permitir inscripción</label>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="active" value="1" <?php if($item['active']) echo 'checked'; ?>>
        <label>Activo</label>
    </div>

    <button class="btn btn-primary">Actualizar</button>

    

</form>
<script>
    document.getElementById('imageInput').addEventListener('change', function(e){
        const file = e.target.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(e){
                const preview = document.getElementById('preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include "../templates/footer.php"; ?>
