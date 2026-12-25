<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = "À propos";

require __DIR__ . '/includes/header.php';
?>

<h2>À propos</h2>

<p>
    Le <?= NOM_DU_SITE ?> est un mini-site de réservation de places
    réalisé dans le cadre du module Développement Web.
</p>

<p>
    La salle est un amphithéâtre de <?= PLACES_DANS_LA_SALLE ?> places.
    Le prix de la place est de <?= formaterPrix(PRIX_D_UNE_PLACE_EN_DH) ?>.
</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
