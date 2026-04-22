<?php

$stmt = $pdo->query("
SELECT *
FROM posts
WHERE type='evento'
AND active=1
ORDER BY event_date DESC
");

$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h1>Eventos</h1>

<div class="row">

    <?php foreach($eventos as $evento){ ?>

        <div class="col-md-4 mb-4">

            <div class="card">

                <?php if($evento['image']){ ?>
                    <img 
                    src="/uploads/<?= $post['image'] ?: 'default.jpg' ?>" alt="" 
                    class="card-img-top">
                <?php } ?>

                <div class="card-body">
                    <h5 class="card-title">
                        <?php echo $evento['title']; ?>
                    </h5>

                    <p>
                        <?php echo $evento['excerpt']; ?>
                    </p>

                    <a 
                        href="<?php echo BASE_URL; ?>/public/eventos/<?php echo $evento['slug']; ?>" 
                        class="btn btn-primary">
                        Ver evento
                    </a>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

