<?php

$stmt = $pdo->query("SELECT * FROM carousel WHERE active = 1 ORDER BY position ASC");
$slides = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <!-- INDICADORES -->
    <div class="carousel-indicators">

        <?php foreach($slides as $index => $slide){ ?>

        <button 
            type="button" 
            data-bs-target="#mainCarousel" 
            data-bs-slide-to="<?php echo $index; ?>" 
            <?php if($index==0) echo 'class="active"'; ?>>
        </button>

        <?php } ?>

    </div>

<div class="carousel-inner">

<?php

$first=true;

foreach($slides as $slide){

?>

<div 
class="carousel-item <?php if($first){echo 'active'; $first=false;} ?>"
data-bs-interval="<?php echo $slide['duration']; ?>"
>

<img 
src="<?php echo UPLOADS_URL; ?>/carousel/<?php echo $slide['image']; ?>" 
class="d-block w-100">

<div class="carousel-caption">

<h3><?php echo $slide['title']; ?></h3>

<p><?php echo $slide['description']; ?></p>

<?php if($slide['button_text']){ ?>

<a 
href="<?php echo BASE_URL . '' . $slide['link']; ?>"

class="btn btn-primary">

<?php echo $slide['button_text']; ?>

</a>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

<button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">

<span class="carousel-control-prev-icon"></span>

</button>

<button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">

<span class="carousel-control-next-icon"></span>

</button>

</div>

