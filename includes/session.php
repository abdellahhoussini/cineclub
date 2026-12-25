<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "lifetime" => 0,
        "path"     => "/",
        "httponly" => true,
        "samesite" => "Lax",
        "secure"   => isset($_SERVER["HTTPS"]),
    ]);
    ini_set("session.use_strict_mode", "1");
    session_start();
}

function ajouterMessageFlash(string $type, string $texte): void
{
    $_SESSION["flash"] = ["type" => $type, "texte" => $texte];
}

function lireMessageFlash(): ?array
{
    $message = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $message;
}

function utilisateurConnecte(): ?array
{
    return $_SESSION["utilisateur"] ?? null;
}

function estAdministrateur(): bool
{
    return (utilisateurConnecte()["role"] ?? "") === "admin";
}

function connecterUtilisateur(array $utilisateur): void
{
    session_regenerate_id(true);

    $_SESSION["utilisateur"] = [
        "id"   => (int) $utilisateur["id"],
        "nom"  => $utilisateur["nom"],
        "role" => $utilisateur["role"],
    ];
}

function deconnecterUtilisateur(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

function exigerConnexion(): void
{
    if (utilisateurConnecte() === null) {
        ajouterMessageFlash("echec", "Veuillez vous connecter pour accéder à cette page.");
        header("Location: connexion.php");
        exit;
    }
}

function exigerAdministrateur(): void
{
    exigerConnexion();

    if (!estAdministrateur()) {
        http_response_code(403);
        exit("Accès réservé aux administrateurs.");
    }
}

function jetonCsrf(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf"];
}

function champCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . jetonCsrf() . '">';
}

function verifierCsrf(): void
{
    $jetonRecu = $_POST["csrf"] ?? "";

    if (!is_string($jetonRecu) || !hash_equals(jetonCsrf(), $jetonRecu)) {
        http_response_code(403);
        exit("Requête refusée (jeton de sécurité invalide). Rechargez la page et réessayez.");
    }
}
