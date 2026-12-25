<?php

function echapperHtml(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function formaterPrix(float $prixEnDh): string
{
    return number_format($prixEnDh, 2, ',', ' ') . ' DH';
}

function formaterDuree(int $dureeEnMinutes): string
{
    $heures = intdiv($dureeEnMinutes, 60);
    $minutesRestantes = $dureeEnMinutes % 60;

    return sprintf('%dh%02d', $heures, $minutesRestantes);
}

function formaterDate(string $dateAnneeMoisJour): string
{
    $nomsDesJours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $nomsDesMois = [
        '', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
        'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre',
    ];

    $momentDeLaSeance = strtotime($dateAnneeMoisJour);

    $nomDuJour = $nomsDesJours[(int) date('w', $momentDeLaSeance)];
    $numeroDuJour = date('j', $momentDeLaSeance);
    $nomDuMois = $nomsDesMois[(int) date('n', $momentDeLaSeance)];

    return $nomDuJour . ' ' . $numeroDuJour . ' ' . $nomDuMois;
}

function nomDeLaPlace(int $numeroDePlace): string
{
    $positionDeLaRangee = intdiv($numeroDePlace - 1, PLACES_PAR_RANGEE);
    $lettreDeLaRangee = chr(ord('A') + $positionDeLaRangee);
    $numeroDansLaRangee = ($numeroDePlace - 1) % PLACES_PAR_RANGEE + 1;

    return $lettreDeLaRangee . $numeroDansLaRangee;
}

function nomsDesPlacesEnTexte(array $numerosDePlaces): string
{
    $nomsDesPlaces = array_map('nomDeLaPlace', $numerosDePlaces);

    return implode(', ', $nomsDesPlaces);
}

function texteDisponibilite(int $nombreDePlacesLibres): string
{
    if ($nombreDePlacesLibres === 0) {
        return "Complet";
    }

    if ($nombreDePlacesLibres <= 5) {
        return "Plus que $nombreDePlacesLibres !";
    }

    return "$nombreDePlacesLibres places libres";
}

function calculerPrixTotal(int $nombreDePlaces): float
{
    return $nombreDePlaces * PRIX_D_UNE_PLACE_EN_DH;
}

function seancesDuFilm(array $seances, int $idFilm): array
{
    $seancesTrouvees = [];

    foreach ($seances as $idSeance => $seance) {
        if ($seance["id_film"] === $idFilm) {
            $seancesTrouvees[$idSeance] = $seance;
        }
    }

    return $seancesTrouvees;
}

function prochainesSeances(array $seances, int $nombreDeSeancesVoulues = 3): array
{
    uasort($seances, function ($seanceA, $seanceB) {
        $momentDeLaSeanceA = $seanceA["date"] . ' ' . $seanceA["heure"];
        $momentDeLaSeanceB = $seanceB["date"] . ' ' . $seanceB["heure"];

        return $momentDeLaSeanceA <=> $momentDeLaSeanceB;
    });

    return array_slice($seances, 0, $nombreDeSeancesVoulues, true);
}

function lireChampPost(string $nomDuChamp): string
{
    $valeur = $_POST[$nomDuChamp] ?? "";

    return is_string($valeur) ? trim($valeur) : "";
}

function paginer(int $nombreTotal, int $elementsParPage, int $pageDemandee): array
{
    $nombreDePages = max(1, (int) ceil($nombreTotal / $elementsParPage));
    $page = min(max(1, $pageDemandee), $nombreDePages);

    return [
        "page"            => $page,
        "nombre_de_pages" => $nombreDePages,
        "par_page"        => $elementsParPage,
        "offset"          => ($page - 1) * $elementsParPage,
    ];
}

function urlAvec(array $parametres): string
{
    return "?" . http_build_query(array_merge($_GET, $parametres));
}
