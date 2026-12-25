<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

if (utilisateurConnecte() !== null) {
    header("Location: " . (estAdministrateur() ? "admin-films.php" : "index.php"));
    exit;
}

$titrePage = "Connexion";
$emailSaisi = "";
$messageDErreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();

    $emailSaisi = mb_strtolower(lireChampPost("email"));
    $motDePasseSaisi = is_string($_POST["mot_de_passe"] ?? null) ? $_POST["mot_de_passe"] : "";

    $utilisateur = trouverUtilisateurParEmail($pdo, $emailSaisi);

    if ($utilisateur !== null && password_verify($motDePasseSaisi, $utilisateur["mot_de_passe"])) {
        connecterUtilisateur($utilisateur);
        ajouterMessageFlash("succes", "Vous êtes connecté. Bonjour " . $utilisateur["nom"] . " !");
        header("Location: " . ($utilisateur["role"] === "admin" ? "admin-films.php" : "index.php"));
        exit;
    }

    $messageDErreur = "Email ou mot de passe incorrect.";
}

require __DIR__ . '/includes/header.php';
?>

<h2>Connexion</h2>

<?php if ($messageDErreur !== ""): ?>
    <div class="erreurs"><?= echapperHtml($messageDErreur) ?></div>
<?php endif; ?>

<form method="post" action="connexion.php">
    <?= champCsrf() ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= echapperHtml($emailSaisi) ?>" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <button type="submit">Se connecter</button>
</form>
<p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
