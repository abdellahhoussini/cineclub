<?php
date_default_timezone_set('Africa/Casablanca');

const NOM_DU_SITE = "Ciné-Club du Campus";
const SLOGAN_DU_SITE = "Réservez votre place pour la prochaine séance";

const CHEMIN_DU_LOGO = "images/logo.png";

const NOMBRE_DE_RANGEES = 6;
const PLACES_PAR_RANGEE = 10;
const PLACES_DANS_LA_SALLE = NOMBRE_DE_RANGEES * PLACES_PAR_RANGEE;

const PRIX_D_UNE_PLACE_EN_DH = 20;

const CHEMIN_FICHIER_RESERVATIONS = __DIR__ . '/../data/reservations.json';

const DB_HOST = "localhost";
const DB_NAME = "cineclub_php";
const DB_USER = "root";
const DB_PASS = "";

const DOSSIER_DES_AFFICHES = __DIR__ . '/../images';

const FILMS_PAR_PAGE_ADMIN = 6;

$menuDeNavigation = [
    "index.php"       => "Accueil",
    "programme.php"   => "Programme",
    "reservation.php" => "Réserver",
    "apropos.php"     => "À propos",
    "contact.php"     => "Contact",
];

$menuAdministration = [
    "admin-films.php" => "Gestion des films",
];

require_once __DIR__ . '/session.php';
