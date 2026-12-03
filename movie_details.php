<?php
require_once "libs/pdo.php";
require_once "libs/movie.php";
require_once "templates/header.php";

$movie = getMovieById($pdo, (int) $_GET['id']);
?>

<div class="container px-4 py-5">
    <?php if ($movie) { ?>
        <h1 class="pb-2 border-bottom"><?= $movie["title"] ?></h1>
        <p class="lead"><?= $movie["summary"] ?></p>
        <p>Date de sortie : <?= $movie["release_date"] ?></p>
    <?php } else { ?>
        <p>Film introuvable.</p>
    <?php } ?>
    <a href="index.php" class="btn btn-outline-primary">Retour aux films</a>
</div>

<?php require_once "templates/footer.php" ?>