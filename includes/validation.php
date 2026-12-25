<?php

const FILM_VIDE = [
    "titre"            => "",
    "image"            => "",
    "realisateur"      => "",
    "genre"            => "",
    "duree_en_minutes" => "",
    "est_nouveau"      => false,
];

function listerAffichesDisponibles(): array
{
    $extensionsAutorisees = ["jpg", "jpeg", "png", "webp"];
    $affiches = [];

    foreach (scandir(DOSSIER_DES_AFFICHES) ?: [] as $nomDuFichier) {
        $extension = strtolower(pathinfo($nomDuFichier, PATHINFO_EXTENSION));
        $chemin = "images/" . $nomDuFichier;

        if (in_array($extension, $extensionsAutorisees, true) && $chemin !== CHEMIN_DU_LOGO) {
            $affiches[] = $chemin;
        }
    }

    sort($affiches, SORT_NATURAL | SORT_FLAG_CASE);

    return $affiches;
}

function lireFormulaireFilm(): array
{
    return [
        "titre"            => lireChampPost("titre"),
        "image"            => lireChampPost("image"),
        "realisateur"      => lireChampPost("realisateur"),
        "genre"            => lireChampPost("genre"),
        "duree_en_minutes" => lireChampPost("duree_en_minutes"),
        "est_nouveau"      => isset($_POST["est_nouveau"]),
    ];
}

function validerFilm(array $film, array $affichesDisponibles): array
{
    $erreurs = [];

    $longueurDuTitre = mb_strlen($film["titre"]);
    if ($longueurDuTitre < 2 || $longueurDuTitre > 150) {
        $erreurs["titre"] = "Le titre doit contenir entre 2 et 150 caractères.";
    }

    $longueurDuRealisateur = mb_strlen($film["realisateur"]);
    if ($longueurDuRealisateur < 2 || $longueurDuRealisateur > 100) {
        $erreurs["realisateur"] = "Le réalisateur doit contenir entre 2 et 100 caractères.";
    }

    $longueurDuGenre = mb_strlen($film["genre"]);
    if ($longueurDuGenre < 2 || $longueurDuGenre > 100) {
        $erreurs["genre"] = "Le genre doit contenir entre 2 et 100 caractères.";
    }

    $duree = filter_var($film["duree_en_minutes"], FILTER_VALIDATE_INT);
    if ($duree === false || $duree < 1 || $duree > 600) {
        $erreurs["duree_en_minutes"] = "La durée doit être un nombre entier de minutes, entre 1 et 600.";
    }

    if ($film["image"] !== "" && !in_array($film["image"], $affichesDisponibles, true)) {
        $erreurs["image"] = "Veuillez choisir une affiche dans la liste.";
    }

    return $erreurs;
}

function normaliserFilm(array $film): array
{
    return [
        "titre"            => $film["titre"],
        "image"            => $film["image"],
        "realisateur"      => $film["realisateur"],
        "genre"            => $film["genre"],
        "duree_en_minutes" => (int) $film["duree_en_minutes"],
        "est_nouveau"      => $film["est_nouveau"] ? 1 : 0,
    ];
}
