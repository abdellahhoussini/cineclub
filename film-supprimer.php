<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdministrateur();

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$film = ($id !== false) ? trouverFilm($pdo, $id) : null;

if ($film === null) {
    ajouterMessageFlash("echec", "Ce film n'existe pas (ou plus).");
    header("Location: admin-films.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();

    supprimerFilm($pdo, $id);
    ajouterMessageFlash("succes", "Le film « " . $film["titre"] . " » a été supprimé.");

    header("Location: admin-films.php");
    exit;
}

$idsDesSeances = idsDesSeancesDuFilm($pdo, $id);
$nombreDePlacesReservees = 0;
foreach ($idsDesSeances as $idSeance) {
    $nombreDePlacesReservees += count(placesOccupees($pdo, $idSeance));
}

$titrePage = "Supprimer un film";
require __DIR__ . '/includes/header.php';
?>

<h2>Supprimer un film</h2>

<div class="erreurs">
    <p>
        Voulez-vous vraiment supprimer « <strong><?= echapperHtml($film["titre"]) ?></strong> »
        (<?= echapperHtml($film["realisateur"]) ?>, <?= formaterDuree($film["duree_en_minutes"]) ?>) ?
    </p>
    <?php if (count($idsDesSeances) > 0): ?>
        <p>
            Ses <?= count($idsDesSeances) ?> séance(s) seront aussi supprimées,
            ainsi que les <?= $nombreDePlacesReservees ?> place(s) déjà réservée(s).
        </p>
    <?php endif; ?>
    <p>Cette action est <strong>définitive</strong>.</p>
</div>

<form method="post" action="film-supprimer.php?id=<?= $id ?>">
    <?= champCsrf() ?>
    <div class="actions-formulaire">
        <button type="submit" class="danger">Oui, supprimer</button>
        <a href="admin-films.php">Annuler</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
