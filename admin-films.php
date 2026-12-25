<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdministrateur();

$titrePage = "Gestion des films";

$pageDemandee = filter_var($_GET["page"] ?? 1, FILTER_VALIDATE_INT) ?: 1;
$nombreDeFilms = compterFilms($pdo);
$pagination = paginer($nombreDeFilms, FILMS_PAR_PAGE_ADMIN, $pageDemandee);

$films = listerFilmsPourAdmin($pdo, $pagination["par_page"], $pagination["offset"]);

$premierFilm = ($nombreDeFilms === 0) ? 0 : $pagination["offset"] + 1;
$dernierFilm = $pagination["offset"] + count($films);

require __DIR__ . '/includes/header.php';
?>

<h2>Gestion des films</h2>

<div class="barre-actions">
    <a href="film-ajouter.php" class="bouton">+ Ajouter un film</a>
    <span class="infos">Films <?= $premierFilm ?> à <?= $dernierFilm ?> sur <?= $nombreDeFilms ?></span>
</div>

<?php if (count($films) === 0): ?>
    <p><em>Aucun film pour le moment.</em></p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Titre</th>
                <th>Réalisateur</th>
                <th>Genre</th>
                <th>Durée</th>
                <th>Séances</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($films as $film): ?>
            <tr>
                <td><?= (int) $film["id"] ?></td>
                <td>
                    <?= echapperHtml($film["titre"]) ?>
                    <?php if ($film["est_nouveau"]): ?><span class="badge">Nouveau</span><?php endif; ?>
                </td>
                <td><?= echapperHtml($film["realisateur"]) ?></td>
                <td><?= echapperHtml($film["genre"]) ?></td>
                <td><?= formaterDuree((int) $film["duree_en_minutes"]) ?></td>
                <td><?= (int) $film["nombre_de_seances"] ?></td>
                <td class="actions">
                    <a href="film-modifier.php?id=<?= (int) $film["id"] ?>">Modifier</a>
                    <a href="film-supprimer.php?id=<?= (int) $film["id"] ?>" class="lien-danger">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php require __DIR__ . '/includes/pagination.php'; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
