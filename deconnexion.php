<?php
require_once __DIR__ . '/includes/config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("La déconnexion se fait avec le bouton « Déconnexion ».");
}

verifierCsrf();
deconnecterUtilisateur();
ajouterMessageFlash("succes", "Vous êtes déconnecté. À bientôt !");
header("Location: index.php");
exit;
