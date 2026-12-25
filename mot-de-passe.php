<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerConnexion();

$titrePage = "Changer le mot de passe";
$messageDErreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();

    $ancien = is_string($_POST["ancien"] ?? null) ? $_POST["ancien"] : "";
    $nouveau = is_string($_POST["nouveau"] ?? null) ? $_POST["nouveau"] : "";
    $confirmation = is_string($_POST["confirmation"] ?? null) ? $_POST["confirmation"] : "";

    $id = utilisateurConnecte()["id"];

    if (!ancienMotDePasseCorrect($pdo, $id, $ancien)) {
        $messageDErreur = "L'ancien mot de passe est incorrect.";
    } elseif (strlen($nouveau) < 8 || strlen($nouveau) > 72) {
        $messageDErreur = "Le nouveau mot de passe doit contenir entre 8 et 72 caractères.";
    } elseif ($nouveau !== $confirmation) {
        $messageDErreur = "Les deux nouveaux mots de passe sont différents.";
    } else {
        modifierMotDePasse($pdo, $id, $nouveau);
        session_regenerate_id(true);
        ajouterMessageFlash("succes", "Mot de passe modifié.");
        header("Location: index.php");
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<h2>Changer le mot de passe</h2>

<?php if ($messageDErreur !== ""): ?>
    <div class="erreurs"><?= echapperHtml($messageDErreur) ?></div>
<?php endif; ?>

<form method="post" action="mot-de-passe.php">
    <?= champCsrf() ?>

    <label for="ancien">Ancien mot de passe</label>
    <input type="password" id="ancien" name="ancien" required>

    <label for="nouveau">Nouveau mot de passe</label>
    <input type="password" id="nouveau" name="nouveau" minlength="8" required>

    <label for="confirmation">Confirmer le nouveau mot de passe</label>
    <input type="password" id="confirmation" name="confirmation" minlength="8" required>

    <button type="submit">Modifier</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>