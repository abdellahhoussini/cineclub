<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

$titrePage = "Accueil";

$films = chargerFilms($pdo);
$seances = chargerSeances($pdo);
$troisProchainesSeances = prochainesSeances($seances);

require __DIR__ . '/includes/header.php';
?>

<h2>Bienvenue au <?= NOM_DU_SITE ?></h2>

<p>
    Notre programme compte actuellement <?= count($films) ?> films et <?= count($seances) ?> séances.
    La place coûte <strong><?= formaterPrix(PRIX_D_UNE_PLACE_EN_DH) ?></strong>.
</p>

<h3>Prochaines séances</h3>
<?php if (count($troisProchainesSeances) === 0): ?>
    <p><em>Aucune séance n'est programmée pour le moment.</em></p>
<?php endif; ?>
<ul>
    <?php foreach ($troisProchainesSeances as $idSeance => $seance): ?>
        <?php
        $idFilm = $seance["id_film"];
        $titreDuFilm = $films[$idFilm]["titre"];
        ?>
        <li>
            <?= echapperHtml($titreDuFilm) ?> —
            <?= formaterDate($seance["date"]) ?> à <?= $seance["heure"] ?> —
            <a href="reservation.php?film=<?= $idFilm ?>&amp;seance=<?= $idSeance ?>">Réserver</a>
        </li>
    <?php endforeach; ?>
</ul>

<?php require __DIR__ . '/includes/footer.php'; ?>
