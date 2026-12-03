<?php
function getMovies ():array {
    $movies = [
        ["title" => "Ted", "summary" => "Un homme vit avec son ours en peluche devenu vivant, grossier et fêtard.", "release_date" => "2012", "image" => "assets/ted_60c7425cbfaba_0.jpg"],
        ["title" => "Les dents de la mer", "summary" => "Un requin blanc géant sème la terreur sur les plages d'une petite station balnéaire.", "release_date" => "1975", "image" => "assets/jaws.jpg"],
        ["title" => "Bienvenue chez les Ch'tis", "summary" => "Un directeur de La Poste est muté dans le Nord et découvre la chaleur des Ch'tis.", "release_date" => "2008", "image" => "assets/program-card-landscape-bienvenue-chez-les-chtis-e00135-d199dc-0@3x.jpg"],
        ["title" => "Oppenheimer", "summary" => "Oppenheimer, réalisé par Christopher Nolan, suit le physicien J. Robert Oppenheimer de la création de la première bombe atomique à sa disgrâce politique en pleine guerre froide", "release_date" => "2023", "image" => "assets/profile_nextgen-web-herolandscape-1920x.jpg"],
    ];

    return $movies;
};
?>

<?php
function getMovieByIndex (int $index) {
    $movies = getMovies();
    return $movies[$index];
};
?>