<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';
require_once __DIR__ . '/includes/validation.php';

exigerAdministrateur();

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$filmEnBase = ($id !== false) ? trouverFilm($pdo, $id) : null;

if ($filmEnBase === null) {
    http_response_code(404);
    $titrePage = "Film introuvable";
    require __DIR__ . '/includes/header.php';
    echo '<h2>Film introuvable</h2><p><a href="admin-films.php">← Retour à la gestion des films</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$affiches = listerAffichesDisponibles();
$film = $filmEnBase;
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();

    $film = lireFormulaireFilm();
    $erreurs = validerFilm($film, $affiches);

    if (empty($erreurs)) {
        modifierFilm($pdo, $id, $film);
        ajouterMessageFlash("succes", "Le film « " . $film["titre"] . " » a été modifié.");
        header("Location: admin-films.php");
        exit;
    }
}

$titrePage = "Modifier un film";
$action = "film-modifier.php?id=" . $id;
$libelleDuBouton = "Enregistrer les modifications";

require __DIR__ . '/includes/header.php';
?>

<h2>Modifier « <?= echapperHtml($filmEnBase["titre"]) ?> »</h2>

<?php require __DIR__ . '/includes/formulaire-film.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
