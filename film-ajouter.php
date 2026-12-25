<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';
require_once __DIR__ . '/includes/validation.php';

exigerAdministrateur();

$affiches = listerAffichesDisponibles();
$film = FILM_VIDE;
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();

    $film = lireFormulaireFilm();
    $erreurs = validerFilm($film, $affiches);

    if (empty($erreurs)) {
        ajouterFilm($pdo, $film);
        ajouterMessageFlash("succes", "Le film « " . $film["titre"] . " » a été ajouté. Il n'a pas encore de séance programmée.");
        header("Location: admin-films.php");
        exit;
    }
}

$titrePage = "Ajouter un film";
$action = "film-ajouter.php";
$libelleDuBouton = "Ajouter le film";

require __DIR__ . '/includes/header.php';
?>

<h2>Ajouter un film</h2>

<?php require __DIR__ . '/includes/formulaire-film.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
