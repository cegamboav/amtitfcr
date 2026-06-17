<?php

    $stmt = $pdo->query("SELECT id, nombre FROM escuelas_web ORDER BY nombre");
    $escuelas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // cargar grados
    $stmt = $pdo->query("SELECT codigo_grado, nombre_grado FROM grados ORDER BY codigo_grado");
    $grados = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section id="formulario" class="container">

    <form method="POST" class="card p-4 shadow-lg"
    style="max-width:700px;margin:auto;border-radius:15px;">

        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">

        <!-- COMPETIDOR -->

        <h5>Datos del competidor</h5>

        <input name="nombre" placeholder="Nombre" class="form-control mb-2" required>
        <input name="apellido" placeholder="Apellido" class="form-control mb-2" required>

        <label>Fecha nacimiento</label>
        <input type="date" name="fecha_nacimiento" class="form-control mb-2" required>

        <select name="sexo" class="form-control mb-2">
            <option value="1">Masculino</option>
            <option value="2">Femenino</option>
        </select>

        <input type="number" step="0.1" name="peso" placeholder="Peso (Kg)" class="form-control mb-2">
        <input type="number" name="estatura" placeholder="Estatura (cm)" class="form-control mb-2">

        <select name="codigo_grado" class="form-control mb-3" required>
            <option value="">Seleccione grado</option>
                <?php foreach($grados as $g){ ?>
                    <option value="<?php echo $g['codigo_grado']; ?>">
                <?php echo $g['nombre_grado']; ?>
            </option>
            <?php } ?>
        </select>

        <h5 class="mb-2">Modalidad</h5>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="modalidad" id="modalidad_combate" value="combate" required>
                <label class="form-check-label" for="modalidad_combate">Combate</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="modalidad" id="modalidad_formas" value="formas" required>
                <label class="form-check-label" for="modalidad_formas">Formas</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="modalidad" id="modalidad_ambas" value="combate_y_formas" required>
                <label class="form-check-label" for="modalidad_ambas">Combate y formas</label>
            </div>
        </div>

        <h5>Escuela</h5>

        <select name="escuela_select" id="escuelaSelect" class="form-control mb-2">
            <option value="">Seleccione escuela</option>
            <?php foreach($escuelas as $e){ ?>
            <option value="<?php echo $e['id']; ?>">
                <?php echo $e['nombre']; ?>
            </option>
            <?php } ?>
            <option value="nueva">➕ Crear nueva escuela</option>
        </select>

        <div id="nuevaEscuelaBox" style="display:none;">

            <h6>Nueva escuela</h6>

            <input name="escuela_nombre" placeholder="Nombre de la escuela" class="form-control mb-2">

            <input name="escuela_direccion" placeholder="Dirección" class="form-control mb-2">

            <input name="escuela_telefono" placeholder="Teléfono" class="form-control mb-3">

            <h6>Profesor</h6>

            <input name="profesor_nombre" placeholder="Nombre del profesor" class="form-control mb-2">

            <input name="profesor_email" placeholder="Email profesor" class="form-control mb-2">

            <input name="profesor_telefono" placeholder="Teléfono profesor" class="form-control mb-3">

        </div>

        <button class="btn btn-primary">Inscribirse</button>

        <script>
            document.getElementById('escuelaSelect').addEventListener('change', function(){

                let box = document.getElementById('nuevaEscuelaBox');

                if(this.value === 'nueva'){
                    box.style.display = 'block';
                }else{
                    box.style.display = 'none';
                }

            });
        </script>
    </form>

</section>
