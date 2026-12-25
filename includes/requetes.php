<?php

function ligneVersFilm(array $ligne): array
{
    return [
        "titre"            => $ligne["titre"],
        "image"            => $ligne["image"],
        "realisateur"      => $ligne["realisateur"],
        "genre"            => $ligne["genre"],
        "duree_en_minutes" => (int) $ligne["duree_en_minutes"],
        "est_nouveau"      => (bool) $ligne["est_nouveau"],
    ];
}

function chargerFilms(PDO $pdo, string $recherche = ""): array
{
    $sql = "SELECT id, titre, image, realisateur, genre, duree_en_minutes, est_nouveau FROM films";
    $parametres = [];

    if ($recherche !== "") {
        $sql .= " WHERE titre LIKE :motif1 OR realisateur LIKE :motif2 OR genre LIKE :motif3";
        $motif = "%" . $recherche . "%";
        $parametres = ["motif1" => $motif, "motif2" => $motif, "motif3" => $motif];
    }

    $requete = $pdo->prepare($sql . " ORDER BY id");
    $requete->execute($parametres);

    $films = [];
    foreach ($requete->fetchAll() as $ligne) {
        $films[(int) $ligne["id"]] = ligneVersFilm($ligne);
    }

    return $films;
}

function chargerSeances(PDO $pdo): array
{
    $requete = $pdo->query(
        "SELECT id, id_film, date_seance, TIME_FORMAT(heure, '%H:%i') AS heure
         FROM seances
         ORDER BY id"
    );

    $seances = [];
    foreach ($requete->fetchAll() as $ligne) {
        $seances[(int) $ligne["id"]] = [
            "id_film" => (int) $ligne["id_film"],
            "date"    => $ligne["date_seance"],
            "heure"   => $ligne["heure"],
        ];
    }

    return $seances;
}

function compterFilms(PDO $pdo): int
{
    return (int) $pdo->query("SELECT COUNT(*) FROM films")->fetchColumn();
}

function listerFilmsPourAdmin(PDO $pdo, int $limite, int $offset): array
{
    $requete = $pdo->prepare(
        "SELECT films.id, films.titre, films.realisateur, films.genre,
                films.duree_en_minutes, films.est_nouveau,
                COUNT(seances.id) AS nombre_de_seances
         FROM films
         LEFT JOIN seances ON seances.id_film = films.id
         GROUP BY films.id
         ORDER BY films.titre, films.id
         LIMIT :limite OFFSET :offset"
    );
    $requete->bindValue("limite", $limite, PDO::PARAM_INT);
    $requete->bindValue("offset", $offset, PDO::PARAM_INT);
    $requete->execute();

    return $requete->fetchAll();
}

function trouverFilm(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        "SELECT id, titre, image, realisateur, genre, duree_en_minutes, est_nouveau
         FROM films WHERE id = ?"
    );
    $requete->execute([$id]);
    $ligne = $requete->fetch();

    return $ligne === false ? null : ligneVersFilm($ligne);
}

function ajouterFilm(PDO $pdo, array $film): int
{
    $requete = $pdo->prepare(
        "INSERT INTO films (titre, image, realisateur, genre, duree_en_minutes, est_nouveau)
         VALUES (:titre, :image, :realisateur, :genre, :duree_en_minutes, :est_nouveau)"
    );
    $requete->execute(normaliserFilm($film));

    return (int) $pdo->lastInsertId();
}

function modifierFilm(PDO $pdo, int $id, array $film): void
{
    $requete = $pdo->prepare(
        "UPDATE films
         SET titre = :titre, image = :image, realisateur = :realisateur, genre = :genre,
             duree_en_minutes = :duree_en_minutes, est_nouveau = :est_nouveau
         WHERE id = :id"
    );
    $requete->execute(normaliserFilm($film) + ["id" => $id]);
}

function supprimerFilm(PDO $pdo, int $id): bool
{
    $requete = $pdo->prepare("DELETE FROM films WHERE id = ?");
    $requete->execute([$id]);

    return $requete->rowCount() === 1;
}

function idsDesSeancesDuFilm(PDO $pdo, int $idFilm): array
{
    $requete = $pdo->prepare("SELECT id FROM seances WHERE id_film = ? ORDER BY id");
    $requete->execute([$idFilm]);

    return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
}

function trouverUtilisateurParEmail(PDO $pdo, string $email): ?array
{
    $requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $requete->execute([$email]);

    return $requete->fetch() ?: null;
}

function placesOccupees(PDO $pdo, int $idSeance): array
{
    $requete = $pdo->prepare("SELECT numero_place FROM reservations WHERE id_seance = ? ORDER BY numero_place");
    $requete->execute([$idSeance]);

    return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
}

function nombreDePlacesLibres(PDO $pdo, int $idSeance): int
{
    return PLACES_DANS_LA_SALLE - count(placesOccupees($pdo, $idSeance));
}

function enregistrerReservation(PDO $pdo, int $idSeance, string $nomDuClient, array $placesVoulues): void
{
    $requete = $pdo->prepare(
        "INSERT INTO reservations (id_seance, numero_place, nom, reserve_le) VALUES (?, ?, ?, ?)"
    );
    $maintenant = date('Y-m-d H:i:s');

    $pdo->beginTransaction();
    try {
        foreach ($placesVoulues as $numeroDePlace) {
            $requete->execute([$idSeance, $numeroDePlace, $nomDuClient, $maintenant]);
        }
        $pdo->commit();
    } catch (PDOException $erreur) {
        $pdo->rollBack();

        if (($erreur->errorInfo[1] ?? null) === 1062) {
            throw new RuntimeException("Une des places choisies vient d'être réservée. Choisissez-en une autre.");
        }

        error_log($erreur->getMessage());
        throw new RuntimeException("La réservation n'a pas pu être enregistrée.");
    }
}

function ajouterUtilisateur(PDO $pdo, string $nom, string $email, string $motDePasse): void
{
    $requete = $pdo->prepare(
        "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'membre')"
    );
    $requete->execute([$nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]);
}

function ancienMotDePasseCorrect(PDO $pdo, int $id, string $motDePasse): bool
{
    $requete = $pdo->prepare("SELECT mot_de_passe FROM utilisateurs WHERE id = ?");
    $requete->execute([$id]);
    $empreinte = $requete->fetchColumn();

    return $empreinte !== false && password_verify($motDePasse, $empreinte);
}

function modifierMotDePasse(PDO $pdo, int $id, string $nouveau): void
{
    $requete = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?");
    $requete->execute([password_hash($nouveau, PASSWORD_DEFAULT), $id]);
}
