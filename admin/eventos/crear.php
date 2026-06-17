<?php include "../templates/header.php"; ?>

<h1>Crear Evento</h1>

<form action="guardar.php" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">

    <input type="hidden" name="type" value="evento">

    <!-- TÍTULO -->
    <div class="mb-3">
        <label>Título</label>
        <input name="title" id="title" class="form-control" required>
    </div>

    <!-- SLUG -->
    <div class="mb-3">
        <label>Slug</label>
        <input name="slug" id="slug" class="form-control" readonly>
        <small class="text-muted">Se genera automáticamente</small>
    </div>

    <!-- FECHA -->
    <div class="mb-3">
        <label>Fecha del evento</label>
        <input type="date" name="event_date" class="form-control">
    </div>

    <!-- IMAGEN -->
    <div class="mb-3">
        <label>Imagen</label>
        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
    </div>

    <img id="preview" style="max-width:200px; display:none; margin-bottom:15px;">

    <!-- CONTENIDO -->
    <div class="mb-3">
        <label>Contenido</label>
        <textarea name="content" class="form-control" rows="5"></textarea>
    </div>

    <!-- RESUMEN -->
    <div class="mb-3">
        <label>Resumen</label>
        <textarea name="excerpt" class="form-control" rows="2"></textarea>
    </div>

    <!-- INSCRIPCIÓN -->
    <div class="form-check mb-3">
        <input type="checkbox" name="allow_registration" value="1" class="form-check-input">
        <label class="form-check-label">Permitir inscripción</label>
    </div>

    <button class="btn btn-success">Guardar</button>

</form>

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
    document.getElementById('title').addEventListener('input', function(){

        let slug = this.value
            .toLowerCase()
            .normalize("NFD").replace(/[\u0300-\u036f]/g, "") // quitar acentos
            .replace(/[^a-z0-9]+/g, '-') // espacios → -
            .replace(/(^-|-$)/g, ''); // quitar - al inicio/fin

        document.getElementById('slug').value = slug;
    });
</script>

<?php include "../templates/footer.php"; ?>