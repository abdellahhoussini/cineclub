<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

if (utilisateurConnecte() !== null) {
    header("Location: index.php");
    exit;
}

$titrePage = "Créer un compte";
$nomSaisi = "";
$emailSaisi = "";
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();

    $nomSaisi = lireChampPost("nom");
    $emailSaisi = mb_strtolower(lireChampPost("email"));
    $motDePasse = is_string($_POST["mot_de_passe"] ?? null) ? $_POST["mot_de_passe"] : "";

    if (mb_strlen($nomSaisi) < 2 || mb_strlen($nomSaisi) > 50) {
        $erreurs[] = "Le nom doit contenir entre 2 et 50 caractères.";
    }
    if (!filter_var($emailSaisi, FILTER_VALIDATE_EMAIL) || mb_strlen($emailSaisi) > 150) {
        $erreurs[] = "L'email n'est pas valide.";
    } elseif (trouverUtilisateurParEmail($pdo, $emailSaisi) !== null) {
        $erreurs[] = "Un compte existe déjà avec cet email.";
    }
    if (strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
        $erreurs[] = "Le mot de passe doit contenir entre 8 et 72 caractères.";
    }

    if (count($erreurs) === 0) {
        ajouterUtilisateur($pdo, $nomSaisi, $emailSaisi, $motDePasse);
        ajouterMessageFlash("succes", "Compte créé. Vous pouvez vous connecter.");
        header("Location: connexion.php");
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<h2>Créer un compte</h2>

<?php foreach ($erreurs as $erreur): ?>
    <div class="erreurs"><?= echapperHtml($erreur) ?></div>
<?php endforeach; ?>

<form method="post" action="inscription.php">
    <?= champCsrf() ?>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="<?= echapperHtml($nomSaisi) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= echapperHtml($emailSaisi) ?>" required>

    <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>

    <button type="submit">Créer le compte</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>