<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

$titrePage = "Programme";

$texteRecherche = $_GET["recherche"] ?? "";
if (!is_string($texteRecherche)) {
    $texteRecherche = "";
}
$texteRecherche = trim($texteRecherche);

$films = chargerFilms($pdo);
$seances = chargerSeances($pdo);
$filmsAffiches = chargerFilms($pdo, $texteRecherche);

$nombreDePlacesReservees = 0;
foreach ($seances as $idSeance => $seance) {
    $nombreDePlacesReservees += count(placesOccupees($pdo, $idSeance));
}
$nombreDePlacesProposees = count($seances) * PLACES_DANS_LA_SALLE;
$tauxDeRemplissageEnPourcent = ($nombreDePlacesProposees > 0)
    ? $nombreDePlacesReservees / $nombreDePlacesProposees * 100
    : 0;

require __DIR__ . '/includes/header.php';
?>

<h2>Programme</h2>
<p><?= count($films) ?> films à l'affiche, <?= PLACES_DANS_LA_SALLE ?> places par séance.</p>

<form class="formulaire-recherche" method="get" action="programme.php">
    <input type="search" name="recherche" value="<?= echapperHtml($texteRecherche) ?>"
           placeholder="Rechercher un film, un réalisateur, un genre…"
           aria-label="Rechercher un film">
    <button type="submit">Rechercher</button>
</form>

<?php if ($texteRecherche !== ""): ?>
    <p class="resultat-recherche">
        <?php if (count($filmsAffiches) === 0): ?>
            Aucun film ne correspond à « <?= echapperHtml($texteRecherche) ?> ».
        <?php else: ?>
            <?= count($filmsAffiches) ?> film(s) trouvé(s) pour « <?= echapperHtml($texteRecherche) ?> ».
        <?php endif; ?>
        <a href="programme.php">Afficher tous les films</a>
    </p>
<?php endif; ?>

<?php foreach ($filmsAffiches as $idFilm => $film): ?>

    <section class="film">

        <?php if ($film["image"] !== ""): ?>
            <img class="film-affiche"
                 src="<?= echapperHtml($film["image"]) ?>"
                 alt="Affiche du film <?= echapperHtml($film["titre"]) ?>">
        <?php endif; ?>

        <div class="film-informations">

            <h3>
                <?= echapperHtml($film["titre"]) ?>
                <?php if ($film["est_nouveau"]): ?>
                    <span class="badge">Nouveau</span>
                <?php endif; ?>
            </h3>

            <p class="infos">
                <?= echapperHtml($film["realisateur"]) ?> ·
                <?= echapperHtml($film["genre"]) ?> ·
                <?= formaterDuree($film["duree_en_minutes"]) ?>
            </p>

            <?php $seancesDuFilm = seancesDuFilm($seances, $idFilm); ?>

            <?php if (count($seancesDuFilm) === 0): ?>
                <p><em>Aucune séance programmée pour le moment.</em></p>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Disponibilité</th>
                        <th>Réservation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($seancesDuFilm as $idSeance => $seance): ?>
                        <?php $placesLibres = nombreDePlacesLibres($pdo, $idSeance); ?>
                        <tr>
                            <td><?= formaterDate($seance["date"]) ?></td>
                            <td><?= $seance["heure"] ?></td>
                            <td><?= texteDisponibilite($placesLibres) ?></td>
                            <td>
                                <?php if ($placesLibres > 0): ?>
                                    <a href="reservation.php?film=<?= $idFilm ?>&amp;seance=<?= $idSeance ?>">Réserver</a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>

        </div>
    </section>

<?php endforeach; ?>

<p>
    Taux de remplissage global :
    <strong><?= number_format($tauxDeRemplissageEnPourcent, 1, ',', ' ') ?> %</strong>
</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
