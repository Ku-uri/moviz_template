<?php
require_once "libs/movie.php";
require_once "templates/header.php";

$movie = getMovieByIndex($_GET['id']);
?>

<div class="container px-4 py-5">
    <h1 class="pb-2 border-bottom"><?= $movie['title'] ?></h1>
    <p class="lead"><?= $movie['summary'] ?></p>
    <p>Date de sortie : <?= $movie['release_date'] ?></p>
    <a href="index.php" class="btn btn-outline-primary">Retour aux films</a>
</div>

<?php require_once "templates/footer.php" ?>