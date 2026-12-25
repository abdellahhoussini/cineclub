<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

$titrePage = "Réservation";

$films = chargerFilms($pdo);
$seances = chargerSeances($pdo);

exigerConnexion();

$titrePage = "Réservation";

$idFilmChoisi = (int) ($_GET["film"] ?? 0);
$idSeanceChoisie = (int) ($_GET["seance"] ?? 0);

$filmChoisi = $films[$idFilmChoisi] ?? null;
$seanceChoisie = $seances[$idSeanceChoisie] ?? null;

if ($seanceChoisie !== null && $seanceChoisie["id_film"] !== $idFilmChoisi) {
    $seanceChoisie = null;
    $idSeanceChoisie = 0;
}

$messagesDErreur = [];
$nomDuClient = utilisateurConnecte()["nom"] ?? "Client";
$placesCochees = [];
$confirmation = null;

$leClientAEnvoyeLeFormulaire = ($_SERVER["REQUEST_METHOD"] === "POST") && ($seanceChoisie !== null);

if ($leClientAEnvoyeLeFormulaire) {
    verifierCsrf();

    $placesEnvoyees = $_POST["places"] ?? [];
    if (!is_array($placesEnvoyees)) {
        $placesEnvoyees = [];
    }

    foreach ($placesEnvoyees as $valeurEnvoyee) {
        $numeroDePlace = (int) $valeurEnvoyee;

        $numeroExisteDansLaSalle = ($numeroDePlace >= 1) && ($numeroDePlace <= PLACES_DANS_LA_SALLE);
        $placeDejaDansLaListe = in_array($numeroDePlace, $placesCochees, true);

        if ($numeroExisteDansLaSalle && !$placeDejaDansLaListe) {
            $placesCochees[] = $numeroDePlace;
        }
    }
    sort($placesCochees);

    if (count($placesCochees) === 0) {
        $messagesDErreur[] = "Choisissez au moins une place sur le plan.";
    }

    if (count($messagesDErreur) === 0) {
        try {
            enregistrerReservation($pdo, $idSeanceChoisie, $nomDuClient, $placesCochees);

            $confirmation = [
                "nom_du_client"  => $nomDuClient,
                "nombre_places"  => count($placesCochees),
                "noms_places"    => nomsDesPlacesEnTexte($placesCochees),
                "prix_total"     => calculerPrixTotal(count($placesCochees)),
            ];

            $nomDuClient = utilisateurConnecte()["nom"] ?? "Client";
            $placesCochees = [];
        } catch (RuntimeException $problemeRencontre) {
            $messagesDErreur[] = $problemeRencontre->getMessage();
        }
    }
}

$placesOccupees = [];
if ($seanceChoisie !== null) {
    $placesOccupees = placesOccupees($pdo, $idSeanceChoisie);
}

$nombreDePlacesLibres = PLACES_DANS_LA_SALLE - count($placesOccupees);
$laSalleEstComplete = ($nombreDePlacesLibres === 0);

$placesCochees = array_values(array_diff($placesCochees, $placesOccupees));

require __DIR__ . '/includes/header.php';
?>

<h2>Réservation</h2>

<form method="get" action="reservation.php">
    <label for="film">Film</label>
    <select name="film" id="film" onchange="this.form.submit()">
        <option value="">— Choisir un film —</option>
        <?php foreach ($films as $idFilm => $film): ?>
            <?php $attributSelected = ($idFilm === $idFilmChoisi) ? 'selected' : ''; ?>
            <option value="<?= $idFilm ?>" <?= $attributSelected ?>><?= echapperHtml($film["titre"]) ?></option>
        <?php endforeach; ?>
    </select>

    <?php if ($filmChoisi !== null && count(seancesDuFilm($seances, $idFilmChoisi)) === 0): ?>
        <p><em>Aucune séance n'est programmée pour ce film.</em></p>
    <?php elseif ($filmChoisi !== null): ?>
        <label for="seance">Séance</label>
        <select name="seance" id="seance" onchange="this.form.submit()">
            <option value="">— Choisir une séance —</option>
            <?php foreach (seancesDuFilm($seances, $idFilmChoisi) as $idSeance => $seance): ?>
                <?php $attributSelected = ($idSeance === $idSeanceChoisie) ? 'selected' : ''; ?>
                <option value="<?= $idSeance ?>" <?= $attributSelected ?>>
                    <?= formaterDate($seance["date"]) ?> à <?= $seance["heure"] ?>
                    (<?= texteDisponibilite(nombreDePlacesLibres($pdo, $idSeance)) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

    <noscript><button type="submit">Afficher</button></noscript>
</form>

<?php if ($confirmation !== null): ?>
    <div class="succes">
        <h3>Réservation confirmée</h3>
        <p>
            Merci <?= echapperHtml($confirmation["nom_du_client"]) ?> !
            Vous avez réservé <?= $confirmation["nombre_places"] ?> place(s)
            (<?= $confirmation["noms_places"] ?>)
            pour <strong><?= echapperHtml($filmChoisi["titre"]) ?></strong>,
            <?= formaterDate($seanceChoisie["date"]) ?> à <?= $seanceChoisie["heure"] ?>.
        </p>
        <p>Total à payer : <strong><?= formaterPrix($confirmation["prix_total"]) ?></strong></p>
    </div>
<?php endif; ?>

<?php if ($seanceChoisie === null): ?>

    <p><em>Choisissez un film puis une séance pour afficher le plan de la salle.</em></p>

<?php else: ?>

    <h3>
        <?= echapperHtml($filmChoisi["titre"]) ?> —
        <?= formaterDate($seanceChoisie["date"]) ?> à <?= $seanceChoisie["heure"] ?>
    </h3>

    <p class="infos">
        <?= $nombreDePlacesLibres ?> places libres sur <?= PLACES_DANS_LA_SALLE ?> ·
        <?= formaterPrix(PRIX_D_UNE_PLACE_EN_DH) ?> la place
    </p>

    <?php if (count($messagesDErreur) > 0): ?>
        <div class="erreurs">
            <ul>
                <?php foreach ($messagesDErreur as $messageDErreur): ?>
                    <li><?= echapperHtml($messageDErreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($laSalleEstComplete): ?>
        <p><strong>Cette séance est complète.</strong></p>
    <?php endif; ?>

    <form method="post" action="reservation.php?film=<?= $idFilmChoisi ?>&amp;seance=<?= $idSeanceChoisie ?>">
        <?= champCsrf() ?>

        <div class="legende">
            <span class="legende-libre">Libre</span>
            <span class="legende-occupee">Occupée</span>
            <span class="legende-choisie">Choisie</span>
        </div>

        <div class="plan">
            <div class="ecran">ÉCRAN</div>

            <?php for ($positionDeLaRangee = 0; $positionDeLaRangee < NOMBRE_DE_RANGEES; $positionDeLaRangee++): ?>
                <div class="rangee">
                    <?php for ($numeroDansLaRangee = 1; $numeroDansLaRangee <= PLACES_PAR_RANGEE; $numeroDansLaRangee++): ?>
                        <?php
                        $numeroDePlace = $positionDeLaRangee * PLACES_PAR_RANGEE + $numeroDansLaRangee;
                        $nomDePlace = nomDeLaPlace($numeroDePlace);

                        $attributDisabled = in_array($numeroDePlace, $placesOccupees, true) ? 'disabled' : '';
                        $attributChecked = in_array($numeroDePlace, $placesCochees, true) ? 'checked' : '';
                        ?>
                        <label class="place" title="Place <?= $nomDePlace ?>">
                            <input type="checkbox" name="places[]" value="<?= $numeroDePlace ?>"
                                   data-nom-place="<?= $nomDePlace ?>"
                                   <?= $attributDisabled ?> <?= $attributChecked ?>>
                            <span><?= $nomDePlace ?></span>
                        </label>
                    <?php endfor; ?>
                </div>
            <?php endfor; ?>
        </div>

        <p class="recapitulatif">
            Places choisies :
            <strong id="affichage-places-choisies"><?= count($placesCochees) > 0 ? nomsDesPlacesEnTexte($placesCochees) : 'aucune' ?></strong>
            <br>
            Total :
            <strong id="affichage-total"><?= formaterPrix(calculerPrixTotal(count($placesCochees))) ?></strong>
        </p>

        <button type="submit" <?= $laSalleEstComplete ? 'disabled' : '' ?>>Réserver</button>
    </form>

    <script>
        var prixDUnePlaceEnDh = <?= PRIX_D_UNE_PLACE_EN_DH ?>;

        var casesDesPlaces = document.querySelectorAll('.plan input[type=checkbox]');
        var affichagePlacesChoisies = document.getElementById('affichage-places-choisies');
        var affichageTotal = document.getElementById('affichage-total');

        function mettreAJourLeRecapitulatif() {
            var nomsDesPlacesCochees = [];

            casesDesPlaces.forEach(function (caseDeLaPlace) {
                if (caseDeLaPlace.checked) {
                    nomsDesPlacesCochees.push(caseDeLaPlace.dataset.nomPlace);
                }
            });

            var prixTotal = nomsDesPlacesCochees.length * prixDUnePlaceEnDh;

            affichageTotal.textContent = prixTotal.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' DH';

            if (nomsDesPlacesCochees.length > 0) {
                affichagePlacesChoisies.textContent = nomsDesPlacesCochees.join(', ');
            } else {
                affichagePlacesChoisies.textContent = 'aucune';
            }
        }

        casesDesPlaces.forEach(function (caseDeLaPlace) {
            caseDeLaPlace.addEventListener('change', mettreAJourLeRecapitulatif);
        });

        mettreAJourLeRecapitulatif();
    </script>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
